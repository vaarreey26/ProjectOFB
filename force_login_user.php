<?php
session_start();
require_once 'config/database.php';

// Force login sebagai user
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute(['dava@gmail.com']);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    echo "<h2>Login paksa user berhasil!</h2>";
    echo "Session telah dibuat:<br><br>";

    echo "<pre>";
    print_r($_SESSION);
    echo "</pre>";

    echo "<br><a href='user/index.php'>Masuk ke halaman User</a>";

} else {
    echo "<h2 style='color:red'>User tidak ditemukan!</h2>";
}
?>