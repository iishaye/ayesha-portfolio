<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$skillModel = new Skill();
$skills = $skillModel->getAll();
$pageTitle = 'Skills';
include __DIR__ . '/../includes/admin_layout_start.php';
?>
<div class="admin-card">
  <div class="card-header">
    <div>
      <h3>Manage Technologies & Skills</h3>
      <p class="muted-text">Add the technology name, upload its logo, and set a proficiency percentage. These will appear in the public About section.</p>
    </div>
    <button class="admin-btn-primary" type="button" data-open-modal="skillModal">+ Add Technology</button>
  </div>
  <div class="stack-list tech-stack-admin-list">
    <?php if ($skills): foreach ($skills as $skill): ?>
      <div class="stack-list-item tech-stack-item">
        <div class="tech-stack-item-main">
          <div class="tech-logo-admin-wrap">
            <?php if (!empty($skill['logo_path'])): ?>
              <img src="<?= e('../' . $skill['logo_path']) ?>" alt="<?= e($skill['skill_name']) ?> logo" class="tech-logo-admin-img">
            <?php else: ?>
              <span class="tech-logo-admin-fallback"><?= e(strtoupper(substr($skill['skill_name'], 0, 1))) ?></span>
            <?php endif; ?>
          </div>
          <div>
            <strong><?= e($skill['skill_name']) ?></strong>
            <p><?= e($skill['description'] ?: 'No description added yet.') ?></p>
            <div class="admin-skill-progress"><span style="width: <?= (int) ($skill['level'] ?? 0) ?>%"></span></div>
            <small class="muted-text">Proficiency: <?= e((string) ($skill['level'] ?? 0)) ?>%</small>
          </div>
        </div>
        <div class="sub-card-actions">
          <button class="admin-btn-secondary" type="button" data-open-modal="skillModal" data-id="<?= (int) $skill['id'] ?>" data-skill_name="<?= e($skill['skill_name']) ?>" data-description="<?= e($skill['description']) ?>" data-level="<?= e((string) ($skill['level'] ?? 0)) ?>">Edit</button>
          <form action="../handlers/app.php?action=delete-skill" method="POST"><input type="hidden" name="id" value="<?= (int) $skill['id'] ?>"><button type="submit" class="admin-btn-danger">Delete</button></form>
        </div>
      </div>
    <?php endforeach; else: ?><p class="muted-text">No technologies saved yet.</p><?php endif; ?>
  </div>
</div>
<div id="modalOverlay" class="modal-overlay hidden">
  <div id="skillModal" class="modal-card hidden">
    <div class="modal-top"><h3>Technology Details</h3><button type="button" class="modal-close" data-close-modal>×</button></div>
    <form action="../handlers/app.php?action=save-skill" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="skill_id">
      <input class="admin-input" type="text" name="skill_name" id="skill_name" placeholder="Technology / skill name" required>
      <textarea class="admin-textarea" name="description" id="skill_description" placeholder="Short description"></textarea>
      <input class="admin-input" type="number" name="level" id="skill_level" min="0" max="100" placeholder="Proficiency percentage (0-100)">
      <input class="admin-input" type="file" name="skill_logo" accept="image/*">
      <p class="muted-text">Upload a PNG, JPG, or WebP logo. Transparent PNG/WebP works best.</p>
      <div class="modal-actions"><button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button><button type="submit" class="admin-btn-primary">Save</button></div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/admin_layout_end.php'; ?>
