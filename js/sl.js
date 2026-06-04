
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

    // Helper functions (sama seperti sebelumnya)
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

    // Popup functions (sama seperti sebelumnya)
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

    // Event listeners untuk semua tombol login/register (desktop & mobile)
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

document.addEventListener('DOMContentLoaded', function () {
    // Ambil elemen navbar
    const navbar = document.querySelector('.navbar');
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navMenu = document.getElementById('navMenu');

    // Scroll effect: tambah class scrolled saat scroll
    function handleScroll() {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    window.addEventListener('scroll', handleScroll);
    // Jalankan sekali saat load untuk cek posisi awal
    handleScroll();

    // Hamburger menu toggle - SAMA PERSIS DENGAN HALAMAN SEWA
    if (hamburgerBtn && navMenu) {
        hamburgerBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            hamburgerBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
            // Prevent body scroll when menu is open
            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });

        // Tutup menu saat klik link di dalam nav menu
        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }

    // Tutup menu saat klik di luar (optional improvement)
    document.addEventListener('click', function (event) {
        if (navMenu && navMenu.classList.contains('active')) {
            const isClickInsideMenu = navMenu.contains(event.target);
            const isClickOnHamburger = hamburgerBtn && hamburgerBtn.contains(event.target);

            if (!isClickInsideMenu && !isClickOnHamburger) {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        }
    });

    const dropdownBtn = document.getElementById('dropdownBtn');
    const dropdownContent = document.getElementById('dropdownContent');

    if (dropdownBtn && dropdownContent) {
        dropdownBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdownBtn.classList.toggle('active');
            dropdownContent.classList.toggle('show');
        });

        // Tutup dropdown saat klik link
        const dropdownLinks = dropdownContent.querySelectorAll('a');
        dropdownLinks.forEach(link => {
            link.addEventListener('click', function () {
                dropdownBtn.classList.remove('active');
                dropdownContent.classList.remove('show');
            });
        });

        // Tutup dropdown saat klik di luar
        document.addEventListener('click', function (e) {
            if (dropdownContent.classList.contains('show') &&
                !dropdownBtn.contains(e.target) &&
                !dropdownContent.contains(e.target)) {
                dropdownBtn.classList.remove('active');
                dropdownContent.classList.remove('show');
            }
        });
    }

    const scrollElements = document.querySelectorAll('.scroll-about');

    const elementInView = (el, dividend = 1.2) => {
        const elementTop = el.getBoundingClientRect().top;
        return elementTop <= (window.innerHeight || document.documentElement.clientHeight) / dividend;
    };

    const handleScrollAnimation = () => {
        scrollElements.forEach((el) => {
            if (elementInView(el, 1.2)) {
                el.classList.add('visible');
            }
        });
    };

    window.addEventListener('scroll', handleScrollAnimation);
    handleScrollAnimation();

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

    const searchInput = document.getElementById('searchInput');
    const citySelect = document.getElementById('citySelect');
    const sportSelect = document.getElementById('sportSelect');
    const searchBtn = document.getElementById('searchBtn');
    const sortSelect = document.getElementById('sortSelect');
    const venueGrid = document.getElementById('venueGrid');
    const venueCountSpan = document.getElementById('venueCount');

    function getAllVenueCards() {
        return Array.from(document.querySelectorAll('.venue-card'));
    }

    function updateVenueCount(visibleCount) {
        if (venueCountSpan) venueCountSpan.textContent = visibleCount;
    }

    function filterVenues() {
        const searchTerm = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const selectedCity = citySelect ? citySelect.value.toLowerCase() : '';
        const selectedSport = sportSelect ? sportSelect.value.toLowerCase() : '';

        const cards = getAllVenueCards();
        let visibleCount = 0;

        cards.forEach(card => {
            const name = card.getAttribute('data-name') || '';
            const location = card.getAttribute('data-location') || '';
            const sport = card.getAttribute('data-sport') || '';

            let match = true;

            if (searchTerm && !name.includes(searchTerm)) match = false;
            if (selectedCity && !location.includes(selectedCity)) match = false;
            if (selectedSport && sport !== selectedSport) match = false;

            if (match) {
                card.classList.remove('hidden');
                visibleCount++;
            } else {
                card.classList.add('hidden');
            }
        });

        updateVenueCount(visibleCount);
        applySort();
    }

    function applySort() {
        if (!sortSelect) return;
        const sortValue = sortSelect.value;
        const cards = getAllVenueCards().filter(card => !card.classList.contains('hidden'));
        const hiddenCards = getAllVenueCards().filter(card => card.classList.contains('hidden'));

        cards.sort((a, b) => {
            const ratingA = parseFloat(a.getAttribute('data-rating')) || 0;
            const ratingB = parseFloat(b.getAttribute('data-rating')) || 0;
            const priceA = parseInt(a.getAttribute('data-price')) || 0;
            const priceB = parseInt(b.getAttribute('data-price')) || 0;
            const popularA = parseInt(a.getAttribute('data-popular')) || 0;
            const popularB = parseInt(b.getAttribute('data-popular')) || 0;

            switch (sortValue) {
                case 'popular': return popularB - popularA;
                case 'rating': return ratingB - ratingA;
                case 'price_asc': return priceA - priceB;
                case 'price_desc': return priceB - priceA;
                default: return 0;
            }
        });

        if (venueGrid) {
            cards.forEach(card => venueGrid.appendChild(card));
            hiddenCards.forEach(card => venueGrid.appendChild(card));
        }
    }

    // Event Listeners
    if (searchBtn) searchBtn.addEventListener('click', filterVenues);
    if (searchInput) {
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') filterVenues();
        });
    }
    if (citySelect) citySelect.addEventListener('change', filterVenues);
    if (sportSelect) sportSelect.addEventListener('change', filterVenues);
    if (sortSelect) sortSelect.addEventListener('change', applySort);

    // Book button handlers - Redirect ke halaman detail
    document.querySelectorAll('.book-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const fieldId = btn.getAttribute('data-id');
            if (fieldId) {
                window.location.href = `detail.php?id=${fieldId}`;
            } else {
                // Fallback: cari ID dari venue-card
                const venueCard = btn.closest('.venue-card');
                const venueId = venueCard?.getAttribute('data-id') || btn.getAttribute('data-id');
                if (venueId) {
                    window.location.href = `detail.php?id=${venueId}`;
                } else {
                    console.error('ID lapangan tidak ditemukan');
                    alert('Terjadi kesalahan, silakan coba lagi.');
                }
            }
        });
    });

    // Initialize - show all venues count
    const totalVenues = getAllVenueCards().length;
    updateVenueCount(totalVenues);
});