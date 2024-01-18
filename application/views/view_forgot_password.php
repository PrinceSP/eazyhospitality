<div class="container d-flex flex-column">
    <div class="row align-items-center justify-content-center min-vh-100 g-0">
        <div class="col-12 col-md-8 col-lg-4 border-top border-3 border-primary">
            <div class="card shadow-sm">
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
                    <div class="mb-4">
                        <h4>Forgot Password?</h4>
                        <p class="mb-2 text-body-tertiary">Enter your registered email ID to reset the password</p>
                    </div>
                    <form method="post" id="forgotPasswordForm" action="<?= base_url('forgotpassword') ?>">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input name="forgotPasswordemail" type="text" class="form-control" id="emailForgot" placeholder="Enter your email" required>
                        </div>
                        <div class="mb-3 d-grid">
                            <button type="submit" class="btn btn-primary" id="resetPasswordLink">Request OTP to email</button>
                        </div>
                        <span>Don't have an account? <a href="<?=base_url('/login')?>">Log in</a></span>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
