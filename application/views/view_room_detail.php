 <?php
$api_img = $this->config->item('api_img');

if($datapost['prdproj'] == 4)
{
	$banner_proj = 'Royal Tulip';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="../../../asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/smarttv.png" alt="" /><br/>LED TV</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/breakfast.png" alt="" /><br/>Breakfast</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/playground.png" alt="" /><br/>Kids Playground</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/bathtub.png" alt="" /><br/>Pool</li>
		</ul>
	';
}
elseif($datapost['prdproj'] == 5)
{
	$banner_proj = 'Lavaya';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="../../../asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/smarttv.png" alt="" /><br/>Smart TV</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/shower.png" alt="" /><br/>Bathroom</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/nosmok.png" alt="" /><br/>No Smoking</li>
			<li><img  style="width: 40px;" src="../../../asset/facilities/nopet.png" alt="" /><br/>No Pet Allowed</li>
		</ul>
	';
}
else
{
	$banner_proj = 'Tamora';
	$fac = "";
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
						from/per night <span><sup>$</sup>95</span>
					</div>-->
				</div>
			</div>
		</div>
	</div>
</section>
<!-- End section -->

 <main>


	<div class="collapse" id="collapseMap">
		<div id="map" class="map"></div>
	</div>
	<!-- End Map -->

	<div class="container margin_60">
		<div class="row">
			<div class="col-lg-8" id="single_tour_desc">
				<div id="single_tour_feat">
					<ul>
					<?php
						$fac = $project->icon_facilities_web;
						for($f=0; $f<count($fac); $f++)
						{
							echo '<li><img style="width: 40px;" src="../../../asset/facilities/'.$fac[$f].'.png" alt="" /><br/>'.ucfirst($fac[$f]).'</li>';
						}
					?>
					</ul>
				</div>
				<!-- Map button for tablets/mobiles -->
				<div id="Img_carousel" class="slider-pro">
					<div class="sp-slides">

						<?php
						for($g=0; $g<count($project->photo); $g++)
						{
							echo '
							<div class="sp-slide">
								<img alt="Image" class="sp-image" src="'.base_url().'/asset/css/images/blank.gif" data-src="'.$project->photo[$g].'" data-small="'.$project->photo[$g].'" data-medium="'.$project->photo[$g].'" data-large="'.$project->photo[$g].'" data-retina="'.$project->photo[$g].'">
							</div>
							';
						}
						?>

					</div>
					<div class="sp-thumbnails">
						<?php
						for($g=0; $g<count($project->photo); $g++)
						{
							echo '
								<img alt="Image" class="sp-thumbnail" src="'.$project->photo[$g].'">
							';
						}
						?>

					</div>
				</div>

				<hr>

				<div class="row">
					<div class="col-lg-3">
						<h3>Info</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->info; ?></p>
					</div>
					<!-- End col-md-9  -->
				</div>
				<!-- End row  -->
				<hr>

				<div class="row">
					<div class="col-lg-3">
						<h3>Bedroom</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->bed_size; ?></p>
					</div>
					<!-- End col-md-9  -->
				</div>
				<!-- End row  -->
				<hr>

				<div class="row">
					<div class="col-lg-3">
						<h3>Room Facilities</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->room_facilities; ?></p>
					</div>
					<!-- End col-md-9  -->
				</div>
				<!-- End row  -->
				<hr>

				<div class="row">
					<div class="col-lg-3">
						<h3>Bathroom</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->bathroom; ?></p>
					</div>
					<!-- End col-md-9  -->
				</div>
				<!-- End row  -->
				<hr>



			</div>
			<!--End  single_tour_desc-->

			<aside class="col-lg-4">
				<div class="box_style_1 expose">
<!--					<h3 class="inner">Total Price</h3>-->
					<!--<form method="post" action="<?=base_url('cek/checkout/'.$project->id_room)?>">-->
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
							<?php
							$date_1=date_create($datapost['start_date']);
							$date_2=date_create($datapost['end_date']);
							
							$tgl1 = new DateTime($datapost['start_date']);
							$tgl2 = new DateTime($datapost['end_date']);
							$jarak = $tgl2->diff($tgl1);
							?>
								<center><h5 style="color: #00aaff !important;"><?=$project->room_type;?></h5></center><hr/>
								<label>Total price for <?=$datapost['start_date']?>, <?=$jarak->d?> Night(s), <?=$datapost['guest']?> Guest(s) </label>
								<label style="    color: #e04f67;font-size: 16px;font-weight: bold;text-transform: uppercase;white-space: nowrap;"><br/>Rp. <?=number_format(($project->price),0,',','.') ?></label>
							</div>
						</div>
					</div>

					<br>

					<input type="hidden" name="prdproj" value="<?=$project->id_project ?>"/>
					<a href="<?=base_url('cek/checkout/'.$project->id)?>"><input  type="button" class="btn_full" value="Choose"/></a>
				<!--</form>-->
				</div>
				<!--/box_style_1 -->

				<div class="box_style_4">
					<h3 class="inner">Reschedule & cancellation</h3>
					<hr/>
					This reservation is non-reschedule and non-refundable
				</div>

			</aside>
		</div>
		<!--End row -->
	</div>
	<!--End container -->

	<div id="overlay"></div>
	<!-- Mask on input focus -->

</main>


