<?php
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
    <a href="<?= base_url('car_rental/booking_step1') ?>"
      class="car-back-btn" aria-label="Go back to edit your information">
      <span aria-hidden="true">←</span> Back to Your Information
    </a>
  </div>
</nav>

<!-- Step Progress Bar -->
<div class="step-progress-bar" role="navigation" aria-label="Booking progress">
  <div class="step-progress-inner">
    <div class="step-item">
      <div class="step-circle completed" aria-label="Step 1, completed">✓</div>
      <span class="step-label">Your Information</span>
    </div>
    <div class="step-connector active" aria-hidden="true"></div>
    <div class="step-item active" aria-current="step">
      <div class="step-circle active" aria-label="Step 2">2</div>
      <span class="step-label active">Review</span>
    </div>
    <div class="step-connector" aria-hidden="true"></div>
    <div class="step-item">
      <div class="step-circle" aria-label="Step 3">3</div>
      <span class="step-label">Payment</span>
    </div>
  </div>
</div>
<div class="step-divider-2"></div>

<main>
  <div class="container" style="margin-top: 30px; margin-bottom: 60px;">
    <div class="row">
      <!-- Left Column: Review Summary -->
      <div class="col-lg-7">

        <!-- Contact Details -->
        <h3 class="review-section-title">Contact Details</h3>
        <div class="review-card">
          <?php if (isset($details['bookfor'])): ?>
            <div class="review-field" style="margin-bottom: 8px; border-bottom: 1px dashed #eee; padding-bottom: 8px;">
              <span class="review-label">Booking For</span>
              <span class="review-value" style="font-weight: 600; color: #1a47c7;"><?= ($details['bookfor'] == 2) ? "Another person" : "Myself" ?></span>
            </div>
          <?php endif; ?>
          <div class="review-field">
            <span class="review-value-name"><?= htmlspecialchars(($details['title'] ?? '') . ' ' . ($details['customer_name_guest'] ?? '')) ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">ID Card / KTP / Passport<span style="color: red;">*</span></span>
            <span class="review-value"><?= htmlspecialchars(!empty($details['id_ktp_guest']) ? $details['id_ktp_guest'] : ($this->session->userdata('ktp') ?? '-')) ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Email<span style="color: red;">*</span></span>
            <span class="review-value"><?= htmlspecialchars($details['email_guest'] ?? '') ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Mobile number<span style="color: red;">*</span></span>
            <span class="review-value"><?= ($details['country_code'] ?? '+62') . ($details['phone_guest'] ?? '') ?></span>
          </div>
        </div>

        <!-- Pick-up Details -->
        <h3 class="review-section-title"><?= (($selected['mode'] ?? 1) == 3) ? 'From (Pick-up Details)' : 'Pick-up Details' ?></h3>
        <div class="review-card">
          <div class="review-field">
            <span class="review-label"><?= (($selected['mode'] ?? 1) == 3) ? 'From Location' : 'Pick-up Location' ?></span>
            <span class="review-value"><?= $details['from'] ?? $details['pickup_name'] ?? $search_params['from'] ?? $search_params['pickup_name'] ?? '-' ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Pick-up Time</span>
            <span class="review-value"><?= $details['pickup_time'] ?? '10:00' ?></span>
          </div>
          <?php if (!empty($details['flight_details'])): ?>
            <div class="review-field" style="margin-top: 8px; border-top: 1px dashed #eee; padding-top: 8px;">
              <span class="review-label">Flight Details</span>
              <span class="review-value" style="font-weight: 600; color: #1a1a2e;">✈️ <?= htmlspecialchars($details['flight_details']) ?></span>
            </div>
          <?php endif; ?>
          <?php if (!empty($details['pickup_location_notes'])): ?>
            <div class="review-field" style="margin-top: 6px;">
              <span class="review-label">Pick-up Notes / Details</span>
              <span class="review-value"><?= htmlspecialchars($details['pickup_location_notes']) ?></span>
            </div>
          <?php endif; ?>
        </div>

        <!-- Drop-off Details -->
        <h3 class="review-section-title"><?= (($selected['mode'] ?? 1) == 3) ? 'To (Drop-off Details)' : 'Drop-off Details' ?></h3>
        <div class="review-card">
          <div class="review-field">
            <span class="review-label"><?= (($selected['mode'] ?? 1) == 3) ? 'To Location' : 'Drop-off Location' ?></span>
            <span class="review-value"><?= $details['to'] ?? $details['dropoff_name'] ?? $details['pickup_detail'] ?? $search_params['to'] ?? $search_params['pickup_detail'] ?? '-' ?></span>
          </div>
          <?php if (isset($details['dropoff_time'])): ?>
            <div class="review-field">
              <span class="review-label">Drop-off Time</span>
              <span class="review-value"><?= $details['dropoff_time'] ?? '10:00' ?></span>
            </div>
          <?php endif; ?>
          <?php if (!empty($details['dropoff_location_notes'])): ?>
            <div class="review-field" style="margin-top: 6px;">
              <span class="review-label">Drop-off Notes / Details</span>
              <span class="review-value"><?= htmlspecialchars($details['dropoff_location_notes']) ?></span>
            </div>
          <?php endif; ?>
        </div>

        <!-- Special Request (if provided) -->
        <?php if (!empty($details['notes'])): ?>
          <h3 class="review-section-title">Car Rental Special Request <span style="color: #999; font-weight: 400;">(optional)</span></h3>
          <div class="review-card">
            <p style="margin: 0; color: #333;"><?= htmlspecialchars($details['notes']) ?></p>
            <p style="margin: 8px 0 0; font-size: 12px; color: #777;">Free</p>
          </div>
        <?php endif; ?>

        <!-- Continue to Payment Button -->
        <div style="text-align: center; margin-top: 30px;">
          <a href="<?= base_url('car_rental/car_payment_methods') ?>" class="car-continue-btn" style="display: inline-block; text-decoration: none; color: #fff;">Continue to payment</a>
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
  </div>
</main>

<style>
  /* ===== Step 2: Review Sections (page-specific) ===== */
  body {
    background-color: #f4f6f9;
    font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
  }

  .review-section-title {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a2e;
    margin-top: 24px;
    margin-bottom: 14px;
  }

  .review-card {
    background: #f9fafb;
    border-radius: 10px;
    padding: 20px;
    border: 1px solid #eee;
    margin-bottom: 10px;
  }

  .review-field {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
  }

  .review-field:last-child {
    border-bottom: none;
  }

  .review-value-name {
    font-size: 16px;
    font-weight: 600;
    color: #1a1a2e;
  }

  .review-label {
    display: block;
    font-size: 12px;
    color: #1a47c7;
    font-weight: 500;
    margin-bottom: 2px;
  }

  .review-value {
    display: block;
    font-size: 15px;
    color: #1a1a2e;
    font-weight: 500;
  }
</style>