/**
 * Eazy Hospitality - Main Application Logic
 */

document.addEventListener("DOMContentLoaded", function () {
    // 0. Lazy-load homepage video metadata only when scrolled near viewport
    const lazyVideos = Array.from(document.querySelectorAll("video.lazy-home-video"));
    if (lazyVideos.length > 0 && "IntersectionObserver" in window) {
        const videoObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const video = entry.target;
                if (video.preload === "none") {
                    video.preload = "metadata";
                    if (video.readyState === 0 && video.paused) {
                        video.load();
                    }
                }
                observer.unobserve(video);
            });
        }, { rootMargin: "250px 0px" });

        lazyVideos.forEach((video) => videoObserver.observe(video));
    }

    // 1. Responsive Cover Logic
    const navbar = document.getElementById("headerHome");
    const menuToggle = document.getElementById("menu-toggle");
    const coverWeb = document.getElementById("coverWeb");

    if (coverWeb && typeof APP_CONFIG !== "undefined" && APP_CONFIG.apiImg) {
        const mediaQuery = window.matchMedia("(max-width: 900px)");
        const handleCoverChange = (mq) => {
            coverWeb.style.backgroundImage = mq.matches
                ? `url(${APP_CONFIG.apiImg}Cover00.jpg)`
                : `url(${APP_CONFIG.apiImg}Cover0.jpg)`;
        };
        handleCoverChange(mediaQuery);
        if (mediaQuery.addEventListener) {
            mediaQuery.addEventListener("change", handleCoverChange);
        } else if (mediaQuery.addListener) {
            mediaQuery.addListener(handleCoverChange);
        }
    }

    // 2. Sticky Navbar & Logo Dynamic Switching
    if (navbar) {
        const imgLogo = document.getElementById("imgLogo");
        const navLinks = Array.from(navbar.querySelectorAll(".nav-link"));
        const heroElement = document.querySelector("#carousel-home, .parallax-window, #hero.login, .login-bg-img, .car-hero-banner, .villa-hero-banner");
        const isHeroPage = Boolean(heroElement) || Boolean(typeof APP_CONFIG !== 'undefined' && APP_CONFIG.isHeroPage);
        const logoDark = `${APP_CONFIG.baseUrl}asset/img/mhi.png`;
        const logoLight = `${APP_CONFIG.baseUrl}asset/img/mhi_putih.png`;

        // Update active page indicators
        const currentCleanUrl = window.location.href.split('?')[0].replace(/\/+$/, '');
        navLinks.forEach(item => {
            const cleanItemUrl = item.href.replace(/\/+$/, '');
            if (cleanItemUrl === currentCleanUrl) {
                item.setAttribute("aria-current", "page");
            }
        });

        // Sync navbar styling with scroll position
        const updateNavbarState = () => {
            const isScrolled = window.pageYOffset > 50;
            if (!isHeroPage || isScrolled) {
                navbar.classList.add("stickyNav", "nav-solid");
                navbar.classList.remove("nav-transparent");
                if (imgLogo && !imgLogo.src.endsWith("mhi.png")) {
                    imgLogo.src = logoDark;
                }
            } else {
                navbar.classList.remove("stickyNav", "nav-solid");
                navbar.classList.add("nav-transparent");
                if (imgLogo && !imgLogo.src.endsWith("mhi_putih.png")) {
                    imgLogo.src = logoLight;
                }
            }
        };

        updateNavbarState();
        window.addEventListener('scroll', updateNavbarState, { passive: true });

        // Close mobile drawer when clicking outside or clicking nav links
        if (menuToggle) {
            document.addEventListener('click', (e) => {
                if (menuToggle.checked && !navbar.contains(e.target)) {
                    menuToggle.checked = false;
                }
            });

            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (menuToggle.checked) menuToggle.checked = false;
                });
            });
        }
    }

    // 3. Modals & UI Interactions
    const modal = document.getElementById("myModal");
    const descModal = document.getElementById("descModal");
    const inTheArea = document.getElementById("inTheArea");
    const projectMaps = document.getElementById("projectMaps");
    const exitMapsBtn = document.getElementById("exitMaps");
    const spans = Array.from(document.querySelectorAll(".cross-stand-alone, .btn-close-modal"));
    const detailsInfo = Array.from(document.getElementsByClassName("detailsInfo"));
    const modelContent = Array.from(document.getElementsByClassName("modal-content"));
    const modalImageDialogs = Array.from(document.getElementsByClassName("modal-dialogCustom"));
    const roomImages = Array.from(document.getElementsByClassName("myImg"));

    const closeAllModals = () => {
        if (modal) modal.style.display = "none";
        if (descModal) {
            descModal.style.display = "none";
            const descCards = descModal.querySelectorAll(".modal-content");
            descCards.forEach(card => {
                card.classList.remove("active");
                card.style.display = "none";
            });
        }
        if (inTheArea) inTheArea.style.display = "none";
        if (projectMaps) projectMaps.style.display = "none";
        modalImageDialogs.forEach(dialog => { dialog.style.display = "none"; });
        document.body.classList.remove("modal-open");
        const mainContent = document.getElementById('mainContent');
        if (mainContent) mainContent.style.zIndex = "";
    };

    // Close button event listeners
    spans.forEach(span => {
        span.addEventListener("click", function (e) {
            e.stopPropagation();
            closeAllModals();
        });
    });

    // Backdrop dismissal (click outside content)
    [modal, descModal, inTheArea, projectMaps].forEach(m => {
        if (!m) return;
        m.addEventListener("click", function (e) {
            if (e.target === this || e.target.classList.contains("modal-dialogCustom")) {
                closeAllModals();
            }
        });
    });

    // Escape key dismissal
    document.addEventListener("keydown", function (e) {
        if (e.key === "Escape" || e.key === "Esc") {
            closeAllModals();
        }
    });

    // Exit Maps button handler
    if (exitMapsBtn && projectMaps) {
        exitMapsBtn.addEventListener("click", function (e) {
            e.preventDefault();
            closeAllModals();
        });
    }

    // Room Details Info Modal
    detailsInfo.forEach(info => {
        info.addEventListener("click", function (e) {
            e.preventDefault();
            if (!descModal) return;
            const roomId = this.id;
            const descCards = descModal.querySelectorAll(".modal-content");
            let found = false;
            descCards.forEach(card => {
                if (card.id === roomId || card.id === `desc-${roomId}` || card.dataset.roomId === roomId) {
                    card.classList.add("active");
                    card.style.display = "flex";
                    found = true;
                } else {
                    card.classList.remove("active");
                    card.style.display = "none";
                }
            });
            if (found) {
                descModal.style.display = "flex";
                document.body.classList.add("modal-open");
            }
        });
    });

    // Room Images Gallery Modal
    roomImages.forEach(img => {
        img.addEventListener("click", function (e) {
            e.preventDefault();
            if (!modal) return;
            modal.style.display = "flex";
            document.body.classList.add("modal-open");
            let targetDialog = null;
            modalImageDialogs.forEach(dialog => {
                if (dialog.id === this.id) {
                    dialog.style.display = "flex";
                    targetDialog = dialog;
                } else {
                    dialog.style.display = "none";
                }
            });

            // Re-sync carousel slide position
            if (targetDialog && window.bootstrap && bootstrap.Carousel) {
                const carouselEl = targetDialog.querySelector(".carousel");
                if (carouselEl) {
                    const inst = bootstrap.Carousel.getOrCreateInstance(carouselEl);
                    inst.to(0);
                }
            }
        });
    });

    // 4. Read More Buttons
    const readMoreBtns = document.getElementsByClassName("readMoreBtn");
    if (readMoreBtns[0]) {
        readMoreBtns[0].addEventListener("click", (e) => {
            e.preventDefault();
            if (modal) {
                modal.style.display = "flex";
                document.body.classList.add("modal-open");
            }
        });
    }
    if (readMoreBtns[1]) {
        readMoreBtns[1].addEventListener("click", (e) => {
            e.preventDefault();
            if (inTheArea) {
                inTheArea.style.display = "flex";
                document.body.classList.add("modal-open");
            }
        });
    }

    // 5. Universal Password Visibility Toggles
    const passwordToggleBtns = document.querySelectorAll('.password-toggle-btn, #togglePassword');
    passwordToggleBtns.forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const container = this.closest('.inputBox') || this.parentElement;
            const input = container ? container.querySelector('input[type="password"], input[type="text"]') : null;
            if (!input) return;

            const isCurrentlyPassword = input.type === 'password';
            input.type = isCurrentlyPassword ? 'text' : 'password';
            const icon = this.querySelector('i') || this;
            icon.classList.toggle('bi-eye', isCurrentlyPassword);
            icon.classList.toggle('bi-eye-slash', !isCurrentlyPassword);
        });
    });

    // 5b. Multi-Step Registration Wizard
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const pane1 = document.getElementById('stepPane1');
        const pane2 = document.getElementById('stepPane2');
        const node1 = document.getElementById('stepNode1');
        const node2 = document.getElementById('stepNode2');
        const badge1 = document.getElementById('stepBadge1');
        const connector = document.getElementById('stepConnector');
        const subtitle = document.getElementById('stepSubtitle');
        const btnToStep2 = document.getElementById('btnToStep2');
        const btnBackToStep1 = document.getElementById('btnBackToStep1');

        // Step 1 Fields
        const idKtp = document.getElementById('regIdKtp');
        const customerName = document.getElementById('regCustomerName');
        const phone = document.getElementById('regPhone');
        const errorIdKtp = document.getElementById('errorIdKtp');
        const errorCustomerName = document.getElementById('errorCustomerName');
        const errorPhone = document.getElementById('errorPhone');

        // Step 2 Fields
        const email = document.getElementById('regEmail');
        const password = document.getElementById('regPassword');
        const repassword = document.getElementById('regRepassword');
        const errorEmail = document.getElementById('errorEmail');
        const errorPassword = document.getElementById('errorPassword');
        const errorRepassword = document.getElementById('errorRepassword');

        const goToStep2 = () => {
            if (!pane1 || !pane2) return;
            pane1.classList.remove('active');
            pane2.classList.add('active');
            if (node1) {
                node1.classList.remove('active');
                node1.classList.add('completed');
            }
            if (badge1) badge1.innerHTML = '<i class="bi bi-check-lg"></i>';
            if (connector) connector.classList.add('completed');
            if (node2) node2.classList.add('active');
            if (subtitle) subtitle.textContent = "Step 2 of 2: Security & Credentials";
            if (email) email.focus();
        };

        const goToStep1 = () => {
            if (!pane1 || !pane2) return;
            pane2.classList.remove('active');
            pane1.classList.add('active');
            if (node2) node2.classList.remove('active');
            if (connector) connector.classList.remove('completed');
            if (node1) {
                node1.classList.remove('completed');
                node1.classList.add('active');
            }
            if (badge1) badge1.textContent = '1';
            if (subtitle) subtitle.textContent = "Step 1 of 2: Personal Information";
            if (idKtp) idKtp.focus();
        };

        // Helper to show/clear field error feedback with input highlights
        const showFieldError = (input, errorEl) => {
            if (input) input.classList.add('is-invalid');
            if (errorEl) errorEl.classList.remove('d-none');
        };

        const clearFieldError = (input, errorEl) => {
            if (input) input.classList.remove('is-invalid');
            if (errorEl) errorEl.classList.add('d-none');
        };

        // Live input clearance of errors
        [idKtp, customerName, phone, email, password, repassword].forEach(input => {
            if (input) {
                input.addEventListener('input', () => {
                    input.classList.remove('is-invalid');
                    const fieldGroup = input.closest('.form-group-field') || input.closest('.inputBox') || input.parentElement;
                    const err = fieldGroup ? fieldGroup.querySelector('.field-error-feedback') : null;
                    if (err) err.classList.add('d-none');
                });
            }
        });

        if (btnToStep2) {
            btnToStep2.addEventListener('click', () => {
                let isValid = true;
                let firstInvalid = null;

                if (!idKtp.value.trim() || idKtp.value.trim().length < 4) {
                    showFieldError(idKtp, errorIdKtp);
                    if (!firstInvalid) firstInvalid = idKtp;
                    isValid = false;
                } else {
                    clearFieldError(idKtp, errorIdKtp);
                }

                if (!customerName.value.trim()) {
                    showFieldError(customerName, errorCustomerName);
                    if (!firstInvalid) firstInvalid = customerName;
                    isValid = false;
                } else {
                    clearFieldError(customerName, errorCustomerName);
                }

                const cleanPhone = phone.value.replace(/\D/g, '');
                if (!cleanPhone || cleanPhone.length < 8) {
                    showFieldError(phone, errorPhone);
                    if (!firstInvalid) firstInvalid = phone;
                    isValid = false;
                } else {
                    clearFieldError(phone, errorPhone);
                }

                if (isValid) {
                    goToStep2();
                } else if (firstInvalid) {
                    firstInvalid.focus();
                }
            });
        }

        if (btnBackToStep1) {
            btnBackToStep1.addEventListener('click', () => {
                goToStep1();
            });
        }

        registerForm.addEventListener('submit', (e) => {
            let isValid = true;
            let firstInvalid = null;
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

            if (!email.value.trim() || !emailRegex.test(email.value.trim())) {
                showFieldError(email, errorEmail);
                if (!firstInvalid) firstInvalid = email;
                isValid = false;
            } else {
                clearFieldError(email, errorEmail);
            }

            if (!password.value || password.value.length < 8) {
                showFieldError(password, errorPassword);
                if (!firstInvalid) firstInvalid = password;
                isValid = false;
            } else {
                clearFieldError(password, errorPassword);
            }

            if (!repassword.value || repassword.value !== password.value) {
                showFieldError(repassword, errorRepassword);
                if (!firstInvalid) firstInvalid = repassword;
                isValid = false;
            } else {
                clearFieldError(repassword, errorRepassword);
            }

            if (!isValid) {
                e.preventDefault();
                if (firstInvalid) firstInvalid.focus();
            }
        });

        // If server re-rendered with password errors, automatically jump to step 2
        const serverAlert = document.getElementById('serverValidationAlert');
        if (serverAlert && serverAlert.textContent.toLowerCase().includes('password')) {
            goToStep2();
        }
    }

    // 6. Check-in/out Date Labels
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const formatDate = (val) => {
        if (!val) return '';
        const parts = val.split("-");
        if (parts.length === 3) {
            const monthIdx = Number(parts[1]) - 1;
            const monthName = months[monthIdx] || parts[1];
            if (parts[0].length === 4) {
                return `${parts[2]}-${monthName}-${parts[0]}`;
            }
            return `${parts[0]}-${monthName}-${parts[2]}`;
        }
        return val;
    };

    const updateDateLabel = (input, labelId) => {
        if (!input) return;
        const handler = () => {
            const label = document.getElementById(labelId);
            if (label && input.value) {
                label.textContent = formatDate(input.value);
            }
        };
        input.addEventListener('change', handler);
        input.addEventListener('input', handler);
        if (window.jQuery) {
            window.jQuery(input).on('changeDate', handler);
        }
    };

    updateDateLabel(document.querySelector(".checkInInput, #checkin"), "checkinLabel");
    updateDateLabel(document.querySelector(".checkoutInput, #checkout"), "checkoutLabel");

    // 7. Tabs logic
    const radioBtns = document.querySelectorAll(".tabs__radio");
    const tabContents = document.querySelectorAll(".tabs__content");
    radioBtns.forEach((radio, index) => {
        radio.addEventListener("change", function () {
            if (this.checked) {
                tabContents.forEach((content, i) => {
                    content.style.display = i === index ? "flex" : "none";
                });
            }
        });
    });

    // 8. Profile Page Specific Logic
    const editBtn = document.getElementsByClassName("editBtn")[0];
    const editBankBtn = document.getElementsByClassName("editBtn")[1];
    const genderCancel = document.getElementById("genderCancel");
    const bankCancel = document.getElementById("bankCancel");
    const bankBtn = document.getElementById("bankBtn");
    const tekanBtn = document.getElementById("tekan");

    if (editBtn && genderCancel) {
        editBtn.addEventListener('click', function () {
            this.style.display = 'none';
            genderCancel.style.display = 'flex';
            document.getElementById("genderChange").style.display = "none";
            const genderDiv = document.getElementById("gender");
            genderDiv.style.cssText = "margin-top:10px; width:100%; display:flex; justify-content:space-between;";
        });

        genderCancel.addEventListener("click", function () {
            this.style.display = 'none';
            editBtn.style.display = 'flex';
            document.getElementById("genderChange").style.display = "block";
            document.getElementById("gender").style.display = "none";
        });
    }

    if (editBankBtn && bankCancel) {
        const bankInputs = document.querySelectorAll(".inputBank");
        const banksTitle = document.querySelectorAll(".banks > span");
        const banksValue = document.querySelectorAll(".banks p");

        editBankBtn.addEventListener('click', function () {
            this.style.display = 'none';
            bankInputs.forEach(el => el.style.display = "block");
            banksTitle.forEach(el => el.style.display = "none");
            banksValue.forEach(el => el.style.display = "none");
            if (bankBtn) bankBtn.style.display = "flex";
            bankCancel.style.display = "flex";
        });

        bankCancel.addEventListener("click", function () {
            this.style.display = "none";
            editBankBtn.style.display = "flex";
            if (bankBtn) bankBtn.style.display = "none";
            bankInputs.forEach(el => el.style.display = "none");
            banksTitle.forEach(el => el.style.display = "block");
            banksValue.forEach(el => el.style.display = "block");
        });
    }

    const submitBankForm = document.getElementById("submitBank");
    if (bankBtn && submitBankForm) {
        bankBtn.onclick = () => submitBankForm.submit();
    }
    const genderForm = document.getElementById("gender");
    if (tekanBtn && genderForm) {
        tekanBtn.onclick = () => genderForm.submit();
    }

    // 9. Banner Actions
    const banner2 = document.querySelector(".banner_2");
    if (banner2) {
        banner2.onclick = () => window.open("https://wa.me/6281139617176");
    }

    // 10. Terms and Conditions
    const acceptTnC = document.getElementById("acceptTnC");
    const agreeBtn = document.getElementById("agreeBtn");
    if (acceptTnC && agreeBtn) {
        acceptTnC.addEventListener('click', function () {
            this.value = this.checked ? "1" : "0";
            agreeBtn.disabled = !this.checked;
        });
        agreeBtn.onclick = () => document.getElementById("tncSubmit").submit();
    }
});

// Global functions (if needed outside DOMContentLoaded)
function openFileInput() {
    const imageInput = document.getElementById('imageInput');
    if (imageInput) imageInput.click();
}

function displayImage() {
    const imageInput = document.getElementById('imageInput');
    const displayedImage = document.getElementById('displayedImage');
    if (!imageInput || !displayedImage) return;
    
    const file = imageInput.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => displayedImage.src = e.target.result;
        reader.readAsDataURL(file);
    } else {
        displayedImage.src = '';
    }
}

// Map initialization
function initMap(id) {
    const locationDatas = [
        [{ latitude: -8.769971741224165, longitude: 115.21999729860332 }],
        [{ latitude: -8.79255909487456, longitude: 115.14486252736965 }],
        [{ latitude: -8.660694788321207, longitude: 115.13940745807355 }]
    ];
    
    const idx = id == 5 ? 0 : (id == 4 ? 1 : 2);
    const myLatLng = {
        lat: locationDatas[idx][0].latitude,
        lng: locationDatas[idx][0].longitude
    };
    
    const mapElement = document.getElementById("gmp-map");
    if (!mapElement) return;

    const mapView = new google.maps.Map(mapElement, {
        zoom: 14,
        center: myLatLng,
        fullscreenControl: false,
        zoomControl: true,
        streetViewControl: false
    });
    
    new google.maps.Marker({
        position: myLatLng,
        map: mapView,
        title: "My location"
    });
}

/**
 * Google Maps Callback Wrapper
 */
function startInitMap() {
    if (typeof initMap === "function" && APP_CONFIG.projectId) {
        initMap(APP_CONFIG.projectId);
    }
}
