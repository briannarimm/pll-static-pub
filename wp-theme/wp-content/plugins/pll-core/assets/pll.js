/* People's Law Library: Quick Exit, menus, and the Print Page button. No libraries needed. */
(function () {
  var root = document.documentElement;
  root.classList.remove('no-js');
  root.classList.add('js');

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    quickExit();
    navMenus();
    printButtons();
    pageUrl();
  });

  function quickExit() {
    var links = document.querySelectorAll('[data-quick-exit]');
    Array.prototype.forEach.call(links, function (a) {
      a.addEventListener('click', function (e) {
        e.preventDefault();
        var url = a.getAttribute('data-quick-exit');
        // Same tab, and the current page is replaced, so Back does not return to it.
        window.location.replace(url);
      });
    });
  }

  function navMenus() {
    var bar = document.querySelector('.pll-navbar');
    if (!bar) return;
    var toggle = bar.querySelector('.pll-navbar__toggle');
    if (toggle) {
      toggle.addEventListener('click', function () {
        var open = bar.classList.toggle('is-open');
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    }

    var wide = window.matchMedia('(min-width: 900px)');
    var items = bar.querySelectorAll('.pll-menu__item--has-menu');

    function setOpen(li, open) {
      var link = li.querySelector('.pll-menu__link');
      li.classList.toggle('is-open', open);
      li.classList.toggle('is-closed', !open);
      if (link) link.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    function closeAll(except) {
      Array.prototype.forEach.call(items, function (li) {
        if (li !== except) setOpen(li, false);
      });
    }

    Array.prototype.forEach.call(items, function (li) {
      var link = li.querySelector('.pll-menu__link');
      li.classList.add('is-closed');

      li.addEventListener('mouseenter', function () { if (wide.matches) { closeAll(li); setOpen(li, true); } });
      li.addEventListener('mouseleave', function () { if (wide.matches) setOpen(li, false); });
      li.addEventListener('focusin', function () {
        if (li.getAttribute('data-esc') === '1') return;
        if (wide.matches) { closeAll(li); setOpen(li, true); }
      });
      li.addEventListener('focusout', function (e) {
        if (!li.contains(e.relatedTarget)) { setOpen(li, false); li.removeAttribute('data-esc'); }
      });

      link.addEventListener('touchstart', function () { li.setAttribute('data-touch', '1'); }, { passive: true });
      link.addEventListener('click', function (e) {
        if (wide.matches && li.getAttribute('data-touch') === '1' && !li.classList.contains('is-touch-open')) {
          e.preventDefault();
          closeAll(li);
          setOpen(li, true);
          li.classList.add('is-touch-open');
        }
      });

      li.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && li.classList.contains('is-open')) {
          li.setAttribute('data-esc', '1');
          setOpen(li, false);
          link.focus();
        }
      });
    });

    document.addEventListener('click', function (e) {
      if (!bar.contains(e.target)) {
        closeAll(null);
        Array.prototype.forEach.call(items, function (li) { li.classList.remove('is-touch-open'); });
      }
    });
  }

  // The details bar shows the address the reader is on.
  function pageUrl() {
    if (!/^https?:$/.test(window.location.protocol)) return;
    var spots = document.querySelectorAll('[data-page-url]');
    Array.prototype.forEach.call(spots, function (el) {
      el.textContent = window.location.origin + window.location.pathname;
    });
  }

  function printButtons() {
    var btns = document.querySelectorAll('[data-print]');
    Array.prototype.forEach.call(btns, function (b) {
      b.addEventListener('click', function () { window.print(); });
    });
  }
})();
