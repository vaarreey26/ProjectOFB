<?php
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $nomor_hp = $_POST['nomor_hp'] ?? '';
    $pesan = $_POST['pesan'] ?? '';
    
    if (empty($nama) || empty($email) || empty($pesan)) {
        $_SESSION['error'] = "Nama, Email, dan Pesan wajib diisi!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO messages (nama, email, nomor_hp, pesan) VALUES (?, ?, ?, ?)");
        $stmt->execute([$nama, $email, $nomor_hp, $pesan]);
        $_SESSION['success'] = "Pesan berhasil dikirim! Tim kami akan segera merespon.";
    }
    
    redirect('../user/kontak.php');
}
?>