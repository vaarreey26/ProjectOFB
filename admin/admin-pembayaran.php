<?php
require_once '../config/database.php';

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);

if (!isLoggedIn() || !isAdmin()) {
    redirect('../user/index.php');
}

// Handle konfirmasi pembayaran
if (isset($_GET['confirm'])) {
    $id = $_GET['confirm'];
    
    try {
        $pdo->beginTransaction();
        
        // Update status booking
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'lunas' WHERE id = ?");
        $stmt->execute([$id]);
        
        // Update status payment
        $stmt = $pdo->prepare("UPDATE payments SET status = 'verified' WHERE booking_id = ?");
        $stmt->execute([$id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Pembayaran berhasil dikonfirmasi!";
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal konfirmasi pembayaran: " . $e->getMessage();
    }
    
    redirect('admin-pembayaran.php');
}

// Handle cancel booking
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'dibatalkan' WHERE id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("UPDATE payments SET status = 'rejected' WHERE booking_id = ?");
        $stmt->execute([$id]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Booking berhasil dibatalkan!";
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = "Gagal membatalkan booking!";
    }
    
    redirect('admin-pembayaran.php');
}

// Ambil semua booking yang pending
$stmt = $pdo->query("
    SELECT b.*, f.nama_lapangan, u.nama as customer_name, u.no_hp, p.jumlah_bayar, p.status as payment_status
    FROM bookings b
    JOIN fields f ON b.field_id = f.id
    JOIN users u ON b.user_id = u.id
    LEFT JOIN payments p ON b.id = p.booking_id
    WHERE b.status = 'pending'
    ORDER BY b.created_at DESC
");
$pendingBookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pembayaran - Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f0f2f5;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100%;
            background: white;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .sidebar-header {
            padding: 24px;
            border-bottom: 1px solid #eef2f6;
            text-align: center;
        }

        .sidebar-header img {
            width: 60px;
            margin-bottom: 12px;
        }

        .sidebar-header h3 {
            font-size: 18px;
            font-weight: 700;
        }

        .nav-menu {
            padding: 20px 16px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 14px;
            color: #555;
            text-decoration: none;
            transition: all 0.3s;
        }

        .nav-item i {
            width: 22px;
            font-size: 18px;
        }

        .nav-item:hover {
            background: #f0f2f5;
            color: #b00020;
        }

        .nav-item.active {
            background: linear-gradient(135deg, #b00020 0%, #8c0019 100%);
            color: white;
        }

        .logout-btn {
            margin-top: 40px;
            border-top: 1px solid #eef2f6;
            padding-top: 20px;
        }

        .main-content {
            margin-left: 280px;
            padding: 24px 32px;
        }

        .top-bar {
            margin-bottom: 32px;
        }

        .top-bar h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .btn-success {
            background: #10b981;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 8px;
        }
        
        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #eef2f6;
        }

        th {
            background: #f8fafc;
            font-weight: 600;
            color: #666;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            background: #fed7aa;
            color: #ea580c;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="../assets/images/logo.png" alt="Logo">
            <h3>Futsal Booking</h3>
            <p>Admin Panel</p>
        </div>
        <div class="nav-menu">
            <a href="index.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="admin-lapangan.php" class="nav-item"><i class="fas fa-futbol"></i> Kelola Lapangan</a>
            <a href="admin-booking.php" class="nav-item"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
            <a href="admin-pembayaran.php" class="nav-item active"><i class="fas fa-credit-card"></i> Kelola Pembayaran</a>
            <a href="admin-laporan.php" class="nav-item"><i class="fas fa-file-alt"></i> Laporan</a>
            <div class="logout-btn"><a href="../proses/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Kelola Pembayaran</h1>
            <p style="color:#666;">Daftar booking yang menunggu konfirmasi pembayaran</p>
        </div>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID Booking</th>
                        <th>Lapangan</th>
                        <th>Customer</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($pendingBookings)): ?>
                        <tr>
                            <td colspan="8" style="text-align:center;">Tidak ada pembayaran yang perlu dikonfirmasi</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($pendingBookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_lapangan']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                <td><?php echo substr($booking['jam_mulai'], 0, 5) . ' - ' . substr($booking['jam_selesai'], 0, 5); ?></td>
                                <td>Rp<?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge">Pending</span></td>
                                <td>
                                    <button class="btn-success" onclick="confirmPayment(<?php echo $booking['id']; ?>, '<?php echo addslashes($booking['customer_name']); ?>')"><i class="fas fa-check"></i> Konfirmasi</button>
                                    <button class="btn-danger" onclick="cancelBooking(<?php echo $booking['id']; ?>, '<?php echo addslashes($booking['customer_name']); ?>')"><i class="fas fa-times"></i> Batal</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmPayment(id, name) {
            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                html: `Konfirmasi pembayaran dari <strong>${name}</strong>?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Konfirmasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `admin-pembayaran.php?confirm=${id}`;
                }
            });
        }
        
        function cancelBooking(id, name) {
            Swal.fire({
                title: 'Batalkan Booking',
                html: `Batalkan booking dari <strong>${name}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `admin-pembayaran.php?cancel=${id}`;
                }
            });
        }

        <?php if ($success): ?>
            Swal.fire('Sukses', '<?php echo addslashes($success); ?>', 'success');
        <?php endif; ?>
        
        <?php if ($error): ?>
            Swal.fire('Error', '<?php echo addslashes($error); ?>', 'error');
        <?php endif; ?>
    </script>
</body>
</html>