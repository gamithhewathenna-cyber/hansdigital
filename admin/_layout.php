<?php
/** Admin page layout helpers. */

/** Small line icons for the sidebar. */
function admin_icon(string $name): string
{
    $paths = [
        'dashboard'    => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
        'leads'        => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'home'         => '<path d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z"/>',
        'services'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><path d="M17.5 14v7M14 17.5h7"/>',
        'construction' => '<path d="M12 3 3 20h18L12 3z"/><path d="M7.5 13h9M5.6 16.5h12.8"/>',
        'settings'     => '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
        'password'     => '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'external'     => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/>',
        'logout'       => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
        'menu'         => '<path d="M4 7h16M4 12h16M4 17h16"/>',
    ];
    return '<svg class="a-ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($paths[$name] ?? '') . '</svg>';
}

function admin_header(string $title, string $active = '', ?array $user = null): void
{
    $flash = flash();
    if (!$user) {
        admin_header_plain($title, $flash);
        return;
    }

    // Sidebar counters (quietly skipped if the database isn't ready)
    $newLeads = 0;
    try {
        $newLeads = (int) db()->query("SELECT COUNT(*) FROM audit_leads WHERE status = 'new'")->fetchColumn();
    } catch (Throwable $t) {}
    $building = under_construction();

    $groups = [
        'Main' => [
            'dashboard' => ['index.php', 'Dashboard', null],
            'leads'     => ['leads.php', 'Leads', $newLeads ?: null],
        ],
        'Pages' => [
            'home'     => ['home.php', 'Home', null],
            'services' => ['what-we-do.php', 'What We Do', null],
        ],
        'Website' => [
            'construction' => ['construction.php', 'Under construction', $building ? 'ON' : null],
            'settings'     => ['settings.php', 'Site settings', null],
        ],
        'Account' => [
            'password' => ['password.php', 'Password', null],
        ],
    ];
    ?><!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> | Admin | Hans Wickramasinghe</title>
<link rel="icon" href="../assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=Urbanist:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin has-side">
<aside class="a-side" id="a-side" aria-label="Admin menu">
  <a class="brand a-side-brand" href="index.php"><span class="logo">HW</span><span class="brand-text">Admin panel<small>HANS WICKRAMASINGHE</small></span></a>
  <nav class="a-side-nav">
    <?php foreach ($groups as $group => $items): ?>
      <p class="a-side-group"><?= e($group) ?></p>
      <?php foreach ($items as $key => [$href, $label, $badge]): ?>
        <a href="<?= e($href) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>>
          <?= admin_icon($key) ?><span><?= e($label) ?></span>
          <?php if ($badge !== null): ?><em class="a-side-badge<?= $key === 'construction' ? ' warn' : '' ?>"><?= e((string) $badge) ?></em><?php endif; ?>
        </a>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </nav>
  <div class="a-side-foot">
    <a href="../index.php" target="_blank" rel="noopener"><?= admin_icon('external') ?><span>View website</span></a>
    <form method="post" action="logout.php"><?= csrf_field() ?>
      <button type="submit"><?= admin_icon('logout') ?><span>Log out</span></button>
    </form>
  </div>
</aside>
<div class="a-backdrop" id="a-backdrop" hidden></div>
<div class="a-shell">
  <header class="a-bar">
    <button class="a-menu" id="a-menu" type="button" aria-label="Open menu" aria-controls="a-side" aria-expanded="false"><?= admin_icon('menu') ?></button>
    <p class="a-bar-title"><?= e($title) ?></p>
    <?php if ($building): ?><a class="a-pill warn" href="construction.php"><i></i>Under construction</a><?php else: ?><a class="a-pill ok" href="construction.php"><i></i>Website live</a><?php endif; ?>
    <span class="a-user"><span class="a-avatar"><?= e(strtoupper(mb_substr($user['username'], 0, 1))) ?></span><span class="a-user-name"><?= e($user['username']) ?></span></span>
  </header>
  <main class="a-content"><div class="a-inner">
<?php $GLOBALS['admin_sidebar'] = true; ?>
<?php if ($flash): ?><div class="a-flash" role="status"><?= e($flash) ?></div><?php endif; ?>
<?php
}

/** Layout for pages without a logged-in admin (login, setup). */
function admin_header_plain(string $title, ?string $flash): void
{
    ?><!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> | Admin | Hans Wickramasinghe</title>
<link rel="icon" href="../assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=Urbanist:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin">
<main class="a-main"><div class="wrap">
<?php if ($flash): ?><div class="a-flash" role="status"><?= e($flash) ?></div><?php endif; ?>
<?php
}

function admin_footer(): void
{
    $withSidebar = !empty($GLOBALS['admin_sidebar']);
    ?>
<?= $withSidebar ? "</div></main></div>\n" : "</div></main>\n" ?>
<script src="../js/jquery-3.7.1.min.js"></script>
<script>
  // Ask before destructive actions
  $(document).on('submit', 'form[data-confirm]', function (e) {
    if (!window.confirm($(this).data('confirm'))) e.preventDefault();
  });

  // Mobile sidebar
  (function () {
    var $side = $('#a-side'), $back = $('#a-backdrop'), $btn = $('#a-menu');
    function setOpen(open) {
      $side.toggleClass('open', open);
      $back.prop('hidden', !open);
      $btn.attr('aria-expanded', String(open));
    }
    $btn.on('click', function () { setOpen(!$side.hasClass('open')); });
    $back.on('click', function () { setOpen(false); });
    $(document).on('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
  })();
</script>
</body>
</html>
<?php
}

function status_labels(): array
{
    return ['new' => 'New', 'contacted' => 'Contacted', 'in_progress' => 'In progress', 'won' => 'Won', 'closed' => 'Closed'];
}

function status_badge(string $status): string
{
    $labels = status_labels();
    return '<span class="a-badge s-' . e($status) . '">' . e($labels[$status] ?? $status) . '</span>';
}

/** Read-only check that the tables exist; shows a friendly message if not. */
function db_ready_or_message(): bool
{
    try {
        db()->query('SELECT 1 FROM admin_users LIMIT 1');
        db()->query('SELECT 1 FROM audit_leads LIMIT 1');
        return true;
    } catch (Throwable $t) {
        $msg = $t->getMessage();
        echo '<div class="a-card a-error"><h2>Database not ready</h2>';
        if (stripos($msg, 'Access denied') !== false || stripos($msg, 'Unknown database') !== false || stripos($msg, 'connect') !== false) {
            echo '<p>The site could not connect to MySQL. Check <code>db_host</code>, <code>db_name</code>, <code>db_user</code> and <code>db_pass</code> in <code>includes/config.php</code>, and make sure the user is added to the database with ALL PRIVILEGES in cPanel &gt; MySQL Databases.</p>';
        } else {
            echo '<p>Connected to MySQL, but the tables are missing. Import <code>database.sql</code> in cPanel &gt; phpMyAdmin &gt; your database &gt; Import.</p>';
        }
        if (config('debug')) echo '<p><small>' . e($msg) . '</small></p>';
        echo '</div>';
        return false;
    }
}
