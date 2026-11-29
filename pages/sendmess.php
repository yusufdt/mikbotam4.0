<?php
//=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Email       : kesumaerlangga@gmail.com
 *  Telegram    : @bangachil
 *
 *  Name        : Mikrotik bot telegram - php
 *  Function    : Mikortik api
 *  Manufacture : November 2018
 *  Last Edited : 26 Desember 2018
 *
 *  Please do not change this code
 *  All damage caused by editing we will not be responsible please think carefully,
 *
 */

//=====================================================START SCRIPT====================//
session_start();
error_reporting(0);

if (!isset($_SESSION["Mikbotamuser"])) {
    header("Location:../admin/login.php");
} else {
    include '../config/system.conn.php';

    $data = lihatdata();

    $pathdir = "../uploads";

// change your directory name
    if (isset($_POST['formatt']) && $_POST['formatt'] == "sendfoto") {
        if ((($_FILES["file"]["type"] == "image/png") || ($_FILES["file"]["type"] == "image/jpg") || ($_FILES["file"]["type"] == "image/jpeg") || ($_FILES["file"]["type"] == "image/gif"))) {
            if ($_FILES["file"]["size"] < 4000000) {
                if ($_FILES["file"]["error"] > 0) {
                    echo "Error: " . $_FILES["file"]["error"] . "<br />";
                } else {
                    $path = "../uploads/" . $_FILES["file"]['name'];
                    copy($_FILES["file"]['tmp_name'], $path);

                    $scheme = $_SERVER['REQUEST_SCHEME'];
                    if (strpos(strtolower($scheme), 'http') !== false) {
                        $cekhttps = "https://";
                    } else {
                        $cekhttps = $scheme . "://";
                    }
                    $sepath  = str_replace('..', '', $pathdir);
                    $urlreal = $cekhttps . $_SERVER['HTTP_HOST'] . $sepath . "/" . $_FILES["file"]["name"];

                    $send = sendPhoto($_POST['iduser'], $urlreal, $_POST['textdata'], $token);
                }
            } else {
                echo "Upload files less than 4000kb";
            }
        } else {
            echo "Invalid file format";
        }
    }
}

?>

    <script>
    $(function () {
      function updateSisa($area, $counter) {
        var sisa = 4200 - $area.val().length;
        $counter.text(sisa > 0 ? sisa : 0);
      }

      var $pesan = $('#textnya');
      var $caption = $('textarea[name="textdata"]');

      if ($pesan.length) {
        updateSisa($pesan, $('#hitung'));
        $pesan.on('input', function () { updateSisa($pesan, $('#hitung')); });
      }
      if ($caption.length) {
        updateSisa($caption, $('#hitungphoto'));
        $caption.on('input', function () { updateSisa($caption, $('#hitungphoto')); });
      }
    });

    function makebroadcast() {
      var id = $('#idnya').val();
      var pesan = $('#textnya').val();

      if (!id) {
        alertify.alert('Input Your id', 'Silakan pilih salah satu ID user.');
        return;
      }
      if (!pesan.trim()) {
        alertify.alert('Input Your message', 'Silakan tulis pesan terlebih dahulu.');
        return;
      }

      $('body').css('cursor', 'wait');
      $('#view-respont').html('<div align="center"><img src="../img/loading.svg" alt="Loading" /></div>');

      $.ajax({
        url: '../Prosses/Broadcast_x.php',
        // Dikirim sebagai objek: jQuery meng-encode spasi, baris baru, &, +, dll.
        data: { text: pesan, id: id },
        cache: false,
        success: function (response) {
          $('#view-respont').html(response);
          $('body').css('cursor', 'default');
        },
        error: function () {
          $('#view-respont').html('<div class="alert alert-danger">Gagal mengirim pesan. Silakan coba lagi.</div>');
          $('body').css('cursor', 'default');
        }
      });
    }
    </script>
    <div class="card-body pd-sm-10">
        <div class="row row-sm mg-t--1">
            <div class="col-xl-6 mg-t-10">
                <div class="card bd-primary">
                    <div class="card-header bg-primary tx-white">
                        <i class="fa  fa-paper-plane"></i> Send Message </div>
                    <div class="card-body pd-sm-15">
                        <form method="post" action="">
                            <div class="row">
                                <label class="col-sm-4 form-control-label lead">ID user</label>
                                <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                    <select class="form-control select2id" id="idnya" name="idnya" data-placeholder="Select ID">
                                <option value="Alluser">All User</option>
                                <?php

                                foreach ($data as $baris): ?> 
                                           <option value="<?=$baris['id_user'];?>"><?php echo $baris['id_user'] . '    (' . $baris['nama_seller'] . ')'; ?></option>
                                        <?php endforeach;?>

                                </select>
                                </div>
                            </div>
                            <!-- row -->
                            <div class="row mg-t-8">
                                <label class="col-sm-4 form-control-label lead ">Text  <span class="tx-danger tx-12">*max 4200</span></label>
                                <div class="col-lg">
                                    <textarea id="textnya" rows="3" class="form-control" placeholder="Message" style="margin-top: 0px; margin-bottom: 0px; height: 200px;"></textarea> <span id="hitung">4200</span>  Karakter Tersisa.
                                </div>
                            </div>
                            <div class="row row-xs mg-t-8">
                                <div class="col-sm-15 mg-l-auto">
                                    <div class="form-layout-footer">
                                        <button class="btn btn-success lh-0 tx-xthin mg-r-0 mg-t-8" onclick="makebroadcast();return false;"><i class="fa fa-send mg-r-2"></i> Send Message</button>
                                        <button class="btn btn-success lh-0 tx-xthin mg-r-2 mg-t-8"><i class="fa fa-trash mg-r-2"></i> Delete</button>
                                    </div>
                                    <!-- form-layout-footer -->
                                </div>
                                <!-- col-8 -->
                            </div>
                            <!-- card-body -->
                        </form>
                        <!-- card-body -->
                    </div>
                    <!-- card -->
                </div>
                        <div class="mg-t-10">
             <div class="card bd-primary">
                    <div class="card-header bg-primary tx-white">
                        <i class="fa  fa-paper-plane"></i> Send Photo </div>
                    <div class="card-body pd-sm-15">
                        	<form action="" method="post" enctype="multipart/form-data">
                            <div class="row">
                                <label class="col-sm-4 form-control-label lead">ID user</label>
                                <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                    <select class="form-control select2id" id="idnyaphoto" name="iduser" data-placeholder="Select ID">
                                <option value="Alluser">All User</option>
                                <?php

                                foreach ($data as $baris): ?> 
                                           <option value="<?=$baris['id_user'];?>"><?php echo $baris['id_user'] . '    (' . $baris['nama_seller'] . ')'; ?></option>
                                        <?php endforeach;?>

                                </select>
                                </div>
                            </div>
                            <!-- row -->
                            <div class="row mg-t-8">
                                <label class="col-sm-4 form-control-label lead ">Your Photo</label>
                 <div class="col-lg">
                 
			<input type="file" name="file" id="file">
			<input type="hidden" name="formatt" id="format" value='sendfoto'>
		
		
              </div>
                            </div>
                                                        <div class="row mg-t-8">
                                <label class="col-sm-4 form-control-label lead ">Caption  <span class="tx-danger tx-12">*max 4200</span></label>
                                <div class="col-lg">
                                    <textarea name="textdata" rows="3" class="form-control" placeholder="Message" style="margin-top: 0px; margin-bottom: 0px; height: 200px;"></textarea> <span id="hitungphoto">4200</span>  Karakter Tersisa.
                                </div>
                            </div>
                            <div class="row row-xs mg-t-8">
                                <div class="col-sm-15 mg-l-auto">
                                    <div class="form-layout-footer">
                                    
                                        <button type="submit" id="sub" class="btn btn-success disable lh-0 tx-xthin mg-r-0 mg-t-8" ><i class="fa fa-paper-plane mg-r-2"></i> Send Photo</button>
                                        <button class="btn btn-success disable lh-0 tx-xthin mg-r-2 mg-t-8"><i class="fa fa-trash mg-r-2"></i> Delete</button>
                                    </div>
                                    <!-- form-layout-footer -->
                                </div>
                                <!-- col-8 -->
                            </div>
                            <!-- card-body -->
                        </form>
                        <!-- card-body -->
                    </div>
                    <!-- card -->
                </div>
                </div>
            </div>
            <div class="col-xl-6 mg-t-10">
                <div class="card bd-primary">
                    <div class="card-header bg-primary tx-white">
                        <i class="fa fa-pencil"></i> Format Style </div>
                    <div class="card-body pd-sm-15">
                        <table>
                            <tbody>
                                <tr>
                                    <td colspan="2">
                                        <p style="padding:0px 3px;">
                                          <strong>Cara pakai:</strong> pilih ID user (atau <code>All User</code>), ketik pesan pada kolom <strong>Text</strong>, lalu klik <strong>Send Message</strong>.
                                        </p>
                                        <p style="padding:0px 3px;">
                                          Spasi, baris baru dengan <code>Enter</code>, dan tanda baca <b>langsung terbaca</b>. Tidak perlu menulis <code>%20</code> atau <code>%0A</code>.
                                        </p>
                                        <p style="padding:0px 3px;">
                                          Format opsional masih didukung: <code>&lt;b&gt;tebal&lt;/b&gt;</code>, <code>&lt;i&gt;miring&lt;/i&gt;</code>, <code>&lt;code&gt;kode&lt;/code&gt;</code>, dan <code>&lt;a href="https://contoh.com"&gt;tautan&lt;/a&gt;</code>.
                                        </p>
                                        <p style="padding:0px 3px;color:var(--mk-muted);">
                                          Maksimal 4200 karakter. Contoh pesan:<br>
<pre style="background:var(--mk-surface-2);border:1px solid var(--mk-border);border-radius:8px;padding:10px;">Selamat pagi, kak!
Voucher sudah tersedia. Silakan cek Telegram.</pre>
                                        </p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!-- card-body -->
                        <!-- card -->
                    </div>
                </div>
                                <div class="mg-t-10">
                    <div class="card bd-primary">
                        <div class="card-header bg-primary tx-white">
                            <i class="fa  fa-desktop"></i></i> Show Response </div>
                        <div class="card-body pd-sm-15">
                            <div id="view-respont"></div>
                            <!-- card-body -->
                        </div>
                        <!-- card -->
                    </div>
                </div>
            </div>
            <!-- body -->
        </div>
    </div>
    <!-- body -->
