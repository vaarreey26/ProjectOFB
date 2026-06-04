<?php
require_once '../config/database.php';

// DEBUG: Cek session di admin
error_log("=== ADMIN PAGE ===");
error_log("Session di admin: " . json_encode($_SESSION));

// Cek login dan role admin
if (!isset($_SESSION['user_id'])) {
    error_log("User tidak login, redirect ke user");
    $_SESSION['error'] = "Silakan login terlebih dahulu!";
    header("Location: ../user/index.php");
    exit();
}

if ($_SESSION['role'] != 'admin') {
    error_log("Bukan admin, role: " . ($_SESSION['role'] ?? 'null'));
    $_SESSION['error'] = "Anda tidak memiliki akses ke halaman admin!";
    header("Location: ../user/index.php");
    exit();
}

error_log("Akses admin GRANTED untuk user: " . $_SESSION['user_nama']);

// Statistik
$totalLapangan = $pdo->query("SELECT COUNT(*) FROM fields")->fetchColumn();
$totalBooking = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$bookingHariIni = $pdo->query("SELECT COUNT(*) FROM bookings WHERE tanggal = CURDATE()")->fetchColumn();
$totalPendapatan = $pdo->query("SELECT COALESCE(SUM(total_harga), 0) FROM bookings WHERE status = 'lunas'")->fetchColumn();

// Booking terbaru
$stmt = $pdo->query("
    SELECT b.*, f.nama_lapangan, u.nama as customer_name 
    FROM bookings b
    JOIN fields f ON b.field_id = f.id
    JOIN users u ON b.user_id = u.id
    ORDER BY b.created_at DESC LIMIT 10
");
$recentBookings = $stmt->fetchAll();

// ... lanjutkan ke HTML seperti biasa
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Futsal Booking</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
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

        /* Sidebar */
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

        .sidebar-header p {
            font-size: 12px;
            color: #666;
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

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 24px 32px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .top-bar h1 {
            font-size: 28px;
            font-weight: 700;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .stat-info h4 {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .stat-info .number {
            font-size: 32px;
            font-weight: 800;
            color: #1e293b;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, #b00020 0%, #8c0019 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        /* Table */
        .recent-section {
            background: white;
            border-radius: 24px;
            padding: 24px;
        }

        .recent-section h3 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eef2f6;
        }

        th {
            font-weight: 600;
            color: #666;
            font-size: 13px;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-paid {
            background: #d1fae5;
            color: #059669;
        }

        .status-pending {
            background: #fed7aa;
            color: #ea580c;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 12px;
            }

            th,
            td {
                padding: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <img src="../assets/images/logo.png" alt="Logo" onerror="this.src='https://placehold.co/60x60?text=OFB'">
            <h3>Futsal Booking</h3>
            <p>Admin Panel</p>
        </div>
        <div class="nav-menu">
            <a href="index.php" class="nav-item active"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="admin-lapangan.php" class="nav-item"><i class="fas fa-futbol"></i> Kelola Lapangan</a>
            <a href="admin-booking.php" class="nav-item"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
            <a href="admin-pembayaran.php" class="nav-item"><i class="fas fa-credit-card"></i> Kelola Pembayaran</a>
            <a href="admin-laporan.php" class="nav-item"><i class="fas fa-file-alt"></i> Laporan</a>
            <div class="logout-btn">
                <a href="../proses/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Dashboard</h1>
            <div class="user-info">
                <i class="fas fa-user-circle" style="font-size: 24px;"></i>
                <span><?php echo htmlspecialchars($_SESSION['user_nama']); ?></span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Lapangan</h4>
                    <div class="number"><?php echo $totalLapangan; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-futbol"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Booking</h4>
                    <div class="number"><?php echo $totalBooking; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Booking Hari Ini</h4>
                    <div class="number"><?php echo $bookingHariIni; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Pendapatan</h4>
                    <div class="number">Rp<?php echo number_format($totalPendapatan, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>

        <div class="recent-section">
            <h3><i class="fas fa-clock"></i> Booking Terbaru</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lapangan</th>
                        <th>Customer</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentBookings)): ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Belum ada booking</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recentBookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_lapangan']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                <td><?php echo substr($booking['jam_mulai'], 0, 5) . ' - ' . substr($booking['jam_selesai'], 0, 5); ?></td>
                                <td>Rp<?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge <?php echo $booking['status'] == 'lunas' ? 'status-paid' : 'status-pending'; ?>"><?php echo $booking['status'] == 'lunas' ? 'Lunas' : 'Pending'; ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        const sidebar = document.getElementById('sidebar');
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768) {
                if (e.target.closest('.nav-item') && !e.target.closest('.logout-btn')) {
                    sidebar.classList.remove('open');
                }
            }
        });
    </script>
</body>

</html>