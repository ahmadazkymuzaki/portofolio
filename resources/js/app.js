import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Admin Shell controller for Dark/Light theme, mobile sidebar, and mobile quick-actions drawer
Alpine.data('adminShell', () => ({
  sidebarOpen: false,
  actionsOpen: false,
  darkMode: localStorage.getItem('azky_cms_dark') === 'true',
  init() {
    this.syncTheme();
  },
  toggleTheme() {
    this.darkMode = !this.darkMode;
    localStorage.setItem('azky_cms_dark', this.darkMode ? 'true' : 'false');
    this.syncTheme();
  },
  syncTheme() {
    document.documentElement.classList.toggle('dark', this.darkMode);
  },
}));

Alpine.start();
