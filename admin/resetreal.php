<?php
//=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Modifikasi UI: MIKbotam Dark Control Center v2
 */

//=====================================================START SCRIPT====================//
session_start();
error_reporting(0);

if (!isset($_SESSION["verifikasi"])) {
    echo '<script>window.location.href = "login.php";</script>';
    exit;
}

if (isset($_POST['ajax']) && isset($_POST['confirmPassword'])) {
    include '../config/system.database.php';
    resetdone($_POST['confirmPassword']);
    unset($_SESSION['verifikasi'], $_SESSION['step1']);
    echo 'ok';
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
  <title>Password Baru — MIKBOTAM</title>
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
      <div class="mk-brand-mark" style="width:44px;height:44px;font-size:20px;"><i class="fa fa-lock"></i></div>
      <h1 style="margin-top:22px;">MIK<span>BOTAM</span></h1>
      <p>Buat kata sandi baru. Gunakan kombinasi huruf, angka, dan simbol agar akun tetap aman.</p>
      <ul class="mk-auth-features">
        <li><i class="fa fa-check-circle"></i> PIN terverifikasi</li>
        <li><i class="fa fa-shield-alt"></i> Kata sandi akan diperbarui segera</li>
      </ul>
    </div>
    <div class="mk-auth-art-foot">MIKBOTAM CONTROL CENTER &nbsp;·&nbsp; v4.0 MOD by DT NETWORK</div>
  </section>

  <section class="mk-auth-panel">
    <h2>Kata sandi baru</h2>
    <p class="mk-auth-sub">Isi dua kolom dengan kata sandi yang sama.</p>

    <form id="resetForm" action="" method="post" autocomplete="off">
      <div class="form-group">
        <label for="newpassword">Password baru</label>
        <input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="Minimal 6 karakter" required>
      </div>
      <div class="form-group">
        <label for="passwordcomfrim">Ulangi password</label>
        <input type="password" class="form-control" id="passwordcomfrim" name="passwordcomfrim" placeholder="Ketik ulang password" required>
      </div>
      <div id="resetMatch" style="margin-bottom:10px;font-size:12px;"></div>
      <button type="button" class="btn btn-primary" id="resetSubmit"><i class="fa fa-save mr-2"></i> Simpan Password</button>
    </form>

    <div class="mk-auth-links">
      <a href="login.php"><i class="fa fa-arrow-left mr-1"></i> Kembali ke masuk</a>
    </div>
  </section>
</div>

<script>
(function ($) {
  'use strict';
  function checkMatch() {
    var a = $('#newpassword').val();
    var b = $('#passwordcomfrim').val();
    var $el = $('#resetMatch');
    if (!a || !b) { $el.html(''); return false; }
    if (a !== b) {
      $el.html('<span style="color:var(--mk-danger);"><i class="fa fa-times-circle mr-1"></i> Kata sandi tidak cocok</span>');
      return false;
    }
    $el.html('<span style="color:var(--mk-success);"><i class="fa fa-check-circle mr-1"></i> Kata sandi cocok</span>');
    return true;
  }
  $(function () {
    $('#newpassword, #passwordcomfrim').on('keyup', checkMatch);
    $('#resetSubmit').on('click', function () {
      var pass = $('#newpassword').val();
      var confirm = $('#passwordcomfrim').val();
      if (!pass) {
        alertify.alert('Gagal', 'Silakan isi password baru.');
        return;
      }
      if (!confirm) {
        alertify.alert('Gagal', 'Silakan ulangi password baru.');
        return;
      }
      if (pass !== confirm) {
        alertify.alert('Gagal', 'Kata sandi tidak cocok.');
        return;
      }
      $.ajax({
        type: 'POST',
        url: '',
        data: { ajax: 1, confirmPassword: confirm },
        success: function () {
          $('#resetForm').html('<div class="alert alert-success"><p class="mg-b-0">Password berhasil diperbarui.</p></div><a href="login.php" class="btn btn-primary btn-block">Masuk Sekarang</a>');
        },
        error: function () { alertify.alert('Gagal', 'Tidak dapat menyimpan password. Coba lagi.'); }
      });
    });
  });
})(jQuery);
</script>
</body>
</html>
