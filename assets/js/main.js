/**
 * MediCore Health Center — Client interactions
 */

(function () {
  'use strict';

  const mobileNav = document.querySelector('[data-mobile-nav]');
  const navToggle = document.querySelector('[data-nav-toggle]');
  const navClose = document.querySelector('[data-nav-close]');

  function openNav() {
    if (!mobileNav || !navToggle) return;
    mobileNav.hidden = false;
    mobileNav.classList.add('is-open');
    navToggle.setAttribute('aria-expanded', 'true');
    document.body.classList.add('no-scroll');
  }

  function closeNav() {
    if (!mobileNav || !navToggle) return;
    mobileNav.classList.remove('is-open');
    navToggle.setAttribute('aria-expanded', 'false');
    document.body.classList.remove('no-scroll');
    window.setTimeout(function () {
      if (!mobileNav.classList.contains('is-open')) {
        mobileNav.hidden = true;
      }
    }, 300);
  }

  if (navToggle) {
    navToggle.addEventListener('click', openNav);
  }

  if (navClose) {
    navClose.addEventListener('click', closeNav);
  }

  if (mobileNav) {
    mobileNav.addEventListener('click', function (event) {
      if (event.target === mobileNav) {
        closeNav();
      }
    });
  }

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      closeNav();
    }
  });

  document.querySelectorAll('[data-faq-toggle]').forEach(function (button) {
    button.addEventListener('click', function () {
      const item = button.closest('.faq-item');
      const answer = item?.querySelector('.faq-item__answer');
      const isOpen = item?.classList.contains('is-open');

      document.querySelectorAll('.faq-item.is-open').forEach(function (openItem) {
        if (openItem !== item) {
          openItem.classList.remove('is-open');
          openItem.querySelector('.faq-item__question')?.setAttribute('aria-expanded', 'false');
          openItem.querySelector('.faq-item__answer')?.setAttribute('hidden', '');
        }
      });

      if (!item || !answer) return;

      if (isOpen) {
        item.classList.remove('is-open');
        button.setAttribute('aria-expanded', 'false');
        answer.setAttribute('hidden', '');
      } else {
        item.classList.add('is-open');
        button.setAttribute('aria-expanded', 'true');
        answer.removeAttribute('hidden');
      }
    });
  });
})();
