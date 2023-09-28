 <?php
$api_img = $this->config->item('api_img');
// print_r($project);
 ?>

 <div id="carousel-home">
	<div class="owl-carousel owl-theme">

		<?php
		for($i=0; $i < count($project); $i++)
		{
			echo '
			<div class="owl-slide cover" style="background-image: url('.$project[$i]->cover_web[0].');">
				<div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
					<div class="container">
						<div class="row justify-content-center justify-content-md-start">
							<div class="col-lg-12 static">
								<div class="slide-text text-center white">
                  <img style="height:125px;width:125px;position:absolute;top:10%;left:45%;"src="'.$project[$i]->icon_web[0].'"/>
									<h2 class="owl-slide-animated owl-slide-title">'.$project[$i]->name.'</h2>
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
    <div class="main_title">
  		<h2>Book Your <span>Project</span></h2>
  	</div>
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
		<h2>EAZY HOSPITALITY'S <span>Top</span> Videos</h2>
		<p>Click to access and experience our main chambers and focal points.</p>
	</div>

	<div class="owl-carousel owl-theme list_carousel add_bottom_30">
    <?php
      $projectVideos = array(array("/asset/videos/ASuite.mp4","Anagata Suite"), array("/asset/videos/FSuite.mp4","Family Suite"), array("/asset/videos/Lobby.mp4","Lobby"),array("/asset/videos/Premium.mp4","Premium Room"),array("/asset/videos/Swimpool.mp4","Swimming Pool"),array("/asset/videos/Units.mp4","Anagata's Rooms"));
      for ($i=0; $i < count($projectVideos); $i++) {
        echo '
        <div class="item">
          <div class="hotel_container">
            <div class="ribbon_3 popular"><span>Featured</span></div>
            <video width="320" height="240" controls controlsList="nodownload">
              <source src="'.base_url().$projectVideos[$i][0].'" type="video/mp4">
              Your browser does not support the video tag.
            </video>
            <div class="hotel_title">
    					<h3>
                <strong>'.$projectVideos[$i][1].'</strong>
              </h3>
    					<!--<div class="rating">
    						<i class="icon-star voted"></i>
    						<i class="icon-star voted"></i>
    						<i class="icon-star voted"></i>
    						<i class="icon-star voted"></i>
    						<i class="icon-star-empty"></i>
    					</div>-->
    					<!-- end rating -->
    				</div>
          </div>
        </div>
        ';
      }
    ?>
	</div>
	<!-- /carousel -->

	<p class="text-center nopadding">
		<a href="#" class="btn_1">View all Hotels</a>
	</p>

</div>
<!-- End container -->

<div class="white_bg">
	<div class="container margin_60">
		<div class="main_title">
			<h2>Bali <span>The World's</span> Paradise</h2>
			<p>Explore our specially designed offers to enrich your stay and make lasting memories.</p>
		</div>

		<div class="banner_2">
      <div class="wrapper d-flex align-items-center opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.3)" style="background-image: url('<?php echo base_url(); ?>/asset/img/coverArticle.jpeg');background-position:center;background-size:cover;">
				<div>
					<h3>Your Perfect<br>Tour Experience</h3>
					<p>Activities and accommodations</p>
					<a href="<?=base_url()?>article" class="btn_1">Read more</a>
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
