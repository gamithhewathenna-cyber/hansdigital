<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'home';
$title = 'Hans Digital | Digital Marketing Brisbane | Hans Wickramasinghe';
$desc  = 'Big brand thinking. Small business growth. Hans Wickramasinghe, CEO & Chief Strategist of Hans Digital in Brisbane, with 17 years of advertising and marketing experience. Request your free performance audit.';
require __DIR__ . '/includes/header.php';

// Text for every section is edited in Admin > Pages > Home
$c = page_content('home');
// Photo from Admin (put straight into the page so no placeholder flashes while loading)
$photo = str_starts_with($s['photo'] ?? '', 'assets/uploads/') ? $s['photo'] : '';
$audit = fn(string $label, string $where, string $cls = 'btn') => $label === '' ? '' : '<a class="' . $cls . '" href="audit.php" data-audit="' . $where . '">' . e($label) . ' <span class="ic" aria-hidden="true">↗</span></a>';
$band = function (array $items, int $times): string {
    $out = '';
    for ($i = 0; $i < $times; $i++) foreach ($items as $w) $out .= '<span>' . e($w) . '</span>';
    return $out;
};
$label = fn(string $t) => $t !== '' ? '<p class="label">' . e($t) . '</p>' : '';
?>

<?php $h = $c['hero']; if ($h['_show']): ?>
<section class="hero"><div class="wrap" style="position:relative">
<?php if ($h['badge'] !== ''): ?><span class="badge"><i aria-hidden="true">★</i><?= e($h['badge']) ?></span><?php endif; ?>
<h1 class="hero-title"><?= heading_html($h['title'], $h['title_hl']) ?></h1>
<?php if ($h['name'] !== '' || $h['subtitle'] !== ''): ?><p class="sub"><?php if ($h['name'] !== ''): ?><strong class="hero-name"><?= e($h['name']) ?></strong><?php endif; ?><?= e($h['subtitle']) ?></p><?php endif; ?>
<a class="spin" href="audit.php" data-audit="hero-badge" aria-label="Get Your Free Performance Audit">
<svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="60" fill="#19110b"/><defs><path id="c" d="M60,60 m-44,0 a44,44 0 1,1 88,0 a44,44 0 1,1 -88,0"/></defs><text fill="#f5f3e8" font-family="Urbanist,sans-serif" font-weight="800" font-size="10" ><textPath href="#c" textLength="272" lengthAdjust="spacing">FREE PERFORMANCE AUDIT • FREE PERFORMANCE AUDIT • </textPath></text></svg>
<span class="mid" aria-hidden="true">↗</span></a>

<div class="hero-stage">
 <div class="hero-side left">
  <?php foreach ($h['creds'] as $cr): ?><div class="stat"><strong><?= e($cr['title']) ?></strong><span><?= text_html($cr['text']) ?></span></div><?php endforeach; ?>
  <div class="follow" id="follow" hidden><p>Follow me on</p><div class="socials"><a data-contact="linkedin" hidden aria-label="LinkedIn"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.75h4v11H3v-11zm7 0h3.8v1.5h.06c.53-1 1.83-2.05 3.77-2.05 4.03 0 4.77 2.65 4.77 6.1v5.45h-4v-4.83c0-1.15-.02-2.63-1.6-2.63-1.6 0-1.85 1.25-1.85 2.55v4.91h-4v-11z"/></svg></a><a data-contact="facebook" hidden aria-label="Facebook"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M13.5 21v-7.5H16l.4-3H13.5V8.6c0-.87.25-1.46 1.5-1.46h1.6V4.45A21 21 0 0 0 14.27 4.3c-2.3 0-3.87 1.4-3.87 3.98v2.22H7.8v3h2.6V21h3.1z"/></svg></a><a data-contact="instagram" hidden aria-label="Instagram"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a><a data-contact="email" hidden aria-label="Email"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a></div></div>
 </div>
 <div class="portrait-wrap<?= $photo ? ' has-photo' : '' ?>">
  <?php if ($photo): ?><div class="arch has-photo"><img src="<?= e($photo) ?>" alt="Hans Wickramasinghe, CEO & Chief Strategist, Hans Digital" fetchpriority="high"></div>
  <?php else: ?><div class="arch" data-portrait><div class="mono"><strong>HW.</strong><span>Your photo goes here</span></div></div><?php endif; ?>
  <div class="hero-ctas"><?= $audit($h['cta'], 'hero') ?><?php if ($h['cta2'] !== ''): ?><a class="btn ghost" href="booking.php"><?= e($h['cta2']) ?></a><?php endif; ?></div>
 </div>
 <div class="hero-side right">
  <?php if ($h['quote'] !== ''): ?><p class="quote"><b aria-hidden="true">“</b><span class="quote-main"><?= text_html($h['quote']) ?></span><?php if ($h['quote_sub'] !== ''): ?><span class="quote-sub"><?= text_html($h['quote_sub']) ?></span><?php endif; ?></p><?php endif; ?>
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
 <div><?= $label($b['label']) ?><h2><?= heading_html($b['title'], $b['title_hl']) ?></h2>
 <p class="lead"><?= text_html($b['lead']) ?></p><?= $audit($b['cta'], 'business-challenges') ?></div>
 <div class="problems"><?php foreach ($b['problems'] as $p): ?><div class="problem"><i aria-hidden="true">↗</i><span><?= e($p) ?></span></div><?php endforeach; ?>
  <?php if ($b['note'] !== '' || $b['note_strong'] !== ''): ?><p class="note"><?= text_html($b['note']) ?><?php if ($b['note_strong'] !== ''): ?> <strong class="note-strong"><?= e($b['note_strong']) ?></strong><?php endif; ?></p><?php endif; ?></div>
</div></section>
<?php endif; ?>

<?php $r = $c['results']; if ($r['_show']): ?>
<section class="section" id="results" style="padding-top:0"><div class="wrap">
 <div class="sec-head"><div><?= $label($r['label']) ?><h2><?= heading_html($r['title'], $r['title_hl']) ?></h2><?php if ($r['intro'] !== ''): ?><p><?= text_html($r['intro']) ?></p><?php endif; ?></div></div>
 <div class="results"><?php foreach ($r['items'] as $i => $it): ?><article class="result-card<?= $i % 3 === 1 ? ' hot' : '' ?>"><p class="result-ind"><?= e($it['industry']) ?></p><h3><?= e($it['result']) ?></h3><?php if ($it['text'] !== ''): ?><p><?= text_html($it['text']) ?></p><?php endif; ?></article><?php endforeach; ?></div>
 <?php if ($r['closing'] !== '' || $r['cta'] !== ''): ?><div class="sec-foot"><div><strong><?= e($r['closing']) ?></strong><?php if ($r['closing_sub'] !== ''): ?><span><?= e($r['closing_sub']) ?></span><?php endif; ?></div><?= $audit($r['cta'], 'results') ?></div><?php endif; ?>
</div></section>
<?php endif; ?>

<?php $ai = $c['ai']; if ($ai['_show']): ?>
<section class="section on-dark ai-sec" id="ai-visibility"><div class="wrap">
 <div class="ai-head"><?= $label($ai['label']) ?><h2><?= e($ai['title']) ?><?php if ($ai['title_hl'] !== ''): ?> <span class="hl"><?= e($ai['title_hl']) ?></span><?php endif; ?><?= SPARK_SVG ?></h2></div>
 <div class="ai-grid">
  <div class="ai-chat" aria-label="Example questions customers ask AI">
   <div class="ai-chat-top"><span></span><span></span><span></span><em>AI assistant</em></div>
   <?php if ($ai['ask_intro'] !== ''): ?><p class="ai-ask"><?= e($ai['ask_intro']) ?></p><?php endif; ?>
   <?php foreach ($ai['questions'] as $q): ?><p class="ai-bubble"><?= e($q) ?></p><?php endforeach; ?>
   <p class="ai-typing" aria-hidden="true"><i></i><i></i><i></i></p>
  </div>
  <div class="ai-copy">
   <?= paras_html($ai['body']) ?>
   <?php if ($ai['assess'] !== ''): ?><p class="ai-assess"><?= e($ai['assess']) ?></p><?php endif; ?>
   <?php if ($ai['checks']): ?><ul class="ai-checks"><?php foreach ($ai['checks'] as $ch): ?><li><?= e($ch) ?></li><?php endforeach; ?></ul><?php endif; ?>
   <?php if ($ai['note'] !== ''): ?><p class="ai-note"><?= text_html($ai['note']) ?></p><?php endif; ?>
   <?= $audit($ai['cta'], 'ai-visibility') ?>
  </div>
 </div>
</div></section>
<?php endif; ?>

<?php $a = $c['approach']; if ($a['_show']): ?>
<section class="section" id="approach"><div class="wrap">
 <div class="sec-head"><div><?= $label($a['label']) ?><h2><?= heading_html($a['title'], $a['title_hl']) ?></h2><?= paras_html($a['intro']) ?></div></div>
 <div class="acc"><?php foreach ($a['items'] as $i => $it): $open = $i === 0 || count($a['items']) === 1; ?><div class="acc-item<?= $open ? ' open' : '' ?>"><button class="acc-btn" type="button" aria-expanded="<?= $open ? 'true' : 'false' ?>"><span class="n"><?= sprintf('%02d.', $i + 1) ?></span><h3><?= e($it['title']) ?></h3><span class="go" aria-hidden="true">↗</span></button>
<div class="acc-panel"<?= $open ? ' style="display:block"' : '' ?>><?php if ($it['tags']): ?><div class="tags"><?php foreach ($it['tags'] as $t): ?><span class="tag"><?= e($t) ?></span><?php endforeach; ?></div><?php endif; ?><p><?php if ($it['question'] !== ''): ?><strong><?= text_html($it['question']) ?></strong> <?php endif; ?><?= text_html($it['text']) ?></p></div></div><?php endforeach; ?></div>
 <?php if ($a['closing'] !== '' || $a['cta'] !== ''): ?><div class="sec-foot"><div><strong><?= e($a['closing']) ?></strong></div><?= $audit($a['cta'], 'approach') ?></div><?php endif; ?>
</div></section>
<?php endif; ?>

<?php $t = $c['testimonials']; if ($t['_show'] && $t['items']): ?>
<section class="section" id="testimonials" style="padding-top:0"><div class="wrap">
 <div class="sec-head"><div><?= $label($t['label']) ?><h2><?= heading_html($t['title'], $t['title_hl']) ?></h2></div></div>
 <div class="quotes"><?php foreach ($t['items'] as $i => $q): ?><figure class="quote-card<?= $i % 4 === 1 ? ' dark' : ($i % 4 === 2 ? ' hot' : '') ?>"><span class="qmark" aria-hidden="true">“</span><blockquote><?= text_html($q['quote']) ?></blockquote><figcaption><strong><?= e($q['name']) ?></strong><?php if ($q['location'] !== ''): ?><span><?= e($q['location']) ?></span><?php endif; ?></figcaption></figure><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php $ab = $c['about']; if ($ab['_show']): ?>
<section class="section on-dark" id="about"><div class="wrap">
 <div class="about">
  <?php if ($photo): ?><div class="about-photo has-photo"><div class="frame has-photo"><img src="<?= e($photo) ?>" alt="Hans Wickramasinghe" loading="lazy"></div></div>
  <?php else: ?><div class="about-photo"><div class="frame" data-portrait><strong>HW.</strong><span>Your photo goes here</span></div></div><?php endif; ?>
  <div class="about-copy"><?= $label($ab['label']) ?><h2><?= heading_html($ab['title'], $ab['title_hl']) ?></h2>
   <?php if ($ab['lead'] !== ''): ?><p class="about-lead"><?= e($ab['lead']) ?></p><?php endif; ?>
   <?= paras_html($ab['paragraphs']) ?>
   <?php if ($ab['creds']): ?><?php if ($ab['creds_title'] !== ''): ?><h3 class="creds-title"><?= e($ab['creds_title']) ?></h3><?php endif; ?><div class="creds"><?php foreach ($ab['creds'] as $cr): ?><div class="cred"><?= e($cr) ?></div><?php endforeach; ?></div><?php endif; ?>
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
 <div class="sec-head"><div><?= $label($br['label']) ?><h2><?= heading_html($br['title'], $br['title_hl']) ?></h2></div></div>
 <div class="brand-grid"><?php foreach ($br['brands'] as $name): ?><div class="brand-tile"><?= e($name) ?></div><?php endforeach; ?></div>
 <?php if ($br['note'] !== ''): ?><p class="brand-note"><?= text_html($br['note']) ?></p><?php endif; ?>
</div></section>
<?php endif; ?>

<?php $au = $c['audit']; if ($au['_show']): ?>
<section class="section" style="padding-top:0"><div class="wrap">
 <div class="sec-head"><div><?= $label($au['label']) ?><h2><?= heading_html($au['title'], $au['title_hl'], false) ?></h2><?= paras_html($au['intro']) ?></div></div>
 <div class="steps"><?php foreach ($au['steps'] as $i => $st): ?><article class="step"><div class="num"><?= sprintf('%02d', $i + 1) ?></div><h3><?= e($st['title']) ?></h3><p><?= text_html($st['text']) ?></p></article><?php endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php $ct = $c['cta']; if ($ct['_show']): ?>
<section class="wrap"><div class="cta">
 <div><h2><?= e($ct['title']) ?></h2><?php if ($ct['text'] !== ''): ?><p><?= e($ct['text']) ?></p><?php endif; ?></div>
 <div class="cta-side"><?= $audit($ct['button'], 'footer-cta') ?>
  <?php if ($ct['note'] !== ''): ?><p class="cta-note"><?= e($ct['note']) ?></p><?php endif; ?>
  <?php if ($ct['call_link'] !== ''): ?><p class="cta-call"><?= e($ct['call_text']) ?> <a href="booking.php"><?= e($ct['call_link']) ?></a></p><?php endif; ?>
 </div>
</div></section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
