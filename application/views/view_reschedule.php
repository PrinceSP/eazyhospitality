<main>
  <div class="container margin_60">
    <div class="row">
      <article class="col-lg-8">
        <figure>
          <img alt="Image" class="w-100" src="<?=$room->project_photo[17]?>">
        </figure>
        <h3><?=$room->project_name?></h3>
        <hr/>
        <div class="row col-lg-12 justify-content-between">
          <div class="">
            <h6><strong>Guest Name</strong></h6>
            <p><?= $room->customer_name ?></p>
          </div>
          <div class="">
            <h6><strong>ID Member</strong></h6>
            <p class="text-right"><?= $room->id_member ?></p>
          </div>
        </div>
        <section>
          <p><strong>Check in - Check Out</strong></p>
          <p><?=$room->date_start?> - <?= $room->date_end ?></p>
        </section>
        <hr/>
        <div class="col-lg-12">
          <section class="row justify-content-between">
            <p class="col-3"><strong>Room Type</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right"><?= $room->room_type?></p>
          </section>
          <section class="row justify-content-between">
            <p class="col-3"><strong>Room(s)</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right"><?= $reschedule_data->room_count ?></p>
          </section>
          <section class="row justify-content-between">
            <p class="col-3"><strong>Guest(s)</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right"><?= $room->adult ?> Adult(s) - <?= $room->adult ?> Children</p>
          </section>
          <section class="row justify-content-between">
            <p class="col-3"><strong>Night(s)</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right">0</p>
          </section>
          <section class="row justify-content-between">
            <p class="col-3"><strong>Special Request(s)</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right">-</p>
          </section>
          <section class="row justify-content-between">
            <p class="col-3"><strong>Additional Request(s)</strong></p>
            <p class="col-1"><strong>:</strong></p>
            <p class="col-6 text-right">-</p>
          </section>
        </div>
        <hr/>
      </article>
      <aside class="col-lg-4">
        <div class="box_style_2">
          <h3 style="color: #00aaff !important;">Price Details</h3>
          <hr/>
          <div class="d-flex flex-row align-items-center justify-content-between">
            <p>1x <?=$reschedule_data->room_type?> </p>
            <?php
            echo
              "<p><strong>Rp.".number_format(($reschedule_data->price),0,',','.')."</strong></p>";
            ?>
          </div>
          <div class="d-flex flex-row align-items-center justify-content-between">
            <p>Additional Charge </p>
            <?php
            echo
              "<p><strong>Rp.".number_format(($reschedule_data->additional_charge),0,',','.')."</strong></p>";
            ?>
          </div>
          <hr/>
          <div class="d-flex flex-row align-items-center justify-content-between">
            <h6><strong>Total Price</strong></h6>
            <?php
            echo
              "<h6><strong>Rp.".number_format(($reschedule_data->price+$reschedule_data->additional_charge-$reschedule_data->discount),0,',','.')."</strong></h6>";
            ?>
          </div>
        </div>

      </aside>
    </div>
    <!--End row -->
  </div>
 <!--End container -->
 <div id="overlay"></div>
 <!-- Mask on input focus -->
</main>
