<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$errors = [];
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $currentPw = (string) ($_POST['current'] ?? '');
    $newPw = (string) ($_POST['new'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    $q = db()->prepare('SELECT password_hash FROM admin_users WHERE id = ?');
    $q->execute([$user['id']]);
    $hash = (string) $q->fetchColumn();

    if (!password_verify($currentPw, $hash)) $errors[] = 'Your current password is wrong.';
    if (strlen($newPw) < 10) $errors[] = 'The new password must be at least 10 characters.';
    if ($newPw !== $confirm) $errors[] = 'The two new passwords do not match.';

    if (!$errors) {
        db()->prepare('UPDATE admin_users SET password_hash = ? WHERE id = ?')->execute([password_hash($newPw, PASSWORD_DEFAULT), $user['id']]);
        session_regenerate_id(true);
        flash('Password changed.');
        redirect('password.php');
    }
}

admin_header('Password', 'password', $user);
?>
<div class="a-head"><div><p class="label">Account</p><h1>Change password</h1></div></div>
<div class="a-card" style="max-width:560px">
  <?php foreach ($errors as $err): ?><p class="a-err" role="alert"><?= e($err) ?></p><?php endforeach; ?>
  <form method="post" class="a-form">
    <?= csrf_field() ?>
    <label>Current password<input type="password" name="current" required autocomplete="current-password"></label>
    <label>New password<input type="password" name="new" required minlength="10" autocomplete="new-password"><small>At least 10 characters.</small></label>
    <label>Confirm new password<input type="password" name="confirm" required minlength="10" autocomplete="new-password"></label>
    <button class="a-btn" type="submit">Change password</button>
  </form>
</div>
<?php admin_footer();
