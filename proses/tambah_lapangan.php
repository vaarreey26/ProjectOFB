<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$nama_lapangan = $_POST['nama_lapangan'] ?? '';
$lokasi = $_POST['lokasi'] ?? '';
$jenis_olahraga = $_POST['jenis_olahraga'] ?? '';
$harga_per_jam = $_POST['harga_per_jam'] ?? 0;
$status = $_POST['status'] ?? 'tersedia';
$deskripsi = $_POST['deskripsi'] ?? '';

if (empty($nama_lapangan) || empty($lokasi) || empty($jenis_olahraga) || $harga_per_jam <= 0) {
    echo json_encode(['success' => false, 'message' => 'Semua field wajib diisi!']);
    exit();
}

$stmt = $pdo->prepare("INSERT INTO fields (nama_lapangan, lokasi, jenis_olahraga, harga_per_jam, status, deskripsi) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->execute([$nama_lapangan, $lokasi, $jenis_olahraga, $harga_per_jam, $status, $deskripsi]);

echo json_encode(['success' => true, 'message' => 'Lapangan berhasil ditambahkan!']);
?>