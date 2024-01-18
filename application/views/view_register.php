	<main>
    <section id="hero" class="login">
    	<div class="container">
				<img style="background-size: cover;height:100%;width:100%;filter: blur(4px);-webkit-filter: blur(4px);position:fixed;top:0;left:0;" src="https://admin.eazyproperty.co.id/images/project/Cover0.jpg" alt="backgroundImage">
        	<div class="row justify-content-center">
          	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
            	<div id="login" style="margin-top: 100px">
								<div class="text-center">
									<img style="height:125px;width:125px;" src="<?= base_url() ?>/asset/img/eazyDark.png"/>
									<img style="height:115px;width:115px;" src="<?= base_url() ?>/asset/img/hotbizDark.png"/>
								</div>
                        <hr>
<?php
					if(isset($alert))
					{
						echo "<div width='100%' style='background-color: #f8c063; padding: 10px; font-weight: bold; text-align: center; margin-bottom: 20px'><i class=\"fa fa-fw fa-check\"></i> ".$alert."</div>";
					}
?>
	                <form method="post" >
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">ID Card No*.</label>
                        <input type="text" class=" form-control " name="id_ktp" placeholder="Enter your ID Card No" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Fullname*</label>
                        <input type="text" class=" form-control " name="customer_name" placeholder="Enter your ID card name" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Email*</label>
                        <input type="text" class=" form-control " name="email" placeholder="Enter your Email" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Mobile Number*</label>
                        <input type="text" class=" form-control " name="phone_number_1" placeholder="e.g 628123456xxxx" autocomplete="off" required>
                    </div>
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Password*</label>
                        <input type="password" class=" form-control" name="password" placeholder="Enter your Password" autocomplete="off" required>
                        <?php echo form_error('password'); ?>
                    </div>
                    <div class="form-group">
                        <label style="font-family:Quicksand;font-size:0.875rem;font-weight:700;">Retype your Password*</label>
                        <input type="password" class=" form-control" name="repassword" placeholder="Enter your Password" autocomplete="off">
                        <?php echo form_error('repassword'); ?>
                    </div>
                    <div class="form-group">
                    <!-- <input type="checkbox" name="tnc" required/> Accept Terms & Conditions -->
                    </div>
                    <button style="font-family:Quicksand;font-size:1.187rem;font-weight:900;margin-top:10px;" type="submit" class="btn_full">
											Register
										</button>
	                </form>
									<hr>
									<label>
										Already have an account? <a href="<?=base_url("non_member"); ?>" style="color:#00f;font-weight:600;">Sign in</a>
									</label>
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
