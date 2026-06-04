<?php
require_once '../config/database.php';

// Ambil lapangan dari database
$featuredFields = $pdo->query("SELECT * FROM fields WHERE status = 'tersedia' LIMIT 4")->fetchAll();

// Ambil pesan error/success dari session
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
  <title>Futsal Booking - Home</title>

  <script src="https://unpkg.com/feather-icons"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,300;0,400;0,700;1,100;1,300;1,400;1,700&display=swap"
    rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- CSS -->
  <link rel="stylesheet" href="../css/style.css" />
</head>

<body>

  <!-- ================= NAVBAR RESPONSIVE (SAMA PERSIS DENGAN HALAMAN KONTAK) ================= -->
  <header class="navbar">
    <div class="container nav-wrapper">
      <div class="logo">
        <a href="index.html"><img src="../assets/images/logo.png" alt="Logo OFB Indonesia" onerror="this.src='https://placehold.co/110x40?text=LOGO'"></a>
      </div>

      <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
        <span></span>
        <span></span>
        <span></span>
      </button>

      <nav class="nav-menu" id="navMenu">
        <a href="../user/index.php" data-page="home">Home</a>
        <a href="../user/tentangKami.php" data-page="about">About Us</a>
        <a href="../user/sewaLapangan.php" data-page="sewa">Sewa Lapangan</a>
        <a href="../user/kontak.php" data-page="contact">Contact Us</a>
        <!-- Mobile Auth Links - ADA DI DALAM MENU HAMBURGER (SAMA PERSIS KONTAK) -->
        <div class="nav-mobile-auth">
          <i class="fa-regular fa-user"></i>
          <a href="#" class="login-btn" data-bs-toggle="modal" data-bs-target="#modalAuth" data-modal-type="login">Masuk</a>
          <a href="#" class="register-btn" data-bs-toggle="modal" data-bs-target="#modalAuth" data-modal-type="register">Daftar</a>
          <i class="fa-solid fa-right-from-bracket logout-icon-mobile" id="logoutIconMobile" style="display: none;"></i>
        </div>
      </nav>

      <div class="nav-right">
        <i class="fa-regular fa-user"></i>
        <?php if (isLoggedIn()): ?>
          <span>Halo, <?php echo htmlspecialchars(getUserName()); ?></span>
          <?php if (isAdmin()): ?>
            <a href="../admin/index.php" class="admin-panel-btn">
              Admin Panel
            </a>
          <?php endif; ?>
          <a href="../proses/logout.php" id="logoutBtn" class="logout-icon" title="Logout">
            <i class="fa-solid fa-right-from-bracket"></i>
          </a>
        <?php else: ?>
          <a href="#" class="login-btn" data-bs-toggle="modal" data-bs-target="#modalAuth">Masuk</a>
          <a href="#" class="register-btn" data-bs-toggle="modal" data-bs-target="#modalAuth">Daftar</a>
          <i class="fa-solid fa-right-from-bracket logout-icon" id="logoutIcon" style="display: none;"></i>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="overlay"></div>
    <div class="hero-content container">
      <h1 class="animate-hero-text">
        Super Sport <br>
        Community <br>
        App
      </h1>
      <p class="animate-hero-text-delay">
        Platform booking lapangan futsal modern untuk
        mencari lawan sparring, booking venue,
        dan bermain bersama komunitas.
      </p>
    </div>
  </section>

  <!-- Venue -->
  <section class="venue-section">
    <div class="container venue-wrapper">
      <div class="venue-left">
        <div class="tabs">
          <button class="tab-btn active" data-tab="owner">PEMILIK LAPANGAN</button>
          <button class="tab-btn" data-tab="renter">PENYEWA</button>
        </div>
        <h2 class="scroll-animate" id="venue-title">
          Kelola venue lebih praktis dan menguntungkan.
        </h2>
        <p class="scroll-animate" id="venue-desc">
          Sistem booking lapangan modern dengan jadwal realtime,
          pembayaran otomatis, dan pengelolaan venue yang mudah.
        </p>
        <a href="sewaLapangan.html" class="read-more" id="readMoreBtn">
          Lihat Selengkapnya
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>
      <div class="venue-right">
        <div class="image-grid">
          <img
            src="https://asset.ayo.co.id/image/venue/167957812083964.image_cropper_68A0775E-98C4-4340-B779-32236A63F55F-5357-000001DC2532CC5F_large.jpg"
            alt="Venue 1" class="scroll-animate-img" loading="lazy">
          <img src="https://asset.ayo.co.id/image/venue/175075534720567.image_cropper_1750755307572.jpg_large.jpeg"
            alt="Venue 2" class="scroll-animate-img" loading="lazy">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTss-d6SgUkk6aZoTmdXekKgVoOIRd5OmqdSQ&s"
            alt="Venue 3" class="scroll-animate-img" loading="lazy">
          <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRgLcss7ZGwDTiLcEZQzWn6oyyrBt0BDh2QxQ&s"
            alt="Venue 4" class="scroll-animate-img" loading="lazy">
        </div>
      </div>
    </div>
  </section>

  <!-- Komunitas -->
  <section class="community-section">
    <div class="container community-wrapper">
      <div class="community-images">
        <img
          src="https://kitagaruda.id/_next/image?url=https%3A%2F%2Fkitagaruda.sgp1.cdn.digitaloceanspaces.com%2F01K35RHBRWRFEW9E1N25CJD241.jpg&w=2048&q=75"
          alt="Komunitas" class="community-img top scroll-animate-img" loading="lazy">
        <img
          src="https://storage.googleapis.com/data.ayo.co.id/photos/80075/91813833237-jadwal_laga_timnas_futsal_indonesia_vs_australia_1_november_2025.jpg"
          alt="Komunitas" class="community-img bottom scroll-animate-img" loading="lazy">
      </div>
      <div class="community-content">
        <span class="label scroll-animate">KOMUNITAS FUTSAL</span>
        <h2 class="scroll-animate">Kenapa Memilih Kami?</h2>
        <p class="scroll-animate">
          Platform terbaik untuk komunitas olahraga
          dan booking lapangan futsal di Indonesia.
        </p>
        <div class="features">
          <div class="feature scroll-animate">
            <h3>Booking Cepat</h3>
            <p>Pesan lapangan realtime hanya dalam hitungan detik.</p>
          </div>
          <div class="feature scroll-animate">
            <h3>Komunitas Aktif</h3>
            <p>Cari lawan tanding dan partner bermain dengan mudah.</p>
          </div>
          <div class="feature scroll-animate">
            <h3>Turnamen</h3>
            <p>Ikuti event dan kompetisi futsal setiap minggu.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Testimonial -->
  <section class="testimonial-section">
    <div class="container testimonial-wrapper">
      <div class="testimonial-left">
        <h2 class="scroll-animate">Apa kata pengguna?</h2>
      </div>
      <div class="testimonial-right">
        <div class="user">
          <img src="assets/images/testimonial.jpg" alt="User" onerror="this.src='https://randomuser.me/api/portraits/men/32.jpg'">
          <div>
            <h4>Rizky Ramadhan</h4>
            <span>Komunitas Futsal Jakarta</span>
          </div>
        </div>
        <p class="typing-text" id="typingTestimonial">
          "Website ini sangat membantu untuk booking lapangan,
          mencari lawan sparring, dan mengatur jadwal bermain."
        </p>
      </div>
    </div>
  </section>

  <!-- Footer (SAMA DENGAN HALAMAN KONTAK) -->
  <footer class="footer">
    <div class="container footer-wrapper">
      <div class="footer-col">
        <img src="../assets/images/logo.png" alt="Logo" class="footer-logo" onerror="this.src='https://placehold.co/100x40?text=LOGO'">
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
        <a href="kontak.html">Kontak</a>
        <a href="#">Support</a>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 FUTSAL BOOKING. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Pop Up Login & Daftar -->
  <div class="modal fade" id="modalAuth" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
    aria-labelledby="modalAuthLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
      <div class="modal-content modal-content-custom">
        <div class="modal-header-custom">
          <h5 class="modal-title-custom" id="dynamicModalTitle">Daftar</h5>
          <button type="button" class="btn-close-custom" data-bs-dismiss="modal" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body-custom">

          <!-- Form Daftar -->
          <div id="formRegister">
            <div class="input-group-custom">
              <label>Nama Lengkap</label>
              <input type="text" id="regName" placeholder="Masukkan nama lengkap" autocomplete="name">
              <span id="regNameError" class="error-text"></span>
            </div>
            <div class="input-group-custom">
              <label>Nomor Ponsel</label>
              <input type="tel" id="regPhone" placeholder="Contoh: 081234567890" autocomplete="tel">
              <span id="regPhoneError" class="error-text"></span>
            </div>
            <div class="input-group-custom">
              <label>Email <span class="required-star">* (wajib @)</span></label>
              <input type="email" id="regEmail" placeholder="email@example.com" autocomplete="email">
              <span id="emailError" class="error-text"></span>
            </div>
            <div class="input-group-custom">
              <label>Password Login</label>
              <input type="password" id="regPassword" placeholder="Buat password" autocomplete="new-password">
              <span id="regPasswordError" class="error-text"></span>
            </div>
            <button class="btn-primary-custom" id="btnRegisterAction">Daftar</button>
            <div class="divider"><span>atau</span></div>
            <button class="google-btn" id="googleRegisterBtn"><i class="fab fa-google"></i> Daftar dengan Google</button>
            <div class="switch-prompt text-center">
              Sudah punya akun? <span class="switch-link" id="switchToLoginLink">Masuk</span>
            </div>
          </div>

          <!-- Form Login -->
          <div id="formLogin" style="display: none;">
            <div class="input-group-custom">
              <label>Nomor Ponsel atau Email</label>
              <input type="text" id="loginIdentifier" placeholder="Email/No.HP" autocomplete="username">
              <span id="loginIdentifierError" class="error-text"></span>
            </div>
            <div class="input-group-custom">
              <label>Password</label>
              <input type="password" id="loginPassword" placeholder="Masukkan password" autocomplete="current-password">
              <span id="loginPasswordError" class="error-text"></span>
            </div>
            <button class="btn-primary-custom" id="btnLoginAction">Masuk</button>
            <div class="divider"><span>atau</span></div>
            <button class="google-btn" id="googleLoginBtn"><i class="fab fa-google"></i> Masuk dengan Google</button>
            <div class="switch-prompt text-center">
              Belum punya akun? <span class="switch-link" id="switchToRegisterLink">Daftar</span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>

  <script src="../js/script.js"></script>

  <script>
    document.getElementById('switchToRegister')?.addEventListener('click', (e) => {
      e.preventDefault();
      window.location.href = 'register.php';
    });
  </script>

  <?php if ($error): ?>
    <script>
      Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: '<?php echo addslashes($error); ?>',
        confirmButtonColor: '#b00020'
      });
    </script>
  <?php endif; ?>
  <?php if ($success): ?>
    <script>
      Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '<?php echo addslashes($success); ?>',
        confirmButtonColor: '#b00020'
      });
    </script>
  <?php endif; ?>

</body>

</html>