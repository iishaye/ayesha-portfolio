document.addEventListener('DOMContentLoaded', () => {
  const overlay = document.getElementById('modalOverlay');
  if (!overlay) return;

  const modals = [...overlay.querySelectorAll('.modal-card')];

  const hideAll = () => {
    overlay.classList.add('hidden');
    modals.forEach((modal) => modal.classList.add('hidden'));
  };

  const fillMap = (map) => {
    Object.entries(map).forEach(([id, value]) => {
      const el = document.getElementById(id);
      if (el) el.value = value || '';
    });
  };

  document.querySelectorAll('[data-open-modal]').forEach((button) => {
    button.addEventListener('click', () => {
      const modalId = button.dataset.openModal;
      const modal = document.getElementById(modalId);
      if (!modal) return;

      // Reset all modals first
      modals.forEach((m) => m.classList.add('hidden'));

      // Project modal
      if (modalId === 'projectModal') {
        fillMap({
          project_id: button.dataset.id,
          project_title: button.dataset.title,
          project_description: button.dataset.description,
          project_technologies: button.dataset.technologies,
          project_github: button.dataset.github,
          project_demo: button.dataset.demo
        });
      }

      // Skill modal
      if (modalId === 'skillModal') {
        fillMap({
          skill_id: button.dataset.id,
          skill_name: button.dataset.skill_name,
          skill_description: button.dataset.description,
          skill_level: button.dataset.level
        });
      }

      // Work modal
      if (modalId === 'workModal') {
        fillMap({
          work_id: button.dataset.id,
          work_title: button.dataset.title,
          work_range: button.dataset.range,
          work_description: button.dataset.description
        });
      }

      // Education modal
      if (modalId === 'eduModal') {
        fillMap({
          edu_id: button.dataset.id,
          edu_program: button.dataset.program,
          edu_year: button.dataset.year,
          edu_school: button.dataset.school
        });
      }

      // Reply modal
      if (modalId === 'replyModal') {
        fillMap({
          reply_contact_id: button.dataset.id,
          reply_contact_name: button.dataset.name,
          reply_contact_email: button.dataset.email,
          reply_subject: 'Regarding your message',
          reply_message: ''
        });
      }

      overlay.classList.remove('hidden');
      modal.classList.remove('hidden');
    });
  });

  overlay.addEventListener('click', (event) => {
    if (event.target === overlay) hideAll();
  });

  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', hideAll);
  });
});
