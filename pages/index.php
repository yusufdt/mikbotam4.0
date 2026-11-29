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

ob_start();
error_reporting(0);
$_SESSION['MikbotamUrl'] = $_SERVER['REQUEST_URI'];

if (!isset($_SESSION["Mikbotamuser"])) {
	header("Location:../admin/login.php");
} else {

	include '../include/header.php';
	include '../include/Home.php';

	$page = isset($_GET['Mikbotam']) ? $_GET['Mikbotam'] : '';

	echo '<div class="sl-mainpanel">';

	if ($page == "Record") {
		include "recordcounter.php";
	} else

	if ($page == "sendVoc") {
		include "sendvoc.php";
	} else

	if ($page == "Settings") {
		include "settings.php";
	} else

	if ($page == "addprofile") {
		include "../hotspot/add_profile.php";
	} else

	if ($page == "Hotspotuserlist") {
		include "../hotspot/user.php";
	} else

	if ($page == "comingsoon") {
		include "comingson.php";
	} else

	if ($page == "sendMessage") {
		include "sendmess.php";
	} else

	if ($page == "SettingsVoc") {
		include "settingsvoc.php";
	} else

	if ($page == "SettingsVocnonsaldo") {
		include "settingsvocnonsaldo.php";
	} else

	if ($page == "setwebhook") {
		include "../tools/setwebhook.php";
	} else

	if ($page == "NewUser") {
		include "nusercounter.php";
	} else

	if ($page == "topupsaldo") {
		include "topup.php";
	} else

	if ($page == "topdownsaldo") {
		include "topdown.php";
	} else

	if ($page == "monitortraffic") {
		include "graphmikbotam.php";
	} else

	if ($page == "logout") {
		session_destroy();
		echo "<script>sessionStorage.clear();</script>";
		echo "<script>window.location='../index.php'</script>";
	} else

	if ($page == "userlist") {
		include "userlist.php";
	} else

	if ($page == "useractive") {
		include "../hotspot/user_active.php";
	} else

	if ($page == "about") {
		include "../about/about.php";
	} else

	if ($page == "boteditor") {
		include "boteditor.php";
		//ppp
	} else

	if ($page == "pppuser") {
		include "../ppp/ppp_user.php";
	} else

	if ($page == "pppactive") {
		include "../ppp/ppp_active.php";
	} else

	if ($page == "pppprofile") {
		include "../ppp/ppp_profile.php";
	} else

	if ($page == "Settingstext") {
		include "settingstext.php";
	} else {

		include "dashboard.php";
	}

	include '../include/footer.php';
}

?>
