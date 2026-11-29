<?php //=====================================================START====================//

/*
 *  Base Code   : BangAchil
 *  Modifikasi UI: MIKbotam Dark Control Center v2
 */

//=====================================================START SCRIPT====================//

error_reporting(0);

$getlogin = getlastlogin();
$getjson  = sikider();
$nameRouter = isset($Name_router) && $Name_router !== '' ? $Name_router : (isset($routername) ? $routername : '-');
$lastUpdate = isset($lastupdate) ? $lastupdate : '-';
?>
<div class="mk-stat-grid">
  <div class="mk-stat">
    <div class="mk-stat-label">Alamat Router</div>
    <div class="mk-stat-value" style="font-size:19px;"><?=htmlspecialchars(isset($mikrotik_ip) ? $mikrotik_ip : '-', ENT_QUOTES, 'UTF-8');?></div>
    <div class="mk-stat-foot"><i class="fa fa-server mr-1"></i> <?=htmlspecialchars($nameRouter, ENT_QUOTES, 'UTF-8');?></div>
  </div>
  <div class="mk-stat">
    <div class="mk-stat-label">DNS Name</div>
    <div class="mk-stat-value" style="font-size:19px;"><?=htmlspecialchars(isset($dnsname) ? $dnsname : '-', ENT_QUOTES, 'UTF-8');?></div>
    <div class="mk-stat-foot"><i class="fa fa-globe mr-1"></i> Akses hotspot</div>
  </div>
  <div class="mk-stat">
    <div class="mk-stat-label">Login Terakhir</div>
    <div class="mk-stat-value" style="font-size:19px;"><?=htmlspecialchars(isset($getlogin['lastlogin']) ? $getlogin['lastlogin'] : '-', ENT_QUOTES, 'UTF-8');?></div>
    <div class="mk-stat-foot">
      <span class="badge badge-<?=(isset($getlogin['status']) && $getlogin['status'] === 'Success') ? 'success' : 'warning'?>">
        <?=htmlspecialchars(isset($getlogin['status']) ? $getlogin['status'] : '-', ENT_QUOTES, 'UTF-8');?>
      </span>
      <?=htmlspecialchars(isset($getlogin['ip']) ? $getlogin['ip'] : '-', ENT_QUOTES, 'UTF-8');?>
    </div>
  </div>
  <div class="mk-stat">
    <div class="mk-stat-label">Update Terakhir</div>
    <div class="mk-stat-value" style="font-size:19px;"><?=htmlspecialchars($lastUpdate, ENT_QUOTES, 'UTF-8');?></div>
    <div class="mk-stat-foot"><i class="fa fa-refresh mr-1"></i> Konfigurasi sistem</div>
  </div>
</div>

<div class="row row-sm">
  <div class="col-lg-5">
    <div class="card">
      <div class="card-header bg-primary tx-white"><i class="fa fa-server mr-2"></i> Identitas Server</div>
      <div class="card-body">
        <div class="text-center mg-b-20">
          <img src="../img/router.svg" alt="Router" style="width:90px;">
          <h4 class="mg-t-10 mg-b-4"><?=htmlspecialchars($nameRouter, ENT_QUOTES, 'UTF-8');?></h4>
          <p class="mg-b-0" style="font-size:12px;">MikroTik RouterOS · <?=htmlspecialchars(isset($mikrotik_ip) ? $mikrotik_ip : '-', ENT_QUOTES, 'UTF-8');?></p>
        </div>
        <ul class="list-unstyled mg-b-20" style="font-size:13px;">
          <li class="mg-b-8"><i class="fa fa-tag tx-primary mr-2"></i> DNS: <strong><?=htmlspecialchars(isset($dnsname) ? $dnsname : '-', ENT_QUOTES, 'UTF-8');?></strong></li>
          <li class="mg-b-8"><i class="fa fa-clock-o tx-primary mr-2"></i> Update: <strong><?=htmlspecialchars($lastUpdate, ENT_QUOTES, 'UTF-8');?></strong></li>
          <li class="mg-b-8"><i class="fa fa-history tx-primary mr-2"></i> Login: <strong><?=htmlspecialchars(isset($getlogin['lastlogin']) ? $getlogin['lastlogin'] : '-', ENT_QUOTES, 'UTF-8');?></strong></li>
          <li><i class="fa fa-globe tx-primary mr-2"></i> IP: <strong><?=htmlspecialchars(isset($getlogin['ip']) ? $getlogin['ip'] : '-', ENT_QUOTES, 'UTF-8');?></strong></li>
        </ul>
        <div class="btn-group btn-block" role="group">
          <a href="../pages/index.php" class="btn btn-info"><i class="fa fa-home mr-1"></i> Dashboard</a>
          <a href="index.php?admin=myserver" class="btn btn-primary"><i class="fa fa-pencil mr-1"></i> Edit Server</a>
          <a href="index.php?admin=sessionedit" class="btn btn-secondary"><i class="fa fa-user mr-1"></i> Profil</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="card">
      <div class="card-header bg-primary tx-white"><i class="fa fa-info-circle mr-2"></i> Catatan Rilis</div>
      <div class="card-body fadesa" style="font-size:13px;line-height:1.7;">
        <?php
        if (is_array($getjson) || is_object($getjson)) {
            foreach ($getjson as $note) {
                echo is_string($note) ? $note : '';
            }
        } elseif (is_string($getjson)) {
            echo $getjson;
        }
        ?>
      </div>
    </div>
  </div>
</div>
