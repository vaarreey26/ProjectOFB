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
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes"/>

  <title>Kontak Kami - OFB Indonesia</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- ICON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- CSS Khusus Kontak -->
  <link rel="stylesheet" href="../css/kontak.css">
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

  <!-- ================= HERO DENGAN CANVAS GARIS ANIMASI ================= -->
  <section class="contact-hero">
    <canvas id="heroCanvas" class="hero-canvas"></canvas>
    <div class="hero-overlay"></div>
    <div class="container">
      <div class="contact-hero-content">
        <h1>
          PESAN UNTUK <span>OFB INDONESIA</span>
        </h1>
      </div>
    </div>
  </section>

  <!-- ================= KONTAK FORM & INFORMASI ================= -->
  <section class="contact-wrapper">
    <div class="contact-left">
      <h2>Mau mengobrol langsung dengan tim OFB?</h2>
      <p>Terima kasih sudah mengunjungi website OFB. Apakah Kamu memiliki pertanyaan seputar platform OFB Indonesia?</p>
      <p>Sampaikan pertanyaan Anda disini. Tim kami akan membantu dan merespon pesan Anda secepat mungkin.</p>
    </div>
    <div class="contact-right">
      <form id="contactForm">
        <div class="input-box">
          <input type="text" id="nama" placeholder="Nama">
        </div>
        <div class="input-box">
          <input type="email" id="email" placeholder="Email">
        </div>
        <div class="input-box">
          <input type="text" id="nomorHp" placeholder="Nomor Hp">
        </div>
        <div class="input-box">
          <input type="text" id="domisili" placeholder="Domisili">
        </div>
        <div class="input-box">
          <textarea id="pesan" placeholder="Pesan"></textarea>
        </div>
        <button type="submit" class="btn-kirim">Kirim Pesan <i class="fa-solid fa-paper-plane"></i></button>
      </form>
    </div>
  </section>

  <!-- ================= FOOTER ================= -->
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

  <!-- JS Khusus Kontak -->
  <script src="../js/kontak.js"></script>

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