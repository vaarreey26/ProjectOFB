<?php
session_start();
require_once '../config/database.php';

// Cek login user
if (!isset($_SESSION['user_id'])) {
    echo "<script>
        Swal.fire({
            title: 'Harap Login',
            text: 'Silakan login terlebih dahulu untuk melanjutkan pembayaran',
            icon: 'warning',
            confirmButtonColor: '#b91c2c'
        }).then(() => {
            window.location.href = '../user/login.php';
        });
    </script>";
    exit();
}

// Proses pembayaran
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['booking_data'])) {
    
    $bookingData = json_decode($_POST['booking_data'], true);
    
    if (!$bookingData || !isset($bookingData['field_id'])) {
        $_SESSION['error'] = "Data booking tidak lengkap!";
        header("Location: payment.php");
        exit();
    }
    
    try {
        $pdo->beginTransaction();
        
        // Cek double booking
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE field_id = ? AND tanggal = ? AND jam_mulai = ? AND status NOT IN ('dibatalkan', 'selesai')");
        $stmt->execute([$bookingData['field_id'], $bookingData['tanggal'], $bookingData['jam_mulai']]);
        
        if ($stmt->fetchColumn() > 0) {
            throw new Exception("Jadwal sudah dibooking!");
        }
        
        // Insert booking (sesuai struktur tabel Anda)
        $stmt = $pdo->prepare("INSERT INTO bookings (user_id, field_id, tanggal, jam_mulai, jam_selesai, total_harga, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([
            $_SESSION['user_id'],
            $bookingData['field_id'],
            $bookingData['tanggal'],
            $bookingData['jam_mulai'],
            $bookingData['jam_selesai'],
            $bookingData['total_harga']
        ]);
        
        $bookingId = $pdo->lastInsertId();
        
        // Insert payment (sesuai struktur tabel Anda)
        $stmt = $pdo->prepare("INSERT INTO payments (booking_id, jumlah_bayar, status) VALUES (?, ?, 'pending')");
        $stmt->execute([$bookingId, $bookingData['total_harga']]);
        
        $pdo->commit();
        
        $_SESSION['success'] = "Pembayaran berhasil! Menunggu konfirmasi admin.";
        $_SESSION['last_booking_id'] = $bookingId;
        
        // Hapus localStorage
        echo "<script>
            localStorage.removeItem('pendingBooking');
            window.location.href = 'riwayat.php';
        </script>";
        exit();
        
    } catch (Exception $e) {
        $pdo->rollBack();
        $_SESSION['error'] = $e->getMessage();
        header("Location: payment.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes, viewport-fit=cover" />
  <title>Pembayaran | Centro Futsal</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/payment.css">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<div class="back-button">
    <a href="../user/detail.php">
      <i class="fa-solid fa-arrow-left"></i>
    </a>
  </div>

<div class="payment-container">
    <div class="payment-left">
      <div class="brand-header">
        <img src="../assets/images/logo.png" alt="AYO Logo" class="brand-logo-img">
      </div>

      <div class="venue-card">
        <div class="venue-header">
          <h2 id="venueName">Basirih Sports Center</h2>
          <div class="venue-rating">
            <i class="fa-solid fa-star"></i> 4.86 <span class="dot">•</span> Kota Banjarmasin
          </div>
        </div>

        <div class="court-section">
          <div class="court-info">
            <h3 id="courtName">Court A (blue)</h3>
            <div class="schedule-item">
              <div class="schedule-detail">
                <i class="fa-regular fa-calendar"></i>
                <span id="scheduleText">Loading...</span>
              </div>
              <div class="price-tag" id="priceTag">Rp0</div>
            </div>
          </div>

          <button class="add-schedule-btn" id="addScheduleBtn">
            <i class="fa-solid fa-plus"></i> Tambah Jadwal
          </button>
        </div>
      </div>
    </div>

    <div class="payment-right">
      <div class="voucher-card" id="voucherCard">
        <div class="voucher-header">
          <i class="fa-solid fa-ticket"></i>
          <span>Gunakan Voucher</span>
          <i class="fa-solid fa-chevron-right"></i>
        </div>
      </div>

      <div class="payment-card">
        <h3>Rincian Biaya</h3>
        <div class="row">
          <span>Biaya Sewa</span>
          <span id="biayaSewa">Rp0</span>
        </div>
        <div class="row">
          <span>Biaya Produk Tambahan</span>
          <span>Rp0</span>
        </div>
        <div class="row total">
          <span>Total Bayar</span>
          <span class="total-amount" id="totalAmount">Rp0</span>
        </div>
      </div>

      <div class="payment-method-card">
        <div class="method-header">
          <i class="fa-regular fa-credit-card"></i>
          <span>Atur Pembayaran</span>
        </div>
        <div class="method-detail">
          <div class="method-label">
            <i class="fa-solid fa-wallet"></i>
            <span>Bayar Lunas</span>
          </div>
          <div class="method-price" id="methodPrice">Rp0</div>
        </div>
      </div>

      <div class="policy-card">
        <i class="fa-regular fa-clock"></i>
        <span>Kebijakan Reschedule & Pembatalan</span>
        <i class="fa-solid fa-chevron-right"></i>
      </div>

      <button class="pay-btn" id="payBtn">
        <i class="fa-regular fa-thumbs-up"></i> Bayar Sekarang
      </button>
    </div>
  </div>

  <!-- MODAL KONFIRMASI (PUNYA ANDA) -->
  <div class="confirm-overlay" id="confirmOverlay"></div>
  <div class="confirm-box" id="confirmBox">
    <i class="fa-solid fa-circle-question"></i>
    <h2>Konfirmasi Pembayaran</h2>
    <p>Apakah kamu yakin ingin melanjutkan pembayaran sebesar <strong id="confirmAmount">Rp0</strong>?</p>
    <div class="confirm-actions">
      <button class="cancel-btn" id="cancelBtn">Batal</button>
      <button class="confirm-btn" id="confirmBtn">Iya, Bayar</button>
    </div>
    <div id="loadingArea"></div>
  </div>

  <!-- MODAL SUKSES (PUNYA ANDA) -->
  <div class="success-overlay" id="successOverlay"></div>
  <div class="success-box" id="successBox">
    <div class="receipt-header">
      <h2>Nota Transaksi</h2>
      <button class="close-receipt" id="closeReceiptBtn"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="receipt-body">
      <div class="receipt-logo">
        <div class="receipt-logo-wrapper">
          <img src="../assets/images/logo.png" alt="Centro Logo" class="receipt-logo-img">
        </div>
        <h3>CENTRO FUTSAL</h3>
        <p>Lapangan Futsal Indoor Premium</p>
      </div>
      <div class="receipt-info">
        <div class="receipt-row">
          <span>No. Transaksi</span>
          <strong id="receiptNo">-</strong>
        </div>
        <div class="receipt-row">
          <span>Tanggal & Waktu</span>
          <strong id="receiptDate">-</strong>
        </div>
        <div class="receipt-row">
          <span>Lapangan</span>
          <strong id="receiptField">-</strong>
        </div>
        <div class="receipt-row">
          <span>Jadwal</span>
          <strong id="receiptSchedule">-</strong>
        </div>
      </div>
      <div class="receipt-items">
        <div class="receipt-item">
          <span>Sewa Lapangan</span>
          <strong id="receiptPrice">Rp0</strong>
        </div>
        <div class="receipt-item">
          <span>Produk Tambahan</span>
          <strong>Rp0</strong>
        </div>
      </div>
      <div class="receipt-total">
        <span>TOTAL</span>
        <strong id="receiptTotal">Rp0</strong>
      </div>
      <div class="receipt-footer">
        <i class="fa-regular fa-circle-check"></i>
        <h4>Pembayaran berhasil!</h4>
        <p>Booking Anda telah dikonfirmasi</p>
      </div>
    </div>
    <div class="receipt-actions">
      <button class="print-btn" id="printNotaBtn"><i class="fa-solid fa-print"></i> Cetak</button>
      <button class="done-btn" id="closeReceiptDone"><i class="fa-solid fa-circle-minus"></i> Tutup</button>
    </div>
  </div>

  <!-- TOAST NOTIFICATION -->
  <div id="toastNotification" class="toast-notification">
    <div class="toast-content">
      <i class="toast-icon"></i>
      <span class="toast-message"></span>
    </div>
  </div>

  <script src="../js/payment.js"></script>
  
  <script>
// ========== 1. AMBIL DATA BOOKING ==========
const pendingBooking = localStorage.getItem('pendingBooking');
let currentBooking = null;

if (pendingBooking && pendingBooking !== 'null') {
    try {
        currentBooking = JSON.parse(pendingBooking);
        
        // Update tampilan
        document.getElementById('venueName').textContent = currentBooking.field_name || 'Basirih Sports Center';
        document.getElementById('courtName').textContent = currentBooking.field_name || 'Court A (blue)';
        
        // Format tanggal
        let displayDate = currentBooking.tanggal;
        if (currentBooking.tanggal) {
            const date = new Date(currentBooking.tanggal);
            if (!isNaN(date.getTime())) {
                displayDate = date.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' });
            }
        }
        
        // Format jam
        let jamMulai = '00:00';
        let jamSelesai = '01:00';
        if (currentBooking.jam_mulai) {
            jamMulai = currentBooking.jam_mulai.substring(0,5);
            const startHour = parseInt(currentBooking.jam_mulai.substring(0,2));
            jamSelesai = (startHour + 1).toString().padStart(2,'0') + ':00';
        }
        
        document.getElementById('scheduleText').textContent = `${displayDate} • ${jamMulai} - ${jamSelesai}`;
        
        const formattedPrice = 'Rp' + currentBooking.total_harga.toLocaleString('id-ID');
        document.getElementById('priceTag').textContent = formattedPrice;
        document.getElementById('biayaSewa').textContent = formattedPrice;
        document.getElementById('totalAmount').textContent = formattedPrice;
        document.getElementById('methodPrice').textContent = formattedPrice;
        document.getElementById('confirmAmount').textContent = formattedPrice;
        
    } catch(e) {
        console.error('Error:', e);
    }
}

// ========== 2. BUAT FORM TERSEMBUNYI ==========
let form = document.getElementById('paymentForm');
if (!form) {
    form = document.createElement('form');
    form.method = 'POST';
    form.id = 'paymentForm';
    form.style.display = 'none';
    const input = document.createElement('input');
    input.type = 'hidden';
    input.name = 'booking_data';
    input.id = 'bookingDataInput';
    form.appendChild(input);
    document.body.appendChild(form);
}

if (currentBooking) {
    document.getElementById('bookingDataInput').value = JSON.stringify(currentBooking);
}

// ========== 3. HANDLE TOMBOL BAYAR (1 KLIK LANGSUNG BUKA MODAL) ==========
const payBtn = document.getElementById('payBtn');
if (payBtn) {
    // Hapus semua event listener lama
    const newPayBtn = payBtn.cloneNode(true);
    payBtn.parentNode.replaceChild(newPayBtn, payBtn);
    
    newPayBtn.addEventListener('click', function(e) {
        e.preventDefault();
        // Buka modal konfirmasi
        document.getElementById('confirmOverlay').classList.add('show');
        document.getElementById('confirmBox').classList.add('show');
    });
}

// ========== 4. HANDLE TOMBOL KONFIRMASI (IYA, BAYAR) ==========
const confirmBtn = document.getElementById('confirmBtn');
if (confirmBtn) {
    // Hapus semua event listener lama
    const newConfirmBtn = confirmBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
    
    newConfirmBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Tampilkan loading di modal
        const loadingArea = document.getElementById('loadingArea');
        if (loadingArea) {
            loadingArea.innerHTML = '<div style="text-align:center; padding:10px;"><i class="fa-solid fa-circle-notch fa-spin" style="font-size:20px; color:#b91c2c;"></i><p style="margin-top:5px;">Memproses pembayaran...</p></div>';
        }
        
        // Disable tombol
        newConfirmBtn.disabled = true;
        newConfirmBtn.style.opacity = '0.5';
        
        // Submit form
        document.getElementById('paymentForm').submit();
    });
}

// ========== 5. HANDLE TOMBOL BATAL ==========
const cancelBtn = document.getElementById('cancelBtn');
if (cancelBtn) {
    const newCancelBtn = cancelBtn.cloneNode(true);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);
    
    newCancelBtn.addEventListener('click', function() {
        document.getElementById('confirmOverlay').classList.remove('show');
        document.getElementById('confirmBox').classList.remove('show');
    });
}

// ========== 6. TUTUP MODAL SAAT KLIK OVERLAY ==========
const confirmOverlay = document.getElementById('confirmOverlay');
if (confirmOverlay) {
    confirmOverlay.addEventListener('click', function() {
        confirmOverlay.classList.remove('show');
        document.getElementById('confirmBox').classList.remove('show');
    });
}

// ========== 7. TAMPILKAN NOTIFIKASI SESSION ==========
<?php if (isset($_SESSION['success'])): ?>
    Swal.fire({
        title: 'Berhasil!',
        text: '<?php echo $_SESSION['success']; ?>',
        icon: 'success',
        confirmButtonColor: '#b91c2c'
    }).then(() => {
        <?php unset($_SESSION['success']); ?>
        window.location.href = 'riwayat.php';
    });
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    Swal.fire({
        title: 'Gagal!',
        text: '<?php echo $_SESSION['error']; ?>',
        icon: 'error',
        confirmButtonColor: '#b91c2c'
    }).then(() => {
        <?php unset($_SESSION['error']); ?>
        // Reset loading
        const loadingArea = document.getElementById('loadingArea');
        if (loadingArea) loadingArea.innerHTML = '';
        const confirmBtnElem = document.getElementById('confirmBtn');
        if (confirmBtnElem) {
            confirmBtnElem.disabled = false;
            confirmBtnElem.style.opacity = '1';
        }
    });
<?php endif; ?>
</script>

</body>
</html>