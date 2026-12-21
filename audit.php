<?php
require __DIR__ . '/includes/bootstrap.php';
$page  = 'audit';
$title = 'Free Performance Audit | Hans Wickramasinghe';
$desc  = 'Request a personalised digital marketing performance audit in nine simple questions.';
require __DIR__ . '/includes/header.php';
?>
<section class="page"><div class="wrap"><div class="audit-shell">
<?php $auditTag = 'h1'; require __DIR__ . '/includes/audit-intro.php'; ?>
</div></div></section>
<?php require __DIR__ . '/includes/footer.php'; ?>
