document.addEventListener('DOMContentLoaded', () => {
  const htmlEl = document.documentElement;
  const toggleBtn = document.getElementById('themeToggle');
  const toggleIcon = document.getElementById('themeIcon');

  const applyTheme = (theme) => {
    htmlEl.setAttribute('data-bs-theme', theme);
    localStorage.setItem('simaservis_theme', theme);
    if (toggleIcon) {
      toggleIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
    }
  };

  const currentTheme = htmlEl.getAttribute('data-bs-theme') || 'light';
  applyTheme(currentTheme);

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      const nextTheme = htmlEl.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
      applyTheme(nextTheme);
    });
  }
});
