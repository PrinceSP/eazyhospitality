 <?php
$api_img = $this->config->item('api_img');
// print_r($room);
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
			</div>
		</div>
	</div>
</section>
<!-- End section -->

 <main>
	<div class="container margin_60">
		<div class="row">
			<div class="col-lg-12">
				<div id="tools" class="p-3 mb-2 rounded">
          <form method="post" action="<?=base_url('cek/room') ?>"  id="myform">
            <section class="d-flex row justify-content-around ">
  						<section class="">
  							<?php
    							$date_1=date_create($datapost['start_date']);
    							$date_2=date_create($datapost['end_date']);

    							$tgl1 = new DateTime($datapost['start_date']);
    							$tgl2 = new DateTime($datapost['end_date']);
    							$jarak = $tgl2->diff($tgl1);
  							?>
                <div class="dropdown show">
                  <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="icon-calendar"></i> <?=date_format($date_1,"Y-m-d")." s/d ".date_format($date_2,"Y-m-d")?>
      							&nbsp;&nbsp;&nbsp;&nbsp;
                  </a>
                    <div class="dropdown-menu p-3 col-md-12" aria-labelledby="dropdownMenuLink">
                      <div class="row">
            						<div class="col-md-6">
            							<div class="form-group">
            								<label><i class="icon-calendar-7"></i> Check in</label>
            								<input class="date-pick form-control" id="checkin" data-date-format="yyyy-mm-dd" name="start_date" type="text" autocomplete="off" value="<?=$datapost["start_date"]?>">
            							</div>
            						</div>
            						<div class="col-md-6">
            							<div class="form-group">
            								<label><i class="icon-calendar-7"></i> Check out</label>
            								<input class="date-pick form-control" id="checkout" data-date-format="yyyy-mm-dd" name="end_date" type="text" autocomplete="off" value="<?=$datapost["end_date"]?>">
            							</div>
            						</div>
            					</div>
                    </div>
                </div>
  						</section>
              <section class="dropdown show ">
                <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  <i class="icon-moon"></i>  <?=$jarak->d?> Night(s)
                  &nbsp;&nbsp;&nbsp;&nbsp;
                  <i class="icon-users"></i> <?=$datapost['adult']?> Adults, <?=$datapost['children']?> Childrens, <?=$datapost['room_count']?> Rooms
                </a>
                <div class="dropdown-menu box_style_1 col-md-12" aria-labelledby="dropdownMenuLink">
    							<div class="form-group row align-items-center justify-content-between">
    								<label>Rooms</label>
    								<div class="numbers-row">
    									<input type="text" value=<?=$datapost['room_count']?> id="room_count" class="qty2 form-control" name="room_count">
    								</div>
    							</div>
    							<div class="form-group row align-items-center justify-content-between">
    								<label>Adult</label>
    								<div class="numbers-row">
    									<input type="text" value=<?=$datapost['adult']?> id="adults" class="qty2 form-control" name="adult">
    								</div>
    							</div>
    							<div class="form-group row align-items-center justify-content-between">
    								<label>Children</label>
    								<div class="numbers-row">
    									<input type="text" value=<?=$datapost['children']?> id="children" class="qty2 form-control" name="children">
    								</div>
    							</div>
                </div>
              </section>
              <input type="hidden" name="prdproj" value="<?=$datapost["prdproj"] ?>"/>
    					<input type="hidden" name="prdprojnm" value="<?=$datapost["prdprojnm"] ?>"/>
    					<input type="hidden" name="prdprojloc" value="<?=$datapost["prdprojloc"] ?>"/>
              <input type="button" class="btn btn-outline-primary " data-toggle="button" value="Update and Check" id="tekan" />
  					</section>
          </form>
				</div>
				<?php
				if(count($room) == 0){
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
					for ($i=0; $i < count($room); $i++)
					{
						$photo = $room[$i]->photo;
						$fac = $room[$i]->icon_facilities_web;
						$facil = "";
						for($f=0; $f<count($fac); $f++)
						{
							$facil .= '<li><a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="'.$fac[$f].'"><img style="padding:5px; width: 33px" src="'.base_url().'/asset/facilities/'.$fac[$f].'.png" /></a></li>';
						}
						echo '
						<div class="rounded strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
							<div class="row">
								<div class="col-lg-3 col-md-3">
									<div class="img_list">
  									<a style="border-radius:10px;" href="single_hotel.html">
                      <img src="'.$photo[0].'" alt="Image">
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
                      <span class="normal_price_list">Rp. '.number_format($room[$i]->base_price,0,',','.').'</span>
											<p>Rp.'.number_format($room[$i]->price,0,',','.').'</p>
											<small>*) Total '.$jarak->d.' night <br/>	</small>
											<small style="color: red">'.$room[$i]->room_remaining.' room available </small>
                      <a href="'.base_url('cek/room_detail/'.$room[$i]->id).'" class="btn btn-outline-secondary">Details</a>
										</div>
									</div>
								</div>
							</div>
						</div>
						';
					}
				}
				?>
			</div>
			<!-- End col lg-9 -->
		</div>
		<!-- End row -->
	</div>
	<!-- End container -->
</main>
