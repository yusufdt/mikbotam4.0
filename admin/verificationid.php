<?php
//=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Modifikasi UI: MIKbotam Dark Control Center v2
 */

//=====================================================START SCRIPT====================//
session_start();
error_reporting(0);

if (!isset($_SESSION["step1"])) {
    echo '<script>window.location.href = "login.php";</script>';
    exit;
}

if (isset($_POST["cekpin"])) {
    $PIN = isset($_POST["NmbrPIN"]) ? $_POST["NmbrPIN"] : '';
    include '../config/system.database.php';
    if (haspin($PIN)) {
        $_SESSION["verifikasi"] = true;
        echo '<script>window.location.href = "resetreal.php";</script>';
        exit;
    }
    echo '<script>document.addEventListener("DOMContentLoaded",function(){alertify.alert("Gagal","PIN tidak valid. Silakan cek kembali pesan Telegram Anda.");});</script>';
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#f4f7fb">
  <title>Verifikasi PIN — MIKBOTAM</title>
  <link rel="icon" type="image/png" sizes="32x32" href="../img/favicon/favicon-32x32.png">
  <link href="../lib/font-awesome/css/font-awesome.css" rel="stylesheet">
  <link rel="stylesheet" href="../css/mikbotam-dark.css">
  <script src="../js/mikbotam-theme.js"></script>
  <script src="../lib/jquery/jquery.js"></script>
  <script src="../lib/alert/alertify.min.js"></script>
  <script src="../js/mikbotamGreenUI.js"></script>
</head>
<body class="mk-auth">

<div class="mk-auth-shell">
  <section class="mk-auth-art">
    <div>
      <div class="mk-brand-mark" style="width:44px;height:44px;font-size:20px;"><i class="fa fa-shield-alt"></i></div>
      <h1 style="margin-top:22px;">MIK<span>BOTAM</span></h1>
      <p>Langkah terakhir sebelum kata sandi baru dibuat. Masukkan PIN 8 digit yang dikirim ke chat Telegram admin.</p>
      <ul class="mk-auth-features">
        <li><i class="fa fa-lock"></i> PIN hanya berlaku untuk sesi ini</li>
        <li><i class="fa fa-check-circle"></i> Kata sandi lama tetap aman sampai verifikasi berhasil</li>
      </ul>
    </div>
    <div class="mk-auth-art-foot">MIKBOTAM CONTROL CENTER &nbsp;·&nbsp; v4.0 MOD by DT NETWORK</div>
  </section>

  <section class="mk-auth-panel">
    <h2>Verifikasi PIN</h2>
    <p class="mk-auth-sub">Buka Telegram, salin PIN, lalu tempel di bawah ini.</p>

    <form action="" method="post" autocomplete="off">
      <div class="form-group">
        <label for="NmbrPIN">PIN Telegram</label>
        <input type="text" class="form-control" id="NmbrPIN" name="NmbrPIN" placeholder="8 digit angka" onkeypress="return isNumber(event)" maxlength="8" required autofocus>
      </div>
      <button type="submit" name="cekpin" class="btn btn-primary"><i class="fa fa-check mr-2"></i> Verifikasi PIN</button>
    </form>

    <div class="mk-auth-links">
      <a href="login.php"><i class="fa fa-arrow-left mr-1"></i> Kembali ke masuk</a>
      <a href="forgot_id.php">Kirim ulang PIN</a>
    </div>
  </section>
</div>

</body>
</html>
