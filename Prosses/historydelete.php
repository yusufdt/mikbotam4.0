<?php
//=====================================================START====================//

/*
 * MIKBOTAM 4.0 MOD by DT NETWORK
 * Endpoint hapus riwayat transaksi (per baris / per bulan).
 * Hanya menghapus tabel re_operating; saldo & data reseller tidak diubah.
 */

//=====================================================START SCRIPT====================//
session_start();
error_reporting(0);
header('Content-Type: application/json; charset=utf-8');

function mkHistoryResponse($ok, $message, $deleted = 0) {
    echo json_encode([
        'ok' => $ok,
        'message' => $message,
        'deleted' => (int)$deleted
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!isset($_SESSION['Mikbotamuser'])) {
    mkHistoryResponse(false, 'Sesi berakhir. Silakan login kembali.');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    mkHistoryResponse(false, 'Metode tidak dikenali.');
}

require_once '../config/system.database.php';

$mode = isset($_POST['mode']) ? $_POST['mode'] : '';

if ($mode === 'row') {
    $deleted = deletehistoryrow(isset($_POST['no']) ? $_POST['no'] : 0);
    mkHistoryResponse(true, 'Transaksi dihapus.', $deleted);
}

if ($mode === 'month') {
    $deleted = deletehistorymonth(
        isset($_POST['month']) ? $_POST['month'] : 0,
        isset($_POST['year']) ? $_POST['year'] : 0
    );
    mkHistoryResponse(true, 'Riwayat bulan tersebut dihapus.', $deleted);
}

mkHistoryResponse(false, 'Perintah tidak dikenali.');
