
<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();
$projectModel = new Project();
$projects = $projectModel->getAll();
$pageTitle = 'Projects';
include __DIR__ . '/../includes/admin_layout_start.php';
?>
<div class="admin-card">
  <div class="card-header">
    <div>
      <h3>Manage Projects</h3>
      <p class="muted-text">Create, update, and delete portfolio cards shown on the public homepage.</p>
    </div>
    <button class="admin-btn-primary" type="button" data-open-modal="projectModal">+ Add Project</button>
  </div>

  <div class="project-admin-grid">
    <?php if ($projects): foreach ($projects as $project): ?>
      <article class="project-admin-card">
        <img src="<?= e('../' . ($project['thumbnail'] ?: 'assets/img/projects/1.png')) ?>" alt="<?= e($project['title']) ?> thumbnail">
        <div class="project-admin-content">
          <h4><?= e($project['title']) ?></h4>
          <p><?= e($project['description']) ?></p>

          <?php if (!empty($project['technologies_used'])): ?>
            <div class="admin-project-tech-wrap">
              <?php foreach (array_filter(array_map('trim', explode(',', (string) $project['technologies_used']))) as $tech): ?>
                <span class="admin-project-tech-chip"><?= e($tech) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div class="sub-card-actions">
            <button
              class="admin-btn-secondary"
              type="button"
              data-open-modal="projectModal"
              data-id="<?= (int) $project['id'] ?>"
              data-title="<?= e($project['title']) ?>"
              data-description="<?= e($project['description']) ?>"
              data-technologies="<?= e($project['technologies_used'] ?? '') ?>"
              data-github="<?= e($project['github_link']) ?>"
              data-demo="<?= e($project['live_demo']) ?>"
            >Edit</button>
            <form action="../handlers/app.php?action=delete-project" method="POST">
              <input type="hidden" name="id" value="<?= (int) $project['id'] ?>">
              <button type="submit" class="admin-btn-danger">Delete</button>
            </form>
          </div>
        </div>
      </article>
    <?php endforeach; else: ?>
      <p class="muted-text">No projects added yet.</p>
    <?php endif; ?>
  </div>
</div>

<div id="modalOverlay" class="modal-overlay hidden">
  <div id="projectModal" class="modal-card hidden">
    <div class="modal-top"><h3>Project Details</h3><button type="button" class="modal-close" data-close-modal>×</button></div>
    <form action="../handlers/app.php?action=save-project" method="POST" enctype="multipart/form-data">
      <input type="hidden" name="id" id="project_id">
      <input class="admin-input" type="text" name="title" id="project_title" placeholder="Project title" required>
      <textarea class="admin-textarea" name="description" id="project_description" placeholder="Description" required></textarea>
      <input class="admin-input" type="text" name="technologies_used" id="project_technologies" placeholder="Technologies used (comma separated)">
      <input class="admin-input" type="file" name="thumbnail" accept="image/*">
      <input class="admin-input" type="url" name="github" id="project_github" placeholder="GitHub link">
      <input class="admin-input" type="url" name="demo" id="project_demo" placeholder="Live demo link">
      <div class="modal-actions"><button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button><button type="submit" class="admin-btn-primary">Save</button></div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/../includes/admin_layout_end.php'; ?>
