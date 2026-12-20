<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
start_admin_session();

if (!empty($_SESSION['admin_id'])) redirect('index.php');

$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    try {
        if (rate_limited('login', 8, 15)) {
            $error = 'Too many login attempts. Please wait 15 minutes and try again.';
        } else {
            $username = trim((string) ($_POST['username'] ?? ''));
            $password = (string) ($_POST['password'] ?? '');
            $q = db()->prepare('SELECT id, username, password_hash FROM admin_users WHERE username = ?');
            $q->execute([$username]);
            $user = $q->fetch();
            if ($user && password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $user['id'];
                $_SESSION['admin_user'] = $user['username'];
                $_SESSION['last_seen'] = time();
                if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                    db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
                }
                db()->prepare('UPDATE admin_users SET last_login = UTC_TIMESTAMP() WHERE id = ?')->execute([$user['id']]);
                redirect('index.php');
            }
            $error = 'Wrong username or password.';
        }
    } catch (Throwable $t) {
        $error = 'Could not connect to the database. Check includes/config.php.';
    }
}

admin_header('Log in');
?>
<div class="a-auth">
  <div class="a-card">
    <a class="brand" href="../index.php" style="margin-bottom:22px"><span class="logo">HW</span><span class="brand-text">Hans Wickramasinghe<small>ADMIN</small></span></a>
    <h1>Welcome back.</h1>
    <?php if (isset($_GET['expired'])): ?><p class="a-note">You were logged out after 2 hours of inactivity.</p><?php endif; ?>
    <?php if ($error): ?><p class="a-err" role="alert"><?= e($error) ?></p><?php endif; ?>
    <form method="post" class="a-form">
      <?= csrf_field() ?>
      <label>Username<input name="username" required autocomplete="username" autofocus></label>
      <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
      <button class="a-btn" type="submit">Log in →</button>
    </form>
  </div>
</div>
<?php admin_footer();
