<?php
$modeLabels = [
  1 => 'With Driver',
  2 => 'Without Driver',
  3 => 'Airport Transfer',
];
if (isset($mode) && in_array((int) $mode, [1, 2, 3], true)) {
  $carMode = (int) $mode;
} elseif (is_object($booking) && isset($booking->resolved_mode) && in_array((int) $booking->resolved_mode, [1, 2, 3], true)) {
  $carMode = (int) $booking->resolved_mode;
} elseif (is_object($booking) && isset($booking->mode) && in_array((int) $booking->mode, [1, 2, 3], true)) {
  $carMode = (int) $booking->mode;
} elseif (is_object($booking) && isset($booking->id_booking) && in_array((int) $booking->id_booking, [1, 2, 3], true)) {
  $carMode = (int) $booking->id_booking;
} elseif (is_object($booking) && isset($booking->id_driver) && is_numeric($booking->id_driver) && (int) $booking->id_driver === 0) {
  $carMode = 2;
} elseif (
  is_object($booking)
  && (
    (is_string($booking->notes ?? null) && stripos($booking->notes, '[Flight:') !== false)
    || (is_string($booking->pickup_detail ?? null) && stripos($booking->pickup_detail, 'Flight:') !== false)
  )
) {
  $carMode = 3;
} else {
  $carMode = 1;
}
$modeLabel = $modeLabels[$carMode] ?? 'With Driver';
$modeBadgeClass = 'car-detail-mode-' . (in_array($carMode, [1, 2, 3], true) ? $carMode : 1);

$heroBg = base_url('rentcar/car_rent_herobg.webp');
$carNameRaw = is_object($booking)
  ? (string) ($booking->car_name ?? $booking->name ?? $booking->vehicle_name ?? 'Car Rental')
  : 'Car Rental';
$carName = htmlspecialchars($carNameRaw, ENT_QUOTES, 'UTF-8');

$displayBookingId = is_object($booking)
  ? trim((string) ($booking->id ?? $booking->booking_id ?? $booking_id))
  : (string) $booking_id;

// Decode optional nested JSON payload if present
$extraJson = null;
if (is_object($booking) && isset($booking->json)) {
  if (is_object($booking->json)) {
    $extraJson = $booking->json;
  } elseif (is_string($booking->json) && trim($booking->json) !== '') {
    $decoded = json_decode($booking->json);
    if (is_object($decoded)) {
      $extraJson = $decoded;
    }
  }
}

$pickField = static function (array $keys) use ($booking, $extraJson): string {
  foreach ($keys as $key) {
    if (is_object($booking) && isset($booking->{$key}) && (is_string($booking->{$key}) || is_numeric($booking->{$key}))) {
      $val = trim((string) $booking->{$key});
      if ($val !== '' && $val !== '-') {
        return $val;
      }
    }
    if (is_object($extraJson) && isset($extraJson->{$key}) && (is_string($extraJson->{$key}) || is_numeric($extraJson->{$key}))) {
      $val = trim((string) $extraJson->{$key});
      if ($val !== '' && $val !== '-') {
        return $val;
      }
    }
  }
  return '';
};

// Resolve booking status consistently with My Booking
$rawStatus = '';
if (is_object($booking)) {
  $rawStatus = trim((string) ($booking->transaction_status ?? ''));
  if ($rawStatus === '' && isset($booking->status) && is_string($booking->status)) {
    $rawStatus = trim($booking->status);
  }
  if ($rawStatus === '' && isset($booking->active) && is_string($booking->active) && !is_numeric($booking->active)) {
    $rawStatus = trim($booking->active);
  }
}
if ($rawStatus === '') {
  $rawStatus = trim((string) ($status ?? ''));
}
$normStatus = strtoupper($rawStatus);
$isInactiveFlag = is_object($booking)
  && isset($booking->active)
  && ($booking->active === 0 || $booking->active === '0' || $booking->active === false);

if (in_array($normStatus, ['SETTLED', 'SETTLEMENT', 'PAID', 'CAPTURE', 'SUCCESS', 'COMPLETED', 'CONFIRMED'], true)) {
  $statusLabel = 'Paid & Confirmed';
  $statusBadgeClass = 'bg-success text-white';
  $statusIcon = 'bi-check-circle-fill';
  $isPaid = true;
} elseif (in_array($normStatus, ['CANCELLED', 'CANCELED'], true) || $isInactiveFlag) {
  $statusLabel = 'Cancelled';
  $statusBadgeClass = 'bg-danger text-white';
  $statusIcon = 'bi-x-circle-fill';
  $isPaid = false;
} elseif ($normStatus === 'EXPIRED') {
  $statusLabel = 'Expired';
  $statusBadgeClass = 'bg-dark text-white';
  $statusIcon = 'bi-hourglass-bottom';
  $isPaid = false;
} elseif (!empty($is_pending) || in_array($normStatus, ['OPEN', 'PENDING', 'UNPAID', ''], true)) {
  $statusLabel = 'Pending Payment';
  $statusBadgeClass = 'bg-warning text-dark';
  $statusIcon = 'bi-clock-history';
  $isPaid = false;
} else {
  $statusLabel = htmlspecialchars($rawStatus, ENT_QUOTES, 'UTF-8');
  $statusBadgeClass = 'bg-secondary text-white';
  $statusIcon = 'bi-info-circle-fill';
  $isPaid = false;
}

// Resolve car photo (prefer _6 image consistent with history & car_detail)
$carImage = '';
if (is_object($booking)) {
  $carPhotos = [];
  if (!empty($booking->car_photo)) {
    $carPhotos = is_array($booking->car_photo) ? $booking->car_photo : [$booking->car_photo];
  } elseif (!empty($booking->car_image)) {
    $carPhotos = is_array($booking->car_image) ? $booking->car_image : [$booking->car_image];
  } elseif (!empty($booking->photo)) {
    $carPhotos = is_array($booking->photo) ? $booking->photo : [$booking->photo];
  } elseif (!empty($booking->image)) {
    $carPhotos = is_array($booking->image) ? $booking->image : [$booking->image];
  }

  foreach ($carPhotos as $p) {
    if (is_string($p)) {
      $cleanPhoto = trim($p);
      if (preg_match('#^(https?://|/)#i', $cleanPhoto) && preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $cleanPhoto)) {
        $carImage = ($carNameRaw === 'Daihatsu Ayla') ? 'https://admin.eazyproperty.co.id/images/car/8/AYLA.jpg' : $cleanPhoto;
        break;
      }
    }
  }
  if ($carImage === '' && !empty($carPhotos) && is_string($carPhotos[0])) {
    $firstPhoto = trim($carPhotos[0]);
    if (preg_match('#^(https?://|/)#i', $firstPhoto)) {
      $carImage = $firstPhoto;
    }
  }
}

$formatDisplayDate = static function (string $val): string {
  $val = trim($val);
  if ($val === '' || $val === '-') {
    return '-';
  }
  $ts = strtotime($val);
  return $ts !== false ? date('d M Y', $ts) : $val;
};

$bookedOnRaw = $pickField(['purchased_on', 'created_at', 'booking_date']);
$bookedOnDisplay = '-';
if ($bookedOnRaw !== '') {
  if (is_numeric($bookedOnRaw) && strlen($bookedOnRaw) > 10) {
    $bookedOnDisplay = date('d M Y, H:i', (int) ($bookedOnRaw / 1000));
  } elseif (is_numeric($bookedOnRaw)) {
    $bookedOnDisplay = date('d M Y, H:i', (int) $bookedOnRaw);
  } else {
    $ts = strtotime($bookedOnRaw);
    $bookedOnDisplay = $ts !== false ? date('d M Y, H:i', $ts) : $bookedOnRaw;
  }
}

$dateStartRaw = $pickField(['date_start', 'pickup_date']);
$dateEndRaw = $pickField(['date_end', 'dropoff_date']);
$pickupTime = $pickField(['time', 'pickup_time', 'pick_up_time']);
$dropoffTime = $pickField(['dropoff_time', 'drop_off_time']);

$bookingCode = $pickField(['merchant_ref_no', 'booking_code', 'order_id', 'invoice_number', 'code']);
if ($bookingCode === $displayBookingId) {
  $bookingCode = '';
}
$memberId = $pickField(['id_member', 'member_id', 'id_ktp', 'update_by']);
if ($memberId === '') {
  $memberId = trim((string) ($this->session->userdata('username') ?? ''));
}

// Locations & flight details
$pickupDetailRaw = $pickField(['pickup_detail', 'pickup_location_notes']);
$dropoffDetailRaw = $pickField(['dropoff_detail', 'dropoff_location_notes']);
$notesRaw = $pickField(['notes', 'special_request', 'remark']);

if ($carMode === 3) {
  $pickupLocation = $pickField(['from', 'airport_from', 'pickup_name', 'pickup_location']);
  $dropoffLocation = $pickField(['to', 'airport_to', 'dropoff_name', 'dropoff_location']);
} else {
  $pickupLocation = $pickField(['pickup_name', 'pickup_location', 'from']);
  $dropoffLocation = $pickField(['dropoff_name', 'dropoff_location', 'to']);
}

$flightDetails = $pickField(['flight_details', 'flight_number']);
if ($flightDetails === '' && $pickupDetailRaw !== '' && preg_match('/Flight:\s*([^|\]]+)/i', $pickupDetailRaw, $m)) {
  $flightDetails = trim($m[1]);
}
if ($flightDetails === '' && $notesRaw !== '' && preg_match('/\[Flight:\s*([^\]]+)\]/i', $notesRaw, $m)) {
  $flightDetails = trim($m[1]);
}

// Clean redundant segments from pickup_detail / dropoff_detail (e.g. echoed location names or already-extracted flight tag)
if ($pickupDetailRaw !== '') {
  $detailParts = array_map('trim', explode('|', $pickupDetailRaw));
  $cleanPickupParts = [];
  foreach ($detailParts as $part) {
    if ($part === '' || $part === '-') {
      continue;
    }
    if ($flightDetails !== '' && preg_match('/^Flight:\s*/i', $part)) {
      continue;
    }
    if ($pickupLocation !== '' && strcasecmp($part, $pickupLocation) === 0) {
      continue;
    }
    if ($carMode === 3) {
      if ($dropoffLocation === '') {
        $dropoffLocation = $part;
        continue;
      }
      if (strcasecmp($part, $dropoffLocation) === 0) {
        continue;
      }
    }
    $cleanPickupParts[] = $part;
  }
  $pickupDetailRaw = implode(' | ', $cleanPickupParts);
}

if ($dropoffDetailRaw !== '' && $dropoffLocation !== '' && strcasecmp($dropoffDetailRaw, $dropoffLocation) === 0) {
  $dropoffDetailRaw = '';
}

// Coordinates for Google Maps links when valid non-zero values exist
$pickupLat = $pickField(['pickup_lat']);
$pickupLong = $pickField(['pickup_long', 'pickup_lng']);
$pickupMapUrl = (is_numeric($pickupLat) && is_numeric($pickupLong) && (abs((float) $pickupLat) > 0.0001 || abs((float) $pickupLong) > 0.0001))
  ? 'https://www.google.com/maps?q=' . rawurlencode($pickupLat . ',' . $pickupLong)
  : '';

$dropoffLat = $pickField(['dropoff_lat']);
$dropoffLong = $pickField(['dropoff_long', 'dropoff_lng']);
$dropoffMapUrl = (is_numeric($dropoffLat) && is_numeric($dropoffLong) && (abs((float) $dropoffLat) > 0.0001 || abs((float) $dropoffLong) > 0.0001))
  ? 'https://www.google.com/maps?q=' . rawurlencode($dropoffLat . ',' . $dropoffLong)
  : '';

// Guest & contact details
$accountName = $pickField(['customer_name']);
if ($accountName === '') {
  $accountName = trim((string) ($this->session->userdata('customer_name') ?? ''));
}
$guestName = $pickField(['customer_name_guest', 'guest_name']);
if ($guestName === '') {
  $guestName = $accountName !== '' ? $accountName : '-';
}
$showBookedBySeparate = ($accountName !== '' && strcasecmp($accountName, $guestName) !== 0);

$bookForRaw = is_object($booking) && isset($booking->bookfor) ? (int) $booking->bookfor : 0;
$bookForLabel = '';
if ($bookForRaw === 2 || ($notesRaw !== '' && stripos($notesRaw, '[Booking for: Another person]') !== false)) {
  $bookForLabel = 'Another person';
} elseif ($bookForRaw === 1) {
  $bookForLabel = 'Myself';
}

$guestKtp = $pickField(['id_ktp_guest', 'id_ktp', 'ktp']);
$guestEmail = $pickField(['email_guest', 'email']);
$guestPhone = $pickField(['phone_guest', 'phone', 'phone_number', 'mobile']);

// Clean auto-appended metadata tags from notes only when already rendered above
$cleanNotes = $notesRaw;
if ($cleanNotes !== '') {
  if ($bookForLabel !== '') {
    $cleanNotes = trim((string) preg_replace('/\[Booking for:\s*Another person\]/i', '', $cleanNotes));
  }
  if ($flightDetails !== '') {
    $cleanNotes = trim((string) preg_replace('/\[Flight:\s*[^\]]+\]/i', '', $cleanNotes));
  }
}

// Optional vehicle specifications & driver assignment
$vehicleSpecs = [];
$specMap = [
  ['keys' => ['seat_capacity', 'seats'], 'label' => 'Seats', 'svg' => 'car_seats.svg', 'suffix' => ''],
  ['keys' => ['transmission'], 'label' => 'Transmission', 'svg' => 'transmission.svg', 'suffix' => ''],
  ['keys' => ['fuel'], 'label' => 'Fuel', 'svg' => 'fuels.svg', 'suffix' => ''],
  ['keys' => ['year'], 'label' => 'Year', 'svg' => 'date.svg', 'suffix' => ''],
  ['keys' => ['baggage_capacity', 'baggage'], 'label' => 'Baggage', 'svg' => 'baggage.svg', 'suffix' => ''],
  ['keys' => ['car_cc', 'power'], 'label' => 'Engine', 'svg' => 'power.svg', 'suffix' => ' cc'],
];
foreach ($specMap as $spec) {
  $val = $pickField($spec['keys']);
  if ($val !== '') {
    $vehicleSpecs[] = [
      'label' => $spec['label'],
      'value' => $val . $spec['suffix'],
      'svg'   => $spec['svg'],
    ];
  }
}
$plateNumber = $pickField(['plat_number', 'plate_number', 'license_plate', 'car_plate']);
$driverName = $pickField(['driver_name']);
$driverPhone = $pickField(['driver_phone', 'driver_contact']);

// Pricing (authoritative values from API only — never recalculated)
$totalPrice = is_object($booking)
  ? (float) ($booking->total ?? $booking->grand_total ?? $booking->price ?? 0)
  : 0.0;
$rentalSubtotal = is_object($booking) && isset($booking->price) && isset($booking->total) && (float) $booking->price > 0 && (float) $booking->price != (float) $booking->total
  ? (float) $booking->price
  : 0.0;
$driverPrice = is_object($booking) && isset($booking->driver_price) ? (float) $booking->driver_price : 0.0;
$serviceCharge = is_object($booking) && isset($booking->service_charge) ? (float) $booking->service_charge : 0.0;
$paymentMethod = $pickField(['payment_method', 'method', 'payment_channel']);

$paymentUrl = (string) ($payment_url ?? '');
$receiptUrl = (string) ($receipt_url ?? '');
$confirmUrl = (string) ($confirmation_url ?? '');
$extraDocuments = (isset($extra_documents) && is_array($extra_documents)) ? $extra_documents : [];
$rentalDays = max(1, (int) ($days ?? 1));

$confirmDownloadHref = $confirmUrl !== ''
  ? $confirmUrl
  : ($displayBookingId !== '' ? base_url('car_rental/download_confirmation/' . rawurlencode($displayBookingId)) : '');
$confirmIsExternal = ($confirmUrl !== '');

$receiptDownloadHref = $receiptUrl !== ''
  ? $receiptUrl
  : ($displayBookingId !== '' ? base_url('car_rental/download_receipt/' . rawurlencode($displayBookingId)) : '');
$receiptIsExternal = ($receiptUrl !== '');

$hasLocationInfo = ($pickupLocation !== '' || $dropoffLocation !== '' || $pickupDetailRaw !== '' || $dropoffDetailRaw !== '' || $flightDetails !== '');
$whatsappText = rawurlencode('Halo, I need assistance with my Car Rental Booking #' . $displayBookingId . ' (' . $carNameRaw . ').');
?>

<section class="car-hero-banner car-hero-compact" style="--car-hero-bg: url('<?= htmlspecialchars($heroBg, ENT_QUOTES, 'UTF-8') ?>');">
  <div class="container car-hero-inner">
    <span class="car-detail-eyebrow">
      <i class="bi <?= $carMode === 3 ? 'bi-airplane-engines-fill' : 'bi-car-front-fill' ?>" aria-hidden="true"></i>
      <?= $carMode === 3 ? 'Airport Transfer Reservation' : 'Car Rental Reservation' ?>
    </span>
    <h1 class="car-detail-hero-title mb-1"><?= $carName ?></h1>
    <p class="car-detail-hero-subtitle mb-0">
      Booking Reference #<?= htmlspecialchars($displayBookingId, ENT_QUOTES, 'UTF-8') ?>
      <?php if ($bookingCode !== ''): ?>
        &middot; Code <?= htmlspecialchars($bookingCode, ENT_QUOTES, 'UTF-8') ?>
      <?php endif; ?>
    </p>
  </div>
</section>

<main id="mainContent" class="car-detail-main">
  <div class="container">
    <nav class="mb-4 no-print" aria-label="Booking details navigation">
      <a href="<?= base_url('mybooking?tab=cars') ?>" class="car-detail-back-link">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to My Booking
      </a>
    </nav>

    <?php if (!empty($download_error)): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2 mb-4 no-print" role="alert">
        <i class="bi bi-exclamation-triangle-fill flex-shrink-0" aria-hidden="true"></i>
        <span><?= htmlspecialchars((string) $download_error, ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    <?php endif; ?>

    <?php if (!empty($api_error) || !is_object($booking)): ?>
      <section class="car-detail-card text-center py-5" aria-labelledby="carErrorHeading">
        <i class="bi bi-exclamation-circle display-5 text-danger mb-3 d-block" aria-hidden="true"></i>
        <h2 id="carErrorHeading" class="h4 fw-bold mb-2">Unable to Load Car Rental Booking Details</h2>
        <p class="text-secondary mb-4">
          <?= htmlspecialchars((string) ($api_error ?: 'The car rental booking record could not be found.'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a href="<?= base_url('mybooking?tab=cars') ?>" class="btn btn-primary px-4 py-2 fw-semibold">
          Return to My Booking
        </a>
      </section>
    <?php else: ?>
      <div class="row g-4 align-items-start">
        <!-- Left Column: Vehicle, Schedule, Guest & Policies -->
        <div class="col-lg-8">
          <!-- Vehicle & Overview Card -->
          <section class="car-detail-card car-detail-accent-card">
            <div class="car-detail-card-header">
              <div>
                <h2 class="car-detail-card-title"><?= $carName ?></h2>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-2">
                  <span class="car-detail-mode-pill <?= $modeBadgeClass ?>">
                    <?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?>
                  </span>
                  <?php if ($plateNumber !== ''): ?>
                    <span class="car-detail-meta-pill">
                      <i class="bi bi-card-text" aria-hidden="true"></i> <?= htmlspecialchars($plateNumber, ENT_QUOTES, 'UTF-8') ?>
                    </span>
                  <?php endif; ?>
                </div>
              </div>
              <span class="badge <?= $statusBadgeClass ?> car-detail-status-badge">
                <i class="bi <?= $statusIcon ?>" aria-hidden="true"></i> <?= $statusLabel ?>
              </span>
            </div>

            <div class="row g-3 align-items-center">
              <div class="col-md-5">
                <?php if ($carImage !== ''): ?>
                  <img
                    src="<?= htmlspecialchars($carImage, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= $carName ?>"
                    width="320"
                    height="200"
                    class="car-detail-photo"
                  >
                <?php else: ?>
                  <div class="car-detail-photo-fallback" role="img" aria-label="No vehicle image available">
                    <i class="bi bi-car-front fs-1" aria-hidden="true"></i>
                    <span>No Vehicle Photo</span>
                  </div>
                <?php endif; ?>
              </div>
              <div class="col-md-7">
                <dl class="row g-3 mb-0 car-detail-dl">
                  <div class="col-sm-6">
                    <dt>Booking ID</dt>
                    <dd class="fw-bold">#<?= htmlspecialchars($displayBookingId, ENT_QUOTES, 'UTF-8') ?></dd>
                  </div>
                  <div class="col-sm-6">
                    <dt>Duration</dt>
                    <dd>
                      <?php if ($carMode === 3): ?>
                        One-way Transfer
                      <?php else: ?>
                        <?= $rentalDays ?> Day<?= $rentalDays > 1 ? 's' : '' ?>
                      <?php endif; ?>
                    </dd>
                  </div>
                  <div class="col-sm-6">
                    <dt>Member ID</dt>
                    <dd><?= htmlspecialchars($memberId !== '' ? $memberId : '-', ENT_QUOTES, 'UTF-8') ?></dd>
                  </div>
                  <div class="col-sm-6">
                    <dt>Booked On</dt>
                    <dd><?= htmlspecialchars($bookedOnDisplay, ENT_QUOTES, 'UTF-8') ?></dd>
                  </div>
                </dl>
              </div>
            </div>

            <?php if (!empty($vehicleSpecs)): ?>
              <hr class="my-3">
              <h3 class="h6 fw-bold mb-2">Vehicle Specifications</h3>
              <ul class="car-detail-spec-list" role="list">
                <?php foreach ($vehicleSpecs as $spec): ?>
                  <li class="car-detail-spec-chip">
                    <img src="<?= base_url('rentcar/svgs/' . $spec['svg']) ?>" alt="" width="16" height="16" aria-hidden="true">
                    <span><strong><?= htmlspecialchars($spec['label'], ENT_QUOTES, 'UTF-8') ?>:</strong> <?= htmlspecialchars($spec['value'], ENT_QUOTES, 'UTF-8') ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </section>

          <!-- Rental Schedule & Route Card -->
          <section class="car-detail-card">
            <div class="car-detail-card-header">
              <h2 class="car-detail-card-title">
                <?= $carMode === 3 ? 'Transfer Schedule &amp; Route' : 'Rental Schedule &amp; Locations' ?>
              </h2>
            </div>

            <?php $scheduleColClass = ($carMode === 3) ? 'col-sm-6' : 'col-sm-4'; ?>
            <div class="row g-3 mb-3">
              <div class="<?= $scheduleColClass ?>">
                <div class="car-detail-schedule-box">
                  <span class="car-detail-label"><?= $carMode === 3 ? 'Transfer Date' : 'Pick-up Date' ?></span>
                  <span class="car-detail-value"><?= htmlspecialchars($formatDisplayDate($dateStartRaw), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              </div>
              <?php if ($carMode !== 3): ?>
                <div class="<?= $scheduleColClass ?>">
                  <div class="car-detail-schedule-box">
                    <span class="car-detail-label">Drop-off Date</span>
                    <span class="car-detail-value"><?= htmlspecialchars($formatDisplayDate($dateEndRaw), ENT_QUOTES, 'UTF-8') ?></span>
                  </div>
                </div>
              <?php endif; ?>
              <div class="<?= $scheduleColClass ?>">
                <div class="car-detail-schedule-box">
                  <span class="car-detail-label">Pick-up Time</span>
                  <span class="car-detail-value"><?= htmlspecialchars($pickupTime !== '' ? $pickupTime . ' WITA' : '-', ENT_QUOTES, 'UTF-8') ?></span>
                </div>
              </div>
              <?php if ($dropoffTime !== '' && $carMode !== 3): ?>
                <div class="<?= $scheduleColClass ?>">
                  <div class="car-detail-schedule-box">
                    <span class="car-detail-label">Drop-off Time</span>
                    <span class="car-detail-value"><?= htmlspecialchars($dropoffTime . ' WITA', ENT_QUOTES, 'UTF-8') ?></span>
                  </div>
                </div>
              <?php endif; ?>
            </div>

            <?php if ($hasLocationInfo): ?>
              <hr class="my-3">
              <div class="row g-3">
                <?php if ($pickupLocation !== '' || $pickupDetailRaw !== ''): ?>
                  <div class="col-md-6">
                    <div class="car-detail-location-box">
                      <h3 class="h6 fw-bold mb-1">
                        <i class="bi bi-geo-alt-fill text-primary me-1" aria-hidden="true"></i>
                        <?= $carMode === 3 ? 'From (Pick-up Location)' : 'Pick-up Location' ?>
                      </h3>
                      <?php if ($pickupLocation !== ''): ?>
                        <p class="mb-1 fw-semibold text-dark"><?= htmlspecialchars($pickupLocation, ENT_QUOTES, 'UTF-8') ?></p>
                      <?php endif; ?>
                      <?php if ($pickupDetailRaw !== ''): ?>
                        <p class="small text-secondary mb-1"><?= nl2br(htmlspecialchars($pickupDetailRaw, ENT_QUOTES, 'UTF-8')) ?></p>
                      <?php endif; ?>
                      <?php if ($pickupMapUrl !== ''): ?>
                        <a href="<?= htmlspecialchars($pickupMapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none no-print">
                          <i class="bi bi-map me-1" aria-hidden="true"></i>View Pick-up on Map
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endif; ?>

                <?php if ($dropoffLocation !== '' || $dropoffDetailRaw !== ''): ?>
                  <div class="col-md-6">
                    <div class="car-detail-location-box">
                      <h3 class="h6 fw-bold mb-1">
                        <i class="bi bi-flag-fill text-success me-1" aria-hidden="true"></i>
                        <?= $carMode === 3 ? 'To (Drop-off Location)' : 'Drop-off Location' ?>
                      </h3>
                      <?php if ($dropoffLocation !== ''): ?>
                        <p class="mb-1 fw-semibold text-dark"><?= htmlspecialchars($dropoffLocation, ENT_QUOTES, 'UTF-8') ?></p>
                      <?php endif; ?>
                      <?php if ($dropoffDetailRaw !== ''): ?>
                        <p class="small text-secondary mb-1"><?= nl2br(htmlspecialchars($dropoffDetailRaw, ENT_QUOTES, 'UTF-8')) ?></p>
                      <?php endif; ?>
                      <?php if ($dropoffMapUrl !== ''): ?>
                        <a href="<?= htmlspecialchars($dropoffMapUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-decoration-none no-print">
                          <i class="bi bi-map me-1" aria-hidden="true"></i>View Drop-off on Map
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                <?php endif; ?>
              </div>

              <?php if ($flightDetails !== ''): ?>
                <div class="car-detail-flight-box mt-3">
                  <i class="bi bi-airplane-engines-fill text-primary" aria-hidden="true"></i>
                  <div>
                    <span class="car-detail-label">Flight Details</span>
                    <strong class="text-dark"><?= htmlspecialchars($flightDetails, ENT_QUOTES, 'UTF-8') ?></strong>
                  </div>
                </div>
              <?php endif; ?>
            <?php else: ?>
              <div class="car-detail-info-note mt-2">
                <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                <span>Pick-up and drop-off coordination is handled by our Bali fleet team. Contact our support team via WhatsApp if you need to verify or update your location details.</span>
              </div>
            <?php endif; ?>

            <?php if ($carMode !== 2 && ($driverName !== '' || $driverPhone !== '')): ?>
              <hr class="my-3">
              <div class="car-detail-driver-box">
                <h3 class="h6 fw-bold mb-2">
                  <i class="bi bi-person-badge-fill text-primary me-1" aria-hidden="true"></i> Assigned Driver
                </h3>
                <div class="row g-2 small">
                  <?php if ($driverName !== ''): ?>
                    <div class="col-sm-6">
                      <span class="text-muted d-block">Driver Name</span>
                      <strong><?= htmlspecialchars($driverName, ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                  <?php endif; ?>
                  <?php if ($driverPhone !== ''): ?>
                    <div class="col-sm-6">
                      <span class="text-muted d-block">Driver Contact</span>
                      <strong><?= htmlspecialchars($driverPhone, ENT_QUOTES, 'UTF-8') ?></strong>
                    </div>
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>
          </section>

          <!-- Guest & Contact Information Card -->
          <section class="car-detail-card">
            <div class="car-detail-card-header">
              <h2 class="car-detail-card-title">Guest &amp; Contact Information</h2>
              <?php if ($bookForLabel !== ''): ?>
                <span class="car-detail-meta-pill">
                  Booking For: <?= htmlspecialchars($bookForLabel, ENT_QUOTES, 'UTF-8') ?>
                </span>
              <?php endif; ?>
            </div>

            <dl class="row g-3 mb-0 car-detail-dl">
              <div class="col-sm-6">
                <dt>Guest Name</dt>
                <dd><?= htmlspecialchars($guestName, ENT_QUOTES, 'UTF-8') ?></dd>
              </div>
              <?php if ($showBookedBySeparate): ?>
                <div class="col-sm-6">
                  <dt>Booked By</dt>
                  <dd><?= htmlspecialchars($accountName, ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
              <?php endif; ?>
              <?php if ($guestKtp !== ''): ?>
                <div class="col-sm-6">
                  <dt>ID Card / KTP / Passport</dt>
                  <dd><?= htmlspecialchars($guestKtp, ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
              <?php endif; ?>
              <?php if ($guestEmail !== ''): ?>
                <div class="col-sm-6">
                  <dt>Email</dt>
                  <dd><?= htmlspecialchars($guestEmail, ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
              <?php endif; ?>
              <?php if ($guestPhone !== ''): ?>
                <div class="col-sm-6">
                  <dt>Mobile Number</dt>
                  <dd><?= htmlspecialchars($guestPhone, ENT_QUOTES, 'UTF-8') ?></dd>
                </div>
              <?php endif; ?>
            </dl>

            <?php if ($cleanNotes !== ''): ?>
              <hr class="my-3">
              <h3 class="h6 fw-bold mb-1">Special Request &amp; Notes</h3>
              <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars($cleanNotes, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
          </section>

          <!-- Service Inclusions & Policies Card -->
          <section class="car-detail-card">
            <div class="car-detail-card-header">
              <h2 class="car-detail-card-title">Service Inclusions &amp; Rental Terms</h2>
              <span class="car-detail-mode-pill <?= $modeBadgeClass ?>">
                <?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?>
              </span>
            </div>

            <details class="car-detail-disclosure" open>
              <summary>Service Includes &amp; Excludes (<?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?>)</summary>
              <div class="car-detail-disclosure-body">
                <div class="row g-3">
                  <div class="col-md-6">
                    <h3 class="h6 fw-bold text-success mb-2">
                      <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> Includes
                    </h3>
                    <ul class="car-detail-policy-list">
                      <?php if ($carMode !== 2): ?>
                        <li>Fuel charges</li>
                      <?php endif; ?>
                      <li>Vehicle rental (<?= $carName ?>)</li>
                      <?php if ($carMode !== 2): ?>
                        <li>Professional driver</li>
                      <?php endif; ?>
                      <li>Pick-up according to location</li>
                      <li>Taxes</li>
                      <li>Free pick-up/drop-off in area</li>
                      <?php if ($carMode === 3): ?>
                        <li>Parking fees (for the first 2 hours)</li>
                        <li>Toll fees</li>
                      <?php endif; ?>
                    </ul>
                  </div>
                  <div class="col-md-6">
                    <h3 class="h6 fw-bold text-danger mb-2">
                      <i class="bi bi-x-circle-fill me-1" aria-hidden="true"></i> Excludes
                    </h3>
                    <?php if ($carMode === 3): ?>
                      <p class="small text-secondary mb-0">No standard exclusions for one-way airport transfer within included zone.</p>
                    <?php elseif ($carMode === 2): ?>
                      <ul class="car-detail-policy-list">
                        <li>Parking fees</li>
                        <li>Toll fees</li>
                        <li>Fuel charges</li>
                        <li>Driver</li>
                      </ul>
                    <?php else: ?>
                      <ul class="car-detail-policy-list">
                        <li>Parking fees</li>
                        <li>Toll fees</li>
                        <li>Driver's meals</li>
                        <li>Overtime charges</li>
                        <li>Entrance tickets</li>
                        <li>Tips</li>
                      </ul>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </details>

            <details class="car-detail-disclosure">
              <summary>Rental &amp; Cancellation Policy (<?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?>)</summary>
              <div class="car-detail-disclosure-body">
                <h3 class="h6 fw-bold mb-2">Rental Terms</h3>
                <ul class="car-detail-policy-list mb-3">
                  <?php if ($carMode === 1): ?>
                    <li><strong>Driver and Fuel is included</strong></li>
                    <li>Rental duration per day is <strong>12 hours</strong></li>
                    <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                    <li>If overtime exceeds 10 hours, a full day's charge applies</li>
                    <li>Driver accommodation costs <strong>Rp 150.000 per night</strong> (if vehicle and driver are used past 23:59 WITA)</li>
                    <li>Additional pick-up and drop-off fee (outside Zone 0):
                      <ul class="mt-1 mb-0">
                        <li>Zone 1: Rp 100.000</li>
                        <li>Zone 2: Rp 150.000</li>
                        <li>Zone 3: Rp 200.000</li>
                        <li>Zone 4: Rp 250.000</li>
                        <li>Zone 5: Rp 350.000</li>
                      </ul>
                    </li>
                  <?php elseif ($carMode === 2): ?>
                    <li>Rental duration per day is <strong>24 hours</strong> (self-drive)</li>
                    <li>Overtime charged at <strong>10% of the rental fee per additional hour</strong></li>
                    <li>If overtime exceeds 10 hours, a full day's charge applies</li>
                    <li>The vehicle must be returned with the same fuel level as provided at pickup. Refueling charges may apply if the fuel level is lower upon return.</li>
                    <li>Valid driver's license (SIM A / International Driving Permit) and ID card required upon handover.</li>
                  <?php else: ?>
                    <li>Airport transfer service with driver (<strong>Driver and Fuel included</strong>)</li>
                    <li>One-way transfer only according to scheduled pick-up date and time</li>
                    <li>Please keep your phone reachable upon arrival for smooth driver meet-and-greet coordination.</li>
                  <?php endif; ?>
                </ul>

                <h3 class="h6 fw-bold mb-2">Cancellation Policy</h3>
                <ul class="car-detail-policy-list mb-0">
                  <li>Cancellations submitted <strong>more than 48 hours</strong> before pick-up: <strong>100% refund</strong></li>
                  <li>Cancellations submitted <strong>within 48 to 24 hours</strong> before pick-up: <strong>75% refund</strong></li>
                  <li>Cancellations submitted <strong>within 24 to 6 hours</strong> before pick-up: <strong>50% refund</strong></li>
                  <li>Cancellations submitted <strong>less than 6 hours</strong> before pick-up: <strong>no refund</strong></li>
                  <li>No refunds during high season dates (H-7 to H+7 of Christmas, New Year, and Eid holidays)</li>
                </ul>
              </div>
            </details>
          </section>
        </div>

        <!-- Right Column: Payment Summary & Actions -->
        <aside class="col-lg-4 car-detail-sticky-aside">
          <div class="car-detail-summary-box">
            <div class="car-detail-summary-header">
              <h2>Payment &amp; Actions</h2>
              <p>Status: <?= $statusLabel ?></p>
            </div>
            <div class="car-detail-summary-body">
              <?php if ($totalPrice > 0): ?>
                <div class="car-detail-price-list mb-3">
                  <?php if ($rentalSubtotal > 0): ?>
                    <div class="car-detail-price-row">
                      <span>Rental Rate</span>
                      <span>Rp <?= number_format($rentalSubtotal, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ($carMode === 1 || $carMode === 3): ?>
                    <div class="car-detail-price-row">
                      <span>Driver &amp; Fuel</span>
                      <span><?= $driverPrice > 0 ? 'Rp ' . number_format($driverPrice, 0, ',', '.') : 'Included' ?></span>
                    </div>
                  <?php elseif ($driverPrice > 0): ?>
                    <div class="car-detail-price-row">
                      <span>Driver &amp; Fuel</span>
                      <span>Rp <?= number_format($driverPrice, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <div class="car-detail-price-row">
                    <span>Taxes</span>
                    <span>Included</span>
                  </div>
                  <?php if ($serviceCharge > 0): ?>
                    <div class="car-detail-price-row">
                      <span>Service Fee</span>
                      <span>Rp <?= number_format($serviceCharge, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                  <?php if ($paymentMethod !== ''): ?>
                    <div class="car-detail-price-row">
                      <span>Payment Method</span>
                      <span class="text-uppercase fw-semibold"><?= htmlspecialchars($paymentMethod, ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                  <?php endif; ?>
                  <div class="car-detail-price-row car-detail-price-total">
                    <span>Total Amount</span>
                    <span class="car-detail-total-amount text-nowrap">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                  </div>
                </div>
              <?php endif; ?>

              <?php if (!empty($is_pending)): ?>
                <div class="d-grid gap-2 no-print">
                  <?php if ($paymentUrl !== ''): ?>
                    <a href="<?= htmlspecialchars($paymentUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-success text-white fw-semibold car-detail-action-btn">
                      <i class="bi bi-wallet2" aria-hidden="true"></i> Pay Now
                    </a>
                  <?php endif; ?>
                  <a href="<?= base_url('car_rental/pending_payment_methods/' . rawurlencode($displayBookingId)) ?>" class="btn btn-warning text-dark fw-semibold car-detail-action-btn">
                    <i class="bi bi-credit-card" aria-hidden="true"></i> Change Payment Method
                  </a>
                </div>
              <?php elseif ($isPaid): ?>
                <div class="car-detail-paid-banner mb-3">
                  <i class="bi bi-patch-check-fill" aria-hidden="true"></i>
                  <span>Your car rental reservation is paid and confirmed.</span>
                </div>
                <div class="d-grid gap-2 no-print">
                  <?php if ($confirmDownloadHref !== ''): ?>
                    <a
                      href="<?= htmlspecialchars($confirmDownloadHref, ENT_QUOTES, 'UTF-8') ?>"
                      <?= $confirmIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                      class="btn btn-primary fw-semibold car-detail-action-btn"
                    >
                      <i class="bi bi-download" aria-hidden="true"></i> Download Booking Confirmation (PDF)
                    </a>
                  <?php endif; ?>
                  <?php if ($receiptDownloadHref !== ''): ?>
                    <a
                      href="<?= htmlspecialchars($receiptDownloadHref, ENT_QUOTES, 'UTF-8') ?>"
                      <?= $receiptIsExternal ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                      class="btn btn-outline-primary fw-semibold car-detail-action-btn"
                    >
                      <i class="bi bi-download" aria-hidden="true"></i> Download Receipt (PDF)
                    </a>
                  <?php endif; ?>
                  <?php foreach ($extraDocuments as $docItem): ?>
                    <?php if (!empty($docItem['url'])): ?>
                      <a href="<?= htmlspecialchars((string) $docItem['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary fw-semibold car-detail-action-btn">
                        <i class="bi bi-file-earmark-pdf" aria-hidden="true"></i> <?= htmlspecialchars((string) ($docItem['label'] ?? 'Download Document (PDF)'), ENT_QUOTES, 'UTF-8') ?>
                      </a>
                    <?php endif; ?>
                  <?php endforeach; ?>
                  <button type="button" id="printCarBookingBtn" class="btn btn-outline-secondary fw-semibold car-detail-action-btn">
                    <i class="bi bi-printer" aria-hidden="true"></i> Print Booking Summary
                  </button>
                  <a href="https://api.whatsapp.com/send?phone=+6281139617176&amp;text=<?= $whatsappText ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success fw-semibold car-detail-action-btn">
                    <i class="bi bi-whatsapp" aria-hidden="true"></i> Contact Fleet Support
                  </a>
                </div>
              <?php else: ?>
                <p class="text-secondary small mb-3">
                  This car rental booking is marked as <strong><?= $statusLabel ?></strong>. No payment actions are available.
                </p>
                <div class="d-grid gap-2 no-print">
                  <a href="<?= base_url('car_rental') ?>" class="btn btn-primary fw-semibold car-detail-action-btn">
                    <i class="bi bi-search" aria-hidden="true"></i> Browse Car Rentals
                  </a>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</main>

<style>
  /* Compact Car Rental Booking Details Hero */
  .car-hero-banner.car-hero-compact {
    position: relative;
    min-height: 280px;
    display: flex;
    align-items: flex-end;
    background-color: #1a1a2e;
    background-image: var(--car-hero-bg);
    background-position: center;
    background-size: cover;
    color: #ffffff;
    overflow: hidden;
    padding-top: 110px;
    padding-bottom: 36px;
  }

  .car-hero-banner.car-hero-compact::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(
      180deg,
      rgba(15, 23, 42, 0.72) 0%,
      rgba(15, 23, 42, 0.62) 45%,
      rgba(15, 23, 42, 0.92) 100%
    );
    z-index: 1;
  }

  .car-hero-inner {
    position: relative;
    z-index: 2;
    width: 100%;
  }

  .car-detail-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 999px;
    background: rgba(26, 71, 199, 0.35);
    border: 1px solid rgba(147, 197, 253, 0.45);
    color: #dbeafe;
    font-size: 0.8125rem;
    font-weight: 600;
    letter-spacing: 0.05em;
    text-transform: uppercase;
    margin-bottom: 12px;
  }

  .car-detail-hero-title {
    font-size: clamp(1.75rem, 3.4vw, 2.5rem);
    font-weight: 700;
    letter-spacing: -0.02em;
    color: #ffffff;
    margin: 0;
  }

  .car-detail-hero-subtitle {
    font-size: 1rem;
    color: rgba(255, 255, 255, 0.88);
  }

  /* Main Layout & Cards */
  .car-detail-main {
    padding: 32px 0 64px;
    background-color: #f4f6f9;
  }

  .car-detail-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-block-size: 42px;
    padding: 8px 18px;
    border-radius: 8px;
    border: 1.5px solid #cbd5e1;
    background-color: #ffffff;
    color: #1e293b;
    font-weight: 600;
    font-size: 0.9375rem;
    text-decoration: none;
    transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
  }

  .car-detail-back-link:hover {
    border-color: #1a47c7;
    color: #1a47c7;
    background-color: #f8faff;
  }

  .car-detail-back-link:focus-visible,
  .car-detail-action-btn:focus-visible,
  .car-detail-disclosure summary:focus-visible,
  .car-detail-location-box a:focus-visible {
    outline: 3px solid #0b57d0;
    outline-offset: 2px;
  }

  .car-detail-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 20px;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
  }

  .car-detail-accent-card {
    border-top: 4px solid #1a47c7;
  }

  .car-detail-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
  }

  .car-detail-card-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #0f172a;
    margin: 0;
  }

  .car-detail-status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
  }

  .car-detail-mode-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 0.8125rem;
    font-weight: 600;
    color: #ffffff;
  }

  .car-detail-mode-1 { background-color: #0e7490; }
  .car-detail-mode-2 { background-color: #15803d; }
  .car-detail-mode-3 { background-color: #c2410c; }

  .car-detail-meta-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 999px;
    background-color: #eff6ff;
    color: #1d4ed8;
    font-size: 0.8125rem;
    font-weight: 600;
    border: 1px solid #bfdbfe;
  }

  .car-detail-photo {
    width: 100%;
    height: auto;
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    display: block;
    background-color: #f8fafc;
  }

  .car-detail-photo-fallback {
    width: 100%;
    min-height: 170px;
    border-radius: 10px;
    background: #f1f5f9;
    border: 1px dashed #cbd5e1;
    color: #64748b;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 0.875rem;
    font-weight: 500;
  }

  .car-detail-dl dt {
    font-size: 0.8125rem;
    font-weight: 500;
    color: #64748b;
    margin-bottom: 2px;
  }

  .car-detail-dl dd {
    font-size: 0.95rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 0;
    word-break: break-word;
  }

  .car-detail-spec-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .car-detail-spec-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 0.84rem;
    color: #334155;
  }

  .car-detail-schedule-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    height: 100%;
  }

  .car-detail-label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    margin-bottom: 4px;
  }

  .car-detail-value {
    display: block;
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
  }

  .car-detail-location-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
    height: 100%;
  }

  .car-detail-flight-box {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
  }

  .car-detail-flight-box i {
    font-size: 1.25rem;
    flex-shrink: 0;
  }

  .car-detail-info-note {
    display: flex;
    align-items: flex-start;
    padding: 12px 14px;
    border-radius: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-size: 0.9rem;
  }

  .car-detail-driver-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 14px 16px;
  }

  /* Native Disclosure Accordions */
  .car-detail-disclosure {
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    margin-bottom: 12px;
    background: #ffffff;
    overflow: hidden;
  }

  .car-detail-disclosure:last-child {
    margin-bottom: 0;
  }

  .car-detail-disclosure summary {
    list-style: none;
    cursor: pointer;
    padding: 14px 16px;
    font-weight: 600;
    color: #0f172a;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    min-block-size: 46px;
  }

  .car-detail-disclosure summary::-webkit-details-marker {
    display: none;
  }

  .car-detail-disclosure summary::after {
    content: "+";
    content: "+" / "";
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a47c7;
    flex-shrink: 0;
  }

  .car-detail-disclosure[open] summary::after {
    content: "\2212";
    content: "\2212" / "";
  }

  .car-detail-disclosure-body {
    padding: 16px;
    border-top: 1px solid #e2e8f0;
  }

  .car-detail-policy-list {
    padding-left: 1.15rem;
    margin-bottom: 0;
    color: #334155;
    font-size: 0.9rem;
    line-height: 1.6;
  }

  .car-detail-policy-list li {
    margin-bottom: 4px;
  }

  /* Right Summary & Actions Box */
  .car-detail-sticky-aside {
    position: sticky;
    top: 92px;
  }

  .car-detail-summary-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
  }

  .car-detail-summary-header {
    background: linear-gradient(135deg, #1a1a2e 0%, #1e3a8a 100%);
    color: #ffffff;
    padding: 20px 22px;
  }

  .car-detail-summary-header h2 {
    font-size: 1.15rem;
    font-weight: 700;
    color: #ffffff;
    margin: 0 0 4px 0;
  }

  .car-detail-summary-header p {
    font-size: 0.875rem;
    color: rgba(255, 255, 255, 0.86);
    margin: 0;
  }

  .car-detail-summary-body {
    padding: 20px 22px;
  }

  .car-detail-price-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .car-detail-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    font-size: 0.9375rem;
    color: #334155;
  }

  .car-detail-price-total {
    padding-top: 12px;
    border-top: 1px dashed #cbd5e1;
    font-weight: 700;
    color: #0f172a;
    font-size: 1rem;
  }

  .car-detail-total-amount {
    font-size: 1.25rem;
    font-weight: 800;
    color: #d63031;
  }

  .car-detail-paid-banner {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 10px;
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    color: #065f46;
    font-size: 0.9rem;
    font-weight: 600;
  }

  .car-detail-paid-banner i {
    font-size: 1.2rem;
    flex-shrink: 0;
  }

  .car-detail-action-btn {
    min-block-size: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    border-radius: 8px;
  }

  @media (pointer: coarse) {
    .car-detail-back-link,
    .car-detail-action-btn {
      min-block-size: 48px;
    }
  }

  @media (max-width: 991.98px) {
    .car-detail-sticky-aside {
      position: static;
    }
  }

  @media print {
    #headerHome,
    footer,
    #toTop,
    .no-print {
      display: none !important;
    }

    .car-hero-banner.car-hero-compact {
      min-height: auto;
      padding: 16px 0;
      background: #1a1a2e !important;
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
    }

    .car-detail-main {
      background: #ffffff !important;
      padding: 16px 0;
    }

    .car-detail-card,
    .car-detail-summary-box {
      box-shadow: none !important;
      break-inside: avoid;
    }
  }
</style>

<script>
  (function () {
    const printBtn = document.getElementById('printCarBookingBtn');
    if (printBtn) {
      printBtn.addEventListener('click', function () {
        window.print();
      });
    }
  })();
</script>
