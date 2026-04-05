document.addEventListener('DOMContentLoaded', () => {
  const root = document.documentElement;
  const buttons = document.querySelectorAll('.theme-toggle');
  const key = 'ayesha-theme';
  const applyTheme = (theme) => {
    root.setAttribute('data-theme', theme);
    buttons.forEach((button) => {
      const icon = button.querySelector('i');
      const text = button.querySelector('span');
      if (icon) icon.className = theme === 'light' ? 'fa-regular fa-moon' : 'fa-regular fa-sun';
      if (text) text.textContent = theme === 'light' ? 'Night' : 'Light';
    });
  };
  applyTheme(localStorage.getItem(key) || 'dark');
  buttons.forEach((button) => button.addEventListener('click', () => {
    const next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
    localStorage.setItem(key, next);
    applyTheme(next);
  }));
});
