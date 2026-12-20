<?php
/**
 * One-time setup: creates the first admin account.
 * Stops working automatically as soon as an admin exists.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
start_admin_session();

$errors = [];
$done = false;

try {
    $hasAdmin = (int) db()->query('SELECT COUNT(*) FROM admin_users')->fetchColumn() > 0;
    db()->query('SELECT 1 FROM audit_leads LIMIT 1');
} catch (Throwable $t) {
    admin_header('Setup');
    echo '<div class="a-auth">';
    db_ready_or_message();
    echo '</div>';
    admin_footer();
    exit;
}

if (!$hasAdmin && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm  = (string) ($_POST['confirm'] ?? '');

    if (!preg_match('/^[A-Za-z0-9_.@-]{3,60}$/', $username)) $errors[] = 'Username must be 3–60 letters, numbers or _ . @ -';
    if (strlen($password) < 10) $errors[] = 'Password must be at least 10 characters.';
    if ($password !== $confirm) $errors[] = 'The two passwords do not match.';

    if (!$errors) {
        $pdo = db();
        $pdo->beginTransaction();
        // Re-check inside the transaction so two people can't both create the first admin
        if ((int) $pdo->query('SELECT COUNT(*) FROM admin_users FOR UPDATE')->fetchColumn() === 0) {
            $pdo->prepare('INSERT INTO admin_users (username, password_hash) VALUES (?, ?)')
                ->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
            $done = true;
        }
        $pdo->commit();
        $hasAdmin = true;
    }
}

admin_header('Setup');
?>
<div class="a-auth">
<div class="a-card">
  <p class="label">Admin setup</p>
  <?php if ($done): ?>
    <h1>Admin account created.</h1>
    <p>You can now log in. For extra safety, delete <code>admin/setup.php</code> in cPanel File Manager (it is already locked now that an admin exists).</p>
    <a class="a-btn" href="login.php">Go to login →</a>
  <?php elseif ($hasAdmin): ?>
    <h1>Setup is already complete.</h1>
    <p>An admin account exists, so this page is locked. Use the login page instead.</p>
    <a class="a-btn" href="login.php">Go to login →</a>
  <?php else: ?>
    <h1>Create your admin account</h1>
    <p>The database is connected. Choose a username and a strong password (10+ characters).</p>
    <?php foreach ($errors as $err): ?><p class="a-err"><?= e($err) ?></p><?php endforeach; ?>
    <form method="post" class="a-form" autocomplete="off">
      <?= csrf_field() ?>
      <label>Username<input name="username" required maxlength="60" value="<?= e($_POST['username'] ?? '') ?>"></label>
      <label>Password<input type="password" name="password" required minlength="10" autocomplete="new-password"></label>
      <label>Confirm password<input type="password" name="confirm" required minlength="10" autocomplete="new-password"></label>
      <button class="a-btn" type="submit">Create admin account</button>
    </form>
  <?php endif; ?>
</div>
</div>
<?php admin_footer();
