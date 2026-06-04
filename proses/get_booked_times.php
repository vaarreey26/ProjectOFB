<?php
require_once '../config/database.php';

header('Content-Type: application/json');

$field_id = $_GET['field_id'] ?? 0;
$tanggal = $_GET['tanggal'] ?? date('Y-m-d');

$stmt = $pdo->prepare("SELECT jam_mulai FROM bookings WHERE field_id = ? AND tanggal = ? AND status != 'batal'");
$stmt->execute([$field_id, $tanggal]);
$booked = $stmt->fetchAll(PDO::FETCH_COLUMN);

echo json_encode($booked);
?>