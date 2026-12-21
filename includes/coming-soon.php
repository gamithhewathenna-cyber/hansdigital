<?php
/**
 * "Under construction" page shown to visitors while it is switched on in
 * Admin > Under construction. Logged-in admins still see the full site.
 * Expects $s (settings) and $preview (true when an admin previews it).
 */
$csTitle   = trim($s['maintenance_title'] ?? '') !== '' ? $s['maintenance_title'] : 'Something new is on the way.';
$csMessage = trim($s['maintenance_message'] ?? '') !== '' ? $s['maintenance_message']
    : "My new website is being built right now. It won't be long. In the meantime, feel free to get in touch.";

$csLinks = [];
if (filter_var($s['email'] ?? '', FILTER_VALIDATE_EMAIL)) $csLinks[] = ['mailto:' . $s['email'], $s['email']];
if (is_https_url($s['linkedin'] ?? '')) $csLinks[] = [$s['linkedin'], 'LinkedIn'];
if (is_https_url($s['instagram'] ?? '')) $csLinks[] = [$s['instagram'], 'Instagram'];
$csPhoto = ($s['photo'] ?? '') !== '' && str_starts_with($s['photo'], 'assets/uploads/') ? $s['photo'] : '';

if (empty($preview)) {
    // 503 tells Google the site is temporarily unavailable (it won't index this page)
    http_response_code(503);
    header('Retry-After: 86400');
}
header('Cache-Control: no-store');
?><!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex">
<title>Coming soon | Hans Wickramasinghe</title>
<meta name="theme-color" content="#19110b">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=Urbanist:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="css/style.css">
<style>
  body.cs { min-height: 100vh; display: flex; flex-direction: column; background: var(--espresso); color: var(--ivory); }
  .cs-preview { background: var(--amber); color: var(--espresso); text-align: center; font-weight: 800; font-size: 14px; padding: 8px 16px; }
  .cs-preview a { text-decoration: underline; }
  .cs-top { padding: 26px 0; }
  .cs-top .brand small { color: var(--amber); }
  .cs-main { flex: 1; display: grid; align-items: center; padding: 20px 0 60px; }
  .cs-grid { display: grid; grid-template-columns: 1.4fr 1fr; gap: clamp(30px, 6vw, 80px); align-items: center; }
  .cs-badge { display: inline-flex; align-items: center; gap: 10px; border: 1px solid #4a3c30; border-radius: 99px; padding: 8px 16px; font-weight: 700; font-size: 14px; color: #d9d2c5; margin-bottom: 26px; }
  .cs-badge i { width: 10px; height: 10px; border-radius: 50%; background: var(--amber); box-shadow: 0 0 0 0 rgba(255, 159, 12, .7); animation: cs-pulse 1.8s infinite; }
  @keyframes cs-pulse { 70% { box-shadow: 0 0 0 12px rgba(255, 159, 12, 0); } 100% { box-shadow: 0 0 0 0 rgba(255, 159, 12, 0); } }
  .cs h1 { font-size: clamp(38px, 6.4vw, 78px); margin-bottom: 24px; }
  .cs h1 .hl { color: var(--amber); }
  .cs-msg { font-size: clamp(17px, 1.6vw, 20px); color: #d9d2c5; max-width: 560px; white-space: pre-line; }
  .cs-bar { margin: 34px 0 30px; max-width: 420px; height: 10px; border-radius: 99px; background: #2a211a; overflow: hidden; }
  .cs-bar span { display: block; height: 100%; width: 72%; border-radius: inherit; background: repeating-linear-gradient(-45deg, var(--amber) 0 12px, var(--yellow-2) 12px 24px); background-size: 34px 34px; animation: cs-move 1.2s linear infinite; }
  @keyframes cs-move { to { background-position: 34px 0; } }
  .cs-links { display: flex; flex-wrap: wrap; gap: 10px; }
  .cs-links a { border: 2px solid #4a3c30; border-radius: 99px; padding: 10px 20px; font-weight: 700; transition: border-color .2s, color .2s; }
  .cs-links a:hover { border-color: var(--amber); color: var(--amber); }
  .cs-art { justify-self: center; width: min(100%, 360px); aspect-ratio: 4 / 5; border-radius: 999px 999px 28px 28px; overflow: hidden; background: var(--amber); display: grid; place-items: center; }
  .cs-art img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .cs-art.has-photo { background: none; border-radius: 0; width: min(100%, 440px); }
  .cs-art.has-photo img { object-fit: contain; object-position: center bottom; }
  .cs-art strong { font-family: var(--head); font-size: clamp(60px, 9vw, 110px); color: var(--espresso); letter-spacing: -.05em; }
  .cs-foot { padding: 24px 0; color: #a99f92; font-size: 14px; border-top: 1px solid #2a211a; }
  @media (max-width: 820px) { .cs-grid { grid-template-columns: 1fr; } .cs-art { width: min(70%, 280px); order: -1; } }
</style>
</head>
<body class="cs">
<?php if (!empty($preview)): ?><div class="cs-preview">Preview: this is what visitors see while the site is under construction. <a href="index.php">Back to the site</a></div><?php endif; ?>
<header class="cs-top"><div class="wrap"><span class="brand"><span class="logo">HW</span><span class="brand-text">Hans Wickramasinghe<small>DIGITAL MARKETING CONSULTANT</small></span></span></div></header>
<main class="cs-main"><div class="wrap cs-grid">
  <div>
    <span class="cs-badge"><i aria-hidden="true"></i>Website under construction</span>
    <h1><?= e($csTitle) ?></h1>
    <p class="cs-msg"><?= e($csMessage) ?></p>
    <div class="cs-bar" aria-hidden="true"><span></span></div>
    <?php if ($csLinks): ?>
      <div class="cs-links"><?php foreach ($csLinks as [$href, $label]): ?><a href="<?= e($href) ?>"<?= str_starts_with($href, 'https://') ? ' target="_blank" rel="noopener noreferrer"' : '' ?>><?= e($label) ?></a><?php endforeach; ?></div>
    <?php endif; ?>
  </div>
  <div class="cs-art<?= $csPhoto ? ' has-photo' : '' ?>"><?php if ($csPhoto): ?><img src="<?= e($csPhoto) ?>" alt="Hans Wickramasinghe"><?php else: ?><strong>HW.</strong><?php endif; ?></div>
</div></main>
<footer class="cs-foot"><div class="wrap">© <?= date('Y') ?> Hans Wickramasinghe · Brisbane, Australia</div></footer>
</body>
</html>
