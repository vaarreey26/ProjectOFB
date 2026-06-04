<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../user/index.php');
}

$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date = $_GET['end_date'] ?? date('Y-m-t');

$sql = "
    SELECT b.*, f.nama_lapangan, u.nama as customer_name
    FROM bookings b
    JOIN fields f ON b.field_id = f.id
    JOIN users u ON b.user_id = u.id
    WHERE b.tanggal BETWEEN ? AND ?
    ORDER BY b.tanggal DESC, b.jam_mulai ASC
";
$stmt = $pdo->prepare($sql);
$stmt->execute([$start_date, $end_date]);
$bookings = $stmt->fetchAll();

// Statistik
$totalBooking = count($bookings);
$totalPendapatan = array_sum(array_column(array_filter($bookings, fn($b) => $b['status'] == 'lunas'), 'total_harga'));
$totalLunas = count(array_filter($bookings, fn($b) => $b['status'] == 'lunas'));
$totalPending = count(array_filter($bookings, fn($b) => $b['status'] == 'pending'));
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Admin Panel</title>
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

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-info h4 {
            font-size: 14px;
            color: #666;
            margin-bottom: 8px;
        }

        .stat-info .number {
            font-size: 28px;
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

        .filter-bar {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 24px;
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-group label {
            font-size: 12px;
            font-weight: 600;
            color: #666;
        }

        .filter-group input {
            padding: 10px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #b00020 0%, #8c0019 100%);
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-print {
            background: #1e293b;
        }

        table {
            width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
        }

        th,
        td {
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
        }

        .status-paid {
            background: #d1fae5;
            color: #059669;
        }

        .status-pending {
            background: #fed7aa;
            color: #ea580c;
        }

        @media print {

            .sidebar,
            .filter-bar,
            .btn-print,
            .logout-btn {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 0;
            }

            body {
                background: white;
            }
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
            <a href="admin-pembayaran.php" class="nav-item"><i class="fas fa-credit-card"></i> Kelola Pembayaran</a>
            <a href="admin-laporan.php" class="nav-item active"><i class="fas fa-file-alt"></i> Laporan</a>
            <div class="logout-btn"><a href="../proses/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
        </div>
    </div>

    <div class="main-content" id="printArea">
        <div class="top-bar">
            <h1>Laporan Transaksi</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Booking</h4>
                    <div class="number"><?php echo $totalBooking; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Total Pendapatan</h4>
                    <div class="number">Rp<?php echo number_format($totalPendapatan, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-money-bill-wave"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Lunas</h4>
                    <div class="number"><?php echo $totalLunas; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <h4>Pending</h4>
                    <div class="number"><?php echo $totalPending; ?></div>
                </div>
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
            </div>
        </div>

        <form method="GET" class="filter-bar">
            <div class="filter-group">
                <label>Dari Tanggal</label>
                <input type="date" name="start_date" value="<?php echo $start_date; ?>">
            </div>
            <div class="filter-group">
                <label>Sampai Tanggal</label>
                <input type="date" name="end_date" value="<?php echo $end_date; ?>">
            </div>
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Tampilkan</button>
            <button type="button" class="btn-primary btn-print" onclick="window.print()"><i class="fas fa-print"></i> Cetak</button>
        </form>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Lapangan</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="7" style="text-align:center;">Tidak ada data</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                <td><?php echo substr($booking['jam_mulai'], 0, 5) . ' - ' . substr($booking['jam_selesai'], 0, 5); ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_lapangan']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td>Rp<?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="status-badge status-<?php echo $booking['status']; ?>"><?php echo ucfirst($booking['status']); ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>