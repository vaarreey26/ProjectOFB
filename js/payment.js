
(function() {
  // DOM Elements
  const payBtn = document.getElementById("payBtn");
  const confirmOverlay = document.getElementById("confirmOverlay");
  const confirmBox = document.getElementById("confirmBox");
  const cancelBtn = document.getElementById("cancelBtn");
  const confirmBtn = document.getElementById("confirmBtn");
  const successOverlay = document.getElementById("successOverlay");
  const successBox = document.getElementById("successBox");
  const loadingArea = document.getElementById("loadingArea");
  
  // Tombol nota
  const closeReceiptBtn = document.getElementById("closeReceiptBtn");
  const closeReceiptDone = document.getElementById("closeReceiptDone");
  const printNotaBtn = document.getElementById("printNotaBtn");
  
  // Elemen tambahan
  const voucherCard = document.getElementById("voucherCard");
  const addScheduleBtn = document.getElementById("addScheduleBtn");
  const policyCard = document.querySelector(".policy-card");
  
  // Toast notification element
  const toastElement = document.getElementById("toastNotification");

  function showToast(message, type = 'info', icon = null) {
    if (!toastElement) return;
    
    let iconClass = '';
    if (icon) {
      iconClass = icon;
    } else {
      switch(type) {
        case 'success': iconClass = 'fa-regular fa-circle-check'; break;
        case 'warning': iconClass = 'fa-solid fa-triangle-exclamation'; break;
        default: iconClass = 'fa-regular fa-bell'; break;
      }
    }
    
    toastElement.className = `toast-notification ${type}`;
    const toastIcon = toastElement.querySelector('.toast-icon');
    const toastMessage = toastElement.querySelector('.toast-message');
    
    if (toastIcon) toastIcon.className = `toast-icon ${iconClass}`;
    if (toastMessage) toastMessage.textContent = message;
    
    toastElement.classList.add('show');
    
    setTimeout(() => {
      toastElement.classList.remove('show');
    }, 2500);
  }

  function showIconLoading() {
    if (loadingArea) {
      loadingArea.innerHTML = `
        <div class="loading-icon-area">
          <i class="fa-solid fa-circle-notch loading-icon"></i>
          <span class="loading-text-icon">Memproses pembayaran...</span>
        </div>
      `;
    }
  }

  function clearLoadingArea() {
    if (loadingArea) {
      loadingArea.innerHTML = "";
    }
  }

  function closeConfirmModal() {
    confirmOverlay.classList.remove("show");
    confirmBox.classList.remove("show");
    clearLoadingArea();
    
    confirmBtn.disabled = false;
    confirmBtn.innerHTML = "Iya, Bayar";
    confirmBtn.style.opacity = "1";
  }

  function openConfirmModal() {
    clearLoadingArea();
    confirmOverlay.classList.add("show");
    confirmBox.classList.add("show");
  }

  function closeSuccessModal() {
    successOverlay.classList.remove("show");
    successBox.classList.remove("show");
  }

  function openSuccessModal() {
    successOverlay.classList.add("show");
    successBox.classList.add("show");
  }

  const pendingBooking = localStorage.getItem('pendingBooking');
  let currentBooking = null;

  if (pendingBooking && pendingBooking !== 'null') {
      try {
          currentBooking = JSON.parse(pendingBooking);
          
          // Update tampilan
          const venueNameElem = document.getElementById('venueName');
          const courtNameElem = document.getElementById('courtName');
          if (venueNameElem) venueNameElem.textContent = currentBooking.field_name || 'Basirih Sports Center';
          if (courtNameElem) courtNameElem.textContent = currentBooking.field_name || 'Court A (blue)';
          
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
          
          const scheduleTextElem = document.getElementById('scheduleText');
          if (scheduleTextElem) scheduleTextElem.textContent = `${displayDate} • ${jamMulai} - ${jamSelesai}`;
          
          const formattedPrice = 'Rp' + currentBooking.total_harga.toLocaleString('id-ID');
          const priceTagElem = document.getElementById('priceTag');
          const biayaSewaElem = document.getElementById('biayaSewa');
          const totalAmountElem = document.getElementById('totalAmount');
          const methodPriceElem = document.getElementById('methodPrice');
          const confirmAmountElem = document.getElementById('confirmAmount');
          
          if (priceTagElem) priceTagElem.textContent = formattedPrice;
          if (biayaSewaElem) biayaSewaElem.textContent = formattedPrice;
          if (totalAmountElem) totalAmountElem.textContent = formattedPrice;
          if (methodPriceElem) methodPriceElem.textContent = formattedPrice;
          if (confirmAmountElem) confirmAmountElem.textContent = formattedPrice;
          
      } catch(e) {
          console.error('Error:', e);
      }
  }

  if (currentBooking) {
      const bookingDataInput = document.getElementById('bookingDataInput');
      if (bookingDataInput) {
          bookingDataInput.value = JSON.stringify(currentBooking);
      }
  }
  
  if (payBtn) payBtn.addEventListener("click", openConfirmModal);
  if (cancelBtn) cancelBtn.addEventListener("click", closeConfirmModal);
  if (confirmOverlay) confirmOverlay.addEventListener("click", closeConfirmModal);
  
  if (confirmBtn) {
    confirmBtn.addEventListener("click", function() {
      if (confirmBtn.disabled) return;
      
      confirmBtn.disabled = true;
      confirmBtn.innerHTML = "Memproses...";
      confirmBtn.style.opacity = "0.7";
      
      showIconLoading();
      
      // Submit form
      const paymentForm = document.getElementById('paymentForm');
      if (paymentForm) {
          paymentForm.submit();
      }
      
      // Jika tidak ada form, tetap jalankan modal sukses sebagai fallback
      setTimeout(() => {
        if (document.getElementById('paymentForm')) {
            // Form sudah disubmit, tidak perlu action lagi
        } else {
            closeConfirmModal();
            openSuccessModal();
            
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = "Iya, Bayar";
            confirmBtn.style.opacity = "1";
        }
      }, 2000);
    });
  }
  
  if (closeReceiptBtn) closeReceiptBtn.addEventListener("click", closeSuccessModal);
  if (closeReceiptDone) closeReceiptDone.addEventListener("click", closeSuccessModal);
  if (successOverlay) successOverlay.addEventListener("click", closeSuccessModal);
  if (printNotaBtn) printNotaBtn.addEventListener("click", () => window.print());
  
  
  if (voucherCard) {
    voucherCard.addEventListener("click", () => {
      showToast('Fitur voucher akan segera hadir!', 'info', 'fa-solid fa-ticket');
    });
  }
  
  if (addScheduleBtn) {
    addScheduleBtn.addEventListener("click", () => {
      showToast('Tambah jadwal: kamu bisa menambahkan sesi lain', 'success', 'fa-regular fa-calendar-plus');
    });
  }
  
  if (policyCard) {
    policyCard.addEventListener("click", () => {
      showToast('Kebijakan: Reschedule maksimal H-2, pembatalan dikenakan biaya 50%', 'warning', 'fa-regular fa-clock');
    });
  }

  if (window.sessionMessages) {
      if (window.sessionMessages.success) {
          Swal.fire({
              title: 'Berhasil!',
              text: window.sessionMessages.success,
              icon: 'success',
              confirmButtonColor: '#b91c2c'
          }).then(() => {
              window.location.href = 'riwayat.php';
          });
      }
      
      if (window.sessionMessages.error) {
          Swal.fire({
              title: 'Gagal!',
              text: window.sessionMessages.error,
              icon: 'error',
              confirmButtonColor: '#b91c2c'
          }).then(() => {
              // Reset loading
              clearLoadingArea();
              if (confirmBtn) {
                  confirmBtn.disabled = false;
                  confirmBtn.innerHTML = "Iya, Bayar";
                  confirmBtn.style.opacity = "1";
              }
          });
      }
  }

  // Expose ke global
  window.showToast = showToast;
  window.clearLoadingArea = clearLoadingArea;
  
})();