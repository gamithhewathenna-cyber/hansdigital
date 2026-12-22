<?php
/** Download leads as CSV (uses the same filters as the Leads page). */
require dirname(__DIR__) . '/includes/bootstrap.php';
require __DIR__ . '/_layout.php';
require_admin();

$labels = status_labels();
$status = isset($_GET['status'], $labels[$_GET['status']]) ? $_GET['status'] : '';
$search = trim(mb_substr((string) ($_GET['q'] ?? ''), 0, 100));

$where = [];
$args = [];
if ($status !== '') { $where[] = 'status = ?'; $args[] = $status; }
if ($search !== '') {
    $where[] = '(name LIKE ? OR business_name LIKE ? OR email LIKE ? OR phone LIKE ? OR business_type LIKE ? OR website LIKE ?)';
    $like = '%' . addcslashes($search, '%_\\') . '%';
    array_push($args, $like, $like, $like, $like, $like, $like);
}
$sql = 'SELECT * FROM audit_leads ' . ($where ? 'WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY created_at DESC';
ensure_audit_schema();
$q = db()->prepare($sql);
$q->execute($args);

$cols = [
    'created_at' => 'Date (' . config('timezone') . ')', 'reference' => 'Reference', 'status' => 'Status',
    'name' => 'Name', 'business_name' => 'Business name', 'email' => 'Email', 'phone' => 'Phone',
    'business_type' => 'Business type', 'objective' => 'Objective', 'channels' => 'Channels', 'budget' => 'Monthly ad spend (old audit)',
    'challenge' => 'Challenge', 'tracking' => 'Data confidence (old audit)', 'website' => 'Website (old audit)', 'goals' => 'Goals (old audit)',
    'notes' => 'Notes', 'landing_page' => 'Landing page', 'referrer' => 'Referrer',
    'utm_source' => 'UTM source', 'utm_medium' => 'UTM medium', 'utm_campaign' => 'UTM campaign',
    'utm_content' => 'UTM content', 'utm_term' => 'UTM term',
];

// Stop spreadsheet apps from running cell text as a formula
$safe = function ($v): string {
    $v = (string) $v;
    return ($v !== '' && strpbrk($v[0], "=+-@\t\r") !== false) ? "'" . $v : $v;
};

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="audit-leads-' . date('Y-m-d') . '.csv"');
header('Cache-Control: no-store');

$out = fopen('php://output', 'w');
fwrite($out, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows symbols correctly
fputcsv($out, array_values($cols));
while ($r = $q->fetch()) {
    $row = [];
    foreach (array_keys($cols) as $k) {
        $v = $r[$k] ?? '';
        if ($k === 'created_at') $v = local_time($v, 'Y-m-d H:i');
        if ($k === 'channels') $v = implode(', ', json_decode((string) $v, true) ?: []);
        if ($k === 'status') $v = $labels[$v] ?? $v;
        $row[] = $safe($v);
    }
    fputcsv($out, $row);
}
fclose($out);
