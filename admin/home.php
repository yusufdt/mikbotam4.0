<?php
//=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Modifikasi UI: MIKbotam Dark Control Center v2 (admin shell)
 */

//=====================================================START SCRIPT====================//

error_reporting(0);
$adminPage = isset($_GET["admin"]) ? $_GET["admin"] : '';

if (!function_exists('IPnya')) {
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
}

$adminTitles = [
    '' => 'Ringkasan Server', 'myserver' => 'Pengaturan Server',
    'myprofile' => 'Edit Profil', 'sessionedit' => 'Edit Profil',
    'logout' => 'Keluar'
];
$adminTitle = isset($adminTitles[$adminPage]) ? $adminTitles[$adminPage] : 'Ringkasan Server';
?>
<body class="mk-app">
<div class="mk-overlay" aria-hidden="true"></div>

<aside class="mk-sidebar" aria-label="Navigasi admin">
  <div class="mk-brand">
    <div class="mk-brand-mark"><i class="fa fa-cog"></i></div>
    <div class="mk-brand-text"><strong>MIKBOTAM</strong><small>ADMIN CONSOLE</small></div>
  </div>

  <nav class="mk-nav">
    <div class="mk-nav-section">Admin</div>
    <a href="index.php" class="mk-nav-link <?=($adminPage === '') ? 'active' : '';?>">
      <i class="fa fa-th-large"></i><span>Ringkasan</span>
    </a>
    <a href="index.php?admin=myserver" class="mk-nav-link <?=($adminPage === 'myserver') ? 'active' : '';?>">
      <i class="fa fa-server"></i><span>Pengaturan Server</span>
    </a>
    <a href="index.php?admin=sessionedit" class="mk-nav-link <?=($adminPage === 'sessionedit' || $adminPage === 'myprofile') ? 'active' : '';?>">
      <i class="fa fa-user"></i><span>Edit Profil</span>
    </a>
    <div class="mk-nav-section">Navigasi</div>
    <a href="../pages/index.php" class="mk-nav-link"><i class="fa fa-arrow-left"></i><span>Kembali ke Panel</span></a>
    <a href="index.php?admin=logout" class="mk-nav-link"><i class="fa fa-sign-out"></i><span>Keluar</span></a>
  </nav>

  <div class="mk-sidebar-foot">
    <span class="mk-dot"></span> Konsol administrator<br>
    MIKbotam &copy; <?=date('Y');?>
  </div>
</aside>

<div class="mk-main">
  <header class="mk-topbar">
    <button class="mk-icon-btn mk-toggle-sidebar" type="button" data-mk-toggle="sidebar" aria-label="Buka menu">
      <i class="fa fa-bars"></i>
    </button>
    <div class="mk-topbar-title">
      <?=htmlspecialchars($adminTitle, ENT_QUOTES, 'UTF-8');?>
      <small>Admin Console</small>
    </div>
    <div class="mk-topbar-spacer"></div>
    <button class="mk-icon-btn mk-theme-toggle" type="button" data-mk-theme-toggle aria-label="Ganti tema" title="Ganti tema">
      <i class="fa fa-sun-o" data-mk-theme-icon></i>
    </button>
    <span class="mk-chip"><i class="fa fa-globe"></i> <?=htmlspecialchars(IPnya(), ENT_QUOTES, 'UTF-8');?></span>
    <div class="dropdown">
      <button class="mk-user" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <span class="mk-user-avatar">AD</span>
        <span>Administrator<small>Super user</small></span>
        <i class="fa fa-chevron-down" style="font-size:10px;color:var(--mk-dim);"></i>
      </button>
      <div class="dropdown-menu dropdown-menu-right" style="min-width:190px;">
        <a class="dropdown-item" href="index.php?admin=sessionedit"><i class="fa fa-user mr-2"></i> Edit Profil</a>
        <a class="dropdown-item" href="../pages/index.php"><i class="fa fa-th-large mr-2"></i> Dashboard Panel</a>
        <div class="dropdown-divider" style="border-color:var(--mk-border);"></div>
        <a class="dropdown-item" href="index.php?admin=logout"><i class="fa fa-sign-out mr-2"></i> Keluar</a>
      </div>
    </div>
  </header>

  <main class="mk-content">
    <div class="mk-page-head">
      <div>
        <h2><?=htmlspecialchars($adminTitle, ENT_QUOTES, 'UTF-8');?></h2>
        <p>Konfigurasi server, koneksi router, dan identitas admin.</p>
      </div>
      <div class="mk-breadcrumb"><span>MIKBOTAM</span><i class="fa fa-angle-right"></i><span>Admin</span></div>
    </div>

    <div class="mk-statusbar">
      <span class="mk-chip"><i class="fa fa-shield-alt"></i> Area Admin</span>
      <span class="mk-chip"><i class="fa fa-server"></i> Pengaturan Router</span>
      <span class="mk-chip"><i class="fa fa-user"></i> Akun Operator</span>
    </div>
