<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'services';
$title = 'What We Do | Hans Digital | Digital Marketing Brisbane';
$desc  = 'AI search visibility, SEO, Google Ads, Meta Ads, creative, conversion optimisation and performance tracking. The right marketing expertise to help your business attract more customers and achieve better returns.';
require __DIR__ . '/includes/header.php';

// Text and pictures are edited in Admin > Pages > What We Do
$c = page_content('services');
$audit = fn(string $label, string $where) => $label === '' ? '' : '<a class="btn" href="audit.php" data-audit="' . $where . '">' . e($label) . ' <span class="ic" aria-hidden="true">↗</span></a>';
$label = fn(string $t) => $t !== '' ? '<p class="label">' . e($t) . '</p>' : '';
$schema  = content_schema('services');
$pillars = [];   // key => built-in picture
foreach (['found', 'chosen', 'grow'] as $key) $pillars[$key] = $schema[$key]['fields']['image']['fallback'];
$anchors = [];
foreach ($pillars as $key => $img) if ($c[$key]['_show']) $anchors[] = $schema[$key]['anchor'];
?>

<?php $in = $c['intro']; if ($in['_show']): ?>
<section class="page wwd-intro"><div class="wrap">
 <div class="page-head"><?= $label($in['label']) ?><h1><?= heading_html($in['title'], $in['title_hl']) ?></h1>
  <?php if ($in['text'] !== ''): ?><p><?= text_html($in['text']) ?></p><?php endif; ?>
  <?php if ($in['steps'] && $anchors): ?><nav class="wwd-jump" aria-label="Services"><?php foreach ($in['steps'] as $i => $step): if (!isset($anchors[$i])) break; ?><?= $i ? '<span class="wwd-jump-line" aria-hidden="true"></span>' : '' ?><a href="#<?= e($anchors[$i]) ?>"><b><?= $i + 1 ?></b><?= e($step) ?></a><?php endforeach; ?></nav><?php endif; ?>
 </div>
</div></section>
<?php endif; ?>

<section class="section wwd-pillars"><div class="wrap">
<?php $n = 0; foreach ($pillars as $key => $fallback): $p = $c[$key]; if (!$p['_show']) continue; $anchor = $schema[$key]['anchor']; $uploaded = content_image($p['image'], '') !== ''; ?>
 <article class="wwd-row<?= $n++ % 2 ? ' flip' : '' ?>" id="<?= e($anchor) ?>">
  <figure class="wwd-media<?= $uploaded ? ' is-photo' : '' ?>"><img src="<?= e(content_image($p['image'], $fallback)) ?>" alt="<?= e($p['image_alt']) ?>" width="800" height="600"<?= $n > 1 ? ' loading="lazy"' : '' ?>></figure>
  <div class="wwd-copy">
   <?php if ($p['kicker'] !== ''): ?><span class="wwd-num"><?= e($p['kicker']) ?></span><?php endif; ?>
   <h2><?= e($p['title']) ?></h2>
   <?php if ($p['text'] !== ''): ?><p><?= text_html($p['text']) ?></p><?php endif; ?>
   <?php if ($p['services']): ?><ul class="wwd-services"><?php foreach ($p['services'] as $sv): ?><li><?= e($sv) ?></li><?php endforeach; ?></ul><?php endif; ?>
  </div>
 </article>
<?php endforeach; ?>
</div></section>

<?php $co = $c['connected']; if ($co['_show']): ?>
<section class="on-dark wwd-connected"><div class="wrap">
 <h2><?= heading_html($co['title'], $co['title_hl'], false) ?></h2>
 <div class="wwd-flow" aria-hidden="true"><?php $first = true; foreach ($pillars as $key => $img): if (!$c[$key]['_show']) continue; ?><?= $first ? '' : '<i></i>' ?><span><?= e($c[$key]['title']) ?></span><?php $first = false; endforeach; ?></div>
</div></section>
<?php endif; ?>

<?php $pa = $c['partner']; if ($pa['_show']): ?>
<section class="section" id="partner"><div class="wrap">
 <div class="sec-head"><div><?= $label($pa['label']) ?><h2><?= heading_html($pa['title'], $pa['title_hl']) ?></h2></div></div>
 <div class="wwd-partner">
  <div class="wwd-partner-intro">
   <?php if ($pa['partner_name'] !== ''): ?><p class="wwd-partner-name"><?= e($pa['partner_name']) ?></p><?php endif; ?>
   <?php if ($pa['text'] !== ''): ?><p><?= text_html($pa['text']) ?></p><?php endif; ?>
  </div>
  <div class="wwd-team">
   <?php foreach ($pa['cards'] as $i => $card): ?><?= $i ? '<span class="wwd-plus" aria-hidden="true">+</span>' : '' ?><div class="wwd-team-card<?= $i ? '' : ' dark' ?>"><h3><?= e($card['name']) ?></h3><p><?= text_html($card['text']) ?></p></div><?php endforeach; ?>
   <?php if ($pa['result'] !== ''): ?><div class="wwd-result"><span class="wwd-eq" aria-hidden="true">=</span><strong><?= e($pa['result']) ?></strong></div><?php endif; ?>
  </div>
 </div>
</div></section>
<?php endif; ?>

<?php $ct = $c['cta']; if ($ct['_show']): ?>
<?php if ($ct['lead'] !== '' || $ct['lead_hl'] !== ''): ?><section class="wrap wwd-closing"><h2><?= heading_html($ct['lead'], $ct['lead_hl'], false) ?></h2></section><?php endif; ?>
<section class="wrap"><div class="cta">
 <div><h2><?= e($ct['title']) ?></h2></div>
 <div class="cta-side"><?= $audit($ct['button'], 'services-cta') ?>
  <?php if ($ct['note'] !== ''): ?><p class="cta-note"><?= e($ct['note']) ?></p><?php endif; ?>
  <?php if ($ct['call_link'] !== ''): ?><p class="cta-call"><?= e($ct['call_text']) ?> <a href="booking.php"><?= e($ct['call_link']) ?></a></p><?php endif; ?>
 </div>
</div></section>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
