document.addEventListener('DOMContentLoaded', () => {
  const navLinks = [...document.querySelectorAll('.navmenu a[href^="#"]')];
  const sections = [...document.querySelectorAll('section[id]')];
  if (!navLinks.length || !sections.length) return;
  const setActive = () => {
    const offset = 130;
    let current = sections[0].id;
    sections.forEach((section) => {
      const top = section.offsetTop - offset;
      const bottom = top + section.offsetHeight;
      if (window.scrollY >= top && window.scrollY < bottom) current = section.id;
    });
    navLinks.forEach((link) => link.classList.toggle('active', link.getAttribute('href') === `#${current}`));
  };
  window.addEventListener('scroll', setActive, { passive: true });
  setActive();
});
