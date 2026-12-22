<?php
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
$user = require_admin();

$labels  = status_labels();
$status  = isset($_GET['status'], $labels[$_GET['status']]) ? $_GET['status'] : '';
$search  = trim(mb_substr((string) ($_GET['q'] ?? ''), 0, 100));
$pageNo  = max(1, (int) ($_GET['p'] ?? 1));
$perPage = 25;

/** Builds the WHERE clause shared by the list and CSV export. */
function lead_filters(string $status, string $search): array
{
    $where = [];
    $args = [];
    if ($status !== '') { $where[] = 'status = ?'; $args[] = $status; }
    if ($search !== '') {
        $where[] = '(name LIKE ? OR business_name LIKE ? OR email LIKE ? OR phone LIKE ? OR business_type LIKE ? OR website LIKE ?)';
        $like = '%' . addcslashes($search, '%_\\') . '%';
        array_push($args, $like, $like, $like, $like, $like, $like);
    }
    return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $args];
}

admin_header('Leads', 'leads', $user);
if (!db_ready_or_message()) { admin_footer(); exit; }
ensure_audit_schema();

$pdo = db();
$stats = $pdo->query(
    "SELECT COUNT(*) total,
            SUM(status = 'new') new_count,
            SUM(created_at > UTC_TIMESTAMP() - INTERVAL 7 DAY) week_count,
            SUM(status = 'won') won_count
     FROM audit_leads"
)->fetch();

[$whereSql, $args] = lead_filters($status, $search);
$count = $pdo->prepare("SELECT COUNT(*) FROM audit_leads $whereSql");
$count->execute($args);
$total = (int) $count->fetchColumn();
$pages = max(1, (int) ceil($total / $perPage));
$pageNo = min($pageNo, $pages);

$list = $pdo->prepare(
    "SELECT id, name, business_name, email, phone, business_type, objective, status, email_sent, created_at
     FROM audit_leads $whereSql ORDER BY created_at DESC, id DESC LIMIT $perPage OFFSET " . (($pageNo - 1) * $perPage)
);
$list->execute($args);
$rows = $list->fetchAll();

$qs = fn(array $extra) => '?' . http_build_query(array_filter(array_merge(['status' => $status, 'q' => $search], $extra), fn($v) => $v !== '' && $v !== null));
?>
<div class="a-head">
  <div><p class="label">Leads</p><h1>Audit leads</h1></div>
  <a class="a-btn" href="export.php<?= e($qs([])) ?>">Export CSV ↓</a>
</div>

<div class="a-stats">
  <div class="a-stat"><strong><?= (int) $stats['total'] ?></strong><span>Total leads</span></div>
  <div class="a-stat hot"><strong><?= (int) $stats['new_count'] ?></strong><span>New, not contacted</span></div>
  <div class="a-stat"><strong><?= (int) $stats['week_count'] ?></strong><span>Last 7 days</span></div>
  <div class="a-stat"><strong><?= (int) $stats['won_count'] ?></strong><span>Won</span></div>
</div>

<form class="a-filters" method="get">
  <input type="search" name="q" value="<?= e($search) ?>" placeholder="Search name, business, email or phone" aria-label="Search leads">
  <select name="status" aria-label="Filter by status">
    <option value="">All statuses</option>
    <?php foreach ($labels as $k => $v): ?><option value="<?= e($k) ?>"<?= $k === $status ? ' selected' : '' ?>><?= e($v) ?></option><?php endforeach; ?>
  </select>
  <button class="a-btn dark" type="submit">Filter</button>
  <?php if ($status !== '' || $search !== ''): ?><a class="a-link" href="leads.php">Clear</a><?php endif; ?>
</form>

<?php if (!$rows): ?>
  <div class="a-card a-empty">
    <h2><?= $total === 0 && $status === '' && $search === '' ? 'No leads yet.' : 'No leads match this filter.' ?></h2>
    <p>New performance audit requests from the website will appear here.</p>
  </div>
<?php else: ?>
  <div class="a-table-wrap">
    <table class="a-table">
      <thead><tr><th>Date</th><th>Name</th><th>Contact</th><th>Business</th><th>Wants</th><th>Status</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td data-l="Date"><?= e(local_time($r['created_at'], 'j M Y')) ?><small><?= e(local_time($r['created_at'], 'g:i a')) ?></small></td>
          <td data-l="Name"><a class="a-strong" href="lead.php?id=<?= (int) $r['id'] ?>"><?= e($r['name']) ?></a></td>
          <td data-l="Contact"><?= e($r['email']) ?><?php if ($r['phone'] !== ''): ?><small><?= e($r['phone']) ?></small><?php endif; ?></td>
          <td data-l="Business"><?= $r['business_name'] !== '' ? e($r['business_name']) . '<small>' . e($r['business_type']) . '</small>' : e($r['business_type']) ?></td>
          <td data-l="Wants"><?= e($r['objective']) ?></td>
          <td data-l="Status"><?= status_badge($r['status']) ?><?php if (!$r['email_sent']): ?><small class="a-warn" title="The notification or acknowledgement email could not be sent">Email not sent</small><?php endif; ?></td>
          <td><a class="a-go" href="lead.php?id=<?= (int) $r['id'] ?>" aria-label="Open lead">→</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php if ($pages > 1): ?>
    <nav class="a-pages" aria-label="Pages">
      <?php if ($pageNo > 1): ?><a href="<?= e($qs(['p' => $pageNo - 1])) ?>">← Newer</a><?php endif; ?>
      <span>Page <?= $pageNo ?> of <?= $pages ?> · <?= $total ?> leads</span>
      <?php if ($pageNo < $pages): ?><a href="<?= e($qs(['p' => $pageNo + 1])) ?>">Older →</a><?php endif; ?>
    </nav>
  <?php endif; ?>
<?php endif; ?>
<?php admin_footer();
