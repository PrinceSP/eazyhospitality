 <?php
$api_img = $this->config->item('api_img');
 ?>

 <div id="carousel-home">
	<div class="owl-carousel owl-theme">

		<?php
		for($i=0; $i < count($project); $i++)
		{
			if($project[$i]->id == 4)
			{
				$banner_proj = 'Royal Tulip';
				$desc = 'a perfect place for your holiday or business stay, rejuvenate your body, mind and soul';
			}
			elseif($project[$i]->id == 5)
			{
				$banner_proj = 'Lavaya';
				$desc = ': Your perfect getaway for family vacation of business stay. Artistic blend of nature and modern comfort well through all the facilities provided.';
			}
			else
			{
				$banner_proj = 'Tamora';
				$desc = 'Provides higher quality dwelling environmentally conscious and comfortable to stay.';
			}
			echo '
			<div class="owl-slide cover" style="background-image: url('.$project[$i]->cover_web[0].');">
				<div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
					<div class="container">
						<div class="row justify-content-center justify-content-md-start">
							<div class="col-lg-12 static">
								<div class="slide-text text-center white">
									<h2 class="owl-slide-animated owl-slide-title">'.$project[$i]->name.'</h2>
									<p class="owl-slide-animated owl-slide-subtitle">
										'.$project[$i]->description.'
									</p>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			';
		}
		?>

	</div>
	<div id="icon_drag_mobile"></div>
</div>
<!--/carousel-->
<main>
 <div class="white_bg">
	<div class="container margin_60">
		<div class="row small-gutters categories_grid">
			<div class="col-sm-12 col-md-12">
				<div class="row small-gutters mt-md-0 mt-sm-2">
					<?php
					for($i=0; $i < count($project); $i++)
					{
						if($project[$i]->id == 4)
						{
							$banner_proj = 'Royal Tulip';
						}
						elseif($project[$i]->id == 5)
						{
							$banner_proj = 'Lavaya';
						}
						else
						{
							$banner_proj = 'Tamora';
						}
						echo '
							<div class="col-sm-4">
								<a href="'.base_url('cek/index/'.$project[$i]->id).'">
									<img src="'.$api_img.$banner_proj.'_560x480.jpg" alt="" class="img-fluid">
									<div class="wrapper">
										<h2>'.$project[$i]->name.'</h2>
										<p>&nbsp;</p>
									</div>
								</a>
							</div>
						';
					}
					?>

				</div>
			</div>
		</div>
		<!--/categories_grid-->
	</div>
	<!-- /container -->
</div>
<!-- /white_bg -->

 <div class="container margin_60">


	<div class="main_title">
		<h2>Paris <span>Top</span> Hotels</h2>
		<p>Quisque at tortor a libero posuere laoreet vitae sed arcu. Curabitur consequat.</p>
	</div>

	<div class="owl-carousel owl-theme list_carousel add_bottom_30">
		<div class="item">
			<div class="hotel_container">
				<div class="ribbon_3 popular"><span>Popular</span></div>
				<div class="img_container">
					<a href="single_hotel.html">
						<img src="<?=base_url() ?>/asset/img/hotel_1.jpg" width="800" height="533" class="img-fluid" alt="image">
						<div class="score"><span>7.5</span>Good</div>
						<div class="short_info hotel">
							From/Per night<span class="price"><sup>$</sup>59</span>
						</div>
					</a>
				</div>
				<div class="hotel_title">
					<h3>
						<strong>Park Hyatt</strong> Hotel</h3>
					<div class="rating">
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star-empty"></i>
					</div>
					<!-- end rating -->
					<div class="wishlist">
						<a class="tooltip_flip tooltip-effect-1" href="#">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
					</div>
					<!-- End wish list-->
				</div>
			</div>
			<!-- End box -->
		</div>
		<!-- /item -->
		<div class="item">
			<div class="hotel_container">
				<div class="ribbon_3 popular"><span>Popular</span></div>
				<div class="img_container">
					<a href="single_hotel.html">
						<img src="<?=base_url() ?>/asset/img/hotel_2.jpg" width="800" height="533" class="img-fluid" alt="image">
						<div class="score"><span>9.0</span>Superb</div>
						<div class="short_info hotel">
							From/Per night<span class="price"><sup>$</sup>45</span>
						</div>
					</a>
				</div>
				<div class="hotel_title">
					<h3>
						<strong>Mariott</strong> Hotel</h3>
					<div class="rating">
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star-empty"></i>
					</div>
					<!-- end rating -->
					<div class="wishlist">
						<a class="tooltip_flip tooltip-effect-1" href="#">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
					</div>
					<!-- End wish list-->
				</div>
			</div>
			<!-- End box -->
		</div>
		<!-- /item -->
		<div class="item">
			<div class="hotel_container">
				<div class="ribbon_3"><span>Top rated</span></div>
				<div class="img_container">
					<a href="single_hotel.html">
						<img src="<?=base_url() ?>/asset/img/hotel_3.jpg" width="800" height="533" class="img-fluid" alt="image">
						<div class="score"><span>9.5</span>Superb</div>
						<div class="short_info hotel">
							From/Per night<span class="price"><sup>$</sup>39</span>
						</div>
					</a>
				</div>
				<div class="hotel_title">
					<h3>
						<strong>Lumiere</strong> Hotel</h3>
					<div class="rating">
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star-empty"></i>
					</div>
					<!-- end rating -->
					<div class="wishlist">
						<a class="tooltip_flip tooltip-effect-1" href="#">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
					</div>
					<!-- End wish list-->
				</div>
			</div>
			<!-- End box -->
		</div>
		<!-- /item -->
		<div class="item">
			<div class="hotel_container">
				<div class="ribbon_3"><span>Top rated</span></div>
				<div class="img_container">
					<a href="single_hotel.html">
						<img src="<?=base_url() ?>/asset/img/hotel_4.jpg" width="800" height="533" class="img-fluid" alt="image">
						<div class="score"><span>7.5</span>Good</div>
						<div class="short_info hotel">
							From/Per night<span class="price"><sup>$</sup>45</span>
						</div>
					</a>
				</div>
				<div class="hotel_title">
					<h3>
						<strong>Novelle</strong> Hotel</h3>
					<div class="rating">
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star-empty"></i>
					</div>
					<!-- end rating -->
					<div class="wishlist">
						<a class="tooltip_flip tooltip-effect-1" href="javascript:void(0);">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
					</div>
					<!-- End wish list-->
				</div>
			</div>
			<!-- End box -->
		</div>
		<!-- /item -->
		<div class="item">
			<div class="hotel_container">
				<div class="ribbon_3"><span>Top rated</span></div>
				<div class="img_container">
					<a href="single_hotel.html">
						<img src="<?=base_url() ?>/asset/img/hotel_5.jpg" width="800" height="533" class="img-fluid" alt="image">
						<div class="score"><span>8.0</span>Good</div>
						<div class="short_info hotel">
							From/Per night<span class="price"><sup>$</sup>39</span>
						</div>
					</a>
				</div>
				<div class="hotel_title">
					<h3>
						<strong>Louvre</strong> Hotel</h3>
					<div class="rating">
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star voted"></i>
						<i class="icon-star-empty"></i>
					</div>
					<!-- end rating -->
					<div class="wishlist">
						<a class="tooltip_flip tooltip-effect-1" href="#">+<span class="tooltip-content-flip"><span class="tooltip-back">Add to wishlist</span></span></a>
					</div>
					<!-- End wish list-->
				</div>
			</div>
			<!-- End box -->
		</div>
		<!-- /item -->
	</div>
	<!-- /carousel -->

	<p class="text-center nopadding">
		<a href="all_hotels_list.html" class="btn_1">View all Hotels</a>
	</p>

</div>
<!-- End container -->

<div class="white_bg">
	<div class="container margin_60">
		<div class="main_title">
			<h2>Plan <span>Your Tour</span> Easly</h2>
			<p>
				Quisque at tortor a libero posuere laoreet vitae sed arcu. Curabitur consequat.
			</p>
		</div>
		<div class="row feature_home_2">
			<div class="col-md-4 text-center">
				<img src="<?=base_url() ?>/asset/img/adventure_icon_1.svg" alt="" width="75" height="75">
				<h3>Itineraries studied in detail</h3>
				<p>Suscipit invenire petentium per in. Ne magna assueverit vel. Vix movet perfecto facilisis in, ius ad maiorum corrumpit, his esse docendi in.</p>
			</div>
			<div class="col-md-4 text-center">
				<img src="<?=base_url() ?>/asset/img/adventure_icon_2.svg" alt="" width="75" height="75">
				<h3>Room and food included</h3>
				<p> Cum accusam voluptatibus at, et eum fuisset sententiae. Postulant tractatos ius an, in vis fabulas percipitur, est audiam phaedrum electram ex.</p>
			</div>
			<div class="col-md-4 text-center">
				<img src="<?=base_url() ?>/asset/img/adventure_icon_3.svg" alt="" width="75" height="75">
				<h3>Everything organized</h3>
				<p>Integre vivendo percipitur eam in, graece suavitate cu vel. Per inani persius accumsan no. An case duis option est, pro ad fastidii contentiones.</p>
			</div>
		</div>

		<div class="banner_2">
			<div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.3)" style="background-color: rgba(0, 0, 0, 0.3);">
				<div>
					<h3>Your Perfect<br>Tour Experience</h3>
					<p>Activities and accommodations</p>
					<a href="all_tours_list.html" class="btn_1">Read more</a>
				</div>
			</div>
			<!-- /wrapper -->
		</div>
		<!-- /banner_2 -->

	</div>
	<!-- End container -->
</div>
<!-- End white_bg -->

<div class="container margin_60">
	<div class="main_title">
		<h2>Latest <span>NEWSLETTER</span> </h2>
		<!--<p>Quisque at tortor a libero posuere laoreet vitae sed arcu. Curabitur consequat.</p>-->
	</div>

	<div class="row">
		<div class="col-lg-6">
			<a class="box_news" href="<?=base_url() ?>/asset/img/newsletter/pdf/Festival Layang-layang.pdf">
				<figure><img src="<?=base_url() ?>/asset/img/newsletter/img/layangbali.jpg" alt="">
					<figcaption>
						<strong>10</strong>Aug</figcaption>
				</figure>
				<ul>
					<li>Administrator</li>
					<li>10.08.2022</li>
				</ul>
				<h4>Festival Layang-layang Bali</h4>
				<p>Festival layang-layang tahunan di Bali, yang dikenal masyarakat setempat sebagai PialaGubernur Festival Layang-Layangan Bali, kembali digelar pada 2022!</p>
			</a>
		</div>
		<!-- /box_news -->
		<div class="col-lg-6">
			<a class="box_news" href="<?=base_url() ?>/asset/img/newsletter/pdf/Flock Cafe & Resto.pdf">
				<figure><img src="<?=base_url() ?>/asset/img/newsletter/img/caferesto.jpg" alt="">
					<figcaption>
						<strong>10</strong>Aug</figcaption>
				</figure>
				<ul>
					<li>Administrator</li>
					<li>10.08.2022</li>
				</ul>
				<h4>Flock cafe n Resto</h4>
				<p>Berbicara tentang menu makanan dan minuman, cafe & resto ini menawarkan banyak menu yang dapat kamu pilih, yang unik di Flock adalah mereka mempunya menu minuman andalan yang membuat orang-orang penasaran untuk mencobanya.</p>
			</a>
		</div>
		<!-- /box_news -->
	</div>
	<!-- /row -->
	<p class="btn_home_align">
		<a href="#" class="btn_1 rounded">View all news</a></p>
</div>
<!-- End container -->

</main>