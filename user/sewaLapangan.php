<?php
require_once '../config/database.php';

// Ambil lapangan dari database
$featuredFields = $pdo->query("SELECT * FROM fields WHERE status = 'tersedia' LIMIT 4")->fetchAll();

// Ambil pesan error/success dari session
$error = $_SESSION['error'] ?? null;
$success = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);

// Ambil semua lapangan dari database
$fields = $pdo->query("SELECT * FROM fields WHERE status = 'tersedia' ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>Sewa Lapangan - OFB Indonesia</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../css/sewa.css">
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

    <!-- ================= HERO dengan Background Garis Animasi ================= -->
    <section class="sewa-hero">
        <canvas id="heroCanvas" class="hero-canvas"></canvas>
        <div class="hero-overlay"></div>
        <div class="container">
            <div class="sewa-hero-content">
                <h1>
                    SEWA LAPANGAN
                    <span>MUDAH & CEPAT</span>
                </h1>
            </div>
        </div>
    </section>

    <main class="sewa-content">
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-group">
                <i class="fas fa-search"></i>
                <input type="text" class="filter-input" id="searchInput" placeholder="Cari nama venue">
            </div>
            <div class="filter-group">
                <i class="fas fa-map-marker-alt"></i>
                <select class="filter-select" id="citySelect">
                    <option value="">Pilih Kota</option>
                    <option value="banjarmasin">Kota Banjarmasin</option>
                    <option value="depok">Kota Depok</option>
                    <option value="jakarta">Jakarta</option>
                    <option value="surabaya">Surabaya</option>
                    <option value="tangerang">Kota Tangerang</option>
                    <option value="denpasar">Kota Denpasar</option>
                    <option value="bandung">Kota Bandung</option>
                </select>
            </div>
            <div class="filter-group">
                <i class="fas fa-futbol"></i>
                <select class="filter-select" id="sportSelect">
                    <option value="">Pilih Cabang Olahraga</option>
                    <option value="futsal">Futsal</option>
                    <option value="padel">Padel</option>
                    <option value="badminton">Badminton</option>
                    <option value="basket">Basket</option>
                </select>
            </div>
            <button class="search-btn" id="searchBtn"><i class="fas fa-search"></i> Cari venue</button>
        </div>

        <!-- Result Header -->
        <div class="result-header">
            <p class="venue-count">Menampilkan <strong id="venueCount">0</strong> venue tersedia</p>
            <div class="sort-wrapper">
                <span>Urutkan berdasarkan :</span>
                <div class="sort-dropdown">
                    <select class="sort-select" id="sortSelect">
                        <option value="popular">Popularitas</option>
                        <option value="rating">Rating Tertinggi</option>
                        <option value="price_asc">Harga Terendah</option>
                        <option value="price_desc">Harga Tertinggi</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Venue Grid -->
        <div class="venue-grid" id="venueGrid">
            <?php
            // Ambil data dari database di awal file (sudah Anda lakukan)
            // $fields = $pdo->query("SELECT * FROM fields WHERE status = 'tersedia' ORDER BY id DESC")->fetchAll();

            if (empty($fields)): ?>
                <div style="text-align:center; padding:40px; width:100%;">Belum ada lapangan tersedia</div>
            <?php else: ?>
                <?php foreach ($fields as $field): ?>
                    <div class="venue-card"
                        data-name="<?php echo strtolower(htmlspecialchars($field['nama_lapangan'])); ?>"
                        data-location="<?php echo strtolower(htmlspecialchars($field['lokasi'])); ?>"
                        data-sport="<?php echo strtolower(htmlspecialchars($field['jenis_olahraga'])); ?>"
                        data-rating="4.5"
                        data-price="<?php echo $field['harga_per_jam']; ?>"
                        data-popular="80">
                        <div class="card-image">
                            <img src="../assets/images/lapangan/<?php echo $field['gambar'] ?: 'default-lapangan.jpg'; ?>"
                                alt="<?php echo htmlspecialchars($field['nama_lapangan']); ?>"
                                onerror="this.src='https://placehold.co/400x200/2563eb/ffffff?text=Lapangan'">
                        </div>
                        <div class="card-content">
                            <div class="venue-title">
                                <h3><?php echo htmlspecialchars($field['nama_lapangan']); ?></h3>
                                <div class="rating">
                                    <span class="stars">★★★★☆</span>
                                    <span class="rating-value">4.5</span>
                                </div>
                            </div>
                            <div class="venue-location">
                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($field['lokasi']); ?> • <?php echo htmlspecialchars($field['jenis_olahraga']); ?>
                            </div>
                            <div class="price-wrapper">
                                <p class="price">Mulai <strong>Rp<?php echo number_format($field['harga_per_jam'], 0, ',', '.'); ?></strong> /sesi</p>
                                <button class="book-btn" data-id="<?php echo $field['id']; ?>" onclick="window.location.href='detail.php?id=' + this.getAttribute('data-id')">Sewa</button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </main>

    <!-- ================= FOOTER RESPONSIVE ================= -->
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

    <!-- Single JS File (Gabungan Navbar + Filter + Sort + Animasi Garis) -->
    <script src="../js/sl.js"></script>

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

    <!-- Animasi Garis Canvas (Inline agar mudah, tapi fungsi utama di sewa.js) -->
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
                const heroSection = document.querySelector('.sewa-hero');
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

        // Tambahkan di bagian load data lapangan
        function loadFieldsFromAdmin() {
            const adminFields = JSON.parse(localStorage.getItem('admin_fields') || '[]');
            // Gunakan adminFields untuk menampilkan lapangan
        }
    </script>
</body>

</html>