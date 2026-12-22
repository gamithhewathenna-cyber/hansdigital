<?php
/** Public page header. Expects $page, $title, $desc. */
$s = settings();

// Under construction: visitors see the coming-soon page; logged-in admins see the real site.
$isAdmin = admin_is_logged_in();
$preview = $isAdmin && ($_GET['preview'] ?? '') === 'construction';
if ((under_construction() && !$isAdmin) || $preview) {
    require __DIR__ . '/coming-soon.php';
    exit;
}

$siteConfig = [
    'photo'         => $s['photo'],
    'bookingUrl'    => $s['booking_url'],
    'email'         => $s['email'],
    'linkedin'      => $s['linkedin'],
    'instagram'     => $s['instagram'],
    'facebook'      => $s['facebook'],
    'gtmId'         => $s['gtm_id'],
    'siteUrl'       => $s['site_url'],
    'auditEndpoint' => 'api/audit.php',
];
?>
<!DOCTYPE html>
<html lang="en-AU">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#19110b">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Unbounded:wght@500;600;700&family=Urbanist:wght@500;600;700;800&display=swap">
<link rel="stylesheet" href="css/style.css">
<script>try{var t=localStorage.getItem('hw-theme');if(t)document.documentElement.setAttribute('data-theme',t)}catch(e){}
try{if(!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('motion')}catch(e){}</script>
<script>window.SITE_CONFIG = <?= json_encode($siteConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?>;</script>
</head>
<body data-page="<?= e($page) ?>">
<?php if ($isAdmin && under_construction()): ?><div class="admin-notice">Under construction mode is <b>on</b>. Visitors see the coming-soon page. Only you can see this site because you're logged in. <a href="admin/construction.php">Manage</a> · <a href="?preview=construction">Preview</a></div><?php endif; ?>
<header class="header"><div class="wrap"><div class="nav">
<a class="brand" href="index.php"><span class="logo">HW</span><span class="brand-text">Hans Wickramasinghe<small>DIGITAL MARKETING CONSULTANT</small></span></a>
<nav class="navlinks" id="navlinks" aria-label="Main navigation"><a href="index.php"<?= $page === 'home' ? ' aria-current="page"' : '' ?>>Home</a><a href="what-we-do.php"<?= $page === 'services' ? ' aria-current="page"' : '' ?>>What We Do</a><a href="index.php#about">About</a><a href="audit.php"<?= $page === 'audit' ? ' aria-current="page"' : '' ?>>Performance Audit</a><a href="booking.php"<?= $page === 'booking' ? ' aria-current="page"' : '' ?>>Book a Call</a></nav>
<div class="nav-end"><button class="icon-btn" id="theme-toggle" type="button" aria-label="Switch dark or light mode"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg></button>
<a class="talk" href="booking.php">Let's Talk</a>
<button class="icon-btn menu-btn" id="menu-btn" type="button" aria-label="Open menu" aria-expanded="false" aria-controls="navlinks"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button></div>
</div></div></header>
<main>
