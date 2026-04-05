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
        <span class="auth-label">Login</span>
        <h2 class="auth-title">Welcome back</h2>
        <p class="auth-text">Log in to chat and collaborate with me.</p>
      </div>

      <div class="auth-form-wrap">
        <form method="POST" action="handlers/app.php?action=login" class="auth-form">
          <div class="form-group">
            <input type="email" name="email" placeholder="Email address" required>
          </div>

          <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
          </div>

          <button type="submit" class="cta-btn">Login</button>

          <p class="auth-helper-text">Don’t have an account? <a href="register.php">Create one</a></p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/public_footer.php'; ?>