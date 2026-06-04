<?php
require_once '../config/database.php';

header('Content-Type: application/json');

if (!isLoggedIn() || !isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit();
}

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT * FROM fields WHERE id = ?");
$stmt->execute([$id]);
$field = $stmt->fetch();

if ($field) {
    echo json_encode(['success' => true, 'field' => $field]);
} else {
    echo json_encode(['success' => false, 'message' => 'Lapangan tidak ditemukan']);
}
?>