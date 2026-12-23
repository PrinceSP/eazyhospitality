<main style="overflow: auto;height:100%;background-color:#4d536d">
  <div  class="row justify-content-center">
    <div class="col-lg-12 col-md-12 col-sm-12" style="width:100%;height:100%;padding:40px;">
      <div style="margin-top: 100px;">
        <?php
        if ($this->session->userdata('token') != "") {
          $villaLocked = !empty($villa_locked) || (bool) $this->config->item('villa_coming_soon');
          $allowedTabs = $villaLocked ? ['rooms', 'cars'] : ['rooms', 'villa', 'cars'];
          $activeTab = (isset($active_tab) && in_array($active_tab, $allowedTabs, true)) ? $active_tab : 'rooms';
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
          .history-tab-btn:focus-visible {
            outline: 3px solid #ffc107;
            outline-offset: 2px;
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
          .history-action-buttons {
            display: flex;
            flex-direction: column;
            gap: 8px;
            width: 100%;
            max-width: 215px;
            margin-top: 8px;
          }
          .history-action-buttons .btn {
            width: 100%;
            min-height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-weight: 600;
          }
          .history-action-buttons .btn:focus-visible {
            outline: 3px solid #0b57d0;
            outline-offset: 2px;
          }
        </style>

        <?php if (!empty($flash_error)): ?>
          <div class="history-error-alert" role="alert">
            <span class="error-icon" aria-hidden="true">⚠️</span>
            <div class="error-text">
              <strong>Unable to update payment method</strong>
              <?= htmlspecialchars((string) $flash_error, ENT_QUOTES, 'UTF-8') ?>
            </div>
          </div>
        <?php endif; ?>

        <?php if (!empty($flash_success)): ?>
          <div class="alert alert-success mb-4" role="status">
            <?= htmlspecialchars((string) $flash_success, ENT_QUOTES, 'UTF-8') ?>
          </div>
        <?php endif; ?>

        <div class="history-tab-nav" role="tablist" aria-label="Booking categories">
          <button
            id="tab-btn-rooms"
            class="history-tab-btn<?= $activeTab === 'rooms' ? ' active' : '' ?>"
            type="button"
            role="tab"
            data-tab="rooms"
            aria-selected="<?= $activeTab === 'rooms' ? 'true' : 'false' ?>"
            aria-controls="tab-rooms"
            tabindex="<?= $activeTab === 'rooms' ? '0' : '-1' ?>"
          >
            <span aria-hidden="true">🏨</span> Room Bookings
          </button>
          <?php if (!$villaLocked): ?>
          <button
            id="tab-btn-villa"
            class="history-tab-btn<?= $activeTab === 'villa' ? ' active' : '' ?>"
            type="button"
            role="tab"
            data-tab="villa"
            aria-selected="<?= $activeTab === 'villa' ? 'true' : 'false' ?>"
            aria-controls="tab-villa"
            tabindex="<?= $activeTab === 'villa' ? '0' : '-1' ?>"
          >
            <span aria-hidden="true">🏡</span> Anagata Villa
          </button>
          <?php endif; ?>
          <button
            id="tab-btn-cars"
            class="history-tab-btn<?= $activeTab === 'cars' ? ' active' : '' ?>"
            type="button"
            role="tab"
            data-tab="cars"
            aria-selected="<?= $activeTab === 'cars' ? 'true' : 'false' ?>"
            aria-controls="tab-cars"
            tabindex="<?= $activeTab === 'cars' ? '0' : '-1' ?>"
          >
            <span aria-hidden="true">🚗</span> Car Rentals
          </button>
        </div>

        <!-- Room Bookings Section -->
        <div
          id="tab-rooms"
          class="history-tab-content<?= $activeTab === 'rooms' ? ' active' : '' ?>"
          role="tabpanel"
          aria-labelledby="tab-btn-rooms"
          <?= $activeTab === 'rooms' ? '' : 'hidden' ?>
        >
          <div class="row">
            <div class="col-sm-12">
              <?php
              if (!empty($room_error)): ?>
                <div class="history-error-alert">
                  <span class="error-icon" aria-hidden="true">⚠️</span>
                  <div class="error-text">
                    <strong>Failed to load room bookings</strong>
                    <?= htmlspecialchars($room_error, ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <a href="<?= base_url('mybooking') ?>" class="btn-retry"><span aria-hidden="true">🔄</span> Retry</a>
                </div>
              <?php elseif (is_array($room) && count($room) > 0):
                for ($i = 0; $i < count($room); $i++) {
                  $roomActive = (string) ($room[$i]->active ?? '');
                  $isRoomPending = strcasecmp(trim($roomActive), 'Open') === 0;
                  $transactionStatus = $isRoomPending ? "Pending" : ($roomActive === "Cancelled" ? "Cancelled" : ($roomActive === "Settled" ? "Paid" : "Expired"));
                  $color = $isRoomPending ? "#5BB73A" : ($roomActive === "Cancelled" ? "#FF0000" : ($roomActive === "Settled" ? "#5BB73A" : "#000"));
                  $roomImage = '';
                  if (isset($room[$i]->room_photo) && is_array($room[$i]->room_photo) && count($room[$i]->room_photo) > 0) {
                    $roomImage = $room[$i]->room_photo[0];
                  } else {
                    $roomImage = base_url('asset/img/villa.webp');
                  }
                  $roomId = (string) ($room[$i]->id ?? '');
                  $roomName = htmlspecialchars((string) ($room[$i]->name ?? 'Room Booking'), ENT_QUOTES, 'UTF-8');
                  $roomType = htmlspecialchars((string) ($room[$i]->room_type ?? ''), ENT_QUOTES, 'UTF-8');
                  $roomGuest = htmlspecialchars((string) ($room[$i]->customer_name ?? '-'), ENT_QUOTES, 'UTF-8');
                  $roomDateStart = htmlspecialchars((string) ($room[$i]->date_start ?? '-'), ENT_QUOTES, 'UTF-8');
                  $roomDateEnd = htmlspecialchars((string) ($room[$i]->date_end ?? '-'), ENT_QUOTES, 'UTF-8');
                  $roomPurchasedOn = htmlspecialchars((string) ($room[$i]->purchased_on ?? '-'), ENT_QUOTES, 'UTF-8');
                  $roomContextLabel = $roomName . ' (' . $roomDateStart . ')';

                  $changeRoomPaymentBtn = '';
                  if ($isRoomPending && $roomId !== '') {
                    $changeRoomPaymentBtn = '<a href="' . base_url('payment_methods/pending/' . rawurlencode($roomId)) . '" class="btn btn-warning text-dark btn-md"><i class="bi bi-credit-card" aria-hidden="true"></i> Payment Method<span class="visually-hidden"> for ' . $roomContextLabel . '</span></a>';
                  }
                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        <a href="' . base_url('mybooking/booking_details/' . rawurlencode($roomId) . '/' . rawurlencode($roomActive)) . '"><img src="' . htmlspecialchars($roomImage, ENT_QUOTES, 'UTF-8') . '" alt="' . $roomName . '"></a>
                      </section>
                    </div>
                    <div class="dates col-lg-1">
                      <section>
                        <p>Check In</p>
                        <p>' . $roomDateStart . '</p>
                      </section>
                      <section>
                        <p>Check Out</p>
                        <p>' . $roomDateEnd . '</p>
                      </section>
                    </div>
                    <div class="col-md-5 tour_list_desc preview-container">
                      <section id="title">
                        <h3><strong>' . $roomName . '</strong></h3>
                        <p class="room_type_callout" style="background-color:'.$color.'">' . $transactionStatus . '</p>
                      </section>
                      <p style="min-width:100px;width:130px;max-width:200px;padding:4px 8px;
                    background-color:#444;
                      color:#fff;">'.$roomType.'</p>
                      </br>
                      <h6>Guest Name: '.$roomGuest.'</h6>
                      <h6>Purchased On: '.$roomPurchasedOn.'</h6>
                    </div>
                    <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                      <section id="title">
                        <h3><strong>Rp.' .number_format(($room[$i]->price),0,',','.'). '</strong></h3>
                      </section>
                      <div class="history-action-buttons">
                        <a href="'.base_url('mybooking/booking_details/'.rawurlencode($roomId).'/'.rawurlencode($roomActive)).'" class="btn btn-outline-primary btn-md">Booking Details<span class="visually-hidden"> for ' . $roomContextLabel . '</span></a>
                        ' . $changeRoomPaymentBtn . '
                      </div>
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

        <?php if (!$villaLocked): ?>
        <!-- Anagata Villa Bookings Section -->
        <div
          id="tab-villa"
          class="history-tab-content<?= $activeTab === 'villa' ? ' active' : '' ?>"
          role="tabpanel"
          aria-labelledby="tab-btn-villa"
          <?= $activeTab === 'villa' ? '' : 'hidden' ?>
        >
          <div class="row">
            <div class="col-sm-12">
              <?php
              if (!empty($villa_error)): ?>
                <div class="history-error-alert">
                  <span class="error-icon" aria-hidden="true">⚠️</span>
                  <div class="error-text">
                    <strong>Failed to load Anagata Villa bookings</strong>
                    <?= htmlspecialchars((string) $villa_error, ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <a href="<?= base_url('mybooking?tab=villa') ?>" class="btn-retry"><span aria-hidden="true">🔄</span> Retry</a>
                </div>
              <?php elseif (isset($villa) && is_array($villa) && count($villa) > 0):
                for ($i = 0; $i < count($villa); $i++) {
                  $villaItem = $villa[$i];
                  $villaBookingId = (string) ($villaItem->id ?? ($villaItem->id_booking ?? ''));
                  $rawVillaStatus = trim((string) ($villaItem->transaction_status ?? $villaItem->active ?? $villaItem->status ?? 'Open'));
                  $upperVillaStatus = strtoupper($rawVillaStatus);

                  if (in_array($upperVillaStatus, ['SETTLED', 'PAID'], true)) {
                    $villaStatusLabel = 'Paid';
                    $villaColor = '#5BB73A';
                    $isVillaPending = false;
                  } elseif (in_array($upperVillaStatus, ['CANCELLED', 'CANCELED'], true) || (isset($villaItem->active) && ($villaItem->active === 0 || $villaItem->active === '0' || $villaItem->active === false))) {
                    $villaStatusLabel = 'Cancelled';
                    $villaColor = '#FF0000';
                    $isVillaPending = false;
                  } elseif ($upperVillaStatus === 'EXPIRED') {
                    $villaStatusLabel = 'Expired';
                    $villaColor = '#000';
                    $isVillaPending = false;
                  } else {
                    $villaStatusLabel = 'Pending';
                    $villaColor = '#5BB73A';
                    $isVillaPending = true;
                  }

                  $villaImg = base_url('asset/img/villa.webp');
                  if (!empty($villaItem->villa_photo) && is_array($villaItem->villa_photo)) {
                    $villaImg = (string) $villaItem->villa_photo[0];
                  } elseif (!empty($villaItem->room_photo) && is_array($villaItem->room_photo)) {
                    $villaImg = (string) $villaItem->room_photo[0];
                  } elseif (!empty($villaItem->photo) && is_array($villaItem->photo)) {
                    $villaImg = (string) $villaItem->photo[0];
                  }

                  $villaTitle = htmlspecialchars((string) ($villaItem->name ?? $villaItem->villa_name ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8');
                  $villaType = htmlspecialchars((string) ($villaItem->room_type ?? 'Private Pool Villa'), ENT_QUOTES, 'UTF-8');
                  $villaGuest = htmlspecialchars((string) ($villaItem->customer_name ?? $this->session->userdata('customer_name') ?? '-'), ENT_QUOTES, 'UTF-8');
                  $villaDateStart = htmlspecialchars((string) ($villaItem->date_start ?? '-'), ENT_QUOTES, 'UTF-8');
                  $villaDateEnd = htmlspecialchars((string) ($villaItem->date_end ?? '-'), ENT_QUOTES, 'UTF-8');
                  $villaPurchasedOn = (string) ($villaItem->purchased_on ?? $villaItem->created_at ?? '-');
                  if (is_numeric($villaPurchasedOn) && strlen($villaPurchasedOn) > 10) {
                    $villaPurchasedOn = date('Y-m-d H:i:s', (int) ($villaPurchasedOn / 1000));
                  } elseif (is_numeric($villaPurchasedOn)) {
                    $villaPurchasedOn = date('Y-m-d H:i:s', (int) $villaPurchasedOn);
                  }
                  $villaPurchasedOnEsc = htmlspecialchars($villaPurchasedOn, ENT_QUOTES, 'UTF-8');
                  $villaPrice = (float) ($villaItem->total ?? $villaItem->price ?? 0);
                  $villaContextLabel = $villaTitle . ' (' . $villaDateStart . ')';
                  $villaDetailHref = base_url('villa/booking_details/' . rawurlencode($villaBookingId) . '/' . rawurlencode($rawVillaStatus));
                  $villaPayUrl = (string) ($villaItem->payment_page_url ?? $villaItem->invoice_url ?? '');

                  $villaExtraBtns = '';
                  if ($isVillaPending) {
                    if ($villaPayUrl !== '') {
                      $villaExtraBtns .= '<a href="' . htmlspecialchars($villaPayUrl, ENT_QUOTES, 'UTF-8') . '" class="btn btn-success text-light btn-md">Pay Now<span class="visually-hidden"> for ' . $villaContextLabel . '</span></a>';
                    }
                    if ($villaBookingId !== '') {
                      $villaExtraBtns .= '<a href="' . base_url('villa_payment_methods/pending/' . rawurlencode($villaBookingId)) . '" class="btn btn-warning text-dark btn-md"><i class="bi bi-credit-card" aria-hidden="true"></i> Payment Method<span class="visually-hidden"> for ' . $villaContextLabel . '</span></a>';
                    }
                  }

                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        <a href="' . $villaDetailHref . '"><img src="' . htmlspecialchars($villaImg, ENT_QUOTES, 'UTF-8') . '" alt="' . $villaTitle . '"></a>
                      </section>
                    </div>
                    <div class="dates col-lg-1">
                      <section>
                        <p>Check In</p>
                        <p>' . $villaDateStart . '</p>
                      </section>
                      <section>
                        <p>Check Out</p>
                        <p>' . $villaDateEnd . '</p>
                      </section>
                    </div>
                    <div class="col-md-5 tour_list_desc preview-container">
                      <section id="title">
                        <h3><strong>' . $villaTitle . '</strong></h3>
                        <p class="room_type_callout" style="background-color:' . $villaColor . '">' . $villaStatusLabel . '</p>
                      </section>
                      <p style="display:inline-block;padding:4px 10px;background-color:#94662c;color:#fff;border-radius:4px;font-size:12px;font-weight:600;">' . $villaType . '</p>
                      </br>
                      <h6>Guest Name: ' . $villaGuest . '</h6>
                      <h6>Booked On: ' . $villaPurchasedOnEsc . '</h6>
                    </div>
                    <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                      <section id="title">
                        <h3><strong>Rp.' . number_format($villaPrice, 0, ',', '.') . '</strong></h3>
                      </section>
                      <div class="history-action-buttons">
                        <a href="' . $villaDetailHref . '" class="btn btn-outline-primary btn-md">Booking Details<span class="visually-hidden"> for ' . $villaContextLabel . '</span></a>
                        ' . $villaExtraBtns . '
                      </div>
                    </div>
                  </section>
                </div>
                ';
                }
              else:
                echo '<div class="history-empty-state">
                  <h5>No Anagata Villa Bookings</h5>
                  <p>You haven\'t made any Anagata Villa bookings yet.</p>
                  <a href="' . base_url('villa') . '" class="btn btn-warning text-dark fw-semibold mt-2 px-4">Explore Anagata Villa</a>
                </div>';
              endif;
              ?>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <!-- Car Rentals Section -->
        <div
          id="tab-cars"
          class="history-tab-content<?= $activeTab === 'cars' ? ' active' : '' ?>"
          role="tabpanel"
          aria-labelledby="tab-btn-cars"
          <?= $activeTab === 'cars' ? '' : 'hidden' ?>
        >
          <div class="row">
            <div class="col-sm-12">
              <?php
              if (!empty($car_error)): ?>
                <div class="history-error-alert">
                  <span class="error-icon" aria-hidden="true">⚠️</span>
                  <div class="error-text">
                    <strong>Failed to load car rentals</strong>
                    <?= htmlspecialchars($car_error, ENT_QUOTES, 'UTF-8') ?>
                  </div>
                  <a href="<?= base_url('mybooking?tab=cars') ?>" class="btn-retry"><span aria-hidden="true">🔄</span> Retry</a>
                </div>
              <?php elseif (is_array($car) && count($car) > 0):
                $modeLabels = [1 => 'With Driver', 2 => 'Without Driver', 3 => 'Airport Transfer'];
                for ($i = 0; $i < count($car); $i++) {
                  $carItem = $car[$i];
                  if (!is_object($carItem)) {
                    continue;
                  }
                  $carBookingId = trim((string) ($carItem->id ?? $carItem->booking_id ?? ''));
                  
                  // Map transaction_status (with safe fallback to status/active) to user-friendly label
                  $rawCarStatusText = trim((string) ($carItem->transaction_status ?? ''));
                  if ($rawCarStatusText === '' && isset($carItem->status) && is_string($carItem->status)) {
                    $rawCarStatusText = trim($carItem->status);
                  }
                  if ($rawCarStatusText === '' && isset($carItem->active) && is_string($carItem->active) && !is_numeric($carItem->active)) {
                    $rawCarStatusText = trim($carItem->active);
                  }
                  $rawStatus = strtoupper($rawCarStatusText);
                  if (in_array($rawStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED'], true)) {
                    $carStatus = 'Paid';
                    $carColor = '#5BB73A';
                    $carStatusSegment = $rawCarStatusText !== '' ? $rawCarStatusText : 'Settled';
                  } elseif (in_array($rawStatus, ['CANCELLED', 'CANCELED'], true) || (isset($carItem->active) && ($carItem->active === 0 || $carItem->active === '0' || $carItem->active === false))) {
                    $carStatus = 'Cancelled';
                    $carColor = '#FF0000';
                    $carStatusSegment = $rawCarStatusText !== '' ? $rawCarStatusText : 'Cancelled';
                  } elseif ($rawStatus === 'EXPIRED') {
                    $carStatus = 'Expired';
                    $carColor = '#000';
                    $carStatusSegment = $rawCarStatusText !== '' ? $rawCarStatusText : 'Expired';
                  } else {
                    $carStatus = 'Pending';
                    $carColor = '#5BB73A';
                    $carStatusSegment = $rawCarStatusText !== '' ? $rawCarStatusText : 'Open';
                  }

                  $carMode = 1;
                  if (isset($carItem->resolved_mode) && in_array((int) $carItem->resolved_mode, [1, 2, 3], true)) {
                    $carMode = (int) $carItem->resolved_mode;
                  } elseif (isset($carItem->mode) && in_array((int) $carItem->mode, [1, 2, 3], true)) {
                    $carMode = (int) $carItem->mode;
                  } elseif (isset($carItem->id_booking) && in_array((int) $carItem->id_booking, [1, 2, 3], true)) {
                    $carMode = (int) $carItem->id_booking;
                  } elseif (isset($carItem->id_driver) && is_numeric($carItem->id_driver) && (int) $carItem->id_driver === 0) {
                    $carMode = 2;
                  } elseif (
                    (is_string($carItem->notes ?? null) && stripos($carItem->notes, '[Flight:') !== false)
                    || (is_string($carItem->pickup_detail ?? null) && stripos($carItem->pickup_detail, 'Flight:') !== false)
                  ) {
                    $carMode = 3;
                  }
                  $carModeLabel = $modeLabels[$carMode] ?? 'With Driver';
                  $carName = $carItem->car_name ?? $carItem->name ?? 'Car Rental';
                  $carPhotos = [];
                  if (!empty($carItem->car_photo)) {
                    $carPhotos = is_array($carItem->car_photo) ? $carItem->car_photo : [$carItem->car_photo];
                  } elseif (!empty($carItem->car_image)) {
                    $carPhotos = is_array($carItem->car_image) ? $carItem->car_image : [$carItem->car_image];
                  } elseif (!empty($carItem->photo)) {
                    $carPhotos = is_array($carItem->photo) ? $carItem->photo : [$carItem->photo];
                  }

                  $carImage = '';
                  foreach ($carPhotos as $p) {
                    if (is_string($p) && preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $p)) {
                      $carImage = ($carName === 'Daihatsu Ayla') ? 'https://admin.eazyproperty.co.id/images/car/8/AYLA.jpg' : $p;
                      break;
                    }
                  }
                  if (!$carImage && !empty($carPhotos) && is_string($carPhotos[0])) {
                    $carImage = $carPhotos[0];
                  }
                  $carPrice = (float) ($carItem->price ?? $carItem->total ?? 0);
                  $carDateStart = $carItem->date_start ?? '-';
                  $carDateEnd = $carItem->date_end ?? '-';
                  $carTime = trim((string) ($carItem->time ?? ''));
                  $rawGuestName = trim((string) ($carItem->customer_name_guest ?? ''));
                  $carGuestName = ($rawGuestName !== '' && $rawGuestName !== '-')
                    ? $rawGuestName
                    : (trim((string) ($carItem->customer_name ?? '')) ?: '-');
                  
                  $carPurchasedOn = $carItem->purchased_on ?? $carItem->created_at ?? '-';
                  if (is_numeric($carPurchasedOn) && strlen((string) $carPurchasedOn) > 10) {
                    $carPurchasedOn = date('Y-m-d H:i:s', (int)($carPurchasedOn / 1000));
                  } elseif (is_numeric($carPurchasedOn)) {
                    $carPurchasedOn = date('Y-m-d H:i:s', (int)$carPurchasedOn);
                  }

                  $carNameEsc = htmlspecialchars((string) $carName, ENT_QUOTES, 'UTF-8');
                  $carDateStartEsc = htmlspecialchars((string) $carDateStart, ENT_QUOTES, 'UTF-8');
                  $carDateEndEsc = htmlspecialchars((string) $carDateEnd, ENT_QUOTES, 'UTF-8');
                  $carTimeEsc = htmlspecialchars($carTime, ENT_QUOTES, 'UTF-8');
                  $carDatesHtml = ($carMode === 3)
                    ? '<section><p>Transfer</p><p>' . $carDateStartEsc . '</p></section>'
                      . ($carTimeEsc !== ''
                        ? '<section><p>Pick-up Time</p><p>' . $carTimeEsc . ' WITA</p></section>'
                        : '<section><p>Drop-off</p><p>' . $carDateEndEsc . '</p></section>')
                    : '<section><p>Pick-up</p><p>' . $carDateStartEsc . '</p></section>'
                      . '<section><p>Drop-off</p><p>' . $carDateEndEsc . '</p></section>';
                  $carContextLabel = $carNameEsc . ' (' . $carDateStartEsc . ')';
                  $carDetailHref = $carBookingId !== ''
                    ? base_url('car_rental/booking_details/' . rawurlencode($carBookingId) . '/' . rawurlencode($carStatusSegment))
                    : '';

                  $carButtonsHtml = '';
                  if ($carDetailHref !== '') {
                    $carButtonsHtml .= '<a href="' . $carDetailHref . '" class="btn btn-outline-primary btn-md">Booking Details<span class="visually-hidden"> for ' . $carContextLabel . '</span></a>';
                  }
                  if ($carStatus === 'Pending') {
                    if (!empty($carItem->payment_page_url)) {
                      $carButtonsHtml .= '<a href="' . htmlspecialchars((string) $carItem->payment_page_url, ENT_QUOTES, 'UTF-8') . '" class="btn btn-success text-light btn-md">Pay Now<span class="visually-hidden"> for ' . $carContextLabel . '</span></a>';
                    }
                    if ($carBookingId !== '') {
                      $carButtonsHtml .= '<a href="' . base_url('car_rental/pending_payment_methods/' . rawurlencode($carBookingId)) . '" class="btn btn-warning text-dark btn-md"><i class="bi bi-credit-card" aria-hidden="true"></i> Payment Method<span class="visually-hidden"> for ' . $carContextLabel . '</span></a>';
                    }
                  }
                  $carActionButtons = $carButtonsHtml !== ''
                    ? '<div class="history-action-buttons">' . $carButtonsHtml . '</div>'
                    : '';

                  $carMediaHtml = $carImage
                    ? '<img src="' . htmlspecialchars((string) $carImage, ENT_QUOTES, 'UTF-8') . '" alt="' . ($carDetailHref !== '' ? '' : $carNameEsc) . '">'
                    : '<div style="width:100%;height:150px;background:#555;display:flex;align-items:center;justify-content:center;color:#aaa;border-radius:4px;"><span aria-hidden="true">🚗</span> No Image</div>';
                  if ($carDetailHref !== '') {
                    $carMediaHtml = '<a href="' . $carDetailHref . '" aria-label="Booking Details for ' . $carContextLabel . '" style="text-decoration:none;display:block;">' . $carMediaHtml . '</a>';
                  }
                echo '
                <div class="strip_all_tour_list wow fadeIn" data-wow-delay="0.1s" style="visibility: visible; animation-delay: 0.1s; animation-name: fadeIn; box-shadow:none !important;">
                  <section class="row custom-row">
                    <div class="col-lg-3">
                      <section class="img_list">
                        ' . $carMediaHtml . '
                      </section>
                    </div>
                    <div class="dates col-lg-1">
                      ' . $carDatesHtml . '
                    </div>
                    <div class="col-md-5 tour_list_desc preview-container">
                      <section id="title">
                        <h3><strong>' . $carNameEsc . '</strong></h3>
                        <p class="room_type_callout" style="background-color:' . $carColor . '">' . $carStatus . '</p>
                      </section>
                      <span class="car-mode-badge mode-' . $carMode . '">' . $carModeLabel . '</span>
                      <br>
                      <h6>Guest Name: ' . htmlspecialchars((string) $carGuestName, ENT_QUOTES, 'UTF-8') . '</h6>
                      <h6>Booked On: ' . htmlspecialchars((string) $carPurchasedOn, ENT_QUOTES, 'UTF-8') . '</h6>
                    </div>
                    <div class="col-lg-3" style="display:flex;flex-direction:column;align-items:center;justify-content:center;">
                      <section id="title">
                        <h3><strong>Rp.' . number_format($carPrice, 0, ',', '.') . '</strong></h3>
                      </section>
                      ' . $carActionButtons . '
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
          (function() {
            const tabButtons = Array.from(document.querySelectorAll('.history-tab-btn'));
            const tabPanels = Array.from(document.querySelectorAll('.history-tab-content'));

            function activateTab(targetBtn, moveFocus) {
              const targetTab = targetBtn.getAttribute('data-tab');
              tabButtons.forEach(function(btn) {
                const isSelected = btn === targetBtn;
                btn.classList.toggle('active', isSelected);
                btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                btn.setAttribute('tabindex', isSelected ? '0' : '-1');
              });

              tabPanels.forEach(function(panel) {
                const isMatch = panel.id === 'tab-' + targetTab;
                panel.classList.toggle('active', isMatch);
                panel.hidden = !isMatch;
              });

              if (moveFocus) {
                targetBtn.focus();
              }
            }

            tabButtons.forEach(function(btn, index) {
              btn.addEventListener('click', function() {
                activateTab(btn, false);
              });

              btn.addEventListener('keydown', function(e) {
                let nextIndex = null;
                if (e.key === 'ArrowRight') {
                  nextIndex = (index + 1) % tabButtons.length;
                } else if (e.key === 'ArrowLeft') {
                  nextIndex = (index - 1 + tabButtons.length) % tabButtons.length;
                } else if (e.key === 'Home') {
                  nextIndex = 0;
                } else if (e.key === 'End') {
                  nextIndex = tabButtons.length - 1;
                }
                if (nextIndex !== null) {
                  e.preventDefault();
                  activateTab(tabButtons[nextIndex], true);
                }
              });
            });
          })();
        </script>

        <?php } ?>
      </div>
    </div>
  </div>
</main>

