<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'booking';
$title = 'Book a Call | Hans Wickramasinghe';
$desc  = 'Book an initial marketing consultation with Hans Wickramasinghe, independent digital marketing consultant in Brisbane.';
require __DIR__ . '/includes/header.php';
?>
<section class="page"><div class="wrap">
<div class="page-head"><p class="label">Let's talk</p><h1>Every business is different. <span class="hl">Let's talk about yours.</span></h1><p>Book a complimentary 30 minute conversation to discuss your business, your marketing challenges and what you'd like to achieve. No preparation needed. No obligation.</p></div>
<div class="booking-grid">
 <div class="panel"><h2>Initial marketing consultation</h2><p>Hans Wickramasinghe · Digital Marketing Consultant</p>
  <div class="chips"><span>30 minutes</span><span>Online meeting</span><span>Complimentary</span></div>
  <div id="booking-widget"><p>Online booking is not configured yet. Please start with the performance audit instead.</p><a class="btn" href="audit.php" data-audit="booking-fallback">Get Your Free Performance Audit <span class="ic" aria-hidden="true">↗</span></a></div></div>
 <div class="panel dk"><p class="label on-dark" style="color:#f4f1ea">Prefer an audit?</p><h2>Start with your free performance audit.</h2><p>Tell me about your business and receive personalised marketing recommendations. <a class="link" href="audit.php" data-audit="booking-alternative">Get Your Free Performance Audit.</a></p></div>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
