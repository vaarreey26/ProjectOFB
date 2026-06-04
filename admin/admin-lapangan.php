<?php
require_once '../config/database.php';

// Cek login admin
if (!isLoggedIn() || !isAdmin()) {
    header("Location: ../user/index.php");
    exit();
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $pdo->prepare("SELECT gambar FROM fields WHERE id = ?");
    $stmt->execute([$id]);
    $field = $stmt->fetch();

    if ($field && $field['gambar'] && file_exists("../assets/images/lapangan/" . $field['gambar'])) {
        unlink("../assets/images/lapangan/" . $field['gambar']); // Hapus file gambar
    }

    $stmt = $pdo->prepare("DELETE FROM fields WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success'] = "Lapangan berhasil dihapus!";
    header("Location: admin-lapangan.php");
    exit();
}

// Handle Tambah Lapangan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'tambah') {
    $nama_lapangan = $_POST['nama_lapangan'];
    $lokasi = $_POST['lokasi'];
    $jenis_olahraga = $_POST['jenis_olahraga'];
    $harga_per_jam = $_POST['harga_per_jam'];
    $status = $_POST['status'];
    $deskripsi = $_POST['deskripsi'];

    // Proses upload gambar
    $gambar_name = null;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/images/lapangan/";

        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $gambar_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $gambar_name;

        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (in_array($_FILES['gambar']['type'], $allowed_types)) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
        }
    }

    $stmt = $pdo->prepare("INSERT INTO fields (nama_lapangan, lokasi, jenis_olahraga, harga_per_jam, status, deskripsi, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nama_lapangan, $lokasi, $jenis_olahraga, $harga_per_jam, $status, $deskripsi, $gambar_name]);

    $_SESSION['success'] = "Lapangan berhasil ditambahkan!";
    header("Location: admin-lapangan.php");
    exit();
}

// Handle Edit Lapangan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = $_POST['id'];
    $nama_lapangan = $_POST['nama_lapangan'];
    $lokasi = $_POST['lokasi'];
    $jenis_olahraga = $_POST['jenis_olahraga'];
    $harga_per_jam = $_POST['harga_per_jam'];
    $status = $_POST['status'];
    $deskripsi = $_POST['deskripsi'];

    // Ambil gambar lama
    $stmt = $pdo->prepare("SELECT gambar FROM fields WHERE id = ?");
    $stmt->execute([$id]);
    $old_data = $stmt->fetch();
    $gambar_name = $old_data['gambar'];

    // Proses upload gambar baru
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/images/lapangan/";
        $file_extension = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $new_gambar_name = time() . '_' . uniqid() . '.' . $file_extension;
        $target_file = $target_dir . $new_gambar_name;

        $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (in_array($_FILES['gambar']['type'], $allowed_types)) {
            move_uploaded_file($_FILES['gambar']['tmp_name'], $target_file);
            $gambar_name = $new_gambar_name;

            // Hapus gambar lama
            if ($old_data['gambar'] && file_exists($target_dir . $old_data['gambar'])) {
                unlink($target_dir . $old_data['gambar']);
            }
        }
    }

    $stmt = $pdo->prepare("UPDATE fields SET nama_lapangan = ?, lokasi = ?, jenis_olahraga = ?, harga_per_jam = ?, status = ?, deskripsi = ?, gambar = ? WHERE id = ?");
    $stmt->execute([$nama_lapangan, $lokasi, $jenis_olahraga, $harga_per_jam, $status, $deskripsi, $gambar_name, $id]);

    $_SESSION['success'] = "Lapangan berhasil diupdate!";
    header("Location: admin-lapangan.php");
    exit();
}

// Ambil semua lapangan
$fields = $pdo->query("SELECT * FROM fields ORDER BY id DESC")->fetchAll();

// Ambil pesan error/success
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Lapangan - Admin Panel</title>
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

        .btn-primary {
            background: linear-gradient(135deg, #b00020 0%, #8c0019 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-warning {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
        }

        .fields-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }

        .field-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .field-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .field-image {
            height: 180px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            overflow: hidden;
        }

        .field-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .field-info {
            padding: 20px;
        }

        .field-info h3 {
            margin-bottom: 8px;
            font-size: 18px;
        }

        .field-price {
            font-weight: 700;
            color: #b00020;
            font-size: 20px;
            margin: 12px 0;
        }

        .field-actions {
            display: flex;
            gap: 12px;
            margin-top: 15px;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-tersedia {
            background: #d1fae5;
            color: #059669;
        }

        .status-maintenance {
            background: #fed7aa;
            color: #ea580c;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            border-radius: 24px;
            padding: 32px;
            width: 90%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-content h2 {
            margin-bottom: 24px;
        }

        .modal-content input,
        .modal-content select,
        .modal-content textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 16px;
            font-family: 'Inter', sans-serif;
        }

        .modal-content input[type="file"] {
            padding: 10px;
            background: #f8fafc;
        }

        .preview-image {
            margin-top: 10px;
            margin-bottom: 16px;
            text-align: center;
        }

        .preview-image img {
            max-width: 100%;
            max-height: 150px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .modal-buttons {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 20px;
        }

        .empty-state i {
            font-size: 64px;
            color: #ccc;
            margin-bottom: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .fields-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <img src="../assets/images/logo.png" alt="Logo" onerror="this.src='https://placehold.co/60x60?text=OFB'">
            <h3>Futsal Booking</h3>
            <p>Admin Panel</p>
        </div>
        <div class="nav-menu">
            <a href="index.php" class="nav-item"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a href="admin-lapangan.php" class="nav-item active"><i class="fas fa-futbol"></i> Kelola Lapangan</a>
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
            <h1>Kelola Lapangan</h1>
            <button class="btn-primary" id="tambahLapanganBtn"><i class="fas fa-plus"></i> Tambah Lapangan</button>
        </div>

        <div class="fields-grid">
            <?php if (empty($fields)): ?>
                <div class="empty-state" style="grid-column: 1/-1;">
                    <i class="fas fa-futbol"></i>
                    <h3>Belum Ada Lapangan</h3>
                    <p>Klik tombol "Tambah Lapangan" untuk menambahkan lapangan baru.</p>
                </div>
            <?php else: ?>
                <?php foreach ($fields as $field): ?>
                    <div class="field-card">
                        <div class="field-image">
                            <?php if ($field['gambar'] && file_exists("../assets/images/lapangan/" . $field['gambar'])): ?>
                                <img src="../assets/images/lapangan/<?php echo $field['gambar']; ?>" alt="<?php echo htmlspecialchars($field['nama_lapangan']); ?>">
                            <?php else: ?>
                                <i class="fas fa-futbol"></i>
                            <?php endif; ?>
                        </div>
                        <div class="field-info">
                            <h3><?php echo htmlspecialchars($field['nama_lapangan']); ?></h3>
                            <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($field['lokasi']); ?></p>
                            <p><i class="fas fa-tag"></i> <?php echo htmlspecialchars($field['jenis_olahraga']); ?></p>
                            <div class="field-price">Rp<?php echo number_format($field['harga_per_jam'], 0, ',', '.'); ?> / jam</div>
                            <p style="font-size:13px; color:#666;"><?php echo htmlspecialchars(substr($field['deskripsi'] ?? '', 0, 100)); ?></p>
                            <div class="field-actions">
                                <button class="btn-warning" onclick="editField(<?php echo $field['id']; ?>)"><i class="fas fa-edit"></i> Edit</button>
                                <button class="btn-danger" onclick="confirmDelete(<?php echo $field['id']; ?>, '<?php echo addslashes($field['nama_lapangan']); ?>')"><i class="fas fa-trash"></i> Hapus</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Tambah/Edit -->
    <div class="modal" id="fieldModal">
        <div class="modal-content">
            <h2 id="modalTitle">Tambah Lapangan</h2>
            <form method="POST" id="fieldForm" enctype="multipart/form-data">
                <input type="hidden" name="action" id="formAction" value="tambah">
                <input type="hidden" name="id" id="fieldId">

                <input type="text" name="nama_lapangan" id="fieldName" placeholder="Nama Lapangan" required>
                <input type="text" name="lokasi" id="fieldLocation" placeholder="Lokasi" required>
                <select name="jenis_olahraga" id="fieldSport" required>
                    <option value="">Pilih Olahraga</option>
                    <option value="Futsal">Futsal</option>
                    <option value="Padel">Padel</option>
                    <option value="Badminton">Badminton</option>
                    <option value="Basket">Basket</option>
                </select>
                <input type="number" name="harga_per_jam" id="fieldPrice" placeholder="Harga per jam" required>
                <select name="status" id="fieldStatus">
                    <option value="tersedia">Tersedia</option>
                    <option value="maintenance">Maintenance</option>
                </select>
                <textarea name="deskripsi" id="fieldDescription" rows="3" placeholder="Deskripsi"></textarea>

                <!-- Upload Gambar -->
                <label style="font-weight:600; margin-bottom:8px; display:block;">Gambar Lapangan</label>
                <input type="file" name="gambar" id="fieldImage" accept="image/jpeg,image/png,image/jpg,image/gif">
                <div class="preview-image" id="imagePreview"></div>
                <small style="color:#666;">Format: JPG, PNG, GIF. Maksimal 2MB.</small>

                <div class="modal-buttons">
                    <button type="button" class="btn-danger" id="closeModalBtn" style="background:#e2e8f0; color:#333;">Batal</button>
                    <button type="submit" class="btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('fieldModal');
        const fieldForm = document.getElementById('fieldForm');

        document.getElementById('fieldImage')?.addEventListener('change', function(e) {
            const preview = document.getElementById('imagePreview');
            preview.innerHTML = '';
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = document.createElement('img');
                    img.src = event.target.result;
                    img.style.maxWidth = '100%';
                    img.style.maxHeight = '150px';
                    img.style.borderRadius = '12px';
                    preview.appendChild(img);
                };
                reader.readAsDataURL(e.target.files[0]);
            }
        });

        function openModal() {
            modal.style.display = 'flex';
        }

        function closeModal() {
            modal.style.display = 'none';
            fieldForm.reset();
            document.getElementById('fieldId').value = '';
            document.getElementById('formAction').value = 'tambah';
            document.getElementById('modalTitle').textContent = 'Tambah Lapangan';
            document.getElementById('imagePreview').innerHTML = '';
        }

        function editField(id) {
            fetch(`../proses/get_lapangan.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('modalTitle').textContent = 'Edit Lapangan';
                        document.getElementById('formAction').value = 'edit';
                        document.getElementById('fieldId').value = data.field.id;
                        document.getElementById('fieldName').value = data.field.nama_lapangan;
                        document.getElementById('fieldLocation').value = data.field.lokasi;
                        document.getElementById('fieldSport').value = data.field.jenis_olahraga;
                        document.getElementById('fieldPrice').value = data.field.harga_per_jam;
                        document.getElementById('fieldStatus').value = data.field.status;
                        document.getElementById('fieldDescription').value = data.field.deskripsi;

                        if (data.field.gambar) {
                            const preview = document.getElementById('imagePreview');
                            preview.innerHTML = `<img src="../assets/images/lapangan/${data.field.gambar}" style="max-width:100%; max-height:150px; border-radius:12px;">`;
                        }
                        openModal();
                    }
                });
        }

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Lapangan?',
                html: `Yakin ingin menghapus <strong>${name}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = `admin-lapangan.php?delete=${id}`;
            });
        }

        document.getElementById('tambahLapanganBtn').onclick = () => {
            fieldForm.reset();
            document.getElementById('fieldId').value = '';
            document.getElementById('formAction').value = 'tambah';
            document.getElementById('modalTitle').textContent = 'Tambah Lapangan';
            document.getElementById('imagePreview').innerHTML = '';
            openModal();
        };

        document.getElementById('closeModalBtn').onclick = closeModal;

        fieldForm.onsubmit = (e) => {
            e.preventDefault();
            const formData = new FormData(fieldForm);
            fetch('admin-lapangan.php', {
                    method: 'POST',
                    body: formData
                })
                .then(() => {
                    Swal.fire('Sukses', 'Lapangan berhasil disimpan!', 'success').then(() => location.reload());
                })
                .catch(() => Swal.fire('Error', 'Terjadi kesalahan!', 'error'));
        };

        window.onclick = (e) => {
            if (e.target === modal) closeModal();
        };

        <?php if ($success): ?>
            Swal.fire('Sukses', '<?php echo addslashes($success); ?>', 'success');
        <?php endif; ?>
    </script>
</body>

</html>