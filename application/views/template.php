<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Eazy Hospitality">
  <meta name="author" content="Prince Siachin Pasombaran">
  <title>Eazy Hospitality</title>
  <link rel="preconnect" href="https://admin.eazyproperty.co.id" crossorigin>
  <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
  <link rel="shortcut icon" href="<?= base_url('asset/img/singlemhi.png') ?>" type="image/x-icon">
  <link href="<?= base_url() ?>asset/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>asset/css/style.css" rel="stylesheet">
  <link href="<?= base_url() ?>asset/css/vendors.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <?php
  $cssVer = file_exists(FCPATH . 'asset/css/custom.css') ? filemtime(FCPATH . 'asset/css/custom.css') : '1.1';
  $jsVer = file_exists(FCPATH . 'asset/js/app-logic.js') ? filemtime(FCPATH . 'asset/js/app-logic.js') : '1.1';
  ?>
  <link href="<?= base_url('asset/css/custom.css?v=' . $cssVer) ?>" type="text/css" rel="stylesheet">
  <?= $css ?? '' ?>
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-X22VT3RL6Q"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'G-X22VT3RL6Q');
  </script>
  <script>
    <?php
    $currentUri = trim($this->uri->uri_string(), '/');
    $knownHeroRoutes = ['', 'home', 'home/index', 'login', 'register', 'register/aktifasi', 'faq', 'car_rental', 'villa'];
    $hasHeroInContent = isset($content) && (
        strpos($content, 'carousel-home') !== false ||
        strpos($content, 'parallax-window') !== false ||
        strpos($content, 'login-bg-img') !== false ||
        strpos($content, 'id="hero"') !== false ||
        strpos($content, 'car-hero-banner') !== false ||
        strpos($content, 'villa-hero-banner') !== false
    );
    $isTransparentHero = in_array($currentUri, $knownHeroRoutes) || $hasHeroInContent;
    $navClass = $isTransparentHero ? 'nav-transparent' : 'nav-solid';
    $initialLogo = $isTransparentHero ? base_url('asset/img/mhi_putih.png') : base_url('asset/img/mhi.png');
    ?>
    const APP_CONFIG = {
      baseUrl: '<?= base_url() ?>',
      apiImg: '<?= $this->config->item('api_img') ?>',
      currentUrl: '<?= current_url() ?>',
      profileUrl: '<?= base_url("profile") ?>',
      projectId: '<?= $projectId ?? "" ?>',
      isHeroPage: <?= $isTransparentHero ? 'true' : 'false' ?>
    };
  </script>
  <script src="<?= base_url('asset/js/app-logic.js?v=' . $jsVer) ?>" defer></script>
  <noscript><style>#preloader { display: none !important; }</style></noscript>
</head>

<body style="background-color: <?= current_url() == base_url("profile") ? '#fff' : '#f5f5f5'; ?>">
  <div id="preloader">
    <div class="sk-spinner sk-spinner-wave">
      <div class="sk-rect1"></div>
      <div class="sk-rect2"></div>
      <div class="sk-rect3"></div>
      <div class="sk-rect4"></div>
      <div class="sk-rect5"></div>
    </div>
  </div>

  <section id="headerHome" class="top-nav <?= $navClass ?>">
    <a id="logoImg" class="nav-brand-logo" href="<?= base_url() ?>" aria-label="Eazy Hospitality">
      <img id="imgLogo" src="<?= $initialLogo ?>" alt="EAZY HOSPITALITY" style="height: 42px; width: auto; max-width: 180px; max-height: 44px; object-fit: contain; display: block;" height="42">
    </a>
    <input id="menu-toggle" type="checkbox" aria-label="Toggle navigation" />
    <label class='menu-button-container' for="menu-toggle">
      <div class='menu-button'></div>
    </label>
    <?php $villaLocked = (bool) $this->config->item('villa_coming_soon'); ?>
    <ul class="menu">
      <?php if ($this->session->userdata('token') != ""): ?>
        <li class="submenu"><a class="nav-link" href="<?= base_url() ?>">Home</a></li>
        <?php if (!$villaLocked): ?>
          <li class="submenu"><a class="nav-link" href="<?= base_url('villa') ?>">Anagata Villa</a></li>
        <?php endif; ?>
        <li class="submenu"><a class="nav-link" href="<?= base_url('car_rental') ?>">Car Rental</a></li>
        <li class="submenu"><a class="nav-link" href="<?= base_url('myproperty') ?>">My Property</a></li>
        <li class="submenu"><a class="nav-link" href="<?= base_url('profile') ?>">Profile</a></li>
        <li class="submenu"><a class="nav-link" href="<?= base_url('mybooking') ?>">My Booking</a></li>
        <li class="submenu"><a class="nav-link nav-auth-btn <?= $isTransparentHero ? 'btn btn-outline-light' : 'btn btn-outline-primary' ?> rounded-pill" href="<?= base_url("login/logout") ?>">Sign Out</a></li>
      <?php else: ?>
        <li class="submenu"><a class="nav-link" href="<?= base_url() ?>">Home</a></li>
        <?php if (!$villaLocked): ?>
          <li class="submenu"><a class="nav-link" href="<?= base_url('villa') ?>">Anagata Villa</a></li>
        <?php endif; ?>
        <li class="submenu"><a class="nav-link" href="<?= base_url('car_rental') ?>">Car Rental</a></li>
        <li class="submenu"><a class="nav-link nav-auth-btn <?= $isTransparentHero ? 'btn btn-outline-light' : 'btn btn-primary text-white' ?> rounded-pill" href="<?= base_url('login') ?>">Login</a></li>
      <?php endif; ?>
    </ul>
  </section>
  <?= $content ?>

  <?php
  $noFooterRoutes = ['profile', 'login', 'register', 'register/aktifasi', 'register_success', 'register_activation', 'forgotpassword'];
  $pageUri = trim($this->uri->uri_string(), '/');
  if (in_array($pageUri, $noFooterRoutes) || current_url() == base_url('profile') || current_url() == base_url('login') || current_url() == base_url('register')) {
    echo NULL;
  } else { ?>
    <footer>
      <div class="container">
        <div class="row">
          <div class="col-md-6">
            <h3>Contact us</h3>
            <a href="https://api.whatsapp.com/send?phone=+6281977171718&text=Halo, I Need More Information" target="_blank">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-whatsapp" viewBox="0 0 16 16">
                <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592zm3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.729.729 0 0 0-.529.247c-.182.198-.691.677-.691 1.654 0 .977.71 1.916.81 2.049.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
              </svg> +62 819-77-1717-18
            </a>
            <br />
            <br />
            <a href="tel:+6281977171718">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-telephone-inbound" viewBox="0 0 16 16">
                <path d="M15.854.146a.5.5 0 0 1 0 .708L11.707 5H14.5a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5v-4a.5.5 0 0 1 1 0v2.793L15.146.146a.5.5 0 0 1 .708 0zm-12.2 1.182a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328zM1.884.511a1.745 1.745 0 0 1 2.612.163L6.29 2.98c.329.423.445.974.315 1.494l-.547 2.19a.678.678 0 0 0 .178.643l2.457 2.457a.678.678 0 0 0 .644.178l2.189-.547a1.745 1.745 0 0 1 1.494.315l2.306 1.794c.829.645.905 1.87.163 2.611l-1.034 1.034c-.74.74-1.846 1.065-2.877.702a18.634 18.634 0 0 1-7.01-4.42 18.634 18.634 0 0 1-4.42-7.009c-.362-1.03-.037-2.137.703-2.877L1.885.511z" />
              </svg> +62 819-77-1717-18
            </a>
            <br />
            <br />
            <a href="mailto:info@eazyproperty.co.id">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-envelope" viewBox="0 0 16 16">
                <path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4Zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2Zm13 2.383-4.708 2.825L15 11.105V5.383Zm-.034 6.876-5.64-3.471L8 9.583l-1.326-.795-5.64 3.47A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.741ZM1 11.105l4.708-2.897L1 5.383v5.722Z" />
              </svg> info@eazyproperty.co.id
            </a>
          </div>
          <div class="col-md-3">
            <h3>ABOUT US</h3>
            <ul>
              <li><a href="https://indonesiajamansekarang.co.id/project" target='blank'>Eazy Property</a></li>
              <li><a href="https://indonesiajamansekarang.co.id/hotbiz" target='blank'>HOTBIZ</a></li>
              <li><a href="<?= base_url('faq') ?>">FAQ</a></li>
              <li><a href="<?= base_url('privacypolicy') ?>">Privacy Policy</a></li>
              <li><a href="<?= base_url('tac') ?>">Terms and Condition</a></li>
            </ul>
          </div>
          <div class="col-md-3">
            <h3>DISCOVER</h3>
            <ul>
              <li><a href="<?= base_url('#hotels') ?>">Our Hotels</a></li>
              <?php if (!$villaLocked): ?>
                <li><a href="<?= base_url('villa') ?>">Anagata Villa</a></li>
              <?php endif; ?>
              <li><a href="<?= base_url('#bali') ?>">Bali</a></li>
              <li><a href="<?= base_url('#eazy') ?>">Video Gallery</a></li>
              <li><a href="https://www.youtube.com/@indonesiajamansekarang" target="blank">Testimonies</a></li>
            </ul>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div id="social_footer">
              <p>© Eazy Hospitality 2026</p>
            </div>
          </div>
        </div>
      </div>
    </footer>
  <?php } ?>
  <div id="toTop"></div>

  <script src="<?= base_url() ?>asset/js/jquery-3.7.1.min.js"></script>
  <script src="<?= base_url() ?>asset/js/jquery-migrate-3.4.1.min.js"></script>
  <script src="<?= base_url() ?>asset/js/common_scripts_min.js"></script>
  <script src="<?= base_url() ?>asset/js/bootstrap.bundle.min.js"></script>
  <?php $fnVer = file_exists(FCPATH . 'asset/js/functions.js') ? filemtime(FCPATH . 'asset/js/functions.js') : '1.1'; ?>
  <script src="<?= base_url('asset/js/functions.js?v=' . $fnVer) ?>"></script>
  <script src="https://kit.fontawesome.com/ae07725800.js" crossorigin="anonymous" defer></script>

  <!-- Application logic moved to app-logic.js -->
  <?= $js ?? "" ?>
</body>

</html>