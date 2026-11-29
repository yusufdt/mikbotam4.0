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
  error_reporting(0);
   if (session_status() === PHP_SESSION_NONE) {
       session_start();
   }
   if (!isset($_SESSION['Mikbotamuser'])) {
       header('Location: ../admin/login.php');
       exit;
   } 
  if(isset($_GET['cmd']) && $_GET['cmd']=="testcon"){
  
  $ip = isset($_POST['ip']) ? $_POST['ip'] : '';
  $user = isset($_POST['user']) ? $_POST['user'] : '';
  $pass = isset($_POST['pass']) ? $_POST['pass'] : '';
  $ports = isset($_POST['portapi']) ? $_POST['portapi'] : '';
    include '../Api/routeros_api.class.php';
$wait = 1; // wait Timeout In Seconds
$host = $ip;
$API = new routeros_api();

    $fp = @fsockopen($host, $ports, $errCode, $errStr, $wait);
    if ($fp) {
      
      if ($API->connect($ip, $user, $pass,$ports)) {
        echo '<div class="mk-conn-box is-ok" role="status">'
          . '<strong><i class="fa fa-check-circle mg-r-2"></i> Terhubung</strong>'
          . '<small>Mikbotam berhasil terhubung ke router '
          . htmlspecialchars($ip, ENT_QUOTES, 'UTF-8') . '.</small>'
          . '</div>';
      } else {
        echo '<div class="mk-conn-box is-error" role="alert">'
          . '<strong><i class="fa fa-times-circle mg-r-2"></i> Gagal terhubung</strong>'
          . '<small>Periksa kembali username dan password router.</small>'
          . '</div>';
      }
        
        fclose($fp);
    } else {
        echo '<div class="mk-conn-box is-error" role="alert">'
          . '<strong><i class="fa fa-times-circle mg-r-2"></i> Gagal terhubung</strong>'
          . '<small>Periksa IP, port API, username, dan password router.</small>'
          . '<small>Kesalahan: '
          . htmlspecialchars(trim($errCode . ' ' . $errStr), ENT_QUOTES, 'UTF-8')
          . '</small>'
          . '</div>';
    }
}
  ?>
