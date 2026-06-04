<?php
session_start();
require_once 'config/database.php';

// Force login sebagai admin
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(['admin@futsal.com']);
$admin = $stmt->fetch();

if ($admin) {
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['user_nama'] = $admin['nama'];
    $_SESSION['user_email'] = $admin['email'];
    $_SESSION['role'] = $admin['role'];
    
    echo "<h2>ogin paksa berhasil!</h2>";
    echo "Session telah diset:<br>";
    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";
    echo "<br><a href='admin/index.php'>Klik disini untuk ke Admin Panel</a>";
} else {
    echo "<h2 style='color:red'>Admin tidak ditemukan di database!</h2>";
}
?>