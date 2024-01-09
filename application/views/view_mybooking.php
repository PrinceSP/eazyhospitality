<main style="overflow: auto;height:100%;background-color:#4d536d">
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
              // print_r($room[$i]);
              $transactionStatus = $room[$i]->active==="Open" ? "Pending" : ($room[$i]->active==="Cancelled" ? "Cancelled" : ($room[$i]->active==="Settled" ? "Paid" : "Expired"));
              $color = $room[$i]->active==="Open" ? "#5BB73A" : ($room[$i]->active==="Cancelled" ? "#FF0000" : ($room[$i]->active==="Settled" ? "#5BB73A" : "#000"));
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
                    <p class="room_type_callout" style="background-color:'.$color.'">' . $transactionStatus . '</p>
                  </section>
                  <p style="min-width:100px;width:130px;max-width:200px;padding:4px 8px;
                background-color:#444;
                  color:#fff;">'.$room[$i]->room_type.'</p>
                  </br>
                  <h6>Guest Name: '.$room[$i]->customer_name.'</h6>
                  <h6>Purchased On: '.$room[$i]->purchased_on.'</h6>
                </div>
                <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                  <section id="title">
                    <h3><strong>Rp.' .number_format(($room[$i]->price),0,',','.'). '</strong></h3>
                  </section>
                  <a href="'.base_url().'mybooking/booking_details/'.$room[$i]->id.'" class="btn btn-outline-primary btn-md">Booking Details</a>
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
</main>
