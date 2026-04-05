<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_admin();

$contactModel = new ContactMessage();
$contacts = $contactModel->getAll();
$pageTitle = 'Notifications';

include __DIR__ . '/../includes/admin_layout_start.php';
?>

<div class="admin-card">
  <div class="card-header">
    <div>
      <h3>Contact Form Notifications</h3>
      <p class="muted-text">Messages submitted from your public portfolio contact form appear here automatically.</p>
    </div>
  </div>

  <div class="stack-list contact-stack-list">
    <?php if ($contacts): ?>
      <?php foreach ($contacts as $contact): ?>
        <article class="stack-list-item contact-item <?= (int) $contact['is_read'] === 0 ? 'contact-item-unread' : '' ?>">
          <div class="contact-item-body">
            <div class="contact-meta">
              <strong><?= e($contact['name']) ?></strong>
              <span><?= e($contact['email']) ?></span>

              <?php if (!empty($contact['created_at'])): ?>
                <span><?= e(date('M d, Y h:i A', strtotime($contact['created_at']))) ?></span>
              <?php endif; ?>
            </div>

            <p><?= e($contact['message']) ?></p>

            <?php if (!empty($contact['replied_at'])): ?>
              <div class="contact-replied-note">
                <strong>Last reply:</strong>
                <span><?= e($contact['reply_subject'] ?? 'No subject') ?></span>
                <small><?= e(date('M d, Y h:i A', strtotime($contact['replied_at']))) ?></small>
              </div>
            <?php endif; ?>

            <div class="sub-card-actions contact-actions">
              <?php if ((int) $contact['is_read'] === 0): ?>
                <form action="../handlers/app.php?action=mark-contact-read" method="POST">
                  <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
                  <button class="admin-btn-secondary" type="submit">Mark as read</button>
                </form>
              <?php endif; ?>

              <button
                class="admin-btn-primary"
                type="button"
                data-open-modal="replyModal"
                data-id="<?= (int) $contact['id'] ?>"
                data-name="<?= e($contact['name']) ?>"
                data-email="<?= e($contact['email']) ?>"
              >
                Reply
              </button>

              <form action="../handlers/app.php?action=delete-contact" method="POST">
                <input type="hidden" name="id" value="<?= (int) $contact['id'] ?>">
                <button class="admin-btn-danger" type="submit">Delete</button>
              </form>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="muted-text">No notifications yet.</p>
    <?php endif; ?>
  </div>
</div>

<div id="modalOverlay" class="modal-overlay hidden">
  <div id="replyModal" class="modal-card hidden">
    <div class="modal-top">
      <h3>Reply to Contact</h3>
      <button type="button" class="modal-close" data-close-modal>×</button>
    </div>

    <form action="../handlers/app.php?action=reply-contact" method="POST">
      <input type="hidden" name="id" id="reply_contact_id">

      <input
        class="admin-input"
        type="text"
        id="reply_contact_name"
        readonly
      >

      <input
        class="admin-input"
        type="email"
        id="reply_contact_email"
        readonly
      >

      <input
        class="admin-input"
        type="text"
        name="subject"
        id="reply_subject"
        placeholder="Email subject"
        required
      >

      <textarea
        class="admin-textarea"
        name="reply_message"
        id="reply_message"
        rows="8"
        placeholder="Write your reply here"
        required
      ></textarea>

      <div class="modal-actions">
        <button type="button" class="admin-btn-secondary" data-close-modal>Cancel</button>
        <button type="submit" class="admin-btn-primary">Send Email</button>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../includes/admin_layout_end.php'; ?>