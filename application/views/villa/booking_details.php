<?php
$villaName = htmlspecialchars((string) (($booking->name ?? $booking->project_name ?? $booking->villa_name ?? null) ?: ($villa['name'] ?? 'Anagata Villa Tanah Lot')), ENT_QUOTES, 'UTF-8');
$villaCover = htmlspecialchars((string) ($villa['cover_image'] ?? base_url('asset/img/villa.webp')), ENT_QUOTES, 'UTF-8');

$rawStatus = '';
if (is_object($booking)) {
  $rawStatus = (string) ($booking->transaction_status ?? $booking->active ?? $booking->status ?? $status);
} else {
  $rawStatus = (string) $status;
}
$normStatus = strtoupper(trim($rawStatus));

if (!empty($is_pending) || in_array($normStatus, ['OPEN', 'PENDING', 'UNPAID'], true)) {
  $statusLabel = 'Pending Payment';
  $statusBadgeClass = 'bg-warning text-dark';
  $isPaid = false;
} elseif (in_array($normStatus, ['SETTLED', 'PAID'], true)) {
  $statusLabel = 'Paid & Confirmed';
  $statusBadgeClass = 'bg-success text-white';
  $isPaid = true;
} elseif (in_array($normStatus, ['CANCELLED', 'CANCELED'], true)) {
  $statusLabel = 'Cancelled';
  $statusBadgeClass = 'bg-danger text-white';
  $isPaid = false;
} elseif ($normStatus === 'EXPIRED') {
  $statusLabel = 'Expired';
  $statusBadgeClass = 'bg-dark text-white';
  $isPaid = false;
} else {
  $statusLabel = $rawStatus !== '' ? htmlspecialchars($rawStatus, ENT_QUOTES, 'UTF-8') : 'Booking Detail';
  $statusBadgeClass = 'bg-secondary text-white';
  $isPaid = false;
}

$paymentUrl = is_object($booking)
  ? ($booking->payment_page_url ?? $booking->invoice_url ?? $booking->checkout_url ?? '')
  : '';
$receiptUrl = is_object($booking) ? ($booking->receipt ?? '') : '';
$confirmUrl = is_object($booking) ? ($booking->confirmation ?? '') : '';

$photoSrc = $villaCover;
if (is_object($booking)) {
  if (!empty($booking->project_photo) && is_array($booking->project_photo)) {
    $photoSrc = htmlspecialchars((string) ($booking->project_photo[0] ?? $villaCover), ENT_QUOTES, 'UTF-8');
  } elseif (!empty($booking->villa_photo) && is_array($booking->villa_photo)) {
    $photoSrc = htmlspecialchars((string) ($booking->villa_photo[0] ?? $villaCover), ENT_QUOTES, 'UTF-8');
  } elseif (!empty($booking->photo) && is_array($booking->photo)) {
    $photoSrc = htmlspecialchars((string) ($booking->photo[0] ?? $villaCover), ENT_QUOTES, 'UTF-8');
  }
}

$specialObj = null;
if (is_object($booking) && isset($booking->json)) {
  if (is_object($booking->json)) {
    $specialObj = $booking->json;
  } elseif (is_string($booking->json)) {
    $decoded = json_decode($booking->json);
    if (is_object($decoded)) {
      $specialObj = $decoded;
    }
  }
}
?>

<section class="villa-hero-banner villa-hero-compact" style="background-image: url('<?= $villaCover ?>');">
  <div class="container villa-hero-inner">
    <span class="villa-eyebrow"><i class="bi bi-receipt" aria-hidden="true"></i> Villa Reservation Voucher</span>
    <h1 class="villa-hero-title mb-1"><?= $villaName ?></h1>
    <p class="villa-hero-subtitle mb-0">Booking Reference #<?= htmlspecialchars((string) $booking_id, ENT_QUOTES, 'UTF-8') ?></p>
  </div>
</section>

<main id="mainContent" class="villa-main">
  <div class="container">
    <div class="mb-4">
      <a href="<?= base_url('mybooking?tab=villa') ?>" class="btn-villa-outline">
        <i class="bi bi-arrow-left" aria-hidden="true"></i> Back to My Booking
      </a>
    </div>

    <?php if (!empty($api_error) || !is_object($booking)): ?>
      <div class="villa-card text-center py-5">
        <i class="bi bi-exclamation-circle display-5 text-danger mb-3 d-block" aria-hidden="true"></i>
        <h2 class="h4 fw-bold mb-2">Unable to Load Villa Booking Details</h2>
        <p class="text-secondary mb-4">
          <?= htmlspecialchars((string) ($api_error ?: 'The booking record could not be found.'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a href="<?= base_url('mybooking?tab=villa') ?>" class="btn-villa-primary" style="width: auto;">
          Return to My Booking
        </a>
      </div>
    <?php else: ?>
      <div class="row g-4 align-items-start">
        <div class="col-lg-8">
          <!-- Villa Overview Card -->
          <section class="villa-card villa-accent-card">
            <div class="villa-card-header">
              <div>
                <h2 class="villa-card-title"><?= $villaName ?></h2>
                <p class="villa-hint mt-1 mb-0">
                  <i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i>
                  <?= htmlspecialchars((string) ($villa['address'] ?? 'Kawasan Tanah Lot, Tabanan, Bali'), ENT_QUOTES, 'UTF-8') ?>
                </p>
              </div>
              <span class="badge <?= $statusBadgeClass ?> px-3 py-2 rounded-pill"><?= $statusLabel ?></span>
            </div>

            <div class="row g-3 align-items-center mb-3">
              <div class="col-md-4">
                <img src="<?= $photoSrc ?>" alt="<?= $villaName ?>" class="img-fluid rounded-3" style="max-height: 160px; width: 100%; object-fit: cover;">
              </div>
              <div class="col-md-8">
                <div class="row g-3">
                  <div class="col-sm-6">
                    <div class="small text-muted">Booking ID</div>
                    <div class="fw-bold">#<?= htmlspecialchars((string) ($booking->id ?? $booking_id), ENT_QUOTES, 'UTF-8') ?></div>
                  </div>
                  <div class="col-sm-6">
                    <div class="small text-muted">Guest / Customer</div>
                    <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->customer_name ?? $this->session->userdata('customer_name') ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
                  </div>
                  <div class="col-sm-6">
                    <div class="small text-muted">Member ID</div>
                    <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->id_member ?? $this->session->userdata('username') ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
                  </div>
                  <div class="col-sm-6">
                    <div class="small text-muted">Purchased On</div>
                    <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->purchased_on ?? $booking->created_at ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Stay & Add-On Details -->
          <section class="villa-card">
            <div class="villa-card-header">
              <h2 class="villa-card-title">Reservation Details</h2>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-sm-4">
                <div class="small text-muted">Check-In Date</div>
                <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->date_start ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div class="col-sm-4">
                <div class="small text-muted">Check-Out Date</div>
                <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->date_end ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div class="col-sm-4">
                <div class="small text-muted">Guests</div>
                <div class="fw-semibold">
                  <?= (int) ($booking->adult ?? 0) ?> Adult(s)<?= isset($booking->child) ? ', ' . (int) $booking->child . ' Child(ren)' : '' ?>
                </div>
              </div>
              <?php if (!empty($booking->checkin) || !empty($booking->checkout)): ?>
                <div class="col-sm-4">
                  <div class="small text-muted">Check-In Time</div>
                  <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->checkin ?? '14:00'), ENT_QUOTES, 'UTF-8') ?> WITA</div>
                </div>
                <div class="col-sm-4">
                  <div class="small text-muted">Check-Out Time</div>
                  <div class="fw-semibold"><?= htmlspecialchars((string) ($booking->checkout ?? '12:00'), ENT_QUOTES, 'UTF-8') ?> WITA</div>
                </div>
              <?php endif; ?>
              <?php if (isset($booking->free_night) && (int) $booking->free_night > 0): ?>
                <div class="col-sm-4">
                  <div class="small text-muted">Free Night(s) Used</div>
                  <div class="fw-semibold"><?= (int) $booking->free_night ?> night(s)</div>
                </div>
              <?php endif; ?>
            </div>

            <?php
            $addonEntries = [
              'breakfast'               => 'Breakfast (pax)',
              'extra_bed'               => 'Extra Double Bed',
              'airport_transfer_avanza' => 'Airport Transfer (Avanza / Xpander)',
              'airport_transfer_hiace'  => 'Airport Transfer (Toyota Hiace)',
            ];
            $activeAddons = [];
            foreach ($addonEntries as $key => $label) {
              if (!empty($booking->{$key}) && (int) $booking->{$key} > 0) {
                $activeAddons[] = ['label' => $label, 'qty' => (int) $booking->{$key}];
              }
            }
            ?>

            <?php if (!empty($activeAddons)): ?>
              <hr>
              <h3 class="h6 fw-bold mb-2">Included Add-Ons</h3>
              <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($activeAddons as $item): ?>
                  <span class="villa-nearby-chip"><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?> &times; <?= $item['qty'] ?></span>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($booking->flight_number) || !empty($booking->pickup_date) || !empty($booking->pickup_time)): ?>
              <div class="p-3 rounded-3 border mb-3" style="background: var(--villa-sand);">
                <h3 class="h6 fw-bold mb-2"><i class="bi bi-airplane-engines me-1 text-warning" aria-hidden="true"></i> Airport Transfer Schedule</h3>
                <div class="row g-2 small">
                  <div class="col-sm-4">
                    <span class="text-muted d-block">Flight Number</span>
                    <strong><?= htmlspecialchars((string) ($booking->flight_number ?? '-'), ENT_QUOTES, 'UTF-8') ?></strong>
                  </div>
                  <div class="col-sm-4">
                    <span class="text-muted d-block">Pickup Date</span>
                    <strong><?= htmlspecialchars((string) ($booking->pickup_date ?? '-'), ENT_QUOTES, 'UTF-8') ?></strong>
                  </div>
                  <div class="col-sm-4">
                    <span class="text-muted d-block">Pickup Time</span>
                    <strong><?= htmlspecialchars((string) ($booking->pickup_time ?? '-'), ENT_QUOTES, 'UTF-8') ?></strong>
                  </div>
                </div>
              </div>
            <?php endif; ?>

            <?php if (is_object($specialObj)):
              $specialNames = [
                'early_checkin' => 'Early Check-In',
                'late_checkout' => 'Late Check-Out',
                'honeymoon'     => 'Honeymoon Setup',
                'birthday'      => 'Birthday Setup',
              ];
              $activeSpecials = [];
              foreach ($specialNames as $k => $lbl) {
                if (!empty($specialObj->{$k})) {
                  $activeSpecials[] = $lbl;
                }
              }
            ?>
              <?php if (!empty($activeSpecials)): ?>
                <hr>
                <h3 class="h6 fw-bold mb-2">Special Requests</h3>
                <div class="d-flex flex-wrap gap-2 mb-3">
                  <?php foreach ($activeSpecials as $sp): ?>
                    <span class="villa-nearby-chip"><i class="bi bi-check2 text-success" aria-hidden="true"></i> <?= htmlspecialchars($sp, ENT_QUOTES, 'UTF-8') ?></span>
                  <?php endforeach; ?>
                </div>
              <?php endif; ?>
            <?php endif; ?>

            <?php if (!empty($booking->notes)): ?>
              <hr>
              <h3 class="h6 fw-bold mb-1">Notes</h3>
              <p class="text-secondary small mb-0"><?= nl2br(htmlspecialchars((string) $booking->notes, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
          </section>
        </div>

        <!-- Right Column: Total & Actions -->
        <aside class="col-lg-4 villa-sticky-aside">
          <div class="villa-booking-box">
            <div class="villa-booking-box-header">
              <h2>Payment &amp; Actions</h2>
              <p>Status: <?= $statusLabel ?></p>
            </div>
            <div class="villa-booking-box-body">
              <?php $totalPrice = (float) ($booking->total ?? $booking->price ?? 0); ?>
              <?php if ($totalPrice > 0): ?>
                <div class="villa-price-list mb-3">
                  <div class="villa-price-row villa-price-total">
                    <span>Total Amount</span>
                    <span class="villa-total-amount text-nowrap">Rp <?= number_format($totalPrice, 0, ',', '.') ?></span>
                  </div>
                </div>
              <?php endif; ?>

              <?php if (!empty($is_pending)): ?>
                <div class="d-grid gap-2">
                  <?php if ($paymentUrl !== ''): ?>
                    <a href="<?= htmlspecialchars((string) $paymentUrl, ENT_QUOTES, 'UTF-8') ?>" class="btn btn-success text-white fw-semibold py-2">
                      <i class="bi bi-wallet2 me-1" aria-hidden="true"></i> Pay Now
                    </a>
                  <?php endif; ?>
                  <a href="<?= base_url('villa_payment_methods/pending/' . rawurlencode((string) $booking_id)) ?>" class="btn-villa-primary">
                    <i class="bi bi-credit-card me-1" aria-hidden="true"></i> Change Payment Method
                  </a>
                </div>
              <?php elseif ($isPaid): ?>
                <div class="d-grid gap-2">
                  <?php if ($receiptUrl !== ''): ?>
                    <a href="<?= htmlspecialchars((string) $receiptUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-villa-primary">
                      <i class="bi bi-download me-1" aria-hidden="true"></i> Download Receipt
                    </a>
                  <?php endif; ?>
                  <?php if ($confirmUrl !== ''): ?>
                    <a href="<?= htmlspecialchars((string) $confirmUrl, ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-villa-outline w-100">
                      <i class="bi bi-file-earmark-check me-1" aria-hidden="true"></i> Booking Confirmation
                    </a>
                  <?php endif; ?>
                  <?php if ($receiptUrl === '' && $confirmUrl === ''): ?>
                    <p class="text-success small mb-0 fw-semibold">
                      <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i> Your reservation is paid and confirmed.
                    </p>
                  <?php endif; ?>
                </div>
              <?php else: ?>
                <p class="text-muted small mb-0">No pending payment actions for this booking.</p>
              <?php endif; ?>
            </div>
          </div>
        </aside>
      </div>
    <?php endif; ?>
  </div>
</main>
