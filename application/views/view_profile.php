<main>
	<section id="hero" class="login">
		<div class="row justify-content-center">
			<div class="col-lg-12 col-md-12 col-sm-12">
				<div id="user-profile" class="col-lg-12" style="height:100%;margin-top: 100px;padding:40px !important;">
				<?php
					if($this->session->userdata('token') != "")
				{
				?>
						<div id="menu-tabs-profile">
							<div class="tab-menu">
								<input type="radio" class="tabs__radio" name="tabs" id="tab1" checked="true"/>
								<label for="tab1" class="tabs__label">General Information</label>
							</div>
							<div class="tab-menu">
								<input type="radio" class="tabs__radio" name="tabs" id="tab2" />
								<label for="tab2" class="tabs__label">Membership</label>
							</div>
						</div>
						<div id="content-details">
							<div id="general-information" class="tabs__content" style="display: flex;">
								<div class="userInfo content-items">
								    <div>
											<img id="displayedImage" style="width: 100px; height: 100px; background: linear-gradient(0deg, #D9D9D9 0%, #D9D9D9 100%) contain no-repeat; border:1px solid #D9D9D9;border-radius: 122px" src="https://avatars.dicebear.com/api/adventurer-neutral/mail%40ashallendesign.co.uk.svg" alt="Selected Image" onclick="openFileInput()">
									    <form id="imageForm" enctype="multipart/form-data" style="display:none">
								        <input type="file" id="imageInput" accept="image/*" style="display: none;" onchange="displayImage()">
									    </form>
									    <section class="bio">
								        <p style="margin:5px 0;padding:0;font-size:1.375rem"><?= $profile->customer_name ?></p>
								        <p style="margin:5px 0;padding:0;"><?= $profile->id_ktp ?></p>
								        <p id="genderChange" style="margin:5px 0;padding:0;"><?= $profile->sex ?></p>
												<form id="gender" method="post" action="<?=base_url('profile') ?>" style="display:none;" >
													<select id="genderValue" name="sex">
											      <option value="">Choose Gender</option>
											      <option value="Male">Male</option>
											      <option value="Female">Female</option>
											    </select>
													<input type="submit" class="btn btn-primary " data-toggle="button" value="Submit" id="tekan" style="width:80px;height:30px;display:flex;align-items:center;justify-content:center;"/>
												</form>
									    </section>
								    </div>
										<div id="editProfileBtn" class="editBtn">
											<span>Edit</span>
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#676767" class="bi bi-pencil" viewBox="0 0 16 16">
											  <path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
											</svg>
										</div>
								</div>

								<div class="personalInfo content-items">
									<h1>Personal Information</h1>
									<div id="contents_info">
										<!-- <div class="selection">
											<select id="countryCodeSelect">
												<option value="62">+62</option>
											</select>
											<label class="input">
									      <input disabled id="phoneNumber1" class="input__field" type="text" value=<?=$profile->phone_number_1 ?> />
									      <span class="input__label">Phone Number</span>
									    </label>
										</div> -->
										<!-- <label class="input">
											<input disabled class="input__field" type="text" value=<?=$profile->phone_number_1 ?> />
											<span class="input__label">Phone Number</span>
										</label>
										<label class="input">
								      <input disabled class="input__field" type="text" placeholder="laksmo@gmail.com" value=<?=$profile->email ?> />
								      <span class="input__label">Email</span>
								    </label>
										<label class="input">
								      <input disabled class="input__field" type="text" placeholder="Gender" value="Male"/>
								      <span class="input__label">Gender</span>
								    </label>
										<label class="input">
								      <input disabled class="input__field" name="Date of Birth" type="text" placeholder="28-08-2001" value="28-08-2001"/>
								      <span class="input__label">Date of Birth</span>
								    </label> -->
										<div class="">
											<div class="">
												<span>Fullname</span>
												<p><?=$profile->customer_name;?></p>
											</div>
											<div class="">
												<span>Date of Birth</span>
												<p><?=$profile->date_of_birth;?></p>
											</div>
										</div>
										<div class="">
											<div class="">
												<span>Email address</span>
												<p><?=$profile->email;?></p>
											</div>
											<div class="">
												<span>Mobile No.</span>
												<p><?=$profile->phone_number_1;?></p>
											</div>
										</div>
									</div>
								</div>
								<div class="personalInfo content-items">
									<h1>Address</h1>
									<div id="contents_info">
										<div class="">
											<div class="">
												<span>Country</span>
												<p><?=$profile->customer_name;?></p>
											</div>
											<div class="">
												<span>City / State</span>
												<p><?=$profile->date_of_birth;?></p>
											</div>
										</div>
										<div class="">
											<div class="">
												<span>Postal Code</span>
												<p><?=$profile->email;?></p>
											</div>
											<div class="">
												<span>TAX ID</span>
												<p><?=$profile->phone_number_1;?></p>
											</div>
										</div>
									</div>
								</div>
								<!-- <div id="contents_info" class="security content-items">
								        <h1>Change Password</h1>
								        <form method="post" style="width:100%;">
								            <div id="initial-input">
								                <label class="input">
								                    <input class="input__field" name="request" type="text" placeholder="email or phone number" />
								                    <span class="input__label">Request</span>
								                </label>
								                <button type="button" name="button" class="btn btn-primary" onclick="showOTPAndNewPassword()">Send Request</button>
								            </div>
								            <div id="otp-and-password" style="display: none;">
								                <label class="input">
								                    <input class="input__field" name="otp" type="text" placeholder="Enter OTP" />
								                    <span class="input__label">OTP</span>
								                </label>
								                <label class="input">
								                    <input class="input__field" name="new_password" type="password" placeholder="New Password" />
								                    <span class="input__label">New Password</span>
								                </label>
								                <label class="input">
								                    <input class="input__field" name="confirm_new_password" type="password" placeholder="Confirm New Password" />
								                    <span class="input__label">Confirm New Password</span>
								                </label>
																<input type="submit" class="btn btn-outline-primary " data-toggle="button" value="Submit" onclick="submitNewPassword()" id="submitPassword" />

								            </div>
								        </form>
								    </div> -->
							</div>
							<div class="membership tabs__content">
								<h3>Membership Details</h3>
								<div id="tabs2">
								  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_1" checked>
								  <label for="tab_1" class="tabs__label2">Member ID</label>
							    <table class="tabs__content2">
										<tbody style="overflow-y: scroll;">
										    <?php
										    $seenValues = []; // Initialize an array to store seen values
										    for ($i = 0; $i < count($member_id); $i++) {
										        $value = $member_id[$i]->nomor_anggota;
										        // Check if the value is not in the seenValues array
										        if ($value !== "-" && !in_array($value, $seenValues)) {
										            echo '<tr><td>' . $value . '</td></tr>';
										            $seenValues[] = $value; // Add the value to the seenValues array
										        }
										    }
										    ?>
										</tbody>
							    </table>
								  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_2">
								  <label for="tab_2" class="tabs__label2">Elite / Royal Club</label>
									<table class="tabs__content2">
										<tbody style="overflow-y: scroll;">
										    <?php
										    $seenValues = []; // Initialize an array to store seen values
										    for ($i = 0; $i < count($member_id); $i++) {
										        $value = $member_id[$i]->nomor_anggota_elite;
										        // Check if the value is not in the seenValues array
										        if ($value !== "-" && !in_array($value, $seenValues)) {
										            echo '<tr><td>' . $value . '</td></tr>';
										            $seenValues[] = $value; // Add the value to the seenValues array
										        }
										    }
										    ?>
										</tbody>
							    </table>
								  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_3">
								  <label for="tab_3" class="tabs__label2">Elite Plus</label>
									<table class="tabs__content2">
										<tbody style="overflow-y: scroll;">
										    <?php
										    $seenValues = []; // Initialize an array to store seen values
										    for ($i = 0; $i < count($member_id); $i++) {
										        $value = $member_id[$i]->nomor_anggota_elite_plus;
										        // Check if the value is not in the seenValues array
										        if ($value !== "-" && !in_array($value, $seenValues)) {
										            echo '<tr><td>' . $value . '</td></tr>';
										            $seenValues[] = $value; // Add the value to the seenValues array
										        }
										    }
										    ?>
										</tbody>
							    </table>
								</div>
							</div>
						</div>
				<?php } ?>
				</div>
			</div>
		</div>
	</section>
</main>
