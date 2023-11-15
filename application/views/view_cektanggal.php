<?php
$api_img = $this->config->item('api_img');
$this->load->library('user_agent');
if($project->id == 4)
{
	$banner_proj = 'Royal Tulip';
	$locations = array(
	    "Sidewalk Jimbaran",
	    "Kubu Beach",
			"Rock Bar",
	    "Samasta Lifestyle Village",
	    "Ngurah Rai International Airport"
	);

	$fac = '
		<ul class="facilities">
			<li>
				<img src="'.base_url().'asset/img/icons/AC_BLK.png" alt="AC_BLK" />
				<p>AC</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/SPA.png" alt="SPA" />
				<p>Spa</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/KIDSPLAYAREA.png" alt="KIDSPLAYAREA" />
				<p>Kids Play Area</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/breakfast.png" alt="Breakfast" />
				<p>Breakfast</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_SMOKING_BLK.png" alt="NO_SMOKING_BLK" />
				<p>No Smoking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_VAPING_BLK_1.png" alt="NO_VAPING_BLK_1" />
				<p>No Vaping</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/bathtub.png" alt="Pool" />
				<p>Bathtub</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/SWIMMING_POOL_BLK.png" alt="SWIMMING_POOL_BLK" />
				<p>Swimming Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/AIRPORT_TRANSFER_BLK.png" alt="AIRPORT_TRANSFER_BLK" />
				<p>Airport Transfer</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/CONCIERGE_BLK.png" alt="CONCIERGE_BLK" />
				<p>24-Hour Front Office</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/ELEVATOR_BLK.png" alt="ELEVATOR_BLK" />
				<p>Elevator</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/GUEST_SERVICE_BLK.png" alt="GUEST_SERVICE_BLK" />
				<p>Guest Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/KIDS_POOL_BLK.png" alt="KIDS_POOL_BLK" />
				<p>Kids Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/LUGGAGE_SERVICE_BLK.png" alt="LUGGAGE_SERVICE_BLK" />
				<p>Luggage Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_DURIAN_BLK_1.png" alt="NO_DURIAN_BLK_1" />
				<p>No Durian</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_PET_BLK_1.png" alt="NO_PET_BLK_1" />
				<p>No Pet Allowed</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/PARKING_BLK.png" alt="PARKING_BLK" />
				<p>Parking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/GYM.png" alt="GYM" />
				<p>Gym</p>
			</li>
		</ul>
	';
}
elseif($project->id == 5)
{
	$banner_proj = 'Lavaya';
	$locations = array(
	    "Ngurah Rai International Airport",
	    "Kuta Beach",
	    "Bali International Convention Center",
	    "Tegal Wangi Beach",
	    "Garuda Wisnu Kencana"
	);

	$fac = '
		<ul class="facilities">
			<li>
				<img src="'.base_url().'asset/img/icons/AC_BLK.png" alt="AC_BLK" />
				<p>AC</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/AIRPORT_TRANSFER_BLK.png" alt="AIRPORT_TRANSFER_BLK" />
				<p>Airport Transfer</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/ASSEMBLY_POINT_BLK.png" alt="ASSEMBLY_POINT_BLK" />
				<p>Assembly Point</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/BABY_CRIB_BLK_1.png" alt="BABY_CRIB_BLK_1" />
				<div style="padding:0;margin:0;">
					<p style="padding:0;margin:0;">Baby Crib</p>
					<p style="padding:0;margin:0;">(upon request)</p>
				<div>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/CONCIERGE_BLK.png" alt="CONCIERGE_BLK" />
				<p>24-Hour Front Office</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/ELEVATOR_BLK.png" alt="ELEVATOR_BLK" />
				<p>Elevator</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/GUEST_SERVICE_BLK.png" alt="GUEST_SERVICE_BLK" />
				<p>Guest Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/KETTLE_BLK.png" alt="KETTLE_BLK" />
				<p>Kettle</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/KIDS_POOL_BLK.png" alt="KIDS_POOL_BLK" />
				<p>Kids Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/LUGGAGE_ROOM_BLK.png" alt="LUGGAGE_ROOM_BLK" />
				<p>Luggage Room</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/LUGGAGE_SERVICE_BLK.png" alt="LUGGAGE_SERVICE_BLK" />
				<p>Luggage Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_DURIAN_BLK_1.png" alt="NO_DURIAN_BLK_1" />
				<p>No Durian</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_PET_BLK_1.png" alt="NO_PET_BLK_1" />
				<p>No Pet Allowed</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_SMOKING_BLK.png" alt="NO_SMOKING_BLK" />
				<p>No Smoking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_VAPING_BLK_1.png" alt="NO_VAPING_BLK_1" />
				<p>No Vaping</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/PARKING_BLK.png" alt="PARKING_BLK" />
				<p>Parking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/SWIMMING_POOL_BLK.png" alt="SWIMMING_POOL_BLK" />
				<p>Swimming Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/VIDEO_SURVEILLANCE_BLK.png" alt="VIDEO_SURVEILLANCE_BLK" />
				<p>CCTV Monitoring</p>
			</li>
		</ul>
	';
}
else
{
	$banner_proj = 'Tamora';
	$locations = array(
	  "Finns Beach Club",
	  "Atlas Beach Club",
	  "Finns Recreation Club",
	  "Berawa Beach",
		"Love Anchor Store"
	);
	$fac = '
		<ul class="facilities">
			<li>
				<img src="'.base_url().'asset/img/icons/AC_BLK.png" alt="AC_BLK" />
				<p>AC</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/VIDEO_SURVEILLANCE_BLK.png" alt="VIDEO_SURVEILLANCE_BLK" />
				<p>CCTV Monitoring</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/LUGGAGE_ROOM_BLK.png" alt="LUGGAGE_ROOM_BLK" />
				<p>Luggage Room</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/breakfast.png" alt="Breakfast" />
				<p>Breakfast</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_SMOKING_BLK.png" alt="NO_SMOKING_BLK" />
				<p>No Smoking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_VAPING_BLK_1.png" alt="NO_VAPING_BLK_1" />
				<p>No Vaping</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/OFURO.png" alt="OFURO" />
				<p>Ofuro Bathtub</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/SWIMMING_POOL_BLK.png" alt="SWIMMING_POOL_BLK" />
				<p>Swimming Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/AIRPORT_TRANSFER_BLK.png" alt="AIRPORT_TRANSFER_BLK" />
				<p>Airport Transfer</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/CONCIERGE_BLK.png" alt="CONCIERGE_BLK" />
				<p>24-Hour Front Office</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/ELEVATOR_BLK.png" alt="ELEVATOR_BLK" />
				<p>Elevator</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/GUEST_SERVICE_BLK.png" alt="GUEST_SERVICE_BLK" />
				<p>Guest Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/KIDSPLAYAREA.png" alt="KIDSPLAYAREA" />
				<p>Kids Play Area</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/LUGGAGE_SERVICE_BLK.png" alt="LUGGAGE_SERVICE_BLK" />
				<p>Luggage Service</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_DURIAN_BLK_1.png" alt="NO_DURIAN_BLK_1" />
				<p>No Durian</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/NO_PET_BLK_1.png" alt="NO_PET_BLK_1" />
				<p>No Pet Allowed</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/PARKING_BLK.png" alt="PARKING_BLK" />
				<p>Parking</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/RESTAURANT.png" alt="RESTAURANT" />
				<p>Restaurant</p>
			</li>
		</ul>
	';
}
 ?>

<section class="parallax-window" data-parallax="scroll" data-image-src="<?=$project->cover_web[0]?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2" >
		<img style="height:125px;width:125px;position:absolute;top:-370px;left:47%" src="<?=$project->icon_web[0]?>"/>
		<div style="display:flex;align-items:center;justify-content:center;flex-direction:row;width:100%;">
			<h1 style="text-align:center;"><?=$project->name ?></h1>
		</div>
	</div>
</section>
<!-- End section -->

 <main id="mainContent" style="font-family:MuseoSans,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;height:100%;">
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
			</div>
			<!--End  single_tour_desc-->

			<aside class="col-lg-4">
				<div class="box_style_1 expose">
					<h3 class="inner">Check Availability</h3>
					<!-- <form method="" action=""  id="myform"> -->
					<form method="post" action="<?=base_url('cek/room') ?>"  id="myform">
					<div class="row">
						<div class="col-md-6">
							<div class="form-group">
								<label style="font-size:1rem;"><i class="icon-calendar-7"></i> Check-In</label>
								<input style="font-size:1rem;" class="date-pick form-control" id="checkin" data-date-format="yyyy-mm-dd" name="start_date" type="text" autocomplete="off" value="<?=date("Y-m-d")?>">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label style="font-size:1rem;"><i class="icon-calendar-7"></i> Check-Out</label>
								<input style="font-size:1rem;" class="date-pick form-control" id="checkout" data-date-format="yyyy-mm-dd" name="end_date" type="text" autocomplete="off" value="<?=date("Y-m-d", strtotime(' +1 day'))?>">
							</div>
						</div>
					</div>
					<div class="col-md-12">
						<div class="form-group row align-items-center justify-content-between">
							<label style="font-size:1rem;">Room(s)</label>
							<div class="numbers-row">
								<input style="font-size:1rem;" type="number" min="0" max="10" value="1" id="room_count" class="qty2 form-control" name="room_count">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
							<label style="font-size:1rem;">Adult(s) (age 10+)</label>
							<div class="numbers-row">
								<input style="font-size:1rem;" type="number" min="0" max="10" value="2" id="adults" class="qty2 form-control" name="adult">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
								<label style="font-size:1rem;">Children (10 years old)</label>
							<div class="numbers-row">
								<input style="font-size:1rem;" type="number" min="0" max="10" value="0" id="children" class="qty2 form-control" name="children">
							</div>
						</div>
					</div>
					<br>
					<br>

					<input type="hidden" name="coverImage" value="<?=$project->cover_web[0] ?>"/>
					<input type="hidden" name="prdproj" value="<?=$project->id ?>"/>
					<input type="hidden" name="prdprojnm" value="<?=$project->name ?>"/>
					<input type="hidden" name="prdprojloc" value="<?=$project->location ?>"/>
					<input type="submit" class="btn_full" value="Check now" id="tekan" style="font-size:1rem;margin-bottom:18px;margin-top:30px;"/>
				</form>
			 </div>
			</aside>
		</div>

		<!-- <p id="seeMaps">See Maps</p> -->
		<!--End row -->
		<br>
		<div class="containerDesc">
			<div class="leftDesc">
				<div class="description aboutTheHotel">
					<div class="mores">
						<h4 style="font-weight:700;">About <?=$project->name?></h4>
						<p class="readMoreBtn">Read More</p>
					</div>
					<div>
						<p class="firstParag"><?=mb_strimwidth($project->description, 0, 135, "...") ?></p>
					</div>
				</div>
				<div class="description aboutTheHotel">
					<div class="mores">
						<h4 style="font-weight:700;">In The Area</h4>
						<p class="readMoreBtn">Read More</p>
					</div>
					<div>
						<p class="firstParag"><?=mb_strimwidth($project->location, 0, 135, "...") ?></p>
					</div>
				</div>
				<div class="description aboutTheHotel mapsBg">
					<div class="mores">
						<h4 style="font-weight:700;">Nearest Location</h4>
						<!-- <p class="readMoreBtn">Open Maps</p> -->
						<a href="<?php
							if ($this->uri->segment('3')==5) {
								echo "http://maps.google.com?q=-8.769854439850779,115.21999729914522";
							}elseif ($this->uri->segment('3')==4) {
								echo "http://maps.google.com?q=-8.79255909487456,115.14486252736965";
							}else {
								echo "http://maps.google.com?q=-8.660694788321207,115.13940745807355";
							}
						 ?>" class="readMoreBtn" target="_blank">Open Maps</a>
					</div>
					<br>
					<div class="pinpointContainer">
						<?php
							for ($i = 0; $i < count($locations); $i++) {
							  echo '<span class="pinpoint">' . $locations[$i] . '</span>';
							}
						 ?>
					</div>
				</div>
			</div>
			<div class="rightDesc">
				<div>
					<h4 style="font-weight:700;">Hotel Facilities</h4>
					<hr>
				</div>
				<?=$fac?>
			</div>
		</div>
	</div>
	<!--End container -->
	<div id="overlay"></div>
	<div id="myModal" class="modal">

		<div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">About The Hotel</h3>
				<span class="cross-stand-alone"></span>
      </div>
      <div class="modal-body">
				<p style="font-size:1rem;text-align:justify;"><?=$project->description?></p>
      </div>
    </div>
  </div>
	<div id="inTheArea" class="modal">
		<div class="modal-content">
      <div class="modal-header">
        <h3 class="modal-title">In The Area</h3>
				<span class="cross-stand-alone"></span>
      </div>
      <div class="modal-body">
				<p style="font-size:1rem;text-align:justify;"><?=$project->location?></p>
      </div>
    </div>
  </div>
	<div id="projectMaps" class="modal">
		<div id="gmp-container">
			<div id="gmp-desc">
				<div id="gmp-arrow" data-clicked="true" class="toggleMapDescLeft">
			</div>
			</div>
			<div id="gmp-map"></div>
		</div>
		<button id="exitMaps" type="button">Exit Maps</button>
  </div>
	<!-- Mask on input focus -->

</main>
