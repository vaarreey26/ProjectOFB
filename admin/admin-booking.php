<?php
require_once '../config/database.php';

$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);

if (!isLoggedIn() || !isAdmin()) {
    redirect('../user/index.php');
}

// Handle delete booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    try {
        $stmt = $pdo->prepare("UPDATE bookings SET status = 'dibatalkan' WHERE id = ?");
        $stmt->execute([$id]);
        
        // update status payment
        $stmt = $pdo->prepare("UPDATE payments SET status = 'rejected' WHERE booking_id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['success'] = "Booking berhasil dibatalkan!";
    } catch (Exception $e) {
        $_SESSION['error'] = "Gagal membatalkan booking: " . $e->getMessage();
    }
    
    redirect('admin-booking.php');
}

// Filter
$where = "1=1";
$params = [];

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where .= " AND b.status = ?";
    $params[] = $_GET['status'];
}
if (isset($_GET['tanggal']) && !empty($_GET['tanggal'])) {
    $where .= " AND b.tanggal = ?";
    $params[] = $_GET['tanggal'];
}

$sql = "SELECT b.*, f.nama_lapangan, u.nama as customer_name, u.no_hp 
        FROM bookings b
        JOIN fields f ON b.field_id = f.id
        JOIN users u ON b.user_id = u.id
        WHERE $where
        ORDER BY b.tanggal DESC, b.jam_mulai ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Booking - Admin Panel</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .top-bar h1 {
            font-size: 28px;
            font-weight: 700;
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

        .filter-group select,
        .filter-group input {
            padding: 10px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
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

        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            padding: 6px 12px;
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
        }

        .status-lunas {
            background: #d1fae5;
            color: #059669;
        }

        .status-pending {
            background: #fed7aa;
            color: #ea580c;
        }

        .status-dibatalkan {
            background: #fee2e2;
            color: #dc2626;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            table {
                font-size: 12px;
            }
            th, td {
                padding: 8px;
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
            <a href="admin-booking.php" class="nav-item active"><i class="fas fa-calendar-check"></i> Kelola Booking</a>
            <a href="admin-pembayaran.php" class="nav-item"><i class="fas fa-credit-card"></i> Kelola Pembayaran</a>
            <a href="admin-laporan.php" class="nav-item"><i class="fas fa-file-alt"></i> Laporan</a>
            <div class="logout-btn"><a href="../proses/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h1>Kelola Booking</h1>
        </div>

        <form method="GET" class="filter-bar">
            <div class="filter-group">
                <label>Status</label>
                <select name="status">
                    <option value="">Semua Status</option>
                    <option value="pending" <?php echo ($_GET['status'] ?? '') == 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="lunas" <?php echo ($_GET['status'] ?? '') == 'lunas' ? 'selected' : ''; ?>>Lunas</option>
                    <option value="dibatalkan" <?php echo ($_GET['status'] ?? '') == 'dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" value="<?php echo htmlspecialchars($_GET['tanggal'] ?? ''); ?>">
            </div>
            <button type="submit" class="btn-primary"><i class="fas fa-search"></i> Filter</button>
            <a href="admin-booking.php" class="btn-primary" style="background:#64748b; text-decoration:none;">Reset</a>
        </form>

        <div style="overflow-x: auto;">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Lapangan</th>
                        <th>Customer</th>
                        <th>No HP</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($bookings)): ?>
                        <tr>
                            <td colspan="9" style="text-align:center;">Tidak ada booking</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($bookings as $booking): ?>
                            <tr>
                                <td><?php echo $booking['id']; ?></td>
                                <td><?php echo htmlspecialchars($booking['nama_lapangan']); ?></td>
                                <td><?php echo htmlspecialchars($booking['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($booking['no_hp']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($booking['tanggal'])); ?></td>
                                <td><?php echo substr($booking['jam_mulai'], 0, 5) . ' - ' . substr($booking['jam_selesai'], 0, 5); ?></td>
                                <td>Rp<?php echo number_format($booking['total_harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <span class="status-badge status-<?php echo $booking['status']; ?>">
                                        <?php 
                                        if ($booking['status'] == 'lunas') echo 'Lunas';
                                        elseif ($booking['status'] == 'pending') echo 'Pending';
                                        else echo 'Dibatalkan';
                                        ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($booking['status'] == 'pending'): ?>
                                        <button class="btn-danger" onclick="confirmCancel(<?php echo $booking['id']; ?>)"><i class="fas fa-times"></i> Batal</button>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function confirmCancel(id) {
            Swal.fire({
                title: 'Batalkan Booking?',
                text: 'Booking yang dibatalkan tidak dapat dikembalikan!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `admin-booking.php?delete=${id}`;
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