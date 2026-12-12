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
    search();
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

  function search() {
    var box = document.getElementById('pll-search-results');
    if (!box) return;
    var status = document.getElementById('pll-search-status');
    var input = document.getElementById('pll-search-page-input');
    var params = new URLSearchParams(window.location.search);
    var q = (params.get('q') || '').trim();
    if (input) input.value = q;
    if (!q) { status.textContent = box.getAttribute('data-empty'); return; }

    status.textContent = box.getAttribute('data-loading');
    fetch(box.getAttribute('data-index'))
      .then(function (r) { return r.json(); })
      .then(function (pages) { render(rank(pages, q), q); })
      .catch(function () { status.textContent = box.getAttribute('data-error'); });

    function norm(s) {
      return (s || '').toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    }

    function rank(pages, query) {
      var terms = norm(query).split(/\s+/).filter(function (t) { return t.length > 1; });
      if (!terms.length) terms = [norm(query)];
      var out = [];
      pages.forEach(function (p) {
        var title = norm(p.title), summary = norm(p.summary), body = norm(p.content), score = 0, all = true;
        terms.forEach(function (t) {
          var hit = false;
          if (title.indexOf(t) > -1) { score += 10; hit = true; }
          if (summary.indexOf(t) > -1) { score += 4; hit = true; }
          if (body.indexOf(t) > -1) { score += 1; hit = true; }
          if (!hit) all = false;
        });
        if (all && score > 0) out.push({ page: p, score: score });
      });
      out.sort(function (a, b) { return b.score - a.score || a.page.title.localeCompare(b.page.title); });
      return out.slice(0, 50);
    }

    function render(results, query) {
      box.innerHTML = '';
      var tpl = results.length === 1 ? box.getAttribute('data-one') : box.getAttribute('data-many');
      status.textContent = tpl.replace('%n', results.length).replace('%q', query);
      results.forEach(function (r) {
        var li = document.createElement('li');
        var a = document.createElement('a');
        a.href = r.page.url;
        a.textContent = r.page.title;
        li.appendChild(a);
        if (r.page.path) {
          var path = document.createElement('p');
          path.className = 'pll-results__path';
          path.textContent = r.page.path.replace(/\s*›\s*$/, '');
          li.appendChild(path);
        }
        if (r.page.summary) {
          var p = document.createElement('p');
          p.textContent = r.page.summary;
          li.appendChild(p);
        }
        box.appendChild(li);
      });
    }
  }
})();
