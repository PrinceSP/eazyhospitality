<?php
$villaName = htmlspecialchars((string) ($villa['name'] ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8');
$villaCover = htmlspecialchars((string) ($villa['cover_image'] ?? base_url('asset/img/villa.webp')), ENT_QUOTES, 'UTF-8');
$lockedDatesJson = htmlspecialchars(json_encode(array_values($locked_dates ?? [])), ENT_QUOTES, 'UTF-8');
$startDate = (string) ($search_params['start_date'] ?? $min_checkin_date);
$endDate = (string) ($search_params['end_date'] ?? '');
$adult = (int) ($search_params['adult'] ?? 4);
$children = (int) ($search_params['children'] ?? 0);
$extraAdults = max(0, $adult - (int) $base_adult_capacity);
?>

<section class="villa-hero-banner villa-hero-compact" style="background-image: url('<?= $villaCover ?>');">
  <div class="container villa-hero-inner">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <span class="villa-eyebrow"><i class="bi bi-calendar-check" aria-hidden="true"></i> Availability Check</span>
        <h1 class="villa-hero-title mb-1"><?= $villaName ?></h1>
        <p class="villa-hero-subtitle mb-0">
          <?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?> &rarr; <?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>
          &bull; <?= (int) $nights ?> night<?= (int) $nights > 1 ? 's' : '' ?>
          &bull; <?= $adult ?> Adult<?= $adult > 1 ? 's' : '' ?><?= $children > 0 ? ', ' . $children . ' Child' . ($children > 1 ? 'ren' : '') : '' ?>
        </p>
      </div>
      <a href="<?= base_url('villa') ?>" class="btn btn-outline-light rounded-pill px-4">
        <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> View Full Calendar
      </a>
    </div>
  </div>
</section>

<main id="mainContent" class="villa-main">
  <div
    id="villaSearchConfig"
    class="container"
    data-locked-dates="<?= $lockedDatesJson ?>"
    data-min-checkin="<?= htmlspecialchars((string) $min_checkin_date, ENT_QUOTES, 'UTF-8') ?>"
    data-base-adult-capacity="<?= (int) $base_adult_capacity ?>"
  >
    <!-- Modify Search Bar -->
    <section class="villa-card" aria-labelledby="villaModifySearchHeading">
      <h2 id="villaModifySearchHeading" class="villa-sr-only">Update villa stay dates and guests</h2>
      <search>
        <form id="villaSearchForm" method="post" action="<?= base_url('villa/availability') ?>" data-villa-validated>
          <?= csrf_field() ?>
          <input type="hidden" name="room_count" value="1">
          <div class="row g-3 align-items-end">
            <div class="col-md-3 col-6">
              <div class="villa-field mb-0">
                <label for="villaStartDate">Check-In (Min. H+3)</label>
                <input
                  type="text"
                  id="villaStartDate"
                  name="start_date"
                  class="villa-input villa-date-pick"
                  value="<?= htmlspecialchars($startDate, ENT_QUOTES, 'UTF-8') ?>"
                  required
                  autocomplete="off"
                  inputmode="numeric"
                >
              </div>
            </div>
            <div class="col-md-3 col-6">
              <div class="villa-field mb-0">
                <label for="villaEndDate">Check-Out</label>
                <input
                  type="text"
                  id="villaEndDate"
                  name="end_date"
                  class="villa-input villa-date-pick"
                  value="<?= htmlspecialchars($endDate, ENT_QUOTES, 'UTF-8') ?>"
                  required
                  autocomplete="off"
                  inputmode="numeric"
                >
              </div>
            </div>
            <div class="col-md-2 col-6">
              <div class="villa-field mb-0">
                <label for="villaAdultInput">Adults</label>
                <div class="villa-stepper w-100 justify-content-between">
                  <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease adults">&minus;</button>
                  <input type="number" id="villaAdultInput" name="adult" class="villa-stepper-input flex-grow-1" min="1" max="15" value="<?= $adult ?>" required>
                  <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase adults">+</button>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-6">
              <div class="villa-field mb-0">
                <label for="villaChildrenInput">Children</label>
                <div class="villa-stepper w-100 justify-content-between">
                  <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease children">&minus;</button>
                  <input type="number" id="villaChildrenInput" name="children" class="villa-stepper-input flex-grow-1" min="0" max="10" value="<?= $children ?>">
                  <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase children">+</button>
                </div>
              </div>
            </div>
            <div class="col-md-2 col-12">
              <button type="submit" class="btn-villa-primary">
                <i class="bi bi-search" aria-hidden="true"></i> Update
              </button>
            </div>
          </div>

          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <span id="villaNightSummary" class="small text-secondary fw-semibold"></span>
            <span class="badge bg-dark-subtle text-dark">1 Exclusive Villa Unit</span>
          </div>

          <div id="villaAdultSurchargeNotice" class="villa-callout villa-callout-warn mt-3 mb-0 <?= $extraAdults > 0 ? '' : 'd-none' ?>" role="status">
            <?php if ($extraAdults > 0): ?>
              <i class="bi bi-info-circle-fill mt-1" aria-hidden="true"></i>
              <span><strong>Extra Guest Surcharge:</strong> <?= $extraAdults ?> adult(s) above <?= (int) $base_adult_capacity ?> incur an additional <strong>Rp <?= number_format((int) $extra_adult_surcharge, 0, ',', '.') ?> / adult / night</strong>.</span>
            <?php endif; ?>
          </div>

          <div id="villaDateError" class="villa-callout villa-callout-danger mt-3 mb-0 d-none" role="alert" aria-live="assertive"></div>
        </form>
      </search>
    </section>

    <!-- Validation or API Error -->
    <?php if (!empty($validation_error)): ?>
      <div class="villa-card text-center py-5">
        <i class="bi bi-calendar-x display-5 text-danger mb-3 d-block" aria-hidden="true"></i>
        <h2 class="h4 fw-bold mb-2">Selected Dates Are Not Available</h2>
        <p class="text-secondary mb-4 mx-auto" style="max-width: 560px;">
          <?= htmlspecialchars((string) $validation_error, ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a href="<?= base_url('villa') ?>" class="btn-villa-outline">
          <i class="bi bi-calendar3" aria-hidden="true"></i> Return to Availability Calendar
        </a>
      </div>
    <?php elseif (!empty($api_error) || empty($villa_units)): ?>
      <div class="villa-card text-center py-5">
        <i class="bi bi-house-slash display-5 text-warning mb-3 d-block" aria-hidden="true"></i>
        <h2 class="h4 fw-bold mb-2">Anagata Villa Is Not Available for These Dates</h2>
        <p class="text-secondary mb-3 mx-auto" style="max-width: 560px;">
          <?= !empty($api_error)
            ? htmlspecialchars((string) $api_error, ENT_QUOTES, 'UTF-8')
            : 'Our exclusive 1-unit private villa is either already booked or rates are not yet published for this date range. Please try another check-in date.' ?>
        </p>
        <?php if (!empty($locked_dates)): ?>
          <p class="small text-muted mb-4">
            Currently locked date(s):
            <strong><?= htmlspecialchars(implode(', ', array_slice($locked_dates, 0, 12)), ENT_QUOTES, 'UTF-8') ?><?= count($locked_dates) > 12 ? '…' : '' ?></strong>
          </p>
        <?php endif; ?>
        <a href="<?= base_url('villa') ?>" class="btn-villa-outline">
          <i class="bi bi-calendar3" aria-hidden="true"></i> Browse Open Dates on Calendar
        </a>
      </div>
    <?php else: ?>
      <!-- Available Villa Unit Card(s) -->
      <?php foreach ($villa_units as $idx => $unit):
        $unitTitle = htmlspecialchars((string) ($unit->room_type ?? $unit->name ?? $villa['name']), ENT_QUOTES, 'UTF-8');
        $unitInfo = (string) ($unit->info ?? $unit->description ?? $villa['description']);
        $unitPrice = (float) ($unit->price ?? 0);
        $unitBasePrice = (float) ($unit->base_price ?? 0);
        $unitNight = max(1, (int) ($unit->night ?? $nights));
        $unitRemaining = (int) ($unit->room_remaining ?? 1);
        $unitPhotos = [];
        if (isset($unit->photo) && is_array($unit->photo) && !empty($unit->photo)) {
          $unitPhotos = array_values(array_filter($unit->photo, 'is_string'));
        } elseif (isset($unit->photo) && is_string($unit->photo) && trim($unit->photo) !== '') {
          $unitPhotos = [trim($unit->photo)];
        }
        $primaryPhoto = !empty($unitPhotos) ? $unitPhotos[0] : $villa['cover_image'];
        $hasDiscount = (!empty($unit->mode) && (int) $unit->mode === 1 && $unitBasePrice > $unitPrice);
        $galleryDialogId = 'villaGalleryDialog_' . $idx;
        $detailDialogId = 'villaDetailDialog_' . $idx;
      ?>
        <article class="villa-unit-card mb-4">
          <div class="row g-0">
            <div class="col-lg-4">
              <button
                type="button"
                class="villa-unit-photo-btn h-100"
                data-villa-dialog-open="<?= $galleryDialogId ?>"
                aria-label="Open photo gallery for <?= $unitTitle ?>"
              >
                <img src="<?= htmlspecialchars((string) $primaryPhoto, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $unitTitle ?>" class="h-100">
                <span class="villa-photo-badge">
                  <i class="bi bi-images me-1" aria-hidden="true"></i>
                  <?= max(1, count($unitPhotos)) ?> Photo<?= count($unitPhotos) > 1 ? 's' : '' ?>
                </span>
              </button>
            </div>

            <div class="col-lg-5 p-4 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <div>
                    <span class="badge bg-success-subtle text-success mb-2">Available for Your Dates</span>
                    <h2 class="h4 fw-bold mb-1"><?= $unitTitle ?></h2>
                  </div>
                  <button type="button" class="villa-link-btn flex-shrink-0" data-villa-dialog-open="<?= $detailDialogId ?>">
                    See Details
                  </button>
                </div>

                <p class="text-secondary small mb-3" style="line-height: 1.65; text-align: justify;">
                  <?= htmlspecialchars(mb_strimwidth($unitInfo, 0, 240, '...'), ENT_QUOTES, 'UTF-8') ?>
                </p>

                <div class="d-flex flex-wrap gap-2 mb-3">
                  <span class="villa-nearby-chip"><i class="bi bi-water text-primary" aria-hidden="true"></i> Private Pool</span>
                  <span class="villa-nearby-chip"><i class="bi bi-wifi text-primary" aria-hidden="true"></i> Wi-Fi</span>
                  <span class="villa-nearby-chip"><i class="bi bi-snow text-primary" aria-hidden="true"></i> AC</span>
                  <span class="villa-nearby-chip"><i class="bi bi-cup-hot text-warning" aria-hidden="true"></i> Breakfast Add-on</span>
                  <span class="villa-nearby-chip"><i class="bi bi-car-front text-warning" aria-hidden="true"></i> Airport Transfer Add-on</span>
                </div>
              </div>

              <p class="small text-muted fst-italic mb-0">
                Base rate covers up to <?= (int) $base_adult_capacity ?> adult guests. Customize breakfast, extra double bed, and airport transfer on the next step.
              </p>
            </div>

            <div class="col-lg-3 p-4 bg-light border-start d-flex flex-column justify-content-center align-items-lg-end text-lg-end">
              <?php if ($hasDiscount): ?>
                <div class="text-muted text-decoration-line-through small">
                  Rp <?= number_format($unitBasePrice, 0, ',', '.') ?>
                </div>
              <?php endif; ?>
              <div class="fs-4 fw-bold text-dark mb-1">
                Rp <?= number_format($unitPrice, 0, ',', '.') ?>
              </div>
              <div class="small text-muted mb-1">
                Total for <?= $unitNight ?> night<?= $unitNight > 1 ? 's' : '' ?>
              </div>
              <div class="small fw-semibold text-success mb-3">
                <i class="bi bi-check-circle-fill me-1" aria-hidden="true"></i><?= $unitRemaining ?> exclusive unit available
              </div>
              <a href="<?= base_url('villa/checkout') ?>" class="btn-villa-primary">
                Book Anagata Villa <i class="bi bi-arrow-right" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </article>

        <!-- Native <dialog>: Unit Details -->
        <dialog id="<?= $detailDialogId ?>" class="villa-dialog" closedby="any" aria-labelledby="<?= $detailDialogId ?>_title">
          <div class="villa-dialog-header">
            <div>
              <h1 id="<?= $detailDialogId ?>_title" class="villa-dialog-title"><?= $unitTitle ?></h1>
              <p class="small text-muted mb-0"><?= $villaName ?> &bull; Villa Details</p>
            </div>
            <button type="button" class="villa-dialog-close" data-villa-dialog-close aria-label="Close dialog">&times;</button>
          </div>
          <div class="villa-dialog-body">
            <?php if (!empty($unitInfo)): ?>
              <h2 class="h6 fw-bold mb-1">Overview</h2>
              <p class="text-secondary mb-3" style="line-height: 1.65;"><?= nl2br(htmlspecialchars($unitInfo, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <?php if (!empty($unit->bedroom)): ?>
              <h2 class="h6 fw-bold mb-1">Bedrooms</h2>
              <p class="text-secondary mb-3"><?= nl2br(htmlspecialchars((string) $unit->bedroom, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <?php if (!empty($unit->bathroom)): ?>
              <h2 class="h6 fw-bold mb-1">Bathrooms</h2>
              <p class="text-secondary mb-3"><?= nl2br(htmlspecialchars((string) $unit->bathroom, ENT_QUOTES, 'UTF-8')) ?></p>
            <?php endif; ?>
            <h2 class="h6 fw-bold mb-2">Included &amp; Available Add-ons</h2>
            <ul class="ps-3 text-secondary mb-0" style="line-height: 1.65;">
              <li>Entire private villa unit reserved exclusively for your group.</li>
              <li>Up to <?= (int) $base_adult_capacity ?> adult guests included (+Rp 100.000/adult/night above <?= (int) $base_adult_capacity ?>).</li>
              <li>Optional Breakfast (Rp 100.000/pax), Extra Double Bed (Rp 400.000), and Airport Transfer (Avanza Rp 500.000 / Hiace Rp 750.000).</li>
            </ul>
          </div>
          <div class="villa-dialog-footer">
            <form method="dialog">
              <button type="submit" value="close" class="btn-villa-outline" autofocus>Close</button>
            </form>
            <a href="<?= base_url('villa/checkout') ?>" class="btn-villa-primary" style="width: auto;">Book Now</a>
          </div>
        </dialog>

        <!-- Native <dialog>: Photo Gallery -->
        <dialog id="<?= $galleryDialogId ?>" class="villa-dialog villa-dialog-lg" closedby="any" aria-labelledby="<?= $galleryDialogId ?>_title">
          <div class="villa-dialog-header">
            <h1 id="<?= $galleryDialogId ?>_title" class="villa-dialog-title"><?= $unitTitle ?> — Gallery</h1>
            <button type="button" class="villa-dialog-close" data-villa-dialog-close aria-label="Close gallery">&times;</button>
          </div>
          <div class="villa-dialog-body">
            <?php $galleryList = !empty($unitPhotos) ? $unitPhotos : [$villa['cover_image']]; ?>
            <div id="villaCarousel_<?= $idx ?>" class="carousel slide" data-bs-ride="false">
              <div class="carousel-inner rounded-3 overflow-hidden bg-dark">
                <?php foreach ($galleryList as $pIdx => $photoUrl): ?>
                  <div class="carousel-item <?= $pIdx === 0 ? 'active' : '' ?>">
                    <img
                      src="<?= htmlspecialchars((string) $photoUrl, ENT_QUOTES, 'UTF-8') ?>"
                      class="d-block w-100"
                      style="max-height: 480px; object-fit: contain;"
                      alt="<?= $unitTitle ?> photo <?= $pIdx + 1 ?>"
                    >
                  </div>
                <?php endforeach; ?>
              </div>
              <?php if (count($galleryList) > 1): ?>
                <button class="carousel-control-prev" type="button" data-bs-target="#villaCarousel_<?= $idx ?>" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Previous photo</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#villaCarousel_<?= $idx ?>" data-bs-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="visually-hidden">Next photo</span>
                </button>
              <?php endif; ?>
            </div>
          </div>
          <div class="villa-dialog-footer">
            <form method="dialog">
              <button type="submit" value="close" class="btn-villa-outline" autofocus>Close</button>
            </form>
          </div>
        </dialog>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</main>
