<?php
require 'koneksi.php';
$filter = $_GET['filter'] ?? 'mingguan';

$kategori = [];
$nilai = [];

if ($filter === 'mingguan') {
    $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    $tanggalMinggu = [];
    $seninIni = date('Y-m-d', strtotime('monday this week'));

    for ($i = 0; $i < 7; $i++) {
        $tgl = date('Y-m-d', strtotime("$seninIni +$i day"));
        $tanggalMinggu[] = $tgl;
    }

    foreach ($tanggalMinggu as $index => $tgl) {
        $stmt = $pdo->prepare("SELECT SUM(total_bayar) AS total FROM transaksi WHERE DATE(tanggal) = ?");
        $stmt->execute([$tgl]);
        $row = $stmt->fetch();
        $kategori[] = $hari[$index];
        $nilai[] = (int) $row['total'];
    }

} elseif ($filter === 'bulanan') {
    for ($i = 1; $i <= date('t'); $i++) {
        $tgl = date('Y-m') . '-' . str_pad($i, 2, '0', STR_PAD_LEFT);
        $stmt = $pdo->prepare("SELECT SUM(total_bayar) AS total FROM transaksi WHERE DATE(tanggal) = ?");
        $stmt->execute([$tgl]);
        $kategori[] = $i;
        $nilai[] = (int) $stmt->fetch()['total'];
    }

} elseif ($filter === 'tahunan') {
    for ($i = 1; $i <= 12; $i++) {
        $bulan = str_pad($i, 2, '0', STR_PAD_LEFT);
        $tahun = date('Y');
        $stmt = $pdo->prepare("SELECT SUM(total_bayar) AS total FROM transaksi WHERE DATE_FORMAT(tanggal, '%Y-%m') = ?");
        $stmt->execute(["$tahun-$bulan"]);
        $kategori[] = date('F', strtotime("$tahun-$bulan-01")); // nama bulan
        $nilai[] = (int) $stmt->fetch()['total'];
    }
}

echo json_encode([
    'kategori' => $kategori,
    'nilai' => $nilai
]);
