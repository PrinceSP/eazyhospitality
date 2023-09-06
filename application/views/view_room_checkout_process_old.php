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
 <section class="parallax-window" data-parallax="scroll" data-image-src="<?=$api_img.$banner_proj?>_1400x470.jpg" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?=$datapost['prdprojnm'] ?></h1>
					<span><?=$datapost['prdprojloc'] ?></span>
				</div>
				<div class="col-md-4">
<!--					<div id="price_single_main" class="hotel">
						<?=$project->room_type;?>
					</div>-->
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
					
//					print "<pre>";	print_r($this->session->userdata());	print "</pre><hr/>";

					
					if($this->session->userdata('token') == "")
					{
					?>
					<div class="alert alert-info" role="alert">
					To proceed please login or register
					<br/><br/>
					<a href="<?=base_url('login')?>"><strong>Login</strong></a>
					</div>
					<?php } ?>
					
					<?php
					if($this->session->userdata('token') != "")
					{
						$guestname = ($datapost['bookfor'] == 1) ? $this->session->userdata('customer_name') : $datapost['customer_name'];
					?>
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
										<td>Special Request</td>
										<td width="20px" align="center">:</td>
										<td>-</td>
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

										<?php
										function cariadd($data, $nama)
										{
											$hargaa = "0";
											for($a=0; $a < count($data); $a++)
											{
												$n = $data[$a]->name;
												if($nama == $n)
												{
													$hargaa = $data[$a]->price;
												}
											}
											
											return $hargaa;
										}
										?>
										<table>
											<?php
											$ch = $additional_price->additional_charge;
											for($ad=0; $ad < count($ch); $ad++)
											{
												echo '
													<tr>
														<td>'.$ch[$ad]->name.'</td>
														<td width="20px" align="center">:</td>
														<td>Rp. '.number_format($ch[$ad]->price,0,',','.').'</td>
													</tr>

												';
											}
											?>
												<tr>
													<td>Basic</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['basic']))
													{
//														echo "Rp. ".number_format(cariadd($additional, "basic"),0,',','.');
														echo "Rp. ".number_format(cariadd($additional, "basic"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Basic with Amenities</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['basic_with_amenities']))
													{
														echo "Rp. ".number_format(cariadd($additional, "basic_with_amenities"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Basic Complete</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['basic_complete']))
													{
														echo "Rp. ".number_format(cariadd($additional, "basic_complete"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Breakfast</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['breakfast']))
													{
														echo "Rp. ".number_format(cariadd($additional, "breakfast"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Laundry</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['laundry']))
													{
														echo "Rp. ".number_format(cariadd($additional, "laundry"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Amenities</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['amenities']))
													{
														echo "Rp. ".number_format(cariadd($additional, "amenities"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
												<tr>
													<td>Towel</td>
													<td width="20px" align="center">:</td>
													<td>
													<?php
													if(isset($datapost['towel']))
													{
														echo "Rp. ".number_format(cariadd($additional, "towel"),0,',','.');
													}
													else
													{
														echo "Rp. 0";
													}
													?>
													</td>
												</tr>
													<tr class="total">
														<td>
															<strong>Total Additional Charge</strong>
														</td>
														<td width="20px" align="center">:</td>
														<td class="text-right">
															Rp. <?=number_format(($additional_price->total_additional),0,',','.') ?>
														</td>
													</tr>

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
						<h3 class="inner"> Summary</h3>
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
										Rooms
									</td>
									<td class="text-right">
										<?=$datapost['guest']?> Rooms
									</td>
								</tr>
								<tr>
									<td>
										Guests
									</td>
									<td class="text-right">
										<?=$datapost['guest']?> Person
									</td>
								</tr>
								<tr>
									<td>
										Nights
									</td>
									<td class="text-right">
										<?=$jarak->d?>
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
									<td>
										<?=$jarak->d?>x <?=$project->room_type;?>
									</td>
									<td class="text-right">
										<?php
										$hari = $jarak->d;
										$harga = $project->price;
										echo "Rp. ".number_format(($harga),0,',','.');
										?>
									</td>
								</tr>
								<tr>
									<td>
										Peak Season Charge (if any & refundable) <label style="color:red">**</label>
									</td>
									<td class="text-right">
										Rp. 100.000
									</td>
								</tr>
								<tr>
									<td>
										Additional charge (if any)
									</td>
									<td class="text-right">
										Rp. 100.000
									</td>
								</tr>
								<tr>
									<td>
										Taxes
									</td>
									<td class="text-right">
										Rp. 100.000
									</td>
								</tr>
								<tr class="total">
									<td>
										Total Price
									</td>
									<td class="text-right">
										Rp. <?=number_format((($harga) + 100000),0,',','.') ?>
									</td>
								</tr>
							</tbody>
						</table>
						<a class="btn_full" style="color: white" onclick="myFunction()">Continue</a>
						<!--<a class="btn_full_outline" href="<?=base_url('cek/room_detail/'.$project->id_room)?>"><i class="icon-right"></i> Modify your search</a>-->
					</div>

					<div class="box_style_1">
						<h3 class="inner"> Important </h3>
						<table class="table table_summary">
							<tbody>

								<tr>
									<td>
										<label style="color:red">**)</label> The refund process takes 14 days from the date the submission is received. For your information, for refunds to credit card limits, you can check the billing statement for the following month.
									</td>
								</tr>
							</tbody>
						</table>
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
