/**
 * Patient portal sidebar toggle.
 */
(function () {
  'use strict';

  var sidebar = document.querySelector('[data-portal-sidebar]');
  var overlay = document.querySelector('[data-portal-overlay]');
  var toggle = document.querySelector('[data-portal-toggle]');

  function openSidebar() {
    if (!sidebar || !overlay) return;
    overlay.hidden = false;
    sidebar.classList.add('is-open');
    overlay.classList.add('is-open');
    document.body.classList.add('no-scroll');
  }

  function closeSidebar() {
    if (!sidebar || !overlay) return;
    sidebar.classList.remove('is-open');
    overlay.classList.remove('is-open');
    document.body.classList.remove('no-scroll');
    window.setTimeout(function () {
      if (!sidebar.classList.contains('is-open')) {
        overlay.hidden = true;
      }
    }, 300);
  }

  if (toggle) {
    toggle.addEventListener('click', openSidebar);
  }

  if (overlay) {
    overlay.addEventListener('click', closeSidebar);
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeSidebar();
    }
  });
})();
