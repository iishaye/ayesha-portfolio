<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$userId = (int) $_SESSION['user_id'];
$user = new User();
$workModel = new WorkExperience();
$educationModel = new Education();
$profile = $user->getProfile($userId) ?: ['name' => '', 'title' => '', 'bio' => '', 'image' => ''];
$workList = $workModel->getAll($userId);
$education = $educationModel->getAll($userId);
$pageTitle = 'Edit Profile';
include __DIR__ . '/../includes/admin_layout_start.php';
?>
<form class="admin-card admin-profile-card" action="../handlers/app.php?action=save-profile" method="POST">
  <div class="profile-edit-layout">
    <div class="profile-image-col-active">
      <div class="profile-pic profile-pic-lg" <?= !empty($profile['image']) ? 'style="background-image:url(' . e('../' . $profile['image']) . '); background-size:cover; background-position:center;"' : '' ?>></div>
      <button class="admin-btn-secondary" type="button" data-open-modal="imageModal">Edit Image</button>
    </div>
    <div class="profile-fields">
      <label class="field-group"><span>Name</span><input class="admin-input" type="text" name="name" value="<?= e($profile['name']) ?>" required></label>
      <label class="field-group"><span>Title</span><input class="admin-input" type="text" name="title" value="<?= e($profile['title']) ?>"></label>
      <label class="field-group"><span>Bio</span><textarea class="admin-textarea" name="bio" rows="6"><?= e($profile['bio']) ?></textarea></label>
      <button class="admin-btn-primary" type="submit">Save Profile</button>
    </div>
  </div>
</form>
<div class="admin-two-col">
  <div class="admin-card">
    <div class="card-header"><h3>Work Experience</h3><button class="admin-btn-primary admin-btn-sm" type="button" data-open-modal="workModal">+ Add</button></div>
    <?php if ($workList): foreach ($workList as $w): ?>
      <div class="sub-card">
        <div class="sub-card-header"><strong><?= e($w['title']) ?></strong><span><?= e($w['date_range']) ?></span></div>
        <p class="sub-card-text"><?= e($w['description']) ?></p>
        <div class="sub-card-actions">
          <button class="admin-btn-secondary" type="button" data-open-modal="workModal" data-id="<?= (int) $w['id'] ?>" data-title="<?= e($w['title']) ?>" data-range="<?= e($w['date_range']) ?>" data-description="<?= e($w['description']) ?>">Edit</button>
          <form action="../handlers/app.php?action=delete-experience" method="POST"><input type="hidden" name="id" value="<?= (int) $w['id'] ?>"><button type="submit" class="admin-btn-danger">Delete</button></form>
        </div>
      </div>
    <?php endforeach; else: ?><p class="muted-text">No work experience added yet.</p><?php endif; ?>
  </div>
  <div class="admin-card">
    <div class="card-header"><h3>Education</h3><button class="admin-btn-primary admin-btn-sm" type="button" data-open-modal="eduModal">+ Add</button></div>
    <?php if ($education): foreach ($education as $e): ?>
      <div class="sub-card">
        <div class="sub-card-header"><strong><?= e($e['program']) ?></strong><span><?= e($e['year']) ?></span></div>
        <p class="sub-card-text"><?= e($e['school']) ?></p>
        <div class="sub-card-actions">
          <button class="admin-btn-secondary" type="button" data-open-modal="eduModal" data-id="<?= (int) $e['id'] ?>" data-program="<?= e($e['program']) ?>" data-year="<?= e($e['year']) ?>" data-school="<?= e($e['school']) ?>">Edit</button>
          <form action="../handlers/app.php?action=delete-education" method="POST"><input type="hidden" name="id" value="<?= (int) $e['id'] ?>"><button type="submit" class="admin-btn-danger">Delete</button></form>
        </div>
      </div>
    <?php endforeach; else: ?><p class="muted-text">No education added yet.</p><?php endif; ?>
  </div>
</div>
<div id="modalOverlay" class="modal-overlay hidden">
  <div id="workModal" class="modal-card hidden">
    <div class="modal-top"><h3>Work Experience</h3><button type="button" class="modal-close" data-close-modal>×</button></div>
    <form action="../handlers/app.php?action=save-experience" method="POST">
      <input type="hidden" name="id" id="work_id">
      <input class="admin-input" id="work_title" name="title" placeholder="Job title" required>
      <input class="admin-input" id="work_range" name="date_range" placeholder="Date range" required>
      <textarea class="admin-textarea" id="work_description" name="description" placeholder="Describe your responsibilities" required></textarea>
      <div class="modal-actions"><button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button><button type="submit" class="admin-btn-primary">Save</button></div>
    </form>
  </div>
  <div id="eduModal" class="modal-card hidden">
    <div class="modal-top"><h3>Education</h3><button type="button" class="modal-close" data-close-modal>×</button></div>
    <form action="../handlers/app.php?action=save-education" method="POST">
      <input type="hidden" name="id" id="edu_id">
      <input class="admin-input" id="edu_program" name="program" placeholder="Program" required>
      <input class="admin-input" id="edu_year" name="year" placeholder="Year" required>
      <input class="admin-input" id="edu_school" name="school" placeholder="School" required>
      <div class="modal-actions"><button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button><button type="submit" class="admin-btn-primary">Save</button></div>
    </form>
  </div>
  <div id="imageModal" class="modal-card hidden">
    <div class="modal-top"><h3>Update Profile Image</h3><button type="button" class="modal-close" data-close-modal>×</button></div>
    <form action="../handlers/app.php?action=upload-profile-image" method="POST" enctype="multipart/form-data">
      <input class="admin-input" type="file" name="profile_image" accept="image/*" required>
      <div class="modal-actions"><button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button><button type="submit" class="admin-btn-primary">Save</button></div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/admin_layout_end.php'; ?>
