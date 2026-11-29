<?php
session_start();
error_reporting(0);
if (!isset($_SESSION["Mikbotamid"])) {
    require "function.php";
} else {
    echo '<script>window.location.replace("../pages/index.php");</script>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#f4f7fb">
  <title>Masuk — MIKBOTAM</title>
  <link rel="icon" type="image/png" sizes="32x32" href="../img/favicon/favicon-32x32.png">
  <link href="../lib/font-awesome/css/font-awesome.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/mikbotam-dark.css">
  <script src="../js/mikbotam-theme.js"></script>
  <script src="../lib/jquery/jquery.js"></script>
  <script src="../lib/alert/alertify.min.js"></script>
</head>
<body class="mk-auth">

<div class="mk-auth-shell">
  <section class="mk-auth-art">
    <div>
      <div class="mk-brand-mark" style="width:44px;height:44px;font-size:20px;"><i class="fa fa-wifi"></i></div>
      <h1 style="margin-top:22px;">MIK<span>BOTAM</span></h1>
      <p>Voucher hotspot otomatis lewat Telegram. Kelola saldo reseller, pengguna, dan router MikroTik dari satu panel.</p>
      <ul class="mk-auth-features">
        <li><i class="fa fa-check-circle"></i> Generasi voucher real-time</li>
        <li><i class="fa fa-check-circle"></i> Saldo &amp; riwayat transaksi transparan</li>
        <li><i class="fa fa-check-circle"></i> Monitoring router &amp; traffic</li>
      </ul>
    </div>
    <div class="mk-auth-art-foot">MIKBOTAM CONTROL CENTER &nbsp;·&nbsp; v4.0 MOD by DT NETWORK</div>
  </section>

  <section class="mk-auth-panel">
    <h2>Selamat datang kembali</h2>
    <p class="mk-auth-sub">Masuk untuk melanjutkan ke panel kontrol.</p>

    <form action="Autentifikasi.php" method="post" autocomplete="off">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" placeholder="Nama pengguna" required autofocus>
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fa fa-sign-in mr-2"></i> Masuk</button>
    </form>

    <div class="mk-auth-links">
      <a href="forgot_id.php"><i class="fa fa-key mr-1"></i> Lupa password?</a>
      <span style="color:var(--mk-dim);">Butuh bantuan? Hubungi admin.</span>
    </div>

    <div class="mk-auth-divider">AKSES AMAN</div>
    <p style="font-size:11px;margin:0;">Gunakan akun yang telah terdaftar. Jangan bagikan kredensial kepada pihak lain.</p>
  </section>
</div>

<script>
$(document).ready(function () {
  <?php echo_validasi(); ?>
});
</script>
</body>
</html>
