<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'home';
$title = 'Digital Marketing Consultant Brisbane | Hans Wickramasinghe';
$desc  = 'Independent digital marketing consultant in Brisbane with 17 years of advertising and marketing experience. Request your free performance audit.';
require __DIR__ . '/includes/header.php';

// Text for every section is edited in Admin > Pages > Home
$c = page_content('home');
// Photo from Admin (put straight into the page so no placeholder flashes while loading)
$photo = str_starts_with($s['photo'] ?? '', 'assets/uploads/') ? $s['photo'] : '';
$audit = fn(string $label, string $where, string $cls = 'btn') => '<a class="' . $cls . '" href="audit.php" data-audit="' . $where . '">' . e($label) . ' <span class="ic" aria-hidden="true">↗</span></a>';
$band = function (array $items, int $times): string {
    $out = '';
    for ($i = 0; $i < $times; $i++) foreach ($items as $w) $out .= '<span>' . e($w) . '</span>';
    return $out;
};
?>

<?php $h = $c['hero']; if ($h['_show']): ?>
<section class="hero"><div class="wrap" style="position:relative">
<?php if ($h['badge'] !== ''): ?><span class="badge"><i aria-hidden="true">★</i><?= e($h['badge']) ?></span><?php endif; ?>
<h1><?= heading_html($h['title'], $h['title_hl']) ?></h1>
<?php if ($h['subtitle'] !== ''): ?><p class="sub"><?= e($h['subtitle']) ?></p><?php endif; ?>
<a class="spin" href="audit.php" data-audit="hero-badge" aria-label="Get Your Free Performance Audit">
<svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="60" fill="#19110b"/><defs><path id="c" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs><text fill="#f5f3e8" font-family="Urbanist,sans-serif" font-weight="800" font-size="10" ><textPath href="#c" textLength="272" lengthAdjust="spacing">FREE PERFORMANCE AUDIT • FREE PERFORMANCE AUDIT • </textPath></text></svg>
<span class="mid" aria-hidden="true">↗</span></a>

<div class="hero-stage">
 <div class="hero-side left">
  <?php if ($h['stat1'] !== ''): ?><div class="stat"><strong><?= e($h['stat1']) ?></strong><span><?= text_html($h['stat1_text']) ?></span></div><?php endif; ?>
  <div class="follow" id="follow" hidden><p>Follow me on</p><div class="socials"><a data-contact="linkedin" hidden aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4v11H3v-11zm7 0h3.8v1.5h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1v5.45h-4v-4.83c0-1.15-.02-2.63-1.6-2.63-1.6 0-1.85 1.25-1.85 2.55v4.91h-4v-11z"/></svg></a><a data-contact="instagram" hidden aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><a data-contact="email" hidden aria-label="Email"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a></div></div>
  <?php if ($h['stat2'] !== ''): ?><div class="stat"><strong><?= e($h['stat2']) ?></strong><span><?= text_html($h['stat2_text']) ?></span></div><?php endif; ?>
 </div>
 <div class="portrait-wrap<?= $photo ? ' has-photo' : '' ?>">
  <?php if ($photo): ?><div class="arch has-photo"><img src="<?= e($photo) ?>" alt="Hans Wickramasinghe, digital marketing consultant" fetchpriority="high"></div>
  <?php else: ?><div class="arch" data-portrait><div class="mono"><strong>HW.</strong><span>Your photo goes here</span></div></div><?php endif; ?>
  <div class="hero-ctas"><?= $audit($h['cta'], 'hero') ?><?php if ($h['cta2'] !== ''): ?><a class="btn ghost" href="booking.php"><?= e($h['cta2']) ?></a><?php endif; ?></div>
 </div>
 <div class="hero-side right">
  <?php if ($h['quote'] !== ''): ?><p class="quote"><b aria-hidden="true">“</b><?= text_html($h['quote']) ?></p><?php endif; ?>
  <div class="tags"><?php foreach ($h['tags'] as $i => $t): ?><span class="tag<?= in_array($i % 6, [1, 2, 5], true) ? ' y' : '' ?>"><?= e($t) ?></span><?php endforeach; ?></div>
 </div>
</div>
<?php if ($h['micro'] !== ''): ?><p class="hero-micro"><?= e($h['micro']) ?></p><?php endif; ?>
</div></section>
<?php endif; ?>

<?php if ($c['band1']['_show'] && $c['band1']['items']): ?>
<div class="band" aria-hidden="true"><div class="track"><?= $band($c['band1']['items'], 2) ?></div></div>
<?php endif; ?>

<?php $b = $c['business']; if ($b['_show']): ?>
<section class="section"><div class="wrap split">
 <div><p class="label"><?= e($b['label']) ?></p><h2><?= heading_html($b['title'], $b['title_hl']) ?></h2>
 <p class="lead"><?= text_html($b['lead']) ?></p><?= $audit($b['cta'], 'business-challenges') ?></div>
 <div class="problems"><?php foreach ($b['problems'] as $p): ?><div class="problem"><i aria-hidden="true">↗</i><span><?= e($p) ?></span></div><?php endforeach; ?><?php if ($b['note'] !== ''): ?><p class="note"><?= text_html($b['note']) ?></p><?php endif; ?></div>
</div></section>
<?php endif; ?>

<?php $a = $c['approach']; if ($a['_show']): ?>
<section class="section" id="approach" style="padding-top:0"><div class="wrap">
 <div class="sec-head"><div><p class="label"><?= e($a['label']) ?></p><h2><?= heading_html($a['title'], $a['title_hl']) ?></h2><?php if ($a['intro'] !== ''): ?><p><?= text_html($a['intro']) ?></p><?php endif; ?></div><?= $audit($a['cta'], 'approach', 'btn dark small') ?></div>
 <div class="acc"><?php foreach ($a['items'] as $i => $it): $open = $i === 1 || count($a['items']) === 1; ?><div class="acc-item<?= $open ? ' open' : '' ?>"><button class="acc-btn" type="button" aria-expanded="<?= $open ? 'true' : 'false' ?>"><span class="n"><?= sprintf('%02d.', $i + 1) ?></span><h3><?= e($it['title']) ?></h3><span class="go" aria-hidden="true">↗</span></button>
<div class="acc-panel"<?= $open ? ' style="display:block"' : '' ?>><?php if ($it['tags']): ?><div class="tags"><?php foreach ($it['tags'] as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?></div><?php endif; ?><p><?php if ($it['question'] !== ''): ?><strong><?= e($it['question']) ?></strong> <?php endif; ?><?= text_html($it['text']) ?></p></div></div><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php $ab = $c['about']; if ($ab['_show']): ?>
<section class="section on-dark" id="about"><div class="wrap">
 <div class="about">
  <?php if ($photo): ?><div class="about-photo has-photo"><div class="frame has-photo"><img src="<?= e($photo) ?>" alt="Hans Wickramasinghe" loading="lazy"></div></div>
  <?php else: ?><div class="about-photo"><div class="frame" data-portrait><strong>HW.</strong><span>Your photo goes here</span></div></div><?php endif; ?>
  <div class="about-copy"><p class="label"><?= e($ab['label']) ?></p><h2><?= heading_html($ab['title'], $ab['title_hl']) ?></h2>
   <?php foreach (preg_split('/\n\s*\n/', $ab['paragraphs']) as $para): if (trim($para) === '') continue; ?><p><?= text_html(trim($para)) ?></p>
   <?php endforeach; ?>
   <?php if ($ab['creds']): ?><div class="creds"><?php foreach ($ab['creds'] as $cr): ?><div class="cred"><?= e($cr) ?></div><?php endforeach; ?></div><?php endif; ?>
  </div>
 </div>
 <?php if ($ab['stats']): ?><div class="stats"><?php foreach ($ab['stats'] as $st): ?><div><strong><?= e($st['title']) ?></strong><span><?= e($st['text']) ?></span></div><?php endforeach; ?></div><?php endif; ?>
</div></section>
<?php endif; ?>

<?php if ($c['band2']['_show'] && $c['band2']['items']): ?>
<div class="band y" aria-hidden="true"><div class="track"><?= $band($c['band2']['items'], 3) ?></div></div>
<?php endif; ?>

<?php $br = $c['brands']; if ($br['_show']): ?>
<section class="section"><div class="wrap">
 <div class="sec-head"><div><p class="label"><?= e($br['label']) ?></p><h2><?= heading_html($br['title'], $br['title_hl']) ?></h2></div></div>
 <div class="brand-grid"><?php foreach ($br['brands'] as $name): ?><div class="brand-tile"><?= e($name) ?></div><?php endforeach; ?></div>
 <?php if ($br['note'] !== ''): ?><p class="brand-note"><?= text_html($br['note']) ?></p><?php endif; ?>
</div></section>
<?php endif; ?>

<?php $au = $c['audit']; if ($au['_show']): ?>
<section class="section" style="padding-top:0"><div class="wrap">
 <div class="sec-head"><div><p class="label"><?= e($au['label']) ?></p><h2><?= heading_html($au['title'], $au['title_hl'], false) ?></h2><?php if ($au['intro'] !== ''): ?><p><?= text_html($au['intro']) ?></p><?php endif; ?></div></div>
 <div class="steps"><?php foreach ($au['steps'] as $i => $st): ?><article class="step"><div class="num"><?= sprintf('%02d', $i + 1) ?></div><h3><?= e($st['title']) ?></h3><p><?= text_html($st['text']) ?></p></article><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php $ct = $c['cta']; if ($ct['_show']): ?>
<section class="wrap"><div class="cta"><div><h2><?= e($ct['title']) ?></h2><?php if ($ct['text'] !== ''): ?><p><?= e($ct['text']) ?></p><?php endif; ?></div><?= $audit($ct['button'], 'footer-cta') ?></div></section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
