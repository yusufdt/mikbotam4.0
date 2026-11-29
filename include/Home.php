<?php
	//=====================================================START====================//

	/*
	 *  Base Code   : BangAchil
	 *  Modifikasi UI: MIKbotam Dark Control Center v2
	 */

	//=====================================================START SCRIPT====================//
	$noactive = "class='nav-link'";
	$hideBodyHotspot = '';
	$hideBodyPPP = '';

	// Inisialisasi semua flag aktif agar tidak ada notice pada halaman lain.
	$activeFlags = [
		'dashboard', 'Nshow', 'NewUser', 'Record', 'UserList', 'Qrcode', 'Generate',
		'hSHOWHotspot', 'Hotspot', 'hSHOWPPP', 'ppp', 'ppp_active', 'ppp_profile',
		'Broadcast', 'sendVoc', 'Nshowabaoute', 'about', 'topupsaldo', 'topdownsaldo',
		'Delete', 'sshow', 'Settings', 'SettingsVoc', 'SettingsVocnonsaldos',
		'Mmonitortraffic', 'monitortraffic', 'addprofilec', 'Mvouchergraph',
		'vouchergraph', 'toolsshow', 'setwebhookmenu', 'boteditor', 'useractive',
		'Settingstext'
	];
	foreach ($activeFlags as $mkFlag) {
		$$mkFlag = '';
	}

	$page = isset($_GET["Mikbotam"]) ? $_GET["Mikbotam"] : '';
	if ($page == null) {
		$dashboard = "active";
	} elseif ($page == "NewUser") {
		$Nshow   = "show-sub";
		$NewUser = "active";
	} elseif ($page == "Record") {
		$Nshow  = "show-sub";
		$Record = "active";
	} elseif ($page == "userlist") {
		$Nshow    = "show-sub";
		$UserList = "active";
	} elseif ($page == "Qrcode") {
		$Nshow  = "show-sub";
		$Qrcode = "active";
	} elseif ($page == "Generate") {
		$Nshow    = "show-sub";
		$Generate = "active";
	} elseif ($page == "Hotspotuserlist") {
		$hSHOWHotspot = "show-sub";
		$Hotspot      = "active";
	} elseif ($page == "pppuser") {
		$hSHOWPPP = "show-sub";
		$ppp      = "active";
	} elseif ($page == "pppactive") {
		$hSHOWPPP   = "show-sub";
		$ppp_active = "active";
	} elseif ($page == "pppprofile") {
		$hSHOWPPP    = "show-sub";
		$ppp_profile = "active";
	} elseif ($page == "sendMessage") {
		$Nshow     = "show-sub";
		$Broadcast = "active";
	} elseif ($page == "sendVoc") {
		$Nshow   = "show-sub";
		$sendVoc = "active";
	} elseif ($page == "about") {
		$Nshowabaoute = "show-sub";
		$about        = "active";
	} elseif ($page == "topupsaldo") {
		$Nshow      = "show-sub";
		$topupsaldo = "active";
	} elseif ($page == "topdownsaldo") {
		$Nshow        = "show-sub";
		$topdownsaldo = "active";
	} elseif ($page == "Delete") {
		$Nshow  = "show-sub";
		$Delete = "active";
	} elseif ($page == "Settings") {
		$sshow    = "show-sub";
		$Settings = "active";
	} elseif ($page == "SettingsVoc") {
		$sshow       = "show-sub";
		$SettingsVoc = "active";
	} elseif ($page == "SettingsVocnonsaldo") {
		$sshow                = "show-sub";
		$SettingsVocnonsaldos = "active";
	} elseif ($page == "monitortraffic") {
		$Mmonitortraffic = "show-sub";
		$monitortraffic  = "active";
	} elseif ($page == "addprofile") {
		$hSHOWHotspot = "show-sub";
		$addprofilec  = "active";
	} elseif ($page == "vouchergraph") {
		$Mvouchergraph = "show-sub";
		$vouchergraph  = "active";
	} elseif ($page == "setwebhook") {
		$toolsshow      = "show-sub";
		$setwebhookmenu = "active";
	} elseif ($page == "boteditor") {
		$toolsshow = "show-sub";
		$boteditor = "active";
	} elseif ($page == "useractive") {
		$hSHOWHotspot = "show-sub";
		$useractive   = "active";
	} elseif ($page == "Settingstext") {
		$sshow        = "show-sub";
		$Settingstext = "active";
	}

	$pageTitles = [
		'' => 'Dashboard', 'NewUser' => 'Tambah User', 'Record' => 'History User',
		'userlist' => 'Daftar User', 'sendVoc' => 'Kirim Voucher',
		'sendMessage' => 'Broadcast Pesan', 'topupsaldo' => 'Top Up Saldo',
		'topdownsaldo' => 'Top Down Saldo', 'Hotspotuserlist' => 'Hotspot User',
		'useractive' => 'Hotspot Aktif', 'addprofile' => 'Profil Hotspot',
		'pppuser' => 'PPP User', 'pppactive' => 'PPP Aktif', 'pppprofile' => 'PPP Profile',
		'monitortraffic' => 'Traffic Router', 'Settings' => 'Pengaturan Bot',
		'SettingsVoc' => 'Pengaturan Voucher', 'SettingsVocnonsaldo' => 'Voucher Non Saldo',
		'Settingstext' => 'Pengaturan Teks', 'setwebhook' => 'Webhook Telegram',
		'boteditor' => 'Editor Bot Core', 'about' => 'Tentang Mikbotam'
	];
	$pageTitle = isset($pageTitles[$page]) ? $pageTitles[$page] : 'Dashboard';

	function IPnya() {
		$ipaddress = '';
		if (getenv('HTTP_CLIENT_IP')) {
			$ipaddress = getenv('HTTP_CLIENT_IP');
		} elseif (getenv('HTTP_X_FORWARDED_FOR')) {
			$ipaddress = getenv('HTTP_X_FORWARDED_FOR');
		} elseif (getenv('HTTP_X_FORWARDED')) {
			$ipaddress = getenv('HTTP_X_FORWARDED');
		} elseif (getenv('HTTP_FORWARDED_FOR')) {
			$ipaddress = getenv('HTTP_FORWARDED_FOR');
		} elseif (getenv('HTTP_FORWARDED')) {
			$ipaddress = getenv('HTTP_FORWARDED');
		} elseif (getenv('REMOTE_ADDR')) {
			$ipaddress = getenv('REMOTE_ADDR');
		} else {
			$ipaddress = 'IP tidak dikenali';
		}
		return $ipaddress;
	}
?>
<body class="mk-app <?=$hideBodyHotspot . $hideBodyPPP;?>">

<div class="mk-overlay" aria-hidden="true"></div>

<aside class="mk-sidebar" aria-label="Navigasi utama">
  <div class="mk-brand">
    <div class="mk-brand-mark"><i class="fa fa-wifi"></i></div>
    <div class="mk-brand-text">
      <strong>MIKBOTAM</strong>
      <small>CONTROL CENTER</small>
    </div>
  </div>

  <nav class="mk-nav">
    <div class="mk-nav-section">Utama</div>
    <a href="index.php" class="mk-nav-link <?=$dashboard;?>">
      <i class="fa fa-th-large"></i><span>Dashboard</span>
    </a>

    <div class="mk-nav-section">Voucher &amp; Saldo</div>
    <button type="button" class="mk-nav-toggle <?=$Nshow;?>" data-mk-toggle="submenu" data-mk-target="#mkSubVoucher" aria-expanded="false">
      <i class="fa fa-ticket"></i><span>GoVoucher</span><i class="fa fa-angle-right mk-caret"></i>
    </button>
    <ul class="mk-nav-sub <?=($Nshow === 'show-sub') ? 'open' : '';?>" id="mkSubVoucher">
      <li><a class="<?=$NewUser;?>" href="./?Mikbotam=NewUser"><i class="fa fa-user-plus"></i> Tambah User</a></li>
      <li><a class="<?=$topupsaldo;?>" href="./?Mikbotam=topupsaldo"><i class="fa fa-arrow-up"></i> Top Up Saldo</a></li>
      <li><a class="<?=$topdownsaldo;?>" href="./?Mikbotam=topdownsaldo"><i class="fa fa-arrow-down"></i> Top Down Saldo</a></li>
      <li><a class="<?=$UserList;?>" href="./?Mikbotam=userlist"><i class="fa fa-users"></i> Daftar User</a></li>
      <li><a class="<?=$sendVoc;?>" href="./?Mikbotam=sendVoc"><i class="fa fa-paper-plane"></i> Kirim Voucher</a></li>
      <li><a class="<?=$Broadcast;?>" href="./?Mikbotam=sendMessage"><i class="fa fa-bullhorn"></i> Broadcast Pesan</a></li>
      <li><a class="<?=$Record;?>" href="./?Mikbotam=Record"><i class="fa fa-history"></i> History User</a></li>
    </ul>

    <div class="mk-nav-section">Jaringan</div>
    <button type="button" class="mk-nav-toggle <?=$hSHOWHotspot;?>" data-mk-toggle="submenu" data-mk-target="#mkSubHotspot" aria-expanded="false">
      <i class="fa fa-wifi"></i><span>Hotspot</span><i class="fa fa-angle-right mk-caret"></i>
    </button>
    <ul class="mk-nav-sub <?=($hSHOWHotspot === 'show-sub') ? 'open' : '';?>" id="mkSubHotspot">
      <li><a class="<?=$Hotspot;?>" href="./?Mikbotam=Hotspotuserlist"><i class="fa fa-list"></i> User List</a></li>
      <li><a class="<?=$useractive;?>" href="./?Mikbotam=useractive"><i class="fa fa-check-circle"></i> User Aktif</a></li>
      <li><a class="<?=$addprofilec;?>" href="./?Mikbotam=addprofile"><i class="fa fa-user-plus"></i> Tambah Profil</a></li>
    </ul>

    <button type="button" class="mk-nav-toggle <?=$hSHOWPPP;?>" data-mk-toggle="submenu" data-mk-target="#mkSubPpp" aria-expanded="false">
      <i class="fa fa-retweet"></i><span>PPP</span><i class="fa fa-angle-right mk-caret"></i>
    </button>
    <ul class="mk-nav-sub <?=($hSHOWPPP === 'show-sub') ? 'open' : '';?>" id="mkSubPpp">
      <li><a class="<?=$ppp;?>" href="./?Mikbotam=pppuser"><i class="fa fa-users"></i> PPP User</a></li>
      <li><a class="<?=$ppp_active;?>" href="./?Mikbotam=pppactive"><i class="fa fa-check-circle"></i> PPP Aktif</a></li>
      <li><a class="<?=$ppp_profile;?>" href="./?Mikbotam=pppprofile"><i class="fa fa-th-large"></i> PPP Profile</a></li>
    </ul>

    <a href="./?Mikbotam=monitortraffic" class="mk-nav-link <?=$monitortraffic;?>">
      <i class="fa fa-chart-line"></i><span>Monitor Traffic</span>
    </a>

    <div class="mk-nav-section">Sistem</div>
    <button type="button" class="mk-nav-toggle <?=$sshow;?>" data-mk-toggle="submenu" data-mk-target="#mkSubSettings" aria-expanded="false">
      <i class="fa fa-sliders-h"></i><span>Pengaturan</span><i class="fa fa-angle-right mk-caret"></i>
    </button>
    <ul class="mk-nav-sub <?=($sshow === 'show-sub') ? 'open' : '';?>" id="mkSubSettings">
      <li><a class="<?=$Settings;?>" href="./?Mikbotam=Settings"><i class="fa fa-cog"></i> Bot &amp; Router</a></li>
      <li><a class="<?=$SettingsVoc;?>" href="./?Mikbotam=SettingsVoc"><i class="fa fa-ticket"></i> Voucher Saldo</a></li>
      <li><a class="<?=$SettingsVocnonsaldos;?>" href="./?Mikbotam=SettingsVocnonsaldo"><i class="fa fa-ticket"></i> Voucher Non Saldo</a></li>
      <li><a class="<?=$Settingstext;?>" href="./?Mikbotam=Settingstext"><i class="fa fa-comment"></i> Teks Bot</a></li>
    </ul>

    <button type="button" class="mk-nav-toggle <?=$toolsshow;?>" data-mk-toggle="submenu" data-mk-target="#mkSubTools" aria-expanded="false">
      <i class="fa fa-toolbox"></i><span>Tools</span><i class="fa fa-angle-right mk-caret"></i>
    </button>
    <ul class="mk-nav-sub <?=($toolsshow === 'show-sub') ? 'open' : '';?>" id="mkSubTools">
      <li><a class="<?=$setwebhookmenu;?>" href="./?Mikbotam=setwebhook"><i class="fa fa-link"></i> Set Webhook</a></li>
      <li><a class="<?=$boteditor;?>" href="./?Mikbotam=boteditor&amp;bottype=Core"><i class="fa fa-code"></i> Edit Bot Core</a></li>
    </ul>

    <a href="./?Mikbotam=about" class="mk-nav-link <?=$about;?>">
      <i class="fa fa-info-circle"></i><span>Tentang</span>
    </a>
  </nav>

  <div class="mk-sidebar-foot">
    <span class="mk-dot"></span> Sistem siap digunakan<br>
    MIKbotam &copy; <?=date('Y');?>
  </div>
</aside>

<div class="mk-main">
  <header class="mk-topbar">
    <button class="mk-icon-btn mk-toggle-sidebar" type="button" data-mk-toggle="sidebar" aria-label="Buka menu">
      <i class="fa fa-bars"></i>
    </button>
    <div class="mk-topbar-title">
      <?=htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');?>
      <small>Operator Panel</small>
    </div>
    <div class="mk-topbar-spacer"></div>
    <button class="mk-icon-btn mk-theme-toggle" type="button" data-mk-theme-toggle aria-label="Ganti tema" title="Ganti tema">
      <i class="fa fa-sun-o" data-mk-theme-icon></i>
    </button>
    <span class="mk-chip"><i class="fa fa-clock-o"></i> <span id="mkClock">--:--:--</span></span>
    <span class="mk-chip warn" title="IP akses saat ini"><i class="fa fa-globe"></i> <?=htmlspecialchars(IPnya(), ENT_QUOTES, 'UTF-8');?></span>
    <div class="dropdown">
      <button class="mk-user" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mk-user-avatar">AD</span>
        <span>Administrator<small>Super user</small></span>
        <i class="fa fa-chevron-down" style="font-size:10px;color:var(--mk-dim);"></i>
      </button>
      <div class="dropdown-menu dropdown-menu-right" style="min-width:190px;">
        <a class="dropdown-item" href="../admin/index.php?admin=sessionedit"><i class="fa fa-user mr-2"></i> Edit Profil</a>
        <a class="dropdown-item" href="./?Mikbotam=Settings"><i class="fa fa-cog mr-2"></i> Pengaturan</a>
        <div class="dropdown-divider" style="border-color:var(--mk-border);"></div>
        <a class="dropdown-item" href="./?Mikbotam=logout"><i class="fa fa-sign-out mr-2"></i> Keluar</a>
      </div>
    </div>
  </header>

  <main class="mk-content">
    <div class="mk-page-head">
      <div>
        <h2><?=htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');?></h2>
        <p>Pantau voucher, saldo, dan kondisi router dari satu tempat.</p>
      </div>
      <div class="mk-breadcrumb">
        <span>MIKBOTAM</span><i class="fa fa-angle-right"></i><span><?=htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8');?></span>
      </div>
    </div>

    <div class="mk-statusbar">
      <span class="mk-chip"><i class="fa fa-tag"></i> v4.0 MOD by DT NETWORK</span>
      <span class="mk-chip"><i class="fa fa-server"></i> Monitoring Router</span>
      <span class="mk-chip"><i class="fa fa-telegram"></i> Bot Telegram</span>
      <span class="mk-chip"><i class="fa fa-database"></i> Data Real-time</span>
    </div>
