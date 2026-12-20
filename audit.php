<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'audit';
$title = 'Free Performance Audit | Hans Wickramasinghe';
$desc  = 'Request a personalised digital marketing performance audit in nine simple questions.';
require __DIR__ . '/includes/header.php';
?>
<section class="page"><div class="wrap"><div class="audit-shell"><div id="audit" class="audit-card">
<p class="label">Your free performance audit</p>
<h1>Let's find out how your digital marketing <span class="hl">could work better.</span></h1>
<p>Every business has different customers, challenges and opportunities. Answer a few simple questions about yours. I'll personally review your responses and identify practical opportunities for improvement.</p>
<div class="indicators"><span>✓ 9 simple questions</span><span>✓ Approx. 3 minutes</span><span>✓ No obligation</span></div>
<button class="btn" id="start-audit" type="button">Start My Free Audit <span class="ic" aria-hidden="true">→</span></button>
<noscript>Please enable JavaScript to complete the questionnaire.</noscript>
</div></div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
