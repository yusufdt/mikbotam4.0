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
 *  Last Edited : 26 Desember 2019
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
        include '../include/header.php';
        include '../config/system.conn.php';
				$id          = $_SESSION['Mikbotamid'];
        if (isset($_POST['save'])) {
            
            $token       = $_POST['tokenbot'];
            $usernamebot = $_POST['usernamebot'];
            $namabot     = isset($_POST['namabot']) ? $_POST['namabot'] : $usernamebot;
            $ipmik       = $_POST['ipmikrotik'];
            $port        = $_POST['port'];
            $usernamemik = $_POST['usermikrotik'];
            $passmik     = encrypturl($_POST['passmikrotik']);
            $namarouter  = $_POST['namarouter'];
            $owner       = $_POST['owner'];
            $idowner     = $_POST['idowner'];
            $dns         = $_POST['dnsname'];
            $namarouter  = $_POST['namarouter'];
				$user=$_POST['user'];
    		   $pass=$_POST['pass'];
    		
    		 	
    		 	if (!empty($user)&&!empty($pass)){
    		 		
    		 		$update=updatesession($user, $pass,$id);
    		 	}
            $viewid = getid($id);
            if (empty($viewid)) {
                $make = inbot($id, $token, $usernamebot, $namabot, $namarouter, $ipmik, $usernamemik, $passmik, $port, $dns, $owner, $idowner);
                echo "<meta http-equiv='refresh' content='0;url=../pages/index.php' />";
            } else {
                $dump = upbot($id, $token, $usernamebot, $namabot, $namarouter, $ipmik, $usernamemik, $passmik, $port, $dns, $owner, $idowner);
                echo "<meta http-equiv='refresh' content='0;url=myservernew.php' />";
            }
            unset($settings);
        }

        include '../config/system.conn.php';
    }

?>
     <script src='../js/mikbotamRunnertext.js'></script>
     <script src='../js/mikbotam-connection.js'></script>

     <script>
    function Passmikbot() {
        var x = document.getElementById('password');
        if (x.type === 'password') {
            x.type = 'text';
        } else {
            x.type = 'password';
        }
    };
    
        function Passsession() {
        var x = document.getElementById('passwordsesion');
        if (x.type === 'password') {
            x.type = 'text';
        } else {
            x.type = 'password';
        }
    };




    </script>

    <div class="sl-pagebody">
        <div class="bd-primary mg-t-10">
            <div class="card bd-primary">
                <div class="card-header"> <i class="fa fa-gear"></i> Pengaturan Bot &amp; Router &nbsp; | &nbsp;&nbsp;<i onclick="Reload();" class="fa fa-refresh pointer " title="Reload data"></i></div>
                <div class="card-body pd-sm-15">
                    <form autocomplete="off" method="post" name="settings">
                        <div class="row row-sm mg-t--1">
                            <div class="col-xl-6 mg-t-10">
                                <div class="card bd-primary">
                                    <div class="card-header">Koneksi Router</div>
                                    <div class="card-body pd-sm-15">
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">IP MikroTik</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input id="ip" type="text" class="form-control" name="ipmikrotik" placeholder="IP MikroTik" value="<?=$mikrotik_ip;?>">
                                            </div>
                                        </div>
                                          <div class="row mg-t-8">
                                            <label class="col-sm-4 form-control-label">Port  </label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input id="portapi" type="text" class="form-control" name="port" placeholder="Contoh: 8728" value="<?=$mikrotik_port;?>">
                                            </div>
                                        </div>
                                        <div class="row mg-t-8">
                                            <label class="col-sm-4 form-control-label">Username  </label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input id="username" type="text" class="form-control" name="usermikrotik" placeholder="Username MikroTik" value="<?=$mikrotik_username;?>">
                                            </div>
                                        </div>
                                        <!-- row -->
                                      
                                        <div class="row mg-t-8">
                                            <label class="col-sm-4 form-control-label">Password  </label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <div class="input-group">
                                                    <span class="input-group-addon bg-transparent">
                  <label class="ckbox wd-16">
                    <input type="checkbox" name="checkbox" value="0" onclick="Passmikbot()" ><span></span>
                                                    </label>
                                                    </span>
                                                    <input  id="password" type="password" class="form-control" name="passmikrotik" placeholder="Password" value="<?=$mikrotik_password;?>">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- card-body -->
                                    </div>
                                    <!-- card-body -->
                                </div>
                                <!-- card -->
                            </div>
                            <div class="col-xl-6 mg-t-10">
                                <div class="card bd-primary">
                                    <div class="card-header">
                                        Tes Koneksi Router </div>
                                    <div class="card-body pd-sm-15 h-100">

<div id="test-connect" ></div>
                                    </div>
                                    <div class="card-footer py-sm-custom">
                                   <div class="row row-xs mg-t-0">
                                    <div class="col-sm-20 mg-l-auto">
                                        <div class="form-layout-footer">
                                    <button class="btn btn-success lh-0 tx-xthin mg-r-0" onclick="testcon();return false;" style="cursor: pointer;"><i class="fa fa-thumbs-up mg-r-2"></i> Tes Koneksi</button>
                                        </div>
                                        <!-- form-layout-footer -->
                                    </div>
                                    <!-- col-8 -->
                                </div>
  </div>
                                    <!-- card-body -->
                                </div>
                                <!-- card -->
                            </div>
                            <div class="col-xl-6 mg-t-10">
                                <div class="card bd-primary">
                                    <div class="card-header">
                                        DNS &amp; Nama Router </div>
                                    <div class="card-body pd-sm-15">
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">DNS Hotspot</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="dnsname" placeholder="Nama DNS" value="<?=$dnsname;?>">
                                            </div>
                                        </div>
                                        <!-- row -->
                                        <div class="row mg-t-20">
                                            <label class="col-sm-4 form-control-label">Nama Router</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="namarouter" placeholder="Nama router" value="<?=$identitiy;?>">
                                            </div>
                                        </div>
                                        <!-- card-body -->
                                    </div>
                                    <!-- card-body -->
                                </div>
                                <!-- card -->
                            </div>
                            <div class="col-xl-6 mg-t-10">
                                <div class="card bd-primary">
                                    <div class="card-header">Pengaturan Bot</div>
                                    <div class="card-body pd-sm-15">
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Token Bot</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="tokenbot" placeholder="Masukkan token bot" value="<?=$token;?>">
                                            </div>
                                        </div>
                                        <!-- row -->
                                        <div class="row mg-t-20">
                                            <label class="col-sm-4 form-control-label">Username Bot </label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="usernamebot" placeholder="Username Bot" value="<?=$usernamebot;?>">
                                            </div>
                                        </div>
                                        <!-- card-body -->
                                    </div>
                                    <!-- card-body -->
                                </div>
                                <!-- card -->
                            </div>
                            <div class="col-xl-6 mg-t-15">
                                <div class="card bd-primary">
                                    <div class="card-header">Owner Telegram</div>
                                    <div class="card-body pd-sm-15">
                                        <div class="row">
                                            <label class="col-sm-4 form-control-label">Username Owner</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="owner" placeholder="Username Owner" value="<?=$owner;?>">
                                            </div>
                                        </div>
                                        <!-- row -->
                                        <div class="row mg-t-20">
                                            <label class="col-sm-4 form-control-label">ID Telegram owner</label>
                                            <div class="col-sm-8 mg-t-10 mg-sm-t-0">
                                                <input type="text" class="form-control" name="idowner" placeholder="ID Telegram Owner" value="<?=$id_own;?>">
                                            </div>
                                        </div>
                                        <!-- card-body -->
                                    </div>
                                    <!-- card-body -->
                                </div>
                                <!-- card -->
                            </div>	<div class="col-xl-6 mg-t-15">
                <div class="card bd-primary">
                    <div class="card-header">
                        <i class="fa  fa-pencil-square-o"></i> Pengaturan Login </div>
                    <div class="card-body pd-sm-15">
                   
                            <div class="row mg-t-8">
                                <label class="col-sm-4 form-control-label">Username  </label>
                                <div class="col-lg">
                                    <input type="text" name="user" class="form-control" placeholder="Username" value="<?=seeusersession($id);?>">
                                </div>
                            </div>
                            <div class="row mg-t-8">
                                <label class="col-sm-4 form-control-label">Password  </label>
                                <div class="col-lg">
                                                                                    <div class="input-group">
                                                    <span class="input-group-addon bg-transparent">
                  <label class="ckbox wd-16">
                    <input type="checkbox" name="checkbox" value="0" onclick="Passsession()" ><span></span>
                                                    </label>
                                                    </span>
                                                    <input  id="passwordsesion" type="password" class="form-control" name="pass" placeholder="Password" value="<?=seepasssession($id);?>">
                                                </div>
                                </div>
                            </div>
 
                 
                            <!-- card-body -->
                       
                        <!-- card-body -->
                    </div>
                    <!-- card -->
                </div>
            </div>
                            <div class="col-xl-12 mg-t-15">
                                <div class="row row-xs mg-t-10">
                                    <div class="col-sm-20 mg-l-auto">
                                        <div class="form-layout-footer">
                                            <button class="btn btn-success lh-0 tx-xthin mg-r-0" type="submit"  style="cursor: pointer;" name="save"><i class="fa fa-thumbs-up mg-r-2"></i> Simpan</button>
                                            <button class="btn btn-success lh-0 tx-xthin mg-r-0" type="submit" style="cursor: pointer;" name="Delete"><i class="fa fa-trash mg-r-2"></i> Hapus</button>
                                        </div>
                                        <!-- form-layout-footer -->
                                    </div>
                                    <!-- col-8 -->
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <!-- body -->
        </div>
    </div>


  <script type='text/javascript'>
  const typewriter = new Typewriter('#test-connect', {
      loop: false
    });
  window.MKTypewriter = typewriter;

    typewriter.typeString('<center class="mk-conn-tips-title">Tips &amp; Trik</center>')
      .typeString('<center class="mk-conn-tips-subtitle">Mengamankan Router MikroTik</center>')
      .pauseFor(200)
      .typeString('<br/>')
      .typeString('1. Ganti username dan password router ')
      .pauseFor(200)
      .typeString('<br/>')
      .typeString('2. Ubah atau Matikan Service yang Tidak Diperlukan')
      .pauseFor(200)
       .typeString('<br/>')
      .typeString('3. Non-Aktifkan Neighbors Discovery ')
      .pauseFor(200)
       .typeString('<br/>')
      .typeString('4. Batasi akses API hanya dari IP panel ')
      .pauseFor(200)
       .deleteAll(15)
      .typeString('<i>Lanjutan...</i><br/>')
      .typeString('5. Aktifkan Firewall Filter Untuk Akses Service Router (DNS dan Web Proxy)  ')
      .pauseFor(200)
      .typeString('<br/>')
      .typeString('6. Non-Aktifkan Btest Server   ')
      .pauseFor(200)
       .typeString('<br/>')
      .typeString('7.  Ubah pin atau Non-Aktifkan Fitur LCD    ')
      .pauseFor(200)
       .typeString('<br/>')
      .typeString('8. Lakukan Backup secara berkala serta Enkripsi dan Ambil File backupnya    ')
      .pauseFor(200)
      .typeString('<br/>')
      .typeString('Baca selengkapnya: <a href="http://www.mikrotik.co.id/artikel_lihat.php?id=263" target="_blank" rel="noopener">di sini</a> ')
      .pauseFor(200)
      .start();


  </script>
