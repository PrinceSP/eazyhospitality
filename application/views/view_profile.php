<main>
	<section id="hero" class="login">
		<div class="row justify-content-center">
			<div class="col-lg-12 col-md-12 col-sm-12">
				<div id="user-profile" class="col-lg-12" style="margin-top: 100px;">
				<?php
					if($this->session->userdata('token') != "")
				{
				?>
						<div class="menu-tabs-profile">
							<div class="tab-menu">
								<label for="tab1">General Information</label>
								<input type="radio" class="tab-toggle" name="tabs" checked/>
							</div>
							<div class="tab-menu">
								<label for="tab2">Password</label>
								<input type="radio" class="tab-toggle" name="tabs"/>
							</div>
							<div class="tab-menu">
								<label for="tab3">Membership</label>
								<input type="radio" class="tab-toggle" name="tabs"/>
							</div>
						</div>
				<?php } ?>
				</div>
			</div>
		</div>
	</section>
</main>

<!-- <div class="right-content">
	<div class="title">
		<div class="align-items-start">
			<h1>User Profile</h1>
			<p>Manage your details, view your membership status  and change password.</p>
		</div>
		<button type="button" name="button">Save Changes</button>
	</div>
	<div id="user-content">
		<div class="general-information">
			<div class="userInfo content-items">
				<img style="width: 122px; height: 122px; background: linear-gradient(0deg, #D9D9D9 0%, #D9D9D9 100%); border-radius: 9999px" src="https://via.placeholder.com/122x122" />
				<p>Prince Siachin Pasombaran</p>
				<p>+6281213507373</p>
			</div>
			<div class="personalInfo content-items">
				<h1>Personal Information</h1>
				<div class="col-sm-12">
					<div>
						<select id="countryCodeSelect">
							<option value="62">+62</option>
						</select>
						<label style="left:26.5%;">Phone Number</label>
						<input type="text" id="phoneNumber" placeholder="81213507373">
					</div>
					<div>
						<label>Email</label>
						<input value="princepasombaran@gmail.com" name="email"/>
					</div>
					<div>
						<label>Gender</label>
						<input value="Male" name="ID Card Number"/>
					</div>
					<div>
						<label>Date of Birth</label>
						<input value="28-08-2001" name="Date of Birth"/>
					</div>

				</div>
			</div>
		</div>
		<div class="membership content-items">
			<h1>Membership Details</h1>
			<div class="col-lg-12">

				<div>
					<label>Fullname</label>
					<input id="phone" type="tel" name="additional phone number" />
				</div>
			</div>
		</div>
		<div class="security content-items">
			<h1>Security</h1>
		</div>
	</div>
</div> -->
