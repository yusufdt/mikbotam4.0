-- ============================================================
-- MIKBOTAM 4.0 MOD by DT NETWORK
-- Database instalasi bersih (tanpa data transaksi/user lama)
--
-- Cara pakai:
--   mysql -u NAMA_USER -p NAMA_DATABASE < mikbotam-4.0-fresh-install.sql
--
-- Catatan:
--   - Buat database dan user MySQL/MariaDB lebih dulu.
--   - Nama database bebas; dump ini tidak berisi CREATE DATABASE.
--   - Akun bawaan: admin / admin (ganti segera setelah login).
--   - Setelah import, edit config/system.config.php.
-- ============================================================

-- MySQL dump 10.13  Distrib 8.0.42, for Linux (x86_64)
--
-- Host: localhost    Database: mikbotam
-- ------------------------------------------------------
-- Server version	8.0.42-0ubuntu0.20.04.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `mikhbotam_id`
--

DROP TABLE IF EXISTS `mikhbotam_id`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mikhbotam_id` (
  `u_id` int NOT NULL,
  `u_user` varchar(50) NOT NULL,
  `u_pass` varchar(50) NOT NULL,
  `token` varchar(50) NOT NULL,
  `enct` varchar(50) NOT NULL,
  `version` varchar(50) NOT NULL DEFAULT '',
  `lastlogin` varchar(50) NOT NULL,
  `ip` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `re_customer`
--

DROP TABLE IF EXISTS `re_customer`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `re_customer` (
  `No` int NOT NULL,
  `Nama_Pelanggan` varchar(500) DEFAULT NULL,
  `Alamat_Pelanggan` varchar(500) DEFAULT NULL,
  `Kapasitas Pelangan` varchar(500) DEFAULT NULL,
  `CID` varchar(500) DEFAULT NULL,
  `IP_Router` varchar(500) DEFAULT NULL,
  `IP_AcessPoint` varchar(500) DEFAULT NULL,
  `IP_Station` varchar(500) DEFAULT NULL,
  `Loc_POP` varchar(500) DEFAULT NULL,
  `SSID` varchar(500) NOT NULL,
  `FREQUENSI` varchar(500) NOT NULL,
  `Vlan` varchar(500) NOT NULL,
  `Switch` varchar(500) NOT NULL,
  `Routing` varchar(500) NOT NULL,
  `BGP` varchar(500) NOT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `re_operating`
--

DROP TABLE IF EXISTS `re_operating`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `re_operating` (
  `No` int NOT NULL AUTO_INCREMENT,
  `id_user` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_seller` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saldo_awal` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Type_` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `beli_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `markup_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `format_markup` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `armatika_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `saldo_akhir` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `top_up` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `top_up_fromid` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `bagi_saldo_to_id` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `bagi_saldo` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `prefix` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `username_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `password_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `exp_voucher` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Router_name` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `penjualan` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `total_voc_terjual` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `keterangan` varchar(100) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Waktu` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Tanggal` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `re_settings`
--

DROP TABLE IF EXISTS `re_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `re_settings` (
  `No` int NOT NULL AUTO_INCREMENT,
  `id_user` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_seller` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nomer_tlp` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `saldo` varchar(1000) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT '0',
  `voucher_terjual` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT '0',
  `jumlah_debit_terjual` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `type` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `keterangan` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `join` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `other` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `othertho` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `othertree` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `settings` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `markuplast` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `voucherlast` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `typelast` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Waktu` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `Tanggal` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_graffic`
--

DROP TABLE IF EXISTS `st_graffic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_graffic` (
  `No` int NOT NULL AUTO_INCREMENT,
  `_sum` varchar(500) NOT NULL,
  `_min` varchar(500) NOT NULL,
  `_lastdate` varchar(500) NOT NULL,
  `_lasttime` varchar(500) NOT NULL,
  `_lastmonth` varchar(500) NOT NULL,
  `_lasttpye` varchar(500) NOT NULL,
  `_lastupdate` varchar(500) NOT NULL,
  `_textsettings` text NOT NULL,
  `_setup` varchar(500) NOT NULL,
  `_other` text NOT NULL,
  `_Settings` varchar(500) NOT NULL,
  `_settingsother` text NOT NULL,
  `_jstype` varchar(500) NOT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_mikbotam`
--

DROP TABLE IF EXISTS `st_mikbotam`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_mikbotam` (
  `No` int NOT NULL AUTO_INCREMENT,
  `_id` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `Token_bot` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Username_bot` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Nama_bot` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Nama_router` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `IP_router` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Username_router` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Pass_router` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Port` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `dnsname` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Owner` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Id_owner` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Voucher_1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Voucher_nonsaldo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Voucher_userman` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Voucher_hotel` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Voucher_generate` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `PPP_Manager` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Hotspot_Manager` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Level_Plan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `User_Plan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Manager_Plan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Text_setup` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `settings` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `setingstext` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `settingsother` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `theme` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ether` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `autoreflash` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `other` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `othertho` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `othertree` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `Tanggal_diubah` varchar(500) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `prefix` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_monitoring`
--

DROP TABLE IF EXISTS `st_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_monitoring` (
  `id` int NOT NULL AUTO_INCREMENT,
  `Name` varchar(50) DEFAULT NULL,
  `Host` varchar(50) DEFAULT NULL,
  `Lokasi` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_ppp`
--

DROP TABLE IF EXISTS `st_ppp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_ppp` (
  `No` int NOT NULL AUTO_INCREMENT,
  `_type` varchar(500) NOT NULL,
  `_lastdate` varchar(500) NOT NULL,
  `_lastupdate` varchar(500) NOT NULL,
  `_experidmode` varchar(500) NOT NULL,
  `_username` varchar(500) NOT NULL,
  `_pass` varchar(500) NOT NULL,
  `_experiddate` varchar(500) NOT NULL,
  `_settings` text NOT NULL,
  `_settingsother` text NOT NULL,
  `_voucherppp` text NOT NULL,
  `_profileppp` varchar(500) NOT NULL,
  `_curpp` text NOT NULL,
  `_notnow` text NOT NULL,
  `_other` text NOT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_reportdata`
--

DROP TABLE IF EXISTS `st_reportdata`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_reportdata` (
  `No` int NOT NULL AUTO_INCREMENT,
  `id_user` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `nama_user` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaksi` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pendapatan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `Waktu` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `Tanggal` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_smsgateway`
--

DROP TABLE IF EXISTS `st_smsgateway`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_smsgateway` (
  `no` int NOT NULL,
  `_id` varchar(50) DEFAULT NULL,
  `Token` varchar(100) DEFAULT NULL,
  `ipserver` varchar(50) DEFAULT NULL,
  `callbackserver` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `st_voucher`
--

DROP TABLE IF EXISTS `st_voucher`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `st_voucher` (
  `No` int NOT NULL AUTO_INCREMENT,
  `_type` varchar(500) NOT NULL,
  `_generate` text NOT NULL,
  `_lastdate` varchar(500) NOT NULL,
  `_settings` varchar(500) NOT NULL,
  `_setingsother` varchar(500) NOT NULL,
  `_voucherhotpot` text NOT NULL,
  `_hotspotuser` varchar(500) NOT NULL,
  `_hospotpass` varchar(500) NOT NULL,
  `_usernamaner` text NOT NULL,
  `_usermanuser` varchar(500) NOT NULL,
  `_usermanpass` varchar(500) NOT NULL,
  `_experide` varchar(500) NOT NULL,
  `_routername` varchar(500) NOT NULL,
  `_user` varchar(500) NOT NULL,
  `_ip` varchar(500) NOT NULL,
  `_setnow` text NOT NULL,
  `_other` text NOT NULL,
  `_updatedate` varchar(500) NOT NULL,
  PRIMARY KEY (`No`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-29 19:27:25

-- Akun admin bawaan. Password default wajib diganti setelah login pertama.
INSERT INTO `mikhbotam_id` (`u_id`, `u_user`, `u_pass`, `token`, `enct`, `version`, `lastlogin`, `ip`, `user`, `status`) VALUES
(12102, 'admin', 'admin', '', '', 'Version 4.0 MOD by DT NETWORK', '', '', '', '');

