<?php
/** Admin page layout helpers. */

function admin_header(string $title, string $active = '', ?array $user = null): void
{
    $flash = flash();
    $nav = [
        'leads'    => ['index.php', 'Leads'],
        'settings' => ['settings.php', 'Site settings'],
        'password' => ['password.php', 'Password'],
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
<body class="admin">
<?php if ($user): ?>
<header class="a-top"><div class="wrap a-top-in">
  <a class="brand" href="index.php"><span class="logo">HW</span><span class="brand-text">Admin<small>HANS WICKRAMASINGHE</small></span></a>
  <nav class="a-nav">
    <?php foreach ($nav as $key => [$href, $label]): ?>
      <a href="<?= e($href) ?>"<?= $key === $active ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
    <a href="../index.php" target="_blank" rel="noopener">View site ↗</a>
  </nav>
  <form method="post" action="logout.php" class="a-logout"><?= csrf_field() ?>
    <span><?= e($user['username']) ?></span><button type="submit" class="a-btn ghost small">Log out</button>
  </form>
</div></header>
<?php endif; ?>
<main class="a-main"><div class="wrap">
<?php if ($flash): ?><div class="a-flash" role="status"><?= e($flash) ?></div><?php endif; ?>
<?php
}

function admin_footer(): void
{
    ?>
</div></main>
<script src="../js/jquery-3.7.1.min.js"></script>
<script>
  // Ask before destructive actions
  $(document).on('submit', 'form[data-confirm]', function (e) {
    if (!window.confirm($(this).data('confirm'))) e.preventDefault();
  });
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
