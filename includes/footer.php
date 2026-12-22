</main>
<footer class="footer"><div class="wrap">
<div class="foot-top">
 <div class="foot-brand">
  <a class="brand" href="index.php"><span class="logo">HD</span><span class="brand-text">HANS DIGITAL<small>BIG BRAND THINKING. SMALL BUSINESS GROWTH.</small></span></a>
  <p class="foot-person"><strong>Hans Wickramasinghe</strong>CEO &amp; Chief Strategist</p>
  <p>Brisbane based. Working with businesses across Australia.</p>
 </div>
 <div class="foot-cols">
  <div class="footlinks"><a href="index.php">Home</a><a href="what-we-do.php">What We Do</a><a href="index.php#about">About</a><a href="audit.php">Performance Audit</a><a href="booking.php">Book a Call</a><a href="privacy.php">Privacy</a></div>
  <div class="footlinks foot-social"><a data-contact="linkedin" hidden target="_blank" rel="noopener">LinkedIn</a><a data-contact="facebook" hidden target="_blank" rel="noopener">Facebook</a><a data-contact="instagram" hidden target="_blank" rel="noopener">Instagram</a><a data-contact="email" hidden>Email</a></div>
 </div>
</div>
<div class="foot-bottom">© <span id="year"><?= date('Y') ?></span> Hans Digital. All rights reserved.</div>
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
