<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$fields = [
    'booking_url' => ['Booking link', 'https://calendly.com/your-name/30min', 'Your Calendly or Google Calendar booking page. Leave empty to show the audit button instead.'],
    'email'       => ['Public email', 'hello@yourdomain.com.au', 'Shown as an email link in the footer and hero.'],
    'linkedin'    => ['LinkedIn URL', 'https://www.linkedin.com/in/your-name', ''],
    'instagram'   => ['Instagram URL', 'https://www.instagram.com/your-name', ''],
    'gtm_id'      => ['Google Tag Manager ID', 'GTM-XXXXXXX', 'Loads GTM / GA4 on every page.'],
    'site_url'    => ['Live website address', 'https://hanswickramasinghe.com.au', 'Used for canonical links and Google structured data.'],
];
$errors = [];
$current = settings();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $new = [];
    foreach ($fields as $key => $_) $new[$key] = trim((string) ($_POST[$key] ?? ''));

    foreach (['booking_url', 'linkedin', 'instagram', 'site_url'] as $k) {
        if ($new[$k] !== '' && !is_https_url($new[$k])) $errors[] = $fields[$k][0] . ' must start with https://';
    }
    if ($new['email'] !== '' && !filter_var($new['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Public email is not a valid email address.';
    if ($new['gtm_id'] !== '' && !preg_match('/^GTM-[A-Z0-9]+$/', $new['gtm_id'])) $errors[] = 'Google Tag Manager ID must look like GTM-XXXXXXX.';

    // ---- Photo upload (JPG, PNG or WebP, up to 5 MB) ----
    $photo = $current['photo'];
    if (!empty($_POST['remove_photo'])) $photo = '';
    $file = $_FILES['photo'] ?? null;
    if ($file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The photo could not be uploaded (it may be larger than your server allows).';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'The photo must be 5 MB or smaller.';
        } elseif (!$info || !isset($types[$info['mime']])) {
            $errors[] = 'The photo must be a JPG, PNG or WebP image.';
        } else {
            $name = 'hans-' . bin2hex(random_bytes(6)) . '.' . $types[$info['mime']];
            $dir = APP_ROOT . '/assets/uploads';
            if (!is_dir($dir)) @mkdir($dir, 0755, true);
            if (move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
                @chmod($dir . '/' . $name, 0644);
                $photo = 'assets/uploads/' . $name;
            } else {
                $errors[] = 'The photo could not be saved. Check that assets/uploads is writable (permissions 755).';
            }
        }
    }

    if (!$errors) {
        $new['photo'] = $photo;
        $stmt = db()->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($new as $k => $v) $stmt->execute([$k, $v]);
        // Remove the old photo file if it was replaced
        if ($current['photo'] !== $photo && str_starts_with($current['photo'], 'assets/uploads/')) {
            @unlink(APP_ROOT . '/assets/uploads/' . basename($current['photo']));
        }
        flash('Settings saved. Changes are live on the website now.');
        redirect('settings.php');
    }
    $current = array_merge($current, $new);
}

admin_header('Site settings', 'settings', $user);
if (!db_ready_or_message()) { admin_footer(); exit; }
?>
<div class="a-head"><div><p class="label">Website</p><h1>Site settings</h1></div></div>
<?php foreach ($errors as $err): ?><p class="a-err" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<form method="post" enctype="multipart/form-data" class="a-grid">
  <?= csrf_field() ?>
  <section class="a-card">
    <h2>Links &amp; tracking</h2>
    <div class="a-form">
      <?php foreach ($fields as $key => [$label, $ph, $help]): ?>
        <label><?= e($label) ?>
          <input name="<?= e($key) ?>" value="<?= e($current[$key]) ?>" placeholder="<?= e($ph) ?>" <?= $key === 'email' ? 'type="email"' : '' ?>>
          <?php if ($help): ?><small><?= e($help) ?></small><?php endif; ?>
        </label>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="a-card">
    <h2>Portrait photo</h2>
    <p class="a-muted">Shown in the hero arch and the About section. A tall photo (about 4:5) works best.</p>
    <div class="a-photo">
      <?php if ($current['photo'] !== ''): ?>
        <img src="../<?= e($current['photo']) ?>" alt="Current portrait">
      <?php else: ?>
        <div class="a-photo-empty">HW.</div>
      <?php endif; ?>
    </div>
    <div class="a-form">
      <label>Upload new photo<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG or WebP, up to 5 MB.</small></label>
      <?php if ($current['photo'] !== ''): ?><label class="a-check"><input type="checkbox" name="remove_photo" value="1"> Remove photo (show HW. placeholder)</label><?php endif; ?>
    </div>
    <button class="a-btn" type="submit" style="margin-top:20px">Save settings</button>
  </section>
</form>
<?php admin_footer();
