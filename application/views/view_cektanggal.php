<?php
$api_img = $this->config->item('api_img');
// print_r($project->cover_web[0]);
if($project->id == 4)
{
	$banner_proj = 'Royal Tulip';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/ledtv.png" alt="" /><br/>LED TV</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/breakfast.png" alt="" /><br/>Breakfast</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/playground.png" alt="" /><br/>Kids Playground</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/bathtub.png" alt="" /><br/>Pool</li>
		</ul>
	';
}
elseif($project->id == 5)
{
	$banner_proj = 'Lavaya';
	$fac = '
		<ul>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/ac.png" alt="" /><br/>AC</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/wifi.png" alt="" /><br/>Wifi</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/smarttv.png" alt="" /><br/>Smart TV</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/pool.png" alt="" /><br/>Pool</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/shower.png" alt="" /><br/>Bathroom</li>
			<li><img style="width: 40px;" src="'.base_url().'asset/facilities/nosmok.png" alt="" /><br/>No Smoking & Vaping Area</li>
			<li><img  style="width: 40px;" src="'.base_url().'asset/facilities/nopet.png" alt="" /><br/>No Pet Allowed</li>
		</ul>
	';
}
else
{
	$banner_proj = 'Tamora';
	$fac = "";
}
 ?>

<section class="parallax-window" data-parallax="scroll" data-image-src="<?=$project->cover_web[0]?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?=$project->name ?></h1>
					<span><?=$project->location ?></span>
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
				<br/>
				<div id="single_tour_feat">
					<?=$fac?>
				</div>

				<div class="row">
					<div class="col-lg-3">
						<h3>Description</h3>
					</div>
					<div class="col-lg-9">
						<p><?=$project->description ?></p>
					</div>
				</div>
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
					<div class="col-md-12">
						<div class="form-group row align-items-center justify-content-between">
							<label>Room(s)</label>
							<div class="numbers-row">
								<input type="text" value="1" id="room_count" class="qty2 form-control" name="room_count">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
							<label>Adult(s) (age 13+)</label>
							<div class="numbers-row">
								<input type="text" value="1" id="adults" class="qty2 form-control" name="adult">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
							<label>Children(s) (until 12 years)</label>
							<div class="numbers-row">
								<input type="text" value="1" id="children" class="qty2 form-control" name="children">
							</div>
						</div>
					</div>
					<br>

					<input type="hidden" name="coverImage" value="<?=$project->cover_web[0] ?>"/>
					<input type="hidden" name="prdproj" value="<?=$project->id ?>"/>
					<input type="hidden" name="prdprojnm" value="<?=$project->name ?>"/>
					<input type="hidden" name="prdprojloc" value="<?=$project->location ?>"/>
					<input type="button" class="btn_full" value="Check now" id="tekan" />
				</form>
				</div>
				<!--/box_style_1 -->
				<div class="box_style_1 expose">
					<h3 class="inner">Information</h3>
					+ No durian allowed
					<br/>+ Designated Smoking Area
					<br/>+ Available Parking Space
					<br/>+ Drop-off Lobby
					<br/>+ Adults & Kids Pool
					<br/>+ Seating Area
					<br/>+ Cable TV
					<br/>+ Baby Crib (available based on request)
				</div>
			</aside>
		</div>
		<!--End row -->
	</div>
	<!--End container -->

	<div id="overlay"></div>
	<!-- Mask on input focus -->

</main>
