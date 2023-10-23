<?php
$api_img = $this->config->item('api_img');
$this->load->library('user_agent');
if($project->id == 4)
{
	$banner_proj = 'Royal Tulip';
	$fac = '
		<ul class="facilities">
			<li>
				<img src="'.base_url().'asset/img/icons/AC_BLK.png" alt="AC_BLK" />
				<p>AC</p>
			</li>
			<li>
				<img src="'.base_url().'/asset/img/icons/WIFI.png" alt="Wifi" />
				<p>Wifi</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/ledtv.png" alt="TV" />
				<p>Led TV</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/breakfast.png" alt="Breakfast" />
				<p>Breakfast</p>
			</li>
			<li>
				<img src="'.base_url().'asset/img/icons/SWIMMING_POOL_BLK.png" alt="SWIMMING_POOL_BLK" />
				<p>Swimming Pool</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/playground.png" alt="Playground" />
				<p>Kids Playground</p>
			</li>
			<li>
				<img src="'.base_url().'asset/facilities/bathtub.png" alt="Pool" />
				<p>Pool</p>
			</li>
		</ul>
	';
}
elseif($project->id == 5)
{
	$banner_proj = 'Lavaya';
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
	$fac = "";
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

 <main id="mainContent" style="font-family:MuseoSans,-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif,Apple Color Emoji,Segoe UI Emoji,Segoe UI Symbol;">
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
								<input style="font-size:1rem;" type="text" value="1" id="room_count" class="qty2 form-control" name="room_count">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
							<label style="font-size:1rem;">Adult(s) (age 10+)</label>
							<div class="numbers-row">
								<input style="font-size:1rem;" type="text" value="2" id="adults" class="qty2 form-control" name="adult">
							</div>
						</div>
						<div class="form-group row align-items-center justify-content-between">
								<label style="font-size:1rem;">Children (10 years old)</label>
							<div class="numbers-row">
								<input style="font-size:1rem;" type="text" value="0" id="children" class="qty2 form-control" name="children">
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
						<p class="readMoreBtn">Open Maps</p>
					</div>
					<br>
					<div class="pinpointContainer">
						<?php
							$locations = array(
								"Ngurah Rai Internasional Airport",
								"Kuta Beach",
								"Bali International Convention Center",
								"Tegal Wangi Beach",
								"Garuda Wisnu Kencana"
							);
							for ($i=0; $i < count($locations); $i++) {
								echo'<span class="pinpoint">'.$locations[$i].'</span>';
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
				<p style="font-size:1rem;text-align:justify;">Anagata Tanjung Benoa Bali is the latest luxury hotel destination in Tanjung Benoa, Nusa Dua, Bali. Located on the beautiful and tranquil beachfront, we offer serenity, comfort, peaceful and breathtaking views. We offer a variety of luxurious and comfortable room types options to suit your needs. All of the room has a minimalist and multifunctional living room that can be transform into a dining room or a bedroom. Each room is equipped with a private en-suite bathroom, complimentary Wi-Fi, and a 43-inch smart TV where you can access your Netflix, Disney, YouTube, etc. We also provide cable TV with more than 50 channels (domestic & international).</p>
				<p style="font-size:1rem;text-align:justify;">Our hotel also provides a 24-hour receptionist, lobby and drop off area, outdoor seating area, designated smoking area and spacious parking area for cars and motorcycle. Airport transfer available upon request with surcharge.</p>
				<p style="font-size:1rem;text-align:justify;">At Anagata Tanjung Benoa Bali your comfort and relaxation are our top priorities. Our facilities include a spacious swimming pool and kids pool with a slide and also easy access to Telaga Waja beach. As you walk out of the Telaga Waja street, you will find a passageway just on the opposite side that has access to Tanjung Benoa Beach and you can walk along the coast of Benoa Bay Beach while enjoying the beauty of Bali sea and blue sky. This location is the perfect place to enjoy the beautiful sunrise. Meanwhile, if you walk further down the Telaga Waja street, you will find The Mangrove Conservation Benoa and Telaga Waja Beach in just 3 minutes. At Telaga Waja Beach, you will be able to see and enjoy the mesmerizing sunset of Bali.</p>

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
