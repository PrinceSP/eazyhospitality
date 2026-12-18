 <?php
	$api_img = $this->config->item('api_img');
	$lot_arr = $this->session->userdata('lot');
	if ($datapost['prdproj'] == 4) {
		$banner_proj = 'Royal Tulip';
		$lot = $lot_arr[2][1];
	} elseif ($datapost['prdproj'] == 5) {
		$banner_proj = 'Lavaya';
		$lot = $lot_arr[0][1];
	} else {
		$banner_proj = 'Tamora';
		$lot = $lot_arr[1][1];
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
 	<form method="post">
 		<?= csrf_field() ?>
 		<div class="container margin_60">
 			<div class="row">
 				<div class="col-lg-8">
 					<?php
						if ($this->session->userdata('token') == "") {
						?>
 						<div class="alert alert-info" role="alert">
 							To proceed please click
 							<br /><br />
 							<a href="<?= base_url('login') ?>"><strong>Login</strong></a>
 						</div>
 					<?php } ?>

 					<?php
						if ($this->session->userdata('token') != "") {
							$guestname = ($datapost['bookfor'] == 1) ? $profile->customer_name : $datapost['customer_name'];
							$email = ($datapost['bookfor'] == 1) ? $profile->email : $datapost['email'];
							$mobile = ($datapost['bookfor'] == 1) ? $profile->phone_number_1 : $datapost['mobile'];
							$id_card = ($datapost['bookfor'] == 1) ? $this->session->userdata('username') : $datapost['id_card'];
						?>
 						<div class="feature" style="padding: 20px; border-left:2px solid #CD5C08;">
 							<div class="row">
 								<div class="col-md-12 col-sm-12 col-12">
 									<h6><strong>Customer Details</strong></h6>
 									<hr />
 									<div class="row">
 										<div class="col-sm-12">
 											<table>
 												<tr>
 													<td>Name</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($profile->customer_name ?? '') ?></td>
 												</tr>
 												<tr>
 													<td>ID Card</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($this->session->userdata('username')) ?></td>
 												</tr>
 												<tr>
 													<td>Email</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($profile->email ?? '') ?></td>
 												</tr>
 												<tr>
 													<td>Phone number</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($profile->phone_number_1 ?? '') ?></td>
 												</tr>
 											</table>
 										</div>
 									</div>
 								</div>
 							</div>
 						</div>
 						<div class="feature" style="padding: 20px; border-left:1.5px solid #B15EFF;border-left:2px solid #FFA33C;">
 							<div class="row">
 								<div class="col-md-12 col-sm-12 col-12">
 									<h6><strong>Guest Details</strong></h6>
 									<hr />
 									<div class="row">
 										<div class="col-sm-12">
 											<table>
 												<tr>
 													<td>Guest Name</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($guestname) ?></td>
 												</tr>
 												<tr>
 													<td>ID Card</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($id_card) ?></td>
 												</tr>
 												<tr>
 													<td>Email</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($email) ?></td>
 												</tr>
 												<tr>
 													<td>Phone number</td>
 													<td width="20px" align="center">:</td>
 													<td><?= e($mobile) ?></td>
 												</tr>
 											</table>
 										</div>
 									</div>
 								</div>
 							</div>
 						</div>
 						<div class="feature" style="padding: 20px;border-left:2px solid #3D30A2;">
 							<div class="row">
 								<div class="col-md-12 col-sm-12 col-12">
 									<h6><strong>Membership Benefit</strong></h6>
 									<hr />
 									<div class="row">
 										<div class="col-sm-6">
 											<div class="form-group">
 												<label>Free Night(s)</label>
 												: <?= (int) ($datapost['free_night'] ?? 0) ?>
 											</div>
 										</div>
 									</div>
 								</div>
 							</div>
 						</div>
 						<div class="feature" style="padding: 20px;border-left:2px solid #F4CE14;">
 							<div class="row">
 								<div class="col-md-12 col-sm-12 col-12">
 									<h6><strong>Special Request</strong></h6>
 									<hr />
 									<div class="row">
 										<div class="col-sm-6">
 											<div class="form-group">
 												<p><?= e($datapost['check_in'] ?? ''); ?></p>
 												<p><?= e($datapost['check_out'] ?? ''); ?></p>
 												<p><?= e($datapost['crib'] ?? ''); ?></p>
 												<p><?= e($datapost['birthday'] ?? ''); ?></p>
 												<p><?= e($datapost['arrive'] ?? ''); ?></p>
 												<p><?= e($datapost['honeymoon'] ?? ''); ?></p>
 												<p><?= e($datapost['closeLift'] ?? ''); ?></p>
 												<p><?= e($datapost['doubleBed'] ?? ''); ?></p>
 												<p><?= e($datapost['twinBed'] ?? ''); ?></p>
 											</div>
 										</div>
 									</div>
 								</div>

 							</div>
 						</div>
 					<?php } ?>
 				</div>

 				<aside class="col-lg-4">
 					<div class="box_style_1">
 						<h3 class="inner">Booking Summary</h3>
 						<?php
							$date_1 = date_create($datapost['start_date']);
							$date_2 = date_create($datapost['end_date']);

							$tgl1 = new DateTime($datapost['start_date']);
							$tgl2 = new DateTime($datapost['end_date']);
							$jarak = $tgl2->diff($tgl1);

							?>
 						<table class="table table_summary">
 							<tbody>
 								<tr>
 									<td colspan="2" align="center">
 										<h5 style="color: #00aaff !important;"><?= e($project->room_type ?? ''); ?></h5>
 									</td>
 								</tr>
 								<tr>
 									<td>
 										Check in
 									</td>
 									<td class="text-end">
 										<?= date_format($date_1, "d F Y") ?>
 									</td>
 								</tr>
 								<tr>
 									<td>
 										Check out
 									</td>
 									<td class="text-end">
 										<?= date_format($date_2, "d F Y") ?>
 									</td>
 								</tr>
 								<tr>
 									<td>
 										Room(s)
 									</td>
 									<td class="text-end">
 										<?= (int) ($datapost['room_count'] ?? 1) ?>
 									</td>
 								</tr>
 								<tr>
 									<td>
 										Guest(s)
 									</td>
 									<td class="text-end">
 										<?= (int) ($datapost['adult'] ?? 1) ?> Adult(s) - <?= (int) ($datapost['children'] ?? 0) ?> Children
 									</td>
 								</tr>
 								<tr>
 									<td>
 										Night(s)
 									</td>
 									<td class="text-end">
 										<?= (int) ($jarak->days ?: $jarak->d) ?>
 									</td>
 								</tr>
 							</tbody>
 						</table>
 					</div>
 					<div class="box_style_1">
 						<h3 class="inner">Total Price Details </h3>
 						<table class="table table_summary">
 							<tbody>
 								<tr>
 									<td>
 										<?= (int) ($datapost['room_count'] ?? 1) ?>x <?= e($project->room_type ?? ''); ?>
 										<label>(<?= (int) ($jarak->days ?: $jarak->d) ?> night)</label>
 									</td>
 									<td class="text-end">
 										<?php
											$harga = $additional_price->price;
											echo "RP. " . number_format((((float)$harga)), 0, ',', '.');
											?>
 									</td>
 								</tr>
 								<?php
									if (!is_numeric($additional_price)) {
									?>
 									<tr>
 										<td>Peak Season Charge</td>
 										<td class="text-end">
 											Rp <?= number_format((((float) $additional_price->high_season_price)), 0, ',', '.') ?>
 										</td>
 									</tr>
 									<tr>
 										<td>Deposit Charge <br />(refundable)</td>
 										<td class="text-end">
 											Rp <?= number_format((((float) $additional_price->deposit_charge)), 0, ',', '.') ?>
 										</td>
 									</tr>
 									<?php echo ($project->room_type == "Anagata Suite") ? '<tr>
                    <td>Upgrade Charge</td>
                    <td class="text-end">
                        Rp ' . number_format(((float) $additional_price->upgrade_charge), 0, ',', '.') . '
                    </td>
                </tr>' : NULL; ?>

 									<tr>
 										<td>Amenities Charge</td>
 										<td class="text-end">
 											Rp <?= number_format((((float) $additional_price->amenities_charge)), 0, ',', '.') ?>
 										</td>
 									</tr>
 									<?php
										$ch = @$additional_price->additional_charge;
										if (is_array($ch)) {
											foreach ($ch as $charge) {
												echo '
													<tr>
														<td>' . e(ucfirst(str_replace("_", " ", (string) ($charge->display ?? '')))) . '</td>
														<td class="text-end">Rp. ' . number_format(((float) $charge->price), 0, ',', '.') . '</td>
													</tr>
												';
											}
										}
										?>
 									<tr>
 										<td>Platform Fee</td>
 										<td class="text-end">
 											Rp <?= number_format((((float)$additional_price->service_charge)), 0, ',', '.') ?>
 										</td>
 									</tr>
 									<tr class="total">
 										<td>
 											Total Price
 										</td>
 										<td class="text-end">
 											Rp <?= number_format((((float)$additional_price->total)), 0, ',', '.') ?>
 										</td>
 									</tr>
 								<?php
									}
									?>
 							</tbody>
 						</table>
 						<a class="btn_full" style="color: #fff;font-size:1rem;" onclick="goToPayment()">Pay Now</a>
 					</div>
 				</aside>
 			</div>
 		</div>
 	</form>
 </main>
 <!-- End main -->