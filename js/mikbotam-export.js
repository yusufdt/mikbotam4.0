/* MIKbotam — tombol ekspor/cetak tabel yang jelas dan hasilnya mudah dibaca. */
(function (window, $) {
  'use strict';

  if (!$ || !$.fn.DataTable) return;

  function pad(n) {
    return n < 10 ? '0' + n : String(n);
  }

  function tanggalHariIni() {
    var d = new Date();
    return d.getDate() + '-' + pad(d.getMonth() + 1) + '-' + d.getFullYear();
  }

  function namaFile(judul) {
    var d = new Date();
    return judul + ' ' + d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate());
  }

  /* Badge/HTML tidak ikut tercetak: ambil teksnya saja untuk PDF/Excel/CSV/print. */
  function teksEkspor(data, type) {
    if (type === 'display' || type === 'filter') return data;
    var teks = $('<div/>').html(String(data == null ? '' : data)).text();
    return teks.replace(/\s+/g, ' ').trim();
  }

  function opsiEkspor($table) {
    var jumlahKolom = $table.find('thead th').length;
    var kolomAksi = jumlahKolom - 1;

    return {
      columns: function (idx) {
        return idx !== kolomAksi;
      },
      orthogonal: 'export'
    };
  }

  function mkAngka(nilai) {
    if (typeof nilai === 'number') return nilai;
    var teks = String(nilai == null ? '' : nilai).replace(/[^\d,-]/g, '').replace(',', '.');
    return parseFloat(teks) || 0;
  }

  function mkRupiah(nilai) {
    return 'Rp ' + mkAngka(nilai).toFixed(2)
      .replace('.', ',')
      .replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  }

  function stylePrint() {
    return '@page{size:A4 landscape;margin:12mm;}' +
      'body{font-family:Arial,Helvetica,sans-serif;color:#111;background:#fff;}' +
      'h1{font-size:16pt;margin:0 0 3mm;}' +
      '.mk-print-meta{font-size:9pt;color:#555;margin-bottom:5mm;}' +
      'table.dataTable{border-collapse:collapse!important;width:100%!important;font-size:9pt;}' +
      'table.dataTable thead th{background:#e9eef2!important;color:#111!important;border:1px solid #999!important;padding:5px;text-align:left;}' +
      'table.dataTable tbody td{border:1px solid #bbb!important;padding:4px 5px;color:#111!important;background:#fff!important;}' +
      'table.dataTable tbody tr:nth-child(even) td{background:#f7f9fa!important;}' +
      '.dt-buttons,.dataTables_filter,.dataTables_length,.dataTables_paginate,.dataTables_info{display:none!important;}' +
      'thead{display:table-header-group;}tr{page-break-inside:avoid;}';
  }

  function pdfCustomize(doc, judul) {
    var layout = {
      hLineWidth: function () { return 0.4; },
      vLineWidth: function () { return 0.4; },
      hLineColor: function () { return '#bbbbbb'; },
      vLineColor: function () { return '#dddddd'; },
      paddingLeft: function () { return 4; },
      paddingRight: function () { return 4; },
      paddingTop: function () { return 3; },
      paddingBottom: function () { return 3; }
    };

    doc.pageMargins = [28, 36, 28, 36];
    doc.defaultStyle.fontSize = 8;
    doc.defaultStyle.color = '#111111';
    doc.styles.tableHeader = {
      fontSize: 8, bold: true, fillColor: '#e9eef2', color: '#111111', alignment: 'left'
    };
    doc.styles.tableBodyEven = { fillColor: '#ffffff' };
    doc.styles.tableBodyOdd = { fillColor: '#f7f9fa' };

    doc.content.forEach(function (blok) {
      if (!blok.table) return;
      blok.layout = layout;
      blok.table.body.forEach(function (baris) {
        baris.forEach(function (sel) {
          if (sel && typeof sel === 'object') delete sel.fillColor;
        });
      });
    });

    doc.header = {
      columns: [{ text: judul, fontSize: 13, bold: true, alignment: 'left' }],
      margin: [28, 12, 28, 0]
    };
    doc.footer = function (halaman, total) {
      return {
        columns: [
          { text: 'MIKBOTAM · ' + tanggalHariIni(), alignment: 'left' },
          { text: 'Halaman ' + halaman + ' dari ' + total, alignment: 'right' }
        ],
        fontSize: 7,
        margin: [28, 0, 28, 12]
      };
    };
  }

  function konfigurasi($table, judul) {
    var ekspor = opsiEkspor($table);
    var kelas = 'dt-button btn btn-sm btn-outline-primary mk-export-btn';

    return {
      dom: 'Bfrtip',
      ordering: false,
      paging: false,
      info: false,
      scrollX: true,
      scrollY: 350,
      autoWidth: false,
      language: {
        search: '',
        searchPlaceholder: 'Cari data...',
        lengthMenu: '_MENU_ data/halaman',
        emptyTable: 'Belum ada data.',
        zeroRecords: 'Tidak ada data yang cocok.'
      },
      columnDefs: [{ targets: '_all', render: teksEkspor }],
      buttons: [
        {
          extend: 'pdfHtml5',
          text: '<i class="fa fa-file-pdf-o mr-1"></i> PDF',
          titleAttr: 'Unduh PDF',
          className: kelas,
          filename: namaFile(judul),
          orientation: 'landscape',
          pageSize: 'A4',
          exportOptions: ekspor,
          customize: function (doc) { pdfCustomize(doc, judul); }
        },
        {
          extend: 'excelHtml5',
          text: '<i class="fa fa-file-excel-o mr-1"></i> Excel',
          titleAttr: 'Unduh Excel',
          className: kelas,
          filename: namaFile(judul),
          title: judul,
          exportOptions: ekspor
        },
        {
          extend: 'csvHtml5',
          text: '<i class="fa fa-database mr-1"></i> CSV',
          titleAttr: 'Unduh CSV',
          className: kelas,
          filename: namaFile(judul),
          fieldSeparator: ';',
          exportOptions: ekspor
        },
        {
          extend: 'print',
          text: '<i class="fa fa-print mr-1"></i> Cetak',
          titleAttr: 'Cetak tabel',
          className: kelas,
          title: judul,
          message: 'Dicetak pada ' + tanggalHariIni() + ' · MIKBOTAM',
          orientation: 'landscape',
          pageSize: 'A4',
          exportOptions: ekspor,
          customize: function (win) {
            $(win.document.head).append('<style>' + stylePrint() + '</style>');
            $(win.document.body).find('table').addClass('mk-print-table');
          }
        }
      ]
    };
  }

  function pasang($table) {
    if (!$table.length || !$.fn.dataTable.isDataTable($table)) return;

    var judul = $table.attr('id') === 'userreport'
      ? 'Laporan Riwayat Per User'
      : 'Riwayat Transaksi Mikbotam';
    var opsi = konfigurasi($table, judul);

    if ($table.attr('id') === 'userreport') {
      opsi.footerCallback = function () {
        var api = this.api();
        var jumlah = function (idx) {
          return api.column(idx).data().reduce(function (a, b) {
            return mkAngka(a) + mkAngka(b);
          }, 0);
        };

        $(api.column(1).footer()).html('Total');
        $(api.column(6).footer()).html(mkRupiah(jumlah(6)));
        $(api.column(7).footer()).html(mkRupiah(jumlah(7)));
      };
    }

    $table.DataTable().destroy();
    $table.DataTable(opsi);
  }

  $(document).ready(function () {
    pasang($('#userhistory'));
    pasang($('#userreport'));
  });
})(window, window.jQuery);
