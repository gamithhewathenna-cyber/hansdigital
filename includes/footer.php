</main>
<footer class="footer"><div class="wrap">
<div class="foot-top"><div><a class="brand" href="index.php"><span class="logo">HW</span>Hans Wickramasinghe</a><p>Brisbane, Australia. Working with businesses across Australia.</p></div>
<div class="footlinks"><a href="index.php">Home</a><a href="audit.php">Performance Audit</a><a href="booking.php">Book a Call</a><a href="privacy.php">Privacy</a><a data-contact="linkedin" hidden>LinkedIn</a><a data-contact="instagram" hidden>Instagram</a><a data-contact="email" hidden>Email</a></div></div>
<div class="foot-bottom">© <span id="year"><?= date('Y') ?></span> Hans Wickramasinghe.</div>
</div></footer>
<?php if ($page !== 'audit'): // Performance Audit popup (opened by every link to audit.php) ?>
<div class="audit-modal" id="audit-modal" role="dialog" aria-modal="true" aria-labelledby="audit-title" hidden>
  <div class="audit-modal-backdrop" data-audit-close></div>
  <div class="audit-modal-scroll">
    <div class="audit-modal-box">
      <button class="audit-modal-close" type="button" data-audit-close aria-label="Close">✕</button>
      <?php $auditTag = 'h2'; require __DIR__ . '/audit-intro.php'; ?>
    </div>
  </div>
</div>
<?php endif; ?>
<script src="js/jquery-3.7.1.min.js"></script>
<script src="js/site.js"></script>
<script src="js/ui.js"></script>
<script src="js/motion.js"></script>
<script src="js/audit.js"></script>
</body>
</html>
