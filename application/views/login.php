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
              <h3 class="login-title">Welcome Back</h3>
              <p class="login-subtitle">Sign in to your account to continue</p>
            </div>

            <?php if ($this->session->flashdata('logpros')): ?>
              <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2 fs-6 flex-shrink-0"></i>
                <div>Invalid email, ID, or password. Please try again.</div>
              </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('login/logpros') ?>" class="login-form">
              <?= csrf_field() ?>
              <div class="inputBox mb-3">
                <input
                  type="text"
                  name="email"
                  id="loginEmail"
                  required
                  autoComplete="username"
                  autoCapitalize="none"
                  spellCheck="false"
                  placeholder=" "
                  autoFocus />
                <label for="loginEmail">Email, ID, or mobile phone</label>
              </div>
              <div class="inputBox mb-2">
                <input
                  type="password"
                  name="password"
                  id="passwords"
                  required
                  placeholder=" "
                  autoComplete="current-password" />
                <label for="passwords">Password</label>
                <button type="button" class="password-toggle-btn" id="togglePassword" aria-label="Toggle password visibility">
                  <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                </button>
              </div>
              <div class="d-flex justify-content-end mb-4">
                <a class="forgot-password-link" href="<?= base_url("forgotpassword") ?>">Forgot Password?</a>
              </div>
              <div class="mb-4">
                <button type="submit" name="loginSubmit" class="btn btn-primary w-100 login-submit-btn">
                  <span>Login</span>
                  <i class="bi bi-arrow-right ms-2"></i>
                </button>
              </div>
            </form>
            <div class="login-card-footer text-center pt-3 border-top">
              <span class="text-muted">Don't have an account yet? </span>
              <a href="<?= base_url("register") ?>" class="register-link fw-semibold">Register</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>