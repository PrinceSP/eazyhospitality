<main style="height:100%;width:100%;">
	<div id="user-profile" style="height:100%;margin-top: 100px;padding:40px;overflow-x:hidden;">
	<?php
		if($this->session->userdata('token') != "")
	{
	?>
			<div id="menu-tabs-profile">
				<h3>User Settings</h3>
				<div class="tab-menu">
					<input type="radio" class="tabs__radio" name="tabs" id="tab1" checked="true"/>
					<label for="tab1" class="tabs__label">Personal details</label>
				</div>
				<div class="tab-menu">
					<input type="radio" class="tabs__radio" name="tabs" id="tab4" />
					<label for="tab4" class="tabs__label">Password and security</label>
				</div>
				<div class="tab-menu">
					<input type="radio" class="tabs__radio" name="tabs" id="tab2" />
					<label for="tab2" class="tabs__label">Membership</label>
				</div>
				<div class="tab-menu">
					<input type="radio" class="tabs__radio" name="tabs" id="tab3" />
					<label for="tab3" class="tabs__label">Bank account</label>
				</div>
			</div>

			<div id="content-details">
				<div id="general-information" class="tabs__content" style="display: flex;">
					<div class="userInfo content-items">
				    <div class="userInfocontent">
							<img id="displayedImage" style="width: 100px; height: 100px; background: linear-gradient(0deg, #D9D9D9 0%, #D9D9D9 100%) contain no-repeat; border:1px solid #D9D9D9;border-radius: 122px" src="https://avatars.dicebear.com/api/adventurer-neutral/mail%40ashallendesign.co.uk.svg" alt="Selected Image" onclick="openFileInput()">
					    <form id="imageForm" enctype="multipart/form-data" style="display:none">
				        <input type="file" id="imageInput" accept="image/*" style="display: none;" onchange="displayImage()" name="profile_picture">
					    </form>
					    <section class="bio">
				        <p style="margin:5px 0;padding:0;font-size:1.375rem"><?= $profile->customer_name ?></p>
				        <p style="margin:5px 0;padding:0;"><?= $profile->id_ktp ?></p>
				        <p id="genderChange" style="margin:5px 0;padding:0;"><?= $profile->sex ?></p>
								<form id="gender" method="post" action="<?=base_url('profile') ?>" style="display:none;" >
									<select name="sex">
							      <option value="">Choose Gender</option>
							      <option value="Male">Male</option>
							      <option value="Female">Female</option>
							    </select>
									<input type="button" class="btn btn-outline-secondary m0" data-toggle="button" value="Cancel" id="genderCancel" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;"/>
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
						<div class="row justify-content-between">
							<h1>Personal Information</h1>
							<a href="https://docs.google.com/forms/d/e/1FAIpQLSeVWb9-pMxz52p_cx_ozoWOPGcR0V1YlvUpDZro-0e-b5MDEg/viewform?usp=sf_link" class="btn btn-outline-dark p-1" target="_blank">Request Edit</a>
						</div>
						<div id="contents_info">
							<div>
								<div>
									<span>Fullname</span>
									<p><?=$profile->customer_name;?></p>
								</div>
								<div>
									<span>Date of Birth</span>
									<p><?=$profile->date_of_birth;?></p>
								</div>
							</div>
							<div>
								<div>
									<span>Email address</span>
									<p><?=$profile->email;?></p>
								</div>
								<div>
									<span>Mobile No.</span>
									<p><?=$profile->phone_number_1;?></p>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="tabs__content col-lg-6">
					<?php
          $success_message = $this->session->flashdata('success_message');
          if (!empty($success_message) && $this->input->post('otp1')):
          ?>
            <div id="successMessage" class="alert alert-success" role="alert">
              <?php echo $success_message; ?>
            </div>
            <script>
              setTimeout(function () {
                document.getElementById("successMessage").style.display = "none";
                <?php echo json_encode($this->session->set_flashdata('success_message', null)); ?>;
              }, 5000);
            </script>
          <?php endif; ?>
					<form id="submitChangePassword" method="post" action="<?=base_url('profile') ?>">
						<h2>Change password</h2>
						<p style="color:#40507a;font-size:1rem;margin-top:20px;margin-bottom:40px;">You’ll be logged out of all sessions except this one to protect your account if anyone is trying to gain access.</p>
						<div>
							<input id="passwords" placeholder="New password" type="password" name="newChangePassword" class="mb-4" required>
							<i class="bi bi-eye-slash" style="font-size: 1.25rem;" id="togglePassword"></i>
						</div>
						<input placeholder="Re-type new password" type="password" name="verifyNewChangePassword" class="mb-5" required>
						<button type="submit" class="btn btn-primary">Submit</button>
					</form>
				</div>

				<div class="membership tabs__content">
					<h3>Membership Details</h3>
					<div id="tabs2">
					  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_1" checked>
					  <label for="tab_1" class="tabs__label2">Member ID</label>
				    <table class="table tabs__content2">
							<thead>
								<tr>
									<th>Member ID</th>
									<th>Status</th>
									<th>Remaining Installments</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
						    <?php
						    $seenValues = []; // Initialize an array to store seen values
						    for ($i = 0; $i < count($member_id); $i++) {
					        $value = $member_id[$i]->nomor_anggota;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = $member_id[$i]->sisa_pembayaran_angsuran;
					        // Check if the value is not in the seenValues array
					        if ($value !== "-" && !in_array($value, $seenValues)) {
										echo '
										<tr>
											<td>' . $value . '</td>
											<td>' . $status . '</td>
											<td>' . $sisaAngsuran . '</td>
										</tr>';
				            $seenValues[] = $value; // Add the value to the seenValues array
					        }
						    }
						    ?>
							</tbody>
				    </table>
					  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_2">
					  <label for="tab_2" class="tabs__label2">Elite / Royal Club</label>
						<table class="table tabs__content2">
							<thead>
								<tr>
									<th>Member ID</th>
									<th>Status</th>
									<th>Remaining Installments</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
						    <?php
						    $seenValues = []; // Initialize an array to store seen values
						    for ($i = 0; $i < count($member_id); $i++) {
					        $value = $member_id[$i]->nomor_anggota_elite;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = $member_id[$i]->sisa_pembayaran_angsuran;
					        // Check if the value is not in the seenValues array
					        if ($value !== "-" && !in_array($value, $seenValues)) {
				            echo '
										<tr>
											<td>' . $value . '</td>
											<td>' . $status . '</td>
											<td>' . $sisaAngsuran . '</td>
										</tr>';
				            $seenValues[] = $value; // Add the value to the seenValues array
					        }
						    }
						    ?>
							</tbody>
				    </table>
					  <input type="radio" class="tabs__radio2" name="tabs-membership" id="tab_3">
					  <label for="tab_3" class="tabs__label2">Elite Plus</label>
						<table class="table tabs__content2">
							<thead>
								<tr>
									<th>Member ID</th>
									<th>Status</th>
									<th>Remaining Installments</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
						    <?php
						    $seenValues = []; // Initialize an array to store seen values
						    for ($i = 0; $i < count($member_id); $i++) {
					        $value = $member_id[$i]->nomor_anggota_elite_plus;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = $member_id[$i]->sisa_pembayaran_angsuran;
					        // Check if the value is not in the seenValues array
					        if ($value !== "-" && !in_array($value, $seenValues)) {
										echo '
										<tr>
											<td>' . $value . '</td>
											<td>' . $status . '</td>
											<td>' . $sisaAngsuran . '</td>
										</tr>';
				            $seenValues[] = $value; // Add the value to the seenValues array
					        }
						    }
						    ?>
							</tbody>
				    </table>
					</div>
				</div>
				<div id="bank-information" class="tabs__content">
					<form id="submitBank" method="post" action="<?=base_url('profile') ?>" class="personalInfo content-items">
						<div class="row justify-content-between">
							<h1>Bank Account Information</h1>
							<div id="editBankBtn" class="editBtn">
								<span>Edit</span>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#676767" class="bi bi-pencil" viewBox="0 0 16 16">
									<path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z"/>
								</svg>
							</div>
							<input type="button" class="btn btn-outline-secondary m0" data-toggle="button" value="Cancel" id="bankCancel" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;"/>
							<input type="submit" class="btn btn-primary " data-toggle="button" value="Submit" id="bankBtn" name="bankBtn" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;"/>
						</div>
						<div id="contents_info">
							<div>
								<div class="banks">
									<span>Bank Name</span>
									<p><?=$profile->bank_name;?></p>
									<label class="input inputBank">
										<input id="bank_name" name="bank_name" class="input__field" type="text" value="<?=$profile->bank_name ?> " required/>
										<span class="input__label">Bank Name</span>
									</label>
								</div>
								<div class="banks">
									<span>Account Number</span>
									<p><?=$profile->bank_account_number;?></p>
									<label class="input inputBank">
										<input id="account_number" name="bank_account_number" class="input__field" type="text" placeholder="12345678910" value="<?=$profile->bank_account_number ?> " required/>
										<span class="input__label">Account Number</span>
									</label>
								</div>
							</div>
							<div>
								<div class="banks">
									<span>Owner Name</span>
									<p><?=$profile->bank_account_owner_name;?></p>
									<label class="input inputBank">
										<input id="owner_name" name="bank_account_owner_name" class="input__field" type="text" placeholder="Mark Zuckerberg" value="<?=$profile->bank_account_owner_name ?>" required/>
										<span class="input__label">Owner Name</span>
									</label>
								</div>
								<div class="banks">
									<span>Swift Code</span>
									<p><?=$profile->bank_account_swift_code;?></p>
									<label class="input inputBank">
										<input id="swift_code" name="bank_account_swift_code" class="input__field" type="text" placeholder="78834238" value="<?=$profile->bank_account_swift_code ?>"/>
										<span class="input__label">Swift Code</span>
									</label>
								</div>
							</div>
							<div>
								<div class="banks">
									<span>Branch Name</span>
									<p><?=$profile->bank_account_branch_name;?></p>
									<label class="input inputBank">
										<input id="branch_name" name="bank_account_branch_name" class="input__field" type="text" placeholder="KCP luwuk" value="<?=$profile->bank_account_branch_name ?>"/>
										<span class="input__label">Branch Name</span>
									</label>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
	<?php } ?>
	</div>
</main>
