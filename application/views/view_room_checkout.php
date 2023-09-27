 <?php
$api_img = $this->config->item('api_img');
$lot_arr = $this->session->userdata('lot');

if($datapost['prdproj'] == 4)
{
	$banner_proj = 'Royal Tulip';
	$lot = @$lot_arr[2][1];
}
elseif($datapost['prdproj'] == 5)
{
	$banner_proj = 'Lavaya';
	$lot = @$lot_arr[0][1];
}
else
{
	$banner_proj = 'Tamora';
	$lot = @$lot_arr[1][1];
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
  					?>
  <!--					<div class="feature" style="padding: 20px">
  						<div class="row">
  							<div class="col-md-12 col-sm-12 col-12">
  								<h3 style="margin: 0px !important;"><?=$project->name;?></h3>
  							</div>
  						</div>
  					</div>-->
  					<div class="feature" style="padding: 20px">
  					<div class="row">
  						<div class="col-md-12 col-sm-12 col-12">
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
  										<label><strong>Username</strong></label>
  										<br/><?=$this->session->userdata('username')?>
  									</div>
  								</div>
  							</div>
  							<div class="row">
  								<div class="col-sm-6">
  									<div class="form-group">
  										<label><strong>Email</strong></label>
  										<br/><?=$this->session->userdata('email')?>
  									</div>
  								</div>
  								<div class="col-sm-6">
  									<div class="form-group">
  										<label><strong>Phone</strong></label>
  										<br/><?=$profile->phone_number_1?>
  									</div>
  								</div>
  							</div>
  							<div class="row">
  								<div class="col-sm-12">
  									<div class="form-group">
  										<br/>
  										<label><input type="radio" id="selfbook" name="bookfor" value="1" checked=""> I'm booking for my self </label>
  										<br/>
  										<label><input type="radio" id="otherbook" name="bookfor" value="2"> I'm booking for other person </label>

  										<div class="row" id="otherbook_form">
  											<div class="col-sm-6">
  												<div class="form-group">
  													<label>Name</label>
  													<input type="text" id="street_1" name="customer_name" class="form-control" autocomplete="off">
  												</div>
  											</div>
  											<div class="col-sm-6">
  												<div class="form-group">
  													<label>Email</label>
  													<input type="text" id="street_2" name="email" class="form-control" autocomplete="off">
  												</div>
  											</div>
  											<div class="col-sm-6">
  												<div class="form-group">
  													<label>Telpon</label>
  													<input type="text" id="street_2" name="email" class="form-control" autocomplete="off">
  												</div>
  											</div>
  										</div>
  									</div>
  								</div>
  							</div>
  						</div>

  					</div>
  					</div>

  					<div class="feature" style="padding: 20px">
  						<div class="row">
  							<div class="col-md-12 col-sm-12 col-12">
  								<h6><strong>Special Request</strong></h6>
                  <small>**depends on availability <br/>	</small>
  								<hr/>
  								<div class="row">
  									<div class="col-sm-12">
  										<div class="form-group">
  											<!--<label>Special Request</label>-->
  											<textarea rows="3" id="message_contact" name="notes" class="form-control" placeholder="Write your request" style="width: 100%"></textarea>
  										</div>
  									</div>
  								</div>
  							</div>

  						</div>
  					</div>


  					<?php
  					/*echo "LOT ".$lot;*/
  					if($lot > 0)
  					{
  					?>
  					<div class="feature" style="padding: 20px">
  						<div class="row">
  							<div class="col-md-12 col-sm-12 col-12">
  								<h6><strong>Membership Benefit</strong></h6>
  								<hr/>
  								<div class="row">
  									<div class="col-sm-6">
  										<div class="form-group">
  											<label>Use your free night(s) benefits</label>

  											<div class="numbers-row">
  												<input type="text" value="0" id="quantity_1" class="qty2 form-control" name="free_night">
  												<div class="inc button_inc">+</div><div class="dec button_inc">-</div>
  											</div>
  										</div>
  									</div>
  								</div>
  							</div>

  						</div>
  					</div>
  					<?php
  					}
  					else
  					{
  						echo '<input type="hidden" name="free_night" value="0">';
  					}
  					 ?>
  					<?php
  					function cariadd($data, $nama)
  					{
  						$harga = "0";
  						for($a=0; $a < count($data); $a++)
  						{
  							$n = $data[$a]->name;
  							if($nama == $n)
  							{
  								$harga = $data[$a]->price;
  							}
  						}

  						return $harga;
  					}
  					?>
  					<table class="table table-striped options_cart">
  						<thead>
  							<tr>
  								<th colspan="4">
  									Choose your add on
  								</th>
  							</tr>
  						</thead>
  						<tbody>
  							<?php
  //							print "<pre>"; print_r($additional);print "</pre>";
  							for($ad=0; $ad < count($additional); $ad++)
  							{
  								echo '
  									<tr>
  										<td><img style="padding:5px; width: 45px" src="../../asset/facilities/'.$additional[$ad]->icon.'.png" /></td>
  										<td>
  											'.ucfirst( str_replace("_", " ",  $additional[$ad]->name)).'
  											<br/>
  											<small>'.$additional[$ad]->description.'</small>
  										</td>
  										<td width="120px">Rp. '.number_format($additional[$ad]->price,0,',','.').'</td>
  										<td>
  											<div class="numbers-row">
  												<input type="text" value="0" id="quantity_1" class="qty2 form-control" name="'.$additional[$ad]->name.'">
  												<div class="inc button_inc">+</div><div class="dec button_inc">-</div>
  											</div>
  										</td>
  									</tr>
  								';
  							}
  							?>

  						</tbody>
  					</table>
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
  									<td>Rooms</td>
  									<td class="text-right"> <?=$datapost['room_count']?> Rooms </td>
  								</tr>
  								<tr>
  									<td>Guest</td>
  									<td class="text-right"> <?=$datapost['adult']+$datapost['children']?> Person </td>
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
  										<?=$datapost['room_count']?>x <?=$project->room_type;?>
  									</td>
  									<td class="text-right">
  										<?php
  										$hari = $jarak->d;
  										$harga = $project->price;
  										echo "Rp. ".number_format(($harga),0,',','.');
  										?>
  									</td>
  								</tr>
  								<tr class="total">
  									<td>
  										Total Price
  									</td>
  									<td class="text-right">
  <!--										Rp. <?=number_format((($harga) + 100000),0,',','.') ?>-->
  										Rp. <?=number_format(($harga),0,',','.') ?>
  									</td>
  								</tr>
  							</tbody>
  						</table>
  						<input type="submit"  class="btn_full" value="Continue">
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
