<?php
/**
 * Start screen of the 9-question audit. Used on audit.php and in the
 * popup on every other page (includes/footer.php). js/audit.js takes over
 * the #audit box when "Start My Free Audit" is clicked.
 * $auditTag: 'h1' on the audit page, 'h2' in the popup.
 */
$auditTag = $auditTag ?? 'h1';
?>
<div id="audit" class="audit-card">
<p class="label">Your free performance audit</p>
<<?= $auditTag ?> id="audit-title">Let's find out how your digital marketing <span class="hl">could work better.</span></<?= $auditTag ?>>
<p>Every business has different customers, challenges and opportunities. Answer a few simple questions about yours. I'll personally review your responses and identify practical opportunities for improvement.</p>
<div class="indicators"><span>✓ 9 simple questions</span><span>✓ Approx. 3 minutes</span><span>✓ No obligation</span></div>
<button class="btn" id="start-audit" type="button">Start My Free Audit <span class="ic" aria-hidden="true">→</span></button>
<noscript>Please enable JavaScript to complete the questionnaire.</noscript>
</div>
