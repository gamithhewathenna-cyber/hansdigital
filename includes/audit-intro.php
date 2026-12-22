<?php
/**
 * Start screen of the 6-question audit. Used on audit.php and in the
 * popup on every other page (includes/footer.php). js/audit.js takes over
 * the #audit box when the start button is clicked.
 * $auditTag: 'h1' on the audit page, 'h2' in the popup.
 */
$auditTag = $auditTag ?? 'h1';
?>
<div id="audit" class="audit-card">
<p class="label">Free Digital Performance Audit</p>
<<?= $auditTag ?> id="audit-title">Let's find out what's <span class="hl">holding your business back.</span></<?= $auditTag ?>>
<p>Answer six simple questions to help me understand your business, your goals and where your digital marketing could work better.</p>
<div class="indicators"><span>✓ 6 simple questions</span><span>✓ About 2 minutes</span><span>✓ No obligation</span></div>
<button class="btn" id="start-audit" type="button">Start My Free Audit <span class="ic" aria-hidden="true">→</span></button>
<noscript>Please enable JavaScript to complete the questionnaire.</noscript>
</div>
