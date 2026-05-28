<main style="overflow: auto;height:100%;background-color:#4d536d">
  <div  class="row justify-content-center">
    <div class="col-lg-12 col-md-12 col-sm-12" style="width:100%;height:100%;padding:40px;">
      <div style="margin-top: 100px;">
        <?php
        if ($this->session->userdata('token') != "") {
        ?>

        <!-- Section Tabs -->
        <style>
          .history-tab-nav {
            display: flex;
            gap: 0;
            margin-bottom: 30px;
          }
          .history-tab-btn {
            padding: 12px 28px;
            border: none;
            background: rgba(255,255,255,0.1);
            color: #ccc;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.25s ease;
            border-bottom: 3px solid transparent;
          }
          .history-tab-btn:first-child {
            border-radius: 8px 0 0 0;
          }
          .history-tab-btn:last-child {
            border-radius: 0 8px 0 0;
          }
          .history-tab-btn.active {
            background: rgba(255,255,255,0.2);
            color: #fff;
            border-bottom-color: #5BB73A;
          }
          .history-tab-btn:hover:not(.active) {
            background: rgba(255,255,255,0.15);
            color: #eee;
          }
          .history-tab-content {
            display: none;
          }
          .history-tab-content.active {
            display: block;
          }
          .history-empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #aaa;
          }
          .history-empty-state h5 {
            color: #ccc;
            margin-bottom: 8px;
          }
          .car-mode-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 4px;
            color: #fff;
            margin-top: 4px;
          }
          .car-mode-badge.mode-1 { background-color: #17a2b8; }
          .car-mode-badge.mode-2 { background-color: #28a745; }
          .car-mode-badge.mode-3 { background-color: #fd7e14; }
          .history-error-alert {
            background-color: rgba(220, 53, 69, 0.15);
            border: 1px solid rgba(220, 53, 69, 0.4);
            border-radius: 8px;
            padding: 20px 24px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
          }
          .history-error-alert .error-icon {
            font-size: 24px;
            flex-shrink: 0;
          }
          .history-error-alert .error-text {
            color: #f8a4ad;
            font-size: 14px;
            flex: 1;
          }
          .history-error-alert .error-text strong {
            color: #ff6b7a;
            display: block;
            margin-bottom: 4px;
            font-size: 15px;
          }
          .history-error-alert .btn-retry {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            color: #fff;
            padding: 8px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            text-decoration: none;
          }
          .history-error-alert .btn-retry:hover {
            background: rgba(255,255,255,0.25);
          }
        </style>

        <div class="history-tab-nav">
          <button class="history-tab-btn active" onclick="switchHistoryTab('rooms', this)" type="button">
            🏨 Room Bookings
          </button>
          <button class="history-tab-btn" onclick="switchHistoryTab('cars', this)" type="button">
            🚗 Car Rentals
          </button>
        </div>

        <!-- Room Bookings Section -->
        <div id="tab-rooms" class="history-tab-content active">
          <div class="row">
            <div class="col-sm-12">
              <?php
              if (!empty($room_error)): ?>
                <div class="history-error-alert">
                  <span class="error-icon">⚠️</span>
                  <div class="error-text">
                    <strong>Failed to load room bookings</strong>
                    <?= htmlspecialchars($room_error) ?>
                  </div>
                  <a href="<?= base_url('mybooking') ?>" class="btn-retry">🔄 Retry</a>
                </div>
              <?php elseif (is_array($room) && count($room) > 0):
                for ($i = 0; $i < count($room); $i++) {
                  $transactionStatus = $room[$i]->active==="Open" ? "Pending" : ($room[$i]->active==="Cancelled" ? "Cancelled" : ($room[$i]->active==="Settled" ? "Paid" : "Expired"));
                  $color = $room[$i]->active==="Open" ? "#5BB73A" : ($room[$i]->active==="Cancelled" ? "#FF0000" : ($room[$i]->active==="Settled" ? "#5BB73A" : "#000"));
                  $roomImage = '';
                  if (isset($room[$i]->room_photo) && is_array($room[$i]->room_photo) && count($room[$i]->room_photo) > 0) {
                    $roomImage = $room[$i]->room_photo[0];
                  } else {
                    $roomImage = base_url('asset/img/villa.webp');
                  }
                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        <a href="#"><img src="' . $roomImage . '" alt="Image"></a>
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
                      <a href="'.base_url().'mybooking/booking_details/'.$room[$i]->id.'/'.$room[$i]->active.'" class="btn btn-outline-primary btn-md">Booking Details</a>
                    </div>
                  </section>
                </div>
                ';
                }
              else:
                echo '<div class="history-empty-state">
                  <h5>No Room Bookings</h5>
                  <p>You haven\'t made any room bookings yet.</p>
                </div>';
              endif;
              ?>
            </div>
          </div>
        </div>

        <!-- Car Rentals Section -->
        <div id="tab-cars" class="history-tab-content">
          <div class="row">
            <div class="col-sm-12">
              <?php
              if (!empty($car_error)): ?>
                <div class="history-error-alert">
                  <span class="error-icon">⚠️</span>
                  <div class="error-text">
                    <strong>Failed to load car rentals</strong>
                    <?= htmlspecialchars($car_error) ?>
                  </div>
                  <a href="<?= base_url('mybooking') ?>" class="btn-retry">🔄 Retry</a>
                </div>
              <?php elseif (is_array($car) && count($car) > 0):
                $modeLabels = [1 => 'Airport Transfer', 2 => 'With Driver', 3 => 'Without Driver'];
                for ($i = 0; $i < count($car); $i++) {
                  $carItem = $car[$i];
                  
                  // Map transaction_status to user-friendly label
                  $rawStatus = isset($carItem->transaction_status) ? strtoupper($carItem->transaction_status) : '';
                  if ($rawStatus === 'SETTLED' || $rawStatus === 'PAID') {
                    $carStatus = 'Paid';
                    $carColor = '#5BB73A';
                  } elseif ($rawStatus === 'CANCELLED' || (isset($carItem->active) && $carItem->active == 0)) {
                    $carStatus = 'Cancelled';
                    $carColor = '#FF0000';
                  } elseif ($rawStatus === 'EXPIRED') {
                    $carStatus = 'Expired';
                    $carColor = '#000';
                  } else {
                    $carStatus = 'Pending';
                    $carColor = '#5BB73A';
                  }

                  $carMode = isset($carItem->mode) ? (int)$carItem->mode : 2;
                  $carModeLabel = $modeLabels[$carMode] ?? 'Rent with Driver';
                  $carName = $carItem->car_name ?? $carItem->name ?? 'Car Rental';
                  $carPhotos = [];
                  if (isset($carItem->car_photo) && is_array($carItem->car_photo)) {
                    $carPhotos = $carItem->car_photo;
                  } elseif (isset($carItem->car_image)) {
                    $carPhotos = is_array($carItem->car_image) ? $carItem->car_image : [$carItem->car_image];
                  } elseif (isset($carItem->photo)) {
                    $carPhotos = is_array($carItem->photo) ? $carItem->photo : [$carItem->photo];
                  }

                  $carImage = '';
                  foreach ($carPhotos as $p) {
                    if (is_string($p) && preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $p)) {
                      $carImage = $p;
                      break;
                    }
                  }
                  if (!$carImage && !empty($carPhotos)) {
                    $carImage = $carPhotos[0];
                  }
                  $carPrice = $carItem->price ?? $carItem->total ?? 0;
                  $carDateStart = $carItem->date_start ?? '-';
                  $carDateEnd = $carItem->date_end ?? '-';
                  $carGuestName = $carItem->customer_name ?? $carItem->customer_name_guest ?? '-';
                  
                  $carPurchasedOn = $carItem->purchased_on ?? $carItem->created_at ?? '-';
                  if (is_numeric($carPurchasedOn) && strlen($carPurchasedOn) > 10) {
                    $carPurchasedOn = date('Y-m-d H:i:s', (int)($carPurchasedOn / 1000));
                  } elseif (is_numeric($carPurchasedOn)) {
                    $carPurchasedOn = date('Y-m-d H:i:s', (int)$carPurchasedOn);
                  }

                  $payNowButton = '';
                  if ($carStatus === 'Pending' && !empty($carItem->payment_page_url)) {
                    $payNowButton = '<a href="' . $carItem->payment_page_url . '" class="btn btn-success text-light btn-md" style="margin-top: 8px;">Pay Now</a>';
                  }
                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        <a href="#">' . ($carImage ? '<img src="' . $carImage . '" alt="' . htmlspecialchars($carName) . '">' : '<div style="width:100%;height:150px;background:#555;display:flex;align-items:center;justify-content:center;color:#aaa;border-radius:4px;">🚗 No Image</div>') . '</a>
                      </section>
                    </div>
                    <div class="dates col-lg-1">
                      <section>
                        <p>Pick-up</p>
                        <p>' . $carDateStart . '</p>
                      </section>
                      <section>
                        <p>Drop-off</p>
                        <p>' . $carDateEnd . '</p>
                      </section>
                    </div>
                    <div class="col-md-5 tour_list_desc preview-container">
                      <section id="title">
                        <h3><strong>' . htmlspecialchars($carName) . '</strong></h3>
                        <p class="room_type_callout" style="background-color:' . $carColor . '">' . $carStatus . '</p>
                      </section>
                      <span class="car-mode-badge mode-' . $carMode . '">' . $carModeLabel . '</span>
                      </br>
                      <h6>Guest Name: ' . htmlspecialchars($carGuestName) . '</h6>
                      <h6>Booked On: ' . $carPurchasedOn . '</h6>
                    </div>
                    <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                      <section id="title">
                        <h3><strong>Rp.' . number_format($carPrice, 0, ',', '.') . '</strong></h3>
                      </section>
                      ' . $payNowButton . '
                    </div>
                  </section>
                </div>
                ';
                }
              else:
                echo '<div class="history-empty-state">
                  <h5>No Car Rentals</h5>
                  <p>You haven\'t made any car rental bookings yet.</p>
                </div>';
              endif;
              ?>
            </div>
          </div>
        </div>

        <script>
          function switchHistoryTab(tab, btn) {
            // Deactivate all tabs and content
            document.querySelectorAll('.history-tab-btn').forEach(function(b) { b.classList.remove('active'); });
            document.querySelectorAll('.history-tab-content').forEach(function(c) { c.classList.remove('active'); });
            // Activate selected
            btn.classList.add('active');
            document.getElementById('tab-' + tab).classList.add('active');
          }
        </script>

        <?php } ?>
      </div>
    </div>
  </div>
</main>

