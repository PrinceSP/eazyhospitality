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
            console.log("Viewport matches the media query.");
          } else {
            navbar.insertBefore(elementToRemove, menuToggle);
            logo1.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 40%;";
            logo2.style.cssText = "height: 125px; width: 125px; position: absolute; top: 1%; left: 50%;";
            coverWeb.style.backgroundImage = "url(https://dev-eazy.ipnet.co.id/images/project/Cover0.jpg)";
            arr.map(item=>{
              item.style.fontSize = "2.5rem";
            })
            console.log("Viewport does not match the media query.");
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
      const links = document.getElementsByClassName("nav-link");
      const menuLinks = [].slice.call(links);
      imgLogo.src = "<?= base_url('asset') ?>/img/mhi_putih.png";
      arr.map(item=>{
        item.style.color="#fff";
      })

      menuLinks.forEach(item=>{
        if (item.attributes.href.baseURI === window.location.href) {
          item.setAttribute("aria-current","page")
        }
      })

      window.addEventListener('scroll', () => {
        if (window.pageYOffset > sticky) {
          arr.map(item=>{
            item.style.color="#000";
          })
          imgLogo.src = "<?= base_url('asset') ?>/img/mhi.png";
          navbar.classList.add("stickyNav");
          navbar.classList.remove("sticky");
        } else {
          arr.map(item=>{
            item.style.color="#fff";
          })
          imgLogo.src = "<?= base_url('asset') ?>/img/mhi_putih.png";
          navbar.classList.remove("stickyNav");
          navbar.classList.remove("sticky");
        }
      }, { passive: true });
    });
    </script>
</head>
<body>
    <div id="preloader">
      <div class="sk-spinner sk-spinner-wave">
        <div class="sk-rect1"></div>
        <div class="sk-rect2"></div>
        <div class="sk-rect3"></div>
        <div class="sk-rect4"></div>
        <div class="sk-rect5"></div>
      </div>
    </div><!-- End Preload -->

    <!-- <header > -->
        <!-- <nav class="navbar navbar-expand-lg navbar-dark"> -->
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
        <!-- </nav> -->
    <!-- </header> -->

    <!-- load content -->
    <?= $content ?>

    <!-- End main -->

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>Contact us</h3>
                    <a href="https://api.whatsapp.com/send?phone=+628111717535&text=Halo, I Need More Information">
                        <img src="<?= base_url('asset/img') ?>/whatsapp.png" alt="" width="20px" /> +62 811-1717-535
                    </a>
                    <br/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Monday to Friday 09.00 am – 06.00 pm (WIB)
                    <br/><br/>
                    <a href="mailto:support@eazyproperty.co.id">
                        <img src="<?= base_url('asset/img') ?>/mail-icon.png" alt="" width="20px" /> support@eazyproperty.co.id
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
                        <p>© Manajemen Hotel Indonesia 2023</p>
                    </div>
                </div>
            </div>
        </div><!-- End container -->
    </footer><!-- End footer -->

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
      document.getElementsByClassName("readMoreBtn")[2].addEventListener("click", function(e){
        e.preventDefault()
        projectMaps.style.display = "block";
        document.getElementById('mainContent').style.zIndex=5;
      })
      document.getElementById("exitMaps").addEventListener("click", function(e){
        e.preventDefault()
        projectMaps.style.display = "none";
        document.getElementById('mainContent').style.zIndex=1;
      })
      span[0].onclick = function() {
        modal.style.display = "none";
        document.getElementById('mainContent').style.zIndex=1;
      };
      span[1].onclick = function() {
        inTheArea.style.display = "none";
        document.getElementById('mainContent').style.zIndex=1;
      };

      document.getElementById("gmp-arrow").addEventListener('click',function(e){
        if(this.dataset.clicked){
          this.removeAttribute("data-clicked");
          this.classList.add('toggleMapDescRight')
          this.classList.remove('toggleMapDescLeft')
          document.getElementById('gmp-desc').style.width="0%";
          document.getElementById('gmp-map').style.width="100%"
        }else{
          this.setAttribute("data-clicked", "true");
          this.classList.remove('toggleMapDescRight')
          this.classList.add('toggleMapDescLeft')
          document.getElementById('gmp-desc').style.width="30%";
          document.getElementById('gmp-map').style.width="70%"
        }
      })
      // }));
    </script>

    <script>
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
    </script>

    <script>
      "use strict";

      // function initMap() {
      //   const locationDatas=[
      //     [
      //       {
      //         latitude: -8.769956802643971,
      //         longitude: 115.22000881487176,
      //       },
      //       // places?.results
      //     ],
      //     [
      //       {
      //         latitude: -8.792544577009146,
      //         longitude: 115.14486590822939,
      //       },
      //       // places?.results
      //     ],
      //     [
      //       {
      //         latitude: -8.660499958857836,
      //         longitude: 115.13947932734358
      //       },
      //       // places?.results
      //     ],
      //   ]
      //   const myLatLng = {
      //     lat: -8.769956802643971,
      //     lng: 115.22000881487176
      //   };
      //   const map = new google.maps.Map(document.getElementById("gmp-map"), {
      //     zoom: 14,
      //     center: myLatLng,
      //     fullscreenControl: false,
      //     zoomControl: true,
      //     streetViewControl: false
      //   });
      //   new google.maps.Marker({
      //     position: myLatLng,
      //     map,
      //     title: "My location"
      //   });
      // }
      let map;
      let service;
      let infowindow;

      function initMap() {
        let center = new google.maps.LatLng(-8.769956802643971, 115.22000881487176);

        infowindow = new google.maps.InfoWindow();

        map = new google.maps.Map(document.getElementById('gmp-map'), {center, zoom: 15});

        let request = {
          query: 'Museum of Contemporary Art Australia',
          fields: ['name', 'geometry'],
        };

        let service = new google.maps.places.PlacesService(map);

        service.findPlaceFromQuery(request, function(results, status) {
          if (status === google.maps.places.PlacesServiceStatus.OK) {
            for (let i = 0; i < results.length; i++) {
              createMarker(results[i]);
            }
            map.setCenter(results[0].geometry.location);
          }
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
        // console.log(getMonths);
        values.splice(1,1,months[getMonths-1])
        const result = values.join('-')
        // console.log(result);
        return result;
      }
      document.getElementsByClassName("checkInInput")[0].onchange = function(e){
        document.getElementById("checkinLabel").textContent =splitGetMonth(e)
      }
      document.getElementsByClassName("checkoutInput")[0].onchange = function(e){
        document.getElementById("checkoutLabel").textContent = splitGetMonth(e)
      }
    </script>

    <script>
      const tabs = document.getElementsByClassName("tab-toggle")
      const tabArray = [].slice.call(tabs)
      tabArray.forEach(item=>{
        item.addEventListener("click",function(){
          console.log(true);
          // if (this.parentNode.id===this.id) {
            // console.log(item.parentNode);
            // this.parentNode.classList.add("activeTab")
          // }else{
            // console.log(false);
            // this.parentNode.classList.remove("activeTab")
          // }
        })
      })
    </script>
    <?= @$js ?>
    <!-- dibawah untuk page 2 -->
    <!-- end dibawah untuk page 2 -->
</body>
</html>
