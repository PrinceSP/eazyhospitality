<main id="mainContent">
  <section id="hero" class="login">
    <img style="background-size: cover;height:100%;width:100%;filter: blur(4px);-webkit-filter: blur(4px);position:fixed;top:0;left:0;" src="asset/img/bg_login.webp" alt="backgroundImage">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
          <div id="login">
            <div class="text-center">
              <img style="height:125px;width:125px;" src="<?= base_url() ?>/asset/img/eazyDark.png" />
              <img style="height:115px;width:115px;" src="<?= base_url() ?>/asset/img/hotbizDark.png" />
            </div>
            <hr>
            <br />
            <br />
            <?php
            $fontFamily = "font-family: Optimistic Text,-apple-system,ui-sans-serif,system-ui,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;";
            ?>
            <form method="post" action="<?= base_url('login/logpros') ?>">
              <div class="inputBox">
                <input
                  type="text"
                  name="email"
                  oninput="this.setAttribute('value', this.value);"
                  required
                  autoComplete="username" autoCapitalize="none" spellCheck="false" autoFocus />
                <label>Email, ID, or mobile phone</label>
              </div>
              <div class="inputBox">
                <input
                  type="password"
                  name="password"
                  id="passwords"
                  oninput="this.setAttribute('value', this.value);"
                  required />
                <label>Password</label>
                <i class="bi bi-eye-slash" style="font-size: 1.25rem;" id="togglePassword"></i>
              </div>
              <p class="small">
                <a style="<?= $fontFamily ?>color:#8a61f2;font-size:0.875rem;text-decoration:underline;" href="<?= base_url("forgotpassword") ?>">Forgot Password?</a>
              </p>
              <br />
              <div class="customize">
                <button style="<?= $fontFamily ?>font-size:1.187rem;font-weight:600;" type="submit" name="loginSubmit" class="btn btn-primary col-md-12">Login</button>
              </div>
            </form>
            <hr>
            <span style="<?= $fontFamily ?>color:#40507a;font-size:1rem">Don't have account yet? <a href="<?= base_url("register"); ?>" style="text-decoration:underline;color:#00f;font-weight:600;">Register</a></span>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>