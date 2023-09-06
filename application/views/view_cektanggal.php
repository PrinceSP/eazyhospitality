<?php
$api_img = $this->config->item('api_img');

if($project->id == 4)
{
	$banner_proj = 'Royal Tulip';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="../../../asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/ledtv.png" alt="" /><br/>LED TV</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/breakfast.png" alt="" /><br/>Breakfast</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/playground.png" alt="" /><br/>Kids Playground</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/bathtub.png" alt="" /><br/>Pool</li>
		</ul>
	';
}
elseif($project->id == 5)
{
	$banner_proj = 'Lavaya';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="../../../asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/smarttv.png" alt="" /><br/>Smart TV</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/shower.png" alt="" /><br/>Bathroom</li>
			<li><img style="width: 40px;" src="../../../asset/facilities/nosmok.png" alt="" /><br/>No Smoking & Vaping Area</li>
			<li><img  style="width: 40px;" src="../../../asset/facilities/nopet.png" alt="" /><br/>No Pet Allowed</li>
		</ul>
	';
}
else
{
	$banner_proj = 'Tamora';
	$fac = "";
/*	$fac = '
		<ul>
			<li><i class="icon_set_1_icon-24"></i>AC</li>
			<li><i class="icon_set_1_icon-86"></i>Wifi</li>
			<li><i class="icon_set_2_icon-116"></i>Smart TV</li>
			<li><i class="icon_set_2_icon-110"></i>Pool</li>
			<li><i class="icon_set_2_icon-118"></i>Shower</li>
			<li><i class="icon_set_1_icon-27"></i>Parking</li>
			<li><i class="icon_set_1_icon-12"></i>Lift</li>
		</ul>
	';*/
}
 ?>

<section class="parallax-window" data-parallax="scroll" data-image-src="<?=$api_img.$banner_proj?>_1400x470.jpg" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?=$project->name ?></h1>
					<span><?=$project->location ?></span>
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

	<div class="container margin_60">
		<div class="row">
			<div class="col-lg-8" id="single_tour_desc">
				<div id="single_tour_feat">
					<?=$fac?>
<!--					<ul>
						<li><i class="icon_set_2_icon-116"></i>Plasma TV</li>
						<li><i class="icon_set_1_icon-86"></i>Free Wifi</li>
						<li><i class="icon_set_2_icon-110"></i>Poll</li>
						<li><i class="icon_set_1_icon-59"></i>Breakfast</li>
						<li><i class="icon_set_1_icon-22"></i>Pet allowed</li>
						<li><i class="icon_set_1_icon-13"></i>Accessibiliy</li>
						<li><i class="icon_set_1_icon-27"></i>Parking</li>
					</ul>-->
				</div>
				<!-- Map button for tablets/mobiles -->
				<div id="Img_carousel" class="slider-pro">
					<div class="sp-slides">
						<?php
						$thumb = "";
						$detweb = $project->detail_web;
						for($i=0; $i < count($detweb); $i++)
						{
							echo '
							<div class="sp-slide">
								<img alt="Image" class="sp-image" src="<?=base_url()?>/asset/css/images/blank.gif" data-src="'.$detweb[$i].'" data-small="'.$detweb[$i].'" data-medium="'.$detweb[$i].'" data-large="'.$detweb[$i].'" data-retina="'.$detweb[$i].'">
							</div>
							';
							
							$thumb .= '<img alt="Image" class="sp-thumbnail" src="'.$detweb[$i].'">';
						}
						?>
						
					</div>
					<div class="sp-thumbnails">
						<?=$thumb?>
					</div>
				</div>

				<hr>

				<div class="row">
					<div class="col-lg-3">
						<h3>Description</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->description ?></p>
						
						<!-- End row  -->
					</div>
					<!-- End col-md-9  -->
				</div>
				<!-- End row  -->

				<hr>


			</div>
			<!--End  single_tour_desc-->

			<aside class="col-lg-4">
				<div class="box_style_1 expose">
					<h3 class="inner">Check Availability</h3>
					<form method="post" action="<?=base_url('cek/room') ?>"  id="myform">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label><i class="icon-calendar-7"></i> Check in</label>
								<input class="date-pick form-control" id="checkin" data-date-format="yyyy-mm-dd" name="start_date" type="text" autocomplete="off" value="<?=date("Y-m-d")?>">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label><i class="icon-calendar-7"></i> Check out</label>
								<input class="date-pick form-control" id="checkout" data-date-format="yyyy-mm-dd" name="end_date" type="text" autocomplete="off" value="<?=date("Y-m-d")?>">
							</div>
						</div> 
					</div>
					<div class="row">
						<div class="col-6">
							<div class="form-group">
								<label>Rooms</label>
								<div class="numbers-row">
									<input type="text" value="1" id="adults" class="qty2 form-control" name="room_count">
								</div>
							</div>
						</div>
						<div class="col-6">
							<div class="form-group">
								<label>Guests</label>
								<div class="numbers-row">
									<input type="text" value="1" id="adults" class="qty2 form-control" name="guest">
								</div>
							</div>
						</div>
					</div>
					<br>

					<input type="hidden" name="prdproj" value="<?=$project->id ?>"/>
					<input type="hidden" name="prdprojnm" value="<?=$project->name ?>"/>
					<input type="hidden" name="prdprojloc" value="<?=$project->location ?>"/>
					<input  type="button" class="btn_full" value="Check now" id="tekan" />
				</form>
				</div>
				<!--/box_style_1 -->

				<div class="box_style_1 expose">
					<h3 class="inner">Information</h3>

					+ No durian allowed
					<br/>+ Parking (TBC)
					<br/>+ Safe deposit box
					<br/>+ Hairdryer
					<br/>+ Seating area
					<br/>+ Electronic kettle
					<br/>+ Cable channels
					<br/>+ Dining table
					<br/>+ Dressing table
					<br/>+ Kids pool

<!--                    <img src="<?=base_url('asset/img')?>/wa_gede.png" alt="" width="80px" /><br/><br/>
					<h4><span>More info</span> by WA</h4>
					<a href="https://api.whatsapp.com/send?phone=+628111717535&text=Halo, I Need More Information" class="phone">+62 811-1717-535</a>
					<small>Monday to Friday 9.00am - 6.00pm</small>-->
				</div>

			</aside>
		</div>
		<!--End row -->
	</div>
	<!--End container -->

	<div id="overlay"></div>
	<!-- Mask on input focus -->

</main>


