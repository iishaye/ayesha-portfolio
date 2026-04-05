
<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$contactModel = new ContactMessage();
$unreadContacts = $contactModel->unreadCount();
$currentAdminPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Admin Dashboard';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/admin.css?v=v4">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-inner">
      <div class="admin-sidebar-header">
        <div>
          <div class="admin-logo-text">Ayesha</div>
          <div class="admin-logo-subtext">Portfolio CMS</div>
        </div>
        <button type="button" class="admin-sidebar-close" aria-label="Close menu">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <nav class="admin-nav">
        <a href="index.php" class="admin-link <?= $currentAdminPage==='index.php' ? 'active' : '' ?>"><span class="admin-link-icon"><i class="fa-solid fa-house"></i></span><span>Dashboard</span></a>
        <a href="edit_profile.php" class="admin-link <?= $currentAdminPage==='edit_profile.php' ? 'active' : '' ?>"><span class="admin-link-icon"><i class="fa-solid fa-user-pen"></i></span><span>Profile</span></a>
        <a href="projects.php" class="admin-link <?= $currentAdminPage==='projects.php' ? 'active' : '' ?>"><span class="admin-link-icon"><i class="fa-solid fa-folder-open"></i></span><span>Projects</span></a>
        <a href="skills.php" class="admin-link <?= $currentAdminPage==='skills.php' ? 'active' : '' ?>"><span class="admin-link-icon"><i class="fa-solid fa-bolt"></i></span><span>Skills</span></a>
        <a href="contacts.php" class="admin-link <?= $currentAdminPage==='contacts.php' ? 'active' : '' ?>"><span class="admin-link-icon"><i class="fa-solid fa-bell"></i></span><span>Notifications</span><?php if ($unreadContacts > 0): ?><span class="admin-badge"><?= $unreadContacts ?></span><?php endif; ?></a>
      </nav>
    </div>
  </aside>

  <div class="admin-sidebar-overlay" aria-hidden="true"></div>

  <main class="admin-main">
    <header class="admin-header">
      <div class="admin-header-title-wrap">
        <h1><?= e($pageTitle) ?></h1>
      </div>

      <button class="admin-mobile-toggle" type="button" aria-label="Open admin menu" aria-expanded="false">
        <i class="fa-solid fa-bars"></i>
      </button>

      <div class="admin-header-actions">
        <a href="../index.php" class="admin-header-link">View Site</a>
        <a href="../handlers/app.php?action=logout" class="admin-header-logout">Logout</a>
      </div>
    </header>

    <?php if ($flash = get_flash()): ?><div class="admin-flash admin-flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
    <section class="admin-content">
