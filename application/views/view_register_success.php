	<main>
    <section id="hero" class="login">
    	<div class="container">
        	<div class="row justify-content-center">
            	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
                	<div id="login">
                    		<div class="text-center"><img width="100%" src="<?=base_url('asset')?>/img/logo_sticky.png" alt="Image" data-retina="true" ></div>
                            <hr>
							<?php
								echo "<div width='100%' style='background-color: #00aaff; padding: 10px; font-weight: bold; text-align: center; margin-bottom: 20px'><i class=\"fa fa-fw fa-check\"></i> 
								Check your Email for get OTP
								</div>";

								if(isset($alert))
								{
									echo "<div width='100%' style='background-color: #f8c063; padding: 10px; font-weight: bold; text-align: center; margin-bottom: 20px'><i class=\"fa fa-fw fa-check\"></i> ".$alert."</div>";
								}

							?>
							<form method="post" action="<?=base_url('register/aktifasi')?>">
                                <div class="form-group">
                                    <label>Input OTP</label>
                                    <input type="text" class=" form-control " name="otp" autocomplete="off" required="">
                                </div>
                                <input type="submit" class="btn_full" value="Submit">
							</form>
                        </div>
                </div>
            </div>
        </div>
    </section>
	</main><!-- End main -->
