<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="indonesia jaman sekarang - Premium site template for INDONESIA JAMAN SEKARANG agencies, transfers, and tickets.">
    <meta name="author" content="Prince Siachin Pasombaran">
    <title>Eazy Hospitality</title>

    <!-- Favicons -->
    <link rel="shortcut icon" href="<?= base_url() ?>/asset/img/singlemhi.png" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?= base_url() ?>/asset/img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?= base_url() ?>/asset/img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?= base_url() ?>/asset/img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?= base_url() ?>/asset/img/apple-touch-icon-144x144-precomposed.png">
    <link href='https://fonts.googleapis.com/css?family=Quicksand' rel='stylesheet'>
    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Gochi+Hand|Montserrat:300,400,700" rel="stylesheet">

    <!-- COMMON CSS -->
    <link href="<?= base_url() ?>/asset/css/bootstrap.min.css" rel="stylesheet">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> -->

    <link href="<?= base_url() ?>/asset/css/style.css" rel="stylesheet">
    <link href="<?= base_url() ?>/asset/css/vendors.css" rel="stylesheet">
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js" integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous"></script> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script> -->
    <!-- CUSTOM CSS -->
    <link href="<?= base_url() ?>/asset/css/custom.css" type="text/css" rel="stylesheet">

    <script type="text/javascript" defer>
      document.addEventListener("DOMContentLoaded", function() {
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
              // item[1].style.cssText = "height:160px;width:160px;position:absolute;top:-10px;left:45%;"
              // item[2].style.cssText = "height:160px;width:160px;position:absolute;top:-10px;left:45%;"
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
    document.addEventListener("DOMContentLoaded", function() {
      const navbar = document.getElementById("headerHome");
      const imgLogo = document.getElementById("imgLogo");
      const itemMenu = document.getElementsByClassName("nav-link");
      const sticky = navbar.offsetTop;
      const arr = [].slice.call(itemMenu);
      imgLogo.src = "<?= base_url('asset') ?>/img/mhi_putih.png";
      arr.map(item=>{
        item.style.color="#fff";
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
<?php flush(); ?>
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

    <div class="layer"></div><!-- Mobile menu overlay mask -->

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

    <footer class="revealed">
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
      const img = document.getElementsByClassName("myImg");
      const modalImg = document.getElementById("img01");
      const captionText = document.getElementById("caption");
      const imageRoom = [].slice.call(img);
      imageRoom.map(item=>{
        item.addEventListener("click", function(){
          modal.style.display = "block";
          modalImg.src = this.src;
          
        });
      })

      // Get the <span> element that closes the modal
      const span = document.getElementsByClassName("close")[0];

      // When the user clicks on <span> (x), close the modal
      span.onclick = function() {
        modal.style.display = "none";
      };
    </script>

    <!-- NOTIFY BUBBLES -->
    <!-- <script src="<?= base_url() ?>/asset/js/notify_func.js"></script> -->

    <?= @$is ?>
    <!-- dibawah untuk page 2 -->

    <!-- end dibawah untuk page 2 -->
</body>
</html>
