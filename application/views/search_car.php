<div id="carousel-home">
  <div class="owl-carousel owl-theme">
    <div id="coverWeb" class="owl-slide cover">
      <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
        <div class="container">
          <div class="row justify-content-center justify-content-md-start">
            <div class="col-lg-12 static">
              <div class="slide-text text-center white">
                <div class="row">
                  <img id="coverZeroLogo1" style="height:125px;width:125px;position:absolute;top:1%;left:40%;" src="<?= base_url() ?>/asset/img/Eazy_Property_1x1.png" />
                  <img id="coverZeroLogo2" style="height:125px;width:125px;position:absolute;top:1%;left:50%;" src="<?= base_url() ?>/asset/img/Hotbiz_1x1.png" />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="owl-slide cover" style="background-image:url(<?= $this->config->item('api_img') ?>Cover5.jpg )">
      <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
        <div class="container">
          <div class="row justify-content-center justify-content-md-start">
            <div class="col-lg-12 static">
              <div class="slide-text text-center white">
                <img class="royalTulip" src="<?= $this->config->item('api_img') ?>Icon5.png" />
                <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Tanjung Benoa Bali</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="owl-slide cover" style="background-image:url(<?= $this->config->item('api_img') ?>Cover4.jpg )">
      <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
        <div class="container">
          <div class="row justify-content-center justify-content-md-start">
            <div class="col-lg-12 static">
              <div class="slide-text text-center white">
                <img class="royalTulip" src="<?= $this->config->item('api_img') ?>Icon4.png" />
                <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Royal Tulip Springhill Jimbaran Bali</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="owl-slide cover" style="background-image:url(<?= $this->config->item('api_img') ?>Cover7.jpg )">
      <div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
        <div class="container">
          <div class="row justify-content-center justify-content-md-start">
            <div class="col-lg-12 static">
              <div class="slide-text text-center white">
                <img class="royalTulip" src="<?= $this->config->item('api_img') ?>Icon7.png" />
                <h2 class="titleMainhehe owl-slide-animated owl-slide-title">Anagata Canggu Bali</h2>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<main>
    <div id="results">
        <div class="container margin_60">
            <div class="row">
                <aside class="col-lg-3">
                    <div class="box_style_1 expose">
                        <h3 class="inner">Search Car</h3>
                        <form method="GET" action="<?= base_url('car_rental/search') ?>">
                            <div class="form-group">
                                <label><i class="icon-calendar-7"></i> Start Date</label>
                                <input class="date-pick form-control" data-date-format="yyyy-mm-dd" name="date_start" type="text" value="<?= $search_params['date_start'] ?? date('Y-m-d') ?>">
                            </div>
                            <div class="form-group">
                                <label><i class="icon-calendar-7"></i> End Date</label>
                                <input class="date-pick form-control" data-date-format="yyyy-mm-dd" name="date_end" type="text" value="<?= $search_params['date_end'] ?? date('Y-m-d', strtotime('+1 day')) ?>">
                            </div>
                            <div class="form-group">
                                <label>Pick-up Location</label>
                                <input type="text" class="form-control" name="pickup_name" placeholder="Hotel name or area" value="<?= $search_params['pickup_name'] ?? '' ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Pick-up Detail Address</label>
                                <textarea class="form-control" name="pickup_detail" style="height: 100px;" placeholder="Full address" required><?= $search_params['pickup_detail'] ?? '' ?></textarea>
                            </div>
                            <!-- Hidden fields for lat/long -->
                            <input type="hidden" name="pickup_lat" value="<?= $search_params['pickup_lat'] ?? '0' ?>">
                            <input type="hidden" name="pickup_long" value="<?= $search_params['pickup_long'] ?? '0' ?>">
                            
                            <button type="submit" class="btn_full">Search Now</button>
                        </form>
                    </div>
                </aside>

                <div class="col-lg-9">
                    <div id="car_results">
                        <?php if (!empty($cars)): ?>
                            <?php foreach ($cars as $car): ?>
                                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s">
                                    <div class="row">
                                        <div class="col-lg-4 col-md-4">
                                            <div class="img_list">
                                                <a href="#"><img src="<?= $car->image ?? base_url('asset/img/villa.webp') ?>" alt="Image"></a>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6">
                                            <div class="tour_list_desc">
                                                <h3><strong><?= $car->car_name ?></strong></h3>
                                                <p><?= $car->year ?> <?= $car->fuel ?> - Premium rental vehicle for your travel needs.</p>
                                                <ul class="add_info">
                                                    <li><div class="tooltip_styled tooltip-effect-4"><span class="tooltip-item"><i class="icon_set_1_icon-70"></i></span><div class="tooltip-content"><h4>Seating</h4>Capacity: <?= $car->seat_capacity ?? '5' ?></div></div></li>
                                                    <li><div class="tooltip_styled tooltip-effect-4"><span class="tooltip-item"><i class="icon_set_1_icon-21"></i></span><div class="tooltip-content"><h4>Transmission</h4><?= $car->transmission ?? 'Automatic' ?></div></div></li>
                                                    <li><div class="tooltip_styled tooltip-effect-4"><span class="tooltip-item"><i class="icon_set_1_icon-25"></i></span><div class="tooltip-content"><h4>Baggage</h4>Capacity: <?= $car->baggage_capacity ?? '2' ?></div></div></li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2">
                                            <div class="price_list">
                                                <div>
                                                    <sup>IDR</sup><?= number_format($car->price) ?><small>*Per Night</small>
                                                    <p><a href="<?= base_url('car_rental/display_price/'.$car->id.'?'.http_build_query($search_params)) ?>" class="btn_1">Select</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center" style="padding: 50px 0;">
                                <i class="icon-search" style="font-size: 48px; color: #ccc;"></i>
                                <p style="margin-top: 15px; color: #777;">
                                    <?php if (isset($search_params)): ?>
                                        No cars available for these dates/location. Please try another search.
                                    <?php else: ?>
                                        Please enter your rental details to find available cars.
                                    <?php endif; ?>
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
