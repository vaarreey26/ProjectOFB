<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

$identifier = $_POST['identifier'] ?? '';
$password   = md5($_POST['password'] ?? '');

$stmt = $pdo->prepare("
    SELECT * FROM users 
    WHERE (email = ? OR no_hp = ?) 
    AND password = ?
");

$stmt->execute([$identifier, $identifier, $password]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nama'] = $user['nama'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['role'] = $user['role'];

    echo json_encode([
        'status' => true,
        'message' => 'Login berhasil'
    ]);
} else {
    echo json_encode([
        'status' => false,
        'message' => 'Email / No HP / Password salah'
    ]);
}