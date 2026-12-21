</main>
<footer class="footer"><div class="wrap">
<div class="foot-top"><div><a class="brand" href="index.php"><span class="logo">HW</span>Hans Wickramasinghe</a><p>Brisbane, Australia. Working with businesses across Australia.</p></div>
<div class="footlinks"><a href="index.php">Home</a><a href="audit.php">Performance Audit</a><a href="booking.php">Book a Call</a><a href="privacy.php">Privacy</a><a data-contact="linkedin" hidden>LinkedIn</a><a data-contact="instagram" hidden>Instagram</a><a data-contact="email" hidden>Email</a></div></div>
<div class="foot-bottom">© <span id="year"><?= date('Y') ?></span> Hans Wickramasinghe.</div>
</div></footer>
<script src="js/jquery-3.7.1.min.js"></script>
<script src="js/site.js"></script>
<script src="js/ui.js"></script>
<script src="js/motion.js"></script>
<?php if ($page === 'audit'): ?><script src="js/audit.js"></script><?php endif; ?>
</body>
</html>
