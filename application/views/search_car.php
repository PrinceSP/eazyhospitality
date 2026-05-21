<?php
  $currentMode = $mode ?? ($search_params['mode'] ?? 2);
  $modeLabels = [1 => 'Airport Transfer', 2 => 'With Driver', 3 => 'Without Driver'];
  $currentModeLabel = $modeLabels[$currentMode] ?? 'With Driver';
?>

<!-- Hero Banner -->
<div class="car-hero-banner" role="banner">
  <div class="car-hero-overlay">
    <div class="container">
      <div class="car-hero-content">
        <img src="<?= base_url() ?>rentcar/car_rent_herobg.png" alt="Premium car rental fleet in Bali" class="car-hero-img">
        <h1 class="car-hero-tagline">Unleash the Power of the Road with Heroic Journeys!</h1>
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
          Airport Transport
        </label>
      </fieldset>

      <!-- Search Form -->
      <form method="GET" action="<?= base_url('car_rental/search') ?>" id="carSearchForm">
        <input type="hidden" name="mode" id="rental_mode" value="<?= $currentMode ?>">
        <input type="hidden" name="pickup_lat" value="<?= $search_params['pickup_lat'] ?? '-8.743437267305424' ?>">
        <input type="hidden" name="pickup_long" value="<?= $search_params['pickup_long'] ?? '115.16631225912063' ?>">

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
                <input type="number" id="rental_days" name="days" min="1" max="30" value="<?= isset($search_params['date_start'], $search_params['date_end']) ? max(1, (strtotime($search_params['date_end']) - strtotime($search_params['date_start'])) / 86400) : '2' ?>" required>
              </div>
            </div>
            <div class="car-field car-field-time">
              <label for="pickup_time">Time</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">🕐</span>
                <input type="time" id="pickup_time" name="time" value="10:00">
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
                <input type="text" id="airport_to_input" name="airport_to" placeholder="City, Zip, Airport, Station etc." value="" autocomplete="off">
              </div>
            </div>
            <div class="car-field car-field-time">
              <label for="airport_time_input">Time</label>
              <div class="car-field-input">
                <span class="car-field-icon" aria-hidden="true">🕐</span>
                <input type="time" id="airport_time_input" name="airport_time" value="10:00">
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
        <?php foreach ($cars as $car): ?>
          <div class="car-card">
            <div class="car-card-image">
              <img src="<?= $car->image ?? base_url('asset/img/villa.webp') ?>" alt="<?= $car->car_name ?>">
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
              <a href="<?= base_url('car_rental/display_price/'.$car->id.'?'.http_build_query(array_merge($search_params, ['mode' => $currentMode]))) ?>" class="car-view-btn">View Car</a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="car-empty-state">
        <div class="car-empty-icon">🚗</div>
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
  max-width: 100%;
  object-fit: contain;
}
.car-hero-tagline {
  color: #fff;
  font-size: 20px;
  font-weight: 500;
  letter-spacing: 0.5px;
  margin-top: -20px;
  margin-bottom:50px;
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
.car-mode-radio input:checked + .car-mode-dot {
  border-color: #1a47c7;
}
.car-mode-radio.active .car-mode-dot::after,
.car-mode-radio input:checked + .car-mode-dot::after {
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
.car-field + .car-field {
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
  padding: 20px;
  text-align: center;
  background: #fafafa;
  min-height: 160px;
  display: flex;
  align-items: center;
  justify-content: center;
}
.car-card-image img {
  max-width: 100%;
  max-height: 140px;
  object-fit: contain;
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
  clip: rect(0,0,0,0);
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
    driverFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
    airportFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = false; });
  } else {
    driverFields.style.display = 'flex';
    airportFields.style.display = 'none';
    airportFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
    driverFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = false; });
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
    driverFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
  } else {
    airportFields.style.display = 'none';
    airportFields.querySelectorAll('input, select').forEach(function(el) { el.disabled = true; });
  }
})();

// ===== Form Submission: calculate end date / copy airport fields =====
document.getElementById('carSearchForm').addEventListener('submit', function(e) {
  var mode = document.getElementById('rental_mode').value;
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
        input.type = 'hidden'; input.name = name; input.value = val;
        form.appendChild(input);
      } else { existing.value = val; }
    };
    addHidden('pickup_name', fromInput.value);
    addHidden('pickup_detail', toInput.value);
    addHidden('date_start', dateInput.value);
    addHidden('date_end', dateInput.value);
    // Fallback lat/long if Google Maps autocomplete hasn't captured them
    var latField = form.querySelector('[name="pickup_lat"]');
    var lngField = form.querySelector('[name="pickup_long"]');
    if (latField && (!latField.value || latField.value === '0')) latField.value = '-8.743437267305424';
    if (lngField && (!lngField.value || lngField.value === '0')) lngField.value = '115.16631225912063';
  } else {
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
  if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); swapLocations(); }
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
      componentRestrictions: { country: 'id' },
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
          window._fromLatLng = { lat: place.geometry.location.lat(), lng: place.geometry.location.lng() };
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
          window._toLatLng = { lat: place.geometry.location.lat(), lng: place.geometry.location.lng() };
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
  var pos = { lat: lat, lng: lng };
  if (!_carMap) {
    _carMap = new google.maps.Map(mapEl, {
      zoom: 14, center: pos,
      fullscreenControl: false, streetViewControl: false, mapTypeControl: false
    });
    _carMarker = new google.maps.Marker({ position: pos, map: _carMap, title: title });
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
