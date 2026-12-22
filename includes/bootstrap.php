<?php
/**
 * Shared setup for every PHP file: config, database, helpers, security.
 */
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

$GLOBALS['config'] = require __DIR__ . '/config.php';

function config(string $key, $default = null)
{
    return $GLOBALS['config'][$key] ?? $default;
}

if (config('debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

date_default_timezone_set('UTC'); // database stores UTC

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');

/* ---------------- Database ---------------- */

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . config('db_host') . ';dbname=' . config('db_name') . ';charset=utf8mb4';
        $pdo = new PDO($dsn, config('db_user'), config('db_pass'), [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
        $pdo->exec("SET time_zone = '+00:00'");
    }
    return $pdo;
}

/* ---------------- Output helpers ---------------- */

/** Escape text for HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Convert a UTC database time to the site's local time. */
function local_time(?string $utc, string $format = 'j M Y, g:i a'): string
{
    if (!$utc) return '';
    try {
        $d = new DateTime($utc, new DateTimeZone('UTC'));
        $d->setTimezone(new DateTimeZone(config('timezone', 'Australia/Brisbane')));
        return $d->format($format);
    } catch (Throwable $t) {
        return $utc;
    }
}

function redirect(string $to): void
{
    header('Location: ' . $to);
    exit;
}

/* ---------------- Settings ---------------- */

function settings(): array
{
    static $cache = null;
    if ($cache !== null) return $cache;
    $cache = [
        'photo' => '', 'booking_url' => '', 'email' => '', 'linkedin' => '',
        'instagram' => '', 'facebook' => '', 'gtm_id' => '', 'site_url' => '',
        'maintenance' => '0', 'maintenance_title' => '', 'maintenance_message' => '',
    ];
    try {
        foreach (db()->query('SELECT setting_key, setting_value FROM site_settings') as $row) {
            $cache[$row['setting_key']] = $row['setting_value'];
        }
    } catch (Throwable $t) {
        // Database not ready yet: pages still render with defaults.
    }
    return $cache;
}

/* ---------------- Security ---------------- */

function client_ip_hash(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    return hash_hmac('sha256', $ip, (string) config('secret'));
}

/**
 * Returns true when this IP has done $action more than $max times
 * in the last $minutes. Otherwise records the attempt and returns false.
 */
function rate_limited(string $action, int $max, int $minutes): bool
{
    $pdo = db();
    if (random_int(1, 50) === 1) {
        $pdo->exec('DELETE FROM request_log WHERE created_at < (UTC_TIMESTAMP() - INTERVAL 1 DAY)');
    }
    $ip = client_ip_hash();
    $q = $pdo->prepare('SELECT COUNT(*) FROM request_log WHERE action = ? AND ip_hash = ? AND created_at > (UTC_TIMESTAMP() - INTERVAL ? MINUTE)');
    $q->execute([$action, $ip, $minutes]);
    if ((int) $q->fetchColumn() >= $max) return true;
    $pdo->prepare('INSERT INTO request_log (action, ip_hash) VALUES (?, ?)')->execute([$action, $ip]);
    return false;
}

function uuid4(): string
{
    $b = random_bytes(16);
    $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
    $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));
}

function is_https_url(string $v): bool
{
    return (bool) filter_var($v, FILTER_VALIDATE_URL) && strtolower((string) parse_url($v, PHP_URL_SCHEME)) === 'https';
}

/* ---------------- Admin session ---------------- */

function start_admin_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['SERVER_PORT'] ?? '') == 443);
    session_name('hw_admin');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * True when a logged-in admin is viewing (used on public pages so the
 * admin can still see the full site while it is under construction).
 * Only starts a session when the admin cookie is present.
 */
function admin_is_logged_in(): bool
{
    if (empty($_COOKIE['hw_admin'])) return false;
    start_admin_session();
    return !empty($_SESSION['admin_id']) && (time() - ($_SESSION['last_seen'] ?? 0)) <= 7200;
}

/** True when the "under construction" page is switched on in the admin area. */
function under_construction(): bool
{
    return (settings()['maintenance'] ?? '0') === '1';
}

/** Saves one or more site settings. */
function save_settings(array $values): void
{
    $stmt = db()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
    foreach ($values as $k => $v) $stmt->execute([$k, (string) $v]);
}

/* ---------------- Portrait photo ---------------- */

/**
 * Reads the "photo" upload and "remove_photo" tick box from the current
 * form. Returns the photo path to keep (new, unchanged or '' when removed).
 * Problems are added to $errors.
 */
function photo_from_request(string $current, array &$errors): string
{
    return image_from_request('photo', 'remove_photo', $current, $errors, 'hans', 'The photo');
}

/**
 * Generic image upload: $input is the file field, $removeKey the "remove"
 * tick box. JPG, PNG or WebP up to 5 MB, checked by its real content and
 * saved under a random name in assets/uploads.
 */
function image_from_request(string $input, string $removeKey, string $current, array &$errors, string $prefix = 'img', string $what = 'The image'): string
{
    $keep = !empty($_POST[$removeKey]) ? '' : $current;
    $file = $_FILES[$input] ?? null;
    if (!$file || !is_array($file) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return $keep;

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = $what . ' could not be uploaded (it may be larger than your server allows).';
        return $current;
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        $errors[] = $what . ' must be 5 MB or smaller.';
        return $current;
    }
    $info = @getimagesize($file['tmp_name']);
    if (!$info || !isset($types[$info['mime']])) {
        $errors[] = $what . ' must be a JPG, PNG or WebP image.';
        return $current;
    }
    $name = $prefix . '-' . bin2hex(random_bytes(6)) . '.' . $types[$info['mime']];
    $dir = APP_ROOT . '/assets/uploads';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        $errors[] = $what . ' could not be saved. Check that assets/uploads is writable (permissions 755).';
        return $current;
    }
    @chmod($dir . '/' . $name, 0644);
    return 'assets/uploads/' . $name;
}

/** Deletes an uploaded file (only ever inside assets/uploads). */
function delete_upload(string $path): void
{
    if (str_starts_with($path, 'assets/uploads/')) @unlink(APP_ROOT . '/assets/uploads/' . basename($path));
}

/** Saves the photo setting and deletes the old file if it was replaced. */
function save_photo(string $old, string $new): void
{
    if ($old === $new) return;
    save_settings(['photo' => $new]);
    delete_upload($old);
}

function csrf_token(): string
{
    start_admin_session();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    start_admin_session();
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $sent)) {
        http_response_code(400);
        exit('Your session expired. Please go back, refresh the page and try again.');
    }
}

function require_admin(): array
{
    start_admin_session();
    // Log out after 2 hours without activity
    if (!empty($_SESSION['admin_id']) && (time() - ($_SESSION['last_seen'] ?? 0)) > 7200) {
        $_SESSION = [];
        session_destroy();
        redirect('login.php?expired=1');
    }
    if (empty($_SESSION['admin_id'])) redirect('login.php');
    $_SESSION['last_seen'] = time();
    return ['id' => (int) $_SESSION['admin_id'], 'username' => (string) $_SESSION['admin_user']];
}

function flash(?string $message = null): ?string
{
    start_admin_session();
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

/* ---------------- Email ---------------- */

/** Plain-text email through the server's mail() (works on cPanel). */
function send_mail(string $to, string $subject, string $body, string $replyTo = ''): bool
{
    $clean = fn(string $v) => trim(str_replace(["\r", "\n"], '', $v));
    $to = $clean($to);
    $from = $clean((string) config('mail_from'));
    $fromName = $clean((string) config('mail_from_name', ''));
    if (!filter_var($to, FILTER_VALIDATE_EMAIL) || !filter_var($from, FILTER_VALIDATE_EMAIL)) return false;

    $headers = [
        'From: ' . ($fromName !== '' ? '=?UTF-8?B?' . base64_encode($fromName) . '?= ' : '') . '<' . $from . '>',
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'X-Mailer: PHP',
    ];
    $replyTo = $clean($replyTo);
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers[] = 'Reply-To: ' . $replyTo;

    $encodedSubject = '=?UTF-8?B?' . base64_encode($clean($subject)) . '?=';
    $ok = @mail($to, $encodedSubject, $body, implode("\r\n", $headers), '-f' . $from);
    if (!$ok) $ok = @mail($to, $encodedSubject, $body, implode("\r\n", $headers));
    return $ok;
}

/**
 * Adds the business_name column to audit_leads (6-question audit) if the
 * database was created before it existed. Runs the check once per request.
 */
function ensure_audit_schema(): void
{
    static $done = false;
    if ($done) return;
    $done = true;
    try {
        db()->query('SELECT business_name FROM audit_leads LIMIT 0');
    } catch (Throwable $t) {
        try {
            db()->exec("ALTER TABLE audit_leads ADD COLUMN business_name VARCHAR(200) NOT NULL DEFAULT '' AFTER phone");
        } catch (Throwable $t2) {
            error_log('Could not add business_name column: ' . $t2->getMessage());
        }
    }
}

require __DIR__ . '/content.php';
