/* MIKbotam — tes koneksi router yang mengikuti tema aktif. */
(function (window) {
  'use strict';

  var $ = window.jQuery || window.$;
  if (!$) return;

  var loading =
    '<div class="mk-conn-box is-loading" role="status">' +
      '<strong><i class="fa fa-spinner fa-pulse mg-r-2"></i> Menguji koneksi…</strong>' +
      '<small>Mohon tunggu beberapa detik.</small>' +
    '</div>';

  var failed =
    '<div class="mk-conn-box is-error" role="alert">' +
      '<strong>Gagal terhubung</strong>' +
      '<small>Tidak dapat menghubungi server. Silakan coba lagi.</small>' +
    '</div>';

  window.testcon = function () {
    var $target = $('#test-connect');
    if (!$target.length) return;

    /* Hentikan teks berjalan agar tidak menimpa hasil tes. */
    var writer = window.MKTypewriter;
    if (writer && typeof writer.stop === 'function') writer.stop();

    $target.html(loading);

    $.ajax({
      type: 'POST',
      url: '../Prosses/conntest.php?cmd=testcon',
      cache: false,
      data: {
        ip: $('#ip').val(),
        user: $('#username').val(),
        pass: $('#password').val(),
        portapi: $('#portapi').val()
      },
      success: function (response) { $target.html(response); },
      error: function () { $target.html(failed); }
    });
  };
})(window);
