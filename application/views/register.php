<main>
  <section id="hero" class="login">
    <div class="container">
      <img style="background-size: cover;height:100%;width:100%;filter: blur(4px);-webkit-filter: blur(4px);position:fixed;top:0;left:0;" src="https://admin.eazyproperty.co.id/images/project/Cover0.jpg" alt="backgroundImage" />
      <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
          <div id="login" style="margin-top: 100px">
            <div class="text-center">
              <img style="height:125px;width:125px;" src="<?= base_url() ?>/asset/img/eazyDark.png" />
              <img style="height:115px;width:115px;" src="<?= base_url() ?>/asset/img/hotbizDark.png" />
            </div>
            <hr>
            <?php
            if (isset($alert)) {
              echo "<div width='100%' style='background-color: #f8c063; padding: 10px; font-weight: bold; text-align: center; margin-bottom: 20px'><i class=\"fa fa-fw fa-check\"></i> " . $alert . "</div>";
            }
            $fontFamily = "font-family: Optimistic Text,-apple-system,ui-sans-serif,system-ui,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;";

            ?>
            <form method="post">
              <div class="customize mb-3">
                <label style="<?= $fontFamily ?>">ID Card No*.</label>
                <input type="text" name="id_ktp" placeholder="Enter your ID Card No" autocomplete="off" required>
              </div>
              <div class="customize mb-3">
                <label style="<?= $fontFamily ?>">Fullname*</label>
                <input type="text" name="customer_name" placeholder="Enter your ID card name" autocomplete="off" required>
              </div>
              <div class="customize mb-3">
                <label style="<?= $fontFamily ?>">Email*</label>
                <input type="text" name="email" placeholder="Enter your Email" autocomplete="off" required>
              </div>
              <div class="customize mb-3">
                <label style="<?= $fontFamily ?>">Mobile Number*</label>
                <input type="text" name="phone_number_1" placeholder="e.g 628123456xxxx" autocomplete="off" required>
              </div>
              <div class="customize mb-3">
                <label style="<?= $fontFamily ?>">Password*</label>
                <input type="password" name="password" placeholder="Enter your Password" autocomplete="off" required>
                <?php echo form_error('password'); ?>
              </div>
              <div class="customize mb-5">
                <label style="<?= $fontFamily ?>">Retype your Password*</label>
                <input type="password" name="repassword" placeholder="Enter your Password" autocomplete="off">
                <?php echo form_error('repassword'); ?>
              </div>
              <div class="customize">
                <button style="<?= $fontFamily ?>font-size:1.187rem;font-weight:600;" type="submit" class="btn btn-primary col-md-12">Register</button>
              </div>
            </form>
            <hr>
            <span style="<?= $fontFamily ?>color:#40507a;font-size:1rem">Already have an account? <a href="<?= base_url("non_member"); ?>" style="text-decoration:underline;color:#00f;font-weight:600;">Log in</a></span>
          </div>
        </div>
      </div>
    </div>
  </section>
</main><!-- End main -->
<div id="myModal" class="modal">
  <span class="close">&times;</span>
  <img class="modal-content" id="img01">
  <div id="caption"></div>
</div>