	<main>
    <section id="hero" class="login">
    	<div class="container">
        	<div class="row justify-content-center">
            	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
                	<div id="login">
                    		<div class="text-center"><img width="100%" src="<?=base_url('asset')?>/img/logo_sticky.png" alt="Image" data-retina="true" ></div>
                            <hr>
                            <form method="post" action="<?=base_url('login/logpros')?>">
                                <div class="form-group">
                                    <label>Email/ID Card No</label>
                                    <input type="text" class=" form-control " name="email" placeholder="Enter your Email">
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" class=" form-control" name="password" placeholder="Enter your Password">
                                </div>
                                <p class="small">
                                    <a href="#">Forgot Password?</a>
                                </p>
                                <input type="submit" class="btn_full" value="Sign IN">
                                <a href="<?=base_url('register')?>" class="btn_full_outline">Register</a>
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </section>
	</main><!-- End main -->
