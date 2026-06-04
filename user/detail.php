<?php
require_once '../config/database.php';

// Ambil ID lapangan dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data lapangan dari database
$stmt = $pdo->prepare("SELECT * FROM fields WHERE id = ?");
$stmt->execute([$id]);
$field = $stmt->fetch();

// Jika lapangan tidak ditemukan, redirect ke halaman sewa
if (!$field) {
    header("Location: sewaLapangan.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover" />
  <title><?php echo htmlspecialchars($field['nama_lapangan']); ?> - OFB Indonesia</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
  <link rel="stylesheet" href="../css/detail.css" />
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  <!-- Pass data dari PHP ke JavaScript -->
  <script>
    window.fieldData = {
      id: <?php echo $field['id']; ?>,
      name: '<?php echo addslashes($field['nama_lapangan']); ?>',
      harga: <?php echo $field['harga_per_jam']; ?>,
      gambar: '<?php echo addslashes($field['gambar']); ?>',
      jenis_olahraga: '<?php echo addslashes($field['jenis_olahraga']); ?>',
      lokasi: '<?php echo addslashes($field['lokasi']); ?>',
      deskripsi: '<?php echo addslashes($field['deskripsi']); ?>'
    };
  </script>
</head>

<body>

  <div class="back-button">
    <a href="sewaLapangan.php">
      <i class="fa-solid fa-arrow-left"></i>
    </a>
  </div>

  <!-- Hero Slider -->
  <section class="hero">
    <div class="slider">
      <div class="slides">
        <?php 
        $gambarPath = '../assets/images/lapangan/' . $field['gambar'];
        $gambar = (!empty($field['gambar']) && file_exists($gambarPath)) ? $gambarPath : 'https://placehold.co/800x400/b00020/white?text=' . urlencode($field['nama_lapangan']);
        ?>
        <img src="<?php echo $gambar; ?>" class="slide active" alt="<?php echo htmlspecialchars($field['nama_lapangan']); ?>">
        <img src="<?php echo $gambar; ?>" class="slide" alt="<?php echo htmlspecialchars($field['nama_lapangan']); ?>">
        <img src="<?php echo $gambar; ?>" class="slide" alt="<?php echo htmlspecialchars($field['nama_lapangan']); ?>">
      </div>
      <button class="prev"><i class="fa-solid fa-chevron-left"></i></button>
      <button class="next"><i class="fa-solid fa-chevron-right"></i></button>
    </div>
  </section>

  <!-- Detail Container -->
  <section class="detail-container">
    <div class="detail-left">
      <h1><?php echo htmlspecialchars($field['nama_lapangan']); ?></h1>
      <div class="rating-badge">
        <i class="fa-solid fa-star" style="color: #FFB800;"></i>
        <span>4.9</span>
        <span class="dot">•</span>
        <i class="fa-solid fa-location-dot"></i>
        <span><?php echo htmlspecialchars($field['lokasi']); ?></span>
      </div>
      <div class="tag"><i class="fa-regular fa-futbol"></i> <?php echo htmlspecialchars($field['jenis_olahraga']); ?> Indoor</div>
      <h3>Deskripsi</h3>
      <p><?php echo nl2br(htmlspecialchars($field['deskripsi'] ?: 'Lapangan futsal berkualitas dengan fasilitas lengkap.')); ?></p>
      <h3>Aturan Venue</h3>
      <ul class="rules">
        <li><i class="fa-regular fa-circle-check"></i> Dilarang merokok di area lapangan</li>
        <li><i class="fa-regular fa-clock"></i> Datang tepat waktu</li>
        <li><i class="fa-solid fa-broom"></i> Jaga kebersihan lapangan</li>
      </ul>
      <h3>Fasilitas</h3>
      <div class="facilities">
        <div class="facility"><i class="fa-solid fa-car"></i> Parkir</div>
        <div class="facility"><i class="fa-solid fa-restroom"></i> Toilet</div>
        <div class="facility"><i class="fa-solid fa-shirt"></i> Ruang Ganti</div>
        <div class="facility"><i class="fa-solid fa-mosque"></i> Musholla</div>
      </div>
    </div>
    <div class="detail-right">
      <div class="price-card">
        <p>Mulai dari</p>
        <h2>Rp<?php echo number_format($field['harga_per_jam'], 0, ',', '.'); ?></h2>
        <span>/ jam</span>
        <button id="cekBtn">Cek Ketersediaan <i class="fa-regular fa-calendar-check"></i></button>
      </div>
    </div>
  </section>

  <!-- Schedule Section -->
  <section class="schedule-section" id="schedule">
    <div class="section-header">
      <h2><i class="fa-regular fa-calendar-check"></i> Pilih Jadwal</h2>
      <span class="sub"><?php echo htmlspecialchars($field['nama_lapangan']); ?></span>
    </div>

    <!-- Date Container -->
    <div class="date-container" id="dateContainer"></div>

    <!-- Field Card -->
    <div class="field-card">
      <div class="field-slider">
        <img src="<?php echo $gambar; ?>" class="field-slide active" alt="lapangan">
      </div>
      <div class="field-info">
        <h3><?php echo htmlspecialchars($field['nama_lapangan']); ?></h3>
        <p><?php echo htmlspecialchars($field['jenis_olahraga']); ?> • <?php echo htmlspecialchars($field['lokasi']); ?></p>
        <div class="info-items-row">
          <div class="info-item"><i class="fa-solid fa-futbol"></i> <?php echo htmlspecialchars($field['jenis_olahraga']); ?></div>
          <div class="info-item"><i class="fa-solid fa-house"></i> Indoor</div>
          <div class="info-item"><i class="fa-solid fa-layer-group"></i> Premium</div>
        </div>
        <button class="toggle-schedule" id="toggleScheduleBtn">
          <span id="toggleText">Jadwal Tersedia</span>
          <i class="fa-solid fa-angle-down" id="toggleIcon"></i>
        </button>
      </div>
    </div>

    <!-- Time Slots -->
    <div class="times" id="times"></div>
  </section>

  <!-- Review Section -->
  <section class="review-section">
    <div class="section-header">
      <h2><i class="fa-regular fa-star"></i> Ulasan</h2>
      <div class="rating-summary">
        <span class="big-rating">4.9</span>
        <div class="stars-inline">
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
          <i class="fa-solid fa-star"></i><i class="fa-solid fa-star-half-alt"></i>
        </div>
        <span class="review-count">177 rating • 24 ulasan</span>
      </div>
    </div>
    <div class="stats-row">
      <div class="stat-card"><span>Kebersihan</span><strong>4.68</strong></div>
      <div class="stat-card"><span>Kondisi Lapangan</span><strong>4.66</strong></div>
      <div class="stat-card"><span>Komunikasi</span><strong>4.78</strong></div>
    </div>
    <div class="review-container">
      <div class="review-card">
        <div class="review-top">
          <div><i class="fa-regular fa-circle-user"></i> <strong>Arif Febriansyah</strong></div>
          <div class="stars"><i class="fa-solid fa-star"></i> 4.5</div>
        </div>
        <p>Lapangan bagus, pencahayaan cukup terang, dan staf ramah.</p>
        <small class="review-date">04 Mei 2026</small>
      </div>
      <div class="review-card">
        <div class="review-top">
          <div><i class="fa-regular fa-circle-user"></i> <strong>Dava Anugrah</strong></div>
          <div class="stars"><i class="fa-solid fa-star"></i> 5.0</div>
        </div>
        <p>Lapangan bersih, fasilitas lengkap, dan harga terjangkau.</p>
        <small class="review-date">28 April 2026</small>
      </div>
      <div class="review-card">
        <div class="review-top">
          <div><i class="fa-regular fa-circle-user"></i> <strong>Rizki Fadilah</strong></div>
          <div class="stars"><i class="fa-solid fa-star"></i> 4.8</div>
        </div>
        <p>Vinyl premium terasa nyaman, recommended buat futsal indoor.</p>
        <small class="review-date">20 Mei 2026</small>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container footer-wrapper">
      <div class="footer-col">
        <img src="../assets/images/logo.png" alt="Logo" class="footer-logo">
        <p>Osing Futsal Banyuwangi</p>
        <p>Jawa Timur, Indonesia</p>
        <div class="socials">
          <i class="fab fa-instagram"></i>
          <i class="fab fa-facebook-f"></i>
          <i class="fab fa-twitter"></i>
          <i class="fab fa-youtube"></i>
        </div>
      </div>
      <div class="footer-col">
        <h3>Perusahaan</h3>
        <a href="#">Tentang</a>
        <a href="#">Kebijakan</a>
        <a href="#">Syarat & Ketentuan</a>
      </div>
      <div class="footer-col">
        <h3>Ekosistem</h3>
        <a href="#">Main Bareng</a>
        <a href="#">Direktori Tim</a>
        <a href="#">Direktori Venue</a>
      </div>
      <div class="footer-col">
        <h3>Hubungi Kami</h3>
        <a href="#">Kontak</a>
        <a href="#">Support</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 FUTSAL BOOKING. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Booking Sheet -->
  <div class="booking-overlay" id="bookingOverlay"></div>
  <div class="booking-sheet" id="bookingSheet">
    <div class="sheet-header">
      <h2>JADWAL DIPILIH</h2>
      <button id="closeSheet">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <div class="selected-list" id="selectedList"></div>
    <div class="sheet-footer">
      <button class="next-btn" id="nextPaymentBtn">Selanjutnya</button>
    </div>
  </div>
<script>
window.fieldData = {
    id: <?php echo (int)$field['id']; ?>,
    name: <?php echo json_encode($field['nama_lapangan']); ?>,
    harga: <?php echo (int)$field['harga_per_jam']; ?>
};
</script>
  <!-- External JavaScript -->
  <script src="../js/sewa.js"></script>
</body>
</html>