<?php
// EXPERIMENTAL TOGGLE: Set to false to revert back to normal Google Maps autocomplete search for all locations.
$experimental_lock_locations = true;
$locked_locations_list = [
  [
    'name' => 'I Gusti Ngurah Rai International Airport',
    'lat'  => '-8.748169',
    'lng'  => '115.167172'
  ],
  [
    'name' => 'Anagata Tanjung Benoa Bali',
    'lat'  => '-8.761895',
    'lng'  => '115.221664'
  ],
  [
    'name' => 'Eazy Carwash',
    'lat'  => '-8.670458',
    'lng'  => '115.170425'
  ]
];

$modeLabels = [1 => 'Rent with Driver', 2 => 'Rent without Driver', 3 => 'Airport Transfer'];
$modeLabel = $modeLabels[$mode] ?? 'Rent with Driver';
$modeBadgeColor = ($mode == 1) ? '#1a47c7' : (($mode == 2) ? '#e67e22' : '#17a2b8');
$car_info = $selected['car_info'];
$price_data = $selected['price_data'];
$search_params = $selected['search_params'];
?>

<!-- Back Button Navigation -->
<nav class="car-booking-topbar" aria-label="Booking navigation">
  <div class="container">
    <a href="<?= base_url('car_rental/display_price/' . ($selected['id_car'] ?? '') . '?' . http_build_query(array_merge($search_params, ['mode' => $mode]))) ?>"
      class="car-back-btn" aria-label="Go back to car details">
      <span aria-hidden="true">←</span> Back to Car Details
    </a>
  </div>
</nav>

<!-- Step Progress Bar -->
<div class="step-progress-bar" role="navigation" aria-label="Booking progress">
  <div class="step-progress-inner">
    <div class="step-item active" aria-current="step">
      <div class="step-circle active" aria-label="Step 1">1</div>
      <span class="step-label active">Your Information</span>
    </div>
    <div class="step-connector" aria-hidden="true"></div>
    <div class="step-item">
      <div class="step-circle" aria-label="Step 2">2</div>
      <span class="step-label">Review</span>
    </div>
    <div class="step-connector" aria-hidden="true"></div>
    <div class="step-item">
      <div class="step-circle" aria-label="Step 3">3</div>
      <span class="step-label">Payment</span>
    </div>
  </div>
</div>
<div class="step-divider"></div>

<main>
  <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    <form method="POST" action="<?= base_url('car_rental/booking_step1') ?>" id="step1Form">
      <div class="row">
        <!-- Left Column: Form -->
        <div class="col-lg-7">

          <!-- Contact Details -->
          <div class="booking-section">
            <h3 class="booking-section-title">Contact Details</h3>
            <div class="booking-section-body">
              <div class="booking-field" style="margin-bottom: 20px; padding-bottom: 15px; border-bottom: 1px dashed #eee;">
                <label style="display: block; margin-bottom: 10px; cursor: pointer; font-weight: 600; color: #1a1a2e;">
                  <input type="radio" id="selfbook_car" name="bookfor" value="1" checked style="margin-right: 8px;">
                  <span>I'm booking for myself</span>
                </label>
                <label style="display: block; cursor: pointer; font-weight: 600; color: #1a1a2e;">
                  <input type="radio" id="otherbook_car" name="bookfor" value="2" style="margin-right: 8px;">
                  <span>I'm booking for another person</span>
                </label>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <div class="booking-field">
                    <label>Title<span style="color: red;">*</span></label>
                    <select class="booking-input" name="title" required>
                      <option value="Mr">Mr.</option>
                      <option value="Mrs">Mrs.</option>
                      <option value="Ms">Ms.</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-9">
                  <div class="booking-field">
                    <label for="customer_name_guest">Fullname<span style="color: red;">*</span></label>
                    <input type="text" id="customer_name_guest" class="booking-input" name="customer_name_guest" value="<?= htmlspecialchars($this->session->userdata('customer_name') ?? '') ?>" required>
                  </div>
                </div>
              </div>
              <div class="booking-field">
                <label for="id_ktp_guest">ID Card / KTP / Passport<span style="color: red;">*</span></label>
                <input type="text" id="id_ktp_guest" class="booking-input" name="id_ktp_guest" value="<?= htmlspecialchars($this->session->userdata('ktp') ?? '') ?>" placeholder="Enter ID Card / KTP / Passport number" autocomplete="off" required>
              </div>
              <div class="booking-field">
                <label for="email_guest">Email<span style="color: red;">*</span></label>
                <input type="email" id="email_guest" class="booking-input" name="email_guest" value="<?= htmlspecialchars($this->session->userdata('email') ?? '') ?>" required>
              </div>
              <div class="row">
                <div class="col-md-3">
                  <div class="booking-field">
                    <label>Code</label>
                    <select class="booking-input" name="country_code">
                      <option value="+62">+62</option>
                      <option value="+1">+1</option>
                      <option value="+44">+44</option>
                      <option value="+61">+61</option>
                      <option value="+65">+65</option>
                      <option value="+60">+60</option>
                      <option value="+81">+81</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-9">
                  <div class="booking-field">
                    <label>Mobile number<span style="color: red;">*</span></label>
                    <input type="text" class="booking-input" name="phone_guest" value="<?= $this->session->userdata('phone_number') ?? '' ?>" required>
                  </div>
                </div>
              </div>
              <p class="booking-field-hint">e.g. +6281234567B, for Country Code (+62) and Mobile No. 0812345678</p>
            </div>
          </div>

          <!-- Rent Details -->
          <h3 class="booking-section-title" style="margin-top: 30px;">Rent Details</h3>

          <div class="booking-section">
            <div class="booking-section-body">
              <?php if ($mode == 3): ?>
                <!-- Airport Transfer: From / To -->
                <input type="hidden" name="from" id="step1_from_hidden" value="<?= htmlspecialchars($search_params['from'] ?? $search_params['pickup_name'] ?? '') ?>">
                <input type="hidden" name="to" id="step1_to_hidden" value="<?= htmlspecialchars($search_params['to'] ?? $search_params['pickup_detail'] ?? '') ?>">
                <div class="booking-field">
                  <label><strong>From (Pick-up Location)</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <?php if ($experimental_lock_locations): ?>
                      <select class="booking-input with-icon experimental-location-select" name="pickup_name" data-target-lat="pickup_lat" data-target-lng="pickup_long" required>
                        <option value="">Select location</option>
                        <?php foreach ($locked_locations_list as $loc): ?>
                          <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($search_params['from'] ?? $search_params['pickup_name'] ?? '') == $loc['name']) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    <?php else: ?>
                      <select class="booking-input with-icon" name="pickup_name" required>
                        <option value="<?= $search_params['from'] ?? $search_params['pickup_name'] ?? '' ?>"><?= $search_params['from'] ?? $search_params['pickup_name'] ?? 'Select location' ?></option>
                      </select>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="booking-field" style="margin-top: 10px;">
                  <label>Pick-up Location Details / Notes</label>
                  <input type="text" class="booking-input" name="pickup_location_notes" placeholder="e.g. Specific lobby, terminal, or landmark details">
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="booking-field">
                      <label>Date</label>
                      <input type="text" class="booking-input" name="pickup_date" value="<?= $search_params['date_start'] ?>" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="booking-field">
                      <label>Time</label>
                      <select class="booking-input" name="pickup_time" required>
                        <?php
                        $selected_pickup_time = $search_params['time'] ?? '10:00';
                        for ($h = 0; $h < 24; $h++) {
                          for ($m = 0; $m < 60; $m += 30) {
                            $time_str = sprintf("%02d:%02d", $h, $m);
                            $selected = ($time_str == $selected_pickup_time) ? 'selected' : '';
                            echo "<option value=\"$time_str\" $selected>$time_str</option>";
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                <p class="booking-field-hint" style="color: red;">**location's notes (optional)</p>
                <hr>
                <div class="booking-field">
                  <label><strong>To (Drop-off Location)</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <?php if ($experimental_lock_locations): ?>
                      <select class="booking-input with-icon experimental-location-select" name="dropoff_name" data-target-lat="dropoff_lat" data-target-lng="dropoff_long" required>
                        <option value="">Select location</option>
                        <?php foreach ($locked_locations_list as $loc): ?>
                          <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($search_params['to'] ?? $search_params['pickup_detail'] ?? '') == $loc['name']) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                        <?php endforeach; ?>
                      </select>
                    <?php else: ?>
                      <input type="text" class="booking-input with-icon" name="dropoff_name" placeholder="Destination address" value="<?= htmlspecialchars($search_params['to'] ?? $search_params['pickup_detail'] ?? '') ?>" required>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="booking-field" style="margin-top: 10px;">
                  <label>Drop-off Location Details / Notes</label>
                  <input type="text" class="booking-input" name="dropoff_location_notes" placeholder="e.g. Specific address, hotel lobby, or villa name">
                </div>
                <p class="booking-field-hint" style="color: red;">**location's notes (optional)</p>
                <hr>
                <div class="booking-field">
                  <label><strong>Flight Details</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">✈️</span>
                    <input type="text" class="booking-input with-icon" name="flight_details" placeholder="e.g. Flight GA-402 arriving at 14:30" required>
                  </div>
                </div>
                <p class="booking-field-hint" style="color: red;">**flight number and arrival/departure schedule</p>

              <?php else: ?>
                <!-- With/Without Driver: Pick-up & Drop-off -->
                <div class="booking-field">
                  <div class="row align-items-end">
                    <div class="col-md-8">
                      <label><strong>Pick-up Location</strong></label>
                      <div class="booking-field-icon-wrap">
                        <span class="booking-field-icon">📍</span>
                        <?php if ($experimental_lock_locations): ?>
                          <select class="booking-input with-icon experimental-location-select" name="pickup_name" data-target-lat="pickup_lat" data-target-lng="pickup_long" required>
                            <option value="">Select location</option>
                            <?php foreach ($locked_locations_list as $loc): ?>
                              <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($search_params['pickup_name'] ?? '') == $loc['name']) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                            <?php endforeach; ?>
                          </select>
                        <?php else: ?>
                          <select class="booking-input with-icon" name="pickup_name" required>
                            <option value="<?= $search_params['pickup_name'] ?? '' ?>"><?= $search_params['pickup_name'] ?? 'Select location' ?></option>
                            <option value="Ubud Monkey Forest">Ubud Monkey Forest</option>
                            <option value="Seminyak Beach">Seminyak Beach</option>
                            <option value="Kuta Beach">Kuta Beach</option>
                            <option value="Ngurah Rai Airport">Ngurah Rai Airport</option>
                          </select>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <label><strong>Time</strong></label>
                      <select class="booking-input" name="pickup_time" required>
                        <?php
                        $selected_pickup_time = $search_params['time'] ?? '10:00';
                        for ($h = 0; $h < 24; $h++) {
                          for ($m = 0; $m < 60; $m += 30) {
                            $time_str = sprintf("%02d:%02d", $h, $m);
                            $selected = ($time_str == $selected_pickup_time) ? 'selected' : '';
                            echo "<option value=\"$time_str\" $selected>$time_str</option>";
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="booking-field" style="margin-top: 10px;">
                  <label>Pick-up Location Details / Notes</label>
                  <input type="text" class="booking-input" name="pickup_location_notes" placeholder="e.g. Specific lobby, hotel name, or landmark details">
                </div>
                <p class="booking-field-hint" style="color: red;">**location's notes (optional)</p>

                <hr>

                <div class="booking-field">
                  <div class="row align-items-end">
                    <div class="col-md-8">
                      <label><strong>Drop-off Location</strong></label>
                      <div class="booking-field-icon-wrap">
                        <span class="booking-field-icon">📍</span>
                        <?php if ($experimental_lock_locations): ?>
                          <select class="booking-input with-icon experimental-location-select" name="dropoff_name" data-target-lat="dropoff_lat" data-target-lng="dropoff_long" required>
                            <option value="">Select location</option>
                            <?php foreach ($locked_locations_list as $loc): ?>
                              <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>"><?= htmlspecialchars($loc['name']) ?></option>
                            <?php endforeach; ?>
                          </select>
                        <?php else: ?>
                          <select class="booking-input with-icon" name="dropoff_name" required>
                            <option value="<?= $search_params['pickup_name'] ?? '' ?>"><?= $search_params['pickup_name'] ?? 'Select location' ?></option>
                            <option value="Springhill Villas & Resort">Springhill Villas & Resort</option>
                            <option value="Ubud Monkey Forest">Ubud Monkey Forest</option>
                            <option value="Ngurah Rai Airport">Ngurah Rai Airport</option>
                          </select>
                        <?php endif; ?>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <label><strong>Time</strong></label>
                      <select class="booking-input" name="dropoff_time" required>
                        <?php
                        $selected_dropoff_time = '10:00';
                        for ($h = 0; $h < 24; $h++) {
                          for ($m = 0; $m < 60; $m += 30) {
                            $time_str = sprintf("%02d:%02d", $h, $m);
                            $selected = ($time_str == $selected_dropoff_time) ? 'selected' : '';
                            echo "<option value=\"$time_str\" $selected>$time_str</option>";
                          }
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="booking-field" style="margin-top: 10px;">
                  <label>Drop-off Location Details / Notes</label>
                  <input type="text" class="booking-input" name="dropoff_location_notes" placeholder="e.g. Specific address, hotel lobby, or villa name">
                </div>
                <p class="booking-field-hint" style="color: red;">**location's notes (optional)</p>

                <hr>

                <div class="booking-field">
                  <label><strong>Zone Location</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <select class="booking-input with-icon" disabled style="background-color: #e9ecef; cursor: not-allowed; color: #495057; font-weight: 600;">
                      <option value="Zone 0" selected>Zone 0</option>
                    </select>
                    <input type="hidden" name="zone" value="Zone 0">
                  </div>
                </div>
              <?php endif; ?>

              <!-- Hidden fields for coordinates -->
              <input type="hidden" id="step1_date_start" value="<?= htmlspecialchars($search_params['date_start'] ?? date('Y-m-d')) ?>">
              <input type="hidden" name="pickup_lat" value="<?= (isset($search_params['pickup_lat']) && $search_params['pickup_lat'] !== '') ? htmlspecialchars($search_params['pickup_lat']) : 0 ?>">
              <input type="hidden" name="pickup_long" value="<?= (isset($search_params['pickup_long']) && $search_params['pickup_long'] !== '') ? htmlspecialchars($search_params['pickup_long']) : 0 ?>">
              <input type="hidden" name="pickup_detail" value="<?= htmlspecialchars($search_params['pickup_detail'] ?? '') ?>">
              <input type="hidden" name="dropoff_lat" value="<?= (isset($search_params['pickup_lat']) && $search_params['pickup_lat'] !== '') ? htmlspecialchars($search_params['pickup_lat']) : 0 ?>">
              <input type="hidden" name="dropoff_long" value="<?= (isset($search_params['pickup_long']) && $search_params['pickup_long'] !== '') ? htmlspecialchars($search_params['pickup_long']) : 0 ?>">

            </div>
          </div>

          <!-- Special Request -->
          <div class="booking-section" style="margin-top: 30px;">
            <h3 class="booking-section-title">Car Rental Special Request <span style="color: #999; font-weight: 400;">(optional)</span></h3>
            <div class="booking-section-body">
              <div class="booking-field">
                <textarea class="booking-input" name="notes" placeholder="Odd or even license plates, car charger, baby car seat, etc." style="height: 80px; resize: vertical;"></textarea>
              </div>
              <p class="booking-field-hint"><em>NOTE: Special requests are subject to the availability of the rental provider.</em></p>
            </div>
          </div>

          <!-- Rent Policy -->
          <div class="booking-accordion" onclick="toggleAccordion('rentPolicy')">
            <span>Rental Policy</span>
            <span class="booking-accordion-icon" id="rentPolicyIcon">▾</span>
          </div>
          <div id="rentPolicy" class="booking-accordion-body" style="display: none;">
            <?php if ($mode == 1): ?>
              <ul>
                <li>Rental duration per day is <strong>12 hours</strong></li>
                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                <li>If overtime exceeds 10 hours, a full day's charge applies</li>
                <li>Driver accommodation costs <strong>Rp 150,000 per night</strong> (if vehicle and driver are used past 23:59 WITA)</li>
                <li>Additional pick-up and drop-off fee (outside Zone 0):
                  <ul style="margin-top: 6px; margin-bottom: 6px; padding-left: 20px; list-style-type: disc;">
                    <li>Zone 1: Rp 100.000</li>
                    <li>Zone 2: Rp 150.000</li>
                    <li>Zone 3: Rp 200.000</li>
                    <li>Zone 4: Rp 250.000</li>
                    <li>Zone 5: Rp 350.000</li>
                  </ul>
                </li>
              </ul>
            <?php elseif ($mode == 2): ?>
              <ul>
                <li>Rental duration per day is <strong>24 hours</strong></li>
                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                <li>If overtime exceeds 10 hours, a full day's charge applies</li>
                <li>The vehicle must be returned with the same fuel level as provided at pickup. Refueling charges may apply if the fuel level is lower upon return.</li>
              </ul>
            <?php else: ?>
              <ul>
                <li>Airport transfer service with driver</li>
                <li>One-way transfer only</li>
              </ul>
            <?php endif; ?>
          </div>

          <!-- Cancellation Policy -->
          <div class="booking-accordion" onclick="toggleAccordion('cancelPolicy')">
            <span>Cancellation Policy</span>
            <span class="booking-accordion-icon" id="cancelPolicyIcon">▾</span>
          </div>
          <div id="cancelPolicy" class="booking-accordion-body" style="display: none;">
            <ul>
              <li>Cancellations submitted <strong>more than 48 hours</strong> before pick-up: <strong>100% refund</strong></li>
              <li>Cancellations submitted <strong>within 48 to 24 hours</strong> before pick-up: <strong>75% refund</strong></li>
              <li>Cancellations submitted <strong>within 24 to 6 hours</strong> before pick-up: <strong>50% refund</strong></li>
              <li>Cancellations submitted <strong>less than 6 hours</strong> before pick-up: <strong>no refund</strong></li>
              <li>No refunds during high season dates (H-7 to H+7 of Christmas, New Year, and Eid holidays)</li>
            </ul>
          </div>

          <!-- Continue Button -->
          <div style="text-align: center; margin-top: 30px;">
            <button type="submit" class="car-continue-btn">Continue</button>
          </div>

        </div>

        <!-- Right Column: Car & Price Summary -->
        <aside class="col-lg-5">
          <div class="booking-summary-card">
            <div class="booking-summary-image">
              <?php
              $cardThumb = '';
              if (isset($car_info->photo) && is_array($car_info->photo)) {
                foreach ($car_info->photo as $img) {
                  if (preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $img)) {
                    $cardThumb = $car_info->car_name === "Daihatsu Ayla" ? "https://admin.eazyproperty.co.id/images/car/8/AYLA.jpg" : $img;
                    break;
                  }
                }
                if (!$cardThumb && !empty($car_info->photo)) {
                  $cardThumb = $car_info->photo[0];
                }
              }
              if (!$cardThumb) {
                $cardThumb = $car_info->image ?? base_url('asset/img/villa.webp');
              }
              ?>
              <img src="<?= $cardThumb ?>" alt="<?= $car_info->car_name ?>">
            </div>
            <h4 class="booking-summary-name"><?= $car_info->car_name ?></h4>
            <p class="booking-summary-mode" style="color: <?= $modeBadgeColor ?>;"><?= $modeLabel ?></p>

            <div class="booking-summary-dates">
              <div class="booking-summary-date-row">
                <span>Start Date</span>
                <span><?= date('d M Y', strtotime($search_params['date_start'])) ?></span>
              </div>
              <div class="booking-summary-date-row">
                <span>End Date</span>
                <span><?= date('d M Y', strtotime($search_params['date_end'])) ?></span>
              </div>
            </div>

            <?php
            $rentalPrice = (float) ($price_data->price ?? ($car_info->price ?? 0));
            $basePrice = isset($price_data->base_price)
              ? (float) $price_data->base_price
              : (isset($car_info->base_price) ? (float) $car_info->base_price * ($price_data->night ?? 1) : 0);
            $serviceCharge = (float) ($price_data->service_charge ?? 0);
            $driverPrice = (float) ($price_data->driver_price ?? 0);
            $grandTotal = isset($price_data->total)
              ? (float) $price_data->total
              : ($rentalPrice + $driverPrice + $serviceCharge);
            ?>
            <div class="booking-summary-price-section">
              <h5 class="booking-summary-price-title">Detail Price</h5>
              <div class="booking-summary-price-row">
                <span><?= $price_data->night ?? 1 ?> days x 1 unit</span>
                <span>
                  <?php if ($basePrice > $rentalPrice && $this->session->userdata('token') != ""): ?>
                <span style="text-decoration: line-through; color: #777; font-size: 0.9em; margin-right: 5px;">Rp <?= number_format($basePrice, 0, ',', '.') ?></span><br>
              <?php endif; ?>
                Rp <?= number_format($rentalPrice, 0, ',', '.') ?>
                </span>
              </div>
            </div>

            <div class="booking-summary-price-section">
              <h5 class="booking-summary-price-title">Detail Price</h5>
              <?php if ($mode == 1 || $mode == 3): ?>
                <div class="booking-summary-price-row">
                  <span>Driver and Fuel</span>
                  <span>Included</span>
                </div>
              <?php elseif ($driverPrice > 0): ?>
                <div class="booking-summary-price-row">
                  <span>Driver and Fuel</span>
                  <span>Rp. <?= number_format($driverPrice, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <div class="booking-summary-price-row">
                <span>Taxes</span>
                <span>Included</span>
              </div>
              <div class="booking-summary-price-row">
                <span>Service Fee</span>
                <span>Rp. <?= number_format($serviceCharge, 0, ',', '.') ?></span>
              </div>
            </div>

            <div class="booking-summary-total">
              <span>Grand Total</span>
              <span class="booking-summary-total-price">Rp. <?= number_format($grandTotal, 0, ',', '.') ?></span>
            </div>
          </div>
        </aside>

      </div>
    </form>
  </div>
</main>

<style>
  /* ===== Step 1: Booking Form Sections (page-specific) ===== */
  .booking-section {
    margin-bottom: 20px;
  }

  .booking-section-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 16px;
  }

  .booking-section-body {
    background: #f9fafb;
    border-radius: 10px;
    padding: 20px;
    border: 1px solid #eee;
  }

  .booking-field {
    margin-bottom: 14px;
  }

  .booking-field label {
    display: block;
    font-size: 13px;
    color: #555;
    margin-bottom: 5px;
    font-weight: 500;
  }

  .booking-input {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 14px;
    color: #222;
    background: #fff;
    transition: border-color 0.2s;
    -webkit-appearance: none;
    appearance: none;
  }

  .booking-input:focus {
    border-color: #1a47c7;
    outline: none;
    box-shadow: 0 0 0 2px rgba(26, 71, 199, 0.1);
  }

  select.booking-input {
    -webkit-appearance: auto;
    appearance: auto;
  }

  .booking-field-hint {
    font-size: 12px;
    color: #999;
    margin-top: 4px;
  }

  .booking-field-icon-wrap {
    position: relative;
  }

  .booking-field-icon {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 16px;
    font-style: normal;
  }

  .booking-input.with-icon {
    padding-left: 34px;
  }

  /* ===== Accordion (page-specific) ===== */
  .booking-accordion {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 20px;
    background: #f9fafb;
    border: 1px solid #eee;
    border-radius: 8px;
    cursor: pointer;
    margin-bottom: 8px;
    font-size: 15px;
    font-weight: 600;
    color: #333;
    transition: background 0.2s;
  }

  .booking-accordion:hover {
    background: #f0f2f5;
  }

  .booking-accordion-icon {
    font-size: 16px;
    color: #999;
  }

  .booking-accordion-body {
    padding: 12px 20px 16px;
    background: #fff;
    border: 1px solid #eee;
    border-top: none;
    border-radius: 0 0 8px 8px;
    margin-bottom: 8px;
    margin-top: -9px;
  }

  .booking-accordion-body ul {
    padding-left: 20px;
    margin: 0;
  }

  .booking-accordion-body li {
    padding: 4px 0;
    font-size: 13px;
    color: #555;
  }

  /* Map preview */
  .step1-map-preview {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    background: #f0f0f0;
  }
</style>

<script>
  // WCAG-accessible accordion toggle
  function toggleAccordion(id) {
    var el = document.getElementById(id);
    var icon = document.getElementById(id + 'Icon');
    var trigger = el.previousElementSibling;
    if (el.style.display === 'none') {
      el.style.display = 'block';
      icon.textContent = '▴';
      if (trigger) trigger.setAttribute('aria-expanded', 'true');
    } else {
      el.style.display = 'none';
      icon.textContent = '▾';
      if (trigger) trigger.setAttribute('aria-expanded', 'false');
    }
  }

  // Make accordions keyboard accessible
  document.querySelectorAll('.booking-accordion').forEach(function(acc) {
    acc.setAttribute('tabindex', '0');
    acc.setAttribute('role', 'button');
    acc.setAttribute('aria-expanded', 'false');
    acc.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        this.click();
      }
    });
  });
</script>

<!-- Google Maps Places Autocomplete for Step 1 -->
<script>
  window.EXPERIMENTAL_LOCK_LOCATIONS = <?= $experimental_lock_locations ? 'true' : 'false' ?>;

  function initStep1Maps() {
    if (window.EXPERIMENTAL_LOCK_LOCATIONS) {
      return; // Skip replacing selects with Google Maps Autocomplete inputs when locations are locked
    }
    var autocompleteOptions = {
      types: ['establishment', 'geocode'],
      componentRestrictions: {
        country: 'id'
      },
      fields: ['formatted_address', 'geometry', 'name']
    };

    // Pick-up Location
    var pickupSelect = document.querySelector('[name="pickup_name"]');
    if (pickupSelect && pickupSelect.tagName === 'SELECT') {
      // Convert select to text input for autocomplete
      var textInput = document.createElement('input');
      textInput.type = 'text';
      textInput.name = pickupSelect.name;
      textInput.id = 'step1_pickup_input';
      textInput.className = pickupSelect.className;
      textInput.placeholder = 'Search location...';
      textInput.value = pickupSelect.value;
      textInput.required = pickupSelect.required;
      textInput.setAttribute('autocomplete', 'off');
      pickupSelect.parentNode.replaceChild(textInput, pickupSelect);

      var pickupAC = new google.maps.places.Autocomplete(textInput, autocompleteOptions);
      pickupAC.addListener('place_changed', function() {
        var place = pickupAC.getPlace();
        if (place.geometry) {
          document.querySelector('[name="pickup_lat"]').value = place.geometry.location.lat();
          document.querySelector('[name="pickup_long"]').value = place.geometry.location.lng();
        }
      });
    }

    // Drop-off Location
    var dropoffSelect = document.querySelector('[name="dropoff_name"]');
    if (dropoffSelect && dropoffSelect.tagName === 'SELECT') {
      var textInput2 = document.createElement('input');
      textInput2.type = 'text';
      textInput2.name = dropoffSelect.name;
      textInput2.id = 'step1_dropoff_input';
      textInput2.className = dropoffSelect.className;
      textInput2.placeholder = 'Search location...';
      textInput2.value = dropoffSelect.value;
      textInput2.required = dropoffSelect.required;
      textInput2.setAttribute('autocomplete', 'off');
      dropoffSelect.parentNode.replaceChild(textInput2, dropoffSelect);

      var dropoffAC = new google.maps.places.Autocomplete(textInput2, autocompleteOptions);
      dropoffAC.addListener('place_changed', function() {
        var place = dropoffAC.getPlace();
        if (place.geometry) {
          document.querySelector('[name="dropoff_lat"]').value = place.geometry.location.lat();
          document.querySelector('[name="dropoff_long"]').value = place.geometry.location.lng();
        }
      });
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    if (window.EXPERIMENTAL_LOCK_LOCATIONS) {
      document.querySelectorAll('.experimental-location-select').forEach(function(sel) {
        function updateCoords() {
          var opt = sel.options[sel.selectedIndex];
          if (opt && opt.getAttribute('data-lat') && opt.getAttribute('data-lng')) {
            var latField = document.querySelector('[name="' + sel.getAttribute('data-target-lat') + '"]');
            var lngField = document.querySelector('[name="' + sel.getAttribute('data-target-lng') + '"]');
            if (latField) latField.value = opt.getAttribute('data-lat');
            if (lngField) lngField.value = opt.getAttribute('data-lng');
          }
        }
        sel.addEventListener('change', updateCoords);
        if (sel.value) updateCoords();
      });
    }

    var selfBook = document.getElementById('selfbook_car');
    var otherBook = document.getElementById('otherbook_car');
    var nameInput = document.querySelector('input[name="customer_name_guest"]');
    var ktpInput = document.querySelector('input[name="id_ktp_guest"]');
    var emailInput = document.querySelector('input[name="email_guest"]');
    var phoneInput = document.querySelector('input[name="phone_guest"]');
    var defaultName = <?= json_encode($this->session->userdata('customer_name') ?? '') ?>;
    var defaultKtp = <?= json_encode($this->session->userdata('ktp') ?? '') ?>;
    var defaultEmail = <?= json_encode($this->session->userdata('email') ?? '') ?>;
    var defaultPhone = <?= json_encode($this->session->userdata('phone_number') ?? '') ?>;
    if (selfBook && otherBook) {
      selfBook.addEventListener('change', function() {
        if (this.checked && nameInput) {
          nameInput.value = defaultName;
          if (ktpInput) ktpInput.value = defaultKtp;
          emailInput.value = defaultEmail;
          phoneInput.value = defaultPhone;
        }
      });
      otherBook.addEventListener('change', function() {
        if (this.checked && nameInput) {
          nameInput.value = '';
          if (ktpInput) ktpInput.value = '';
          emailInput.value = '';
          phoneInput.value = '';
          nameInput.focus();
        }
      });
    }

    // 24-hour validation for step 1
    function checkStep1TooClose() {
      var timeEl = document.querySelector('select[name="pickup_time"]');
      var dateEl = document.querySelector('input[name="pickup_date"]') || document.getElementById('step1_date_start');
      if (!timeEl || !dateEl) return false;
      var dateStr = dateEl.value;
      var timeStr = timeEl.value;
      if (!dateStr || !timeStr) return false;
      var parts = dateStr.split('-');
      var tParts = timeStr.split(':');
      if (parts.length !== 3 || tParts.length !== 2) return false;
      var pickupDate = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10), parseInt(tParts[0], 10), parseInt(tParts[1], 10), 0);
      var now = new Date();
      return ((pickupDate.getTime() - now.getTime()) < 24 * 60 * 60 * 1000);
    }

    var step1Form = document.getElementById('step1Form');
    if (step1Form) {
      step1Form.addEventListener('submit', function(e) {
        if (checkStep1TooClose()) {
          e.preventDefault();
          var dlg = document.getElementById('pickupCloseDialog');
          if (dlg) {
            dlg.style.display = 'flex';
            var modBtn = document.getElementById('modifySearchBtn');
            if (modBtn) modBtn.focus();
          }
          return false;
        }
        var modeVal = <?= json_encode((int)$mode) ?>;
        if (modeVal === 3) {
          var pickupEl = step1Form.querySelector('[name="pickup_name"]');
          var dropoffEl = step1Form.querySelector('[name="dropoff_name"]');
          var fromHidden = step1Form.querySelector('#step1_from_hidden');
          var toHidden = step1Form.querySelector('#step1_to_hidden');
          if (pickupEl && fromHidden) fromHidden.value = pickupEl.value;
          if (dropoffEl && toHidden) toHidden.value = dropoffEl.value;
        }
      });
    }

    var pickupTimeSelect = document.querySelector('select[name="pickup_time"]');
    if (pickupTimeSelect) {
      pickupTimeSelect.addEventListener('change', function() {
        if (checkStep1TooClose()) {
          var dlg = document.getElementById('pickupCloseDialog');
          if (dlg) {
            dlg.style.display = 'flex';
            var modBtn = document.getElementById('modifySearchBtn');
            if (modBtn) modBtn.focus();
          }
        }
      });
    }

    var modBtn = document.getElementById('modifySearchBtn');
    if (modBtn) {
      modBtn.addEventListener('click', function() {
        var dlg = document.getElementById('pickupCloseDialog');
        if (dlg) dlg.style.display = 'none';
        if (pickupTimeSelect) pickupTimeSelect.focus();
      });
    }
  });
</script>

<!-- 24-Hour Pickup Dialog Modal -->
<div id="pickupCloseDialog" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; z-index:99999; background:rgba(26, 26, 46, 0.75); backdrop-filter: blur(4px); align-items:center; justify-content:center;" role="dialog" aria-modal="true" aria-labelledby="dialogTitle" aria-describedby="dialogBody">
  <div style="background:#fff; border-radius:16px; max-width:480px; width:90%; padding:30px; box-shadow:0 20px 40px rgba(0,0,0,0.2); text-align:center; position:relative;">
    <div style="width:64px; height:64px; background:#ffeaa7; color:#d63031; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:32px; margin:0 auto 18px;">⚠️</div>
    <h3 id="dialogTitle" style="font-size:20px; font-weight:700; color:#1a1a2e; margin-bottom:12px;">Sorry, Your Pickup Time Is Too Close</h3>
    <p id="dialogBody" style="font-size:15px; color:#555; line-height:1.6; margin-bottom:24px;">To ensure vehicle availability and service preparation, bookings must be made at least 24 hours before pickup. For urgent requests, please contact Eazy Rental Admin.</p>
    <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
      <a href="https://api.whatsapp.com/send?phone=+6281139617176&text=Hello,%20I%20need%20urgent%20assistance%20for%20a%20car%20rental%20booking%20within%2024%20hours" target="_blank" class="car-continue-btn" style="background:#25D366; border:none; color:#fff; text-decoration:none; padding:12px 24px; border-radius:8px; font-weight:600; display:inline-flex; align-items:center; gap:8px;">
        <span>💬</span> Contact Admin
      </a>
      <button type="button" id="modifySearchBtn" class="car-continue-btn" style="background:#1a47c7; border:none; color:#fff; padding:12px 24px; border-radius:8px; font-weight:600; cursor:pointer;">
        Modify Search
      </button>
    </div>
  </div>
</div>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= $google_maps_api_key ?? '' ?>&libraries=places&v=weekly&callback=initStep1Maps" async defer></script>