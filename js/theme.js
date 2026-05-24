/* ========================================
   Theme System - Dark/Light Mode
   Only file for theme management
   ======================================== */

(function () {
  'use strict';

  const THEME_KEY = 'plsql-docs-theme';

  function getStoredTheme() {
    return localStorage.getItem(THEME_KEY);
  }

  function getPreferredTheme() {
    const stored = getStoredTheme();
    if (stored) return stored;
    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
  }

  function applyTheme(theme) {
    const root = document.documentElement;
    if (theme === 'dark') {
      root.classList.add('dark');
    } else {
      root.classList.remove('dark');
    }
    localStorage.setItem(THEME_KEY, theme);
    updateToggleIcons(theme);
  }

  function updateToggleIcons(theme) {
    var sunIcons = document.querySelectorAll('.theme-icon-sun');
    var moonIcons = document.querySelectorAll('.theme-icon-moon');
    sunIcons.forEach(function (el) {
      el.style.display = theme === 'dark' ? 'block' : 'none';
    });
    moonIcons.forEach(function (el) {
      el.style.display = theme === 'dark' ? 'none' : 'block';
    });
  }

  function toggleTheme() {
    var current = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    var next = current === 'dark' ? 'light' : 'dark';
    applyTheme(next);
  }

  // Apply theme immediately to prevent flash
  applyTheme(getPreferredTheme());

  // Listen for system theme changes
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
    if (!getStoredTheme()) {
      applyTheme(e.matches ? 'dark' : 'light');
    }
  });

  // Expose toggle function globally
  window.toggleTheme = toggleTheme;

  // Re-apply icons once DOM is ready
  document.addEventListener('DOMContentLoaded', function () {
    var theme = getPreferredTheme();
    updateToggleIcons(theme);
  });
})();
