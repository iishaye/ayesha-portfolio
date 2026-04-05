
document.addEventListener('DOMContentLoaded', () => {
  const sidebar = document.getElementById('adminSidebar');
  const toggle = document.querySelector('.admin-mobile-toggle');
  const closeBtn = document.querySelector('.admin-sidebar-close');
  const overlay = document.querySelector('.admin-sidebar-overlay');
  const desktopBreakpoint = 1024;

  if (!sidebar || !toggle || !overlay) return;

  const isSmallScreen = () => window.innerWidth <= desktopBreakpoint;

  const openSidebar = () => {
    if (!isSmallScreen()) return;
    sidebar.classList.add('is-open');
    overlay.classList.add('is-open');
    document.body.classList.add('admin-nav-open');
    toggle.setAttribute('aria-expanded', 'true');
  };

  const closeSidebar = () => {
    sidebar.classList.remove('is-open');
    overlay.classList.remove('is-open');
    document.body.classList.remove('admin-nav-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', (event) => {
    event.preventDefault();
    if (sidebar.classList.contains('is-open')) closeSidebar();
    else openSidebar();
  });

  closeBtn?.addEventListener('click', closeSidebar);
  overlay.addEventListener('click', closeSidebar);

  sidebar.addEventListener('click', (event) => {
    const navLink = event.target.closest('.admin-link');
    if (navLink && isSmallScreen()) closeSidebar();
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeSidebar();
  });

  window.addEventListener('resize', () => {
    if (!isSmallScreen()) closeSidebar();
  });
});
