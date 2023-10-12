<?php
$api_img = $this->config->item('api_img');
$facilities = [];
  for ($i = 0; $i < count($room); $i++) {
    if ($room[$i]->id == 4) {
        $facilities = [
            'AC' => 'ac.png',
            'Wifi' => 'wifi.png',
            'LED TV' => 'ledtv.png',
            'Breakfast' => 'breakfast.png',
            'Pool' => 'pool.png',
            'Kids Playground' => 'playground.png',
            'Bathtub' => 'bathtub.png',
        ];
    } elseif ($room[$i]->id == 5) {
        $facilities = [
            'AC' => 'ac.png',
            'Wifi' => 'wifi.png',
            'Smart TV' => 'smarttv.png',
            'Pool' => 'pool.png',
            'Bathroom' => 'shower.png',
            'No Smoking & Vaping Area' => 'nosmoking.png',
            'No Pet Allowed' => 'nopet.png',
        ];
    }

    $fac = '';
    if (!empty($facilities)) {
        $fac .= '<ul>';
        foreach ($facilities as $name => $image) {
            $fac .= '<li><img style="width: 40px;" src="' . base_url() . 'asset/facilities/' . $image . '" alt="" /><br/>' . $name . '</li>';
        }
        $fac .= '</ul>';
    }
  }
 ?>
<main style="overflow-x: hidden;height:100%;background:#4d536d url(../img/slide_hero.jpg) no-repeat center center;">
  <!-- <section id="hero" class="login"> -->
    <!-- <div class="container"> -->
      <div  class="row justify-content-center">
        <div class="col-lg-12 col-md-12 col-sm-12" style="width:100%;height:100%;padding:40px;">
          <div style="margin-top: 100px;">
            <?php
            if ($this->session->userdata('token') != "") {
            ?>
            <div class="row">
              <div class="col-sm-12">
                <?php
                for ($i = 0; $i < count($room); $i++) {
                $this->session->set_userdata(array("reschedule" => $room[$i]));
                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        <a href="#"><img src="' . $room[$i]->room_photo[0] . '" alt="Image"></a>
                      </section>
                    </div>
                    <div class="dates col-lg-1">
                      <section>
                        <p>Check In</p>
                        <p>' . $room[$i]->date_start . '</p>
                      </section>
                      <section>
                        <p>Check Out</p>
                        <p>' . $room[$i]->date_end . '</p>
                      </section>
                    </div>
                    <div class="col-md-5 tour_list_desc preview-container">
                      <section id="title">
                        <h3><strong>' . $room[$i]->name . '</strong></h3>
                        <p class="room_type_callout">' . $room[$i]->room_type . '</p>
                      </section>
                      </br>
                      <h6>Guest Name</h6>
                      <p>'.$room[$i]->customer_name.'</p>
                      '.$fac.'
                    </div>
                    <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                      <section id="title">
                        <h3><strong>Rp.' .number_format(($room[$i]->price),0,',','.'). '</strong></h3>
                      </section>
                      <a href="'.base_url().'mybooking/reschedule" class="btn btn-outline-primary btn-md">Room Details</a>
                    </div>
                  </section>
                </div>
                ';
                }
                ?>
              </div>
            </div>
            <?php } ?>
          </div>
        </div>
      </div>
    <!-- </div> -->
  <!-- </section> -->
</main><!-- End main -->
