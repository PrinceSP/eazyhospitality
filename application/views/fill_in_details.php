<?php
$api_img = $this->config->item('api_img');
$lot_arr = $this->session->userdata('lot');
$remaining_arr = $this->session->userdata('free_lot_remaining');
if ($datapost['prdproj'] == 4) {
	$banner_proj = 'Royal Tulip';
	$lot = @$lot_arr[2][1];
	$remaining = @$remaining_arr[2][1];
} elseif ($datapost['prdproj'] == 5) {
	$banner_proj = 'Lavaya';
	$lot = @$lot_arr[0][1];
	$remaining = @$remaining_arr[0][1];
} else {
	$banner_proj = 'Tamora';
	$lot = @$lot_arr[1][1];
	$remaining = @$remaining_arr[1][1];
}
?>
<section class="parallax-window" data-parallax="scroll" data-image-src="<?= safe_url($datapost['coverImage'] ?? '') ?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?= e($datapost['prdprojnm'] ?? '') ?></h1>
				</div>
			</div>
		</div>
	</div>
</section>

<main>
	<form method="post" id="bookingForm">
		<?= csrf_field() ?>
		<div class="container margin_60">
			<div class="row">
				<div class="col-lg-8">
					<?php
					if ($this->session->userdata('token') == "") {
					?>
						<section class="alert alert-info" role="alert">
							<p style="padding:0;margin:0;font-size:18px;">To proceed please click</p>
							<br /><br />
							<a href="<?= base_url('login') ?>" style="font-size:18px;"><strong>Member</strong></a>
							<a style="font-size:18px;margin:0 10px;">or</a>
							<a href="<?= base_url('register') ?>" style="font-size:18px;"><strong>Non Member</strong></a>
						</section>
					<?php } ?>

					<?php
					if ($this->session->userdata('token') != "") {
					?>
						<aside class="feature" style="padding: 20px">
							<div class="row">
								<div class="col-md-12 col-sm-12 col-12">
									<h6><strong>Customer Details</strong></h6>
									<hr />
									<div class="row">
										<div class="col-sm-6">
											<div class="form-group">
												<label><strong>Name</strong></label>
												<br /><?= e($this->session->userdata('customer_name')) ?>
											</div>
										</div>
										<div class="col-sm-6">
											<div class="form-group">
												<label><strong>ID Card No.</strong></label>
												<br /><?= e($this->session->userdata('username')) ?>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-6">
											<div class="form-group">
												<label><strong>Email</strong></label>
												<br /><?= e($this->session->userdata('email')) ?>
											</div>
										</div>
										<div class="col-sm-6">
											<div class="form-group">
												<label><strong>Phone number</strong></label>
												<br /><?= e($profile->phone_number_1 ?? '') ?>
											</div>
										</div>
									</div>
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group">
												<br />
												<label>
													<input type="radio" id="selfbook" name="bookfor" value="1" checked>
													<span>I'm booking for myself</span>
												</label>
												<br />
												<label>
													<input type="radio" id="otherbook" name="bookfor" value="2">
													<span>I'm booking for another person</span>
												</label>
												<div class="row" id="otherbook_form">
													<div class="col-sm-6">
														<div class="form-group">
															<label>Name</label>
															<input type="text" id="customer_name" name="customer_name" class="form-control" autocomplete="off">
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label>ID Card</label>
															<input type="text" id="id_card" name="id_card" class="form-control" autocomplete="off">
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label>Email</label>
															<input type="text" id="email" name="email" class="form-control" autocomplete="off">
														</div>
													</div>
													<div class="col-sm-6">
														<div class="form-group">
															<label>Phone number</label>
															<input type="text" id="mobile" name="mobile" class="form-control" autocomplete="off">
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</aside>

						<div class="feature" style="padding: 20px">
							<div class="row">
								<div class="col-md-12 col-sm-12 col-12">
									<h6><strong>Special Request</strong></h6>
									<span>All request are subject to availibility.<br /> </span>
									<hr />
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group">
												<div class="specialCheck">
													<div class="specialCheck-item">
														<input type="checkbox" name="check_in" id="early" aria-label="Early check in" value="Early Check-In (Max 14.00)">
														<label for="early">Early Check-In (Max 14.00)</label>
													</div>
													<div class="specialCheck-item">
														<input type="checkbox" name="check_out" id="late" aria-label="Late check out" value="Late Check-Out (Max 13.00)">
														<label for="late">Late Check-Out (Max 13.00)</label>
													</div>
													<div class="specialCheck-item">
														<input type="checkbox" name="arrive" id="arrive" aria-label="arrive" value="Arrive after midnight">
														<label for="arrive">Arrive after midnight</label>
													</div>
													<?php
													if ($banner_proj != "Tamora") {
														echo '
														<div class="specialCheck-item">
															<input type="checkbox" name="honeymoon" id="honeymoon" aria-label="honeymoon" value="Honeymoon set up">
															<label for="honeymoon">Honeymoon set up <span>(Standard)</span></label>
														</div>
														<div class="specialCheck-item">
															<input type="checkbox" name="crib" id="babyCrib" aria-label="Baby crib" value="Baby Crib (Upon Availibility)">
															<label for="babyCrib">Baby Crib (Upon Availibility)</label>
														</div>
														<div class="specialCheck-item">
															<input type="checkbox" name="birthday" id="birthday" aria-label="birthday" value="Birthday set up">
															<label for="birthday">Birthday set up</label>
														</div>
														';
													}
													?>
													<div class="specialCheck-item">
														<input type="checkbox" name="closeLift" id="closeLift" aria-label="closeLift" value="Close to lift">
														<label for="closeLift">Close to lift</label>
													</div>
													<?php
													if ($banner_proj == "Tamora") {
														echo '
                                <div class="specialCheck-item">
                                  <input type="checkbox" name="doubleBed" id="doubleBed" aria-label="doubleBed" value="Double Bed">
                                  <label for="doubleBed">Double Bed</label>
                                </div>
                                <div class="specialCheck-item">
                                  <input type="checkbox" name="twinBed" id="twinBed" aria-label="twinBed" value="Twin Bed">
                                  <label for="twinBed">Twin Bed</label>
                                </div>
                              ';
													}
													?>
												</div>
												<br>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php
						if ($lot > 0 || $remaining > 0):
						?>
							<div class="feature" style="padding: 20px">
								<div class="row">
									<div class="col-md-12 col-sm-12 col-12">
										<h6><strong>Membership Benefit</strong></h6>
										<hr />
										<div class="row">
											<div class="col-sm-6">
												<div class="form-group">
													<label style="color:#f00;">*You have <strong id="free_night" class="freeNightValue"><?= (int) $remaining ?></strong></strong> available free night(s)</label>
													<label>Use your free night(s) benefits</label>
													<div class="numbers-row">
														<input type="number" value="0" min="0" max="<?= (int) $remaining; ?>" id="free_night" class="qty2 form-control" name="free_night" />
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<table class="table table-striped options_cart">
							<thead>
								<tr>
									<th colspan="4">Choose your add on</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$singleBed = $project->room_type === "Premium Room" || $project->room_type === "Anagata Suite";
								$benoa = array("breakfast", "single_bed", "double_bed");
								if ($singleBed) {
									unset($additional[1]);
									unset($benoa[1]);
								}
								$filteredAdditional = array_values($additional);
								$filteredBenoa = array_values($benoa);

								$springhill = array("single_bed_sh", "upgrade_to_family_suite");
								$canggu = array("single_bed");
								$id = $datapost['prdproj'] == 4 ? $springhill : ($datapost['prdproj'] == 5 ? $filteredBenoa : $canggu);
								for ($index = 0; $index < count($id); $index++) {
									$desc = ucfirst(str_replace("_", " ", $filteredAdditional[$index]->display));
									$nightDay = (strpos($desc, "Breakfast") !== false) ? " / day" : " / night"; // Change str_contains to strpos for backward compatibility
									echo '
                  <tr>
                    <td><img style="padding:5px; width: 45px" src="../../asset/facilities/' . e($filteredAdditional[$index]->icon ?? '') . '.png" /></td>
                    <td>
                      ' . e($desc) . '
                      <br/>
                      <small>' . e(($filteredAdditional[$index]->description ?? '') . $nightDay) . '</small>
                    </td>
                    <td width="120px">Rp. ' . number_format((float) ($filteredAdditional[$index]->price ?? 0), 0, ',', '.') . '</td>
                    <td>
                      <div class="numbers-row">
                        <input type="number" value="0" min="0" max="100" id="' . e($id[$index]) . '" class="qty2 form-control" name="' . e($filteredAdditional[$index]->name ?? '') . '" >
                      </div>
                    </td>
                  </tr>
                  ';
								}
								?>
							</tbody>
						</table>
					<?php } ?>
				</div>

				<aside class="col-lg-4">
					<div class="box_style_1">
						<h3 class="inner">Booking Summary</h3>
						<?php
						$date_1 = date_create($datapost['start_date']);
						$date_2 = date_create($datapost['end_date']);
						?>
						<table class="table table_summary">
							<tbody>
								<tr>
									<td colspan="2" align="center">
										<h5 style="color: #00aaff !important;"><?= e($project->room_type ?? ''); ?></h5>
									</td>
								</tr>
								<tr>
									<td>Check-In</td>
									<td class="text-end">
										<?= date_format($date_1, "d F Y") ?>
									</td>
								</tr>
								<tr>
									<td>Check-Out</td>
									<td class="text-end">
										<?= date_format($date_2, "d F Y") ?>
									</td>
								</tr>
								<tr>
									<td>Room(s)</td>
									<td class="text-end"> <?= (int) ($datapost['room_count'] ?? 1) ?></td>
								</tr>
								<tr>
									<td>Guest(s)</td>
									<td class="text-end"> <?= (int) ($datapost['adult'] ?? 1) ?> Adult(s) - <?= (int) ($datapost['children'] ?? 0) ?> Children </td>
								</tr>
								<tr>
									<td>Night(s)</td>
									<td class="text-end">
										<?= (int) ($adds->night ?? 1) ?>
									</td>
								</tr>
							</tbody>
						</table>
					</div>
					<div class="box_style_1">
						<h3 class="inner"> Price Details </h3>
						<table class="table table_summary">
							<tbody>
								<tr>
									<td><?= (int) ($datapost['room_count'] ?? 1) ?>x <?= e($project->room_type ?? ''); ?></td>
									<td style="font-size:0.75rem" class="text-end row justify-content-end">
										<?php
										$harga = $project->price;
										echo "Rp. " . number_format(($harga), 0, ',', '.');
										?>
									</td>
								</tr>
								<tr class="peak-season-charge">
									<td>Peak Season Charge</td>
									<td style="font-size:0.75rem" class="text-end row justify-content-end">Rp. <?= number_format(($project->high_season), 0, ',', '.') ?></td>
								</tr>
								<tr class="deposit">
									<td>Deposit Charge <br />(refundable)</td>
									<td style="font-size:0.75rem" class="text-end row justify-content-end">Rp. <?= isset($adds->deposit_charge) ? number_format($adds->deposit_charge, 0, ',', '.') : 0; ?></td>
								</tr>
								<?php
								$upgradeCharge = ($project->room_type === "Anagata Suite") ? '<tr class="upgrade-charge">
                    <td>Upgrade Charge</td>
                    <td style="font-size:0.75rem" class="text-end row justify-content-end">
                        Rp.<label id="upgrade_charge" class="upgrade_charge">' .
									(isset($adds->upgrade_charge) ? number_format($adds->upgrade_charge, 0, ',', '.') : 0) .
									'</label>
                    </td>
                  </tr>' : NULL;
								?>
								<?= $upgradeCharge ?>

								<tr class="amenities">
									<td>Amenities Charge</td>
									<td style="font-size:0.75rem" class="text-end row justify-content-end">Rp. <?= isset($adds->amenities_charge) ? number_format($adds->amenities_charge, 0, ',', '.') : 0; ?></td>
								</tr>
								<?php
								$breakfast = isset($adds->breakfast) ? number_format($adds->breakfast, 0, ',', '.') : 0;
								$upgrade_to_family_suite = isset($adds->upgrade_to_family_suite) ? number_format($adds->upgrade_to_family_suite, 0, ',', '.') : 0;
								$extra_bed_single = isset($adds->extra_bed_single) ? number_format($adds->extra_bed_single, 0, ',', '.') : 0;
								$extra_double_bed = isset($adds->extra_bed) ? number_format($adds->extra_bed, 0, ',', '.') : 0;

								if ($datapost["prdproj"] == 4) {
									echo '
                      <tr class="Breakfast col-12">
                        <td>Extra Single Bed</td>
                        <td style="font-size:0.75rem" class="text-end row justify-content-end">
                          Rp.<label id="single_bed_sh" class="single_bed_sh">
                            ' . $extra_bed_single . '
                          </label>
                        </td>
                      </tr>
                      <tr class="Breakfast col-12">
                        <td>Upgrade to Family Suite</td>
                        <td style="font-size:0.75rem" class="text-end row justify-content-end">
                          Rp.<label id="upgrade_to_family_suite" class="upgrade_to_family_suite">
                            ' . $upgrade_to_family_suite . '
                          </label>
                        </td>
                      </tr>
                      ';
								} elseif ($datapost["prdproj"] == 5) {
									echo '
                      <tr class="Breakfast col-12">
                        <td>Breakfast</td>
                        <td style="font-size:0.75rem" class="text-end row justify-content-end">
                          Rp.<label id="breakfast" class="breakfast">
                            ' . $breakfast . '
                          </label>
                        </td>
                      </tr>';
									if ($project->room_type !== "Premium Room") {
										echo '
                        <tr class="Single_Bed col-12">
                          <td>Extra Single Bed <br/>(Family Type Only)</td>
                          <td style="font-size:0.75rem" class="text-end row justify-content-end">
                            Rp.<label id="single_bed" class="single_bed">
                              ' . $extra_bed_single . '
                            </label>
                          </td>
                        </tr>';
									}
									echo '
                      <tr class="Double_Bed col-12">
                        <td>Extra Double Bed</td>
                        <td style="font-size:0.75rem" class="text-end row justify-content-end">
                          Rp.<label id="double_bed" class="double_bed">
                            ' . $extra_double_bed . '
                          </label>

                        </td>
                      </tr>
                      ';
								} else {
									echo '
                      <tr class="Breakfast col-12">
                        <td>Extra Single Bed</td>
                        <td style="font-size:0.75rem" class="text-end row justify-content-end">
                          Rp.<label id="single_bed" class="single_bed">
                            ' . $extra_bed_single . '
                          </label>
                        </td>
                      </tr>
                      ';
								}

								?>
								<tr class="service_charge">
									<td>Platform Fee</td>
									<td style="font-size:0.75rem" class="text-end row justify-content-end">Rp. <?= isset($adds->service_charge) ? number_format($adds->service_charge, 0, ',', '.') : 0; ?></td>
								</tr>
							</tbody>
						</table>
						<input type="submit" class="btn_full" style="font-size:1rem;" value="Continue to review">
					</div>
				</aside>
			</div>
		</div>
	</form>
</main>

<div class="modal fade" id="confirmSubmitModal" tabindex="99" aria-labelledby="confirmModalTitle" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered modal-md">
		<div class="modal-content shadow-lg border-0 rounded-4">
			<div class="modal-header bg-primary rounded-top-4 d-flex justify-content-between align-items-center">
				<h5 class="modal-title fw-semibold mb-0 text-white" id="confirmModalTitle">Use Free Stay Benefit?</h5>
			</div>

			<div class="modal-body px-4 py-3">
				<p class="mb-3 fs-4">
					You're about to use your <strong><span id="freeNightCountText"></span></strong> available free night(s) as part of your membership benefit.
				</p>
				<p class="mb-1">Would you like to proceed with this booking?</p>
			</div>

			<div class="modal-footer border-0 px-4 pb-4 d-flex justify-content-around align-items-center">
				<button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
					Cancel
				</button>
				<button id="confirmSubmitBtn" type="button" class="btn btn-primary rounded-pill px-4">
					Yes, Continue
				</button>
			</div>
		</div>
	</div>
</div>

<script defer>
	document.addEventListener('DOMContentLoaded', function() {
		const form = document.getElementById('bookingForm');
		const textModalFreenight = document.getElementById('freeNightCountText');
		const modal = new bootstrap.Modal(document.getElementById('confirmSubmitModal'), {});
		const inputFreestay = document.getElementsByName("free_night")[0];

		// Intercept form submission
		form.addEventListener('submit', function(e) {
			if (inputFreestay.value > 0) {
				e.preventDefault(); // prevent actual form submission
				textModalFreenight.innerText = inputFreestay.value
				modal.show(); // show the confirmation modal
			}
		});

		// Handle modal confirmation
		document.getElementById('confirmSubmitBtn').addEventListener('click', function() {
			modal.hide(); // hide modal
			form.submit(); // submit the form
		});
	});
</script>