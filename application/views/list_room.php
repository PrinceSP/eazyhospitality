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
 <section class="parallax-window" data-parallax="scroll" data-image-src="<?= safe_url($datapost['coverImage'] ?? '') ?>" data-natural-width="1400" data-natural-height="470">
	<div class="parallax-content-2">
		<div class="container">
			<div class="row">
				<div class="col-md-8">
					<h1><?= e($datapost['prdprojnm'] ?? '') ?></h1>
				</div>
			</div>
		</div>
	</div>
</section>

<main id=mainContent>
 <div class="container margin_60">
   <div class="row">
     <div class="col-lg-12">
        <div id="tools" class="tools-container mb-4">
          <form method="post" action="<?=base_url('cek/room') ?>" id="myform">
            <?= csrf_field() ?>
            <div class="tools-bar">
              
              <!-- Dates Dropdown -->
              <div class="tools-item dropdown">
                <?php
                  $date_1 = date_create($datapost['start_date']);
                  $date_2 = date_create($datapost['end_date']);
                ?>
                <button class="btn tools-btn dropdown-toggle" type="button" id="dropdownDates" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <span class="d-flex align-items-center">
                    <i class="icon-calendar text-primary"></i>
                    <span><span id="checkinLabel"><?=date_format($date_1,"d-M-Y")?></span> &ndash; <span id="checkoutLabel"><?=date_format($date_2,"d-M-Y")?></span></span>
                  </span>
                </button>
                <div class="dropdown-menu tools-dropdown-menu p-3" aria-labelledby="dropdownDates">
                  <h6 class="dropdown-header px-0 text-dark fw-bold mb-2">Select Stay Dates</h6>
                  <div class="row g-2">
                    <div class="col-6">
                      <div class="form-group mb-0">
                        <label class="form-label small fw-semibold text-muted mb-1"><i class="icon-calendar-7"></i> Check-In</label>
                        <input class="date-pick form-control checkInInput" id="checkin" data-date-format="yyyy-mm-dd" name="start_date" type="text" value="<?= e($datapost["start_date"] ?? '') ?>" autocomplete="off">
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="form-group mb-0">
                        <label class="form-label small fw-semibold text-muted mb-1"><i class="icon-calendar-7"></i> Check-Out</label>
                        <input class="date-pick form-control checkoutInput" id="checkout" data-date-format="yyyy-mm-dd" name="end_date" type="text" value="<?= e($datapost["end_date"] ?? '') ?>" autocomplete="off">
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Guests Dropdown -->
              <div class="tools-item dropdown">
                <button class="btn tools-btn dropdown-toggle" type="button" id="dropdownGuests" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                  <span class="d-flex align-items-center">
                    <i class="icon-users text-primary"></i>
                    <span><span id="adults" class="autoValue"><?= (int) ($datapost['adult'] ?? 1) ?></span> Adults, <span id="children" class="autoValue"><?= (int) ($datapost['children'] ?? 0) ?></span> Children, <span id="room_count" class="autoValue"><?= (int) ($datapost['room_count'] ?? 1) ?></span> Rooms</span>
                  </span>
                </button>
                <div class="dropdown-menu tools-dropdown-menu p-3" aria-labelledby="dropdownGuests">
                  <h6 class="dropdown-header px-0 text-dark fw-bold mb-2">Guests & Rooms</h6>
                  <div class="qty-row-item mb-3">
                    <label class="qty-label">Rooms</label>
                    <div class="numbers-row">
                      <input type="number" min="1" max="10" value="<?= (int) ($datapost['room_count'] ?? 1) ?>" id="room_count" class="roomCountValue qty2 form-control" name="room_count">
                    </div>
                  </div>
                  <div class="qty-row-item mb-3">
                    <label class="qty-label">Adults <small class="text-muted">(age 10+)</small></label>
                    <div class="numbers-row">
                      <input type="number" min="1" max="10" value="<?= (int) ($datapost['adult'] ?? 1) ?>" id="adults" class="adultValue qty2 form-control" name="adult">
                    </div>
                  </div>
                  <div class="qty-row-item mb-1">
                    <label class="qty-label">Children <small class="text-muted">(&lt; 10 yrs)</small></label>
                    <div class="numbers-row">
                      <input type="number" min="0" max="5" value="<?= (int) ($datapost['children'] ?? 0) ?>" id="children" class="childrenValue qty2 form-control" name="children">
                    </div>
                  </div>
                </div>
              </div>

              <input type="hidden" name="coverImage" id="coverImage" value="<?= safe_url($datapost["coverImage"] ?? '') ?>"/>
              <input type="hidden" name="prdproj" id="prdproj" value="<?= e($datapost["prdproj"] ?? '') ?>"/>
              <input type="hidden" name="prdprojnm" id="prdprojnm" value="<?= e($datapost["prdprojnm"] ?? '') ?>"/>
              <input type="hidden" name="prdprojloc" id="prdprojloc" value="<?= e($datapost["prdprojloc"] ?? '') ?>"/>
              
              <!-- Submit Button -->
              <button type="submit" class="btn btn-primary tools-submit-btn" id="tekan">
                <i class="bi bi-search me-1"></i> Update and Check
              </button>
            </div>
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

           $showCase = $onlyDeluxeSuite = $datapost["prdproj"] == 5 ? '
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
                   <p style="text-align:justify;">'.mb_strimwidth($room[$i]->info, 0, 200, "...").'</p>
                   '.$facil. '
                   <p style="text-align:justify;margin-top:20px;font-style:italic;color:#777;">If there are more than two people, please add an extra bed</p>
                 </div>
               </div>
               <div class="col-lg-2 col-md-2">
                 <div class="price_list">
                   <div>
                     '.$straighthrought.'
                     <p style="margin:10px 0;font-size:1.125rem;">Rp.'.number_format($room[$i]->price,0,',','.').'</p>
                     <small>* Total '.$room[$i]->night.' night <br/>	</small>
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
<div id="descModal" class="modal">
  <?php
  for ($i = 0; $i < count($room); $i++) {
    $mainBedroomSection = ($room[$i]->name == "Anagata Tanjung Benoa Bali" && $room[$i]->room_type == "Anagata Suite" && !empty($room[$i]->mainbedroom)) ? '
      <div class="room-desc-section">
        <h5 class="room-desc-heading"><i class="icon-star text-warning me-2"></i>Main Bedroom</h5>
        <p class="room-desc-text">' . nl2br(htmlspecialchars($room[$i]->mainbedroom)) . '</p>
      </div>
    ' : '';

    $multifunctionSection = ($room[$i]->name == "Anagata Tanjung Benoa Bali" && !empty($room[$i]->multifunctionroom)) ? '
      <div class="room-desc-section">
        <h5 class="room-desc-heading"><i class="icon-th-large text-primary me-2"></i>Multifunction Room</h5>
        <p class="room-desc-text">' . nl2br(htmlspecialchars($room[$i]->multifunctionroom)) . '</p>
      </div>
    ' : '';

    $infoSection = !empty($room[$i]->info) ? '
      <div class="room-desc-section">
        <h5 class="room-desc-heading"><i class="icon-info-circled text-primary me-2"></i>Overview</h5>
        <p class="room-desc-text">' . nl2br(htmlspecialchars($room[$i]->info)) . '</p>
      </div>
    ' : '';

    $bedroomSection = !empty($room[$i]->bedroom) ? '
      <div class="room-desc-section">
        <h5 class="room-desc-heading"><i class="icon-bed text-primary me-2"></i>Bedroom</h5>
        <p class="room-desc-text">' . nl2br(htmlspecialchars($room[$i]->bedroom)) . '</p>
      </div>
    ' : '';

    $bathroomSection = !empty($room[$i]->bathroom) ? '
      <div class="room-desc-section">
        <h5 class="room-desc-heading"><i class="icon-bath text-primary me-2"></i>Bathroom</h5>
        <p class="room-desc-text">' . nl2br(htmlspecialchars($room[$i]->bathroom)) . '</p>
      </div>
    ' : '';

    echo '
      <div id="desc-' . $room[$i]->id . '" class="modal-content room-desc-card" data-room-id="' . $room[$i]->id . '">
        <div class="modal-header">
          <div>
            <h3 class="modal-title">' . htmlspecialchars($room[$i]->room_type) . '</h3>
            <p class="text-muted small mb-0">' . htmlspecialchars($room[$i]->name) . ' &bull; Room Details</p>
          </div>
          <button type="button" class="cross-stand-alone" aria-label="Close"></button>
        </div>
        <div class="modal-body room-desc-body">
          ' . $infoSection . '
          ' . $mainBedroomSection . '
          ' . $bedroomSection . '
          ' . $multifunctionSection . '
          ' . $bathroomSection . '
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
        <button type="button" class="cross-stand-alone" aria-label="Close"></button>
        <div class="modal-body-custom">
         <div id="carouselExampleIndicators' . $room[$i]->id . '" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
      ';

      for ($j = 0; $j < count($room[$i]->photo); $j++) {
        $active = $j == 0 ? "active" : "";
        $current = $j == 0 ? 'aria-current="true"' : '';
        echo '
          <button type="button" data-bs-target="#carouselExampleIndicators' . $room[$i]->id . '" data-bs-slide-to="' . $j . '" class="' . $active . '" ' . $current . ' aria-label="Slide ' . ($j + 1) . '"></button>
        ';
      }

      echo '
        </div>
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
            <button type="button" class="carousel-control-prev" data-bs-target="#carouselExampleIndicators' . $room[$i]->id . '" data-bs-slide="prev">
              <span class="carousel-control-prev-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Previous</span>
            </button>
            <button type="button" class="carousel-control-next" data-bs-target="#carouselExampleIndicators' . $room[$i]->id . '" data-bs-slide="next">
              <span class="carousel-control-next-icon" aria-hidden="true"></span>
              <span class="visually-hidden">Next</span>
            </button>
           </div>
          </div>
         </div>
        </div>
      ';
    }
    ?>
</div>
