
document.addEventListener('DOMContentLoaded', function() {

    const bookingsContainer = document.getElementById('bookingsContainer');
    const bookings = window.bookingsData || [];
    const isEmpty = window.isEmpty === true;
    
    function renderBookings() {
        if (!bookingsContainer) return;
        
        if (isEmpty || bookings.length === 0) {
            // Tampilkan empty state
            bookingsContainer.innerHTML = `
                <div class="empty-state">
                    <i class="fa-regular fa-calendar"></i>
                    <p>Belum ada booking</p>
                    <a href="sewaLapangan.php" class="btn-primary">
                        <i class="fa-solid fa-plus"></i> Booking Sekarang
                    </a>
                </div>
            `;
        } else {
            // Tampilkan daftar booking
            let html = '';
            
            bookings.forEach(function(booking) {
                // Format status badge
                let statusClass = '';
                let statusText = '';
                
                if (booking.status === 'lunas') {
                    statusClass = 'status-lunas';
                    statusText = '✓ Lunas';
                } else if (booking.status === 'pending') {
                    statusClass = 'status-pending';
                    statusText = '⏳ Menunggu Konfirmasi';
                } else if (booking.status === 'dibatalkan') {
                    statusClass = 'status-dibatalkan';
                    statusText = '✗ Dibatalkan';
                } else {
                    statusClass = 'status-pending';
                    statusText = booking.status;
                }
                
                // Format tanggal
                let tanggal = booking.tanggal;
                if (tanggal) {
                    const date = new Date(tanggal);
                    if (!isNaN(date.getTime())) {
                        tanggal = date.toLocaleDateString('id-ID', { 
                            day: 'numeric', 
                            month: 'long', 
                            year: 'numeric' 
                        });
                    }
                }
                
                // Format harga
                const formattedPrice = 'Rp' + Number(booking.total_harga).toLocaleString('id-ID');
                
                // Format jam
                let jamMulai = booking.jam_mulai ? booking.jam_mulai.substring(0, 5) : '--:--';
                let jamSelesai = booking.jam_selesai ? booking.jam_selesai.substring(0, 5) : '--:--';
                
                html += `
                    <div class="booking-card" data-booking-id="${booking.id}">
                        <div class="booking-header">
                            <span class="booking-id">Booking #${booking.id}</span>
                            <span class="status-badge ${statusClass}">${statusText}</span>
                        </div>
                        <div class="booking-details">
                            <div class="detail-item">
                                <span class="detail-label">Lapangan</span>
                                <span class="detail-value">${escapeHtml(booking.nama_lapangan)}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Tanggal</span>
                                <span class="detail-value">${tanggal}</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Jam Main</span>
                                <span class="detail-value">${jamMulai} - ${jamSelesai} WIB</span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Total Bayar</span>
                                <span class="price">${formattedPrice}</span>
                            </div>
                        </div>
                    </div>
                `;
            });
            
            bookingsContainer.innerHTML = html;
        }
    }
    
    function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
    
    renderBookings();

    function refreshData() {
        // Tampilkan loading
        if (bookingsContainer) {
            bookingsContainer.innerHTML = `
                <div class="loading-state">
                    <div class="loading-spinner"></div>
                    <p>Memuat ulang data...</p>
                </div>
            `;
        }
        
        // Fetch ulang data
        fetch('get_bookings_ajax.php')
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.bookingsData = data.bookings;
                    window.isEmpty = data.bookings.length === 0;
                    renderBookings();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                renderBookings();
            });
    }
    
    let refreshInterval = setInterval(function() {
        // Cek apakah halaman sedang aktif
        if (!document.hidden) {
            refreshData();
        }
    }, 30000);
    
    // Hentikan interval saat halaman ditutup
    window.addEventListener('beforeunload', function() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
    });
    

    function showToast(message, type = 'success') {
        // Cek apakah ada toast container, jika tidak buat
        let toast = document.querySelector('.riwayat-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'riwayat-toast';
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: ${type === 'success' ? '#10b981' : '#ef4444'};
                color: white;
                padding: 12px 20px;
                border-radius: 8px;
                font-size: 14px;
                z-index: 9999;
                opacity: 0;
                transition: opacity 0.3s ease;
                pointer-events: none;
                font-family: 'Inter', sans-serif;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            `;
            document.body.appendChild(toast);
        }
        
        toast.textContent = message;
        toast.style.backgroundColor = type === 'success' ? '#10b981' : '#ef4444';
        toast.style.opacity = '1';
        
        setTimeout(() => {
            toast.style.opacity = '0';
        }, 3000);
    }

    window.showToast = showToast;
    window.refreshBookings = refreshData;

    if (window.sessionMessages) {
        if (window.sessionMessages.success) {
            showToast(window.sessionMessages.success, 'success');
        }
        if (window.sessionMessages.error) {
            showToast(window.sessionMessages.error, 'error');
        }
    }
    
    console.log('Riwayat page loaded, total bookings:', bookings.length);
    
});