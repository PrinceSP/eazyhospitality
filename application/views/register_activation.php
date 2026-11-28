<main id="mainContent" class="login-page-main">
  <section id="hero" class="login">
    <img class="login-bg-img" src="<?= base_url('asset/img/bg_login.webp') ?>" alt="Eazy Hospitality Background">
    <div class="login-bg-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-10 col-11">
          <div id="login" class="login-card text-center">
            <div class="login-logos mb-3">
              <img src="<?= base_url('asset/img/eazyDark.png') ?>" alt="Eazy Property" class="login-brand-logo">
              <img src="<?= base_url('asset/img/hotbizDark.png') ?>" alt="Hotbiz" class="login-brand-logo ms-2">
            </div>

            <div class="my-4">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success bg-opacity-10 text-success mb-3" style="width: 72px; height: 72px;">
                <i class="bi bi-check-circle-fill fs-1"></i>
              </div>
              <h3 class="login-title">Account Activated!</h3>
              <p class="login-subtitle mt-2">Your account has been successfully verified. You can now log in to explore destinations and manage bookings.</p>
            </div>

            <div class="mb-2">
              <a href="<?= base_url('login') ?>" class="btn btn-primary w-100 login-submit-btn">
                <span>Proceed to Login</span>
                <i class="bi bi-arrow-right ms-2"></i>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>