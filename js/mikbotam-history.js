/* MIKbotam — hapus riwayat transaksi per baris / per bulan. */
(function (window, $) {
  'use strict';
  if (!$) return;

  /* DataTables dipakai di halaman ini. Saat tbody kosong, pesan bawaan
     diganti agar tidak dobled dengan empty state milik panel. */
  if ($.fn.dataTable && $.fn.dataTable.defaults) {
    $.extend(true, $.fn.dataTable.defaults, { language: { emptyTable: '' } });
  }

  $(function () {
    var $table = $('#userhistory');
    var $count = $('#mkRiwayatCount');
    if (!$table.length) return;

    function kirim(data, $row) {
      var $tombol = $row ? $row.find('.mk-hapus-riwayat') : $('#mkHapusBulan');
      $tombol.prop('disabled', true);

      $.ajax({
        url: '../Prosses/historydelete.php',
        type: 'POST',
        dataType: 'json',
        data: data,
        cache: false
      }).done(function (res) {
        if (res && res.ok) {
          if ($row) $row.fadeOut(180);
          if ($count && $row) {
            var sisa = Math.max(0, parseInt($count.text(), 10) - (res.deleted || 1));
            $count.text(sisa + ' transaksi');
          }
          window.setTimeout(function () { window.location.reload(); }, 220);
        } else {
          window.alert((res && res.message) || 'Gagal menghapus riwayat.');
          $tombol.prop('disabled', false);
        }
      }).fail(function () {
        window.alert('Gagal menghubungi server. Silakan coba lagi.');
        $tombol.prop('disabled', false);
      });
    }

    $table.on('click', '.mk-hapus-riwayat', function () {
      var $btn = $(this);
      var no = $btn.attr('data-no');
      var ket = $btn.attr('data-ket') || 'transaksi ini';

      if (!no) return;
      if (!window.confirm('HAPUS TRANSAKSI\n\n' + ket + '\n\nData akan dihapus permanen dan tidak dapat dikembalikan.')) return;

      kirim({ mode: 'row', no: no }, $btn.closest('tr'));
    });

    $('#mkHapusBulan').on('click', function () {
      var val = $('#mkBulanRiwayat').val();
      if (!val || val.indexOf('-') === -1) return;

      var bagian = val.split('-');
      var label = $('#mkBulanRiwayat option:selected').text();

      if (!window.confirm('HAPUS RIWAYAT PER BULAN\n\n' + label + '\n\nSemua transaksi pada bulan ini akan dihapus permanen.\nSaldo reseller TIDAK berubah.')) return;

      kirim({ mode: 'month', month: bagian[1], year: bagian[0] }, null);
    });
  });
})(window, window.jQuery);
