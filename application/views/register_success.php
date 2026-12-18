<main id="mainContent" class="login-page-main">
  <section id="hero" class="login">
    <img class="login-bg-img" src="<?= base_url('asset/img/bg_login.webp') ?>" alt="Eazy Hospitality Background">
    <div class="login-bg-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-10 col-11">
          <div id="login" class="login-card">
            <div class="login-logos text-center mb-3">
              <img src="<?= base_url('asset/img/eazyDark.png') ?>" alt="Eazy Property" class="login-brand-logo">
              <img src="<?= base_url('asset/img/hotbizDark.png') ?>" alt="Hotbiz" class="login-brand-logo ms-2">
            </div>

            <div class="text-center mb-4">
              <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 64px; height: 64px;">
                <i class="bi bi-envelope-check fs-2"></i>
              </div>
              <h3 class="login-title">Check Your Email</h3>
              <p class="login-subtitle">Please enter the OTP verification code sent to your email address to activate your account.</p>
            </div>

            <?php if (isset($alert) && $alert): ?>
              <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2 fs-6 flex-shrink-0"></i>
                <div><?= html_escape($alert) ?></div>
              </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('register/aktifasi') ?>">
              <?= csrf_field() ?>
              <div class="inputBox mb-4">
                <input
                  type="text"
                  name="otp"
                  id="inputOtp"
                  class="otp-input-field"
                  maxlength="6"
                  required
                  placeholder=" "
                  autocomplete="one-time-code"
                  autoFocus />
                <label for="inputOtp" style="text-align: center; width: 100%;">Enter OTP Code</label>
              </div>

              <div class="mb-3">
                <button type="submit" class="btn btn-primary w-100 login-submit-btn">
                  <span>Verify & Activate</span>
                  <i class="bi bi-arrow-right ms-2"></i>
                </button>
              </div>
            </form>

            <div class="login-card-footer text-center pt-3 border-top">
              <span class="text-muted">Didn't receive the code? </span>
              <a href="<?= base_url('register') ?>" class="register-link fw-semibold">Try Again</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>