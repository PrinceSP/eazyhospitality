<?php
$modeLabels = [1 => 'Airport Transfer', 2 => 'Rent with Driver', 3 => 'Rent without Driver'];
$modeLabel = $modeLabels[$mode] ?? 'Rent with Driver';
$modeBadgeColor = ($mode == 1) ? '#17a2b8' : (($mode == 2) ? '#1a47c7' : '#e67e22');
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
              <div class="row">
                <div class="col-md-3">
                  <div class="booking-field">
                    <label>Title*</label>
                    <select class="booking-input" name="title" required>
                      <option value="Mr">Mr.</option>
                      <option value="Mrs">Mrs.</option>
                      <option value="Ms">Ms.</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-9">
                  <div class="booking-field">
                    <label>Fullname*</label>
                    <input type="text" class="booking-input" name="customer_name_guest" value="<?= $this->session->userdata('customer_name') ?? '' ?>" required>
                  </div>
                </div>
              </div>
              <div class="booking-field">
                <label>Email*</label>
                <input type="email" class="booking-input" name="email_guest" value="<?= $this->session->userdata('email') ?? '' ?>" required>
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
                    <label>Mobile number*</label>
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
              <?php if ($mode == 1): ?>
                <!-- Airport Transfer: From / To -->
                <div class="booking-field">
                  <label><strong>Pick-up Location</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <select class="booking-input with-icon" name="pickup_name" required>
                      <option value="<?= $search_params['pickup_name'] ?? '' ?>"><?= $search_params['pickup_name'] ?? 'Select location' ?></option>
                    </select>
                  </div>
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
                          for ($m = 0; $m < 60; $m += 10) {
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
                <p class="booking-field-hint" style="color: #1a47c7;">**location's notes (optional)</p>
                <hr>
                <div class="booking-field">
                  <label><strong>Drop-off Location</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <input type="text" class="booking-input with-icon" name="dropoff_name" placeholder="Destination address" required>
                  </div>
                </div>
                <p class="booking-field-hint" style="color: #1a47c7;">**location's notes (optional)</p>

              <?php else: ?>
                <!-- With/Without Driver: Pick-up & Drop-off -->
                <div class="booking-field">
                  <div class="row align-items-end">
                    <div class="col-md-8">
                      <label><strong>Pick-up Location</strong></label>
                      <div class="booking-field-icon-wrap">
                        <span class="booking-field-icon">📍</span>
                        <select class="booking-input with-icon" name="pickup_name" required>
                          <option value="<?= $search_params['pickup_name'] ?? '' ?>"><?= $search_params['pickup_name'] ?? 'Select location' ?></option>
                          <option value="Ubud Monkey Forest">Ubud Monkey Forest</option>
                          <option value="Seminyak Beach">Seminyak Beach</option>
                          <option value="Kuta Beach">Kuta Beach</option>
                          <option value="Ngurah Rai Airport">Ngurah Rai Airport</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <label><strong>Time</strong></label>
                      <select class="booking-input" name="pickup_time" required>
                        <?php 
                        $selected_pickup_time = $search_params['time'] ?? '10:00';
                        for ($h = 0; $h < 24; $h++) {
                          for ($m = 0; $m < 60; $m += 10) {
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
                <p class="booking-field-hint" style="color: #1a47c7;">**location's notes (optional)</p>

                <hr>

                <div class="booking-field">
                  <div class="row align-items-end">
                    <div class="col-md-8">
                      <label><strong>Drop-off Location</strong></label>
                      <div class="booking-field-icon-wrap">
                        <span class="booking-field-icon">📍</span>
                        <select class="booking-input with-icon" name="dropoff_name" required>
                          <option value="<?= $search_params['pickup_name'] ?? '' ?>"><?= $search_params['pickup_name'] ?? 'Select location' ?></option>
                          <option value="Springhill Villas & Resort">Springhill Villas & Resort</option>
                          <option value="Ubud Monkey Forest">Ubud Monkey Forest</option>
                          <option value="Ngurah Rai Airport">Ngurah Rai Airport</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <label><strong>Time</strong></label>
                      <select class="booking-input" name="dropoff_time" required>
                        <?php 
                        $selected_dropoff_time = '10:00';
                        for ($h = 0; $h < 24; $h++) {
                          for ($m = 0; $m < 60; $m += 10) {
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
                <p class="booking-field-hint" style="color: #1a47c7;">**location's notes (optional)</p>

                <hr>

                <div class="booking-field">
                  <label><strong>Zone Location</strong></label>
                  <div class="booking-field-icon-wrap">
                    <span class="booking-field-icon">📍</span>
                    <select class="booking-input with-icon" name="zone">
                      <option value="zone_1">Zone 1</option>
                      <option value="zone_2">Zone 2</option>
                      <option value="inside_town">Inside Town</option>
                      <option value="outside_town">Outside Town</option>
                    </select>
                  </div>
                </div>
              <?php endif; ?>

              <!-- Hidden fields for coordinates -->
              <input type="hidden" name="pickup_lat" value="<?= $search_params['pickup_lat'] ?? 0 ?>">
              <input type="hidden" name="pickup_long" value="<?= $search_params['pickup_long'] ?? 0 ?>">
              <input type="hidden" name="pickup_detail" value="<?= $search_params['pickup_detail'] ?? '' ?>">
              <input type="hidden" name="dropoff_lat" value="<?= $search_params['pickup_lat'] ?? 0 ?>">
              <input type="hidden" name="dropoff_long" value="<?= $search_params['pickup_long'] ?? 0 ?>">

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
            <?php if ($mode == 2): ?>
              <ul>
                <li>Rental duration per day is <strong>12 hours</strong></li>
                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                <li>If overtime exceeds 6 hours, a full day's charge applies</li>
                <li>Driver accommodation costs <strong>Rp 150,000 per night</strong> (if vehicle and driver are used past 23:59 WITA)</li>
              </ul>
            <?php elseif ($mode == 3): ?>
              <ul>
                <li>Rental duration per day is <strong>24 hours</strong></li>
                <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                <li>If overtime exceeds 6 hours, a full day's charge applies</li>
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
                  $cardThumb = $img;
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

            <div class="booking-summary-price-section">
              <h5 class="booking-summary-price-title">Detail Price</h5>
              <div class="booking-summary-price-row">
                <span><?= $price_data->night ?? 1 ?> days x 1 unit</span>
                <span>Rp. <?= number_format($price_data->price ?? 0, 0, ',', '.') ?></span>
              </div>
            </div>

            <div class="booking-summary-price-section">
              <h5 class="booking-summary-price-title">Detail Price</h5>
              <?php if (isset($price_data->driver_price) && $price_data->driver_price > 0): ?>
                <div class="booking-summary-price-row">
                  <span>Driver Fee</span>
                  <span>Rp. <?= number_format($price_data->driver_price, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <div class="booking-summary-price-row">
                <span>Taxes</span>
                <span>Included</span>
              </div>
              <div class="booking-summary-price-row">
                <span>Service Fee</span>
                <span>Rp. <?= number_format($price_data->service_charge ?? 0, 0, ',', '.') ?></span>
              </div>
            </div>

            <div class="booking-summary-total">
              <span>Total</span>
              <span class="booking-summary-total-price">Rp. <?= number_format($price_data->total ?? 0, 0, ',', '.') ?></span>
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
  function initStep1Maps() {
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
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= $google_maps_api_key ?? '' ?>&libraries=places&v=weekly&callback=initStep1Maps" async defer></script>