<?php
$villaName = htmlspecialchars((string) ($villa['name'] ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8');
$villaSubtitle = htmlspecialchars((string) ($villa['subtitle'] ?? 'Exclusive Private Pool Villa • Tanah Lot, Bali'), ENT_QUOTES, 'UTF-8');
$villaCover = htmlspecialchars((string) ($villa['cover_image'] ?? base_url('asset/img/villa.webp')), ENT_QUOTES, 'UTF-8');
$villaDesc = (string) ($villa['description'] ?? '');
$villaArea = (string) ($villa['area_info'] ?? '');
$villaMapsUrl = htmlspecialchars((string) ($villa['maps_url'] ?? 'https://maps.google.com/?q=-8.621213,115.086807'), ENT_QUOTES, 'UTF-8');
$lockedDatesJson = htmlspecialchars(json_encode(array_values($locked_dates ?? [])), ENT_QUOTES, 'UTF-8');
?>

<section class="villa-hero-banner" style="background-image: url('<?= $villaCover ?>');">
  <div class="container villa-hero-inner">
    <div class="row">
      <div class="col-lg-9">
        <span class="villa-eyebrow">
          <i class="bi bi-gem" aria-hidden="true"></i> Exclusive Private Villa Collection
        </span>
        <h1 class="villa-hero-title"><?= $villaName ?></h1>
        <p class="villa-hero-subtitle"><?= $villaSubtitle ?></p>
        <div class="villa-hero-pills">
          <span class="villa-hero-pill"><i class="bi bi-house-heart" aria-hidden="true"></i> 1 Exclusive Unit</span>
          <span class="villa-hero-pill"><i class="bi bi-people" aria-hidden="true"></i> Up to <?= (int) $base_adult_capacity ?> Adults Included</span>
          <span class="villa-hero-pill"><i class="bi bi-calendar-check" aria-hidden="true"></i> Min. H+3 Advance Booking</span>
          <span class="villa-hero-pill"><i class="bi bi-water" aria-hidden="true"></i> Private Pool &amp; Living Pavilion</span>
        </div>
      </div>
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
    <?php if (!empty($flash_error)): ?>
      <div class="villa-callout villa-callout-danger mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
        <div><?= htmlspecialchars((string) $flash_error, ENT_QUOTES, 'UTF-8') ?></div>
      </div>
    <?php endif; ?>

    <div class="row g-4 align-items-start">
      <!-- Left Column: Showcase, Live Calendar, About, Area, Facilities -->
      <div class="col-lg-8">
        <!-- Villa Photo Gallery Showcase -->
        <?php $villaGallery = (!empty($villa['gallery']) && is_array($villa['gallery'])) ? $villa['gallery'] : [$villa['cover_image']]; ?>
        <div class="villa-showcase-img-wrap">
          <div id="villaLandingCarousel" class="carousel slide" data-bs-ride="false">
            <div class="carousel-inner">
              <?php foreach ($villaGallery as $gIdx => $gUrl): ?>
                <div class="carousel-item <?= $gIdx === 0 ? 'active' : '' ?>">
                  <img
                    src="<?= htmlspecialchars((string) $gUrl, ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= $villaName ?> — Photo <?= $gIdx + 1 ?>"
                    class="villa-showcase-img"
                  >
                </div>
              <?php endforeach; ?>
            </div>
            <?php if (count($villaGallery) > 1): ?>
              <button class="carousel-control-prev" type="button" data-bs-target="#villaLandingCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous photo</span>
              </button>
              <button class="carousel-control-next" type="button" data-bs-target="#villaLandingCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next photo</span>
              </button>
              <span class="villa-photo-badge">
                <i class="bi bi-images me-1" aria-hidden="true"></i><?= count($villaGallery) ?> Photos
              </span>
            <?php endif; ?>
          </div>
          <?php if (count($villaGallery) > 1): ?>
            <div class="villa-thumb-strip" role="group" aria-label="Select villa photo">
              <?php foreach ($villaGallery as $gIdx => $gUrl): ?>
                <button
                  type="button"
                  class="villa-thumb-btn <?= $gIdx === 0 ? 'is-active' : '' ?>"
                  data-bs-target="#villaLandingCarousel"
                  data-bs-slide-to="<?= $gIdx ?>"
                  aria-label="View photo <?= $gIdx + 1 ?>"
                >
                  <img src="<?= htmlspecialchars((string) $gUrl, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy">
                </button>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>

        <!-- Live Availability Calendar (from GET booking_villa/calendar) -->
        <section class="villa-card" aria-labelledby="villaCalendarHeading">
          <div class="villa-card-header">
            <div>
              <h2 id="villaCalendarHeading" class="villa-card-title">
                <i class="bi bi-calendar3 me-2 text-warning" aria-hidden="true"></i>Villa Availability Calendar
              </h2>
              <p class="villa-hint mt-1">
                Click an available check-in date and check-out date below. Booked dates are locked in real time.
              </p>
            </div>
            <span class="badge bg-dark-subtle text-dark px-3 py-2 rounded-pill">
              <?= count($locked_dates ?? []) ?> Locked Date<?= count($locked_dates ?? []) === 1 ? '' : 's' ?>
            </span>
          </div>

          <div id="villaInteractiveCalendar" class="villa-calendar-wrapper">
            <div class="villa-cal-header">
              <button type="button" id="villaCalPrev" class="villa-cal-nav-btn" aria-label="Previous month">
                <i class="bi bi-chevron-left" aria-hidden="true"></i>
              </button>
              <h3 id="villaCalMonthTitle" class="villa-cal-month-title" aria-live="polite"></h3>
              <button type="button" id="villaCalNext" class="villa-cal-nav-btn" aria-label="Next month">
                <i class="bi bi-chevron-right" aria-hidden="true"></i>
              </button>
            </div>

            <div class="villa-cal-weekdays" aria-hidden="true">
              <div class="villa-cal-weekday">Sun</div>
              <div class="villa-cal-weekday">Mon</div>
              <div class="villa-cal-weekday">Tue</div>
              <div class="villa-cal-weekday">Wed</div>
              <div class="villa-cal-weekday">Thu</div>
              <div class="villa-cal-weekday">Fri</div>
              <div class="villa-cal-weekday">Sat</div>
            </div>

            <div id="villaCalGrid" class="villa-cal-grid" role="group" aria-label="Calendar dates"></div>

            <div class="villa-cal-legend">
              <span class="villa-cal-legend-item"><span class="villa-cal-swatch available"></span> Available</span>
              <span class="villa-cal-legend-item"><span class="villa-cal-swatch selected"></span> Selected Stay</span>
              <span class="villa-cal-legend-item"><span class="villa-cal-swatch locked"></span> Booked / Locked</span>
              <span class="villa-cal-legend-item"><span class="villa-cal-swatch leadtime"></span> Unavailable (&lt; H+3)</span>
            </div>
          </div>
        </section>

        <!-- About & Location Summary -->
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <section class="villa-card h-100 mb-0">
              <div class="villa-card-header">
                <h2 class="villa-card-title">About <?= $villaName ?></h2>
                <button type="button" class="villa-link-btn" data-villa-dialog-open="villaAboutDialog">
                  Read More
                </button>
              </div>
              <p class="mb-0 text-secondary" style="line-height: 1.65;">
                <?= htmlspecialchars(mb_strimwidth($villaDesc, 0, 175, '...'), ENT_QUOTES, 'UTF-8') ?>
              </p>
            </section>
          </div>

          <div class="col-md-6">
            <section class="villa-card h-100 mb-0">
              <div class="villa-card-header">
                <h2 class="villa-card-title">In The Area</h2>
                <button type="button" class="villa-link-btn" data-villa-dialog-open="villaAreaDialog">
                  Read More
                </button>
              </div>
              <p class="mb-0 text-secondary" style="line-height: 1.65;">
                <?= htmlspecialchars(mb_strimwidth($villaArea, 0, 175, '...'), ENT_QUOTES, 'UTF-8') ?>
              </p>
            </section>
          </div>
        </div>

        <!-- Nearby Attractions -->
        <section class="villa-card">
          <div class="villa-card-header">
            <h2 class="villa-card-title">
              <i class="bi bi-geo-alt-fill me-2 text-danger" aria-hidden="true"></i>Nearest Landmarks — Tanah Lot
            </h2>
            <a href="<?= $villaMapsUrl ?>" target="_blank" rel="noopener noreferrer" class="villa-link-btn">
              Open Maps <i class="bi bi-box-arrow-up-right ms-1" aria-hidden="true"></i>
            </a>
          </div>
          <p class="villa-hint mb-3"><?= htmlspecialchars((string) ($villa['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
          <div class="villa-nearby-list">
            <?php foreach (($villa['nearby'] ?? []) as $spot): ?>
              <span class="villa-nearby-chip">
                <i class="bi bi-pin-map text-warning" aria-hidden="true"></i>
                <?= htmlspecialchars((string) $spot, ENT_QUOTES, 'UTF-8') ?>
              </span>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Villa Facilities & Optional Add-ons -->
        <section class="villa-card">
          <div class="villa-card-header">
            <h2 class="villa-card-title">Villa Facilities &amp; Services</h2>
          </div>
          <ul class="villa-facilities-grid">
            <?php foreach (($villa['facilities'] ?? []) as $fac): ?>
              <li class="villa-facility-item">
                <img src="<?= base_url('asset/img/icons/' . rawurlencode((string) $fac['icon'])) ?>" alt="" width="26" height="26">
                <span><?= htmlspecialchars((string) $fac['label'], ENT_QUOTES, 'UTF-8') ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </section>
      </div>

      <!-- Right Column: Sticky Check Availability Search Widget -->
      <aside class="col-lg-4 villa-sticky-aside">
        <div class="villa-booking-box">
          <div class="villa-booking-box-header">
            <h2 id="villaSearchHeading">Check Villa Availability</h2>
            <p>Instant verification for your private stay in Tanah Lot</p>
          </div>
          <div class="villa-booking-box-body">
            <search>
              <form
                id="villaSearchForm"
                method="post"
                action="<?= base_url('villa/availability') ?>"
                aria-labelledby="villaSearchHeading"
                data-villa-validated
              >
                <?= csrf_field() ?>
                <div class="villa-unit-lock">
                  <span>
                    <i class="bi bi-house-check-fill me-1 text-warning" aria-hidden="true"></i>
                    <strong>Villa Unit</strong>
                  </span>
                  <span class="badge bg-dark text-white">1 Exclusive Unit</span>
                  <input type="hidden" name="room_count" value="1">
                </div>

                <div class="row g-2 mb-2">
                  <div class="col-6">
                    <div class="villa-field mb-2">
                      <label for="villaStartDate">Check-In</label>
                      <span id="villaStartHint" class="villa-hint">Min. <?= htmlspecialchars((string) $min_checkin_date, ENT_QUOTES, 'UTF-8') ?></span>
                      <input
                        type="text"
                        id="villaStartDate"
                        name="start_date"
                        class="villa-input villa-date-pick"
                        value="<?= htmlspecialchars((string) $default_start_date, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="off"
                        inputmode="numeric"
                        aria-describedby="villaStartHint"
                        data-error="villaStartDateError"
                      >
                      <div id="villaStartDateError" class="villa-error-msg">
                        <span role="img" aria-label="Error">❌</span> Select a valid check-in date (YYYY-MM-DD).
                      </div>
                    </div>
                  </div>
                  <div class="col-6">
                    <div class="villa-field mb-2">
                      <label for="villaEndDate">Check-Out</label>
                      <span id="villaEndHint" class="villa-hint">Min. 1 night</span>
                      <input
                        type="text"
                        id="villaEndDate"
                        name="end_date"
                        class="villa-input villa-date-pick"
                        value="<?= htmlspecialchars((string) $default_end_date, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        autocomplete="off"
                        inputmode="numeric"
                        aria-describedby="villaEndHint"
                        data-error="villaEndDateError"
                      >
                      <div id="villaEndDateError" class="villa-error-msg">
                        <span role="img" aria-label="Error">❌</span> Select a check-out date after check-in.
                      </div>
                    </div>
                  </div>
                </div>

                <p id="villaNightSummary" class="small fw-semibold text-secondary mb-3" aria-live="polite"></p>

                <div class="mb-3">
                  <div class="villa-stepper-row">
                    <div class="villa-stepper-meta">
                      <label for="villaAdultInput" class="villa-stepper-label">Adult(s)</label>
                      <span class="villa-stepper-sub">Up to <?= (int) $base_adult_capacity ?> included (&gt;<?= (int) $base_adult_capacity ?>: +Rp 100.000/org/night)</span>
                    </div>
                    <div class="villa-stepper">
                      <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease adults">&minus;</button>
                      <input
                        type="number"
                        id="villaAdultInput"
                        name="adult"
                        class="villa-stepper-input"
                        min="1"
                        max="15"
                        value="<?= (int) $default_adult ?>"
                        required
                      >
                      <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase adults">+</button>
                    </div>
                  </div>

                  <div class="villa-stepper-row">
                    <div class="villa-stepper-meta">
                      <label for="villaChildrenInput" class="villa-stepper-label">Children</label>
                      <span class="villa-stepper-sub">Under 10 years old</span>
                    </div>
                    <div class="villa-stepper">
                      <button type="button" class="villa-stepper-btn" data-step="-1" aria-label="Decrease children">&minus;</button>
                      <input
                        type="number"
                        id="villaChildrenInput"
                        name="children"
                        class="villa-stepper-input"
                        min="0"
                        max="10"
                        value="<?= (int) $default_children ?>"
                      >
                      <button type="button" class="villa-stepper-btn" data-step="1" aria-label="Increase children">+</button>
                    </div>
                  </div>
                </div>

                <div id="villaAdultSurchargeNotice" class="villa-callout villa-callout-warn d-none" role="status" aria-live="polite"></div>

                <div id="villaDateError" class="villa-callout villa-callout-danger d-none" role="alert" aria-live="assertive"></div>

                <div class="villa-callout villa-callout-info mb-3">
                  <i class="bi bi-clock-history mt-1" aria-hidden="true"></i>
                  <span>Check-in requires at least <strong>3 days advance notice (H+3)</strong>. Add-ons (breakfast, extra bed, airport transfer) can be customized on the next step.</span>
                </div>

                <button type="submit" class="btn-villa-primary">
                  <i class="bi bi-search" aria-hidden="true"></i> Check Availability
                </button>
              </form>
            </search>
          </div>
        </div>
      </aside>
    </div>
  </div>
</main>

<!-- Native <dialog>: About Anagata Villa -->
<dialog id="villaAboutDialog" class="villa-dialog" closedby="any" aria-labelledby="villaAboutDialogTitle">
  <div class="villa-dialog-header">
    <h1 id="villaAboutDialogTitle" class="villa-dialog-title">About <?= $villaName ?></h1>
    <button type="button" class="villa-dialog-close" data-villa-dialog-close aria-label="Close dialog">&times;</button>
  </div>
  <div class="villa-dialog-body">
    <p style="line-height: 1.7; text-align: justify;"><?= nl2br(htmlspecialchars($villaDesc, ENT_QUOTES, 'UTF-8')) ?></p>
    <hr>
    <h2 class="h6 fw-bold mb-2">Villa Stay Policies</h2>
    <ul class="mb-0 ps-3 text-secondary" style="line-height: 1.7;">
      <li>Exclusive 1-unit private villa booking (entire villa reserved for your group).</li>
      <li>Reservations must be made at least <strong>3 days prior to check-in (H+3)</strong>.</li>
      <li>Base villa occupancy includes up to <strong><?= (int) $base_adult_capacity ?> adult guests</strong>. Additional adults above <?= (int) $base_adult_capacity ?> incur Rp <?= number_format((int) $extra_adult_surcharge, 0, ',', '.') ?> / adult / night.</li>
      <li>Optional add-ons: Breakfast (Rp 100.000/pax), Extra Double Bed (Rp 400.000), Airport Transfer Avanza/Xpander (Rp 500.000, max 5 pax), and Airport Transfer Toyota Hiace (Rp 750.000, max 11 pax).</li>
    </ul>
  </div>
  <div class="villa-dialog-footer">
    <form method="dialog">
      <button type="submit" value="close" class="btn-villa-outline" autofocus>Close</button>
    </form>
  </div>
</dialog>

<!-- Native <dialog>: In The Area -->
<dialog id="villaAreaDialog" class="villa-dialog" closedby="any" aria-labelledby="villaAreaDialogTitle">
  <div class="villa-dialog-header">
    <h1 id="villaAreaDialogTitle" class="villa-dialog-title">In The Area — Tanah Lot, Bali</h1>
    <button type="button" class="villa-dialog-close" data-villa-dialog-close aria-label="Close dialog">&times;</button>
  </div>
  <div class="villa-dialog-body">
    <p style="line-height: 1.7; text-align: justify;"><?= nl2br(htmlspecialchars($villaArea, ENT_QUOTES, 'UTF-8')) ?></p>
    <p class="text-muted small mb-0">
      <i class="bi bi-geo-alt-fill text-danger me-1" aria-hidden="true"></i>
      <?= htmlspecialchars((string) ($villa['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
    </p>
  </div>
  <div class="villa-dialog-footer">
    <a href="<?= $villaMapsUrl ?>" target="_blank" rel="noopener noreferrer" class="btn-villa-outline">
      Open Google Maps
    </a>
    <form method="dialog">
      <button type="submit" value="close" class="btn-villa-outline" autofocus>Close</button>
    </form>
  </div>
</dialog>
