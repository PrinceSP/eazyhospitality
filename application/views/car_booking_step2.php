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
          <div class="review-field">
            <span class="review-value-name"><?= ($details['title'] ?? '') . ' ' . ($details['customer_name_guest'] ?? '') ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Email*</span>
            <span class="review-value"><?= $details['email_guest'] ?? '' ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Mobile number*</span>
            <span class="review-value"><?= ($details['country_code'] ?? '+62') . ($details['phone_guest'] ?? '') ?></span>
          </div>
        </div>

        <!-- Pick-up Details -->
        <h3 class="review-section-title">Pick-up Details</h3>
        <div class="review-card">
          <div class="review-field">
            <span class="review-label">Pick-up Location</span>
            <span class="review-value"><?= $details['pickup_name'] ?? $search_params['pickup_name'] ?? '-' ?></span>
          </div>
          <div class="review-field">
            <span class="review-label">Pick-up Time</span>
            <span class="review-value"><?= $details['pickup_time'] ?? '10:00' ?></span>
          </div>
        </div>

        <!-- Drop-off Details -->
        <h3 class="review-section-title">Drop-off Details</h3>
        <div class="review-card">
          <div class="review-field">
            <span class="review-label">Drop-off Location</span>
            <span class="review-value"><?= $details['dropoff_name'] ?? '-' ?></span>
          </div>
          <?php if (isset($details['dropoff_time'])): ?>
            <div class="review-field">
              <span class="review-label">Drop-off Time</span>
              <span class="review-value"><?= $details['dropoff_time'] ?? '10:00' ?></span>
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