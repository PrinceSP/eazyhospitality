<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Eazy Hospitality">
  <meta name="author" content="Prince Siachin Pasombaran">
  <title>Eazy Hospitality</title>

  <!-- Favicons -->
  <link rel="shortcut icon" href="<?= base_url() ?>/asset/img/singlemhi.png" type="image/x-icon">
  <link href='https://fonts.googleapis.com/css?family=Quicksand' rel='stylesheet'>
  <link href="https://fonts.googleapis.com/css?family=Gochi+Hand|Montserrat:300,400,700" rel="stylesheet">

  <!-- COMMON CSS -->
  <link href="<?= base_url() ?>/asset/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>/asset/css/style.css" rel="stylesheet">
  <link href="<?= base_url() ?>/asset/css/vendors.css" rel="stylesheet">
  <!-- CUSTOM CSS -->
  <link href="<?= base_url() ?>/asset/css/custom.css" type="text/css" rel="stylesheet">

  <script type="text/javascript" defer>
    document.addEventListener("DOMContentLoaded", function(e) {
      e.preventDefault();

      const logo1 = document.getElementById("coverZeroLogo1");
      const logo2 = document.getElementById("coverZeroLogo2");
      const navbar = document.getElementById("headerHome");
      const elementToRemove = document.getElementById("logoImg");
      const menuToggle = document.getElementById("menu-toggle");
      const menuDropdown = document.getElementsByClassName("menu");
      const titleMain = document.getElementsByClassName("titleMainhehe");
      const royalTulip = document.getElementsByClassName("royalTulip");
      const coverWeb = document.getElementById("coverWeb");
      const mediaQuery = window.matchMedia("(max-width: 900px)");
      const arr = [].slice.call(titleMain);
      const imgs = [].slice.call(royalTulip);
      arr.map(item=>{
        item.style.fontSize = "2.5rem";
      })
      imgs.map(item=>{
        item.style.cssText = "height:160px;width:160px;position:absolute;top:-10px;left:45%;"
      })

      function handleMediaQueryChange(mediaQuery) {
        if (mediaQuery.matches) {
          navbar.removeChild(elementToRemove);
          logo1.style.cssText = "height: 75px; width: 75px; position: absolute; top: 40%; left: 5%;";
          logo2.style.cssText = "height: 75px; width: 75px; position: absolute; top: 40%; left: 20%;";
          coverWeb.style.backgroundImage = "url(https://dev-eazy.ipnet.co.id/images/project/Cover00.jpg)";
          arr.map(item=>{
            item.style.fontSize = "1.25rem";
          })
          imgs.map(item=>{
            item.style.cssText = "height:100px;width:100px;position:absolute;top:1%;left:40%;"
          })
          // console.log("Viewport matches the media query.");
        } else {
          navbar.insertBefore(elementToRemove, menuToggle);
          logo1.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 40%;";
          logo2.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 50%;";
          coverWeb.style.backgroundImage = "url(https://dev-eazy.ipnet.co.id/images/project/Cover0.jpg)";
          arr.map(item=>{
            item.style.fontSize = "2.5rem";
          })
          // console.log("Viewport does not match the media query.");
        }
      }

      if (mediaQuery) {
        handleMediaQueryChange(mediaQuery);
        mediaQuery.addListener(handleMediaQueryChange);
      }
    });
  </script>

  <script defer>
   document.addEventListener("DOMContentLoaded", function(e) {
    e.preventDefault();
    const navbar = document.getElementById("headerHome");
    const imgLogo = document.getElementById("imgLogo");
    const itemMenu = document.getElementsByClassName("nav-link");
    const sticky = navbar.offsetTop;
    const arr = [].slice.call(itemMenu);

    imgLogo.src = "<?= current_url() == base_url("profile") ? base_url('asset/img/mhi.png') : base_url('asset/img/mhi_putih.png') ?>";
    arr.map(item=>{
      item.style.color="<?= current_url() == base_url("profile") ? '#000' : '#fff'; ?>";
    })

    arr.forEach(item=>{
      if (item.attributes.href.baseURI === window.location.href) {
        item.setAttribute("aria-current","page")
      }
    })

    window.addEventListener('scroll', () => {
      if (window.pageYOffset > sticky) {
        arr.map(item=>{
          item.style.color="#000";
        })
        imgLogo.src = "<?=base_url('asset/img/mhi.png'); ?>";
        navbar.classList.add("stickyNav");
        navbar.classList.remove("sticky");
      } else {
        arr.map(item=>{
          item.style.color="<?= current_url() == base_url("profile") ? '#000' : '#fff'; ?>";
        })
        imgLogo.src = "<?= current_url() == base_url("profile") ? base_url('asset/img/mhi.png') : base_url('asset/img/mhi_putih.png'); ?>";
        navbar.classList.remove("stickyNav");
        navbar.classList.remove("sticky");
      }
    }, { passive: true });
  });
  </script>
</head>
<body style="background-color: <?= current_url() == base_url("profile") ? '#fff' : '#f9f9f9'; ?>">
  <div id="preloader">
    <div class="sk-spinner sk-spinner-wave">
      <div class="sk-rect1"></div>
      <div class="sk-rect2"></div>
      <div class="sk-rect3"></div>
      <div class="sk-rect4"></div>
      <div class="sk-rect5"></div>
    </div>
  </div><!-- End Preload -->

  <section id="headerHome" class="top-nav">
    <a id="logoImg" href="<?= base_url() ?>">
      <img id="imgLogo" style="height:60px;width:100px;margin-left:70px;z-index:1000;" alt="EAZY HOSPITALITY" data-retina="true">
    </a>
    <input id="menu-toggle" type="checkbox" />
    <label class='menu-button-container' for="menu-toggle">
      <div class='menu-button'></div>
    </label>
    <ul class="menu">
      <?php
      if ($this->session->userdata('token') != "") {
        echo '
          <li class="submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url() . '">Home</a></li>
          <li class="submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url('myproperty') . '">My Property</a></li>
          <li class="submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url('profile') . '">Profile</a></li>
          <li class="submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url('mybooking') . '">My Booking</a></li>
          <li class="submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url("login/logout") . '">Sign Out</a></li>
        ';
      } else {
        echo '
          <li class="dropdown submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url('login') . '">Member</a></li>
          <li class="dropdown submenu"><a style="font-family:Quicksand !important; font-size:1rem; font-weight:700 !important;" class="nav-link" href="' . base_url('register') . '">Non Member</a></li>
        ';
      }
      ?>
    </ul>
  </section>
    <!-- load content -->
    <?= $content ?>

    <!-- End main -->
  <?php
  // var_dump($this->uri->segment('3'));
    if (current_url() == base_url('profile') || current_url() == base_url('login')) {
      echo NULL;
   } else{?>
  <footer>
      <div class="container">
          <div class="row">
              <div class="col-md-6">
                  <h3>Contact us</h3>
                  <a href="https://api.whatsapp.com/send?phone=+6281977171718&text=Halo, I Need More Information" target="_blank">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                      <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z"/>
                    </svg> +62 819-77-1717-18
                  </a>
                  <br/>
                  <br/>
                  <a href="tel:+6281977171718">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-inbound" viewBox="0 0 16 16">
                      <path d="M15.854.146a.5.5 0 0 1 0 .708L11.707 5H14.5a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 1 0v2.793L15.146.146a.5.5 0 0 1 .708 0zm-12.2 1.182a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z"/>
                    </svg> +62 819-77-1717-18
                  </a>
                  <br/>
                  <br/>
                  <a href="mailto:info@eazyproperty.co.id">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                      <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z"/>
                    </svg> info@eazyproperty.co.id
                  </a>
              </div>
              <div class="col-md-3">
                  <h3>ABOUT US</h3>
                  <ul>
                      <li><a href="https://indonesiajamansekarang.co.id/project" target='blank'>Eazy Property</a></li>
                      <li><a href="https://indonesiajamansekarang.co.id/hotbiz" target='blank'>HOTBIZ</a></li>
                      <li><a href="<?= base_url('faq') ?>">FAQ</a></li>
                      <li><a href="<?= base_url('tac') ?>">Terms and Condition</a></li>
                  </ul>
              </div>
              <div class="col-md-3">
                  <h3>DISCOVER</h3>
                  <ul>
                      <li><a href="#hotels">Our Hotels</a></li>
                      <li><a href="#bali">Bali</a></li>
                      <li><a href="#eazy">Video Gallery</a></li>
                      <li><a href="https://www.youtube.com/@indonesiajamansekarang" target="blank">Testimonies</a></li>
                  </ul>
              </div>
          </div><!-- End row -->
          <div class="row">
              <div class="col-md-12">
                  <div id="social_footer">
                      <p>© Eazy Hospitality 2023</p>
                  </div>
              </div>
          </div>
      </div><!-- End container -->
  </footer><!-- End footer -->
<?php } ?>
    <div id="toTop"></div><!-- Back to top button -->

    <!-- Sign In Popup -->
    <div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">
        <div class="small-dialog-header">
            <h3>Sign In</h3>
        </div>
        <form method="post" action="<?= base_url('login/logpros') ?>">
            <div class="sign-in-wrapper">
                <div class="form-group">
                    <label>Email</label>
                    <input type="text" class="form-control" name="email" id="email">
                    <i class="icon_mail_alt"></i>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" class="form-control" name="password" id="password" value="">
                    <i class="icon_lock_alt"></i>
                </div>
                <div class="clearfix add_bottom_15">
                    <div class="checkboxes float-left">
                        <input id="remember-me" type="checkbox" name="check">
                        <label for="remember-me">Remember Me</label>
                    </div>
                    <div class="float-right"><a id="forgot" href="javascript:void(0);">Forgot Password?</a></div>
                </div>
                <div class="text-center"><input type="submit" value="Log In" class="btn_login"></div>
                <div class="text-center">
                    Don’t have an account? <a href="javascript:void(0);">Sign Up</a>
                </div>
                <div id="forgot_pw">
                    <div class="form-group">
                        <label>Please confirm your email below</label>
                        <input type="email" class="form-control" name="email_forgot" id="email_forgot">
                        <i class="icon_mail_alt"></i>
                    </div>
                    <p>You will receive an email containing a link allowing you to reset your password to a new preferred one.</p>
                    <div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
                </div>
            </div>
        </form><!-- form -->
    </div><!-- /Sign In Popup -->

    <!-- Common scripts -->
    <script src="<?= base_url() ?>/asset/js/jquery-2.2.4.min.js"></script>
    <script src="<?= base_url() ?>/asset/js/common_scripts_min.js"></script>
    <script src="<?= base_url() ?>/asset/js/functions.js"></script>
    <script src="https://kit.fontawesome.com/ae07725800.js" crossorigin="anonymous"></script>

    <script>
      // Get the modal
      const modal = document.getElementById("myModal");
      const descModal = document.getElementById("descModal");
      const inTheArea = document.getElementById("inTheArea");
      const projectMaps = document.getElementById("projectMaps");
      const img = document.getElementsByClassName("myImg");
      const detailsInfo = document.getElementsByClassName("detailsInfo");
      const modalImg = document.getElementById("img01");
      const modelContent = document.getElementsByClassName("modal-content");
      const modalImage = document.getElementsByClassName("modal-dialogCustom");
      const imageRoom = [].slice.call(img);
      const modalImages = [].slice.call(modalImage);
      const infos = [].slice.call(detailsInfo);
      const mmodel = [].slice.call(modelContent);
      const span = document.getElementsByClassName("cross-stand-alone");
      const spans =[].slice.call(span);
      infos.map(detailsDesc=>{
        detailsDesc.addEventListener("click", function(){
          document.getElementById('mainContent').style.zIndex=5;
          descModal.style.display = "flex";
          mmodel.map(items=>{
            if (items.id===this.id) {
              spans.map(spanItem=>{
                spanItem.onclick = function() {
                  descModal.style.display = "none";
                  document.getElementById('mainContent').style.zIndex=5;
                };
              })
              items.style.display = "flex";
            }else{
              items.style.display = "none";
            }
          })
        });
      })
      imageRoom.map(item=>{
        item.addEventListener("click", function(){
          modal.style.display = "flex";
          document.getElementById('mainContent').style.zIndex=5;
          modalImages.map(items=>{
            if (items.id===this.id) {
              spans.map(spanItem=>{
                spanItem.onclick = function() {
                  modal.style.display = "none";
                  document.getElementById('mainContent').style.zIndex=5;
                };
              })
              items.style.display = "flex";
            }else{
              items.style.display = "none";
            }
          })
        });
      })
    </script>
    <script>
      document.getElementsByClassName("readMoreBtn")[0].addEventListener("click", function(e){
        e.preventDefault()
        modal.style.display = "flex";
        document.getElementById('mainContent').style.zIndex=5;
      })
      document.getElementsByClassName("readMoreBtn")[1].addEventListener("click", function(e){
        e.preventDefault()
        inTheArea.style.display = "flex";
        document.getElementById('mainContent').style.zIndex=5;
      })
      // document.getElementsByClassName("readMoreBtn")[2].addEventListener("click", function(e){
      //   e.preventDefault()
      //   projectMaps.style.display = "block";
      //   document.getElementById('mainContent').style.zIndex=5;
      // })
      // document.getElementById("exitMaps").addEventListener("click", function(e){
      //   e.preventDefault()
      //   projectMaps.style.display = "none";
      //   document.getElementById('mainContent').style.zIndex=1;
      // })
      span[0].onclick = function() {
        modal.style.display = "none";
        extrustProperty.style.display = "none";
        document.getElementById('mainContent').style.zIndex=1;
      };
      span[1].onclick = function() {
        inTheArea.style.display = "none";
        document.getElementById('mainContent').style.zIndex=1;
      };

      // document.getElementById("gmp-arrow").addEventListener('click',function(e){
      //   if(this.dataset.clicked){
      //     this.removeAttribute("data-clicked");
      //     this.classList.add('toggleMapDescRight')
      //     this.classList.remove('toggleMapDescLeft')
      //     document.getElementById('gmp-desc').style.width="0%";
      //     document.getElementById('gmp-map').style.width="100%"
      //   }else{
      //     this.setAttribute("data-clicked", "true");
      //     this.classList.remove('toggleMapDescRight')
      //     this.classList.add('toggleMapDescLeft')
      //     document.getElementById('gmp-desc').style.width="30%";
      //     document.getElementById('gmp-map').style.width="70%"
      //   }
      // })
      // }));
    </script>

    <!-- <script>
      document.querySelector('[name="other"]').addEventListener('change',function(e){
        e.preventDefault();
        const textArea = document.getElementById("message_contact")
        // console.log(this.checked);
        if (this.checked===true) {
          textArea.style.display = "block"
        }else{
          textArea.style.display = "none"
        }
      })
    </script> -->

    <script>
      "use strict";

      function initMap(id) {
        const locationDatas=[
          [
            {
              latitude: -8.769971741224165,
              longitude: 115.21999729860332,
            },
          ],
          [
            {
              latitude: -8.79255909487456,
              longitude: 115.14486252736965,
            },
          ],
          [
            {
              latitude: -8.660694788321207,
              longitude: 115.13940745807355
            },
          ],
        ]
        // console.log("lat:",locationDatas[id==5 ? 0 : (id==4?1:2)][0].latitude,"long",locationDatas[id==5 ? 0 : (id==4?1:2)][0].longitude);
        const myLatLng = {
          lat: locationDatas[id == 5 ? 0 : (id == 4 ? 1: 2)][0].latitude,
          lng: locationDatas[id == 5 ? 0 : (id == 4 ? 1: 2)][0].longitude
        };
        // console.log("asdfsadflkasdf",id);
        // console.log(myLatLng);
        const mapView = new google.maps.Map(document.getElementById("gmp-map"), {
          zoom: 14,
          center: myLatLng,
          fullscreenControl: false,
          zoomControl: true,
          streetViewControl: false
        });
        new google.maps.Marker({
          position: myLatLng,
          map:mapView,
          title: "My location"
        });
      }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

    <script>
      // Fetch and populate the country codes
      const countryCodeSelect = document.getElementById("countryCodeSelect");
      const allCountries = window.intlTelInputGlobals.getCountryData();

      allCountries.forEach(country => {
        const option = document.createElement("option");
        option.value = `${country.dialCode}`;
        option.text = `+${country.dialCode}`;
        countryCodeSelect.appendChild(option);
      });
    </script>

    <script>
      let months = [
        "Jan", "Feb", "Mar", "Apr", "May", "Jun",
        "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"
      ];
      function splitGetMonth(e){
        const values = e.target.value.split("-")
        const getMonths = Number(values[1])
        values.splice(1,1,months[getMonths-1])
        const result = values.join('-')
        return result;
      }
      document.getElementsByClassName("checkInInput")[0].onchange = function(e){
        document.getElementById("checkinLabel").textContent =splitGetMonth(e)
      }
      document.getElementsByClassName("checkoutInput")[0].onchange = function(e){
        document.getElementById("checkoutLabel").textContent = splitGetMonth(e)
      }
    </script>

    <?= @$js ?>

    <script>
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
    </script>

    <script>
      function initializeIncrementDecrement(propertyId) {
        const numberInput = document.getElementById(`numberInput${propertyId}`);
        const incrementButton = document.getElementById(`incrementButton${propertyId}`);
        const decrementButton = document.getElementById(`decrementButton${propertyId}`);
        const entrustBenoa = document.getElementById("entrustBenoa")
        const tekanBenoa = document.getElementById("tekanBenoa")
        const entrustSH = document.getElementById("entrustSH")
        const tekanSH = document.getElementById("tekanSH")
        const entrustCanggu = document.getElementById("entrustCanggu")
        const tekanCanggu = document.getElementById("tekanCanggu")

        incrementButton.addEventListener("click", function () {
          if (numberInput.value < Number(numberInput.max)) {
            numberInput.value = Number(numberInput.value) + 1;
          }else{
            return;
          }
        });

        decrementButton.addEventListener("click", function () {
          const currentValue = Number(numberInput.value);
          if (numberInput.value > 0) {
            if (currentValue > 0) {
              numberInput.value = currentValue - 1;
            }
          }else{
            return;
          }
        });
      }

      tekanBenoa.addEventListener("click",function(){
        entrustBenoa.submit()
      })
      tekanSH.addEventListener("click",function(){
        entrustSH.submit()
      })
      tekanCanggu.addEventListener("click",function(){
        entrustCanggu.submit()
      })

      // Initialize increment and decrement for all properties
      initializeIncrementDecrement(4);
      initializeIncrementDecrement(5);
      initializeIncrementDecrement(7);
    </script>

    <script>
      function openFileInput() {
        const imageInput = document.getElementById('imageInput');
        imageInput.click(); // Simulate a click on the hidden file input
      }

      function displayImage() {
        const imageInput = document.getElementById('imageInput');
        const displayedImage = document.getElementById('displayedImage');
        const file = imageInput.files[0];

        if (file) {
          const reader = new FileReader();
          reader.onload = function(e) {
            displayedImage.src = e.target.result;
          };
          reader.readAsDataURL(file);
        } else {
          displayedImage.src = '';
        }
      }
  </script>
  <script>
    // const tnc = document.getElementById("termsCheckbox");
    const tncModal = document.getElementById("tncModal");
    const tncClose = document.getElementById("tncClose");
    const acceptTnC = document.getElementById("acceptTnC");
    const agreeBtn = document.getElementById("agreeBtn");
    acceptTnC.addEventListener('click',function(){
      if (this.checked===true) {
        this.value="1"
        agreeBtn.disabled=false
      }else {
        this.value="0"
        agreeBtn.disabled=true
      }
    })
    $("#agreeBtn").click(function(){
      $("#tncSubmit").submit();
      // console.log(true);
    });
  </script>

  <script>
    const editBtn= document.getElementsByClassName("editBtn")[0]
    const editBankBtn= document.getElementsByClassName("editBtn")[1]
    const inputs = document.querySelectorAll(".inputBank")
    const inputBox = document.querySelectorAll(".inputBank > input")
    const banksTitle = document.querySelectorAll(".banks > span")
    const banksValue = document.querySelectorAll(".banks p")
    const bankBtn = document.getElementById("bankBtn")
    for (let val of inputs) {
      val.style.display="none"
    }
    editBtn.addEventListener('click',function(){
      this.style.display='none'
      genderCancel.style.display='flex'
      document.getElementById("genderChange").style.display="none"
      document.getElementById("gender").style.marginTop="10px";
      document.getElementById("gender").style.width="100%";
      document.getElementById("gender").style.display="flex";
      document.getElementById("gender").style.justifyContent="space-between";
    })
    genderCancel.addEventListener("click",function(){
      this.style.display='none'
      editBtn.style.display='flex'
      document.getElementById("genderChange").style.display="block"
      document.getElementById("gender").style.display="none";
    })
    editBankBtn.addEventListener('click',function(){
      this.style.display='none'
      for (let val of inputs) {
        val.style.display="block"
      }
      for (let val of banksTitle) {
       val.style.display="none"
      }
      for (let val of banksValue) {
       val.style.display="none"
      }
      bankBtn.style.display="flex"
      bankCancel.style.display="flex"
    })

    bankCancel.addEventListener("click",function(){
      this.style.display="none"
      editBankBtn.style.display="flex"
      bankBtn.style.display="none"
      for (let val of inputs) {
        val.style.display="none"
      }
      for (let val of banksTitle) {
       val.style.display="block"
      }
      for (let val of banksValue) {
       val.style.display="block"
      }
    })

    $(bankBtn).click(function(){
      $("#submitBank").submit();
    });
    $("#tekan").click(function(){
      $("#gender").submit();
    });
  </script>

</body>
</html>
