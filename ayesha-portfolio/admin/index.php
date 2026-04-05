<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$userId = (int) $_SESSION['user_id'];
$user = new User();
$projectModel = new Project();
$skillModel = new Skill();
$contactModel = new ContactMessage();
$workModel = new WorkExperience();
$educationModel = new Education();
$profile = $user->getProfile($userId) ?: ['name' => '', 'title' => '', 'bio' => '', 'image' => ''];
$projects = $projectModel->getAll();
$skills = $skillModel->getAll();
$notifications = array_slice($contactModel->getAll(), 0, 5);
$timeline = count($workModel->getAll($userId)) + count($educationModel->getAll($userId));
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/admin_layout_start.php';
?>
<div class="admin-hero">
  <div><h2>Welcome back, <?= e($profile['name'] ?: 'Admin') ?></h2><p>Manage your portfolio content and keep your public site updated from one place.</p></div>
  <div class="admin-hero-actions"><a class="admin-pill-link" href="edit_profile.php">Edit Profile</a><a class="admin-pill-link secondary" href="projects.php">Manage Projects</a></div>
</div>
<section class="admin-stats-grid">
  <article class="admin-stat-card"><span class="stat-label">Projects</span><strong><?= count($projects) ?></strong><p>Total live portfolio entries</p></article>
  <article class="admin-stat-card"><span class="stat-label">Technologies</span><strong><?= count($skills) ?></strong><p>Skills shown in About section</p></article>
  <article class="admin-stat-card"><span class="stat-label">Messages</span><strong><?= $contactModel->unreadCount() ?></strong><p>Unread contact notifications</p></article>
  <article class="admin-stat-card"><span class="stat-label">Timeline</span><strong><?= $timeline ?></strong><p>Work + education entries</p></article>
</section>
<section class="admin-overview-row">
  <div class="admin-panel">
    <div class="admin-panel-head"><h3 class="admin-panel-title">Profile Overview</h3><a class="admin-text-link" href="edit_profile.php">Edit</a></div>
    <div class="admin-profile">
      <div class="profile-pic" <?= !empty($profile['image']) ? 'style="background-image:url(' . e('../' . $profile['image']) . '); background-size:cover; background-position:center;"' : '' ?>></div>
      <div class="profile-info"><h4 class="profile-name"><?= e($profile['name'] ?: 'Your name') ?></h4><p class="profile-title"><?= e($profile['title'] ?: 'Your title') ?></p><p class="profile-desc"><?= e($profile['bio'] ?: 'Add a short bio to make your introduction stronger.') ?></p></div>
    </div>
  </div>
  <div class="admin-panel">
    <div class="admin-panel-head"><h3 class="admin-panel-title">Latest Notifications</h3><a class="admin-text-link" href="contacts.php">View all</a></div>
    <ul class="notification-list">
      <?php if ($notifications): foreach ($notifications as $note): ?>
        <li class="notification <?= (int)$note['is_read'] === 0 ? 'unread' : '' ?>"><strong><?= e($note['name']) ?> · <?= e($note['email']) ?></strong><span><?= e(mb_strimwidth($note['message'], 0, 90, '…')) ?></span></li>
      <?php endforeach; else: ?>
        <li class="notification"><span>No contact messages yet.</span></li>
      <?php endif; ?>
    </ul>
  </div>
</section>
<section class="admin-grid">
  <article class="admin-card quick-card"><h3>Projects</h3><p>Add new case studies and keep your portfolio fresh.</p><a href="projects.php">Open Projects →</a></article>
  <article class="admin-card quick-card"><h3>Technologies</h3><p>Upload logos and set skill percentages shown in the About section.</p><a href="skills.php">Open Technologies →</a></article>
  <article class="admin-card quick-card"><h3>Messages</h3><p>Check client inquiries sent from your public contact form.</p><a href="contacts.php">Open Inbox →</a></article>
</section>
<?php include __DIR__ . '/../includes/admin_layout_end.php'; ?>
