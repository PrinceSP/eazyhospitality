<?php
$currentMode = $mode ?? ($search_params['mode'] ?? 2);
$modeLabels = [1 => 'Airport Transfer', 2 => 'With Driver', 3 => 'Without Driver'];
$currentModeLabel = $modeLabels[$currentMode] ?? 'With Driver';
?>

<!-- Hero Banner -->
<div class="car-hero-banner" role="banner">
  <div class="car-hero-overlay">
    <img src="<?= base_url() ?>rentcar/car_rent_herobg.webp" alt="Premium car rental fleet in Bali" class="car-hero-img">
    <div class="container">
      <div class="car-hero-content">
        <h1 class="car-hero-tagline">Your Perfect Journey Starts Here</h1>
      </div>
    </div>
  </div>
</div>

<!-- Search Bar Section -->
<div class="car-search-section">
  <div class="container">
    <div class="car-search-card">
      <!-- Mode Selector (Radio Buttons) -->
      <fieldset class="car-mode-selector" role="radiogroup" aria-label="Rental type selection">
        <legend class="sr-only">Select rental type</legend>
        <label class="car-mode-radio <?= ($currentMode == 2) ? 'active' : '' ?>" for="mode_driver">
          <input type="radio" name="mode_visual" id="mode_driver" value="2" <?= ($currentMode == 2) ? 'checked' : '' ?>>
          <span class="car-mode-dot" aria-hidden="true"></span>
          With Driver
        </label>
        <label class="car-mode-radio <?= ($currentMode == 3) ? 'active' : '' ?>" for="mode_self">
          <input type="radio" name="mode_visual" id="mode_self" value="3" <?= ($currentMode == 3) ? 'checked' : '' ?>>
          <span class="car-mode-dot" aria-hidden="true"></span>
          Without Driver
        </label>
        <label class="car-mode-radio <?= ($currentMode == 1) ? 'active' : '' ?>" for="mode_airport">
          <input type="radio" name="mode_visual" id="mode_airport" value="1" <?= ($currentMode == 1) ? 'checked' : '' ?>>
          <span class="car-mode-dot" aria-hidden="true"></span>
          Airport Transfer
        </label>
      </fieldset>

      <!-- Search Form -->
      <form method="GET" action="<?= base_url('car_rental/search') ?>" id="carSearchForm">
        <input type="hidden" name="mode" id="rental_mode" value="<?= $currentMode ?>">
        <input type="hidden" name="pickup_lat" value="<?= $search_params['pickup_lat'] ?? '' ?>">
        <input type="hidden" name="pickup_long" value="<?= $search_params['pickup_long'] ?? '' ?>">

        <div class="car-search-fields">
          <!-- Fields for Mode 2 & 3 (With/Without Driver) -->
          <div class="car-search-row" id="searchFieldsDriver">
            <div class="car-field car-field-location">
              <label for="pickup_name_input">Pick-up Location</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <input type="text" id="pickup_name_input" name="pickup_name" placeholder="Ngurah Rai International Airport" value="<?= $search_params['pickup_name'] ?? '' ?>" required autocomplete="address-level2" aria-describedby="pickup_help">
              </div>
              <span id="pickup_help" class="sr-only">Start typing to search locations in Bali</span>
            </div>
            <div class="car-field car-field-days">
              <label for="rental_days">Days</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📅</span>
                <select id="rental_days" name="days" required>
                  <?php
                  $selected_days = isset($search_params['date_start'], $search_params['date_end']) ? max(1, (strtotime($search_params['date_end']) - strtotime($search_params['date_start'])) / 86400) : 2;
                  for ($i = 1; $i <= 30; $i++):
                  ?>
                    <option value="<?= $i ?>" <?= $i == $selected_days ? 'selected' : '' ?>><?= $i ?> Day<?= $i > 1 ? 's' : '' ?></option>
                  <?php endfor; ?>
                </select>
              </div>
            </div>
            <div class="car-field car-field-time">
              <label for="pickup_time">Time</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">🕐</span>
                <select id="pickup_time" name="time" required>
                  <?php
                  $selected_time = $search_params['time'] ?? '10:00';
                  for ($h = 0; $h < 24; $h++) {
                    for ($m = 0; $m < 60; $m += 10) {
                      $time_str = sprintf("%02d:%02d", $h, $m);
                      $selected = ($time_str == $selected_time) ? 'selected' : '';
                      echo "<option value=\"$time_str\" $selected>$time_str</option>";
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="car-field car-field-date">
              <label for="pickup_date">Pick-up Date</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📆</span>
                <input type="text" id="pickup_date" class="date-pick" data-date-format="yyyy-mm-dd" name="date_start" value="<?= $search_params['date_start'] ?? date('Y-m-d') ?>" required>
              </div>
            </div>
            <input type="hidden" name="date_end" id="date_end_driver" value="<?= $search_params['date_end'] ?? date('Y-m-d', strtotime('+2 day')) ?>">
            <input type="hidden" name="pickup_detail" id="pickup_detail_hidden" value="<?= $search_params['pickup_detail'] ?? '' ?>">
          </div>

          <!-- Fields for Mode 1 (Airport Transfer) -->
          <div class="car-search-row" id="searchFieldsAirport" style="display: none;">
            <div class="car-field car-field-from">
              <label for="airport_from_input">From</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <input type="text" id="airport_from_input" name="airport_from" placeholder="City, Zip, Airport, Station etc." value="<?= ($currentMode == 1) ? ($search_params['pickup_name'] ?? '') : '' ?>" autocomplete="off">
              </div>
            </div>
            <div class="car-field-swap">
              <button type="button" class="car-swap-btn" aria-label="Swap pickup and dropoff locations">⇄</button>
            </div>
            <div class="car-field car-field-to">
              <label for="airport_to_input">To</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <input type="text" id="airport_to_input" name="airport_to" placeholder="City, Zip, Airport, Station etc." value="<?= ($currentMode == 1) ? ($search_params['pickup_detail'] ?? '') : '' ?>" autocomplete="off">
              </div>
            </div>
            <div class="car-field car-field-time">
              <label for="airport_time_input">Time</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">🕐</span>
                <select id="airport_time_input" name="airport_time" required>
                  <?php
                  $selected_airport_time = $search_params['airport_time'] ?? '10:00';
                  for ($h = 0; $h < 24; $h++) {
                    for ($m = 0; $m < 60; $m += 10) {
                      $time_str = sprintf("%02d:%02d", $h, $m);
                      $selected = ($time_str == $selected_airport_time) ? 'selected' : '';
                      echo "<option value=\"$time_str\" $selected>$time_str</option>";
                    }
                  }
                  ?>
                </select>
              </div>
            </div>
            <div class="car-field car-field-date">
              <label for="airport_date_input">Pick-up Date</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📆</span>
                <input type="text" id="airport_date_input" class="date-pick" data-date-format="yyyy-mm-dd" name="airport_date_start" value="<?= $search_params['date_start'] ?? date('Y-m-d') ?>">
              </div>
            </div>
          </div>

          <button type="submit" class="car-search-btn" aria-label="Search for available cars">Search Now</button>
        </div>
      </form>
    </div>
    <!-- Map Preview -->
    <div id="carSearchMap" class="car-map-preview" role="application" aria-label="Map showing selected pickup location" style="height: 220px; border-radius: 8px; margin-top: 16px; display: none;"></div>
  </div>
</div>

<!-- Car Results Grid -->
<main id="main-content" role="main">
  <div class="container" style="margin-top: 40px; margin-bottom: 60px;">
    <?php if (!empty($cars)): ?>
      <div class="car-results-grid">
        <?php foreach ($cars as $carIdx => $car):
          // Pick the thumbnail: prefer photo ending with '6' in filename, else first photo, else legacy image
          $carPhotos = (isset($car->photo) && is_array($car->photo)) ? $car->photo : [];
          $cardThumb = '';
          foreach ($carPhotos as $p) {
            if (preg_match('/_6\.(jpg|jpeg|png|webp)$/i', $p)) {
              $cardThumb = $p;
              break;
            }
          }
          if (!$cardThumb) $cardThumb = !empty($carPhotos) ? $carPhotos[0] : ($car->image ?? base_url('asset/img/villa.webp'));
        ?>
          <div class="car-card">
            <div class="car-card-image">
              <?php if (!empty($carPhotos)): ?>
                <img src="<?= $cardThumb ?>" alt="<?= $car->car_name ?>" class="car-img-clickable" data-car-index="<?= $carIdx ?>" role="button" tabindex="0" aria-label="View all photos of <?= htmlspecialchars($car->car_name) ?>" style="cursor:pointer;">
                <div class="car-image-badge">
                  <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"></path>
                    <circle cx="12" cy="13" r="4"></circle>
                  </svg>
                  <?= count($carPhotos) ?> Photos
                </div>
              <?php else: ?>
                <img src="<?= $cardThumb ?>" alt="<?= $car->car_name ?>">
              <?php endif; ?>
            </div>
            <div class="car-card-body">
              <span class="car-card-brand"><?= $car->brand ?? 'Toyota' ?></span>
              <h3 class="car-card-name"><?= $car->car_name ?></h3>
              <div class="car-card-specs">
                <div class="car-spec-row">
                  <span class="car-spec-label">Car Gear</span>
                  <span class="car-spec-sep">:</span>
                  <span class="car-spec-value"><?= $car->transmission ?? 'Automatic' ?></span>
                </div>
                <div class="car-spec-row">
                  <span class="car-spec-label">Fuel</span>
                  <span class="car-spec-sep">:</span>
                  <span class="car-spec-value"><?= $car->fuel ?? 'Solar' ?></span>
                </div>
                <div class="car-spec-row">
                  <span class="car-spec-label">Power</span>
                  <span class="car-spec-sep">:</span>
                  <span class="car-spec-value"><?= $car->cc ?? '2500' ?>cc</span>
                </div>
              </div>
              <div class="car-card-price-row">
                <span class="car-card-price">Rp<?= number_format($car->price ?? 0, 0, ',', '.') ?></span>
                <span class="car-card-mode-badge">
                  <i class="car-mode-badge-icon">ⓘ</i>
                  <?= $currentModeLabel ?>
                </span>
              </div>
            </div>
            <div class="car-card-footer">
              <a href="<?= base_url('car_rental/display_price/' . $car->id . '?' . http_build_query(array_merge($search_params, ['mode' => $currentMode]))) ?>" class="car-view-btn">View Car</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="car-empty-state">
        <p>
          <?php if (isset($search_params)): ?>
            No cars available for these dates/location. Please try another search.
          <?php else: ?>
            Please enter your rental details to find available cars.
          <?php endif; ?>
        </p>
      </div>
    <?php endif; ?>
  </div>
</main>

<!-- Photo Gallery Modal -->
<div id="carPhotoModal" class="car-modal-overlay" role="dialog" aria-modal="true" aria-label="Car photo gallery" style="display:none;">
  <div class="car-modal-backdrop"></div>
  <div class="car-modal-content">
    <button class="car-modal-close" aria-label="Close gallery">&times;</button>
    <h4 class="car-modal-title" id="carModalTitle"></h4>
    <div class="car-carousel">
      <div class="car-carousel-track" id="carCarouselTrack"></div>
      <button class="car-carousel-btn car-carousel-prev" aria-label="Previous photo">&#10094;</button>
      <button class="car-carousel-btn car-carousel-next" aria-label="Next photo">&#10095;</button>
    </div>
    <div class="car-carousel-dots" id="carCarouselDots"></div>
    <div class="car-carousel-counter" id="carCarouselCounter"></div>
  </div>
</div>

<!-- Car photos data for JS -->
<script>
  var carPhotosData = <?= json_encode(array_map(function ($c) {
                        return [
                          'name' => $c->car_name ?? 'Car',
                          'photos' => (isset($c->photo) && is_array($c->photo)) ? $c->photo : []
                        ];
                      }, $cars ?? [])) ?>;
</script>

<!-- Custom CSS for Car Rental Search Page -->
<style>
  /* ===== Hero Banner ===== */
  .car-hero-banner {
    background: linear-gradient(180deg, #516BF6 0%, rgba(4, 15, 71, 0.5) 100%);
    min-height: 480px;
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .car-hero-overlay {
    width: 100%;
    text-align: center;
    padding: 30px 0 20px;
  }

  .car-hero-content {
    position: relative;
  }

  .car-hero-img {
    max-height: 440px;
    width: 100%;
    object-fit: cover;
  }

  .car-hero-tagline {
    color: #fff;
    font-size: 20px;
    font-weight: 500;
    letter-spacing: 0.5px;
    margin-top: -20px;
    margin-bottom: 50px;
  }

  /* ===== Search Section ===== */
  .car-search-section {
    margin-top: -50px;
    position: relative;
    z-index: 10;
    margin-bottom: 20px;
  }

  .car-search-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.10);
    padding: 24px 28px;
  }

  /* ===== Mode Selector ===== */
  .car-mode-selector {
    display: flex;
    gap: 28px;
    margin-bottom: 20px;
  }

  .car-mode-radio {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    font-weight: 500;
    color: #333;
    cursor: pointer;
    margin: 0;
    user-select: none;
  }

  .car-mode-radio input[type="radio"] {
    display: none;
  }

  .car-mode-dot {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid #bbb;
    position: relative;
    flex-shrink: 0;
    transition: border-color 0.2s;
  }

  .car-mode-radio.active .car-mode-dot,
  .car-mode-radio input:checked+.car-mode-dot {
    border-color: #1a47c7;
  }

  .car-mode-radio.active .car-mode-dot::after,
  .car-mode-radio input:checked+.car-mode-dot::after {
    content: '';
    position: absolute;
    top: 3px;
    left: 3px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #1a47c7;
  }

  /* ===== Search Fields ===== */
  .car-search-fields {
    display: flex;
    align-items: flex-end;
    gap: 0;
  }

  .car-search-row {
    display: flex;
    align-items: flex-end;
    gap: 0;
    flex: 1;
  }

  .car-field {
    flex: 1;
    min-width: 0;
  }

  .car-field+.car-field {
    border-left: 1px solid #e0e0e0;
  }

  .car-field label {
    display: block;
    font-size: 11px;
    color: #888;
    margin-bottom: 4px;
    padding-left: 12px;
    font-weight: 400;
  }

  .car-field-input {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    min-height: 42px;
  }

  .car-field-icon {
    font-size: 16px;
    margin-right: 8px;
    flex-shrink: 0;
    font-style: normal;
  }

  .car-field-input input,
  .car-field-input select {
    border: none;
    outline: none;
    background: transparent;
    font-size: 14px;
    color: #222;
    width: 100%;
    font-weight: 500;
  }

  .car-field-input input::placeholder {
    color: #aaa;
    font-weight: 400;
  }

  .car-field-input input[type="time"] {
    width: 80px;
  }

  .car-field-input input[type="number"] {
    width: 60px;
  }

  /* Location field wider */
  .car-field-location,
  .car-field-from,
  .car-field-to {
    flex: 2.5;
  }

  .car-field-days {
    flex: 0.8;
  }

  .car-field-time {
    flex: 0.8;
  }

  .car-field-date {
    flex: 1.2;
  }

  /* Swap button */
  .car-field-swap {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 0 4px;
  }

  .car-swap-btn {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    border: 1px solid #ddd;
    background: #fff;
    cursor: pointer;
    font-size: 14px;
    color: #1a47c7;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
  }

  .car-swap-btn:hover {
    background: #e7f1ff;
    border-color: #1a47c7;
  }

  /* Search Button */
  .car-search-btn {
    background: #e67e22;
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 12px 28px;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
    margin-left: 16px;
    transition: background 0.2s;
    min-height: 42px;
  }

  .car-search-btn:hover {
    background: #d35400;
  }

  /* ===== Car Results Grid ===== */
  .car-results-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .car-card {
    background: #fff;
    border-radius: 10px;
    border: 1px solid #eee;
    overflow: hidden;
    transition: box-shadow 0.2s, transform 0.2s;
  }

  .car-card:hover {
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
  }

  .car-card-image {
    padding: 0;
    background: #fafafa;
    height: 200px;
    overflow: hidden;
    position: relative;
  }

  .car-image-badge {
    position: absolute;
    bottom: 12px;
    right: 12px;
    background: rgba(0, 0, 0, 0.65);
    color: #fff;
    padding: 6px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    pointer-events: none;
    backdrop-filter: blur(4px);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
  }

  .car-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }

  .car-card:hover .car-card-image img {
    transform: scale(1.05);
  }

  .car-card-body {
    padding: 16px 20px;
  }

  .car-card-brand {
    font-size: 12px;
    color: #e67e22;
    font-weight: 600;
    text-transform: capitalize;
  }

  .car-card-name {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a2e;
    margin: 2px 0 10px;
  }

  .car-card-specs {
    margin-bottom: 12px;
  }

  .car-spec-row {
    display: flex;
    font-size: 13px;
    color: #555;
    padding: 2px 0;
  }

  .car-spec-label {
    width: 70px;
    flex-shrink: 0;
    color: #777;
  }

  .car-spec-sep {
    margin: 0 6px;
    color: #bbb;
  }

  .car-spec-value {
    color: #333;
    font-weight: 500;
  }

  /* Price Row */
  .car-card-price-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 4px;
  }

  .car-card-price {
    font-size: 20px;
    font-weight: 800;
    color: #1a237e;
  }

  .car-card-mode-badge {
    font-size: 11px;
    color: #e67e22;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .car-mode-badge-icon {
    font-style: normal;
    font-size: 13px;
  }

  /* Card Footer */
  .car-card-footer {
    padding: 12px 20px 16px;
    border-top: 1px solid #f0f0f0;
  }

  .car-view-btn {
    display: block;
    text-align: center;
    padding: 10px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    color: #333;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s;
  }

  .car-view-btn:hover {
    border-color: #1a47c7;
    color: #1a47c7;
    background: #f5f8ff;
    text-decoration: none;
  }

  /* Empty State */
  .car-empty-state {
    text-align: center;
    padding: 60px 0;
  }

  .car-empty-icon {
    font-size: 56px;
    margin-bottom: 12px;
  }

  .car-empty-state p {
    color: #777;
    font-size: 15px;
  }

  /* ===== Responsive ===== */
  @media (max-width: 991px) {
    .car-results-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }

    .car-search-fields {
      flex-direction: column;
      gap: 0;
    }

    .car-search-row {
      flex-wrap: wrap;
      gap: 0;
    }

    .car-field {
      flex: 1 1 100%;
      border-left: none !important;
      border-bottom: 1px solid #e0e0e0;
    }

    .car-field-location,
    .car-field-from,
    .car-field-to {
      flex: 1 1 100%;
    }

    .car-field-days,
    .car-field-time,
    .car-field-date {
      flex: 1 1 33.33%;
    }

    .car-search-btn {
      width: 100%;
      margin-left: 0;
      margin-top: 12px;
    }
  }

  @media (max-width: 575px) {
    .car-results-grid {
      grid-template-columns: 1fr;
    }

    .car-mode-selector {
      flex-direction: column;
      gap: 10px;
    }

    .car-search-card {
      padding: 16px;
    }

    .car-hero-tagline {
      font-size: 15px;
    }

    .car-field-days,
    .car-field-time,
    .car-field-date {
      flex: 1 1 100%;
    }
  }

  /* ===== WCAG Utilities ===== */
  .sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border: 0;
  }

  fieldset.car-mode-selector {
    border: none;
    padding: 0;
    margin: 0 0 20px;
  }

  /* Focus indicators (WCAG 2.4.7) */
  .car-field-input input:focus-visible,
  .car-field-input select:focus-visible {
    outline: 2px solid #1a47c7;
    outline-offset: 1px;
    border-radius: 4px;
  }

  .car-mode-radio:focus-within .car-mode-dot {
    box-shadow: 0 0 0 3px rgba(26, 71, 199, 0.3);
  }

  .car-search-btn:focus-visible,
  .car-view-btn:focus-visible,
  .car-swap-btn:focus-visible {
    outline: 2px solid #1a47c7;
    outline-offset: 2px;
  }

  /* Map preview */
  .car-map-preview {
    border: 1px solid #e0e0e0;
    background: #f0f0f0;
  }

  /* ===== Photo Gallery Modal ===== */
  .car-modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: carModalFadeIn 0.25s ease;
  }

  @keyframes carModalFadeIn {
    from {
      opacity: 0;
    }

    to {
      opacity: 1;
    }
  }

  .car-modal-backdrop {
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.85);
  }

  .car-modal-content {
    position: relative;
    z-index: 1;
    width: 90vw;
    max-width: 800px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .car-modal-close {
    position: absolute;
    top: -12px;
    right: -12px;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
    z-index: 2;
  }

  .car-modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
  }

  .car-modal-title {
    color: #fff;
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 16px;
    text-align: center;
  }

  /* Carousel */
  .car-carousel {
    position: relative;
    width: 100%;
    overflow: hidden;
    border-radius: 12px;
    background: #111;
  }

  .car-carousel-track {
    display: flex;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    will-change: transform;
  }

  .car-carousel-track img {
    width: 100%;
    flex-shrink: 0;
    object-fit: contain;
    max-height: 65vh;
    background: #111;
    user-select: none;
    -webkit-user-drag: none;
  }

  .car-carousel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: none;
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(4px);
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, transform 0.15s;
    z-index: 2;
  }

  .car-carousel-btn:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-50%) scale(1.08);
  }

  .car-carousel-prev {
    left: 12px;
  }

  .car-carousel-next {
    right: 12px;
  }

  /* Dots */
  .car-carousel-dots {
    display: flex;
    gap: 8px;
    margin-top: 14px;
    justify-content: center;
  }

  .car-carousel-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    border: none;
    cursor: pointer;
    padding: 0;
    transition: background 0.2s, transform 0.2s;
  }

  .car-carousel-dot.active {
    background: #fff;
    transform: scale(1.25);
  }

  .car-carousel-dot:hover:not(.active) {
    background: rgba(255, 255, 255, 0.6);
  }

  /* Counter */
  .car-carousel-counter {
    color: rgba(255, 255, 255, 0.6);
    font-size: 13px;
    margin-top: 8px;
  }

  /* Click hint on card image */
  .car-img-clickable {
    transition: transform 0.2s, box-shadow 0.2s;
  }

  .car-img-clickable:hover {
    transform: scale(1.04);
  }

  .car-img-clickable:focus-visible {
    outline: 2px solid #1a47c7;
    outline-offset: 2px;
  }

  @media (max-width: 575px) {
    .car-modal-content {
      width: 96vw;
    }

    .car-carousel-btn {
      width: 36px;
      height: 36px;
      font-size: 16px;
    }

    .car-carousel-prev {
      left: 6px;
    }

    .car-carousel-next {
      right: 6px;
    }
  }
</style>

<script>
  // ===== Mode Switching (keyboard + click accessible) =====
  document.querySelectorAll('.car-mode-radio').forEach(function(label) {
    label.addEventListener('click', handleModeSwitch);
    // WCAG: allow Enter/Space on label to trigger switch
    label.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        handleModeSwitch.call(this);
      }
    });
  });

  function handleModeSwitch() {
    var radio = this.querySelector('input[type="radio"]');
    radio.checked = true;
    document.querySelectorAll('.car-mode-radio').forEach(function(l) {
      l.classList.remove('active');
      l.setAttribute('aria-checked', 'false');
    });
    this.classList.add('active');
    this.setAttribute('aria-checked', 'true');
    document.getElementById('rental_mode').value = radio.value;

    var driverFields = document.getElementById('searchFieldsDriver');
    var airportFields = document.getElementById('searchFieldsAirport');

    if (radio.value === '1') {
      driverFields.style.display = 'none';
      airportFields.style.display = 'flex';
      driverFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
      airportFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = false;
      });
    } else {
      driverFields.style.display = 'flex';
      airportFields.style.display = 'none';
      airportFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
      driverFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = false;
      });
    }
  }

  // ===== Init on page load =====
  (function() {
    var currentMode = document.getElementById('rental_mode').value;
    var driverFields = document.getElementById('searchFieldsDriver');
    var airportFields = document.getElementById('searchFieldsAirport');
    if (currentMode === '1') {
      driverFields.style.display = 'none';
      airportFields.style.display = 'flex';
      driverFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
    } else {
      airportFields.style.display = 'none';
      airportFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
    }
  })();

  // ===== Form Submission: validate location, calculate end date / copy airport fields =====
  document.getElementById('carSearchForm').addEventListener('submit', function(e) {
    var mode = document.getElementById('rental_mode').value;
    var latField = this.querySelector('[name="pickup_lat"]');
    var lngField = this.querySelector('[name="pickup_long"]');
    if (mode === '1') {
      var form = this;
      var fromInput = form.querySelector('[name="airport_from"]');
      var toInput = form.querySelector('[name="airport_to"]');
      var dateInput = form.querySelector('[name="airport_date_start"]');
      var pickupNameField = form.querySelector('#searchFieldsDriver [name="pickup_name"]');
      if (pickupNameField) pickupNameField.disabled = true;
      var addHidden = function(name, val) {
        var existing = form.querySelector('input[name="' + name + '"]:not([disabled])');
        if (!existing) {
          var input = document.createElement('input');
          input.type = 'hidden';
          input.name = name;
          input.value = val;
          form.appendChild(input);
        } else {
          existing.value = val;
        }
      };
      addHidden('pickup_name', fromInput.value);
      addHidden('pickup_detail', toInput.value);
      addHidden('date_start', dateInput.value);
      addHidden('date_end', dateInput.value);
      // Validate that lat/long were populated from autocomplete
      var latField = form.querySelector('[name="pickup_lat"]');
      var lngField = form.querySelector('[name="pickup_long"]');
      if (!latField.value || latField.value === '0' || !lngField.value || lngField.value === '0') {
        e.preventDefault();
        alert('Please select an exact location from the autocomplete suggestions.');
        fromInput.focus();
        return false;
      }
    } else {
      // Validate that lat/long were populated from autocomplete (Modes 2 & 3)
      if (!latField.value || latField.value === '0' || !lngField.value || lngField.value === '0') {
        e.preventDefault();
        alert('Please select an exact location from the autocomplete suggestions.');
        document.getElementById('pickup_name_input').focus();
        return false;
      }
      var daysInput = document.querySelector('#searchFieldsDriver [name="days"]');
      var startInput = document.querySelector('#searchFieldsDriver [name="date_start"]');
      var endDateInput = document.getElementById('date_end_driver');
      if (daysInput && startInput && endDateInput) {
        var startDate = new Date(startInput.value);
        var days = parseInt(daysInput.value) || 1;
        startDate.setDate(startDate.getDate() + days);
        endDateInput.value = startDate.getFullYear() + '-' +
          String(startDate.getMonth() + 1).padStart(2, '0') + '-' +
          String(startDate.getDate()).padStart(2, '0');
      }
    }
  });

  // ===== Swap Locations (keyboard accessible) =====
  document.querySelector('.car-swap-btn').addEventListener('click', swapLocations);
  document.querySelector('.car-swap-btn').addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      swapLocations();
    }
  });

  function swapLocations() {
    var fromInput = document.querySelector('[name="airport_from"]');
    var toInput = document.querySelector('[name="airport_to"]');
    if (fromInput && toInput) {
      var temp = fromInput.value;
      fromInput.value = toInput.value;
      toInput.value = temp;
      // Swap lat/long too if stored
      if (window._fromLatLng && window._toLatLng) {
        var tmpLoc = window._fromLatLng;
        window._fromLatLng = window._toLatLng;
        window._toLatLng = tmpLoc;
        document.querySelector('[name="pickup_lat"]').value = window._fromLatLng.lat;
        document.querySelector('[name="pickup_long"]').value = window._fromLatLng.lng;
      }
    }
  }
</script>

<!-- Photo Gallery Modal JS -->
<script>
  (function() {
    var modal = document.getElementById('carPhotoModal');
    var track = document.getElementById('carCarouselTrack');
    var dotsContainer = document.getElementById('carCarouselDots');
    var counter = document.getElementById('carCarouselCounter');
    var titleEl = document.getElementById('carModalTitle');
    var prevBtn = modal.querySelector('.car-carousel-prev');
    var nextBtn = modal.querySelector('.car-carousel-next');
    var currentSlide = 0;
    var totalSlides = 0;
    var autoTimer = null;
    var AUTO_INTERVAL = 5000;

    function openGallery(carIndex) {
      var data = carPhotosData[carIndex];
      if (!data || !data.photos || data.photos.length === 0) return;

      titleEl.textContent = data.name;
      track.innerHTML = '';
      dotsContainer.innerHTML = '';
      totalSlides = data.photos.length;
      currentSlide = 0;

      data.photos.forEach(function(photoUrl, i) {
        var img = document.createElement('img');
        img.src = photoUrl;
        img.alt = data.name + ' - Photo ' + (i + 1);
        img.loading = 'lazy';
        track.appendChild(img);

        var dot = document.createElement('button');
        dot.className = 'car-carousel-dot' + (i === 0 ? ' active' : '');
        dot.setAttribute('aria-label', 'Go to photo ' + (i + 1));
        dot.addEventListener('click', function() {
          goTo(i);
          resetAuto();
        });
        dotsContainer.appendChild(dot);
      });

      updateCounter();
      updateTrack();
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      startAuto();
      modal.querySelector('.car-modal-close').focus();
    }

    function closeGallery() {
      modal.style.display = 'none';
      document.body.style.overflow = '';
      stopAuto();
    }

    function goTo(index) {
      currentSlide = ((index % totalSlides) + totalSlides) % totalSlides;
      updateTrack();
      updateDots();
      updateCounter();
    }

    function updateTrack() {
      track.style.transform = 'translateX(-' + (currentSlide * 100) + '%)';
    }

    function updateDots() {
      var dots = dotsContainer.querySelectorAll('.car-carousel-dot');
      dots.forEach(function(d, i) {
        d.classList.toggle('active', i === currentSlide);
      });
    }

    function updateCounter() {
      counter.textContent = (currentSlide + 1) + ' / ' + totalSlides;
    }

    function startAuto() {
      stopAuto();
      autoTimer = setInterval(function() {
        goTo(currentSlide + 1);
      }, AUTO_INTERVAL);
    }

    function stopAuto() {
      if (autoTimer) {
        clearInterval(autoTimer);
        autoTimer = null;
      }
    }

    function resetAuto() {
      stopAuto();
      startAuto();
    }

    // Nav buttons
    prevBtn.addEventListener('click', function() {
      goTo(currentSlide - 1);
      resetAuto();
    });
    nextBtn.addEventListener('click', function() {
      goTo(currentSlide + 1);
      resetAuto();
    });

    // Close handlers
    modal.querySelector('.car-modal-close').addEventListener('click', closeGallery);
    modal.querySelector('.car-modal-backdrop').addEventListener('click', closeGallery);

    // Keyboard nav
    document.addEventListener('keydown', function(e) {
      if (modal.style.display !== 'flex') return;
      if (e.key === 'Escape') closeGallery();
      if (e.key === 'ArrowLeft') {
        goTo(currentSlide - 1);
        resetAuto();
      }
      if (e.key === 'ArrowRight') {
        goTo(currentSlide + 1);
        resetAuto();
      }
    });

    // Touch swipe support
    var touchStartX = 0;
    track.addEventListener('touchstart', function(e) {
      touchStartX = e.touches[0].clientX;
      stopAuto();
    }, {
      passive: true
    });
    track.addEventListener('touchend', function(e) {
      var diff = touchStartX - e.changedTouches[0].clientX;
      if (Math.abs(diff) > 50) {
        if (diff > 0) goTo(currentSlide + 1);
        else goTo(currentSlide - 1);
      }
      startAuto();
    }, {
      passive: true
    });

    // Click handlers on car images
    document.querySelectorAll('.car-img-clickable').forEach(function(img) {
      img.addEventListener('click', function() {
        openGallery(parseInt(this.dataset.carIndex));
      });
      img.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openGallery(parseInt(this.dataset.carIndex));
        }
      });
    });
  })();
</script>

<!-- Google Maps Places Autocomplete (degrades gracefully if API billing not enabled) -->
<script>
  var _carMap = null;
  var _carMarker = null;
  var _mapsApiLoaded = false;

  function initCarMaps() {
    _mapsApiLoaded = true;
    try {
      var autocompleteOptions = {
        types: ['establishment', 'geocode'],
        componentRestrictions: {
          country: 'id'
        },
        fields: ['formatted_address', 'geometry', 'name']
      };

      // --- Pickup Location (Modes 2 & 3) ---
      var pickupInput = document.getElementById('pickup_name_input');
      if (pickupInput) {
        var pickupAC = new google.maps.places.Autocomplete(pickupInput, autocompleteOptions);
        pickupAC.addListener('place_changed', function() {
          var place = pickupAC.getPlace();
          if (place.geometry) {
            document.querySelector('[name="pickup_lat"]').value = place.geometry.location.lat();
            document.querySelector('[name="pickup_long"]').value = place.geometry.location.lng();
            showMapPin(place.geometry.location.lat(), place.geometry.location.lng(), place.name || place.formatted_address);
          }
        });
      }

      // --- Airport From (Mode 1) ---
      var fromInput = document.getElementById('airport_from_input');
      if (fromInput) {
        var fromAC = new google.maps.places.Autocomplete(fromInput, autocompleteOptions);
        fromAC.addListener('place_changed', function() {
          var place = fromAC.getPlace();
          if (place.geometry) {
            window._fromLatLng = {
              lat: place.geometry.location.lat(),
              lng: place.geometry.location.lng()
            };
            document.querySelector('[name="pickup_lat"]').value = place.geometry.location.lat();
            document.querySelector('[name="pickup_long"]').value = place.geometry.location.lng();
            showMapPin(place.geometry.location.lat(), place.geometry.location.lng(), place.name || place.formatted_address);
          }
        });
      }

      // --- Airport To (Mode 1) ---
      var toInput = document.getElementById('airport_to_input');
      if (toInput) {
        var toAC = new google.maps.places.Autocomplete(toInput, autocompleteOptions);
        toAC.addListener('place_changed', function() {
          var place = toAC.getPlace();
          if (place.geometry) {
            window._toLatLng = {
              lat: place.geometry.location.lat(),
              lng: place.geometry.location.lng()
            };
            document.getElementById('pickup_detail_hidden').value = place.formatted_address || place.name;
          }
        });
      }

      console.log('[Car Rental] Google Maps Places Autocomplete initialized successfully.');
    } catch (err) {
      console.warn('[Car Rental] Google Maps failed to initialize. Location fields will work as plain text inputs.', err);
    }
  }

  function showMapPin(lat, lng, title) {
    var mapEl = document.getElementById('carSearchMap');
    if (!mapEl || !_mapsApiLoaded) return;
    mapEl.style.display = 'block';
    var pos = {
      lat: lat,
      lng: lng
    };
    if (!_carMap) {
      _carMap = new google.maps.Map(mapEl, {
        zoom: 14,
        center: pos,
        fullscreenControl: false,
        streetViewControl: false,
        mapTypeControl: false
      });
      _carMarker = new google.maps.Marker({
        position: pos,
        map: _carMap,
        title: title
      });
    } else {
      _carMap.setCenter(pos);
      _carMarker.setPosition(pos);
      _carMarker.setTitle(title);
    }
  }

  // Fallback: if API fails to load, log a warning
  window.gm_authFailure = function() {
    console.warn('[Car Rental] Google Maps API authentication failed. Billing may not be enabled. Location fields will work as plain text inputs.');
  };
</script>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= $google_maps_api_key ?? '' ?>&libraries=places&v=weekly&callback=initCarMaps" async defer onerror="console.warn('[Car Rental] Google Maps script failed to load.')"></script>