	<main>
    <section id="hero" class="login">
    	<div class="container">
        	<div class="row justify-content-center">
            	<div class="col-xl-4 col-lg-5 col-md-6 col-sm-8">
                	<div id="login" style="margin-top: 100px">
                    		<div class="text-center"><img width="100%" src="<?=base_url('asset')?>/img/logo_sticky.png" alt="Image" data-retina="true" ></div>
                            <hr>
<?php
							if(isset($alert))
							{
								echo "<div width='100%' style='background-color: #f8c063; padding: 10px; font-weight: bold; text-align: center; margin-bottom: 20px'><i class=\"fa fa-fw fa-check\"></i> ".$alert."</div>";
							}
?>
                            <form method="post" >
                                <div class="form-group">
                                    <label>*ID Card No.</label>
                                    <input type="text" class=" form-control " name="id_ktp" placeholder="Enter your KTP" autocomplete="off" required="">
                                </div>
                                <div class="form-group">
                                    <label>*Name</label>
                                    <input type="text" class=" form-control " name="customer_name" placeholder="Enter your Name" autocomplete="off" required="">
                                </div>
                                <div class="form-group">
                                    <label>*Email</label>
                                    <input type="text" class=" form-control " name="email" placeholder="Enter your Email" autocomplete="off" required="">
                                </div>
                                <div class="form-group">
                                    <label>*Phone Number</label>
                                    <input type="text" class=" form-control " name="phone_number_1" placeholder="Enter your Phone" autocomplete="off" required="">
                                </div>
                                <div class="form-group">
                                    <label>*Password</label>
                                    <input type="password" class=" form-control" name="password" placeholder="Enter your Password" autocomplete="off" required="">
                                    <?php echo form_error('password'); ?>
                                </div>
                                <div class="form-group">
                                    <label>*Retype your Password</label>
                                    <input type="password" class=" form-control" name="repassword" placeholder="Enter your Password" autocomplete="off">
                                    <?php echo form_error('repassword'); ?>
                                </div>
                                <div class="form-group">
                                <input type="checkbox" name="tnc" required=""/> Accept Terms & Conditions
                                </div>
                                <input type="submit" class="btn_full" value="Sign Up">
                            </form>
                        </div>
                </div>
            </div>
        </div>
    </section>
	</main><!-- End main -->
