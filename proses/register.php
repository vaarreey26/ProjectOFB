<?php
session_start();
require_once '../config/database.php';

header('Content-Type: application/json');

$nama     = $_POST['nama'] ?? '';
$no_hp    = $_POST['no_hp'] ?? '';
$email    = $_POST['email'] ?? '';
$password = md5($_POST['password'] ?? '');

$check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$check->execute([$email]);

if ($check->rowCount() > 0) {
    echo json_encode([
        'status' => false,
        'message' => 'Email sudah terdaftar'
    ]);
    exit;
}

$stmt = $pdo->prepare("
INSERT INTO users (nama, no_hp, email, password, role)
VALUES (?, ?, ?, ?, 'user')
");

$stmt->execute([
    $nama,
    $no_hp,
    $email,
    $password
]);

$_SESSION['success'] = 'Registrasi berhasil';

echo json_encode([
    'status' => true,
    'message' => 'Registrasi berhasil'
]);