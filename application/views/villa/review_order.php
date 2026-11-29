<?php
$villaName = htmlspecialchars((string) ($villa['name'] ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8');
$villaCover = htmlspecialchars((string) ($villa['cover_image'] ?? base_url('asset/img/villa.webp')), ENT_QUOTES, 'UTF-8');
$unitTitle = htmlspecialchars((string) (($room_data->room_type ?? null) ?: ($villa['name'] ?? 'Anagata Villa Tanah Lot')), ENT_QUOTES, 'UTF-8');

$startDate = (string) ($search_params['start_date'] ?? '');
$endDate = (string) ($search_params['end_date'] ?? '');
$adult = (int) ($search_params['adult'] ?? 4);
$children = (int) ($search_params['children'] ?? 0);

$date1Obj = date_create($startDate);
$date2Obj = date_create($endDate);
$startReadable = $date1Obj ? date_format($date1Obj, 'd F Y') : $startDate;
$endReadable = $date2Obj ? date_format($date2Obj, 'd F Y') : $endDate;

$customerName = htmlspecialchars((string) (($profile->customer_name ?? null) ?: ($this->session->userdata('customer_name') ?? '-')), ENT_QUOTES, 'UTF-8');
$customerIdCard = htmlspecialchars((string) ($this->session->userdata('username') ?: ($profile->id_ktp ?? '-')), ENT_QUOTES, 'UTF-8');
$customerEmail = htmlspecialchars((string) (($profile->email ?? null) ?: ($this->session->userdata('email') ?? '-')), ENT_QUOTES, 'UTF-8');
$customerPhone = htmlspecialchars((string) (($profile->phone_number_1 ?? null) ?: ($this->session->userdata('phone_number') ?? '-')), ENT_QUOTES, 'UTF-8');

$isOtherGuest = ((int) ($details['bookfor'] ?? 1) === 2);
$guestName = $isOtherGuest ? htmlspecialchars((string) ($details['customer_name_guest'] ?? '-'), ENT_QUOTES, 'UTF-8') : $customerName;
$guestIdCard = $isOtherGuest ? htmlspecialchars((string) ($details['id_ktp_guest'] ?: '-'), ENT_QUOTES, 'UTF-8') : $customerIdCard;
$guestEmail = $isOtherGuest ? htmlspecialchars((string) ($details['email_guest'] ?? '-'), ENT_QUOTES, 'UTF-8') : $customerEmail;
$guestPhone = $isOtherGuest ? htmlspecialchars((string) ($details['phone_guest'] ?? '-'), ENT_QUOTES, 'UTF-8') : $customerPhone;

$special = is_array($details['special_requests'] ?? null) ? $details['special_requests'] : [];
$specialLabels = [
  'early_checkin' => 'Early Check-In',
  'late_checkout' => 'Late Check-Out',
  'honeymoon'     => 'Honeymoon Setup',
  'birthday'      => 'Birthday Setup',
];
$selectedSpecials = [];
foreach ($specialLabels as $k => $lbl) {
  if (!empty($special[$k])) {
    $selectedSpecials[] = $lbl;
  }
}

$hasTransfer = ((int) ($details['airport_transfer_avanza'] ?? 0) > 0 || (int) ($details['airport_transfer_hiace'] ?? 0) > 0);
?>

<section class="villa-hero-banner villa-hero-compact" style="background-image: url('<?= $villaCover ?>');">
  <div class="container villa-hero-inner">
    <span class="villa-eyebrow"><i class="bi bi-clipboard-check" aria-hidden="true"></i> Step 2 of 3</span>
    <h1 class="villa-hero-title mb-1">Review Your Villa Booking</h1>
    <p class="villa-hero-subtitle mb-0"><?= $villaName ?> &bull; Verify all details before choosing payment</p>
  </div>
</section>

<!-- Accessible Multi-Step Progress Tracker -->
<nav class="villa-steps-nav" aria-label="Booking progress">
  <div class="container">
    <ol class="villa-steps-list">
      <li class="villa-step-item is-done">
        <span class="villa-step-num" aria-hidden="true">&#10003;</span>
        <span>Guest Details &amp; Add-Ons</span>
      </li>
      <li class="villa-step-sep" aria-hidden="true"></li>
      <li class="villa-step-item is-active" aria-current="step">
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
    <?php if (!empty($price_error)): ?>
      <div class="villa-callout villa-callout-danger mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
        <div>
          <strong>Unable to calculate final price:</strong>
          <?= htmlspecialchars((string) $price_error, ENT_QUOTES, 'UTF-8') ?>
        </div>
      </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
      <!-- Left Column: Read-Only Booking Review Cards -->
      <div class="col-lg-8">
        <!-- Customer Details -->
        <section class="villa-card villa-accent-card">
          <div class="villa-card-header">
            <h2 class="villa-card-title">Customer Details</h2>
            <a href="<?= base_url('villa/checkout') ?>" class="villa-link-btn">Edit Details</a>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="small text-muted">Name</div>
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
        </section>

        <!-- Guest Details -->
        <section class="villa-card" style="border-left: 4px solid #2b6cb0;">
          <div class="villa-card-header">
            <h2 class="villa-card-title">Staying Guest Details</h2>
            <span class="badge <?= $isOtherGuest ? 'bg-warning text-dark' : 'bg-light text-dark border' ?>">
              <?= $isOtherGuest ? 'Booking for Another Person' : 'Booking for Myself' ?>
            </span>
          </div>
          <div class="row g-3">
            <div class="col-sm-6">
              <div class="small text-muted">Guest Name</div>
              <div class="fw-semibold"><?= $guestName ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted">ID Card / Passport</div>
              <div class="fw-semibold"><?= $guestIdCard ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted">Email</div>
              <div class="fw-semibold"><?= $guestEmail ?></div>
            </div>
            <div class="col-sm-6">
              <div class="small text-muted">Phone Number</div>
              <div class="fw-semibold"><?= $guestPhone ?></div>
            </div>
          </div>
        </section>

        <!-- Arrival Schedule, Add-ons & Airport Transfer -->
        <section class="villa-card" style="border-left: 4px solid #1f7a4c;">
          <div class="villa-card-header">
            <h2 class="villa-card-title">Stay Schedule, Add-Ons &amp; Requests</h2>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-sm-4">
              <div class="small text-muted">Preferred Check-In</div>
              <div class="fw-semibold"><?= htmlspecialchars((string) ($details['checkin'] ?? '14:00'), ENT_QUOTES, 'UTF-8') ?> WITA</div>
            </div>
            <div class="col-sm-4">
              <div class="small text-muted">Preferred Check-Out</div>
              <div class="fw-semibold"><?= htmlspecialchars((string) ($details['checkout'] ?? '12:00'), ENT_QUOTES, 'UTF-8') ?> WITA</div>
            </div>
            <div class="col-sm-4">
              <div class="small text-muted">Free Night(s) Used</div>
              <div class="fw-semibold"><?= (int) ($details['free_night'] ?? 0) ?> night(s)</div>
            </div>
          </div>

          <hr>

          <h3 class="h6 fw-bold mb-2">Selected Add-Ons</h3>
          <?php
          $chosenAddons = [];
          foreach ($addons_catalog as $addon) {
            $qty = (int) ($details[$addon['name']] ?? 0);
            if ($qty > 0) {
              $chosenAddons[] = [
                'label' => $addon['label'],
                'qty'   => $qty,
                'price' => (int) $addon['price'],
              ];
            }
          }
          ?>
          <?php if (!empty($chosenAddons)): ?>
            <ul class="list-group list-group-flush mb-3">
              <?php foreach ($chosenAddons as $item): ?>
                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                  <span><?= htmlspecialchars((string) $item['label'], ENT_QUOTES, 'UTF-8') ?> &times; <strong><?= (int) $item['qty'] ?></strong></span>
                  <span class="text-muted small">Rp <?= number_format((int) $item['price'], 0, ',', '.') ?> each</span>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="text-muted small mb-3">No optional add-ons selected.</p>
          <?php endif; ?>

          <?php if ($hasTransfer): ?>
            <div class="p-3 rounded-3 border mb-3" style="background: var(--villa-sand);">
              <h3 class="h6 fw-bold mb-2"><i class="bi bi-airplane-engines me-1 text-warning" aria-hidden="true"></i> Airport Transfer Schedule</h3>
              <div class="row g-2 small">
                <div class="col-sm-4">
                  <span class="text-muted d-block">Flight Number</span>
                  <strong><?= htmlspecialchars((string) ($details['flight_number'] ?: '-'), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="col-sm-4">
                  <span class="text-muted d-block">Pickup Date</span>
                  <strong><?= htmlspecialchars((string) ($details['pickup_date'] ?: '-'), ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="col-sm-4">
                  <span class="text-muted d-block">Pickup Time</span>
                  <strong><?= htmlspecialchars((string) ($details['pickup_time'] ?: '-'), ENT_QUOTES, 'UTF-8') ?> WITA</strong>
                </div>
              </div>
            </div>
          <?php endif; ?>

          <h3 class="h6 fw-bold mb-2">Special Requests</h3>
          <?php if (!empty($selectedSpecials)): ?>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <?php foreach ($selectedSpecials as $sp): ?>
                <span class="villa-nearby-chip"><i class="bi bi-check2-circle text-success" aria-hidden="true"></i> <?= htmlspecialchars($sp, ENT_QUOTES, 'UTF-8') ?></span>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <p class="text-muted small mb-3">No special requests selected.</p>
          <?php endif; ?>

          <?php if (!empty($details['notes'])): ?>
            <h3 class="h6 fw-bold mb-1">Additional Notes</h3>
            <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars((string) $details['notes'], ENT_QUOTES, 'UTF-8')) ?></p>
          <?php endif; ?>
        </section>
      </div>

      <!-- Right Column: Sticky Authoritative Final Breakdown -->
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
                <span class="text-muted">Night(s)</span>
                <span class="fw-semibold"><?= (int) $nights ?> night<?= (int) $nights > 1 ? 's' : '' ?></span>
              </div>
              <div class="villa-price-row">
                <span class="text-muted">Unit</span>
                <span class="fw-semibold">1 Exclusive Villa</span>
              </div>
              <div class="villa-price-row">
                <span class="text-muted">Guests</span>
                <span class="fw-semibold"><?= $adult ?> Adult<?= $adult > 1 ? 's' : '' ?><?= $children > 0 ? ' &bull; ' . $children . ' Child' . ($children > 1 ? 'ren' : '') : '' ?></span>
              </div>
            </div>
          </div>
        </div>

        <div class="villa-booking-box">
          <div class="villa-booking-box-header">
            <h2>Total Price Details</h2>
            <p>Authoritative server breakdown</p>
          </div>
          <div class="villa-booking-box-body">
            <?php if (is_object($price_data)): ?>
              <div class="villa-price-list">
                <div class="villa-price-row">
                  <span>1&times; <?= $unitTitle ?> (<?= (int) $price_data->night ?> night<?= (int) $price_data->night > 1 ? 's' : '' ?>)</span>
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
                  <span>Grand Total</span>
                  <span class="villa-total-amount text-nowrap">Rp <?= number_format((float) $price_data->total, 0, ',', '.') ?></span>
                </div>
              </div>

              <a href="<?= base_url('villa_payment_methods') ?>" class="btn-villa-primary mt-4">
                Choose Payment Method <i class="bi bi-credit-card ms-1" aria-hidden="true"></i>
              </a>
            <?php else: ?>
              <p class="text-danger small mb-3">Cannot proceed to payment without a verified price calculation.</p>
            <?php endif; ?>

            <a href="<?= base_url('villa/checkout') ?>" class="btn-villa-outline w-100 mt-2">
              <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to Edit Details
            </a>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>
