/* MIKbotam UI v2 — interaksi ringan untuk dark control center. */
(function ($) {
  'use strict';

  function toggleSidebar(force) {
    var $sidebar = $('.mk-sidebar');
    var $overlay = $('.mk-overlay');
    var open = typeof force === 'boolean' ? force : !$sidebar.hasClass('open');
    $sidebar.toggleClass('open', open);
    $overlay.toggleClass('show', open);
  }

  function updateClock() {
    var el = document.getElementById('mkClock');
    if (!el) return;
    var d = new Date();
    var pad = function (n) { return n < 10 ? '0' + n : n; };
    el.textContent = pad(d.getHours()) + ':' + pad(d.getMinutes()) + ':' + pad(d.getSeconds()) + ' WIB';
  }

  $(function () {
    // Sidebar off-canvas (mobile) + toggle desktop collapse.
    $(document).on('click', '[data-mk-toggle="sidebar"]', function (e) {
      e.preventDefault();
      toggleSidebar();
    });
    $(document).on('click', '.mk-overlay', function () { toggleSidebar(false); });
    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') toggleSidebar(false);
    });

    // Submenu grup.
    $(document).on('click', '[data-mk-toggle="submenu"]', function (e) {
      e.preventDefault();
      var $btn = $(this);
      var $sub = $($btn.attr('data-mk-target'));
      var expanded = $btn.attr('aria-expanded') === 'true';
      $btn.attr('aria-expanded', String(!expanded));
      $sub.toggleClass('open', !expanded);
    });

    // Buka otomatis grup yang memuat menu aktif.
    $('.mk-nav-sub').each(function () {
      if ($(this).find('a.active').length) {
        $(this).addClass('open');
        var id = $(this).attr('id');
        if (id) {
          $('[data-mk-target="#' + id + '"]').attr('aria-expanded', 'true');
        }
      }
    });

    // Jam realtime.
    updateClock();
    if (window.setInterval) window.setInterval(updateClock, 1000);

    // Tooltip/popover hanya jika plugin tersedia.
    if ($.fn.tooltip) $('[data-toggle="tooltip"]').tooltip();
    if ($.fn.popover) $('[data-toggle="popover"]').popover();

    // Highlight.js opsional.
    if (window.hljs && $('pre code').length) {
      $('pre code').each(function (i, block) { window.hljs.highlightBlock(block); });
    }

    // Select2 hanya jika plugin aktif.
    if ($.fn.select2 && $('.select2id').length) {
      try { $('.select2id').select2({ theme: 'default', width: '100%' }); } catch (err) { /* noop */ }
    }
  });
})(jQuery);
