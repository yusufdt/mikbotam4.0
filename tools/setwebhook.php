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
 error_reporting(0);
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!isset($_SESSION["Mikbotamuser"])) {
        header("Location:../admin/login.php");
        exit;
    } else {

        include '../config/system.conn.php';
        $tokensaldo   = trim((string)$token);
        $displayToken = $tokensaldo;

        $scriptName = isset($_SERVER['SCRIPT_NAME']) ? str_replace('\\', '/', $_SERVER['SCRIPT_NAME']) : '';
        if ($scriptName === '' || substr($scriptName, -1) === '/') {
            $scriptName .= 'index.php';
        }
        $baseDir = dirname(dirname($scriptName));
        if ($baseDir === '/' || $baseDir === '.' || $baseDir === '') {
            $baseDir = '';
        }

        $host       = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';
        $webhookUrl = $host === '' ? '' : 'https://' . $host . rtrim($baseDir, '/') . '/Saldo/Core.php';
        $displayUrl = $webhookUrl;

        $notification     = '';
        $notificationClass = '';

        if (isset($_POST['setwebhook'])) {
            $tokensaldo = trim(isset($_POST['Tokensaldo']) ? (string)$_POST['Tokensaldo'] : (string)$token);
            $urlsaldo   = trim(isset($_POST['URLsaldo']) ? (string)$_POST['URLsaldo'] : '');
            $displayUrl = $urlsaldo;
            $scheme     = strtolower((string)parse_url($urlsaldo, PHP_URL_SCHEME));

            if ($tokensaldo === '') {
                $notification      = 'Token bot belum diisi.';
                $notificationClass = 'alert-danger';
            } elseif ($urlsaldo === '' || filter_var($urlsaldo, FILTER_VALIDATE_URL) === false || $scheme !== 'https') {
                $notification      = 'URL webhook tidak valid. Gunakan HTTPS, contoh: ' . $webhookUrl;
                $notificationClass = 'alert-danger';
            } else {
                $set = setwebhook($urlsaldo, $tokensaldo);

                if (!empty($set['ok'])) {
                    $notification      = 'Webhook berhasil dipasang: ' . $urlsaldo;
                    $notificationClass = 'alert-success';
                } else {
                    $notification      = 'Gagal set webhook: ' . $set['description'] . ' (HTTP ' . $set['http_code'] . ')';
                    $notificationClass = 'alert-danger';
                }
            }
        }

        if (isset($_POST['unsetwebhook'])) {
            $tokensaldo = trim(isset($_POST['Tokensaldo']) ? (string)$_POST['Tokensaldo'] : (string)$token);
            $displayUrl = $webhookUrl;

            if ($tokensaldo === '') {
                $notification      = 'Token bot belum diisi.';
                $notificationClass = 'alert-danger';
            } else {
                $uset = unssetwebhook($tokensaldo);

                if (!empty($uset['ok'])) {
                    $notification      = 'Webhook berhasil dihapus.';
                    $notificationClass = 'alert-success';
                } else {
                    $notification      = 'Gagal menghapus webhook: ' . $uset['description'] . ' (HTTP ' . $uset['http_code'] . ')';
                    $notificationClass = 'alert-danger';
                }
            }
        }

        $getwebhhok = getWebhookInfo($tokensaldo);
        $getdata    = !empty($getwebhhok['response']) && is_array($getwebhhok['response']) ? $getwebhhok['response'] : [];
        $result     = !empty($getdata['result']) && is_array($getdata['result']) ? $getdata['result'] : [];

        if (empty($result['url'])) {
            $result['url'] = '';
        }
        if (!isset($result['pending_update_count'])) {
            $result['pending_update_count'] = 0;
        }
    }

?>


    <div class="card-body pd-sm-10">
        <div class="row row-sm mg-t--1">
            <div class="col-sm-6 mg-t-10">
               <div class="card bd-primary">
                    <div class="card-header bg-primary tx-white"><i class="fa  fa-cog "></i> Set Webhook</div>
                    <div class="card-body pd-sm-15">
                        <form method="post" action="" >
                            <div class="row mg-t-8">
                                <label class="col-sm-3 form-control-label">Token bot </label>
                                <div class="col-sm-9 mg-t-10 mg-sm-t-0">
                                    <div class="input-group">
                                        <input id="Token" type="text" class="form-control" name="Tokensaldo" value="<?=htmlspecialchars($displayToken, ENT_QUOTES, 'UTF-8');?>" readonly>
                                    </div>
                                </div>
                            </div>
                             <div class="row mg-t-8">
                                <label class="col-sm-3 form-control-label">URL to Bot </label>
                                                             <div class="col-sm-9 mg-t-10 mg-sm-t-0">
                                    <div class="input-group">
                                        <input id="URL" type="text" class="form-control" name="URLsaldo" value="<?=htmlspecialchars($displayUrl, ENT_QUOTES, 'UTF-8');?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row row-xs mg-t-8">
                                <div class="col-sm-15 mg-l-auto">
                                    <div class="form-layout-footer">
                       <button  class="btn btn-success lh-0 tx-xthin mg-r-0 mg-t-8"type="submit" name="setwebhook"><i class="fa fa-thumbs-up mg-r-2"></i>  Set webhook </button>
                      <button class="btn btn-success lh-0 tx-xthin mg-r-2 mg-t-8" type="submit" name="unsetwebhook"><i class="fa  fa-trash"> </i> Unset webhook</button>
                                    </div>
                                </div>
                            </div>
                            </form>
                    </div>
                    <div id="view-respont">
                        <?php if ($notification !== '') { ?>
                            <div class="alert <?=$notificationClass;?> mg-t-10" role="alert">
                                <?=htmlspecialchars($notification, ENT_QUOTES, 'UTF-8');?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </div> 
            <div class="col-sm-6 mg-t-10">
               <div class="card bd-primary">
                    <div class="card-header bg-primary tx-white"><i class="fa  fa-cog "></i> Get Webhook Info</div>
                    <div class="card-body pd-sm-15">
                        <?php if (empty($getwebhhok['ok']) && $getwebhhok['description'] !== '') { ?>
                            <div class="alert alert-warning mg-b-10" role="alert">
                                <?=htmlspecialchars($getwebhhok['description'], ENT_QUOTES, 'UTF-8');?>
                            </div>
                        <?php } ?>
                    	<?php if(!empty($result['url'])){
                    		
                   echo '
                    	            <div class="row row-xs mg-t-8">
                                <div class="col-sm-15">
                                    <div class="form-layout-footer">
                        <button  class="btn btn-success  mg-r-0 mg-t-8" disabled>Active </button>
                         <button  class="btn btn-success  mg-r-0 mg-t-8" disabled>Perintah Pending '.(int)$result['pending_update_count'].' </button>
                     	
                                    </div>
                                </div>
                            </div>
                    
                    	<div class="row mg-t-8">
                                <label class="col-sm-3 form-control-label">Token bot Active </label>
                                <div class="col-sm-9 mg-t-10 mg-sm-t-0">
                                    <div class="input-group">
                                        <input  type="text" class="form-control" value=" '.htmlspecialchars($displayToken, ENT_QUOTES, 'UTF-8').'" readonly>
                                    </div>
                                </div>
                            </div>
                             <div class="row mg-t-8">
                                <label class="col-sm-3 form-control-label">URL Active </label>
                                                             <div class="col-sm-9 mg-t-10 mg-sm-t-0">
                                    <div class="input-group">
                                        <input  type="text" class="form-control" value="'.htmlspecialchars($result['url'], ENT_QUOTES, 'UTF-8').'">
                                    </div>
                                </div>
                            </div>';
                           
                    	}else{
                    	
                echo '
                    			<center><h5>Hanya untuk hosting dengan metode Webhook</h5></center>
                    		<button  class="btn btn-danger  mg-r-0 mg-t-8" disabled>Nonactive </button>
                    	';
                    	}?>
                    </div>
                </div>
            </div> 
        </div>
    </div>
    <!-- body -->
