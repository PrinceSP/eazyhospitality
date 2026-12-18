<div class="container d-flex flex-column">
  <div class="row align-items-center justify-content-center min-vh-100 g-0">
    <div class="col-lg-5 border-top border-3 border-primary position-relative">
      <div class="css-1ueqzyg"></div>
      <div class="css-10gqqxt"></div>
      <div class="card shadow-sm p-4">
        <div class="card-body">
          <?php
          $error_message = $this->session->flashdata('error_message');
          if (!empty($success_message)): ?>
            <div id="successMessage" class="alert alert-success" role="alert">
              <?= e($success_message) ?>
            </div>
          <?php elseif (!empty($error_message)): ?>
            <div id="errorMessage" class="alert alert-danger" role="alert">
              <?= e($error_message) ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($success_message) || !empty($error_message)): ?>
            <script>
              setTimeout(function() {
                if (document.getElementById("successMessage")) {
                  document.getElementById("successMessage").style.display = "none";
                  window.location.href = '<?= base_url('forgotpassword/otp') ?>';
                }
                if (document.getElementById("errorMessage")) {
                  document.getElementById("errorMessage").style.display = "none";
                }
              }, 5000);
              <?php
              unset($_SESSION['error_message']);
              $this->input->post('forgotPasswordemail', null);
              ?>
            </script>
          <?php endif; ?>

          <div id="loadingSpinner" style="display: none;" class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
          </div>

          <div class="mb-5">
            <h4 style="color:#506bec;font-size:2.375em">Forgot your password?</h4>
            <p style="color:#40507a;font-size:1rem" class="mb-2">Provide your email, ID card, or username to receive the OTP via email.</p>
          </div>

          <form method="post" id="forgotPasswordForm" action="<?= base_url('forgotpassword') ?>">
            <?= csrf_field() ?>
            <div class="mb-3">
              <input name="forgotPasswordemail" type="text" class="form-control" id="emailForgot" placeholder="Email, ID card, or username" required>
            </div>
            <div class="mb-3 d-grid">
              <button type="submit" class="btn btn-lg btn-primary" id="resetPasswordLink">Send OTP</button>
            </div>
            <span style="color:#40507a;font-size:1rem">Don't have an account? <a href="<?= base_url('/login') ?>">Log in</a></span>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  document.getElementById("forgotPasswordForm").addEventListener("submit", function(event) {
    event.preventDefault();
    document.getElementById("loadingSpinner").style.display = "block";
    document.getElementById("resetPasswordLink").disabled = true;
    var form = document.getElementById("forgotPasswordForm");
    form.submit();
  });
</script>