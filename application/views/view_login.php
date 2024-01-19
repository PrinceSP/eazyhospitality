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
              <form method="post" action="<?=base_url('login/logpros')?>">
                <div class="form-group">
                  <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Email / Mobile Number</label>
                  <input style="font-family:Quicksand;" type="text" class="form-control " name="email" placeholder="Enter your Email or Mobile Number">
                </div>
                <div class="form-group">
                  <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Password</label>
                  <input style="font-family:Quicksand;" type="password" class="form-control" name="password" placeholder="Enter your Password">
                </div>
								<p class="small">
									<a style="font-family:Quicksand;font-size:0.875rem;" href="<?=base_url("forgotpassword")?>">Forgot Password?</a>
								</p>
								<br/>
                <input style="font-family:Quicksand;font-size:1.187rem;font-weight:900;margin-top:10px;" type="submit" class="btn btn-primary col-12" value="Log in">
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
	</main>
