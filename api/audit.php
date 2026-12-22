<?php
/**
 * POST api/audit.php
 * Receives the 6-question performance audit (JSON), validates it,
 * saves it to MySQL, then emails the owner and the visitor.
 * Always answers JSON: { ok: true, id } or { ok: false, message }.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $data): void
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'message' => 'Method not allowed.']);
}

// Closed to visitors while the site is under construction (admins can still test it)
if (under_construction() && !admin_is_logged_in()) {
    respond(503, ['ok' => false, 'message' => 'The website is under construction. Please try again soon.']);
}

// Only accept requests sent from this website
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if ($origin !== '' && strtolower((string) parse_url($origin, PHP_URL_HOST)) !== strtolower(preg_replace('/:\d+$/', '', $_SERVER['HTTP_HOST'] ?? ''))) {
    respond(403, ['ok' => false, 'message' => 'Invalid request origin.']);
}

$raw = file_get_contents('php://input', false, null, 0, 24001);
if ($raw === false || strlen($raw) > 24000) respond(413, ['ok' => false, 'message' => 'Request too large.']);
$body = json_decode($raw, true);
if (!is_array($body)) respond(400, ['ok' => false, 'message' => 'Invalid request.']);

$bad = ['ok' => false, 'message' => 'Please check your answers and contact details.'];

// Honeypot: real people never fill this hidden field
if (!empty($body['company_fax'])) respond(400, $bad);

/* ---------------- Validate ---------------- */

$str = function ($v, int $max): string {
    if (!is_string($v)) return '';
    $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $v) ?? '');
    return mb_substr($v, 0, $max);
};

$contact = is_array($body['contact'] ?? null) ? $body['contact'] : [];
$answers = is_array($body['answers'] ?? null) ? $body['answers'] : [];
$attrib  = is_array($body['attribution'] ?? null) ? $body['attribution'] : [];

$name     = $str($contact['name'] ?? '', 120);
$business = $str($contact['business'] ?? '', 200);
$email    = $str($contact['email'] ?? '', 254);
$phone    = $str($contact['phone'] ?? '', 60);
if ($name === '' || $business === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) respond(400, $bad);
// Phone: digits, spaces, + ( ) - only, with at least 8 digits
if (!preg_match('/^[0-9+()\s-]+$/', $phone) || strlen(preg_replace('/\D/', '', $phone)) < 8) {
    respond(400, ['ok' => false, 'message' => 'Please enter a valid phone number.']);
}

$questions = require dirname(__DIR__) . '/includes/questions.php';
$clean = [];
foreach ($questions as $key => $q) {
    $value = $answers[$key] ?? null;
    if (!empty($q['multi'])) {
        if (!is_array($value) || !$value || count($value) > count($q['options'])) respond(400, $bad);
        $list = [];
        foreach ($value as $v) {
            if (!is_string($v) || !in_array($v, $q['options'], true)) respond(400, $bad);
            $list[] = $v;
        }
        $list = array_values(array_unique($list));
        // "I'm not actively marketing" / "I'm not sure" can't be combined with other answers
        if (count($list) > 1 && array_intersect($list, $q['exclusive'] ?? [])) respond(400, $bad);
        $clean[$key] = $list;
    } else {
        if (!is_string($value) || !in_array($value, $q['options'], true)) respond(400, $bad);
        $clean[$key] = $value;
    }
}

$attribution = [];
foreach (['landing_page', 'referrer', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $k) {
    $attribution[$k] = $str($attrib[$k] ?? '', 300);
}

/* ---------------- Save ---------------- */

try {
    if (rate_limited('audit', 10, 10)) {
        respond(429, ['ok' => false, 'message' => 'Too many requests. Please try again later.']);
    }

    ensure_audit_schema();
    $reference = uuid4();
    $stmt = db()->prepare(
        'INSERT INTO audit_leads
         (reference, name, business_name, email, phone, business_type, objective, channels, budget, challenge, tracking, website, goals,
          landing_page, referrer, utm_source, utm_medium, utm_campaign, utm_content, utm_term, ip_hash)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)'
    );
    $stmt->execute([
        $reference, $name, $business, $email, $phone,
        $clean['business_type'], $clean['objective'], json_encode($clean['channels'], JSON_UNESCAPED_UNICODE),
        '', $clean['challenge'], '', '', '', // budget, tracking, website, goals: questions from the old 9-question audit
        $attribution['landing_page'], $attribution['referrer'], $attribution['utm_source'], $attribution['utm_medium'],
        $attribution['utm_campaign'], $attribution['utm_content'], $attribution['utm_term'], client_ip_hash(),
    ]);
    $leadId = (int) db()->lastInsertId();
} catch (Throwable $t) {
    error_log('Audit save failed: ' . $t->getMessage());
    respond(502, ['ok' => false, 'message' => 'We could not receive your request. Please try again.']);
}

/* ---------------- Email (after saving, so no lead is ever lost) ---------------- */

$lines = [];
foreach ($questions as $key => $q) {
    $v = $clean[$key];
    $lines[] = $q['label'] . ': ' . (is_array($v) ? implode(', ', $v) : ($v !== '' ? $v : 'Not provided'));
}
$attrLines = [];
foreach ($attribution as $k => $v) if ($v !== '') $attrLines[] = $k . ': ' . $v;

$ownerText = "New performance audit request\n"
    . "Reference: $reference\n\n"
    . "Name: $name\nBusiness: $business\nEmail: $email\nPhone: $phone\n\n"
    . implode("\n", $lines) . "\n\n"
    . "Attribution:\n" . ($attrLines ? implode("\n", $attrLines) : 'None') . "\n";

$first = preg_split('/\s+/', $name)[0];
$visitorText = "Hi $first,\n\n"
    . "Thanks for telling me about your business.\n\n"
    . "I'll review your information to better understand your business, current marketing activities and potential opportunities. I'll be in touch to discuss what could work better for you.\n\n"
    . "Hans Wickramasinghe\nCEO & Chief Strategist, Hans Digital\n";

$sentOwner   = send_mail((string) config('mail_to'), 'New performance audit request: ' . $name . ' (' . $business . ')', $ownerText, $email);
$sentVisitor = send_mail($email, 'Your Free Performance Audit | Hans Digital', $visitorText, (string) config('mail_to'));

if ($sentOwner && $sentVisitor) {
    db()->prepare('UPDATE audit_leads SET email_sent = 1 WHERE id = ?')->execute([$leadId]);
} else {
    error_log('Audit email failed for lead ' . $reference);
}

respond(201, ['ok' => true, 'id' => $reference]);
