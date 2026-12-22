<?php
/**
 * Editable page content (Admin > Pages).
 *
 * Each page has a list of sections. Each section has fields with a type:
 *   text      one line
 *   textarea  a few lines (line breaks are kept)
 *   list      one item per line
 *   repeater  a list of items, each with its own sub-fields
 *   image     an uploaded picture (path in assets/uploads, '' = built-in picture)
 * The 'default' values are the original website text, used until a
 * section is edited in the admin area.
 */

function content_schema(string $page): array
{
    static $schemas = [];
    if (!isset($schemas[$page])) {
        $file = __DIR__ . '/content/' . basename($page) . '.php';
        $schemas[$page] = is_file($file) ? require $file : [];
    }
    return $schemas[$page];
}

/** Default value for one section, built from the schema. */
function content_defaults(array $section): array
{
    $out = ['_show' => true];
    foreach ($section['fields'] as $name => $f) $out[$name] = $f['default'];
    return $out;
}

/** All sections of a page: saved values merged over the defaults. */
function page_content(string $page): array
{
    $schema = content_schema($page);
    $saved = [];
    try {
        $q = db()->prepare('SELECT section, data FROM page_content WHERE page = ?');
        $q->execute([$page]);
        foreach ($q as $row) $saved[$row['section']] = json_decode((string) $row['data'], true) ?: [];
    } catch (Throwable $t) {
        // Table not created yet: use the defaults.
    }

    $out = [];
    foreach ($schema as $key => $section) {
        $values = content_defaults($section);
        $stored = $saved[$key] ?? [];
        // Edits saved before the section's text was rewritten are ignored
        if ((int) ($stored['_v'] ?? 1) < (int) ($section['version'] ?? 1)) $stored = [];
        if (array_key_exists('_show', $stored)) $values['_show'] = (bool) $stored['_show'];
        foreach ($section['fields'] as $name => $f) {
            if (!array_key_exists($name, $stored)) continue;
            $v = $stored[$name];
            $isArray = in_array($f['type'], ['list', 'repeater'], true);
            if ($isArray === is_array($v)) $values[$name] = $v;
        }
        $out[$key] = $values;
    }
    return $out;
}

/** True when a section has been edited (has a saved row). */
function page_section_edited(string $page, string $section): ?string
{
    try {
        $q = db()->prepare('SELECT updated_at, data FROM page_content WHERE page = ? AND section = ?');
        $q->execute([$page, $section]);
        $row = $q->fetch();
        if (!$row) return null;
        $data = json_decode((string) $row['data'], true) ?: [];
        $version = (int) (content_schema($page)[$section]['version'] ?? 1);
        return (int) ($data['_v'] ?? 1) < $version ? null : (string) $row['updated_at'];
    } catch (Throwable $t) {
        return null;
    }
}

function ensure_page_content_table(): void
{
    db()->exec(
        'CREATE TABLE IF NOT EXISTS `page_content` (
           `page`       VARCHAR(40) NOT NULL,
           `section`    VARCHAR(40) NOT NULL,
           `data`       MEDIUMTEXT  NOT NULL,
           `updated_at` DATETIME    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
           PRIMARY KEY (`page`, `section`)
         ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
    );
}

function save_page_section(string $page, string $section, array $data): void
{
    ensure_page_content_table();
    $data['_v'] = (int) (content_schema($page)[$section]['version'] ?? 1);
    db()->prepare('INSERT INTO page_content (page, section, data) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE data = VALUES(data), updated_at = CURRENT_TIMESTAMP')
        ->execute([$page, $section, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
}

function reset_page_section(string $page, string $section): void
{
    try {
        // Uploaded pictures of this section are deleted too
        $fields = content_schema($page)[$section]['fields'] ?? [];
        $q = db()->prepare('SELECT data FROM page_content WHERE page = ? AND section = ?');
        $q->execute([$page, $section]);
        $data = json_decode((string) $q->fetchColumn(), true) ?: [];
        foreach ($fields as $name => $f) if ($f['type'] === 'image') delete_upload((string) ($data[$name] ?? ''));
        db()->prepare('DELETE FROM page_content WHERE page = ? AND section = ?')->execute([$page, $section]);
    } catch (Throwable $t) {}
}

/** Cleans one posted value for a field type. */
function content_clean_value(array $f, $raw)
{
    $line = fn($v, $max) => mb_substr(trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string) $v) ?? ''), 0, $max);
    switch ($f['type']) {
        case 'textarea':
            return $line(str_replace("\r\n", "\n", is_string($raw) ? $raw : ''), $f['max'] ?? 2000);
        case 'list':
            $items = preg_split('/\R/', is_string($raw) ? $raw : '');
            $items = array_values(array_filter(array_map(fn($v) => $line($v, 200), $items), fn($v) => $v !== ''));
            return array_slice($items, 0, $f['max'] ?? 40);
        case 'repeater':
            $out = [];
            foreach (is_array($raw) ? $raw : [] as $row) {
                if (!is_array($row)) continue;
                $item = [];
                $empty = true;
                foreach ($f['fields'] as $sub => $sf) {
                    $item[$sub] = content_clean_value($sf, $row[$sub] ?? '');
                    if ($item[$sub] !== '' && $item[$sub] !== []) $empty = false;
                }
                if (!$empty) $out[] = $item;
            }
            return array_slice($out, 0, $f['max'] ?? 12);
        default:
            return $line(is_string($raw) ? $raw : '', $f['max'] ?? 300);
    }
}

/* ---------- Helpers for the public templates ---------- */

/** URL of an image field: the uploaded file, or the built-in picture. */
function content_image(string $path, string $fallback): string
{
    return str_starts_with($path, 'assets/uploads/') && is_file(APP_ROOT . '/' . $path) ? $path : $fallback;
}

const SPARK_SVG = '<svg class="spark" viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2v7M2 13l6-3M13 4l-3 6" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" fill="none"/></svg>';

/** Heading text with its highlighted (orange) part and optional spark. */
function heading_html(string $text, string $highlight, bool $spark = true): string
{
    $html = e($text);
    if ($highlight !== '') $html .= ($text !== '' ? ' ' : '') . '<span class="hl">' . e($highlight) . '</span>';
    return $html . ($spark ? SPARK_SVG : '');
}

/** Escaped text with line breaks kept. */
function text_html(string $text): string
{
    return nl2br(e($text), false);
}

/** Text split into <p> paragraphs at empty lines. */
function paras_html(string $text, string $class = ''): string
{
    $out = '';
    foreach (preg_split('/\n\s*\n/', $text) as $p) {
        if (trim($p) === '') continue;
        $out .= '<p' . ($class !== '' ? ' class="' . e($class) . '"' : '') . '>' . text_html(trim($p)) . '</p>';
    }
    return $out;
}
