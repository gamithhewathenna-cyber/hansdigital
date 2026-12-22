<?php
/** Admin dashboard: overview of leads, website status and setup. */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

admin_header('Dashboard', 'dashboard', $user);
if (!db_ready_or_message()) { admin_footer(); exit; }

$pdo = db();
$stats = $pdo->query(
    "SELECT COUNT(*) total,
            SUM(status = 'new') new_count,
            SUM(created_at > UTC_TIMESTAMP() - INTERVAL 7 DAY) week_count,
            SUM(status = 'won') won_count
     FROM audit_leads"
)->fetch();

$byStatus = array_fill_keys(array_keys(status_labels()), 0);
foreach ($pdo->query('SELECT status, COUNT(*) n FROM audit_leads GROUP BY status') as $r) $byStatus[$r['status']] = (int) $r['n'];
$totalLeads = max(1, array_sum($byStatus));

ensure_audit_schema();
$recent = $pdo->query('SELECT id, name, business_name, email, business_type, status, created_at FROM audit_leads ORDER BY created_at DESC, id DESC LIMIT 6')->fetchAll();

$s = settings();
$building = under_construction();
$checklist = [
    ['Portrait photo uploaded', $s['photo'] !== '', 'settings.php'],
    ['Booking link added', $s['booking_url'] !== '', 'settings.php'],
    ['Public email added', $s['email'] !== '', 'settings.php'],
    ['LinkedIn or Instagram added', $s['linkedin'] !== '' || $s['instagram'] !== '', 'settings.php'],
    ['Google Tag Manager connected', $s['gtm_id'] !== '', 'settings.php'],
    ['Live website address set', $s['site_url'] !== '', 'settings.php'],
];
$done = count(array_filter($checklist, fn($c) => $c[1]));

$hour = (int) local_time(gmdate('Y-m-d H:i:s'), 'G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
?>
<div class="a-head">
  <div><p class="label">Dashboard</p><h1><?= e($greeting) ?>, <?= e($user['username']) ?>.</h1></div>
  <a class="a-btn" href="leads.php">View all leads →</a>
</div>

<div class="a-status <?= $building ? 'warn' : 'ok' ?>">
  <div>
    <strong><?= $building ? 'Your website is under construction.' : 'Your website is live.' ?></strong>
    <span><?= $building ? 'Visitors see the coming-soon page. You can still see the full site while you are logged in.' : 'Visitors can see the full website and request audits.' ?></span>
  </div>
  <a class="a-btn <?= $building ? 'dark' : 'ghost' ?> small" href="construction.php"><?= $building ? 'Manage' : 'Switch to under construction' ?></a>
</div>

<div class="a-stats">
  <div class="a-stat"><strong><?= (int) $stats['total'] ?></strong><span>Total leads</span></div>
  <div class="a-stat hot"><strong><?= (int) $stats['new_count'] ?></strong><span>New, not contacted</span></div>
  <div class="a-stat"><strong><?= (int) $stats['week_count'] ?></strong><span>Last 7 days</span></div>
  <div class="a-stat"><strong><?= (int) $stats['won_count'] ?></strong><span>Won</span></div>
</div>

<div class="a-grid">
  <section class="a-card">
    <div class="a-card-head"><h2>Recent leads</h2><a class="a-link" href="leads.php">See all</a></div>
    <?php if (!$recent): ?>
      <p class="a-muted">No leads yet. New performance audit requests from the website will appear here.</p>
    <?php else: ?>
      <ul class="a-list">
        <?php foreach ($recent as $r): ?>
          <li>
            <a href="lead.php?id=<?= (int) $r['id'] ?>">
              <span class="a-avatar"><?= e(strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
              <span class="a-list-main"><strong><?= e($r['name']) ?></strong><small><?= e($r['business_name'] !== '' ? $r['business_name'] : $r['business_type']) ?> · <?= e(local_time($r['created_at'], 'j M, g:i a')) ?></small></span>
              <?= status_badge($r['status']) ?>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </section>

  <div class="a-col">
    <section class="a-card">
      <h2>Leads by status</h2>
      <div class="a-bars">
        <?php foreach (status_labels() as $k => $label): ?>
          <div class="a-barrow">
            <span><?= e($label) ?></span>
            <div class="a-bartrack"><i class="s-<?= e($k) ?>" style="width:<?= round($byStatus[$k] / $totalLeads * 100) ?>%"></i></div>
            <b><?= $byStatus[$k] ?></b>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="a-card">
      <div class="a-card-head"><h2>Website setup</h2><span class="a-muted"><?= $done ?> of <?= count($checklist) ?> done</span></div>
      <ul class="a-check-list">
        <?php foreach ($checklist as [$label, $ok, $href]): ?>
          <li class="<?= $ok ? 'ok' : '' ?>"><i aria-hidden="true"><?= $ok ? '✓' : '' ?></i><?php if ($ok): ?><?= e($label) ?><?php else: ?><a class="a-link" href="<?= e($href) ?>"><?= e($label) ?></a><?php endif; ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="a-card">
      <h2>Quick actions</h2>
      <div class="a-quick">
        <a href="export.php">Export leads (CSV)</a>
        <a href="settings.php">Edit site settings</a>
        <a href="construction.php">Under construction page</a>
        <a href="../index.php" target="_blank" rel="noopener">View website ↗</a>
      </div>
    </section>
  </div>
</div>
<?php admin_footer();
