document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('.mobile-nav-toggle');
  const nav = document.querySelector('.navmenu');
  const overlay = document.querySelector('.navmenu-overlay');
  const navLinks = document.querySelectorAll('.navmenu a');
  const desktopBreakpoint = 1024;

  if (!toggle || !nav || !overlay) return;

  const isMobileContext = () => window.innerWidth <= desktopBreakpoint;

  const openMenu = () => {
    if (!isMobileContext()) return;
    nav.classList.add('is-open');
    overlay.classList.add('is-open');
    document.body.classList.add('nav-open');
    toggle.setAttribute('aria-expanded', 'true');
  };

  const closeMenu = () => {
    nav.classList.remove('is-open');
    overlay.classList.remove('is-open');
    document.body.classList.remove('nav-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', (event) => {
    event.preventDefault();
    if (nav.classList.contains('is-open')) closeMenu();
    else openMenu();
  });

  overlay.addEventListener('click', closeMenu);

  nav.addEventListener('click', (event) => {
    const closeTrigger = event.target.closest('.navmenu-close');
    const linkTrigger = event.target.closest('a');

    if (closeTrigger) {
      event.preventDefault();
      closeMenu();
      return;
    }

    if (linkTrigger && isMobileContext()) {
      closeMenu();
    }
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeMenu();
  });

  window.addEventListener('resize', () => {
    if (!isMobileContext()) closeMenu();
  });
});