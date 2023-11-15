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
 <section class="parallax-window" data-parallax="scroll" data-image-src="<?=$datapost['coverImage']?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?=$datapost['prdprojnm'] ?></h1>
				</div>
			</div>
		</div>
	</div>
</section>

<?php
if($this->session->userdata('token') == "")
{
?>
<div class="alert alert-info" role="alert">
  <p style="padding:0;margin:0;font-size:18px;">To proceed please click</p>
  <br/><br/>
  <a href="<?=base_url('login')?>" style="font-size:18px;"><strong>Member</strong></a>
  <a style="font-size:18px;margin:0 10px;">or</a>
  <a href="<?=base_url('register')?>" style="font-size:18px;"><strong>Non Member</strong></a>
</div>
<?php } ?>

 <?php
  if ($this->session->userdata('token')!= "") {
  ?>
  <main id=mainContent>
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
                     <i class="icon-calendar"></i> <span id="checkinLabel"><?=date_format($date_1,"d-M-Y")?></span> - <span id="checkoutLabel"><?=date_format($date_2,"d-M-Y")?></span>
                     &nbsp;&nbsp;&nbsp;&nbsp;
                   </a>
                     <div class="dropdown-menu p-3 col-md-12" aria-labelledby="dropdownMenuLink">
                       <div class="row">
                         <div class="col-md-6">
                           <div class="form-group">
                             <label><i class="icon-calendar-7"></i> Check-In</label>
                             <input class="date-pick form-control checkInInput" id="checkin" data-date-format="yyyy-mm-dd" name="start_date" type="text" value="<?=$datapost["start_date"]?>">
                           </div>
                         </div>
                         <div class="col-md-6">
                           <div class="form-group">
                             <label><i class="icon-calendar-7"></i> Check-Out</label>
                             <input class="date-pick form-control checkoutInput" id="checkout" data-date-format="yyyy-mm-dd" name="end_date" type="text" value="<?=$datapost["end_date"]?>">
                           </div>
                         </div>
                       </div>
                     </div>
                 </div>
               </section>
               <section class="dropdown show">
                 <a class="btn btn-primary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                   <i class="icon-moon"></i>  <?=$jarak->d?> Night(s)
                   &nbsp;&nbsp;&nbsp;&nbsp;
                   <i class="icon-users"></i> <span id="adults" class="autoValue"><?=$datapost['adult']?></span> Adults, <span id="children" class="autoValue"><?=$datapost['children']?></span> Childrens, <span id="room_count" class="autoValue"><?=$datapost['room_count']?></span> Rooms
                 </a>
                 <div class="dropdown-menu box_style_1 col-md-12" aria-labelledby="dropdownMenuLink">
                   <div class="form-group row align-items-center justify-content-between">
                     <label>Rooms</label>
                     <div class="numbers-row">
                       <input type="number" max="10" value=<?=$datapost['room_count']?> id="room_count" class="roomCountValue qty2 form-control" name="room_count">
                     </div>
                   </div>
                   <div class="form-group row align-items-center justify-content-between">
                     <label>Adult</label>
                     <div class="numbers-row">
                       <input type="number" max="10" value=<?=$datapost['adult']?> id="adults" class="adultValue qty2 form-control" name="adult">
                     </div>
                   </div>
                   <div class="form-group row align-items-center justify-content-between">
                     <label>Children</label>
                     <div class="numbers-row">
                       <input type="number" max="10" value=<?=$datapost['children']?> id="children" class="childrenValue qty2 form-control" name="children">
                     </div>
                   </div>
                 </div>
               </section>
               <input type="hidden" name="coverImage" id="coverImage" value="<?=$datapost["coverImage"] ?>"/>
               <input type="hidden" name="prdproj" id="prdproj" value="<?=$datapost["prdproj"] ?>"/>
               <input type="hidden" name="prdprojnm" id="prdprojnm" value="<?=$datapost["prdprojnm"] ?>"/>
               <input type="hidden" name="prdprojloc" id="prdprojloc" value="<?=$datapost["prdprojloc"] ?>"/>
               <input type="submit" class="btn btn-outline-primary " data-toggle="button" value="Update and Check" id="tekan" />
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
             $straighthrought = ($room[$i]->mode == 1 && $this->session->userdata('token') != "") ? '<span style="text-decoration: line-through;color:#444;font-size:1.125rem;.125rem;">Rp. ' . number_format($room[$i]->base_price, 0, ',', '.') . '</span>' : NULL;
             $onlyPremium = ($room[$i]->room_type == "Premium Room"|| $room[$i]->room_type == "Anagata Suite") ? NULL : '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="EXTRA BED SINGLE">
               <img style="width: 33px" src="'.base_url().'/asset/img/icons/EXTRA_BED_SINGLE.png" /></a>
             </li>';

             $showCase = $onlyDeluxeSuite = $datapost["prdproj"] == 5 ? '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="EXTRA BED SINGLE">
               <img style="width: 33px" src="'.base_url().'/asset/img/icons/EXTRA_BED_SINGLE.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="MINI SHOWCASE">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/SHOWCASE.png" /></a>
             </li>' : '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="MINI FRIDGE">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/SHOWCASE.png" /></a>
             </li>';
             $poolStudio = $room[$i]->room_type == "Pool Studio" ? '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="PLUNGE POOL">
               <img style="padding:5px;width: 44px" src="'.base_url().'/asset/img/icons/PLUNGE.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="OUTDOOR SEATING AREA">
               <img style="padding:5px;width: 44px" src="'.base_url().'/asset/img/icons/OUTDOOR.png" /></a>
             </li>' : NULL;
             $premierPlus = $room[$i]->room_type == "Premiere Suite Plus" ? '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="KITCHENETE">
               <img style="padding:5px;width: 44px" src="'.base_url().'/asset/img/icons/KITCHEN.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="DINING TABLE">
               <img style="padding:5px;width: 44px" src="'.base_url().'/asset/img/icons/DININGTABLE.png" /></a>
             </li>' : NULL;
             $babyCrib = $datapost["prdproj"] == 7 ? '
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="OFURO">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/OFURO.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="BALCONY">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/BALCONY.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="FIRE ALARM & SPRINKLER">
               <img style="padding:5px;width: 44px" src="'.base_url().'/asset/img/icons/FIRE.png" /></a>
             </li>
             '.$poolStudio.'
             '.$premierPlus.'
             ' : '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="BABY CRIB">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/BABY_CRIB_BLK_1.png" /></a>
             </li>';
             $onlyDeluxeSuite = $datapost["prdproj"] == 4 ? '
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="BALCONY">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/BALCONY.png" /></a>
             </li>
             ' : $babyCrib;

             $onlyBenoa = $datapost["prdproj"] == 5 ? NULL : ($datapost["prdproj"] == 4 ? '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="BREAKFAST">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/BREAKFAST.png" /></a>
             </li>' : '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="SMART TV">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/SMART_TV.png" /></a>
             </li>' );

             $onlyCanggu = $datapost["prdproj"] == 7 ? NULL : ($datapost["prdproj"]==4 ? '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="CABLE TV">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/CABLE_TV.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="BATHTUB">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/BATHTUB.png" /></a>
             </li>' : '
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="CABLE TV">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/CABLE_TV.png" /></a>
             </li>
             <li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="EXTRA BED DOUBLE">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/EXTRA_BED_DOUBLE.png" /></a>
             </li>
             '.$onlyPremium.'
             ');
             $safeDeposit = $datapost["prdproj"] == 7 ? NULL : '<li>
               <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="SAFE DEPOSIT BOX">
               <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/DEPOSIT_BOX.png" /></a>
             </li>';

             $facil = '
             <ul class="add_info">
               <li>
                 <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="AC">
                 <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/AC_BLK.png" /></a>
               </li>
               '.$safeDeposit.'
               <li>
                 <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="NO SMOKING AND VAPING">
                 <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/NO.png" /></a>
               </li>
               <li>
                 <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="WIFI">
                 <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/WIFI.png" /></a>
               </li>
               '.$onlyBenoa.'
               '.$onlyCanggu.'
               '.$showCase.'
               <li>
                 <a href="javascript:void(0);" class="tooltip-1" data-placement="top" title="KETTLE">
                 <img style="padding:5px;width: 33px" src="'.base_url().'/asset/img/icons/KETTLE_BLK.png" /></a>
               </li>
               '.$onlyDeluxeSuite.'
             </ul>
             ';

             echo '
             <div class="rounded strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
               <div class="row">
                 <div class="col-lg-3 col-md-3">
                   <div class="img_list">
                     <img id="'.$room[$i]->id.'" class="myImg" src="'.$photo[0].'" alt="Image">
                   </div>
                 </div>
                 <div class="col-lg-7 col-md-7">
                   <div class="tour_list_desc">
                     <div class="mt-2 col-lg-12 col-md-12 position-relative p-0 m-0">
                       <h3>
                         <strong>'.$room[$i]->room_type.'</strong>
                       </h3>
                       <span id="'.$room[$i]->id.'" class="detailsInfo">See Details</span>
                     </div>
                     <p style="text-align:justify;">'.$room[$i]->info.'</p>
                     '.$facil.'
                   </div>
                 </div>
                 <div class="col-lg-2 col-md-2">
                   <div class="price_list">
                     <div>
                       '.$straighthrought.'
                       <p style="margin:10px 0;font-size:1.125rem;">Rp.'.number_format($room[$i]->price,0,',','.').'</p>
                       <small>*) Total '.$jarak->d.' night <br/>	</small>
                       <small style="color: red">*'.$room[$i]->room_remaining.' room(s) available </small>
                       <a href="'.base_url('cek/checkout/'.$room[$i]->id).'" class="btn btn-outline-primary" style="font-weight:500;font-size:1.125rem;">Book Now</a>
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
     </div>
   </div>
  </main>
<?php } ?>
<div id="descModal" class="modal">
  <?php
  for ($i=0; $i < count($room); $i++) {
    $mainBedroom = $room[$i]->name == "Anagata Tanjung Benoa Bali" && $room[$i]->room_type == "Anagata Suite" ? '
      <div class="modal-header" style="margin:0;padding-top:0;">
        <h3 class="modal-title">Main Bedroom</h3>
      </div>
      <div class="modal-body" style="padding-top:0;padding-bottom:0;">
        <p style="font-size:1rem;text-align:justify;margin:0;">' . $room[$i]->mainbedroom . '</p>
      </div>
    ' : NULL;
    $multifunction = $room[$i]->name == "Anagata Tanjung Benoa Bali" ? '
      <div class="modal-header" style="margin:0;padding-top:0;">
        <h3 class="modal-title">Multifunction Room</h3>
      </div>
      <div class="modal-body" style="padding-top:0;padding-bottom:0;">
        <p style="font-size:1rem;text-align:justify;margin:0;">'.$room[$i]->multifunctionroom.'</p>
      </div>
    ' : NULL;

    echo '
      <div id="'.$room[$i]->id.'" class="modal-content">
        <div class="modal-header" style="margin:0;padding-top:0;">
          <h3 class="modal-title">Info</h3>
          <span class="cross-stand-alone"></span>
        </div>
        <div class="modal-body" style="padding-top:0;padding-bottom:0;">
          <p style="font-size:1rem;text-align:justify;margin:0;">'.$room[$i]->info.'</p>
        </div>
        '.$mainBedroom.'
        <div class="modal-header" style="margin:0;padding-top:0;">
          <h3 class="modal-title">Bedroom</h3>
        </div>
        <div class="modal-body" style="padding-top:0;padding-bottom:0;">
          <p style="font-size:1rem;text-align:justify;margin:0;">'.$room[$i]->bedroom.'</p>
        </div>
        '.$multifunction.'
        <div class="modal-header" style="margin:0;padding-top:0;">
          <h3 class="modal-title">Bathroom</h3>
        </div>
        <div class="modal-body" style="padding-top:0;padding-bottom:0;">
          <p style="font-size:1rem;text-align:justify;"">'.$room[$i]->bathroom.'</p>
        </div>
      </div>
    ';
  }
   ?>
</div>

<div class="modalcustom" id="myModal" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
  <?php
    for ($i = 0; $i < count($room); $i++) {
      echo '
      <div id="' . $room[$i]->id . '" class="modal-dialogCustom">
       <div class="modal-images">
        <span class="cross-stand-alone" style="z-index:9999;background-color:#fff !important;border-radius:10px;position:absolute !important;right:-20px;top-20px;"></span>
        <div class="modal-body-custom">
         <div id="carouselExampleIndicators' . $room[$i]->id . '" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
      ';

      for ($j = 0; $j < count($room[$i]->photo); $j++) {
        $active = $j == 0 ? "active" : "";
        echo '
          <li data-target="#carouselExampleIndicators' . $room[$i]->id . '" data-slide-to="' . $j . '" class="' . $active . '"></li>
        ';
      }

      echo '
        </ol>
        <div class="carousel-inner">';

      for ($j = 0; $j < count($room[$i]->photo); $j++) {
        $active = $j == 0 ? "active" : "";
        echo '
          <div class="carousel-item ' . $active . '">
            <img class="img-size" src="' . $room[$i]->photo[$j] . '" alt="Image ' . $j . '" />
          </div>';
      }

      echo '
            </div>
            <a style="z-index:999;"class="carousel-control-prev" href="#carouselExampleIndicators' . $room[$i]->id . '" role="button" data-slide="prev">
              <span style="z-index:99;"class="carousel-control-prev-icon"></span>
              <span style="z-index:99;"class="sr-only">Previous</span>
            </a>
            <a style="z-index:999;"class="carousel-control-next" href="#carouselExampleIndicators' . $room[$i]->id . '" role="button" data-slide="next">
              <span style="z-index:99;"class="carousel-control-next-icon"></span>
              <span style="z-index:99;"class="sr-only">Next</span>
            </a>
           </div>
          </div>
         </div>
        </div>
      ';
    }
    ?>
</div>
