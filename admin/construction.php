<?php
/** Switch the public "under construction" page on or off, and edit its text. */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$errors = [];
$current = settings();

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $new = [
        'maintenance'         => !empty($_POST['maintenance']) ? '1' : '0',
        'maintenance_title'   => mb_substr(trim((string) ($_POST['maintenance_title'] ?? '')), 0, 120),
        'maintenance_message' => mb_substr(trim((string) ($_POST['maintenance_message'] ?? '')), 0, 900),
    ];
    try {
        save_settings($new);
        flash($new['maintenance'] === '1'
            ? 'Under construction is ON. Visitors now see the coming-soon page.'
            : 'Under construction is OFF. Your website is live for everyone.');
        redirect('construction.php');
    } catch (Throwable $t) {
        $errors[] = 'Could not save. Check that the database is set up.';
        $current = array_merge($current, $new);
    }
}

admin_header('Under construction', 'construction', $user);
if (!db_ready_or_message()) { admin_footer(); exit; }
$on = $current['maintenance'] === '1';
?>
<div class="a-head">
  <div><p class="label">Website</p><h1>Under construction</h1></div>
  <a class="a-btn ghost" href="../index.php?preview=construction" target="_blank" rel="noopener">Preview page ↗</a>
</div>
<?php foreach ($errors as $err): ?><p class="a-err" role="alert"><?= e($err) ?></p><?php endforeach; ?>

<form method="post" class="a-grid">
  <?= csrf_field() ?>
  <section class="a-card">
    <h2>Status</h2>
    <label class="a-switch">
      <input type="checkbox" name="maintenance" value="1"<?= $on ? ' checked' : '' ?>>
      <span class="a-switch-ui" aria-hidden="true"></span>
      <span><strong>Show the under construction page to visitors</strong><small>Visitors see a coming-soon page instead of the website, and the audit form is closed. You still see the full site while you're logged in.</small></span>
    </label>

    <h2 style="margin-top:28px">Page text</h2>
    <div class="a-form">
      <label>Headline
        <input name="maintenance_title" maxlength="120" value="<?= e($current['maintenance_title']) ?>" placeholder="Something new is on the way.">
        <small>Leave empty to use the default shown above.</small>
      </label>
      <label>Message
        <textarea name="maintenance_message" rows="5" maxlength="900" placeholder="My new website is being built right now. It won't be long. In the meantime, feel free to get in touch."><?= e($current['maintenance_message']) ?></textarea>
      </label>
      <button class="a-btn" type="submit">Save</button>
    </div>
  </section>

  <section class="a-card dark">
    <h2>How it works</h2>
    <ul class="a-steps">
      <li><b>On:</b> every public page shows the coming-soon page. Search engines are told the site is temporarily unavailable, so the page won't be indexed.</li>
      <li><b>You:</b> while logged in, you browse the real website with an orange notice bar at the top.</li>
      <li><b>Contact links:</b> the email, LinkedIn and Instagram from <a class="a-link" href="settings.php">Site settings</a> appear on the page, plus your photo if one is uploaded.</li>
      <li><b>Off:</b> the website is live for everyone again.</li>
    </ul>
  </section>
</form>
<?php admin_footer();
