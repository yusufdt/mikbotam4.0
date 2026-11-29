/* MIKbotam — pengalih tema dark/light + efek transisi.
 * Berjalan lebih awal di <head> untuk mencegah flash tema.
 */
(function (window, document) {
  'use strict';

  var KEY = 'mkTheme';
  var VALID = { dark: true, light: true };

  function read() {
    try {
      var saved = window.localStorage.getItem(KEY);
      return VALID[saved] ? saved : 'light';
    } catch (err) {
      return 'light';
    }
  }

  function store(theme) {
    try { window.localStorage.setItem(KEY, theme); } catch (err) { /* noop */ }
  }

  function syncButtons(theme) {
    var isLight = theme === 'light';
    var buttons = document.querySelectorAll('[data-mk-theme-toggle]');
    for (var i = 0; i < buttons.length; i++) {
      var btn = buttons[i];
      var icon = btn.querySelector('[data-mk-theme-icon]');
      if (icon) {
        icon.className = 'fa ' + (isLight ? 'fa-moon-o' : 'fa-sun-o');
      }
      var label = isLight ? 'Ganti ke tema gelap' : 'Ganti ke tema terang';
      btn.setAttribute('title', label);
      btn.setAttribute('aria-label', label);
      btn.setAttribute('aria-pressed', isLight ? 'true' : 'false');
    }
  }

  function syncMeta(theme) {
    var scheme = document.querySelector('meta[name="color-scheme"]');
    if (scheme) scheme.setAttribute('content', theme);
    var color = document.querySelector('meta[name="theme-color"]');
    if (color) color.setAttribute('content', theme === 'light' ? '#f4f7fb' : '#080e1a');
  }

  function apply(theme, animate) {
    if (!VALID[theme]) theme = 'dark';
    document.documentElement.setAttribute('data-theme', theme);
    syncMeta(theme);
    syncButtons(theme);
    if (animate && document.documentElement.classList) {
      var root = document.documentElement;
      root.classList.remove('mk-theme-anim');
      /* Force reflow agar animasi terulang saat diklik cepat. */
      void root.offsetWidth;
      root.classList.add('mk-theme-anim');
      window.setTimeout(function () { root.classList.remove('mk-theme-anim'); }, 420);
    }
  }

  function current() {
    return document.documentElement.getAttribute('data-theme') || read();
  }

  function set(theme, animate) {
    if (!VALID[theme]) return;
    store(theme);
    apply(theme, animate !== false);
  }

  function ensureFloatingButton() {
    if (!document.body) return;
    if (!document.querySelector('[data-mk-theme-toggle]')) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'mk-icon-btn mk-theme-floating';
      btn.setAttribute('data-mk-theme-toggle', '');
      btn.innerHTML = '<i class="fa" data-mk-theme-icon></i>';
      document.body.appendChild(btn);
    }
    /* Tombol di shell utama baru ada setelah body diparse. */
    syncButtons(current());
  }

  function init() {
    apply(read(), false);
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', ensureFloatingButton);
    } else {
      ensureFloatingButton();
    }
  }

  document.addEventListener('click', function (event) {
    var target = event.target;
    var btn = target && target.closest ? target.closest('[data-mk-theme-toggle]') : null;
    if (!btn) return;
    event.preventDefault();
    set(current() === 'light' ? 'dark' : 'light', true);
  });

  window.MKTheme = { get: current, set: set, toggle: function () { set(current() === 'light' ? 'dark' : 'light', true); } };

  init();
})(window, document);
