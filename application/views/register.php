<main id="mainContent" class="login-page-main">
  <section id="hero" class="login">
    <img class="login-bg-img" src="<?= base_url('asset/img/bg_login.webp') ?>" alt="Eazy Hospitality Background">
    <div class="login-bg-overlay"></div>
    <div class="container position-relative" style="z-index: 2;">
      <div class="row justify-content-center">
        <div class="col-xl-5 col-lg-6 col-md-8 col-sm-10 col-11">
          <div id="registerCard" class="login-card register-card">

            <div class="text-center mb-3">
              <h3 class="login-title">Create Account</h3>
              <p class="login-subtitle" id="stepSubtitle">Step 1 of 2: Personal Information</p>
            </div>

            <!-- Step Progress Indicator -->
            <div class="step-indicator" id="registerStepIndicator">
              <div class="step-item active" id="stepNode1">
                <div class="step-number" id="stepBadge1">1</div>
                <span class="step-label">Personal</span>
              </div>
              <div class="step-line" id="stepConnector"></div>
              <div class="step-item" id="stepNode2">
                <div class="step-number" id="stepBadge2">2</div>
                <span class="step-label">Security</span>
              </div>
            </div>

            <?php if (isset($alert) && $alert): ?>
              <div class="alert alert-danger d-flex align-items-center py-2 px-3 small rounded-3 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2 fs-6 flex-shrink-0"></i>
                <div><?= html_escape($alert) ?></div>
              </div>
            <?php endif; ?>

            <?php if (validation_errors()): ?>
              <div class="alert alert-danger py-2 px-3 small rounded-3 mb-3" role="alert" id="serverValidationAlert">
                <?= validation_errors() ?>
              </div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('register') ?>" id="registerForm" class="register-form" novalidate>
              <?= csrf_field() ?>
              
              <!-- STEP 1: Personal Details -->
              <div class="step-pane active" id="stepPane1">
                <div class="form-group-field mb-3">
                  <div class="inputBox">
                    <input
                      type="text"
                      name="id_ktp"
                      id="regIdKtp"
                      required
                      placeholder=" "
                      value="<?= set_value('id_ktp') ?>"
                      autoComplete="off"
                      autoFocus />
                    <label for="regIdKtp">ID Card / KTP No.*</label>
                  </div>
                  <div class="field-error-feedback d-none" id="errorIdKtp">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Please enter your ID card number.</span>
                  </div>
                </div>

                <div class="form-group-field mb-3">
                  <div class="inputBox">
                    <input
                      type="text"
                      name="customer_name"
                      id="regCustomerName"
                      required
                      placeholder=" "
                      value="<?= set_value('customer_name') ?>"
                      autoComplete="name" />
                    <label for="regCustomerName">Full Name (as in ID)*</label>
                  </div>
                  <div class="field-error-feedback d-none" id="errorCustomerName">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Please enter your full name.</span>
                  </div>
                </div>

                <div class="form-group-field mb-2">
                  <div class="inputBox">
                    <input
                      type="tel"
                      name="phone_number_1"
                      id="regPhone"
                      required
                      placeholder=" "
                      value="<?= set_value('phone_number_1') ?>"
                      autoComplete="tel" />
                    <label for="regPhone">Mobile Phone Number*</label>
                  </div>
                  <div class="field-error-feedback d-none" id="errorPhone">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Please enter your mobile phone number.</span>
                  </div>
                </div>
                <div class="field-hint mb-3">
                  <i class="bi bi-info-circle"></i>
                  <span>Format: e.g. 628123456789</span>
                </div>

                <div class="step-actions">
                  <button type="button" class="btn btn-primary w-100 step-btn-next" id="btnToStep2">
                    <span>Continue to Security</span>
                    <i class="bi bi-arrow-right ms-1"></i>
                  </button>
                </div>
              </div>

              <!-- STEP 2: Account Security -->
              <div class="step-pane" id="stepPane2">
                <div class="form-group-field mb-3">
                  <div class="inputBox">
                    <input
                      type="email"
                      name="email"
                      id="regEmail"
                      required
                      placeholder=" "
                      value="<?= set_value('email') ?>"
                      autoComplete="email" />
                    <label for="regEmail">Email Address*</label>
                  </div>
                  <div class="field-error-feedback d-none" id="errorEmail">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Please enter a valid email address.</span>
                  </div>
                </div>

                <div class="form-group-field mb-2">
                  <div class="inputBox">
                    <input
                      type="password"
                      name="password"
                      id="regPassword"
                      required
                      minlength="8"
                      placeholder=" "
                      autoComplete="new-password" />
                    <label for="regPassword">Password (min. 8 chars)*</label>
                    <button type="button" class="password-toggle-btn" id="toggleRegPassword" aria-label="Toggle password visibility">
                      <i class="bi bi-eye-slash"></i>
                    </button>
                  </div>
                  <div class="field-error-feedback d-none" id="errorPassword">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Password must be at least 8 characters.</span>
                  </div>
                </div>
                <div class="field-hint mb-3">
                  <i class="bi bi-shield-check"></i>
                  <span>Minimum 8 characters with letters & numbers.</span>
                </div>

                <div class="form-group-field mb-3">
                  <div class="inputBox">
                    <input
                      type="password"
                      name="repassword"
                      id="regRepassword"
                      required
                      placeholder=" "
                      autoComplete="new-password" />
                    <label for="regRepassword">Confirm Password*</label>
                    <button type="button" class="password-toggle-btn" id="toggleRegRepassword" aria-label="Toggle password visibility">
                      <i class="bi bi-eye-slash"></i>
                    </button>
                  </div>
                  <div class="field-error-feedback d-none" id="errorRepassword">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>Passwords do not match.</span>
                  </div>
                </div>

                <div class="step-actions">
                  <button type="button" class="btn step-btn-back" id="btnBackToStep1">
                    <i class="bi bi-arrow-left me-1"></i>
                    <span>Back</span>
                  </button>
                  <button type="submit" class="btn btn-primary register-submit-btn" id="btnSubmitRegister">
                    <span>Create Account</span>
                    <i class="bi bi-check2-circle ms-1"></i>
                  </button>
                </div>
              </div>
            </form>

            <div class="login-card-footer text-center pt-3 border-top mt-3">
              <span class="text-muted">Already have an account? </span>
              <a href="<?= base_url("login") ?>" class="register-link fw-semibold">Log in</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>