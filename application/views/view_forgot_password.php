<div class="container d-flex flex-column">
  <div class="row align-items-center justify-content-center min-vh-100 g-0">
    <div class="col-lg-5 border-top border-3 border-primary position-relative">
      <div class="css-1ueqzyg"></div>
      <div class="css-10gqqxt"></div>
      <div class="card shadow-sm p-4">
        <div class="card-body">
          <?php
          $success_message = $this->session->flashdata('success_message');
          if (!empty($success_message) && $this->input->post('forgotPasswordemail')):
          ?>
            <div id="successMessage" class="alert alert-success" role="alert">
              <?php echo $success_message; ?>
            </div>
            <script>
              setTimeout(function () {
                document.getElementById("successMessage").style.display = "none";
                <?php echo json_encode($this->session->set_flashdata('success_message', null)); ?>;
                window.location.href = '<?= base_url('forgotpassword/otp') ?>';
              }, 5000);
            </script>
          <?php endif; ?>
          <div class="mb-5">
            <h4 style="color:#506bec;font-size:2.375em">Forgot your password?</h4>
            <p style="color:#40507a;font-size:1rem" class="mb-2">Provide your email, ID card, or username to receive the OTP via email.</p>
          </div>
          <form method="post" id="forgotPasswordForm" action="<?= base_url('forgotpassword') ?>">
            <div class="mb-3">
              <!-- <label for="email" class="form-label">Email</label> -->
              <input name="forgotPasswordemail" type="text" class="form-control" id="emailForgot" placeholder="Email, ID card, or username" required>
            </div>
            <div class="mb-3 d-grid">
              <button type="submit" class="btn btn-lg btn-primary" id="resetPasswordLink">Send OTP</button>
            </div>
            <span style="color:#40507a;font-size:1rem">Don't have an account? <a href="<?=base_url('/login')?>">Log in</a></span>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
