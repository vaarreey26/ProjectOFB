
document.addEventListener('DOMContentLoaded', function() {

  const slides = document.querySelectorAll(".slide");
  const nextBtn = document.querySelector(".next");
  const prevBtn = document.querySelector(".prev");
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach((slide) => slide.classList.remove("active"));
    slides[index].classList.add("active");
  }
  
  function nextSlide() { 
    currentSlide = (currentSlide + 1) % slides.length; 
    showSlide(currentSlide); 
  }
  
  function prevSlide() { 
    currentSlide = (currentSlide - 1 + slides.length) % slides.length; 
    showSlide(currentSlide); 
  }
  
  if (nextBtn) nextBtn.addEventListener("click", nextSlide);
  if (prevBtn) prevBtn.addEventListener("click", prevSlide);
  setInterval(nextSlide, 4000);

  const cekBtn = document.getElementById("cekBtn");
  if (cekBtn) {
    cekBtn.addEventListener("click", () => {
      document.getElementById("schedule")?.scrollIntoView({ behavior: "smooth" });
    });
  }

  const fieldSlides = document.querySelectorAll(".field-slide");
  let fieldIndex = 0;

  const fieldSlider = document.querySelector(".field-slider");
  if (fieldSlides.length > 0 && fieldSlider) {
    const oldIndicator = fieldSlider.querySelector(".slider-indicators");
    if (oldIndicator) oldIndicator.remove();

    const indicatorDiv = document.createElement("div");
    indicatorDiv.className = "slider-indicators";

    fieldSlides.forEach((_, idx) => {
      const dot = document.createElement("div");
      dot.className = idx === 0 ? "slider-dot active" : "slider-dot";
      dot.setAttribute("data-index", idx);
      dot.addEventListener("click", (e) => {
        e.stopPropagation();
        fieldIndex = idx;
        showFieldSlide(fieldIndex);
        updateIndicators();
      });
      indicatorDiv.appendChild(dot);
    });
    fieldSlider.style.position = "relative";
    fieldSlider.appendChild(indicatorDiv);
  }

  function updateIndicators() {
    const dots = document.querySelectorAll(".slider-indicators .slider-dot");
    dots.forEach((dot, idx) => {
      if (idx === fieldIndex) {
        dot.classList.add("active");
      } else {
        dot.classList.remove("active");
      }
    });
  }

  function showFieldSlide(idx) {
    fieldSlides.forEach((s) => s.classList.remove("active"));
    if (fieldSlides[idx]) fieldSlides[idx].classList.add("active");
    updateIndicators();
  }

  setInterval(() => {
    if (fieldSlides.length) {
      fieldIndex = (fieldIndex + 1) % fieldSlides.length;
      showFieldSlide(fieldIndex);
    }
  }, 3000);

  const fieldId = window.fieldData?.id || 0;
  const fieldName = window.fieldData?.name || 'Lapangan';
  const hargaPerJam = window.fieldData?.harga || 0;
  let selectedDate = new Date().toISOString().split('T')[0];
  let selectedTime = null;
  let selectedTimeText = null;
  let currentBooking = null;

  const dateContainer = document.getElementById('dateContainer');
  if (dateContainer) {
    const today = new Date();
    for (let i = 0; i < 7; i++) {
      const date = new Date();
      date.setDate(today.getDate() + i);
      const dateStr = date.toISOString().split('T')[0];
      const day = date.getDate();
      const month = date.toLocaleString('id', { month: 'short' });
      const btn = document.createElement('button');
      btn.className = 'date' + (i === 0 ? ' active' : '');
      btn.textContent = `${day} ${month}`;
      btn.dataset.date = dateStr;
      btn.onclick = () => {
        document.querySelectorAll('.date').forEach(d => d.classList.remove('active'));
        btn.classList.add('active');
        selectedDate = dateStr;
        loadTimeSlots();
      };
      dateContainer.appendChild(btn);
    }
  }

  async function loadTimeSlots() {
    const timesContainer = document.getElementById('times');
    if (!timesContainer) return;
    
    timesContainer.innerHTML = '<div style="text-align:center; padding:20px;">Memuat jadwal...</div>';
    
    try {
      const response = await fetch(`../proses/get_booked_times.php?field_id=${fieldId}&tanggal=${selectedDate}`);
      const booked = await response.json();
      
      timesContainer.innerHTML = '';
      for (let hour = 8; hour <= 22; hour++) {
        const timeStr = `${hour.toString().padStart(2,'0')}:00:00`;
        const nextHour = hour + 1;
        const timeDisplay = `${hour.toString().padStart(2,'0')}:00 - ${nextHour.toString().padStart(2,'0')}:00`;
        const isBooked = booked.includes(timeStr);
        
        const card = document.createElement('div');
        card.className = `time-card ${isBooked ? 'booked' : ''}`;
        card.innerHTML = `
          <span class="time-hour">${timeDisplay}</span>
          <div class="price-tag">${isBooked ? 'Booked' : 'Rp' + hargaPerJam.toLocaleString('id-ID')}</div>
        `;
        
        if (!isBooked) {
          card.onclick = () => {
            document.querySelectorAll('.time-card').forEach(c => c.classList.remove('selected'));
            card.classList.add('selected');
            selectedTime = timeStr;
            selectedTimeText = timeDisplay;
          };
          card.ondblclick = () => {
            selectedTime = timeStr;
            selectedTimeText = timeDisplay;
            openBookingSheet();
          };
        }
        timesContainer.appendChild(card);
      }
      
      // Auto show times setelah load
      timesContainer.classList.add('show');
      const toggleText = document.getElementById('toggleText');
      const toggleIcon = document.getElementById('toggleIcon');
      if (toggleText) toggleText.textContent = 'Tutup Jadwal';
      if (toggleIcon) toggleIcon.className = 'fa-solid fa-angle-up';
      
    } catch (error) {
      timesContainer.innerHTML = '<div style="text-align:center; padding:20px;">Gagal memuat jadwal</div>';
    }
  }

  function openBookingSheet() {
    const overlay = document.getElementById('bookingOverlay');
    const sheet = document.getElementById('bookingSheet');
    const selectedList = document.getElementById('selectedList');
    
    const displayDate = new Date(selectedDate).toLocaleDateString('id-ID', { 
      weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' 
    });
    
    currentBooking = {
      field_id: fieldId,
      field_name: fieldName,
      tanggal: selectedDate,
      jam_mulai: selectedTime,
      jam_selesai: `${(parseInt(selectedTime.substring(0,2)) + 1).toString().padStart(2,'0')}:00:00`,
      total_harga: hargaPerJam
    };
    
    selectedList.innerHTML = `
      <div class="selected-card">
        <h3>${fieldName}</h3>
        <div class="selected-item">
          <div class="selected-info">
            <span>${displayDate} · ${selectedTimeText}</span>
            <span>Rp${hargaPerJam.toLocaleString('id-ID')}</span>
          </div>
          <button class="delete-btn"><i class="fa-regular fa-trash-can"></i></button>
        </div>
      </div>
    `;
    
    overlay.classList.add('show');
    sheet.classList.add('show');
    
    document.querySelector('.delete-btn')?.addEventListener('click', () => {
      const card = document.querySelector('.selected-card');
      if (card) {
        card.style.transform = 'translateX(40px)';
        card.style.opacity = '0';
        setTimeout(() => {
          card.remove();
          overlay.classList.remove('show');
          sheet.classList.remove('show');
          currentBooking = null;
          if (typeof showToast === 'function') {
            showToast("Jadwal berhasil dihapus!", "delete");
          }
        }, 300);
      }
    });
  }

  document.getElementById('closeSheet')?.addEventListener('click', () => {
    document.getElementById('bookingOverlay')?.classList.remove('show');
    document.getElementById('bookingSheet')?.classList.remove('show');
  });
  
  document.getElementById('bookingOverlay')?.addEventListener('click', () => {
    document.getElementById('bookingOverlay')?.classList.remove('show');
    document.getElementById('bookingSheet')?.classList.remove('show');
  });

  document.getElementById('nextPaymentBtn')?.addEventListener('click', () => {
    if (currentBooking) {

      console.log(currentBooking);
      
      localStorage.setItem('pendingBooking', JSON.stringify(currentBooking));
      window.location.href = 'payment.php';
    } else {
      Swal.fire('Peringatan', 'Silakan pilih jadwal terlebih dahulu!', 'warning');
    }
  });

  document.getElementById('toggleScheduleBtn')?.addEventListener('click', () => {
    const times = document.getElementById('times');
    const toggleText = document.getElementById('toggleText');
    const toggleIcon = document.getElementById('toggleIcon');
    
    if (times) {
      times.classList.toggle('show');
      const isOpen = times.classList.contains('show');
      if (toggleText) toggleText.textContent = isOpen ? 'Tutup Jadwal' : 'Jadwal Tersedia';
      if (toggleIcon) toggleIcon.className = isOpen ? 'fa-solid fa-angle-up' : 'fa-solid fa-angle-down';
    }
  });

  loadTimeSlots();

  function showToast(message, type = "success") {
    const oldToast = document.querySelector(".modern-toast");
    if (oldToast) oldToast.remove();

    const toast = document.createElement("div");
    toast.className = "modern-toast";

    let iconClass = "fa-solid fa-circle-check";
    if (type === "delete") {
      iconClass = "fa-regular fa-trash-can";
    }

    toast.innerHTML = `
      <div class="toast-icon ${type}">
        <i class="${iconClass}"></i>
      </div>
      <div class="toast-content">
        <h4>${type === "delete" ? "Dihapus" : "Berhasil"}</h4>
        <p>${message}</p>
      </div>
    `;

    document.body.appendChild(toast);

    setTimeout(() => toast.classList.add("show"), 50);
    setTimeout(() => {
      toast.classList.remove("show");
      setTimeout(() => toast.remove(), 400);
    }, 3000);
  }

  // Expose function ke global
  window.showToast = showToast;
  window.openBookingSheet = openBookingSheet;
  window.closeBookingSheet = function() {
    document.getElementById('bookingOverlay')?.classList.remove('show');
    document.getElementById('bookingSheet')?.classList.remove('show');
  };

});