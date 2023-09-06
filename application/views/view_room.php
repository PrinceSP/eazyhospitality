 <?php
$api_img = $this->config->item('api_img');

if($datapost['prdproj'] == 4)
{
	$banner_proj = 'Royal Tulip';
}
elseif($datapost['prdproj'] == 5)
{
	$banner_proj = 'Lavaya';
}
else
{
	$banner_proj = 'Tamora';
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
<!--	<div class="parallax-content-1">
		<div class="animated fadeInDown">
			<h1>Paris Hotels</h1>
			<p>Ridiculus sociosqu cursus neque cursus curae ante scelerisque vehicula.</p>
		</div>
	</div>-->
</section>
<!-- End section -->

 <main>

	<div class="container margin_60">

		<div class="row">
			<div class="col-lg-12">
				<div id="tools">
					<div class="row">
						<div class="col-md-12 col-sm-12 col-12">
							<?php
							$date_1=date_create($datapost['start_date']);
							$date_2=date_create($datapost['end_date']);

							$tgl1 = new DateTime($datapost['start_date']);
							$tgl2 = new DateTime($datapost['end_date']);
							$jarak = $tgl2->diff($tgl1);
							?>
							<i class="icon-calendar"></i> <?=date_format($date_1,"Y-m-d")." s/d ".date_format($date_2,"Y-m-d")?>
							&nbsp;&nbsp;&nbsp;&nbsp;
							<i class="icon-moon"></i>  <?=$jarak->d?> Night(s)
							&nbsp;&nbsp;&nbsp;&nbsp;
							<i class="icon-users"></i>  <?=$datapost['guest']?>
						</div>
					</div>
				</div>
				<?php
				if(count($room) == 0)
				{
					echo '
						<div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
							<div class="row">
								<div class="col-lg-12 col-md-12">
								<center><h3 style="color: red; padding: 20px">Rooms Not Available</h3></center>
								</div>
							</div>
						</div>
					';
				}
				else
				{
//					print "<pre>"; print_r($room); print "</pre>";
					for ($i=0; $i < count($room); $i++)
					{
//						$coretharga = ($this->session->userdata('username') != "") ? '*<span class="normal_price_list">Rp. '.number_format($room[$i]->base_price,0,',','.').'</span>' : '';
						$coretharga = ($room[$i]->base_price == "1") ? '*<span class="normal_price_list">Rp. '.number_format($room[$i]->base_price,0,',','.').'</span>' : '';
						$photo = $room[$i]->photo;
						$fac = $room[$i]->icon_facilities_web;
						$facil = "";
						for($f=0; $f<count($fac); $f++)
						{
							$facil .= '<li><a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="'.$fac[$f].'"><img style="padding:5px; width: 33px" src="'.base_url().'/asset/facilities/'.$fac[$f].'.png" /></a></li>';
						}
						echo '
						<div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
							<div class="row">
								<div class="col-lg-3 col-md-3">
									<div class="img_list">
									<a href="single_hotel.html"><img src="'.$photo[0].'" alt="Image">
									<div class="short_info">'.$room[$i]->room_size.' sqm</div>
										</a>
									</div>
								</div>
								<div class="col-lg-6 col-md-6">
									<div class="tour_list_desc">
										<h3><strong>'.$room[$i]->room_type.'</strong></h3>
										<p>'.$room[$i]->description.'</p>
										<ul class="add_info">
											'.$facil.'
										</ul>
									</div>
								</div>
								<div class="col-lg-3 col-md-3">

									<div class="price_list">
										<div>
											Rp.'.number_format($room[$i]->price,0,',','.').$coretharga.'

											<small>*) Total '.$jarak->d.' night <br/>	</small>

											<small style="color: red">'.$room[$i]->room_remaining.' room available </small>

											<p>
											<a href="'.base_url('cek/room_detail/'.$room[$i]->id).'" class="btn_1">Details</a>
											</p>
										</div>
									</div>
								</div>
							</div>
						</div>
						';
					}
				}
/*				echo "total = ".count($room);
				print "<pre>";	print_r($room);	print "</pre>";*/
				?>
			</div>
			<!-- End col lg-9 -->
		</div>
		<!-- End row -->
	</div>
	<!-- End container -->
</main>
