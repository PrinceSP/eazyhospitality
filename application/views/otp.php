<div class="container d-flex flex-column">
  <div class="row align-items-center justify-content-center min-vh-100 g-0">
    <div class="col-lg-5 border-top border-3 border-primary position-relative">
      <div class="css-1ueqzyg"></div>
      <div class="css-10gqqxt"></div>
      <div class="card shadow-sm p-4">
        <div class="card-body">
          <?php if (!empty($success_message)): ?>
            <div id="successMessage" class="alert alert-success" role="alert">
              <?= e($success_message) ?> Redirecting to Login in <span id="countdown">5</span> ...
            </div>
          <?php elseif (!empty($error_message)): ?>
            <div id="errorMessage" class="alert alert-danger" role="alert">
              <?= e($error_message) ?>
            </div>
          <?php endif; ?>

          <?php if (!empty($success_message) || !empty($error_message)): ?>
            <script>
              let countdown = 5;
              const countdownElement = document.getElementById("countdown");

              const interval = setInterval(function() {
                countdown--;
                if (countdownElement) {
                  countdownElement.textContent = countdown;
                }

                if (countdown <= 0) {
                  clearInterval(interval);
                  if (document.getElementById("successMessage")) {
                    document.getElementById("successMessage").style.display = "none";
                    window.location.href = '<?= base_url('/login') ?>';
                  }
                  if (document.getElementById("errorMessage")) {
                    document.getElementById("errorMessage").style.display = "none";
                  }
                }
              }, 1000);
            </script>
          <?php endif; ?>


          <div id="loadingSpinner" style="display: none;" class="text-center">
            <div class="spinner-border text-primary" role="status"></div>
          </div>

          <div class="mb-5">
            <h4 style="color:#506bec;font-size:2.375em">Forgot your password?</h4>
            <p style="color:#40507a;font-size:1rem" class="mb-2">We've sent you the OTP code to this email <?php $this->session->userdata("usernameForgot") ?>.</p>
          </div>
          <form id="otpForm" method="post" action="<?= base_url('forgotpassword/otp') ?>">
            <?= csrf_field() ?>
            <div class="form-group">
              <div class="d-flex mb-4">
                <input type="text" name="otp1" class="form-control text-center" id="otp1" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp2')" required>
                <input type="text" name="otp2" class="form-control text-center" id="otp2" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp3')" required>
                <input type="text" name="otp3" class="form-control text-center" id="otp3" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp4')" required>
                <input type="text" name="otp4" class="form-control text-center" id="otp4" maxlength="1" placeholder="0" oninput="moveNextInput(this,null)" required>
              </div>
            </div>

            <div class="form-group mb-3" id="newPasswordContainer" style="display: none;">
              <label for="newPassword">New Password</label>
              <input type="password" name="newPassword" class="form-control" id="newPassword" required>
            </div>
            <div class="form-group mb-5" id="verifyNewPassword" style="display: none;">
              <label for="verifyPassword">Verify Password</label>
              <input type="password" name="verifyPassword" class="form-control" id="verifyPassword" required>
            </div>

            <button type="submit" class="btn btn-primary col-12">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
  document.getElementById("otpForm").addEventListener("submit", function(event) {
    event.preventDefault();
    validateOTP()
    document.getElementById("loadingSpinner").style.display = "block";
    this.submit();
  });
</script>