<?php
require_once 'koneksi.php';

$filter = $_POST['filter'] ?? 'harian';
$tipe = $_POST['tipe'] ?? 'transaksi';

$user_id = "DATE(tanggal) = CURDATE()";
if ($filter === 'bulanan') {
    $user_id = "MONTH(tanggal) = MONTH(CURDATE()) AND YEAR(tanggal) = YEAR(CURDATE())";
} elseif ($filter === 'tahunan') {
    $user_id = "YEAR(tanggal) = YEAR(CURDATE())";
}

$response = ['label' => match ($filter) {
    'bulanan' => 'Bulan Ini',
    'tahunan' => 'Tahun Ini',
    default => 'Hari Ini',
}];

if ($tipe === 'transaksi') {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM transaksi WHERE $user_id");
    $row = $stmt->fetch();
    $response['nilai'] = $row['total'] ?? 0;
} elseif ($tipe === 'pendapatan') {
    $stmt = $pdo->query("SELECT SUM(total) as total FROM transaksi WHERE $user_id");
    $row = $stmt->fetch();
    $response['nilai'] = 'Rp ' . number_format($row['total'] ?? 0, 0, ',', '.');
} elseif ($tipe === 'produk') {
    $stmt = $pdo->query("
        SELECT SUM(dt.jumlah) as jumlah 
        FROM detail_transaksi dt
        JOIN transaksi t ON dt.transaksi_id = t.id
        WHERE $user_id
    ");
    $row = $stmt->fetch();
    $response['nilai'] = $row['jumlah'] ?? 0;
}

echo json_encode($response);