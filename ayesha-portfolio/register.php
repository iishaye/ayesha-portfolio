<?php
require_once __DIR__ . '/config/bootstrap.php';

$repo = new PortfolioRepository();
$data = $repo->getPublicData();
$profile = $data['profile'] ?? [];

$brandName = explode(' ', trim((string)($profile['name'] ?? 'Ayesha')))[0] ?: 'Ayesha';
$footerBrand = $brandName;
$footerText = $profile['title'] ?? 'Frontend Developer';

include __DIR__ . '/includes/public_header.php';
?>

<section class="auth-section">
  <div class="container">
    <div class="auth-grid">
      <div class="auth-info">
        <span class="auth-label">Register</span>
        <h2 class="auth-title">Create an account</h2>
        <p class="auth-text">Sign up to chat and collaborate with me.</p>
      </div>

      <div class="auth-form-wrap">
        <form method="POST" action="handlers/app.php?action=register" class="auth-form">
          <div class="form-group">
            <input type="text" name="name" placeholder="Full name" required>
          </div>

          <div class="form-group">
            <input type="email" name="email" placeholder="Email address" required>
          </div>

          <div class="form-group">
            <textarea name="bio" rows="4" placeholder="Short bio (optional)"></textarea>
          </div>

          <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
          </div>

          <button type="submit" class="cta-btn">Create Account</button>

          <p class="auth-helper-text">Already have an account? <a href="login.php">Login</a></p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>