<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$labels = status_labels();

// ---- Save status / notes, or delete ----
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action === 'update') {
        $status = (string) ($_POST['status'] ?? '');
        $notes = mb_substr((string) ($_POST['notes'] ?? ''), 0, 10000);
        if (isset($labels[$status])) {
            db()->prepare('UPDATE audit_leads SET status = ?, notes = ? WHERE id = ?')->execute([$status, $notes, $id]);
            flash('Lead updated.');
        }
        redirect('lead.php?id=' . $id);
    }
    if ($action === 'delete') {
        db()->prepare('DELETE FROM audit_leads WHERE id = ?')->execute([$id]);
        flash('Lead deleted permanently.');
        redirect('leads.php');
    }
}

ensure_audit_schema();
$q = db()->prepare('SELECT * FROM audit_leads WHERE id = ?');
$q->execute([$id]);
$lead = $q->fetch();

admin_header($lead ? $lead['name'] : 'Lead not found', 'leads', $user);

if (!$lead) {
    echo '<div class="a-card a-empty"><h2>Lead not found.</h2><p><a class="a-link" href="leads.php">← Back to leads</a></p></div>';
    admin_footer();
    exit;
}

$questions = require dirname(__DIR__) . '/includes/questions.php';
$channels = json_decode($lead['channels'], true) ?: [];
$first = preg_split('/\s+/', $lead['name'])[0];
$mailto = 'mailto:' . rawurlencode($lead['email'])
    . '?subject=' . rawurlencode('Your free performance audit')
    . '&body=' . rawurlencode("Hi $first,\n\n");
?>
<a class="a-link" href="leads.php">← All leads</a>
<div class="a-head">
  <div>
    <p class="label">Lead · <?= e(local_time($lead['created_at'])) ?></p>
    <h1><?= e($lead['name']) ?></h1>
    <p class="a-sub"><?= status_badge($lead['status']) ?> <span>Ref <?= e($lead['reference']) ?></span></p>
  </div>
  <a class="a-btn" href="<?= e($mailto) ?>">Reply by email ↗</a>
</div>

<div class="a-grid">
  <div class="a-col">
    <section class="a-card">
      <h2>Contact</h2>
      <dl class="a-dl">
        <?php if (($lead['business_name'] ?? '') !== ''): ?><dt>Business</dt><dd><strong><?= e($lead['business_name']) ?></strong></dd><?php endif; ?>
        <dt>Email</dt><dd><a class="a-link" href="mailto:<?= e($lead['email']) ?>"><?= e($lead['email']) ?></a></dd>
        <dt>Phone</dt><dd><?= $lead['phone'] !== '' ? '<a class="a-link" href="tel:' . e(preg_replace('/[^0-9+]/', '', $lead['phone'])) . '">' . e($lead['phone']) . '</a>' : '<span class="a-muted">Not provided</span>' ?></dd>
        <dt>Emails</dt><dd><?= $lead['email_sent'] ? 'Notification and acknowledgement sent' : '<span class="a-warn">Not sent — reply to this lead manually</span>' ?></dd>
      </dl>
    </section>

    <section class="a-card">
      <h2>Audit answers</h2>
      <dl class="a-dl">
        <?php $n = 1; foreach ($questions as $key => $qq): ?>
          <dt><span class="a-num"><?= $n++ ?></span><?= e($qq['label']) ?></dt>
          <dd>
            <?php if ($key === 'channels'): ?>
              <span class="a-chips"><?php foreach ($channels as $c): ?><span><?= e($c) ?></span><?php endforeach; ?></span>
            <?php elseif (($lead[$key] ?? '') === '' || $lead[$key] === null): ?>
              <span class="a-muted">Skipped</span>
            <?php else: ?>
              <?= nl2br(e($lead[$key])) ?>
            <?php endif; ?>
          </dd>
        <?php endforeach; ?>
      </dl>
    </section>

    <?php // Leads from the old 9-question audit also have these answers
    $old = array_filter(['budget' => 'Monthly ad spend', 'tracking' => 'Confidence in data', 'website' => 'Website / social links', 'goals' => 'Goals (3–6 months)'], fn($k) => trim((string) ($lead[$k] ?? '')) !== '', ARRAY_FILTER_USE_KEY);
    if ($old): ?>
    <section class="a-card">
      <h2>Earlier audit questions</h2>
      <dl class="a-dl">
        <?php foreach ($old as $key => $label): ?>
          <dt><?= e($label) ?></dt>
          <dd>
            <?php if ($key === 'website'): ?>
              <?php foreach (preg_split('/[\s,]+/', $lead['website']) as $part): if ($part === '') continue; ?>
                <?php $url = preg_match('~^https?://~i', $part) ? $part : 'https://' . $part; ?>
                <?php if (filter_var($url, FILTER_VALIDATE_URL)): ?><a class="a-link" href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer nofollow"><?= e($part) ?> ↗</a><br><?php else: ?><?= e($part) ?><br><?php endif; ?>
              <?php endforeach; ?>
            <?php else: ?><?= nl2br(e($lead[$key])) ?><?php endif; ?>
          </dd>
        <?php endforeach; ?>
      </dl>
    </section>
    <?php endif; ?>
  </div>

  <div class="a-col">
    <section class="a-card dark">
      <h2>Follow-up</h2>
      <form method="post" class="a-form">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $lead['id'] ?>"><input type="hidden" name="action" value="update">
        <label>Status
          <select name="status"><?php foreach ($labels as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $lead['status'] ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?></select>
        </label>
        <label>Private notes<textarea name="notes" rows="7" placeholder="Call notes, next steps, proposal sent…"><?= e($lead['notes'] ?? '') ?></textarea></label>
        <button class="a-btn" type="submit">Save changes</button>
      </form>
      <p class="a-muted a-small">Last updated <?= e(local_time($lead['updated_at'])) ?></p>
    </section>

    <section class="a-card">
      <h2>Where they came from</h2>
      <dl class="a-dl">
        <?php $any = false; foreach (['landing_page' => 'Landing page', 'referrer' => 'Referrer', 'utm_source' => 'UTM source', 'utm_medium' => 'UTM medium', 'utm_campaign' => 'UTM campaign', 'utm_content' => 'UTM content', 'utm_term' => 'UTM term'] as $k => $lbl): if ($lead[$k] === '') continue; $any = true; ?>
          <dt><?= e($lbl) ?></dt><dd><?= e($lead[$k]) ?></dd>
        <?php endforeach; ?>
        <?php if (!$any): ?><dd class="a-muted">No campaign information recorded.</dd><?php endif; ?>
      </dl>
    </section>

    <form method="post" class="a-danger" data-confirm="Delete this lead permanently? This cannot be undone.">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $lead['id'] ?>"><input type="hidden" name="action" value="delete">
      <button type="submit" class="a-btn ghost small">Delete lead permanently</button>
    </form>
  </div>
</div>
<?php admin_footer();
