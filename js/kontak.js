
document.addEventListener('DOMContentLoaded', function () {

    let isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
    let currentUser = localStorage.getItem('currentUser') || '';

    function updateNavbarForLoginStatus() {
        // Desktop buttons
        const desktopLoginBtns = document.querySelectorAll('.nav-right .login-btn');
        const desktopRegisterBtns = document.querySelectorAll('.nav-right .register-btn');
        const desktopLogoutIcon = document.getElementById('logoutIcon');

        // Mobile buttons (di dalam menu hamburger)
        const mobileLoginBtns = document.querySelectorAll('.nav-mobile-auth .login-btn');
        const mobileRegisterBtns = document.querySelectorAll('.nav-mobile-auth .register-btn');
        const mobileLogoutIcon = document.getElementById('logoutIconMobile');

        // User icons
        const desktopUserIcon = document.querySelector('.nav-right .fa-user');
        const mobileUserIcon = document.querySelector('.nav-mobile-auth .fa-user');

        if (isLoggedIn) {
            // Desktop
            desktopLoginBtns.forEach(btn => btn.style.display = 'none');
            desktopRegisterBtns.forEach(btn => btn.style.display = 'none');
            if (desktopLogoutIcon) desktopLogoutIcon.style.display = 'inline-block';
            if (desktopUserIcon) desktopUserIcon.style.color = '#b00020';

            // Mobile
            mobileLoginBtns.forEach(btn => btn.style.display = 'none');
            mobileRegisterBtns.forEach(btn => btn.style.display = 'none');
            if (mobileLogoutIcon) mobileLogoutIcon.style.display = 'inline-block';
            if (mobileUserIcon) mobileUserIcon.style.color = '#b00020';
        } else {
            // Desktop
            desktopLoginBtns.forEach(btn => btn.style.display = 'inline-block');
            desktopRegisterBtns.forEach(btn => btn.style.display = 'inline-block');
            if (desktopLogoutIcon) desktopLogoutIcon.style.display = 'none';
            if (desktopUserIcon) desktopUserIcon.style.color = '#444';

            // Mobile
            mobileLoginBtns.forEach(btn => btn.style.display = 'block');
            mobileRegisterBtns.forEach(btn => btn.style.display = 'block');
            if (mobileLogoutIcon) mobileLogoutIcon.style.display = 'none';
            if (mobileUserIcon) mobileUserIcon.style.color = '#444';
        }
    }

    // Helper functions
    function showFieldError(inputId, errorSpanId, message) {
        const input = document.getElementById(inputId);
        const errorSpan = document.getElementById(errorSpanId);
        if (input) {
            input.style.borderColor = '#dc2626';
            input.style.backgroundColor = '#fef2f2';
        }
        if (errorSpan) {
            errorSpan.textContent = message;
        }
    }

    function clearFieldError(inputId, errorSpanId) {
        const input = document.getElementById(inputId);
        const errorSpan = document.getElementById(errorSpanId);
        if (input) {
            input.style.borderColor = '#e2e8f0';
            input.style.backgroundColor = '#fff';
        }
        if (errorSpan) {
            errorSpan.textContent = '';
        }
    }

    function clearAllRegisterErrors() {
        clearFieldError('regName', 'regNameError');
        clearFieldError('regPhone', 'regPhoneError');
        clearFieldError('regEmail', 'emailError');
        clearFieldError('regPassword', 'regPasswordError');
    }

    function clearAllLoginErrors() {
        clearFieldError('loginIdentifier', 'loginIdentifierError');
        clearFieldError('loginPassword', 'loginPasswordError');
    }

    function clearInputs() {
        const regName = document.getElementById('regName');
        const regPhone = document.getElementById('regPhone');
        const regEmail = document.getElementById('regEmail');
        const regPassword = document.getElementById('regPassword');
        if (regName) regName.value = '';
        if (regPhone) regPhone.value = '';
        if (regEmail) regEmail.value = '';
        if (regPassword) regPassword.value = '';

        const loginIdentifier = document.getElementById('loginIdentifier');
        const loginPassword = document.getElementById('loginPassword');
        if (loginIdentifier) loginIdentifier.value = '';
        if (loginPassword) loginPassword.value = '';
    }

    // Popup functions 
    let activePopup = null;
    let activeOverlay = null;

    function closeAllPopups() {
        if (activePopup && activePopup.remove) {
            activePopup.remove();
            activePopup = null;
        }
        if (activeOverlay && activeOverlay.remove) {
            activeOverlay.remove();
            activeOverlay = null;
        }
        const existingStyles = document.querySelectorAll('style[data-popup-style]');
        existingStyles.forEach(style => style.remove());
    }

    function showSmallPopup(icon, title, message, isSuccess = true, onClose = null) {
        closeAllPopups();

        const popup = document.createElement('div');
        popup.className = 'small-popup';

        let iconHtml = '';
        if (icon === 'success') {
            iconHtml = '<i class="fas fa-check-circle" style="font-size: 24px; color: #10b981;"></i>';
        } else if (icon === 'logout') {
            iconHtml = '<i class="fas fa-sign-out-alt" style="font-size: 24px; color: #b00020;"></i>';
        } else if (icon === 'welcome') {
            iconHtml = '<i class="fas fa-smile-wink" style="font-size: 24px; color: #f59e0b;"></i>';
        } else if (icon === 'error') {
            iconHtml = '<i class="fas fa-exclamation-circle" style="font-size: 24px; color: #dc2626;"></i>';
        } else {
            iconHtml = '<i class="fas fa-check" style="font-size: 24px; color: #10b981;"></i>';
        }

        popup.innerHTML = `
            <div class="small-popup-content">
                <div class="small-popup-icon">${iconHtml}</div>
                <div class="small-popup-title">${title}</div>
                <div class="small-popup-message">${message}</div>
            </div>
        `;

        document.body.appendChild(popup);
        activePopup = popup;

        if (!document.querySelector('style[data-popup-style]')) {
            const style = document.createElement('style');
            style.setAttribute('data-popup-style', 'true');
            style.textContent = `
                .small-popup {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: white;
                    border-radius: 16px;
                    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.02);
                    z-index: 10000;
                    animation: popupSlideIn 0.2s ease-out;
                    min-width: 240px;
                    max-width: 280px;
                }
                
                @keyframes popupSlideIn {
                    from {
                        opacity: 0;
                        transform: translate(-50%, -50%) scale(0.9);
                    }
                    to {
                        opacity: 1;
                        transform: translate(-50%, -50%) scale(1);
                    }
                }
                
                @keyframes popupSlideOut {
                    from {
                        opacity: 1;
                        transform: translate(-50%, -50%) scale(1);
                    }
                    to {
                        opacity: 0;
                        transform: translate(-50%, -50%) scale(0.9);
                    }
                }
                
                .small-popup-content {
                    padding: 16px 20px;
                    text-align: center;
                }
                
                .small-popup-icon {
                    margin-bottom: 8px;
                }
                
                .small-popup-title {
                    font-family: 'Inter', sans-serif;
                    font-weight: 700;
                    font-size: 16px;
                    color: #1f2937;
                    margin-bottom: 4px;
                }
                
                .small-popup-message {
                    font-family: 'Inter', sans-serif;
                    font-size: 12px;
                    color: #6b7280;
                    line-height: 1.4;
                }
            `;
            document.head.appendChild(style);
        }

        setTimeout(() => {
            if (popup && popup.remove) {
                popup.style.animation = 'popupSlideOut 0.15s ease-in';
                setTimeout(() => {
                    if (popup && popup.remove) {
                        popup.remove();
                        if (activePopup === popup) activePopup = null;
                    }
                    if (onClose) onClose();
                }, 150);
            } else if (onClose) {
                onClose();
            }
        }, 1200);
    }

    function showSmallConfirmPopup(onConfirm) {
        closeAllPopups();

        const overlay = document.createElement('div');
        overlay.className = 'popup-overlay';

        const popup = document.createElement('div');
        popup.className = 'small-confirm-popup';

        popup.innerHTML = `
            <div class="small-confirm-content">
                <div class="small-confirm-icon">
                    <i class="fas fa-question-circle" style="font-size: 28px; color: #f59e0b;"></i>
                </div>
                <div class="small-confirm-title">Yakin ingin keluar?</div>
                <div class="small-confirm-buttons">
                    <button class="confirm-cancel-btn">Batal</button>
                    <button class="confirm-yes-btn">Ya, Logout</button>
                </div>
            </div>
        `;

        if (!document.querySelector('style[data-confirm-style]')) {
            const style = document.createElement('style');
            style.setAttribute('data-confirm-style', 'true');
            style.textContent = `
                .popup-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    right: 0;
                    bottom: 0;
                    background: rgba(0,0,0,0.3);
                    z-index: 9999;
                    animation: fadeIn 0.15s ease-out;
                }
                
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
                
                .small-confirm-popup {
                    position: fixed;
                    top: 50%;
                    left: 50%;
                    transform: translate(-50%, -50%);
                    background: white;
                    border-radius: 20px;
                    box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
                    z-index: 10000;
                    animation: popupSlideIn 0.2s ease-out;
                    min-width: 260px;
                    max-width: 300px;
                }
                
                .small-confirm-content {
                    padding: 20px 20px 16px 20px;
                    text-align: center;
                }
                
                .small-confirm-icon {
                    margin-bottom: 10px;
                }
                
                .small-confirm-title {
                    font-family: 'Inter', sans-serif;
                    font-weight: 600;
                    font-size: 15px;
                    color: #1f2937;
                    margin-bottom: 16px;
                }
                
                .small-confirm-buttons {
                    display: flex;
                    gap: 10px;
                    justify-content: center;
                }
                
                .confirm-cancel-btn {
                    padding: 6px 18px;
                    border-radius: 40px;
                    border: 1px solid #e2e8f0;
                    background: white;
                    font-family: 'Inter', sans-serif;
                    font-size: 12px;
                    font-weight: 500;
                    cursor: pointer;
                    transition: all 0.2s;
                }
                
                .confirm-cancel-btn:hover {
                    background: #f8fafc;
                }
                
                .confirm-yes-btn {
                    padding: 6px 18px;
                    border-radius: 40px;
                    border: none;
                    background: #b00020;
                    color: white;
                    font-family: 'Inter', sans-serif;
                    font-size: 12px;
                    font-weight: 600;
                    cursor: pointer;
                    transition: all 0.2s;
                }
                
                .confirm-yes-btn:hover {
                    background: #8c0019;
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(overlay);
        document.body.appendChild(popup);
        activeOverlay = overlay;
        activePopup = popup;

        const cancelBtn = popup.querySelector('.confirm-cancel-btn');
        const yesBtn = popup.querySelector('.confirm-yes-btn');

        const closePopup = () => {
            if (popup && popup.remove) {
                popup.style.animation = 'popupSlideOut 0.15s ease-in';
                if (overlay) overlay.style.animation = 'fadeOut 0.15s ease-in';
                setTimeout(() => {
                    if (popup && popup.remove) popup.remove();
                    if (overlay && overlay.remove) overlay.remove();
                    if (activePopup === popup) activePopup = null;
                    if (activeOverlay === overlay) activeOverlay = null;
                }, 150);
            }
        };

        cancelBtn.addEventListener('click', closePopup);
        yesBtn.addEventListener('click', () => {
            closePopup();
            setTimeout(() => {
                if (onConfirm) onConfirm();
            }, 200);
        });

        overlay.addEventListener('click', closePopup);
    }

    // Validation functions
    function validateRegisterForm() {
        let isValid = true;
        const name = document.getElementById('regName').value.trim();
        const phone = document.getElementById('regPhone').value.trim();
        const email = document.getElementById('regEmail').value.trim();
        const password = document.getElementById('regPassword').value.trim();

        if (!name) {
            showFieldError('regName', 'regNameError', 'Nama lengkap wajib diisi');
            isValid = false;
        } else if (name.length < 3) {
            showFieldError('regName', 'regNameError', 'Nama minimal 3 karakter');
            isValid = false;
        } else {
            clearFieldError('regName', 'regNameError');
        }

        if (!phone) {
            showFieldError('regPhone', 'regPhoneError', 'Nomor ponsel wajib diisi');
            isValid = false;
        } else if (!/^[0-9]{10,13}$/.test(phone)) {
            showFieldError('regPhone', 'regPhoneError', 'Nomor ponsel tidak valid (10-13 digit)');
            isValid = false;
        } else {
            clearFieldError('regPhone', 'regPhoneError');
        }

        if (!email) {
            showFieldError('regEmail', 'emailError', 'Email wajib diisi');
            isValid = false;
        } else if (!email.includes('@')) {
            showFieldError('regEmail', 'emailError', 'Email harus mengandung karakter "@"');
            isValid = false;
        } else {
            clearFieldError('regEmail', 'emailError');
        }

        if (!password) {
            showFieldError('regPassword', 'regPasswordError', 'Password wajib diisi');
            isValid = false;
        } else if (password.length < 4) {
            showFieldError('regPassword', 'regPasswordError', 'Password minimal 4 karakter');
            isValid = false;
        } else {
            clearFieldError('regPassword', 'regPasswordError');
        }

        return isValid;
    }

    function validateLoginForm() {
        let isValid = true;
        const identifier = document.getElementById('loginIdentifier').value.trim();
        const password = document.getElementById('loginPassword').value.trim();

        if (!identifier) {
            showFieldError('loginIdentifier', 'loginIdentifierError', 'Email atau nomor ponsel wajib diisi');
            isValid = false;
        } else {
            clearFieldError('loginIdentifier', 'loginIdentifierError');
        }

        if (!password) {
            showFieldError('loginPassword', 'loginPasswordError', 'Password wajib diisi');
            isValid = false;
        } else if (password.length < 4) {
            showFieldError('loginPassword', 'loginPasswordError', 'Password minimal 4 karakter');
            isValid = false;
        } else {
            clearFieldError('loginPassword', 'loginPasswordError');
        }

        return isValid;
    }

    // Modal functions
    const modalElement = document.getElementById('modalAuth');
    const formRegisterDiv = document.getElementById('formRegister');
    const formLoginDiv = document.getElementById('formLogin');
    const modalTitle = document.getElementById('dynamicModalTitle');

    const switchToLogin = document.getElementById('switchToLoginLink');
    const switchToRegister = document.getElementById('switchToRegisterLink');

    function showRegisterForm() {
        if (formRegisterDiv) formRegisterDiv.style.display = 'block';
        if (formLoginDiv) formLoginDiv.style.display = 'none';
        if (modalTitle) modalTitle.innerText = 'Daftar';
        clearAllRegisterErrors();
        clearAllLoginErrors();
        clearInputs();
    }

    function showLoginForm() {
        if (formRegisterDiv) formRegisterDiv.style.display = 'none';
        if (formLoginDiv) formLoginDiv.style.display = 'block';
        if (modalTitle) modalTitle.innerText = 'Masuk';
        clearAllRegisterErrors();
        clearAllLoginErrors();
        clearInputs();
    }

    if (switchToLogin) {
        switchToLogin.addEventListener('click', function (e) {
            e.preventDefault();
            showLoginForm();
        });
    }

    if (switchToRegister) {
        switchToRegister.addEventListener('click', function (e) {
            e.preventDefault();
            showRegisterForm();
        });
    }

    // Event listeners untuk semua tombol login/register 
    const allLoginBtns = document.querySelectorAll('.login-btn');
    const allRegisterBtns = document.querySelectorAll('.register-btn');

    allLoginBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            showLoginForm();
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        });
    });

    allRegisterBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            showRegisterForm();
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        });
    });

    if (modalElement) {
        modalElement.addEventListener('hidden.bs.modal', function () {
            const backdrops = document.querySelectorAll('.modal-backdrop');
            backdrops.forEach(backdrop => backdrop.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';

            clearAllRegisterErrors();
            clearAllLoginErrors();
            clearInputs();
        });
    }

    // Registration
    const btnRegister = document.getElementById('btnRegisterAction');
    const btnLogin = document.getElementById('btnLoginAction');

    const regName = document.getElementById('regName');
    const regPhone = document.getElementById('regPhone');
    const regEmail = document.getElementById('regEmail');
    const regPassword = document.getElementById('regPassword');

    const loginIdentifier = document.getElementById('loginIdentifier');
    const loginPassword = document.getElementById('loginPassword');

    btnRegister.addEventListener('click', function () {

        const formData = new FormData();
        formData.append('nama', regName.value);
        formData.append('no_hp', regPhone.value);
        formData.append('email', regEmail.value);
        formData.append('password', regPassword.value);

        fetch('../proses/register.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                if (data.status) {
                    location.reload();
                } else {
                    showSmallPopup('error', 'Gagal!', data.message, false);
                }

            });

    });

    // Login
    btnLogin.addEventListener('click', function () {

        const formData = new FormData();
        formData.append('identifier', loginIdentifier.value);
        formData.append('password', loginPassword.value);

        fetch('../proses/login.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {

                if (data.status) {
                    location.reload();
                } else {
                    showSmallPopup('error', 'Gagal!', data.message, false);
                }

            });

    });

    // Logout
    const logoutIcon = document.getElementById('logoutIcon');
    const logoutIconMobile = document.getElementById('logoutIconMobile');

    function handleLogout() {
        showSmallConfirmPopup(function () {

            fetch('../proses/logout.php')
                .then(() => {
                    window.location.reload();
                });

        });
    }

    if (logoutIcon) {
        logoutIcon.addEventListener('click', handleLogout);
    }

    if (logoutIconMobile) {
        logoutIconMobile.addEventListener('click', handleLogout);
    }

    if (logoutBtn) {
    logoutBtn.addEventListener('click', function (e) {
        e.preventDefault();
        handleLogout();
    });
}

    const logoutBtn = document.getElementById('logoutBtn');

    // Real-time validation
    const regEmailInput = document.getElementById('regEmail');
    if (regEmailInput) {
        regEmailInput.addEventListener('blur', function () {
            const val = this.value.trim();
            const errSpan = document.getElementById('emailError');
            if (val && !val.includes('@')) {
                if (errSpan) errSpan.textContent = 'Email harus mengandung karakter "@"';
                this.style.borderColor = '#dc2626';
                this.style.backgroundColor = '#fef2f2';
            } else if (val && val.includes('@')) {
                if (errSpan) errSpan.textContent = '';
                this.style.borderColor = '#10b981';
                this.style.backgroundColor = '#f0fdf4';
            } else {
                if (errSpan) errSpan.textContent = '';
                this.style.borderColor = '#e2e8f0';
                this.style.backgroundColor = '#fff';
            }
        });
    }

    // Google buttons
    const googleRegister = document.getElementById('googleRegisterBtn');
    if (googleRegister) {
        googleRegister.addEventListener('click', function () {
            showSmallPopup('info', 'Info', 'Fitur ini akan segera hadir!', false);
        });
    }

    const googleLogin = document.getElementById('googleLoginBtn');
    if (googleLogin) {
        googleLogin.addEventListener('click', function () {
            showSmallPopup('info', 'Info', 'Fitur ini akan segera hadir!', false);
        });
    }

});

document.addEventListener('DOMContentLoaded', function() {
    
    const canvas = document.getElementById('heroCanvas');
    if (canvas) {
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
                if (this.progress > 1) {
                    this.progress = 0;
                } else if (this.progress < 0) {
                    this.progress = 1;
                }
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
            const heroSection = document.querySelector('.contact-hero');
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
        
        if (window.ResizeObserver) {
            const heroSection = document.querySelector('.contact-hero');
            if (heroSection) {
                const resizeObserver = new ResizeObserver(() => {
                    resizeCanvas();
                });
                resizeObserver.observe(heroSection);
            }
        }
        
        resizeCanvas();
        lastTime = performance.now();
        animationId = requestAnimationFrame(animate);
    }
    
    const navbar = document.querySelector('.navbar');
    
    function handleScroll() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }
    
    window.addEventListener('scroll', handleScroll);
    handleScroll();

    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navMenu = document.getElementById('navMenu');
    
    if (hamburgerBtn && navMenu) {
        hamburgerBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            hamburgerBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
            
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
        
        // Tutup menu saat klik link di dalam nav menu
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
        
        // Tutup menu saat klik di luar
        document.addEventListener('click', function(event) {
            if (navMenu.classList.contains('active')) {
                const isClickInsideMenu = navMenu.contains(event.target);
                const isClickOnHamburger = hamburgerBtn && hamburgerBtn.contains(event.target);
                
                if (!isClickInsideMenu && !isClickOnHamburger) {
                    hamburgerBtn.classList.remove('active');
                    navMenu.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }
        });
    }

    function setActiveNavLink() {
        const currentPath = window.location.pathname;
        const currentPage = currentPath.split('/').pop() || 'index.php';
        
        const allNavLinks = document.querySelectorAll('.nav-menu a');
        
        allNavLinks.forEach(link => {
            const href = link.getAttribute('href');
            link.classList.remove('active-page');
            
            if (href === currentPage) {
                link.classList.add('active-page');
            }
            if ((currentPage === '' || currentPage === 'index.php') && href === 'index.php') {
                link.classList.add('active-page');
            }
        });
    }
    
    setActiveNavLink();

    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Ambil data dari form
            const nama = document.getElementById('nama')?.value || '';
            const email = document.getElementById('email')?.value || '';
            const nomorHp = document.getElementById('nomorHp')?.value || '';
            const domisili = document.getElementById('domisili')?.value || '';
            const pesan = document.getElementById('pesan')?.value || '';
            
            // Validasi sederhana
            if (!nama || !email || !pesan) {
                alert('Mohon isi Nama, Email, dan Pesan terlebih dahulu.');
                return;
            }
            
            // Simulasi pengiriman ( bisa diganti dengan AJAX ke backend )
            console.log('Data Pesan:', { nama, email, nomorHp, domisili, pesan });
            alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.');
            
            // Reset form
            contactForm.reset();
        });
    }
});