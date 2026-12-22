<?php
// EXPERIMENTAL TOGGLE: Set to false to revert back to normal Google Maps autocomplete search for all locations.
$experimental_lock_locations = true;
$locked_locations_list = [
  [
    'name' => 'I Gusti Ngurah Rai International Airport',
    'lat'  => '-8.748169',
    'lng'  => '115.167172'
  ],
  [
    'name' => 'Anagata Tanjung Benoa Bali',
    'lat'  => '-8.761895',
    'lng'  => '115.221664'
  ],
  [
    'name' => 'Eazy Carwash',
    'lat'  => '-8.670458',
    'lng'  => '115.170425'
  ]
];

$currentMode = $mode ?? ($search_params['mode'] ?? 1);
$modeLabels = [1 => 'With Driver', 2 => 'Without Driver', 3 => 'Airport Transfer'];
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
        <label class="car-mode-radio <?= ($currentMode == 1) ? 'active' : '' ?>" for="mode_driver">
          <input type="radio" name="mode_visual" id="mode_driver" value="1" <?= ($currentMode == 1) ? 'checked' : '' ?>>
          <span class="car-mode-dot" aria-hidden="true"></span>
          With Driver
        </label>
        <label class="car-mode-radio <?= ($currentMode == 2) ? 'active' : '' ?>" for="mode_self">
          <input type="radio" name="mode_visual" id="mode_self" value="2" <?= ($currentMode == 2) ? 'checked' : '' ?>>
          <span class="car-mode-dot" aria-hidden="true"></span>
          Without Driver
        </label>
        <label class="car-mode-radio <?= ($currentMode == 3) ? 'active' : '' ?>" for="mode_airport">
          <input type="radio" name="mode_visual" id="mode_airport" value="3" <?= ($currentMode == 3) ? 'checked' : '' ?>>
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
          <!-- Fields for Mode 1 & 2 (With/Without Driver) -->
          <div class="car-search-row" id="searchFieldsDriver">
            <div class="car-field car-field-location">
              <label for="pickup_name_input">Pick-up Location</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <?php if ($experimental_lock_locations): ?>
                  <select id="pickup_name_input" name="pickup_name" class="experimental-location-select" data-target-lat="pickup_lat" data-target-lng="pickup_long" required>
                    <option value="">Select location</option>
                    <?php foreach ($locked_locations_list as $loc): ?>
                      <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($search_params['pickup_name'] ?? '') == $loc['name']) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <input type="text" id="pickup_name_input" name="pickup_name" placeholder="Ngurah Rai International Airport" value="<?= $search_params['pickup_name'] ?? '' ?>" required autocomplete="address-level2" aria-describedby="pickup_help">
                <?php endif; ?>
              </div>
              <span id="pickup_help" class="sr-only">Start typing to search locations in Bali</span>
            </div>
            <div class="car-field car-field-days">
              <label for="rental_days">Days</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📅</span>
                <select id="rental_days" name="days" required>
                  <?php
                  $selected_days = isset($search_params['days']) && (int) $search_params['days'] > 0
                    ? (int) $search_params['days']
                    : (isset($search_params['date_start'], $search_params['date_end'])
                      ? max(1, (int) round((strtotime($search_params['date_end']) - strtotime($search_params['date_start'])) / 86400) + ($currentMode == 2 ? 0 : 1))
                      : 2);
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
                    for ($m = 0; $m < 60; $m += 30) {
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
            <input type="hidden" name="date_end" id="date_end_driver" value="<?= $search_params['date_end'] ?? date('Y-m-d', strtotime('+1 day')) ?>">
            <input type="hidden" name="pickup_detail" id="pickup_detail_hidden" value="<?= $search_params['pickup_detail'] ?? '' ?>">
          </div>

          <!-- Fields for Mode 3 (Airport Transport) -->
          <div class="car-search-row" id="searchFieldsAirport" style="display: none;">
            <div class="car-field car-field-from">
              <label for="airport_from_input">From</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <?php if ($experimental_lock_locations): ?>
                  <select id="airport_from_input" name="airport_from" class="experimental-location-select" data-target-lat="pickup_lat" data-target-lng="pickup_long">
                    <option value="">Select location</option>
                    <?php foreach ($locked_locations_list as $loc): ?>
                      <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($currentMode == 3) && (($search_params['from'] ?? $search_params['airport_from'] ?? $search_params['pickup_name'] ?? '') == $loc['name'])) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <input type="text" id="airport_from_input" name="airport_from" placeholder="City, Zip, Airport, Station etc." value="<?= ($currentMode == 3) ? htmlspecialchars($search_params['from'] ?? $search_params['airport_from'] ?? $search_params['pickup_name'] ?? '') : '' ?>" autocomplete="off">
                <?php endif; ?>
              </div>
            </div>
            <div class="car-field-swap">
              <button type="button" class="car-swap-btn" aria-label="Swap pickup and dropoff locations">⇄</button>
            </div>
            <div class="car-field car-field-to">
              <label for="airport_to_input">To</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">📍</span>
                <?php if ($experimental_lock_locations): ?>
                  <select id="airport_to_input" name="airport_to" class="experimental-location-select">
                    <option value="">Select location</option>
                    <?php foreach ($locked_locations_list as $loc): ?>
                      <option value="<?= htmlspecialchars($loc['name']) ?>" data-lat="<?= $loc['lat'] ?>" data-lng="<?= $loc['lng'] ?>" <?= (($currentMode == 3) && (($search_params['to'] ?? $search_params['airport_to'] ?? $search_params['pickup_detail'] ?? '') == $loc['name'])) ? 'selected' : '' ?>><?= htmlspecialchars($loc['name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                <?php else: ?>
                  <input type="text" id="airport_to_input" name="airport_to" placeholder="City, Zip, Airport, Station etc." value="<?= ($currentMode == 3) ? htmlspecialchars($search_params['to'] ?? $search_params['airport_to'] ?? $search_params['pickup_detail'] ?? '') : '' ?>" autocomplete="off">
                <?php endif; ?>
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
                    for ($m = 0; $m < 60; $m += 30) {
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
              $cardThumb = $car->car_name === "Daihatsu Ayla" ? "https://admin.eazyproperty.co.id/images/car/8/AYLA.jpg" : $p;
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
              <span class="car-card-brand"><?= htmlspecialchars($car->brand ?? ($car->car_type ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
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
                  <span class="car-spec-value"><?= $car->car_cc ?? '2500' ?>cc</span>
                </div>
              </div>
              <?php if (isset($car->base_price) && $car->base_price > $car->price && $this->session->userdata('token') != ""): ?>
                <div style="text-align: left; margin-top: 8px; margin-bottom: -4px;">
                  <span style="text-decoration: line-through; color: #777; font-size: 0.9em;">Rp<?= number_format($car->base_price, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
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
        <?php if (!empty($driver_unavailable) && is_array($driver_unavailable)): ?>
          <p style="font-weight: 600; color: #1a1a2e; margin-bottom: 8px;">
            Driver bookings are currently unavailable online for your selected date.
          </p>
          <p style="margin-bottom: 18px;">
            Please choose another date above or contact our admin via WhatsApp for assistance.
          </p>
          <button
            type="button"
            class="car-search-btn"
            style="margin-left: 0;"
            onclick="if (window.showDriverAvailabilityModal) { window.showDriverAvailabilityModal(); }"
          >
            Contact Admin / View Details
          </button>
        <?php elseif (!empty($api_error)): ?>
          <p style="color: #c0392b; font-weight: 500;">
            Unable to load cars: <?= htmlspecialchars($api_error, ENT_QUOTES, 'UTF-8') ?>
          </p>
        <?php else: ?>
          <p>
            <?php if (isset($search_params)): ?>
              No cars available for these dates/location. Please try another search.
            <?php else: ?>
              Please enter your rental details to find available cars.
            <?php endif; ?>
          </p>
        <?php endif; ?>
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

    if (radio.value === '3') {
      driverFields.style.display = 'none';
      airportFields.style.display = 'flex';
      driverFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
      airportFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = false;
      });
      var airportFromSel = document.getElementById('airport_from_input');
      if (airportFromSel && airportFromSel.tagName === 'SELECT') {
        airportFromSel.dispatchEvent(new Event('change'));
      }
    } else {
      driverFields.style.display = 'flex';
      airportFields.style.display = 'none';
      airportFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = true;
      });
      driverFields.querySelectorAll('input, select').forEach(function(el) {
        el.disabled = false;
      });
      var pickupSel = document.getElementById('pickup_name_input');
      if (pickupSel && pickupSel.tagName === 'SELECT') {
        pickupSel.dispatchEvent(new Event('change'));
      }
    }
  }

  // ===== Init on page load =====
  (function() {
    var currentMode = document.getElementById('rental_mode').value;
    var driverFields = document.getElementById('searchFieldsDriver');
    var airportFields = document.getElementById('searchFieldsAirport');
    if (currentMode === '3') {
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
    if (window.checkPickupTimeTooClose && window.checkPickupTimeTooClose()) {
      e.preventDefault();
      var dlg = document.getElementById('pickupCloseDialog');
      if (dlg) {
        dlg.style.display = 'flex';
        var modBtn = document.getElementById('modifySearchBtn');
        if (modBtn) modBtn.focus();
      }
      return false;
    }
    var mode = document.getElementById('rental_mode').value;
    var latField = this.querySelector('[name="pickup_lat"]');
    var lngField = this.querySelector('[name="pickup_long"]');
    if (mode === '3') {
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
      var startDateVal = dateInput.value;
      var endDateVal = startDateVal;
      addHidden('from', fromInput.value);
      addHidden('to', toInput.value);
      addHidden('pickup_name', fromInput.value);
      addHidden('pickup_detail', toInput.value);
      addHidden('date_start', startDateVal);
      addHidden('date_end', endDateVal);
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
      // Validate that lat/long were populated from autocomplete (Modes 1 & 2)
      if (!latField.value || latField.value === '0' || !lngField.value || lngField.value === '0') {
        e.preventDefault();
        alert('Please select an exact location from the autocomplete suggestions.');
        document.getElementById('pickup_name_input').focus();
        return false;
      }
      var pickupNameEl = document.getElementById('pickup_name_input');
      var pickupDetailEl = document.getElementById('pickup_detail_hidden');
      if (pickupDetailEl && (!pickupDetailEl.value || pickupDetailEl.value.trim() === '') && pickupNameEl && pickupNameEl.value) {
        pickupDetailEl.value = pickupNameEl.value;
      }
      var daysInput = document.querySelector('#searchFieldsDriver [name="days"]');
      var startInput = document.querySelector('#searchFieldsDriver [name="date_start"]');
      var endDateInput = document.getElementById('date_end_driver');
      if (daysInput && startInput && endDateInput && startInput.value) {
        var dateParts = startInput.value.split('-');
        var startDate = dateParts.length === 3
          ? new Date(parseInt(dateParts[0], 10), parseInt(dateParts[1], 10) - 1, parseInt(dateParts[2], 10))
          : new Date(startInput.value);
        var days = parseInt(daysInput.value, 10) || 1;
        // Mode 2 (Without Driver, 24h self-drive) uses exclusive end date (night = date_end - date_start)
        // Mode 1 (With Driver, 12h/day) keeps existing inclusive date calculation
        var dayOffset = (mode === '2') ? days : (days - 1);
        startDate.setDate(startDate.getDate() + dayOffset);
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
  window.EXPERIMENTAL_LOCK_LOCATIONS = <?= $experimental_lock_locations ? 'true' : 'false' ?>;

  function initCarMaps() {
    _mapsApiLoaded = true;
    if (window.EXPERIMENTAL_LOCK_LOCATIONS) {
      return; // Skip Google Maps Autocomplete when locations are locked
    }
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

  // ===== 24-Hour Pickup Time Validation =====
  window.checkPickupTimeTooClose = function() {
    var mode = document.getElementById('rental_mode').value;
    var dateStr, timeStr;
    if (mode === '3') {
      var dateEl = document.getElementById('airport_date_input');
      var timeEl = document.getElementById('airport_time_input');
      if (!dateEl || !timeEl) return false;
      dateStr = dateEl.value;
      timeStr = timeEl.value;
    } else {
      var dateEl = document.getElementById('pickup_date');
      var timeEl = document.getElementById('pickup_time');
      if (!dateEl || !timeEl) return false;
      dateStr = dateEl.value;
      timeStr = timeEl.value;
    }
    if (!dateStr || !timeStr) return false;
    var parts = dateStr.split('-');
    var tParts = timeStr.split(':');
    if (parts.length !== 3 || tParts.length !== 2) return false;
    var pickupDate = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10), parseInt(tParts[0], 10), parseInt(tParts[1], 10), 0);
    var now = new Date();
    return ((pickupDate.getTime() - now.getTime()) < 24 * 60 * 60 * 1000);
  };

  document.addEventListener('DOMContentLoaded', function() {
    if (window.EXPERIMENTAL_LOCK_LOCATIONS) {
      document.querySelectorAll('.experimental-location-select').forEach(function(sel) {
        function updateCoords() {
          if (sel.disabled) return;
          var opt = sel.options[sel.selectedIndex];
          if (opt && opt.getAttribute('data-lat') && opt.getAttribute('data-lng')) {
            var targetLat = sel.getAttribute('data-target-lat');
            var targetLng = sel.getAttribute('data-target-lng');
            if (targetLat && targetLng) {
              var latField = document.querySelector('[name="' + targetLat + '"]');
              var lngField = document.querySelector('[name="' + targetLng + '"]');
              if (latField) latField.value = opt.getAttribute('data-lat');
              if (lngField) lngField.value = opt.getAttribute('data-lng');
            }
            if (sel.id === 'pickup_name_input') {
              var detailField = document.getElementById('pickup_detail_hidden');
              if (detailField) detailField.value = opt.value;
            }
            if (typeof showMapPin === 'function') {
              showMapPin(parseFloat(opt.getAttribute('data-lat')), parseFloat(opt.getAttribute('data-lng')), opt.value);
            }
          }
        }
        sel.addEventListener('change', updateCoords);
        if (sel.value && !sel.disabled) updateCoords();
      });
    }

    ['pickup_time', 'airport_time_input', 'pickup_date', 'airport_date_input'].forEach(function(id) {
      var el = document.getElementById(id);
      if (el) {
        el.addEventListener('change', function() {
          if (window.checkPickupTimeTooClose && window.checkPickupTimeTooClose()) {
            var dlg = document.getElementById('pickupCloseDialog');
            if (dlg) {
              dlg.style.display = 'flex';
              var modBtn = document.getElementById('modifySearchBtn');
              if (modBtn) modBtn.focus();
            }
          }
        });
      }
    });
    var modBtn = document.getElementById('modifySearchBtn');
    if (modBtn) {
      modBtn.addEventListener('click', function() {
        var dlg = document.getElementById('pickupCloseDialog');
        if (dlg) dlg.style.display = 'none';
        var mode = document.getElementById('rental_mode').value;
        var targetEl = (mode === '3') ? document.getElementById('airport_date_input') : document.getElementById('pickup_date');
        if (targetEl) targetEl.focus();
      });
    }
  });
</script>

<!-- 24-Hour Pickup Dialog Modal -->
<div id="pickupCloseDialog" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; z-index:99999; background:rgba(26, 26, 46, 0.75); backdrop-filter: blur(4px); align-items:center; justify-content:center;" role="dialog" aria-modal="true" aria-labelledby="dialogTitle" aria-describedby="dialogBody">
  <div style="background:#fff; border-radius:16px; max-width:480px; width:90%; padding:30px; box-shadow:0 20px 40px rgba(0,0,0,0.2); text-align:center; position:relative;">
    <div style="width:64px; height:64px; background:#ffeaa7; color:#d63031; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:32px; margin:0 auto 18px;">⚠️</div>
    <h3 id="dialogTitle" style="font-size:20px; font-weight:700; color:#1a1a2e; margin-bottom:12px;">Sorry, Your Pickup Time Is Too Close</h3>
    <p id="dialogBody" style="font-size:15px; color:#555; line-height:1.6; margin-bottom:24px;">To ensure vehicle availability and service preparation, bookings must be made at least 24 hours before pickup. For urgent requests, please contact Eazy Rental Admin.</p>
    <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap;">
      <a href="https://api.whatsapp.com/send?phone=+6281139617176&text=Hello,%20I%20need%20urgent%20assistance%20for%20a%20car%20rental%20booking%20within%2024%20hours" target="_blank" class="car-continue-btn" style="background:#25D366; border:none; color:#fff; text-decoration:none; padding:12px 24px; border-radius:8px; font-weight:600; display:inline-flex; align-items:center; gap:8px;">
        <span>💬</span> Contact Admin
      </a>
      <button type="button" id="modifySearchBtn" class="car-continue-btn" style="background:#1a47c7; border:none; color:#fff; padding:12px 24px; border-radius:8px; font-weight:600; cursor:pointer;">
        Modify Search
      </button>
    </div>
  </div>
</div>

<?php
$this->load->view('partials/driver_availability_modal', [
  'driver_modal_data'               => $driver_unavailable ?? null,
  'driver_modal_default_car'        => '',
  'driver_modal_default_start'      => $search_params['date_start'] ?? '',
  'driver_modal_default_end'        => $search_params['date_end'] ?? '',
  'driver_modal_default_mode'       => (int) $currentMode,
  'driver_modal_inline_change_date' => true,
]);
?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= $google_maps_api_key ?? '' ?>&libraries=places&v=weekly&callback=initCarMaps" async defer onerror="console.warn('[Car Rental] Google Maps script failed to load.')"></script>