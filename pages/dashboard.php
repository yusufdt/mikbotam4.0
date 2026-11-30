<?php
	//=====================================================START====================//

	/*
	 *  Base Code   : BangAchil
	 *  Modifikasi UI: MIKbotam Dark Control Center v2
	 */

	//=====================================================START SCRIPT====================//

	error_reporting(0);

	if (!isset($_SESSION["Mikbotamuser"])) {
		header("Location:../admin/login.php");
	} else {
		include '../config/system.conn.php';
		include '../config/system.byte.php';
		include '../Api/routeros_api.class.php';
		$datavoucher = sethistory($id);
		$TotalReg    = is_array($datavoucher) ? count($datavoucher) : 0;

		// Daftar semua bulan yang memiliki riwayat (tidak hanya 30 hari terakhir).
		$namaBulanIndo = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
			'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
		$bulanRiwayat = [];
		foreach (gethistorymonths() as $kunciBulan) {
			$bagian = explode('-', $kunciBulan);
			$bulanRiwayat[$kunciBulan] = $namaBulanIndo[(int)$bagian[1]] . ' ' . $bagian[0];
		}
		date_default_timezone_set('Asia/Jakarta');
		$API = new routeros_api();

		// Default agar panel tetap informatif walau koneksi router gagal.
		$routername = '-'; $board = '-'; $version = '-'; $platform = '-';
		$cpu = '-'; $cpufreq = '-'; $cpucount = '-'; $cpuload = '-';
		$memory = '-'; $fremem = '-'; $hdd = '-'; $frehdd = '-';
		$mempersen = '-'; $hddpersen = '-'; $sehat = '-'; $kerusakan = '-';
		$uptime = '-'; $sector = '-'; $setelahreboot = '-';
		$interfaces = [];
		$routerConnected = false;

		if ($API->connect($mikrotik_ip, $mikrotik_username, $mikrotik_password, $mikrotik_port)) {
			$routerConnected = true;
			$IDENTITY      = $API->comm('/system/identity/getall');
			$routername    = isset($IDENTITY['0']['name']) ? $IDENTITY['0']['name'] : '-';

			// Daftar interface untuk widget monitoring trafik di dashboard.
			$ifaceRows = $API->comm('/interface/getall');
			if (is_array($ifaceRows)) {
				foreach ($ifaceRows as $ifaceRow) {
					if (!empty($ifaceRow['name'])) $interfaces[] = $ifaceRow['name'];
				}
			}
			$health        = $API->comm("/system/health/print");
			$dhealth       = isset($health['0']) ? $health['0'] : [];
			$ARRAY         = $API->comm("/system/resource/print");
			$first         = isset($ARRAY['0']) ? $ARRAY['0'] : [];

			$memperc       = isset($first['total-memory'], $first['free-memory']) && $first['total-memory'] > 0
				? ($first['free-memory'] / $first['total-memory']) : 0;
			$hddperc       = isset($first['total-hdd-space'], $first['free-hdd-space']) && $first['total-hdd-space'] > 0
				? ($first['free-hdd-space'] / $first['total-hdd-space']) : 0;
			$mempersen     = number_format($memperc * 100, 1);
			$hddpersen     = number_format($hddperc * 100, 1);
			$sehat         = isset($dhealth['temperature']) ? $dhealth['temperature'] : '-';
			$platform      = isset($first['platform']) ? $first['platform'] : '-';
			$board         = isset($first['board-name']) ? $first['board-name'] : '-';
			$version       = isset($first['version']) ? $first['version'] : '-';
			$architecture  = isset($first['architecture-name']) ? $first['architecture-name'] : '-';
			$cpu           = isset($first['cpu']) ? $first['cpu'] : '-';
			$cpuload       = isset($first['cpu-load']) ? $first['cpu-load'] : '-';
			$uptime        = isset($first['uptime']) ? $first['uptime'] : '-';
			$cpufreq       = isset($first['cpu-frequency']) ? $first['cpu-frequency'] : '-';
			$cpucount      = isset($first['cpu-count']) ? $first['cpu-count'] : '-';
			$memory        = isset($first['total-memory']) ? formatBytes($first['total-memory']) : '-';
			$fremem        = isset($first['free-memory']) ? formatBytes($first['free-memory']) : '-';
			$hdd           = isset($first['total-hdd-space']) ? formatBytes($first['total-hdd-space']) : '-';
			$frehdd        = isset($first['free-hdd-space']) ? formatBytes($first['free-hdd-space']) : '-';
			$sector        = isset($first['write-sect-total']) ? $first['write-sect-total'] : '-';
			$setelahreboot = isset($first['write-sect-since-reboot']) ? $first['write-sect-since-reboot'] : '-';
			$kerusakan     = isset($first['bad-blocks']) ? $first['bad-blocks'] : '-';
		}
	}

?>

<script type="text/javascript" src="../lib/jquery.marquee/lib/jquery.marquee.min.js"></script>
<script type="text/javascript" src="../lib/highchart/highcharts.js"></script>
<script>
$(document).ready(function () {
  if ($.fn.marquee) { $('#marquee1').marquee({ showSpeed: 850, scrollSpeed: 40 }); }

  // Data router di-refresh setiap 1 menit tanpa mengubah logika aplikasi.
  var endpoints = [
    ['.user-online', '../Graph/Getactive.php?Online'],
    ['.cpu-load', '../Graph/Getactive.php?cpu'],
    ['.free-memory', '../Graph/Getactive.php?free-memory'],
    ['.up-time', '../Graph/Getactive.php?uptime'],
    ['.ap-online', '../Graph/Getactive.php?aponline']
  ];
  function refreshLive() {
    endpoints.forEach(function (item) {
      $(item[0]).load(item[1]).fadeIn('fast');
    });
  }
  refreshLive();
  setInterval(refreshLive, 60000);
});
</script>
<script>
/* Widget Monitoring Trafik ringkas di Dashboard (refresh tiap 5 detik). */
$(function () {
  var $status = $('#mkDashTrafficStatus');
  var $select = $('#mkDashInterface');
  var mkDashRouterName = <?=json_encode($routername, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);?>;
  var timer = null;

  if (!window.Highcharts || !$status.length || !$select.length) {
    $status.text('Highcharts tidak termuat');
    return;
  }

  function mkDashFormat(nilai) {
    if (!nilai) return '0 bps';
    var satuan = ['bps', 'kbps', 'Mbps', 'Gbps', 'Tbps'];
    var i = parseInt(Math.floor(Math.log(nilai) / Math.log(1024)), 10);
    if (i < 0 || i >= satuan.length) i = satuan.length - 1;
    return parseFloat((nilai / Math.pow(1024, i)).toFixed(2)) + ' ' + satuan[i];
  }

  var chart = Highcharts.chart('mkDashTrafficChart', {
    chart: {
      type: 'areaspline',
      animation: Highcharts.svg,
      backgroundColor: 'transparent',
      style: { fontFamily: 'Inter, sans-serif' }
    },
    title: { text: null },
    subtitle: { text: null },
    credits: { enabled: false },
    legend: {
      verticalAlign: 'bottom',
      itemStyle: { color: '#94a6c0', fontSize: '11px', fontWeight: '500' }
    },
    xAxis: {
      type: 'datetime',
      tickPixelInterval: 90,
      lineColor: 'rgba(148,163,184,.26)',
      gridLineColor: 'rgba(148,163,184,.14)',
      labels: { style: { color: '#94a6c0' } }
    },
    yAxis: {
      title: { text: null },
      gridLineColor: 'rgba(148,163,184,.14)',
      labels: {
        formatter: function () { return mkDashFormat(this.value); },
        style: { color: '#94a6c0' }
      }
    },
    tooltip: { shared: true, xDateFormat: '%H:%M:%S' },
    plotOptions: { areaspline: { fillOpacity: 0.12, marker: { enabled: false } } },
    series: [
      { name: 'Tx', color: '#008080', data: [] },
      { name: 'Rx', color: '#f86c6b', data: [] }
    ]
  });

  function ambilTraffic() {
    var iface = $select.val();
    if (!iface) {
      $status.text('Pilih interface dulu');
      return;
    }

    $.ajax({
      url: '../Graph/Graph.php?interface=' + encodeURIComponent(iface),
      dataType: 'json',
      cache: false,
      success: function (data) {
        var midata = typeof data === 'string' ? JSON.parse(data) : data;
        var tx = midata && midata[0] && midata[0].data ? midata[0].data[0] : null;
        var rx = midata && midata[1] && midata[1].data ? midata[1].data[0] : null;
        var TX = parseInt(tx, 10);
        var RX = parseInt(rx, 10);

        if (isNaN(TX) || isNaN(RX)) {
          $status.text('Data router belum tersedia');
          return;
        }

        var x = (new Date()).getTime();
        var shift = chart.series[0].data.length > 19;
        chart.series[0].addPoint([x, TX], true, shift);
        chart.series[1].addPoint([x, RX], true, shift);
        $status.text(mkDashRouterName + ' · Diperbarui ' + new Date().toLocaleTimeString('id-ID'));
      },
      error: function (xhr, textStatus) {
        $status.text('Gagal ambil data (' + textStatus + ')');
      }
    });
  }

  function jalankanTraffic() {
    if (timer) clearInterval(timer);
    ambilTraffic();
    timer = setInterval(ambilTraffic, 5000);
  }

  $select.on('change', jalankanTraffic);
  jalankanTraffic();
});
</script>

<div class="sl-pagebody">
  <div class="mk-stat-grid">
    <div class="mk-stat">
      <div class="mk-stat-label">Voucher Bulan Ini</div>
      <div class="mk-stat-value"><?=countvoucher();?> <span style="font-size:13px;">voucher</span></div>
      <div class="mk-stat-foot"><i class="fa fa-ticket mr-1"></i> Transaksi terverifikasi</div>
    </div>
    <div class="mk-stat">
      <div class="mk-stat-label">Total Deposit</div>
      <div class="mk-stat-value" style="font-size:22px;"><?=rupiah(getcounttopup());?></div>
      <div class="mk-stat-foot"><span class="up"><i class="fa fa-arrow-up mr-1"></i> Top up reseller</span></div>
    </div>
    <div class="mk-stat">
      <div class="mk-stat-label">Total Pendapatan</div>
      <div class="mk-stat-value" style="font-size:22px;"><?=rupiah(estimasidata());?></div>
      <div class="mk-stat-foot"><i class="fa fa-line-chart mr-1"></i> Estimasi bulan berjalan</div>
    </div>
    <div class="mk-stat">
      <div class="mk-stat-label">User Baru</div>
      <div class="mk-stat-value">+<?=countuser();?> <span style="font-size:13px;">user</span></div>
      <div class="mk-stat-foot"><i class="fa fa-user-plus mr-1"></i> Pendaftaran bulan ini</div>
    </div>
  </div>

  <div class="row row-sm mg-t-10">
    <div class="col-lg-12">
      <div class="card bd-primary">
        <div class="card-header bg-primary tx-white d-flex align-items-center justify-content-between flex-wrap" style="gap:8px;">
          <span><i class="fa fa-chart-line mr-2"></i> Monitoring Trafik</span>
          <div class="d-flex align-items-center" style="gap:6px;">
            <select id="mkDashInterface" class="form-control form-control-sm" style="width:auto;min-width:150px;font-size:12px;">
              <option value="">Pilih interface</option>
              <?php foreach ($interfaces as $i => $ifname): ?>
              <option value="<?=htmlspecialchars($ifname, ENT_QUOTES, 'UTF-8');?>" <?= $i === 0 ? 'selected' : ''; ?>>
                <?=htmlspecialchars($ifname, ENT_QUOTES, 'UTF-8');?>
              </option>
              <?php endforeach; ?>
            </select>
            <a href="./?Mikbotam=monitortraffic" class="btn btn-sm btn-light" title="Buka monitoring penuh">
              <i class="fa fa-external-link mr-1"></i> Detail
            </a>
          </div>
        </div>
        <div class="card-body pd-sm-15">
          <div id="mkDashTrafficChart" style="height:220px;min-width:200px;"></div>
          <div id="mkDashTrafficStatus" class="mg-t-5" style="font-size:11px;color:var(--mk-muted);">Auto-refresh tiap 5 detik</div>
        </div>
      </div>
    </div>
  </div>

  <div class="row row-sm">
    <div class="col-lg-8">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap" style="gap:8px;">
          <span><i class="fa fa-history mr-2"></i> Riwayat Transaksi Terakhir</span>
          <div class="d-flex align-items-center" style="gap:6px;">
            <span id="mkRiwayatCount" class="badge badge-primary"><?=(int)$TotalReg;?> transaksi</span>
            <?php if (!empty($bulanRiwayat)) { ?>
            <select id="mkBulanRiwayat" class="form-control form-control-sm" style="width:auto;min-width:140px;font-size:12px;">
              <?php foreach ($bulanRiwayat as $kunci => $label) { ?>
              <option value="<?=htmlspecialchars($kunci, ENT_QUOTES, 'UTF-8');?>"><?=htmlspecialchars($label, ENT_QUOTES, 'UTF-8');?></option>
              <?php } ?>
            </select>
            <button type="button" id="mkHapusBulan" class="btn btn-danger btn-sm" title="Hapus semua transaksi pada bulan terpilih">
              <i class="fa fa-trash mr-1"></i> Hapus bulan
            </button>
            <?php } ?>
          </div>
        </div>
        <div class="card-body">
          <div class="table-wrapper">
            <table id="userhistory" class="table table-hover display nowrap mk-theme-table" width="100%">
              <thead>
                <tr>
                  <th>No</th>
                  <th>Nama Reseller</th>
                  <th>Keterangan</th>
                  <th>Kode Voucher</th>
                  <th>Jumlah</th>
                  <th>Tanggal &amp; Waktu</th>
                  <th>Saldo Akhir</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                // Jangan isi tbody dengan <td colspan>: DataTables akan error saat
                // jumlah sel tidak sama dengan jumlah kolom header.
                for ($i = 0; $i < $TotalReg; $i++) {
                    $datas            = $datavoucher[$i];
                    $nama_seller      = $datas['nama_seller'];
                    $saldo_akhir      = $datas['saldo_akhir'];
                    $beli_voucher     = $datas['beli_voucher'];
                    $top_up           = $datas['top_up'];
                    $prefix           = $datas['prefix'];
                    $username_voucher = $datas['username_voucher'];
                    $exp_voucher      = $datas['exp_voucher'];
                    $keterangan       = $datas['keterangan'];

                    if ($keterangan == 'Success') {
                        $ket = "<span class='badge badge-success'>SUKSES " . htmlspecialchars($exp_voucher, ENT_QUOTES, 'UTF-8') . "</span>";
                    } elseif ($keterangan == 'gagalprint') {
                        $ket = "<span class='badge badge-warning'>GAGAL PRINT</span>";
                    } elseif ($keterangan == 'gagal') {
                        $ket = "<span class='badge badge-danger'>SERVER GANGGUAN</span>";
                    } else {
                        $ket = "<span class='badge badge-primary'>DEPOSIT " . rupiah($top_up) . "</span>";
                        $beli_voucher = $top_up;
                    }
                    $Waktu   = $datas['Waktu'];
                    $Tanggal = $datas['Tanggal'];

                    echo '<tr>';
                    echo '<td>' . ($i + 1) . '</td>';
                    echo '<td>' . htmlspecialchars($nama_seller, ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . $ket . '</td>';
                    echo '<td>' . htmlspecialchars($prefix . $username_voucher, ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . rupiah($beli_voucher) . '</td>';
                    echo '<td>' . htmlspecialchars($Tanggal . ' & ' . $Waktu, ENT_QUOTES, 'UTF-8') . '</td>';
                    echo '<td>' . rupiah($saldo_akhir) . '</td>';
                    echo '<td><button type="button" class="btn btn-danger btn-sm mk-hapus-riwayat" '
                        . 'data-no="' . (int)$datas['No'] . '" '
                        . 'data-ket="' . htmlspecialchars($datas['keterangan'] . ' · ' . $prefix . $username_voucher, ENT_QUOTES, 'UTF-8') . '" '
                        . 'title="Hapus transaksi ini"><i class="fa fa-trash"></i></button></td>';
                    echo '</tr>';
                }
                ?>
              </tbody>
            </table>
            <?php if ($TotalReg === 0) { ?>
            <div class="mk-empty-state" style="padding:28px 12px;text-align:center;color:var(--mk-muted);">
              <i class="fa fa-inbox" style="font-size:22px;display:block;margin-bottom:8px;"></i>
              Belum ada transaksi.
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
          <span><i class="fa fa-server mr-2"></i> Kesehatan Router</span>
          <span class="badge badge-<?=$routerConnected ? 'success' : 'danger';?>">
            <?=$routerConnected ? 'TERHUBUNG' : 'TERPUTUS';?>
          </span>
        </div>
        <div class="card-body">
          <div class="mk-router-hero">
            <img src="../img/router.svg" alt="Router" style="width:46px;">
            <div>
              <strong><?=htmlspecialchars($routername, ENT_QUOTES, 'UTF-8');?></strong>
              <small><?=htmlspecialchars($board . ' · ' . $version, ENT_QUOTES, 'UTF-8');?></small>
            </div>
          </div>
          <ul class="mk-info-list">
            <li><span>Platform</span><strong><?=htmlspecialchars($platform, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>CPU</span><strong><?=htmlspecialchars($cpu . ' (' . $cpucount . ' core)', ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>Frekuensi</span><strong><?=htmlspecialchars($cpufreq, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>Beban CPU</span><strong class="cpu-load">Loading..</strong></li>
            <li><span>Uptime</span><strong class="up-time">Loading..</strong></li>
            <li><span>Suhu</span><strong><?=htmlspecialchars($sehat, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>Memori</span><strong><?=htmlspecialchars($fremem . ' / ' . $memory, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>Memori bebas</span><strong class="free-memory">Loading..</strong></li>
            <li><span>Penyimpanan</span><strong><?=htmlspecialchars($frehdd . ' / ' . $hdd, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>Bad block</span><strong><?=htmlspecialchars($kerusakan, ENT_QUOTES, 'UTF-8');?></strong></li>
            <li><span>User online</span><strong class="user-online">Loading..</strong></li>
            <li><span>AP online</span><strong class="ap-online">Loading..</strong></li>
          </ul>
          <div class="mk-progress-wrap">
            <div class="mk-progress-label"><span>Memori</span><span><?=htmlspecialchars($mempersen, ENT_QUOTES, 'UTF-8');?>% bebas</span></div>
            <div class="mk-progress"><span style="width:<?=max(0, min(100, (float)$mempersen));?>%;"></span></div>
          </div>
          <div class="mk-progress-wrap mg-t-10">
            <div class="mk-progress-label"><span>Penyimpanan</span><span><?=htmlspecialchars($hddpersen, ENT_QUOTES, 'UTF-8');?>% bebas</span></div>
            <div class="mk-progress"><span style="width:<?=max(0, min(100, (float)$hddpersen));?>%;"></span></div>
          </div>
          <hr style="border-color:var(--mk-border);">
          <div style="font-size:11px;color:var(--mk-muted);">
            <div class="mg-b-4"><i class="fa fa-tag mr-1"></i> Mikbotam v<?=Version();?></div>
            <div class="mg-b-4"><i class="fa fa-calendar mr-1"></i> <?=date('d-m-Y');?></div>
            <div><i class="fa fa-pencil mr-1"></i> Write sector: <?=htmlspecialchars($sector . ' / ' . $setelahreboot, ENT_QUOTES, 'UTF-8');?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="../js/mikbotam-history.js"></script>
