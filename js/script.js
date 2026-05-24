/* ========================================
   PL/SQL Documentation - Main Script
   Handles all interactive features
   ======================================== */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initSidebar();
    initSearch();
    initCopyButtons();
    initActivePageHighlight();
    initMobileNav();
    initSmoothScrolling();
    initAccordion();
  });

  /* ---- Sidebar Toggle ---- */
  function initSidebar() {
    var toggleBtn = document.getElementById('sidebar-toggle');
    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebar-overlay');

    if (toggleBtn && sidebar) {
      toggleBtn.addEventListener('click', function () {
        sidebar.classList.toggle('open');
        if (overlay) overlay.classList.toggle('active');
        document.body.classList.toggle('overflow-hidden');
      });
    }

    if (overlay) {
      overlay.addEventListener('click', function () {
        sidebar.classList.remove('open');
        overlay.classList.remove('active');
        document.body.classList.remove('overflow-hidden');
      });
    }
  }

  /* ---- Accordion Categories ---- */
  function initAccordion() {
    var categories = document.querySelectorAll('.sidebar-category');
    categories.forEach(function (cat) {
      var header = cat.querySelector('.category-header');
      if (header) {
        header.addEventListener('click', function () {
          cat.classList.toggle('open');
        });
      }
    });

    // Auto-open category containing active link
    var activeLink = document.querySelector('.sidebar-link.active');
    if (activeLink) {
      var parentCat = activeLink.closest('.sidebar-category');
      if (parentCat) {
        parentCat.classList.add('open');
      }
    }
  }

  /* ---- Search Filtering ---- */
  function initSearch() {
    var searchInput = document.getElementById('search-input');
    var searchResults = document.getElementById('search-results');

    if (!searchInput) return;

    var links = document.querySelectorAll('.sidebar-link');
    var allItems = [];
    links.forEach(function (link) {
      allItems.push({
        text: link.textContent.trim().toLowerCase(),
        href: link.getAttribute('href'),
        label: link.textContent.trim(),
        element: link
      });
    });

    searchInput.addEventListener('input', function () {
      var query = this.value.trim().toLowerCase();
      if (query.length < 2) {
        if (searchResults) searchResults.innerHTML = '';
        if (searchResults) searchResults.classList.add('hidden');
        // Show all categories
        document.querySelectorAll('.sidebar-category').forEach(function (c) {
          c.style.display = '';
        });
        links.forEach(function (l) { l.style.display = ''; });
        return;
      }

      var matches = allItems.filter(function (item) {
        return item.text.indexOf(query) !== -1;
      });

      if (searchResults) {
        searchResults.classList.remove('hidden');
        searchResults.innerHTML = '';

        if (matches.length === 0) {
          searchResults.innerHTML = '<div class="px-3 py-2 text-sm text-gray-500 dark:text-gray-400">No results found</div>';
        } else {
          matches.forEach(function (match) {
            var div = document.createElement('a');
            div.href = match.href;
            div.className = 'block px-3 py-2 text-sm rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300';
            div.textContent = match.label;
            searchResults.appendChild(div);
          });
        }
      }

      // Filter sidebar items
      document.querySelectorAll('.sidebar-category').forEach(function (cat) {
        var catLinks = cat.querySelectorAll('.sidebar-link');
        var hasMatch = false;
        catLinks.forEach(function (link) {
          var text = link.textContent.trim().toLowerCase();
          if (text.indexOf(query) !== -1) {
            link.style.display = '';
            hasMatch = true;
          } else {
            link.style.display = 'none';
          }
        });
        cat.style.display = hasMatch ? '' : 'none';
        if (hasMatch) cat.classList.add('open');
      });
    });

    // Close search results on click outside
    document.addEventListener('click', function (e) {
      if (searchResults && !searchInput.contains(e.target) && !searchResults.contains(e.target)) {
        searchResults.classList.add('hidden');
      }
    });
  }

  /* ---- Copy Code Buttons ---- */
  function initCopyButtons() {
    var copyBtns = document.querySelectorAll('.copy-btn');
    copyBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        var wrapper = btn.closest('.code-block-wrapper');
        var code = wrapper ? wrapper.querySelector('code') : null;
        if (!code) return;

        var text = code.textContent;
        navigator.clipboard.writeText(text).then(function () {
          btn.classList.add('copied');
          var originalHTML = btn.innerHTML;
          btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Copied!';
          setTimeout(function () {
            btn.classList.remove('copied');
            btn.innerHTML = originalHTML;
          }, 2000);
        }).catch(function () {
          // Fallback
          var textarea = document.createElement('textarea');
          textarea.value = text;
          textarea.style.position = 'fixed';
          textarea.style.opacity = '0';
          document.body.appendChild(textarea);
          textarea.select();
          document.execCommand('copy');
          document.body.removeChild(textarea);
          btn.classList.add('copied');
          var originalHTML = btn.innerHTML;
          btn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Copied!';
          setTimeout(function () {
            btn.classList.remove('copied');
            btn.innerHTML = originalHTML;
          }, 2000);
        });
      });
    });
  }

  /* ---- Active Page Highlighting ---- */
  function initActivePageHighlight() {
    var currentPath = window.location.pathname;
    var links = document.querySelectorAll('.sidebar-link');
    links.forEach(function (link) {
      var href = link.getAttribute('href');
      if (!href) return;
      // Normalize paths for comparison
      var linkPath = href.replace(/^\.\.\//, '/').replace(/^\.\//, '/');
      if (currentPath.indexOf(linkPath) !== -1 || linkPath.indexOf(currentPath.split('/').pop()) !== -1) {
        link.classList.add('active');
        var parentCat = link.closest('.sidebar-category');
        if (parentCat) parentCat.classList.add('open');
      }
    });
  }

  /* ---- Mobile Navigation ---- */
  function initMobileNav() {
    // Close sidebar on link click (mobile)
    if (window.innerWidth <= 1024) {
      var links = document.querySelectorAll('.sidebar-link');
      var sidebar = document.getElementById('sidebar');
      var overlay = document.getElementById('sidebar-overlay');

      links.forEach(function (link) {
        link.addEventListener('click', function () {
          if (sidebar) sidebar.classList.remove('open');
          if (overlay) overlay.classList.remove('active');
          document.body.classList.remove('overflow-hidden');
        });
      });
    }
  }

  /* ---- Smooth Scrolling ---- */
  function initSmoothScrolling() {
    var anchors = document.querySelectorAll('a[href^="#"]');
    anchors.forEach(function (anchor) {
      anchor.addEventListener('click', function (e) {
        var targetId = this.getAttribute('href');
        if (targetId === '#') return;
        var target = document.querySelector(targetId);
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      });
    });
  }

})();
