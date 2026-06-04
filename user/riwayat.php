<?php
// Cek apakah session sudah aktif, jika belum baru mulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../config/database.php';

// Cek login user
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil riwayat booking user
$stmt = $pdo->prepare("
    SELECT b.*, f.nama_lapangan 
    FROM bookings b
    JOIN fields f ON b.field_id = f.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Booking - Futsal Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/riwayat.css">
    
    <!-- Pass data bookings ke JavaScript -->
    <script>
        window.bookingsData = <?php echo json_encode($bookings); ?>;
        window.isEmpty = <?php echo empty($bookings) ? 'true' : 'false'; ?>;
    </script>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-button">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        
        <div class="header">
            <h1><i class="fa-regular fa-clock"></i> Riwayat Booking Saya</h1>
        </div>
        
        <div id="bookingsContainer">
            <!-- Content akan diisi oleh JavaScript -->
        </div>
    </div>

    <!-- External JavaScript -->
    <script src="../js/riwayat.js"></script>
</body>
</html>