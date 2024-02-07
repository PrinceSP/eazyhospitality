<main id="mainContent">
  <section id="hero" class="login">
		<img style="background-size: cover;height:100%;width:100%;filter: blur(4px);-webkit-filter: blur(4px);position:fixed;top:0;left:0;" src="https://admin.eazyproperty.co.id/images/project/Cover0.jpg" alt="backgroundImage">
  	<div class="container">
    	<div class="row justify-content-center">
      	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
        	<div id="login">
  					<div class="text-center">
							<img style="height:125px;width:125px;" src="<?= base_url() ?>/asset/img/eazyDark.png"/>
							<img style="height:115px;width:115px;" src="<?= base_url() ?>/asset/img/hotbizDark.png"/>
						</div>
            <hr>
            <br/>
            <br/>
						<?php
						$fontFamily= "font-family: Optimistic Text,-apple-system,ui-sans-serif,system-ui,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica Neue,Arial,Noto Sans,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol,Noto Color Emoji;";
						 ?>
            <form method="post" action="<?=base_url('login/logpros')?>">
              <div class="form-group">
                <label style="<?=$fontFamily ?>font-size:0.875rem;">Username</label>
                <input style="<?=$fontFamily ?>" type="text" class="form-control " name="email" placeholder="Email / Mobile Number / NIK">
              </div>
              <div class="form-group position-relative">
                <label style="<?=$fontFamily ?>font-size:0.875rem;">Password</label>
                <input style="<?=$fontFamily ?>" id="passwords" type="password" class="form-control" name="password" placeholder="Enter your Password">
								<i class="bi bi-eye-slash position-absolute" style="font-size: 1.25rem;" id="togglePassword"></i>
              </div>
							<p class="small">
								<a style="<?=$fontFamily ?>font-size:0.875rem;text-decoration:underline;" href="<?=base_url("forgotpassword")?>">Forgot Password?</a>
							</p>
							<br/>
              <input style="<?=$fontFamily ?>font-size:1.187rem;font-weight:600;margin-top:10px;" type="submit" class="btn btn-primary col-12" value="Log in">
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
