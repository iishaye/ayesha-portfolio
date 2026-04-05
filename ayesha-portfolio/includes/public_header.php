
<?php
$flash = get_flash();
$currentFile = basename($_SERVER['PHP_SELF']);
$showAuthCtas = $showAuthCtas ?? true;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Ayesha Portfolio') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Pacifico&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css?v=v4">
  <link rel="stylesheet" href="assets/css/responsive.css?v=2">
</head>
<body class="<?= e($bodyClass ?? 'index-page') ?>">
<header class="header">
  <div class="branding">
    <div class="container header-inner">
      <a href="index.php" class="logo" aria-label="<?= e($brandName ?? 'Ayesha') ?>">
        <img src="assets/img/icons/logo.svg" alt="<?= e($brandName ?? 'Ayesha') ?> logo" class="site-logo">
      </a>

      <nav class="navmenu" aria-label="Primary navigation">
        <div class="navmenu-panel">
          <div class="navmenu-header">
            <span class="navmenu-title">Menu</span>
            <button type="button" class="navmenu-close" aria-label="Close navigation">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>

          <ul>
            <li><a href="<?= $currentFile === 'index.php' ? '#hero' : 'index.php#hero' ?>">Home</a></li>
            <li><a href="<?= $currentFile === 'index.php' ? '#about' : 'index.php#about' ?>">About</a></li>
            <li><a href="<?= $currentFile === 'index.php' ? '#projects' : 'index.php#projects' ?>">Projects</a></li>
            <li><a href="<?= $currentFile === 'index.php' ? '#services' : 'index.php#services' ?>">Services</a></li>
            <li><a href="<?= $currentFile === 'index.php' ? '#contacts' : 'index.php#contacts' ?>">Contacts</a></li>
          </ul>

          <?php if ($showAuthCtas): ?>
            <div class="navmenu-actions">
              <?php if (is_admin()): ?>
                <a class="login-link" href="admin/index.php">Dashboard</a>
                <a class="cta-btn cta-btn-sm" href="handlers/app.php?action=logout">Logout</a>
              <?php else: ?>
                <a class="login-link <?= $currentFile === 'login.php' ? 'active' : '' ?>" href="login.php">Login</a>
                <a class="cta-btn cta-btn-sm" href="register.php">Get Started</a>
              <?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
      </nav>

      <button class="mobile-nav-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
      </button>

      <div class="header-actions">
        <?php if ($showAuthCtas): ?>
          <?php if (is_admin()): ?>
            <a class="login-link" href="admin/index.php">Dashboard</a>
            <a class="cta-btn cta-btn-sm" href="handlers/app.php?action=logout">Logout</a>
          <?php else: ?>
            <a class="login-link <?= $currentFile === 'login.php' ? 'active' : '' ?>" href="login.php">Login</a>
            <a class="cta-btn cta-btn-sm" href="register.php">Get Started</a>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</header>

<div class="navmenu-overlay" aria-hidden="true"></div>

<?php if ($flash): ?>
  <div class="flash flash-<?= e($flash['type']) ?>"><div class="container"><?= e($flash['message']) ?></div></div>
<?php endif; ?>
