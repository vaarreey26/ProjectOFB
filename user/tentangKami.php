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
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes" />

  <title>Tentang Kami - OFB Indonesia</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- ICON -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- CSS Khusus About -->
  <link rel="stylesheet" href="../css/about.css">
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


  <!-- ================= ABOUT HERO dengan Background Garis Animasi ================= -->
  <section class="about-hero">
    <canvas id="heroCanvas" class="hero-canvas"></canvas>
    <div class="hero-overlay"></div>
    <div class="container">
      <div class="about-hero-content">
        <h1>
          LEBIH DEKAT DENGAN
          <span>OFB Indonesia</span>
        </h1>
      </div>
    </div>
  </section>

  <!-- ================= ABOUT CONTENT ================= -->
  <section class="about-section">
    <div class="container">

      <!-- DROPDOWN NAVIGASI - Posisi di kiri pojok (hanya muncul di HP/Tablet) -->
      <div class="sidebar-dropdown">
        <div class="dropdown-btn" id="dropdownBtn">
          <i class="fa-solid fa-bars-staggered"></i> Navigasi Halaman
          <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="dropdown-content" id="dropdownContent">
          <a href="#tentang">Tentang Kami</a>
          <a href="#cerita">Cerita OFB</a>
          <a href="#bantuan">Hubungi Kami</a>
        </div>
      </div>

      <div class="about-wrapper">

        <!-- SIDEBAR - Desktop only -->
        <div class="about-sidebar">
          <div class="sidebar-card">
            <h3>Navigasi</h3>
            <a href="#tentang">Tentang Kami</a>
            <a href="#cerita">Cerita OFB</a>
            <a href="#bantuan">Hubungi Kami</a>
          </div>
        </div>

        <!-- CONTENT -->
        <div class="about-content">

          <!-- TENTANG -->
          <div class="about-box scroll-about" id="tentang">
            <h2>Tentang Kami</h2>
            <p>
              OFB Indonesia adalah perusahaan teknologi olahraga yang memiliki
              misi meningkatkan partisipasi olahraga di Indonesia.
              Kami menghadirkan platform digital yang memudahkan masyarakat
              menemukan lapangan, bermain bersama komunitas, hingga mengikuti
              berbagai event olahraga.
            </p>
            <p>
              Dengan inovasi teknologi dan semangat olahraga,
              OFB Indonesia ingin menciptakan pengalaman olahraga
              yang lebih mudah, menyenangkan, dan terhubung.
            </p>
          </div>

          <!-- STATISTICS -->
          <div class="stats-box" id="statsContainer">
            <div class="stat-item">
              <h3><span class="stat-number" data-target="1500">0</span>+</h3>
              <p>Lapangan tersedia</p>
            </div>
            <div class="stat-item">
              <h3><span class="stat-number" data-target="1117198">0</span>+</h3>
              <p>Pemain terdaftar</p>
            </div>
            <div class="stat-item">
              <h3><span class="stat-number" data-target="217989">0</span>+</h3>
              <p>Aktivitas Olahraga</p>
            </div>
            <div class="stat-item">
              <h3><span class="stat-number" data-target="3350">0</span>+</h3>
              <p>Tim terdaftar</p>
            </div>
          </div>

          <!-- CERITA -->
          <div class="story-box scroll-about" id="cerita">
            <h2>Cerita OFB</h2>
            <p>
              Berawal sebagai platform pencarian lawan sparring untuk tim sepak
              bola di Indonesia, OFB berkembang menjadi ekosistem olahraga
              digital yang mendukung berbagai aktivitas olahraga masyarakat.
            </p>
            <p>
              Kini OFB Indonesia menghadirkan fitur booking lapangan,
              open play, open sparring, komunitas olahraga,
              hingga kompetisi dan liga untuk para pecinta olahraga.
            </p>
            <p>
              Sejak tahun 2016, OFB terus berkomitmen membantu masyarakat
              Indonesia hidup lebih sehat dan aktif melalui teknologi.
            </p>
          </div>

          <!-- CONTACT -->
          <div class="contact-box scroll-about" id="bantuan">
            <div class="contact-image">
              <img src="assets/images/about-team.jpg" alt="Team OFB">
            </div>
            <div class="contact-content">
              <h2>Ada yang bisa dibantu?</h2>
              <p>
                Kami siap menjawab setiap pertanyaan mengenai
                kolaborasi maupun layanan OFB Indonesia.
                Jangan ragu untuk menghubungi kami.
              </p>
              <a href="#" class="contact-btn">
                Hubungi Kami Sekarang
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </div>

        </div>

      </div>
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

  <script src="../js/about.js"></script>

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

  <!-- Script animasi canvas garis -->
  <script>
    (function() {
      const canvas = document.getElementById('heroCanvas');
      if (!canvas) return;

      let ctx = canvas.getContext('2d');
      let width, height;
      let lines = [];
      let animationId = null;

      const LINE_COUNT = 30;
      const COLORS = ['#ff3333', '#ff5555', '#ff7777', '#ff9999', '#cc0000', '#ff1a1a'];

      class MovingLine {
        constructor(x, y, angle, length, speed, color, thickness) {
          this.x = x;
          this.y = y;
          this.angle = angle;
          this.length = length;
          this.speed = speed;
          this.color = color;
          this.thickness = thickness;
          this.progress = Math.random();
          this.direction = Math.random() > 0.5 ? 1 : -1;
        }

        update(deltaTime) {
          let move = this.speed * deltaTime * this.direction;
          this.progress += move;
          if (this.progress > 1) this.progress = 0;
          else if (this.progress < 0) this.progress = 1;
        }

        draw(ctx) {
          const dirX = Math.cos(this.angle);
          const dirY = Math.sin(this.angle);
          const offset = this.progress * this.length;
          const lineStartX = this.x - dirX * (this.length * 0.5) + dirX * offset;
          const lineStartY = this.y - dirY * (this.length * 0.5) + dirY * offset;
          const lineEndX = lineStartX + dirX * this.length;
          const lineEndY = lineStartY + dirY * this.length;

          ctx.beginPath();
          ctx.moveTo(lineStartX, lineStartY);
          ctx.lineTo(lineEndX, lineEndY);
          ctx.strokeStyle = this.color;
          ctx.lineWidth = this.thickness;
          ctx.shadowBlur = 3;
          ctx.shadowColor = 'rgba(255, 51, 51, 0.4)';
          ctx.stroke();
          ctx.shadowBlur = 0;
        }
      }

      function initLines() {
        lines = [];
        for (let i = 0; i < LINE_COUNT; i++) {
          lines.push(new MovingLine(
            Math.random() * width,
            Math.random() * height,
            Math.random() * Math.PI * 2,
            60 + Math.random() * 180,
            0.3 + Math.random() * 0.8,
            COLORS[Math.floor(Math.random() * COLORS.length)],
            1 + Math.random() * 2
          ));
        }
      }

      function resizeCanvas() {
        const heroSection = document.querySelector('.about-hero');
        if (heroSection) {
          width = heroSection.offsetWidth;
          height = heroSection.offsetHeight;
          canvas.width = width;
          canvas.height = height;
          canvas.style.width = width + 'px';
          canvas.style.height = height + 'px';
          initLines();
        }
      }

      let lastTime = 0;

      function animate(currentTime) {
        if (!canvas || !ctx) return;
        let delta = Math.min(0.033, (currentTime - lastTime) / 1000);
        if (delta <= 0) {
          lastTime = currentTime;
          animationId = requestAnimationFrame(animate);
          return;
        }
        lastTime = currentTime;
        ctx.clearRect(0, 0, width, height);
        for (let line of lines) line.update(delta);
        for (let line of lines) line.draw(ctx);
        animationId = requestAnimationFrame(animate);
      }

      window.addEventListener('resize', () => resizeCanvas());
      resizeCanvas();
      lastTime = performance.now();
      animationId = requestAnimationFrame(animate);
    })();
  </script>

</body>

</html>