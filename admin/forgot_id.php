<?php
//=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Modifikasi UI: MIKbotam Dark Control Center v2
 */

//=====================================================START SCRIPT====================//
session_start();
error_reporting(0);
$getpost = isset($_POST["Getcaptcha"]) ? $_POST["Getcaptcha"] : null;
include '../config/system.database.php';

if (isset($getpost)) {
    $captch  = isset($_SESSION["Captcha"]) ? $_SESSION["Captcha"] : '';
    $ses     = isset($_POST["nilaiCaptcha"]) ? $_POST["nilaiCaptcha"] : '';
    $logname = isset($_POST["usernameid"]) ? $_POST["usernameid"] : '';
    $cek     = login();

    if ($cek != $logname) {
        echo '<script>document.addEventListener("DOMContentLoaded",function(){alertify.alert("Gagal","Username tidak ditemukan.");});</script>';
    } elseif ($captch == $ses && $ses !== '') {
        $send = sendreset($logname);
        $wel  = json_decode($send, true);
        if (isset($wel['ok']) && $wel['ok']) {
            echo '<script>document.addEventListener("DOMContentLoaded",function(){alertify.alert("Berhasil","PIN verifikasi dikirim ke Telegram Anda.").set("onok",function(){window.location.href="verificationid.php";});});</script>';
            $_SESSION["step1"] = true;
        } else {
            echo '<script>document.addEventListener("DOMContentLoaded",function(){alertify.alert("Gagal","Gagal mengirim PIN. Pastikan bot aktif.").set("onok",function(){window.location.href="login.php";});});</script>';
        }
    } else {
        echo '<script>document.addEventListener("DOMContentLoaded",function(){alertify.alert("Gagal","Lengkapi username dan captcha dengan benar.");});</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="color-scheme" content="light">
  <meta name="theme-color" content="#f4f7fb">
  <title>Lupa Password — MIKBOTAM</title>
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
      <div class="mk-brand-mark" style="width:44px;height:44px;font-size:20px;"><i class="fa fa-key"></i></div>
      <h1 style="margin-top:22px;">MIK<span>BOTAM</span></h1>
      <p>Reset password dilakukan aman melalui bot Telegram. Pastikan bot aktif dan chat admin terhubung.</p>
      <ul class="mk-auth-features">
        <li><i class="fa fa-shield-alt"></i> PIN sekali pakai dikirim ke Telegram</li>
        <li><i class="fa fa-clock"></i> Verifikasi singkat &amp; terkontrol</li>
      </ul>
    </div>
    <div class="mk-auth-art-foot">MIKBOTAM CONTROL CENTER &nbsp;·&nbsp; v4.0 MOD by DT NETWORK</div>
  </section>

  <section class="mk-auth-panel">
    <h2>Lupa password?</h2>
    <p class="mk-auth-sub">Masukkan username dan captcha untuk mengirim PIN verifikasi.</p>

    <?php if (empty(lihatowner())) { ?>
      <div class="alert alert-warning" style="margin-bottom:18px;">Owner belum dikonfigurasi. Silakan setup bot terlebih dahulu.</div>
    <?php } ?>

    <form action="" method="post" autocomplete="off">
      <div class="form-group">
        <label for="usernameid">Username</label>
        <input type="text" class="form-control" id="usernameid" name="usernameid" placeholder="Username login" required>
      </div>
      <div class="form-group">
        <label for="nilaiCaptcha">Captcha</label>
        <div style="display:flex;gap:10px;align-items:center;">
          <img src="captcha.php" alt="Captcha" style="border-radius:8px;border:1px solid var(--mk-border);">
          <input type="text" class="form-control" id="nilaiCaptcha" name="nilaiCaptcha" placeholder="Angka captcha" onkeypress="return isNumber(event)" required>
        </div>
      </div>
      <button type="submit" name="Getcaptcha" class="btn btn-primary"><i class="fa fa-paper-plane mr-2"></i> Kirim PIN</button>
    </form>

    <div class="mk-auth-links">
      <a href="login.php"><i class="fa fa-arrow-left mr-1"></i> Kembali ke masuk</a>
    </div>
  </section>
</div>

</body>
</html>
