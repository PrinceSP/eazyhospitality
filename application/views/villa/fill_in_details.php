<?php
$villaName = htmlspecialchars((string) ($villa['name'] ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8');
$villaCover = htmlspecialchars((string) ($villa['cover_image'] ?? base_url('asset/img/villa.webp')), ENT_QUOTES, 'UTF-8');
$unitTitle = htmlspecialchars((string) (($room_data->room_type ?? null) ?: ($villa['name'] ?? 'Anagata Villa Tanah Lot')), ENT_QUOTES, 'UTF-8');

$startDate = (string) ($search_params['start_date'] ?? '');
$endDate = (string) ($search_params['end_date'] ?? '');
$adult = (int) ($search_params['adult'] ?? 4);
$children = (int) ($search_params['children'] ?? 0);
$extraAdults = max(0, $adult - (int) $base_adult_capacity);

$saved = is_array($saved_details ?? null) ? $saved_details : [];
$savedSpecial = is_array($saved['special_requests'] ?? null) ? $saved['special_requests'] : [];
$savedBookFor = ((int) ($saved['bookfor'] ?? 1) === 2) ? 2 : 1;
$savedFreeNight = min((int) $max_free_night, max(0, (int) ($saved['free_night'] ?? 0)));
$savedBreakfast = max(0, (int) ($saved['breakfast'] ?? 0));
$savedExtraBed = max(0, (int) ($saved['extra_bed'] ?? 0));
$savedAvanza = max(0, (int) ($saved['airport_transfer_avanza'] ?? 0));
$savedHiace = max(0, (int) ($saved['airport_transfer_hiace'] ?? 0));
$hasTransfer = ($savedAvanza > 0 || $savedHiace > 0);

$customerName = htmlspecialchars((string) ($this->session->userdata('customer_name') ?: ($profile->customer_name ?? '-')), ENT_QUOTES, 'UTF-8');
$customerIdCard = htmlspecialchars((string) ($this->session->userdata('username') ?: ($profile->id_ktp ?? '-')), ENT_QUOTES, 'UTF-8');
$customerEmail = htmlspecialchars((string) ($this->session->userdata('email') ?: ($profile->email ?? '-')), ENT_QUOTES, 'UTF-8');
$customerPhone = htmlspecialchars((string) (($profile->phone_number_1 ?? null) ?: ($this->session->userdata('phone_number') ?? '-')), ENT_QUOTES, 'UTF-8');

$date1Obj = date_create($startDate);
$date2Obj = date_create($endDate);
$startReadable = $date1Obj ? date_format($date1Obj, 'd F Y') : $startDate;
$endReadable = $date2Obj ? date_format($date2Obj, 'd F Y') : $endDate;
?>

<section class="villa-hero-banner villa-hero-compact" style="background-image: url('<?= $villaCover ?>');">
  <div class="container villa-hero-inner">
    <span class="villa-eyebrow"><i class="bi bi-pencil-square" aria-hidden="true"></i> Step 1 of 3</span>
    <h1 class="villa-hero-title mb-1">Customize Your Villa Stay</h1>
    <p class="villa-hero-subtitle mb-0"><?= $villaName ?> &bull; <?= htmlspecialchars($startReadable, ENT_QUOTES, 'UTF-8') ?> &ndash; <?= htmlspecialchars($endReadable, ENT_QUOTES, 'UTF-8') ?></p>
  </div>
</section>

<!-- Accessible Multi-Step Progress Tracker -->
<nav class="villa-steps-nav" aria-label="Booking progress">
  <div class="container">
    <ol class="villa-steps-list">
      <li class="villa-step-item is-active" aria-current="step">
        <span class="villa-step-num" aria-hidden="true">1</span>
        <span>Guest Details &amp; Add-Ons</span>
      </li>
      <li class="villa-step-sep" aria-hidden="true"></li>
      <li class="villa-step-item">
        <span class="villa-step-num" aria-hidden="true">2</span>
        <span>Review Order</span>
      </li>
      <li class="villa-step-sep" aria-hidden="true"></li>
      <li class="villa-step-item">
        <span class="villa-step-num" aria-hidden="true">3</span>
        <span>Payment</span>
      </li>
    </ol>
  </div>
</nav>

<main id="mainContent" class="villa-main">
  <div class="container">
    <?php if (!empty($flash_error)): ?>
      <div class="villa-callout villa-callout-danger mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
        <div><?= htmlspecialchars((string) $flash_error, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
    <?php endif; ?>

    <form
      id="villaCheckoutForm"
      method="post"
      action="<?= base_url('villa/review') ?>"
      data-price-preview-url="<?= base_url('villa/price_preview') ?>"
      data-start-date="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>"
      data-end-date="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>"
      data-adult="<?= $adult ?>"
      data-villa-validated
    >
      <?= csrf_field() ?>
      <div class="row g-4 align-items-start">
        <!-- Left Column: Forms & Add-Ons -->
        <div class="col-lg-8">
          <!-- 1. Customer & Guest Details -->
          <section class="villa-card villa-accent-card">
            <div class="villa-card-header">
              <h2 class="villa-card-title">Customer &amp; Guest Details</h2>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-6">
                <div class="small text-muted">Member Name</div>
                <div class="fw-semibold"><?= $customerName ?></div>
              </div>
              <div class="col-sm-6">
                <div class="small text-muted">ID Card / Member ID</div>
                <div class="fw-semibold"><?= $customerIdCard ?></div>
              </div>
              <div class="col-sm-6">
                <div class="small text-muted">Email</div>
                <div class="fw-semibold"><?= $customerEmail ?></div>
              </div>
              <div class="col-sm-6">
                <div class="small text-muted">Phone Number</div>
                <div class="fw-semibold"><?= $customerPhone ?></div>
              </div>
            </div>

            <hr class="my-3">

            <fieldset class="villa-fieldset">
              <legend class="villa-legend fs-6 mb-2">Who is this booking for?</legend>
              <div class="d-flex flex-wrap gap-3">
                <label class="villa-radio-option d-inline-flex align-items-center gap-2 cursor-pointer">
                  <input type="radio" id="villaBookSelf" name="bookfor" value="1" <?= $savedBookFor === 1 ? 'checked' : '' ?>>
                  <span>I'm booking for myself</span>
                </label>
                <label class="villa-radio-option d-inline-flex align-items-center gap-2 cursor-pointer">
                  <input type="radio" id="villaBookOther" name="bookfor" value="2" <?= $savedBookFor === 2 ? 'checked' : '' ?>>
                  <span>I'm booking for another person</span>
                </label>
              </div>
            </fieldset>

            <div id="villaOtherGuestPanel" class="mt-3 pt-3 border-top" <?= $savedBookFor === 2 ? '' : 'hidden' ?>>
              <div class="row g-3">
                <div class="col-sm-6">
                  <div class="villa-field mb-0">
                    <label for="villaGuestName">Guest Full Name <span aria-hidden="true">*</span></label>
                    <input
                      type="text"
                      id="villaGuestName"
                      name="customer_name_guest"
                      class="villa-input"
                      autocomplete="name"
                      value="<?= htmlspecialchars((string) ($saved['customer_name_guest'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                      data-other-required="1"
                      data-error="villaGuestNameError"
                    >
                    <div id="villaGuestNameError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Please enter the staying guest's full name.
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="villa-field mb-0">
                    <label for="villaGuestKtp">Guest ID Card / Passport</label>
                    <input
                      type="text"
                      id="villaGuestKtp"
                      name="id_ktp_guest"
                      class="villa-input"
                      autocorrect="off"
                      autocapitalize="none"
                      spellcheck="false"
                      value="<?= htmlspecialchars((string) ($saved['id_ktp_guest'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                    >
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="villa-field mb-0">
                    <label for="villaGuestEmail">Guest Email <span aria-hidden="true">*</span></label>
                    <span id="villaGuestEmailHint" class="villa-hint">Format: guest@example.com</span>
                    <input
                      type="email"
                      id="villaGuestEmail"
                      name="email_guest"
                      class="villa-input"
                      autocomplete="email"
                      autocorrect="off"
                      autocapitalize="none"
                      spellcheck="false"
                      aria-describedby="villaGuestEmailHint"
                      value="<?= htmlspecialchars((string) ($saved['email_guest'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                      data-other-required="1"
                      data-error="villaGuestEmailError"
                    >
                    <div id="villaGuestEmailError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Enter a valid email address (e.g. guest@example.com).
                    </div>
                  </div>
                </div>
                <div class="col-sm-6">
                  <div class="villa-field mb-0">
                    <label for="villaGuestPhone">Guest Phone Number <span aria-hidden="true">*</span></label>
                    <input
                      type="tel"
                      id="villaGuestPhone"
                      name="phone_guest"
                      class="villa-input"
                      autocomplete="tel"
                      inputmode="tel"
                      value="<?= htmlspecialchars((string) ($saved['phone_guest'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                      data-other-required="1"
                      data-error="villaGuestPhoneError"
                    >
                    <div id="villaGuestPhoneError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Please enter a contact phone number for the guest.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- 2. Check-In / Check-Out Times & Special Requests -->
          <section class="villa-card">
            <div class="villa-card-header">
              <div>
                <h2 class="villa-card-title">Arrival Schedule &amp; Special Requests</h2>
                <p class="villa-hint mt-1">All special requests are subject to villa availability upon arrival.</p>
              </div>
            </div>

            <div class="row g-3 mb-4">
              <div class="col-sm-6">
                <div class="villa-field mb-0">
                  <label for="villaCheckinTime">Check-In Time</label>
                  <span id="villaCheckinHint" class="villa-hint">Standard villa check-in from 14:00 WITA</span>
                  <input
                    type="time"
                    id="villaCheckinTime"
                    name="checkin"
                    class="villa-input"
                    aria-describedby="villaCheckinHint"
                    value="<?= htmlspecialchars((string) ($saved['checkin'] ?? '14:00'), ENT_QUOTES, 'UTF-8') ?>"
                    required
                  >
                </div>
              </div>
              <div class="col-sm-6">
                <div class="villa-field mb-0">
                  <label for="villaCheckoutTime">Check-Out Time</label>
                  <span id="villaCheckoutHint" class="villa-hint">Standard villa check-out by 12:00 WITA</span>
                  <input
                    type="time"
                    id="villaCheckoutTime"
                    name="checkout"
                    class="villa-input"
                    aria-describedby="villaCheckoutHint"
                    value="<?= htmlspecialchars((string) ($saved['checkout'] ?? '12:00'), ENT_QUOTES, 'UTF-8') ?>"
                    required
                  >
                </div>
              </div>
            </div>

            <fieldset class="villa-fieldset mb-4">
              <legend class="villa-legend fs-6">Special Requests</legend>
              <div class="villa-check-grid">
                <label class="villa-check-option" for="reqEarlyCheckin">
                  <input type="checkbox" id="reqEarlyCheckin" name="early_checkin" value="1" <?= !empty($savedSpecial['early_checkin']) ? 'checked' : '' ?>>
                  <span>Early Check-In</span>
                </label>
                <label class="villa-check-option" for="reqLateCheckout">
                  <input type="checkbox" id="reqLateCheckout" name="late_checkout" value="1" <?= !empty($savedSpecial['late_checkout']) ? 'checked' : '' ?>>
                  <span>Late Check-Out</span>
                </label>
                <label class="villa-check-option" for="reqHoneymoon">
                  <input type="checkbox" id="reqHoneymoon" name="honeymoon" value="1" <?= !empty($savedSpecial['honeymoon']) ? 'checked' : '' ?>>
                  <span>Honeymoon Setup</span>
                </label>
                <label class="villa-check-option" for="reqBirthday">
                  <input type="checkbox" id="reqBirthday" name="birthday" value="1" <?= !empty($savedSpecial['birthday']) ? 'checked' : '' ?>>
                  <span>Birthday Setup</span>
                </label>
              </div>
            </fieldset>

            <div class="villa-field mb-0">
              <label for="villaNotes">Additional Notes (Optional)</label>
              <span id="villaNotesHint" class="villa-hint">Let our villa host know any celebration details, bedding preferences, or dietary notes.</span>
              <textarea
                id="villaNotes"
                name="notes"
                class="villa-input"
                maxlength="500"
                aria-describedby="villaNotesHint"
                placeholder="e.g., Honeymoon flower decoration on bed"
              ><?= htmlspecialchars((string) ($saved['notes'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
          </section>

          <!-- 3. Membership Benefit (Free Nights) -->
          <?php if ((int) $max_free_night > 0): ?>
            <section class="villa-card">
              <div class="villa-card-header">
                <div>
                  <h2 class="villa-card-title">Membership Benefit — Free Night(s)</h2>
                  <p class="villa-hint mt-1">
                    You have <strong><?= (int) $free_night_remaining ?></strong> remaining free night(s) (up to <?= (int) $max_free_night ?> applicable for this <?= (int) $nights ?>-night stay).
                  </p>
                </div>
              </div>

              <div class="villa-stepper-row">
                <div class="villa-stepper-meta">
                  <label for="villaFreeNightInput" class="villa-stepper-label">Apply Free Night(s)</label>
                  <span class="villa-stepper-sub">Using free night(s) applies an Amenities Charge of Rp <?= number_format((int) $free_night_amenities_rate, 0, ',', '.') ?> / night</span>
                </div>
                <div class="villa-stepper">
                  <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease free nights">&minus;</button>
                  <input
                    type="number"
                    id="villaFreeNightInput"
                    name="free_night"
                    class="villa-stepper-input"
                    min="0"
                    max="<?= (int) $max_free_night ?>"
                    value="<?= $savedFreeNight ?>"
                  >
                  <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase free nights">+</button>
                </div>
              </div>

              <div id="villaFreeNightAmenitiesNotice" class="villa-callout villa-callout-warn mt-3 mb-0" <?= $savedFreeNight > 0 ? '' : 'hidden' ?>>
                <i class="bi bi-info-circle-fill mt-1" aria-hidden="true"></i>
                <span>Amenities charge of <strong>Rp <?= number_format((int) $free_night_amenities_rate, 0, ',', '.') ?> / night</strong> applies when redeeming membership free nights at Anagata Villa.</span>
              </div>
            </section>
          <?php else: ?>
            <input type="hidden" id="villaFreeNightInput" name="free_night" value="0">
          <?php endif; ?>

          <!-- 4. Villa Add-Ons -->
          <section class="villa-card">
            <div class="villa-card-header">
              <div>
                <h2 class="villa-card-title">Optional Villa Add-Ons</h2>
                <p class="villa-hint mt-1">Enhance your stay — pricing updates automatically from our server.</p>
              </div>
            </div>

            <?php
            $savedAddons = [
              'breakfast'               => $savedBreakfast,
              'extra_bed'               => $savedExtraBed,
              'airport_transfer_avanza' => $savedAvanza,
              'airport_transfer_hiace'  => $savedHiace,
            ];
            foreach ($addons_catalog as $addon):
              $addonName = (string) $addon['name'];
              $addonId = 'addon_' . $addonName;
              $addonVal = $savedAddons[$addonName] ?? 0;
            ?>
              <div class="villa-addon-card <?= $addonVal > 0 ? 'has-qty' : '' ?>">
                <div class="villa-addon-left">
                  <span class="villa-addon-icon">
                    <img src="<?= htmlspecialchars((string) $addon['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="" width="28" height="28">
                  </span>
                  <div>
                    <label for="<?= $addonId ?>" class="fw-bold d-block mb-0" style="color: var(--villa-ink);">
                      <?= htmlspecialchars((string) $addon['label'], ENT_QUOTES, 'UTF-8') ?>
                    </label>
                    <small class="text-muted d-block"><?= htmlspecialchars((string) $addon['description'], ENT_QUOTES, 'UTF-8') ?></small>
                    <span class="villa-addon-price">
                      Rp <?= number_format((int) $addon['price'], 0, ',', '.') ?>
                      <span class="fw-normal text-muted small"><?= htmlspecialchars((string) $addon['unit_label'], ENT_QUOTES, 'UTF-8') ?></span>
                    </span>
                  </div>
                </div>
                <div class="villa-stepper">
                  <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease <?= htmlspecialchars((string) $addon['label'], ENT_QUOTES, 'UTF-8') ?>">&minus;</button>
                  <input
                    type="number"
                    id="<?= $addonId ?>"
                    name="<?= htmlspecialchars($addonName, ENT_QUOTES, 'UTF-8') ?>"
                    class="villa-stepper-input"
                    min="0"
                    max="<?= (int) $addon['max'] ?>"
                    value="<?= (int) $addonVal ?>"
                  >
                  <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase <?= htmlspecialchars((string) $addon['label'], ENT_QUOTES, 'UTF-8') ?>">+</button>
                </div>
              </div>
            <?php endforeach; ?>

            <!-- Conditional Airport Transfer Flight & Pickup Details -->
            <div id="villaTransferDetailsPanel" class="mt-4 p-3 rounded-3 border" style="background: var(--villa-sand);" <?= $hasTransfer ? '' : 'hidden' ?>>
              <h3 class="h6 fw-bold mb-1">
                <i class="bi bi-airplane-engines me-2 text-warning" aria-hidden="true"></i>Airport Transfer Flight &amp; Pickup Details
              </h3>
              <p class="villa-hint mb-3">Required so our driver can track your arrival and meet you on time.</p>

              <div class="row g-3">
                <div class="col-md-4">
                  <div class="villa-field mb-0">
                    <label for="villaFlightNumber">Flight Number <span aria-hidden="true">*</span></label>
                    <span id="villaFlightHint" class="villa-hint">e.g., GA-402</span>
                    <input
                      type="text"
                      id="villaFlightNumber"
                      name="flight_number"
                      class="villa-input"
                      autocorrect="off"
                      autocapitalize="characters"
                      spellcheck="false"
                      aria-describedby="villaFlightHint"
                      value="<?= htmlspecialchars((string) ($saved['flight_number'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                      data-transfer-required="1"
                      data-error="villaFlightError"
                    >
                    <div id="villaFlightError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Please enter your flight number (e.g. GA-402).
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="villa-field mb-0">
                    <label for="villaPickupDate">Pickup Date <span aria-hidden="true">*</span></label>
                    <span id="villaPickupDateHint" class="villa-hint">Default: Check-in date</span>
                    <input
                      type="date"
                      id="villaPickupDate"
                      name="pickup_date"
                      class="villa-input"
                      aria-describedby="villaPickupDateHint"
                      value="<?= htmlspecialchars((string) (!empty($saved['pickup_date']) ? $saved['pickup_date'] : $startDate), ENT_QUOTES, 'UTF-8') ?>"
                      data-transfer-required="1"
                      data-error="villaPickupDateError"
                    >
                    <div id="villaPickupDateError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Please select a pickup date.
                    </div>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="villa-field mb-0">
                    <label for="villaPickupTime">Pickup Time <span aria-hidden="true">*</span></label>
                    <span id="villaPickupTimeHint" class="villa-hint">Local Bali time (WITA)</span>
                    <input
                      type="time"
                      id="villaPickupTime"
                      name="pickup_time"
                      class="villa-input"
                      aria-describedby="villaPickupTimeHint"
                      value="<?= htmlspecialchars((string) (!empty($saved['pickup_time']) ? $saved['pickup_time'] : '14:00'), ENT_QUOTES, 'UTF-8') ?>"
                      data-transfer-required="1"
                      data-error="villaPickupTimeError"
                    >
                    <div id="villaPickupTimeError" class="villa-error-msg">
                      <span role="img" aria-label="Error">❌</span> Please select a pickup time.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
        </div>

        <!-- Right Column: Sticky Stay Summary & Live Price Breakdown -->
        <aside class="col-lg-4 villa-sticky-aside">
          <div class="villa-booking-box">
            <div class="villa-booking-box-header">
              <h2>Booking Summary</h2>
              <p><?= $unitTitle ?></p>
            </div>
            <div class="villa-booking-box-body">
              <div class="villa-price-list">
                <div class="villa-price-row">
                  <span class="text-muted">Check-In</span>
                  <span class="fw-semibold"><?= htmlspecialchars($startReadable, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="villa-price-row">
                  <span class="text-muted">Check-Out</span>
                  <span class="fw-semibold"><?= htmlspecialchars($endReadable, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="villa-price-row">
                  <span class="text-muted">Duration</span>
                  <span class="fw-semibold"><?= (int) $nights ?> night<?= (int) $nights > 1 ? 's' : '' ?></span>
                </div>
                <div class="villa-price-row">
                  <span class="text-muted">Villa Unit</span>
                  <span class="fw-semibold">1 Exclusive Unit</span>
                </div>
                <div class="villa-price-row">
                  <span class="text-muted">Guests</span>
                  <span class="fw-semibold"><?= $adult ?> Adult<?= $adult > 1 ? 's' : '' ?><?= $children > 0 ? ' &bull; ' . $children . ' Child' . ($children > 1 ? 'ren' : '') : '' ?></span>
                </div>
              </div>

              <?php if ($extraAdults > 0): ?>
                <div class="villa-callout villa-callout-warn mt-3 mb-0">
                  <i class="bi bi-people-fill mt-1" aria-hidden="true"></i>
                  <span>Includes extra guest surcharge for <?= $extraAdults ?> adult(s) above <?= (int) $base_adult_capacity ?>.</span>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <div class="villa-booking-box">
            <div class="villa-booking-box-header">
              <h2>Price Details</h2>
              <p>Authoritative rates from server</p>
            </div>
            <div class="villa-booking-box-body">
              <div id="villaPriceRefreshStatus" class="small text-muted mb-2 d-none" role="status" aria-live="polite"></div>

              <?php if (!empty($price_error)): ?>
                <div class="villa-callout villa-callout-danger mb-3" role="alert">
                  <i class="bi bi-exclamation-circle-fill mt-1" aria-hidden="true"></i>
                  <span><?= htmlspecialchars((string) $price_error, ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              <?php endif; ?>

              <div id="villaLivePriceBreakdown" class="villa-price-list">
                <?php if (is_object($price_data)): ?>
                  <div class="villa-price-row">
                    <span>Anagata Villa (<?= (int) $price_data->night ?> night<?= (int) $price_data->night > 1 ? 's' : '' ?>)</span>
                    <span class="text-nowrap fw-semibold">Rp <?= number_format((float) $price_data->price, 0, ',', '.') ?></span>
                  </div>
                  <?php if ((float) $price_data->high_season_price > 0): ?>
                    <div class="villa-price-row">
                      <span>Peak Season Charge</span>
                      <span class="text-nowrap">Rp <?= number_format((float) $price_data->high_season_price, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ((float) $price_data->extra_guest_charge > 0): ?>
                    <div class="villa-price-row">
                      <span>Extra Guest Surcharge (&gt;<?= (int) $base_adult_capacity ?> adults)</span>
                      <span class="text-nowrap">Rp <?= number_format((float) $price_data->extra_guest_charge, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ((float) $price_data->deposit_charge > 0): ?>
                    <div class="villa-price-row">
                      <span>Deposit Charge <small class="text-muted">(refundable)</small></span>
                      <span class="text-nowrap">Rp <?= number_format((float) $price_data->deposit_charge, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ((float) $price_data->amenities_charge > 0): ?>
                    <div class="villa-price-row">
                      <span>Amenities Charge</span>
                      <span class="text-nowrap">Rp <?= number_format((float) $price_data->amenities_charge, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if (!empty($price_data->additional_charge) && is_array($price_data->additional_charge)): ?>
                    <?php foreach ($price_data->additional_charge as $charge): ?>
                      <?php if ((float) ($charge->price ?? 0) > 0): ?>
                        <div class="villa-price-row">
                          <span><?= htmlspecialchars(ucfirst(str_replace('_', ' ', (string) ($charge->display ?? 'Add-on'))), ENT_QUOTES, 'UTF-8') ?></span>
                          <span class="text-nowrap">Rp <?= number_format((float) $charge->price, 0, ',', '.') ?></span>
                        </div>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  <?php endif; ?>
                  <?php if ((float) $price_data->service_charge > 0): ?>
                    <div class="villa-price-row">
                      <span>Platform Fee</span>
                      <span class="text-nowrap">Rp <?= number_format((float) $price_data->service_charge, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <div class="villa-price-row villa-price-total">
                    <span>Estimated Total</span>
                    <span class="villa-total-amount text-nowrap">Rp <?= number_format((float) $price_data->total, 0, ',', '.') ?></span>
                  </div>
                <?php else: ?>
                  <p class="text-muted small mb-0">Price breakdown will be calculated on the next step.</p>
                <?php endif; ?>
              </div>

              <button type="submit" id="villaCheckoutSubmitBtn" class="btn-villa-primary mt-4">
                Continue to Review <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </button>

              <a href="<?= base_url('villa/availability') ?>" class="btn-villa-outline w-100 mt-2">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> Change Stay Dates
              </a>
            </div>
          </div>
        </aside>
      </div>
    </form>
  </div>
</main>

<!-- Native <dialog>: Free Night Benefit Confirmation -->
<dialog id="villaFreeNightConfirmDialog" class="villa-dialog" aria-labelledby="villaFreeNightDialogTitle">
  <div class="villa-dialog-header">
    <h1 id="villaFreeNightDialogTitle" class="villa-dialog-title">Redeem Membership Free Night(s)?</h1>
  </div>
  <div class="villa-dialog-body">
    <p class="mb-2">
      You are about to redeem <strong><span id="villaDialogFreeNightCount">0</span> free night(s)</strong> for your Anagata Villa stay.
    </p>
    <p class="text-secondary small mb-0">
      Please note that an Amenities Charge of <strong>Rp <?= number_format((int) $free_night_amenities_rate, 0, ',', '.') ?> / night</strong> applies when redeeming free nights. Would you like to continue to the review page?
    </p>
  </div>
  <div class="villa-dialog-footer">
    <form method="dialog" class="d-flex gap-2">
      <button type="submit" value="cancel" class="btn-villa-outline" autofocus>Cancel</button>
      <button type="submit" value="confirm" class="btn-villa-primary" style="width: auto;">Yes, Continue</button>
    </form>
  </div>
</dialog>
