<footer class="footer">
  <div class="container footer-container">
    <div class="footer-left">
      <h3><?= e($footerBrand ?? 'Ayesha') ?></h3>
      <p><?= e($footerText ?? 'Frontend Developer crafting modern, responsive, and user-friendly web experiences.') ?></p>
    </div>
    <div>
      <h4 class="footer-heading">Navigation</h4>
      <ul class="footer-links">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#projects">Projects</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#contacts">Contacts</a></li>
      </ul>
    </div>
    <div>
      <h4 class="footer-heading">Account</h4>
      <ul class="footer-links">
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
      </ul>
    </div>
    <div>
      <h4 class="footer-heading">Connect</h4>
      <div class="footer-socials">
        <a href="#"><i class="fab fa-github"></i></a>
        <a href="#"><i class="fab fa-linkedin-in"></i></a>
        <a href="#contacts"><i class="fas fa-envelope"></i></a>
        <a href="#"><i class="fab fa-facebook-f"></i></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom">© <?= date('Y') ?> <?= e($footerBrand ?? 'Ayesha') ?>. All rights reserved.</div>
</footer>
<script src="assets/js/projects-switcher.js"></script>
<script src="assets/js/scroll-spy.js"></script>
<script src="assets/js/nav.js?v=2"></script>
<script src="assets/js/theme-toggle.js"></script>
</body>
</html>
