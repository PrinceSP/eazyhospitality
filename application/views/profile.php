<?php
$lot = $this->session->userdata("lot");
$lavaya = $lot[0][1] ?? 0;
$canggu = $lot[1][1] ?? 0;
$tulip = $lot[2][1] ?? 0;
?>
<main style="height:100%;width:100%;">
	<div id="user-profile" style="height:100%;margin-top: 100px;padding:40px;overflow-x:hidden;">
		<?php
		if ($this->session->userdata('token') != "") {
		?>
			<div id="menu-tabs-profile">
				<h3>User Settings</h3>
				<div class="tab-menu">
					<input type="radio" class="tabs__radio" name="tabs" id="tab1" checked="true" />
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
							<img id="displayedImage" style="width: 100px; height: 100px; background: linear-gradient(0deg, #D9D9D9 0%, #D9D9D9 100%) contain no-repeat; border:1px solid #D9D9D9;border-radius: 122px" src="https://api.dicebear.com/9.x/initials/svg?seed=<?= rawurlencode((string) ($profile->customer_name ?? '')) ?>" alt="Selected Image" onclick="openFileInput()">
							<form id="imageForm" enctype="multipart/form-data" style="display:none">
								<input type="file" id="imageInput" accept="image/*" style="display: none;" onchange="displayImage()" name="profile_picture">
							</form>
							<section class="bio">
								<p style="margin:5px 0;padding:0;font-size:1.375rem"><?= e($profile->customer_name ?? '') ?></p>
								<p style="margin:5px 0;padding:0;"><?= e($profile->id_ktp ?? '') ?></p>
								<p id="genderChange" style="margin:5px 0;padding:0;"><?= e($profile->sex ?? '') ?></p>
								<form id="gender" method="post" action="<?= base_url('profile') ?>" style="display:none;">
									<?= csrf_field() ?>
									<select name="sex">
										<option value="">Choose Gender</option>
										<option value="Male">Male</option>
										<option value="Female">Female</option>
									</select>
									<input type="button" class="btn btn-outline-secondary m0" data-bs-toggle="button" value="Cancel" id="genderCancel" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;" />
									<input type="submit" class="btn btn-primary " data-bs-toggle="button" value="Submit" id="tekan" style="width:80px;height:30px;display:flex;align-items:center;justify-content:center;" />
								</form>
							</section>
						</div>
						<div id="editProfileBtn" class="editBtn">
							<span>Edit</span>
							<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#676767" class="bi bi-pencil" viewBox="0 0 16 16">
								<path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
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
									<p><?= e($profile->customer_name ?? '') ?></p>
								</div>
								<div>
									<span>Date of Birth</span>
									<p><?= e($profile->date_of_birth ?? '') ?></p>
								</div>
							</div>
							<div>
								<div>
									<span>Email address</span>
									<p><?= e($profile->email ?? '') ?></p>
								</div>
								<div>
									<span>Mobile No.</span>
									<p><?= e($profile->phone_number_1 ?? '') ?></p>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="tabs__content col-lg-6">
					<?php
					$success_message = $this->session->flashdata('success_message');
					if (!empty($success_message)) :
					?>
						<div id="successMessage" class="alert alert-success" role="alert">
							<?= e($success_message) ?>
						</div>
						<script>
							setTimeout(function() {
								var msgEl = document.getElementById("successMessage");
								if (msgEl) msgEl.style.display = "none";
							}, 5000);
						</script>
					<?php endif; ?>
					<form id="submitChangePassword" method="post" action="<?= base_url('profile') ?>">
						<?= csrf_field() ?>
						<h2>Change password</h2>
						<p style="color:#40507a;font-size:1rem;margin-top:20px;margin-bottom:40px;">You'll be logged out of all sessions except this one to protect your account if anyone is trying to gain access.</p>
						<div>
							<input id="passwords" placeholder="New password" type="password" name="newChangePassword" minlength="8" class="mb-4" required>
							<i class="bi bi-eye-slash" style="font-size: 1.25rem;" id="togglePassword"></i>
						</div>
						<input placeholder="Re-type new password" type="password" name="verifyNewChangePassword" minlength="8" class="mb-5" required>
						<button type="submit" class="btn btn-primary">Submit</button>
					</form>
				</div>

				<section class="membership tabs__content">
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
									<th>Action</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
								<?php
								$seenValues = [];
								for ($i = 0; $i < count($member_id); $i++) {
									$value = $member_id[$i]->nomor_anggota;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = $member_id[$i]->sisa_pembayaran_angsuran;
									if ($value !== "-" && !in_array($value, $seenValues)) {
										echo '
                    <tr>
                      <td>' . e($value) . '</td>
                      <td>' . e($status) . '</td>
                      <td class="sisa-sangsuran">' . e($sisaAngsuran) . '</td>
                      <td>
                        <button class="btn-details btn btn-outline-info py-1 px-3" data-member-id="' . e($member_id[$i]->nomor_anggota) . '" data-type="nomor_anggota" data-bulk-amount="' . e($member_id[$i]->sisa_pembayaran_angsuran) . '">Details</button>
                      </td>
                    </tr>';
										$seenValues[] = $value;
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
									<th>Action</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
								<?php
								$seenValues = []; // Initialize an array to store seen values
								for ($i = 0; $i < count($member_id); $i++) {
									$value = $member_id[$i]->nomor_anggota_elite;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = parseRupiahToNumber($member_id[$i]->sisa_pembayaran_angsuran) * 10;

									if ($value !== "-" && !in_array($value, $seenValues)) {
										echo '
                    <tr>
                      <td>' . e($value) . '</td>
                      <td>' . e($status) . '</td>
                      <td class="sisa-sangsuran">' . e(formatRupiah($sisaAngsuran)) . '</td>
                      <td>
                        <button class="btn-details btn btn-outline-info py-1 px-3" data-member-id="' . e($member_id[$i]->nomor_anggota_elite) . '" data-type="nomor_anggota_elite" data-bulk-amount="' . e($member_id[$i]->sisa_pembayaran_angsuran) . '">Details</button>
                      </td>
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
									<th>Action</th>
								</tr>
							</thead>
							<tbody style="overflow-y: scroll;">
								<?php
								$seenValues = [];
								for ($i = 0; $i < count($member_id); $i++) {
									$value = $member_id[$i]->nomor_anggota_elite_plus;
									$status = $member_id[$i]->status == 0 ? "NOT YET PAID OFF" : "PAID";
									$sisaAngsuran = parseRupiahToNumber($member_id[$i]->sisa_pembayaran_angsuran) * 30;

									if ($value !== "-" && !in_array($value, $seenValues)) {
										echo '
                    <tr>
                      <td>' . e($value) . '</td>
                      <td>' . e($status) . '</td>
                      <td class="sisa-sangsuran">' . e(formatRupiah($sisaAngsuran)) . '</td>
                      <td>
                        <button class="btn-details btn btn-outline-info py-1 px-3" data-member-id="' . e($member_id[$i]->nomor_anggota_elite_plus) . '" data-type="nomor_anggota_elite_plus" data-bulk-amount="' . e($member_id[$i]->sisa_pembayaran_angsuran) . '">Details</button>
                      </td>
                    </tr>';
										$seenValues[] = $value;
									}
								}
								?>
							</tbody>
						</table>
					</div>
				</section>
				<div id="bank-information" class="tabs__content">
					<form id="submitBank" method="post" action="<?= base_url('profile') ?>" class="personalInfo content-items">
						<?= csrf_field() ?>
						<div class="row justify-content-between">
							<h1>Bank Account Information</h1>
							<div id="editBankBtn" class="editBtn">
								<span>Edit</span>
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#676767" class="bi bi-pencil" viewBox="0 0 16 16">
									<path d="M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168l10-10zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207 11.207 2.5zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293l6.5-6.5zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325z" />
								</svg>
							</div>
							<input type="button" class="btn btn-outline-secondary m0" data-bs-toggle="button" value="Cancel" id="bankCancel" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;" />
							<input type="submit" class="btn btn-primary " data-bs-toggle="button" value="Submit" id="bankBtn" name="bankBtn" style="width:80px;height:30px;display:none;align-items:center;justify-content:center;" />
						</div>
						<div id="contents_info">
							<div>
								<div class="banks">
									<span>Bank Name</span>
									<p><?= e($profile->bank_name ?? '') ?></p>
									<label class="input inputBank">
										<input id="bank_name" name="bank_name" class="input__field" type="text" value="<?= e($profile->bank_name ?? '') ?>" required />
										<span class="input__label">Bank Name</span>
									</label>
								</div>
								<div class="banks">
									<span>Account Number</span>
									<p><?= e($profile->bank_account_number ?? '') ?></p>
									<label class="input inputBank">
										<input id="account_number" name="bank_account_number" class="input__field" type="text" placeholder="12345678910" value="<?= e($profile->bank_account_number ?? '') ?>" required />
										<span class="input__label">Account Number</span>
									</label>
								</div>
							</div>
							<div>
								<div class="banks">
									<span>Owner Name</span>
									<p><?= e($profile->bank_account_owner_name ?? '') ?></p>
									<label class="input inputBank">
										<input id="owner_name" name="bank_account_owner_name" class="input__field" type="text" placeholder="Mark Zuckerberg" value="<?= e($profile->bank_account_owner_name ?? '') ?>" required />
										<span class="input__label">Owner Name</span>
									</label>
								</div>
								<div class="banks">
									<span>Swift Code</span>
									<p><?= e($profile->bank_account_swift_code ?? '') ?></p>
									<label class="input inputBank">
										<input id="swift_code" name="bank_account_swift_code" class="input__field" type="text" placeholder="78834238" value="<?= e($profile->bank_account_swift_code ?? '') ?>" />
										<span class="input__label">Swift Code</span>
									</label>
								</div>
							</div>
							<div>
								<div class="banks">
									<span>Branch Name</span>
									<p><?= e($profile->bank_account_branch_name ?? '') ?></p>
									<label class="input inputBank">
										<input id="branch_name" name="bank_account_branch_name" class="input__field" type="text" placeholder="KCP luwuk" value="<?= e($profile->bank_account_branch_name ?? '') ?>" />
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
<div id="paymentHistoryModal" class="custom-modal">
	<div class="custom-modal-content">
		<span class="close-button">&times;</span>
		<section class="payment-modal-header d-flex justify-content-between align-items-center">
			<h2 class=" custom-modal-title">Payment History Details</h2>
		</section>

		<div class="table-pagination-wrapper">
			<div class="custom-table-container">
				<table id="paymentTable" class="modern-table">
					<thead>
						<tr>
							<th>Due Date</th>
							<th>Payment Date</th>
							<th>Amount</th>
							<th>Note</th>
							<th>Installment No</th>
							<th>Total Lot</th>
							<th>Download Receipt</th>
							<th>Payment</th>
						</tr>
					</thead>
					<tbody id="paymentTableBody">
					</tbody>
				</table>
			</div>

			<div class="pagination-controls">
				<button id="prevPageBtn" class="pagination-btn" disabled>&laquo; Previous</button>
				<div id="pageNumbers" class="page-numbers">
				</div>
				<button id="nextPageBtn" class="pagination-btn">&raquo; Next</button>
			</div>
		</div>
	</div>
</div>
<script>
	document.addEventListener('DOMContentLoaded', function() {
		const modal = document.getElementById('paymentHistoryModal');
		const closeBtn = document.querySelector('.close-button');
		const tableBody = document.getElementById('paymentTableBody');
		const prevPageBtn = document.getElementById('prevPageBtn');
		const nextPageBtn = document.getElementById('nextPageBtn');
		const pageNumbersContainer = document.getElementById('pageNumbers');
		const remainingInstallment = document.querySelectorAll('.sisa-sangsuran')

		const rowsPerPage = 10;
		let currentPage = 1;
		let totalPages = 0;
		let currentTableData = [];
		let selectedMemberType = "";

		const springhillPHP = Number("<?= $tulip ?>");
		const lavayaPHP = Number("<?= $lavaya ?>");
		const cangguPHP = Number("<?= $canggu ?>");
		const totalLotPHP = springhillPHP + lavayaPHP + cangguPHP;

		function openModal() {
			modal.classList.add('active');
		}

		function closeModal() {
			modal.classList.remove('active');
		}

		function formatRupiah(amount) {
			const numericAmount = parseFloat(amount);
			if (isNaN(numericAmount)) return amount;
			return new Intl.NumberFormat('id-ID', {
				style: 'currency',
				currency: 'IDR',
				minimumFractionDigits: 0
			}).format(numericAmount);
		}

		function parseRupiahToNumber(rupiahString) {
			if (!rupiahString) return 0;
			return parseInt(rupiahString.replace(/[^\d]/g, '')) || 0;
		}
		let totalLot = 0;

		let spelledNumber = 1;

		if (totalLotPHP >= 30) {
			spelledNumber = 30;
		} else if (totalLotPHP >= 10 && totalLotPHP < 30) {
			spelledNumber = 10;
		} else {
			spelledNumber = 1;
		}

		function renderTable(id_member) {
			tableBody.innerHTML = '';
			const startIndex = (currentPage - 1) * rowsPerPage;
			const endIndex = startIndex + rowsPerPage;
			const pageData = currentTableData.slice(startIndex, endIndex);

			if (pageData.length === 0) {
				const noDataRow = tableBody.insertRow();
				const noDataCell = noDataRow.insertCell(0);
				noDataCell.colSpan = 11;
				noDataCell.textContent = 'No payment history found.';
				noDataCell.style.textAlign = 'center';
				noDataCell.style.padding = '20px';
				noDataCell.style.color = '#777';
				return;
			}

			pageData.forEach(item => {
				const row = tableBody.insertRow();

				row.insertCell().textContent = item.tanggal_jatuh_tempo;
				row.insertCell().textContent = item.tanggal_pembayaran || '-';
				row.insertCell().textContent = (item.e_kwitansi && item.tanggal_pembayaran !== "-") ? formatRupiah(item.jumlah_pembayaran) : formatRupiah(parseRupiahToNumber(item.jumlah_pembayaran) * spelledNumber);
				row.insertCell().textContent = item.keterangan || '-';
				row.insertCell().textContent = item.angsuran_ke;
				row.insertCell().textContent = item.jumlah_keanggotaan || '-';
				totalLot = item.jumlah_keanggotaan

				const receiptLinkCell = row.insertCell();

				if (item.e_kwitansi && item.tanggal_pembayaran !== "-" && /^https?:\/\//i.test(String(item.e_kwitansi))) {
					const link = document.createElement('a');
					link.href = item.e_kwitansi;
					link.textContent = 'Download';
					link.className = "btn btn-outline-secondary";
					link.target = '_blank';
					link.rel = 'noopener noreferrer';
					receiptLinkCell.appendChild(link);
				} else {
					receiptLinkCell.textContent = '-';
				}

				const paymentCell = row.insertCell();
				if (item.tanggal_pembayaran === "-") {
					const payBtn = document.createElement('button');
					payBtn.textContent = 'Pay';
					payBtn.className = "btn btn-success btn-md";
					payBtn.id = 'payButton';
					payBtn.style.marginLeft = '10px';
					payBtn.style.minWidth = '100px';

					const springhill = Number("<?= $tulip ?>")
					const lavaya = Number("<?= $lavaya ?>")
					const canggu = Number("<?= $canggu ?>")
					const totalLot = springhill + lavaya + canggu;

					if (totalLot <= 10) {
						paymentCell.appendChild(payBtn);
					} else if (totalLot >= 10 && totalLot < 30) {
						if (selectedMemberType === "nomor_anggota_elite") {
							paymentCell.appendChild(payBtn);
						} else {
							paymentCell.textContent = '-';
						}
					} else if (totalLot >= 30) {
						if (selectedMemberType === "nomor_anggota_elite_plus") {
							paymentCell.appendChild(payBtn);
						} else {
							paymentCell.textContent = '-';
						}
					} else {
						paymentCell.textContent = '-';
					}
					payBtn.addEventListener('click', () => prepareSessionAndRedirect(id_member, parseRupiahToNumber(item.jumlah_pembayaran) * spelledNumber, payBtn));
				} else {
					paymentCell.textContent = 'PAID';
				}
			});

			updatePaginationControls(id_member);
		}

		function prepareSessionAndRedirect(id_member, amount, btn) {
			const form = document.createElement('form');

			// console.log(id_member, amount, btn)

			// 1. UI Feedback
			const originalText = btn.textContent;
			btn.textContent = 'Processing...';
			btn.disabled = true;

			form.method = 'POST';
			form.action = '<?php echo base_url("/profile/set_payment_session"); ?>';
			form.style.display = 'none';

			const inputId = document.createElement('input');
			inputId.type = 'hidden';
			inputId.name = 'id_member';
			inputId.value = id_member;
			form.appendChild(inputId);

			const inputAmount = document.createElement('input');
			inputAmount.type = 'hidden';
			inputAmount.name = 'amount';
			inputAmount.value = amount;
			form.appendChild(inputAmount);

			const csrfName = (typeof APP_CONFIG !== 'undefined' && APP_CONFIG.csrfName)
				? APP_CONFIG.csrfName
				: (document.querySelector('meta[name="csrf-name"]')?.content || '');
			const csrfToken = (typeof APP_CONFIG !== 'undefined' && APP_CONFIG.csrfToken)
				? APP_CONFIG.csrfToken
				: (document.querySelector('meta[name="csrf-token"]')?.content || '');
			if (csrfName && csrfToken) {
				const inputCsrf = document.createElement('input');
				inputCsrf.type = 'hidden';
				inputCsrf.name = csrfName;
				inputCsrf.value = csrfToken;
				form.appendChild(inputCsrf);
			}

			document.body.appendChild(form);
			form.submit();
		}

		function updatePaginationControls(id_member) {
			totalPages = Math.ceil(currentTableData.length / rowsPerPage);

			prevPageBtn.disabled = currentPage === 1;
			nextPageBtn.disabled = currentPage === totalPages || totalPages === 0;

			pageNumbersContainer.innerHTML = '';

			for (let i = 1; i <= totalPages; i++) {
				const pageBtn = document.createElement('button');
				pageBtn.textContent = i;
				pageBtn.classList.add('page-number-btn');
				if (i === currentPage) pageBtn.classList.add('active-page');
				pageBtn.addEventListener('click', () => {
					currentPage = i;
					renderTable(id_member);
				});
				pageNumbersContainer.appendChild(pageBtn);
			}
			prevPageBtn.onclick = () => {
				currentPage--
				renderTable(id_member)
			}
			nextPageBtn.onclick = () => {
				currentPage++
				renderTable(id_member)
			}
		}

		// Close modal events
		closeBtn.addEventListener('click', closeModal);
		window.addEventListener('click', e => {
			if (e.target == modal) closeModal();
		});

		// Details button click handler
		document.querySelectorAll('.btn-details').forEach(button => {
			button.addEventListener('click', function() {
				const id_member = this.getAttribute('data-member-id');
				selectedMemberType = this.getAttribute('data-type');

				tableBody.innerHTML = '<tr><td colspan="11" style="text-align: center; padding: 20px;">Loading payment history...</td></tr>';
				pageNumbersContainer.innerHTML = '';
				prevPageBtn.disabled = true;
				nextPageBtn.disabled = true;

				openModal();

				// Remove existing bulk Pay button
				const existingPayButton = document.getElementById('payButton');
				if (existingPayButton) existingPayButton.remove();

				// Fetch payment data
				const csrfToken = (typeof APP_CONFIG !== 'undefined' && APP_CONFIG.csrfToken)
					? APP_CONFIG.csrfToken
					: (document.querySelector('meta[name="csrf-token"]')?.content || '');
				fetch('<?php echo base_url('/profile/get_installment_history'); ?>', {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json',
							'X-Requested-With': 'XMLHttpRequest',
							'X-CSRF-TOKEN': csrfToken
						},
						body: JSON.stringify({
							id_member,
							all: 1
						})
					})
					.then(response => response.json())
					.then(data => {
						currentTableData = data.data || [];
						currentPage = 1;
						renderTable(id_member);
					})
					.catch(error => {
						console.error('Error fetching payment history:', error);
						tableBody.innerHTML = '<tr><td colspan="11" style="text-align: center; color: red; padding: 20px;">Error loading data.</td></tr>';
					});
			});
		});

		updatePaginationControls();
	});
</script>