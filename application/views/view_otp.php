<div class="container d-flex flex-column">
  <div class="row align-items-center justify-content-center min-vh-100 g-0">
    <div class="col-12 col-md-8 col-lg-5 border-top border-3 border-primary position-relative">
      <div class="css-1ueqzyg"></div>
      <div class="css-10gqqxt"></div>
      <div class="card shadow-sm">
        <div class="card-body">
          <?php
          $success_message = $this->session->flashdata('success_message');
          if (!empty($success_message) && $this->input->post('otp1')):
          ?>
              <div id="successMessage" class="alert alert-success" role="alert">
                <?php echo $success_message; ?>
              </div>
              <script>
                setTimeout(function () {
                  document.getElementById("successMessage").style.display = "none";
                  <?php echo json_encode($this->session->set_flashdata('success_message', null)); ?>;
                  window.location.href = '<?= base_url('login') ?>';
                }, 5000);
              </script>
          <?php endif; ?>
          <h4 class="mb-4">Enter OTP</h4>
          <form id="otpForm" method="post" action="<?= base_url('forgotpassword/otp')?>">
            <div class="form-group">
              <div class="d-flex mb-4">
                <input type="text" name="otp1" class="form-control text-center" id="otp1" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp2')" required>
                <input type="text" name="otp2" class="form-control text-center" id="otp2" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp3')" required>
                <input type="text" name="otp3" class="form-control text-center" id="otp3" maxlength="1" placeholder="0" oninput="moveNextInput(this,'otp4')" required>
                <input type="text" name="otp4" class="form-control text-center" id="otp4" maxlength="1" placeholder="0" oninput="moveNextInput(this,null)" required>
              </div>
            </div>
            <!-- New Password and Verify Password Fields -->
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
