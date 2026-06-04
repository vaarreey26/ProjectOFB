
document.addEventListener('DOMContentLoaded', function() {
   
    const errorContainer = document.getElementById('errorContainer');
    
    if (window.loginError && window.loginError !== 'null') {
        if (errorContainer) {
            errorContainer.textContent = window.loginError;
            errorContainer.style.display = 'block';
            
            // Auto hide setelah 5 detik
            setTimeout(() => {
                errorContainer.style.opacity = '0';
                setTimeout(() => {
                    errorContainer.style.display = 'none';
                    errorContainer.style.opacity = '1';
                }, 300);
            }, 5000);
        }
    }
    
    const loginForm = document.getElementById('loginForm');
    const loginBtn = document.getElementById('loginBtn');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            // Validasi client-side
            const email = emailInput ? emailInput.value.trim() : '';
            const password = passwordInput ? passwordInput.value : '';
            
            if (!email) {
                e.preventDefault();
                showError('Email tidak boleh kosong!');
                return false;
            }
            
            if (!password) {
                e.preventDefault();
                showError('Password tidak boleh kosong!');
                return false;
            }
            
            if (!isValidEmail(email)) {
                e.preventDefault();
                showError('Format email tidak valid!');
                return false;
            }
            
            // Tampilkan loading state
            if (loginBtn) {
                loginBtn.disabled = true;
                loginBtn.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Memproses...';
                loginBtn.classList.add('loading-btn');
            }
            
            // Form akan tetap submit, tidak perlu return false
            return true;
        });
    }
 
    function isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    function showError(message) {
        if (errorContainer) {
            errorContainer.textContent = message;
            errorContainer.style.display = 'block';
            errorContainer.style.backgroundColor = '#fee2e2';
            errorContainer.style.color = '#dc2626';
            
            // Scroll ke error
            errorContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Auto hide setelah 5 detik
            setTimeout(() => {
                if (errorContainer) {
                    errorContainer.style.opacity = '0';
                    setTimeout(() => {
                        if (errorContainer) {
                            errorContainer.style.display = 'none';
                            errorContainer.style.opacity = '1';
                        }
                    }, 300);
                }
            }, 5000);
        } else {
            // Fallback ke Swal jika errorContainer tidak ada
            Swal.fire({
                title: 'Error!',
                text: message,
                icon: 'error',
                confirmButtonColor: '#b91c2c'
            });
        }
    }
    
    if (window.loginError && window.loginError !== 'null' && loginBtn) {
        loginBtn.disabled = false;
        loginBtn.innerHTML = 'Login';
        loginBtn.classList.remove('loading-btn');
    }
    
    function showToast(message, type = 'success') {
        // Cek apakah ada toast container, jika tidak buat
        let toast = document.querySelector('.login-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'login-toast';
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
    
    // Expose ke global
    window.showToast = showToast;
    window.showError = showError;
    
});