	<main>
    <section id="hero" class="login">
    	<div class="container">
        	<div class="row justify-content-center">
            	<div class="col-lg-12 col-md-12 col-sm-12">
					<div id="login" style="margin-top: 100px">
					<?php
/*print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";
print "<pre>";	print_r($profile);	print "</pre>";
*/
					if($this->session->userdata('token') != "")
					{
					?>
							<h6><strong>Contact Details</strong></h6>
							<hr/>
							<div class="row">
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Customer Name</strong></label>
										<br/><?=$this->session->userdata('customer_name')?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>ID Card No</strong></label>
										<br/><?=$this->session->userdata('username')?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>KTP</strong></label>
										<br/><?=$profile->id_ktp;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>NPWP</strong></label>
										<br/><?=$profile->npwp;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>KTP Address</strong></label>
										<br/><?=$profile->ktp_address;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Place Of Birth</strong></label>
										<br/><?=$profile->place_of_birth;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Date Of Birth</strong></label>
										<br/><?=$profile->date_of_birth;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Job</strong></label>
										<br/><?=$profile->job;?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Phone Number 1</strong></label>
										<br/><?=$profile->phone_number_1?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Phone Number 2</strong></label>
										<br/><?=$profile->phone_number_2?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Mail Address</strong></label>
										<br/><?=$profile->mail_address?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Email</strong></label>
										<br/><?=$profile->email?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>ID KTP Pewaris</strong></label>
										<br/><?=$profile->id_ktp_pewaris?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="form-group">
										<label><strong>Customer Name Pewaris</strong></label>
										<br/><?=$profile->customer_name_pewaris?>
									</div>
								</div>
							</div>

					<?php } ?>
					

					</div>
					
                </div>
            </div>
        </div>
    </section>
	</main><!-- End main -->
