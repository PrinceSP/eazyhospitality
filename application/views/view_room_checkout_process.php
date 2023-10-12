 <?php
$api_img = $this->config->item('api_img');
$lot_arr = $this->session->userdata('lot');

if($datapost['prdproj'] == 4)
{
	$banner_proj = 'Royal Tulip';
	$lot = $lot_arr[2][1];
}
elseif($datapost['prdproj'] == 5)
{
	$banner_proj = 'Lavaya';
	$lot = $lot_arr[0][1];
}
else
{
	$banner_proj = 'Tamora';
	$lot = $lot_arr[1][1];
}


 ?>
 <section class="parallax-window" data-parallax="scroll" data-image-src="<?=$datapost['coverImage']?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?=$datapost['prdprojnm'] ?></h1>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End section -->

	<main>
		<form method="post">
		<div class="container margin_60">
			<div class="row">
				<div class="col-lg-8">
					<?php
					if($this->session->userdata('token') == "")
					{
					?>
					<div class="alert alert-info" role="alert">
					To proceed please click
					<br/><br/>
          <a href="<?=base_url('login')?>"><strong>Member</strong></a>
          <p>or</p>
          <a href="<?=base_url('register')?>"><strong>Non Member</strong></a>
					</div>
					<?php } ?>

					<?php
					if($this->session->userdata('token') != "")
					{
						$guestname = ($datapost['bookfor'] == 1) ? $this->session->userdata('customer_name') : $datapost['customer_name'];
						$email = ($datapost['bookfor'] == 1) ? $this->session->userdata('email') : $datapost['email'];
						$mobile = ($datapost['bookfor'] == 1) ? $this->session->userdata('mobile') : $datapost['mobile'];
					?>
					<div class="feature" style="padding: 20px">
  					<div class="row">
  						<div class="col-md-12 col-sm-12 col-12">
  							<h6><strong>Member Details</strong></h6>
  							<hr/>
  							<div class="row">
  								<div class="col-sm-12">
  								<table>
  									<tr>
  										<td>Member Name</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$guestname?></td>
  									</tr>
  									<tr>
  										<td>Email</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$email?></td>
  									</tr>
  									<tr>
  										<td>Mobile No.</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$mobile?></td>
  									</tr>
  								</table>


  								</div>

  							</div>
  						</div>
  					</div>
					</div>
					<div class="feature" style="padding: 20px">
  					<div class="row">
  						<div class="col-md-12 col-sm-12 col-12">
  							<h6><strong>Guest Details</strong></h6>
  							<hr/>
  							<div class="row">
  								<div class="col-sm-12">
  								<table>
  									<tr>
  										<td>Guest Name</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$guestname?></td>
  									</tr>
  									<tr>
  										<td>Email</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$email?></td>
  									</tr>
  									<tr>
  										<td>Mobile No.</td>
  										<td width="20px" align="center">:</td>
  										<td><?=$mobile?></td>
  									</tr>
  								</table>


  								</div>

  							</div>
  						</div>
  					</div>
					</div>

					<div class="feature" style="padding: 20px">
						<div class="row">
							<div class="col-md-12 col-sm-12 col-12">
								<h6><strong>Special Request</strong></h6>
								<hr/>
								<div class="row">
									<div class="col-sm-6">
										<div class="form-group">
											<?=@$datapost['notes']?>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>

					<div class="feature" style="padding: 20px">
						<div class="row">
							<div class="col-md-12 col-sm-12 col-12">
								<h6><strong>Membership Benefit</strong></h6>
								<hr/>
								<div class="row">
									<div class="col-sm-6">
										<div class="form-group">
											<label>Free Night(s)</label>
											: <?=@$datapost['free_night']?>
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
					<div class="feature" style="padding: 20px">
						<div class="row">
							<div class="col-md-12 col-sm-12 col-12">
								<h6><strong>Additional Charges</strong></h6>
								<hr/>
								<div class="row">
									<div class="col-sm-12">

										<table>
											<?php
											if(is_numeric($additional_price))
											{
												echo '
													<tr class="total">
														<td>
															<strong>Message</strong>
														</td>
														<td width="20px" align="center">:</td>
														<td class="text-right" style="color:red">
															'.$additional_price_message.'
														</td>
													</tr>
												';
											}
											else
											{
												$ch = $additional_price->additional_charge;
												for($ad=0; $ad < count($ch); $ad++)
												{
													echo '
														<tr>
															<td>'.ucfirst(str_replace("_", " ",  $ch[$ad]->name)).'</td>
															<td width="20px" align="center">:</td>
															<td>Rp. '.number_format($ch[$ad]->price,0,',','.').'</td>
														</tr>

													';
												}

												echo '
													<tr class="total">
														<td>
															<strong>Total Additional Charge</strong>
														</td>
														<td width="20px" align="center">:</td>
														<td class="text-right">
															Rp. '.number_format(($additional_price->total_additional),0,',','.') .'
														</td>
													</tr>
												';
											}
											?>

										</table>


									</div>
								</div>
							</div>

						</div>
					</div>


					<?php } ?>

<!--					<div class="add_bottom_15"><small>* Prices for person.</small>
					</div>-->
				</div>
				<!-- End col-lg-8 -->

				<aside class="col-lg-4">
					<div class="box_style_1">
						<h3 class="inner">Booking Summary</h3>
							<?php
							$date_1=date_create($datapost['start_date']);
							$date_2=date_create($datapost['end_date']);

							$tgl1 = new DateTime($datapost['start_date']);
							$tgl2 = new DateTime($datapost['end_date']);
							$jarak = $tgl2->diff($tgl1);

							?>
						<table class="table table_summary">
							<tbody>
								<tr>
									<td colspan="2" align="center">
										<h5 style="color: #00aaff !important;"><?=$project->room_type;?></h5>
									</td>
								</tr>
								<tr>
									<td>
										Check in
									</td>
									<td class="text-right">
										<?=date_format($date_1,"d F Y")?>
									</td>
								</tr>
								<tr>
									<td>
										Check out
									</td>
									<td class="text-right">
										<?=date_format($date_2,"d F Y")?>
									</td>
								</tr>
								<tr>
									<td>
										Room(s)
									</td>
									<td class="text-right">
										<?=$datapost['room_count']?>
									</td>
								</tr>
								<tr>
									<td>
										Guest(s)
									</td>
									<td class="text-right">
										<?=$datapost['adult']?> Adult(s) - <?=$datapost['children']?> Children
									</td>
								</tr>
								<tr>
									<td>
										Night(s)
									</td>
									<td class="text-right">
										<?=$jarak->d?>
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
										<?=$datapost['room_count']?>x <?=$project->room_type;?>
									</td>
									<td class="text-right">
										<?php
										$hari = $jarak->d;
										$harga = $additional_price->price;
										echo "Rp. ".number_format(($harga),0,',','.');
										?>
									</td>
								</tr>
								<?php
								if(!is_numeric($additional_price))
								{
								?>
								<tr>
									<td>
										Deposit Charge (if any & refundable) <label style="color:red">**</label>
									</td>
									<td class="text-right">
										<?=number_format(($additional_price->high_season_price),0,',','.')?>
									</td>
								</tr>
								<tr>
									<td>
										Additional charge
                    <label>(if any)</label>
									</td>
									<td class="text-right">
										Rp. <?=number_format(($additional_price->total_additional),0,',','.') ?>
									</td>
								</tr>
								<tr class="total">
									<td>
										Total Price
									</td>
									<td class="text-right">
										Rp. <?=number_format(($additional_price->total),0,',','.') ?>
									</td>
								</tr>
								<?php
								}
								?>
							</tbody>
						</table>
						<a class="btn_full" style="color: #fff;font-size:1rem;" onclick="myFunction()">Pay Now</a>
					</div>

				</aside>
				<!-- End aside -->

			</div>
			<!--End row -->
		</div>
		<!--End container -->
		</form>
	</main>
	<!-- End main -->
