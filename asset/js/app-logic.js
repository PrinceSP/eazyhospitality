/**
 * Eazy Hospitality - Main Application Logic
 */

document.addEventListener("DOMContentLoaded", function () {
    // 1. Header & Logo Responsive Logic
    const logo1 = document.getElementById("coverZeroLogo1");
    const logo2 = document.getElementById("coverZeroLogo2");
    const navbar = document.getElementById("headerHome");
    const elementToRemove = document.getElementById("logoImg");
    const menuToggle = document.getElementById("menu-toggle");
    const titleMain = document.getElementsByClassName("titleMainhehe");
    const royalTulip = document.getElementsByClassName("royalTulip");
    const coverWeb = document.getElementById("coverWeb");
    const mediaQuery = window.matchMedia("(max-width: 900px)");

    const arrTitle = Array.from(titleMain);
    const imgsTulip = Array.from(royalTulip);

    function handleMediaQueryChange(mq) {
        if (!navbar || !logo1 || !logo2) return;

        if (mq.matches) {
            if (elementToRemove && elementToRemove.parentNode === navbar) {
                navbar.removeChild(elementToRemove);
            }
            logo1.style.cssText = "height: 75px; width: 75px; position: absolute; top: 40%; left: 5%;";
            logo2.style.cssText = "height: 75px; width: 75px; position: absolute; top: 40%; left: 20%;";
            if (coverWeb) coverWeb.style.backgroundImage = `url(${APP_CONFIG.apiImg}Cover00.jpg)`;
            arrTitle.forEach(item => item.style.fontSize = "1.25rem");
            imgsTulip.forEach(item => item.style.cssText = "height:100px;width:100px;position:absolute;top:1%;left:40%;");
        } else {
            if (elementToRemove && menuToggle) {
                navbar.insertBefore(elementToRemove, menuToggle);
            }
            logo1.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 40%;";
            logo2.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 50%;";
            if (coverWeb) coverWeb.style.backgroundImage = `url(${APP_CONFIG.apiImg}Cover0.jpg)`;
            arrTitle.forEach(item => item.style.fontSize = "2.5rem");
        }
    }

    if (mediaQuery) {
        handleMediaQueryChange(mediaQuery);
        mediaQuery.addListener(handleMediaQueryChange);
    }

    // 2. Sticky Navbar & Logo Toggle
    if (navbar) {
        const imgLogo = document.getElementById("imgLogo");
        const itemMenu = document.getElementsByClassName("nav-link");
        const sticky = navbar.offsetTop;
        const navLinks = Array.from(itemMenu);

        const isProfilePage = APP_CONFIG.currentUrl === APP_CONFIG.profileUrl;
        const logoDark = `${APP_CONFIG.baseUrl}asset/img/mhi.png`;
        const logoLight = `${APP_CONFIG.baseUrl}asset/img/mhi_putih.png`;

        if (imgLogo) {
            imgLogo.src = isProfilePage ? logoDark : logoLight;
        }

        navLinks.forEach(item => {
            item.style.color = isProfilePage ? '#000' : '#fff';
            if (item.href === window.location.href) {
                item.setAttribute("aria-current", "page");
            }
        });

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > sticky) {
                navLinks.forEach(item => item.style.color = "#000");
                if (imgLogo) imgLogo.src = logoDark;
                navbar.classList.add("stickyNav");
            } else {
                navLinks.forEach(item => item.style.color = isProfilePage ? '#000' : '#fff');
                if (imgLogo) imgLogo.src = isProfilePage ? logoDark : logoLight;
                navbar.classList.remove("stickyNav");
            }
        }, { passive: true });
    }

    // 3. Modals & UI Interactions
    const modal = document.getElementById("myModal");
    const descModal = document.getElementById("descModal");
    const inTheArea = document.getElementById("inTheArea");
    const spans = Array.from(document.getElementsByClassName("cross-stand-alone"));
    const detailsInfo = Array.from(document.getElementsByClassName("detailsInfo"));
    const modelContent = Array.from(document.getElementsByClassName("modal-content"));
    const modalImageDialogs = Array.from(document.getElementsByClassName("modal-dialogCustom"));
    const roomImages = Array.from(document.getElementsByClassName("myImg"));

    const closeAllModals = () => {
        if (modal) modal.style.display = "none";
        if (descModal) descModal.style.display = "none";
        if (inTheArea) inTheArea.style.display = "none";
        const mainContent = document.getElementById('mainContent');
        if (mainContent) mainContent.style.zIndex = 1;
    };

    spans.forEach(span => {
        span.onclick = closeAllModals;
    });

    detailsInfo.forEach(info => {
        info.addEventListener("click", function () {
            document.getElementById('mainContent').style.zIndex = 5;
            if (descModal) descModal.style.display = "flex";
            modelContent.forEach(item => {
                item.style.display = (item.id === this.id) ? "flex" : "none";
            });
        });
    });

    roomImages.forEach(img => {
        img.addEventListener("click", function () {
            if (modal) modal.style.display = "flex";
            document.getElementById('mainContent').style.zIndex = 5;
            modalImageDialogs.forEach(dialog => {
                dialog.style.display = (dialog.id === this.id) ? "flex" : "none";
            });
        });
    });

    // 4. Read More Buttons
    const readMoreBtns = document.getElementsByClassName("readMoreBtn");
    if (readMoreBtns[0]) {
        readMoreBtns[0].addEventListener("click", (e) => {
            e.preventDefault();
            if (modal) modal.style.display = "flex";
            document.getElementById('mainContent').style.zIndex = 5;
        });
    }
    if (readMoreBtns[1]) {
        readMoreBtns[1].addEventListener("click", (e) => {
            e.preventDefault();
            if (inTheArea) inTheArea.style.display = "flex";
            document.getElementById('mainContent').style.zIndex = 5;
        });
    }

    // 5. Password Toggle
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#passwords');
    if (togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('bi-eye');
        });
    }

    // 6. Check-in/out Date Labels
    const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
    const formatDate = (val) => {
        const parts = val.split("-");
        if (parts.length < 2) return val;
        const monthIdx = Number(parts[1]) - 1;
        parts[1] = months[monthIdx];
        return parts.join('-');
    };

    const checkInInput = document.getElementsByClassName("checkInInput")[0];
    if (checkInInput) {
        checkInInput.onchange = (e) => {
            const label = document.getElementById("checkinLabel");
            if (label) label.textContent = formatDate(e.target.value);
        };
    }

    const checkOutInput = document.getElementsByClassName("checkoutInput")[0];
    if (checkOutInput) {
        checkOutInput.onchange = (e) => {
            const label = document.getElementById("checkoutLabel");
            if (label) label.textContent = formatDate(e.target.value);
        };
    }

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

    if (bankBtn) {
        bankBtn.onclick = () => document.getElementById("submitBank").submit();
    }
    if (tekanBtn) {
        tekanBtn.onclick = () => document.getElementById("gender").submit();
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
