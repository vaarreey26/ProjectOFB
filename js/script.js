
document.addEventListener('DOMContentLoaded', function () {

    let isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
    let currentUser = localStorage.getItem('currentUser') || '';

    function updateNavbarForLoginStatus() {
        // Desktop buttons
        const desktopLoginBtns = document.querySelectorAll('.nav-right .login-btn');
        const desktopRegisterBtns = document.querySelectorAll('.nav-right .register-btn');
        const desktopLogoutIcon = document.getElementById('logoutIcon');

        // Mobile buttons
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

    function animateLoginSuccess() {
        const userIcons = document.querySelectorAll('.nav-right .fa-user, .nav-mobile-auth .fa-user');
        userIcons.forEach(icon => {
            icon.classList.add('user-icon-animate');
            setTimeout(() => {
                icon.classList.remove('user-icon-animate');
            }, 500);
        });
        
        const loginBtns = document.querySelectorAll('.login-btn, .register-btn');
        loginBtns.forEach(btn => {
            if (btn.style.display !== 'none') {
                btn.classList.add('btn-success-animation');
                setTimeout(() => {
                    btn.classList.remove('btn-success-animation');
                }, 600);
            }
        });
        
        const welcomeMessage = document.createElement('div');
        welcomeMessage.className = 'welcome-toast';
        welcomeMessage.innerHTML = `
            <div style="
                position: fixed;
                bottom: 30px;
                right: 30px;
                background: #10b981;
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-family: 'Inter', sans-serif;
                font-weight: 600;
                font-size: 14px;
                z-index: 10000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                display: flex;
                align-items: center;
                gap: 10px;
            ">
                <i class="fas fa-smile-wink"></i>
                <span>Selamat datang kembali! 🎉</span>
            </div>
        `;
        document.body.appendChild(welcomeMessage);
        setTimeout(() => {
            welcomeMessage.style.animation = 'slideInRight 0.4s reverse';
            setTimeout(() => welcomeMessage.remove(), 400);
        }, 3000);
    }

    function animateLogoutSuccess() {
        const userIcons = document.querySelectorAll('.nav-right .fa-user, .nav-mobile-auth .fa-user');
        userIcons.forEach(icon => {
            icon.classList.add('logout-success-animation');
            setTimeout(() => {
                icon.classList.remove('logout-success-animation');
            }, 400);
        });
        
        const logoutIcons = document.querySelectorAll('.logout-icon, .logout-icon-mobile');
        logoutIcons.forEach(icon => {
            icon.classList.add('logout-success-animation');
            setTimeout(() => {
                icon.classList.remove('logout-success-animation');
            }, 400);
        });
        
        const goodbyeMessage = document.createElement('div');
        goodbyeMessage.className = 'welcome-toast';
        goodbyeMessage.innerHTML = `
            <div style="
                position: fixed;
                bottom: 30px;
                right: 30px;
                background: #b00020;
                color: white;
                padding: 12px 24px;
                border-radius: 50px;
                font-family: 'Inter', sans-serif;
                font-weight: 600;
                font-size: 14px;
                z-index: 10000;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                display: flex;
                align-items: center;
                gap: 10px;
            ">
                <i class="fas fa-sign-out-alt"></i>
                <span>Sampai jumpa lagi! 👋</span>
            </div>
        `;
        document.body.appendChild(goodbyeMessage);
        setTimeout(() => {
            goodbyeMessage.style.animation = 'slideInRight 0.4s reverse';
            setTimeout(() => goodbyeMessage.remove(), 400);
        }, 2500);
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
        this.classList.add('btn-success-animation');
        setTimeout(() => {
            this.classList.remove('btn-success-animation');
        }, 600);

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
                    animateLoginSuccess();
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                } else {
                    showSmallPopup('error', 'Gagal!', data.message, false);
                }
            });
    });

    btnLogin.addEventListener('click', function () {
        this.classList.add('btn-success-animation');
        setTimeout(() => {
            this.classList.remove('btn-success-animation');
        }, 600);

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
                    animateLoginSuccess();
                    setTimeout(() => {
                        location.reload();
                    }, 800);
                } else {
                    showSmallPopup('error', 'Gagal!', data.message, false);
                }
            });
    });

    // Logout
    const logoutIcon = document.getElementById('logoutIcon');
    const logoutIconMobile = document.getElementById('logoutIconMobile');
    const logoutBtn = document.getElementById('logoutBtn');

    function handleLogoutWithAnimation() {
        showSmallConfirmPopup(function () {
            animateLogoutSuccess();
            setTimeout(() => {
                fetch('../proses/logout.php')
                    .then(() => {
                        window.location.reload();
                    });
            }, 500);
        });
    }

    if (logoutIcon) {
        logoutIcon.addEventListener('click', handleLogoutWithAnimation);
    }

    if (logoutIconMobile) {
        logoutIconMobile.addEventListener('click', handleLogoutWithAnimation);
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function (e) {
            e.preventDefault();
            handleLogoutWithAnimation();
        });
    }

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

    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    let lastScroll = 0;
    let scrollTimeout;

    function handleNavbarScroll() {
        if (!navbar) return;

        const currentScroll = window.scrollY;

        if (currentScroll > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }

        if (currentScroll > lastScroll && currentScroll > 100) {
            navbar.style.transform = 'translateY(-100%)';
        } else {
            navbar.style.transform = 'translateY(0)';
        }

        lastScroll = currentScroll;

        clearTimeout(scrollTimeout);
        scrollTimeout = setTimeout(() => {
            if (navbar) navbar.style.transform = 'translateY(0)';
        }, 150);
    }

    let ticking = false;
    window.addEventListener('scroll', () => {
        if (!ticking) {
            requestAnimationFrame(() => {
                handleNavbarScroll();
                ticking = false;
            });
            ticking = true;
        }
    });

    handleNavbarScroll();

    // Hamburger menu toggle
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navMenu = document.getElementById('navMenu');

    if (hamburgerBtn && navMenu) {
        hamburgerBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            hamburgerBtn.classList.toggle('active');
            navMenu.classList.toggle('active');

            if (navMenu.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });

        const navLinks = navMenu.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                hamburgerBtn.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.style.overflow = '';
            });
        });

        document.addEventListener('click', function (event) {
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

    // Scroll reveal animations
    const scrollElements = document.querySelectorAll('.scroll-animate, .scroll-animate-img, .feature');

    const elementInView = (el, offset = 1.25) => {
        const elementTop = el.getBoundingClientRect().top;
        const elementBottom = el.getBoundingClientRect().bottom;
        return (
            elementTop <= (window.innerHeight || document.documentElement.clientHeight) / offset &&
            elementBottom >= 0
        );
    };

    const displayScrollElement = (element) => {
        element.classList.add('visible');
    };

    const hideScrollElement = (element) => {
        element.classList.remove('visible');
    };

    const handleScrollAnimation = () => {
        if (scrollElements.length === 0) return;

        scrollElements.forEach((el) => {
            if (elementInView(el, 1.25)) {
                displayScrollElement(el);
            } else {
                hideScrollElement(el);
            }
        });
    };

    window.addEventListener('scroll', () => {
        handleScrollAnimation();
    });

    handleScrollAnimation();

    // Tab animation
    const tabBtns = document.querySelectorAll('.tab-btn');
    const venueTitle = document.getElementById('venue-title');
    const venueDesc = document.getElementById('venue-desc');

    const tabContent = {
        owner: {
            title: 'Kelola venue lebih praktis dan menguntungkan.',
            desc: 'Sistem booking lapangan modern dengan jadwal realtime, pembayaran otomatis, dan pengelolaan venue yang mudah.'
        },
        renter: {
            title: 'Booking lapangan lebih mudah, cepat, dan dijamin aman.',
            desc: 'Temukan lapangan futsal terdekat, booking realtime, dan nikmati kemudahan pembayaran digital.'
        }
    };

    function switchTab(tabType) {
        if (!venueTitle || !venueDesc) return;

        venueTitle.style.transition = 'opacity 0.3s ease';
        venueDesc.style.transition = 'opacity 0.3s ease';
        venueTitle.style.opacity = '0';
        venueDesc.style.opacity = '0';

        setTimeout(() => {
            if (tabType === 'owner') {
                venueTitle.textContent = tabContent.owner.title;
                venueDesc.textContent = tabContent.owner.desc;
            } else if (tabType === 'renter') {
                venueTitle.textContent = tabContent.renter.title;
                venueDesc.textContent = tabContent.renter.desc;
            }

            venueTitle.style.opacity = '1';
            venueDesc.style.opacity = '1';
        }, 200);
    }

    if (tabBtns.length > 0) {
        tabBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                tabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const tabType = this.getAttribute('data-tab');
                switchTab(tabType);
            });
        });
    }

    // Typing animation
    const typingElement = document.getElementById('typingTestimonial');
    if (typingElement) {
        const originalText = typingElement.textContent.trim();
        let typingStarted = false;

        function startTypingAnimation() {
            if (typingStarted) return;
            typingStarted = true;

            typingElement.textContent = '';
            typingElement.classList.add('typing');

            let i = 0;

            function typeWriter() {
                if (i < originalText.length) {
                    typingElement.textContent += originalText.charAt(i);
                    i++;
                    setTimeout(typeWriter, 50);
                } else {
                    typingElement.classList.remove('typing');
                }
            }

            typeWriter();
        }

        const typingObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !typingStarted) {
                    startTypingAnimation();
                    typingObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });

        typingObserver.observe(typingElement);
    }

    
    function createAbstractParticles(testimonialLeft) {
        if (!testimonialLeft) return;
        
        const particleCount = 30;
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.className = 'particle-abstract';
            
            const randomX = Math.random() * 100;
            const randomY = Math.random() * 100;
            
            particle.style.left = randomX + '%';
            particle.style.top = randomY + '%';
            particle.style.position = 'absolute';
            
            const delay = Math.random() * 3;
            particle.style.animationDelay = delay + 's';
            
            testimonialLeft.appendChild(particle);
            
            setTimeout(() => {
                particle.remove();
            }, 3000);
        }
    }
    
    const testimonialLeft = document.querySelector('.testimonial-left');
    const testimonialSection = document.querySelector('.testimonial-section');
    
    if (testimonialLeft && testimonialSection) {
        let animationPlayed = false;
        let intervalId = null;
        
        const abstractObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting && !animationPlayed) {
                    testimonialLeft.classList.add('animate-abstract');
                    animationPlayed = true;
                    
                    setTimeout(() => {
                        createAbstractParticles(testimonialLeft);
                    }, 500);
                    
                    intervalId = setInterval(() => {
                        if (testimonialLeft && testimonialLeft.classList.contains('animate-abstract')) {
                            createAbstractParticles(testimonialLeft);
                        }
                    }, 8000);
                    
                    abstractObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });
        
        abstractObserver.observe(testimonialSection);
        
        window.addEventListener('beforeunload', () => {
            if (intervalId) {
                clearInterval(intervalId);
            }
        });
    }

    function setActiveNavLink() {
        const currentPath = window.location.pathname;
        const currentPage = currentPath.split('/').pop() || '../user/index.php';
        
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

    // Hero parallax
    const heroSection = document.querySelector('.hero');
    if (heroSection) {
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY;
            if (scrolled < window.innerHeight) {
                heroSection.style.backgroundPositionY = `${scrolled * 0.5}px`;
            }
        });
    }

    // Initialize
    updateNavbarForLoginStatus();

    setTimeout(() => {
        handleScrollAnimation();
    }, 100);
    
});