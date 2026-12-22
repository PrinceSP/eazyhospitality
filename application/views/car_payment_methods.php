<?php
$isPending = !empty($is_pending) && !empty($pending_booking);
$modeLabels = [1 => 'Rent with Driver', 2 => 'Rent without Driver', 3 => 'Airport Transfer'];

if ($isPending) {
  $carName = $pending_booking['car_name'] ?? 'Car Rental';
  $modeLabel = $pending_booking['mode_label'] ?? ($modeLabels[$pending_booking['mode'] ?? 1] ?? 'Rent with Driver');
  $backUrl = base_url('mybooking?tab=cars');
  $backLabel = 'Back to My Booking';
  $headingText = 'Change Payment Method';
  $submitLabel = 'Update & Proceed to Payment';
  $confirmMessage = 'Change payment method and proceed to payment?';
  $formAction = base_url('car_payment/change_method');
  $formMethod = 'POST';
  $baseTotal = (float) ($pending_booking['price'] ?? 0);
} else {
  $selected = $payment['selected'];
  $details  = $payment['details'];
  $car_info = $selected['car_info'];
  $price_data = $selected['price_data'];
  $carName = $car_info->car_name ?? 'Car Rental';
  $modeLabel = $modeLabels[$selected['mode']] ?? 'Rent with Driver';
  $backUrl = base_url('car_rental/booking_step2');
  $backLabel = 'Back to Review';
  $headingText = 'Choose Payment Method';
  $submitLabel = 'Proceed to Payment';
  $confirmMessage = 'Do you want to proceed with the payment?';
  $formAction = base_url('car_payment');
  $formMethod = 'GET';
  $rentalPrice = (float) ($price_data->price ?? ($car_info->price ?? 0));
  $serviceCharge = (float) ($price_data->service_charge ?? 0);
  $driverPrice = (float) ($price_data->driver_price ?? 0);
  $baseTotal = isset($price_data->total)
    ? (float) $price_data->total
    : ($rentalPrice + $driverPrice + $serviceCharge);
}

$carBanks = [
  ['code' => 'BRI',     'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BRI.webp'],
  ['code' => 'BNI',     'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BNI.webp'],
  ['code' => 'Mandiri', 'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/MANDIRI.webp'],
  ['code' => 'Permata', 'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/PERMATA.webp'],
  ['code' => 'BSI',     'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BSI.webp'],
  ['code' => 'CIMB',    'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/CIMB.webp'],
];
?>

<?php if (!$isPending): ?>
<!-- Step Progress Bar -->
<div class="step-progress-bar" role="navigation" aria-label="Booking progress">
  <div class="step-progress-inner">
    <div class="step-item">
      <div class="step-circle completed" aria-label="Step 1, completed">✓</div>
      <span class="step-label">Your Information</span>
    </div>
    <div class="step-connector active" aria-hidden="true"></div>
    <div class="step-item">
      <div class="step-circle completed" aria-label="Step 2, completed">✓</div>
      <span class="step-label">Review</span>
    </div>
    <div class="step-connector active" aria-hidden="true"></div>
    <div class="step-item active" aria-current="step">
      <div class="step-circle active" aria-label="Step 3, current">3</div>
      <span class="step-label active">Payment</span>
    </div>
  </div>
</div>
<div class="step-divider-3"></div>
<?php endif; ?>

<main>
  <style>
    body {
      background-color: #f4f6f9;
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .payment-container {
      margin-top: 40px;
      margin-bottom: 60px;
    }

    .payment-container .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }

    .payment-container .card h5,
    .payment-legend {
      font-weight: 600;
      font-size: 1.25rem;
      line-height: 1.3;
    }

    /* Override Bootstrap 5's floated legend so radio options below never misalign */
    .payment-fieldset {
      border: 0;
      padding: 0;
      margin: 0;
      min-inline-size: 0;
    }

    .payment-legend {
      float: none;
      display: block;
      inline-size: 100%;
      padding: 0;
      margin: 0 0 0.75rem 0;
      color: #212529;
    }

    .payment-methods-list {
      clear: both;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .method-item {
      position: relative;
      min-inline-size: 0;
    }

    .method-option {
      cursor: pointer;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 15px;
      min-block-size: 52px;
      inline-size: 100%;
      margin: 0;
      background-color: #fff;
      transition: border-color 0.2s ease-in-out, background-color 0.2s ease-in-out;
    }

    .method-option:hover {
      border-color: #007bff;
      background-color: #f0f7ff;
    }

    .method-radio:checked + .method-option,
    .method-option.active {
      border-color: #007bff;
      background-color: #e7f1ff;
    }

    .method-radio:focus-visible + .method-option {
      outline: 3px solid #0b57d0;
      outline-offset: 2px;
    }

    .method-indicator {
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 2px solid #767676;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: border-color 0.2s ease;
    }

    .method-radio:checked + .method-option .method-indicator {
      border-color: #007bff;
    }

    .method-radio:checked + .method-option .method-indicator::after {
      content: "";
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #007bff;
    }

    /* Bank selection grid */
    .bank-dropdown {
      container-type: inline-size;
      margin-block-start: 12px;
      margin-block-end: 4px;
      inline-size: 100%;
    }

    .bank-logos {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      inline-size: 100%;
    }

    @container (max-width: 310px) {
      .bank-logos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 380px) {
      .bank-logos {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    .bank-logo {
      -webkit-appearance: none;
      appearance: none;
      position: relative;
      display: grid;
      place-items: center;
      inline-size: 100%;
      min-inline-size: 0;
      block-size: 72px;
      padding: 8px;
      margin: 0;
      box-sizing: border-box;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      background-color: #fff;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .bank-logo:hover {
      border-color: #007bff;
      background-color: #f0f7ff;
    }

    .bank-logo:focus-visible {
      outline: 3px solid #0b57d0;
      outline-offset: 2px;
      z-index: 1;
    }

    .bank-logo.active {
      border-color: #007bff;
      background-color: #e7f1ff;
      box-shadow: inset 0 0 0 1px #007bff;
    }

    .bank-check {
      display: none;
      position: absolute;
      inset-block-start: 4px;
      inset-inline-end: 6px;
      font-size: 0.75rem;
      font-weight: 700;
      line-height: 1;
      color: #007bff;
      pointer-events: none;
    }

    .bank-logo.active .bank-check {
      display: block;
    }

    .bank-logo img {
      display: block;
      inline-size: auto;
      block-size: auto;
      max-inline-size: min(76px, 100%);
      max-block-size: 54px;
      aspect-ratio: 1 / 1;
      object-fit: contain;
      pointer-events: none;
    }

    .pending-summary-meta {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px 16px;
      margin-block-start: 12px;
      margin-block-end: 4px;
      padding: 12px 14px;
      background-color: #f8f9fa;
      border-radius: 8px;
      font-size: 0.9rem;
    }

    .pending-summary-label {
      color: #6c757d;
      font-size: 0.8rem;
      margin-block-end: 2px;
    }

    .pending-summary-value {
      font-weight: 600;
      color: #212529;
      word-break: break-word;
    }

    .price-item {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      padding: 8px 0;
      font-size: 0.95rem;
      color: #333;
      border-bottom: 1px dashed #e5e5e5;
    }

    .price-item:last-child {
      border-bottom: none;
    }

    .price-total {
      font-weight: 700;
      font-size: 1.15rem;
      margin-block-start: 15px;
      border-top: 2px solid #dee2e6;
      padding-block-start: 12px;
      color: #d63031;
    }

    @media (min-width: 992px) {
      .payment-summary-card {
        position: sticky;
        top: 24px;
      }
    }

    #proceedBtn {
      font-weight: 600;
      padding: 12px 16px;
      border-radius: 8px;
      min-block-size: 48px;
      line-height: 1.35;
    }

    #proceedBtn:focus-visible {
      outline: 3px solid #0b57d0;
      outline-offset: 2px;
    }
  </style>

  <div class="container payment-container">
    <a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-4">
      ← <?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?>
    </a>

    <div class="row align-items-start">
      <!-- Left: Payment Methods -->
      <div class="col-lg-5 mb-4">
        <div class="card p-4">
          <form id="carPaymentMethodForm" action="<?= $formAction ?>" method="<?= $formMethod ?>" novalidate>
            <?php if ($isPending): ?>
              <input type="hidden" name="booking_id" value="<?= htmlspecialchars($pending_booking['booking_id'], ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <input type="hidden" name="method" id="resolvedMethodInput" value="">

            <fieldset class="payment-fieldset">
              <legend class="payment-legend"><?= htmlspecialchars($headingText, ENT_QUOTES, 'UTF-8') ?></legend>
              <?php if ($isPending): ?>
                <p class="text-muted small mb-3">Select a new payment method for your pending car rental booking.</p>
              <?php endif; ?>

              <div class="payment-methods-list">
                <!-- Bank Transfer -->
                <div class="method-item">
                  <input type="radio" id="car-method-bank" name="paymentMethod" value="bank" class="visually-hidden method-radio">
                  <label for="car-method-bank" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">Bank Transfer</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>

                  <div id="bankDropdown" class="bank-dropdown" hidden>
                    <p class="small text-muted mb-2" id="carBankSelectionLabel">Choose Virtual Account Bank</p>
                    <div class="bank-logos" role="group" aria-labelledby="carBankSelectionLabel">
                      <?php foreach ($carBanks as $bank): ?>
                        <button
                          type="button"
                          class="bank-logo"
                          data-bank="<?= htmlspecialchars($bank['code'], ENT_QUOTES, 'UTF-8') ?>"
                          aria-pressed="false"
                          aria-label="Bank <?= htmlspecialchars($bank['code'], ENT_QUOTES, 'UTF-8') ?>"
                        >
                          <span class="bank-check" aria-hidden="true">✓</span>
                          <img src="<?= htmlspecialchars($bank['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($bank['code'], ENT_QUOTES, 'UTF-8') ?>" width="80" height="80">
                        </button>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>

                <!-- QRIS -->
                <div class="method-item">
                  <input type="radio" id="car-method-qris" name="paymentMethod" value="qris" class="visually-hidden method-radio">
                  <label for="car-method-qris" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">QRIS</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>
                </div>

                <!-- Credit Card -->
                <div class="method-item">
                  <input type="radio" id="car-method-cc" name="paymentMethod" value="cc" class="visually-hidden method-radio">
                  <label for="car-method-cc" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">Credit Card</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>
                </div>
              </div>
            </fieldset>

            <div
              id="paymentError"
              class="alert alert-danger mt-3 mb-0<?= !empty($payment_error) ? '' : ' d-none' ?>"
              role="alert"
              aria-live="assertive"
            ><?= !empty($payment_error) ? htmlspecialchars((string) $payment_error, ENT_QUOTES, 'UTF-8') : '' ?></div>

            <button type="submit" id="proceedBtn" class="btn btn-primary w-100 mt-4">
              <?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?>
            </button>
          </form>
        </div>
      </div>

      <!-- Right: Price Breakdown -->
      <div class="col-lg-7">
        <div class="card p-4 payment-summary-card">
          <?php if ($isPending): ?>
            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
              <div>
                <h5 class="mb-1"><?= htmlspecialchars($carName, ENT_QUOTES, 'UTF-8') ?></h5>
                <small class="text-muted"><?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?></small>
              </div>
              <span class="badge bg-success">Pending</span>
            </div>

            <?php $pendingMode = (int) ($pending_booking['mode'] ?? 1); ?>
            <div class="pending-summary-meta">
              <?php if ($pendingMode === 3): ?>
                <div>
                  <div class="pending-summary-label">Transfer Date</div>
                  <div class="pending-summary-value"><?= htmlspecialchars($pending_booking['date_start'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div>
                  <div class="pending-summary-label">Pick-up Time</div>
                  <div class="pending-summary-value"><?= htmlspecialchars(!empty($pending_booking['time']) ? $pending_booking['time'] . ' WITA' : '-', ENT_QUOTES, 'UTF-8') ?></div>
                </div>
              <?php else: ?>
                <div>
                  <div class="pending-summary-label">Pick-up Date</div>
                  <div class="pending-summary-value"><?= htmlspecialchars($pending_booking['date_start'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
                <div>
                  <div class="pending-summary-label">Drop-off Date</div>
                  <div class="pending-summary-value"><?= htmlspecialchars($pending_booking['date_end'], ENT_QUOTES, 'UTF-8') ?></div>
                </div>
              <?php endif; ?>
              <div>
                <div class="pending-summary-label">Guest Name</div>
                <div class="pending-summary-value"><?= htmlspecialchars($pending_booking['customer_name'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="pending-summary-label">Booking ID</div>
                <div class="pending-summary-value">#<?= htmlspecialchars($pending_booking['booking_id'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
            </div>

            <hr>
            <h5 class="mb-3">Price Breakdown</h5>
            <div id="priceList">
              <div class="price-item">
                <span><?= $pendingMode === 3 ? 'One-way transfer x 1 unit' : ((int) ($pending_booking['days'] ?? 1) . ' day(s) x 1 unit') ?></span>
                <span class="text-nowrap">Rp <?= number_format($baseTotal, 0, ',', '.') ?></span>
              </div>
              <div class="price-item">
                <span>Payment Charge</span>
                <span id="admissionFee" class="text-nowrap">Rp 0</span>
              </div>
              <div class="price-item price-total">
                <span style="color: #d63031;">Grand Total</span>
                <span id="totalPrice" class="text-nowrap" style="color: #d63031;">Rp <?= number_format($baseTotal, 0, ',', '.') ?></span>
              </div>
            </div>
            <p class="text-muted small mt-3 mb-0">Payment charge is estimated by method. Final payable amount will be confirmed on the payment gateway.</p>
          <?php else: ?>
            <h5 class="mb-2"><?= htmlspecialchars($carName, ENT_QUOTES, 'UTF-8') ?></h5>
            <small class="text-muted"><?= htmlspecialchars($modeLabel, ENT_QUOTES, 'UTF-8') ?></small>
            <hr>
            <h5 class="mb-4">Price Breakdown</h5>
            <div id="priceList">
              <div class="price-item">
                <span><?= $price_data->night ?? 1 ?> day(s) x 1 unit</span>
                <span class="text-nowrap">Rp <?= number_format($rentalPrice, 0, ',', '.') ?></span>
              </div>
              <?php if (($selected['mode'] ?? 1) == 1 || ($selected['mode'] ?? 1) == 3): ?>
                <div class="price-item">
                  <span>Driver and Fuel</span>
                  <span>Included</span>
                </div>
              <?php elseif ($driverPrice > 0): ?>
                <div class="price-item">
                  <span>Driver and Fuel</span>
                  <span class="text-nowrap">Rp <?= number_format($driverPrice, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <div class="price-item">
                <span>Taxes</span>
                <span>Included</span>
              </div>
              <div class="price-item">
                <span>Service Fee</span>
                <span class="text-nowrap">Rp <?= number_format($serviceCharge, 0, ',', '.') ?></span>
              </div>
              <div class="price-item">
                <span>Payment Charge</span>
                <span id="admissionFee" class="text-nowrap">Rp 0</span>
              </div>
              <div class="price-item price-total">
                <span style="color: #d63031;">Grand Total</span>
                <span id="totalPrice" class="text-nowrap" style="color: #d63031;">Rp <?= number_format($baseTotal, 0, ',', '.') ?></span>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <?php
  $this->load->view('partials/driver_availability_modal', [
    'driver_modal_data'               => $driver_unavailable ?? null,
    'driver_modal_default_car'        => $carName,
    'driver_modal_default_start'      => $isPending ? ($pending_booking['date_start'] ?? '') : ($selected['search_params']['date_start'] ?? ''),
    'driver_modal_default_end'        => $isPending ? ($pending_booking['date_end'] ?? '') : ($selected['search_params']['date_end'] ?? ''),
    'driver_modal_default_mode'       => (int) ($isPending ? ($pending_booking['mode'] ?? 1) : ($selected['mode'] ?? 1)),
    'driver_modal_inline_change_date' => false,
  ]);
  ?>

  <script>
    (function() {
      const baseTotal = <?= json_encode($baseTotal) ?>;
      const defaultSubmitLabel = <?= json_encode($submitLabel) ?>;
      const confirmMessage = <?= json_encode($confirmMessage) ?>;

      const form = document.getElementById('carPaymentMethodForm');
      const radios = Array.from(document.querySelectorAll('input[name="paymentMethod"]'));
      const bankDropdown = document.getElementById('bankDropdown');
      const bankButtons = Array.from(document.querySelectorAll('.bank-logo'));
      const resolvedMethodInput = document.getElementById('resolvedMethodInput');
      const proceedBtn = document.getElementById('proceedBtn');
      const errorBox = document.getElementById('paymentError');

      let selectedMethod = '';
      let selectedBank = '';

      function formatRupiah(number) {
        return 'Rp\u00A0' + Math.round(number).toLocaleString('id-ID');
      }

      function showError(message) {
        errorBox.textContent = message;
        errorBox.classList.remove('d-none');
      }

      function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
      }

      function updatePrices(method) {
        let admissionFee = 0;
        let totalPrice = baseTotal;

        if (method === 'bank') {
          admissionFee = 15000;
        } else if (method === 'qris') {
          admissionFee = Math.round(baseTotal * 0.01);
        } else if (method === 'cc') {
          admissionFee = Math.round(baseTotal * 0.039);
        }
        totalPrice += admissionFee;

        document.getElementById('admissionFee').textContent = formatRupiah(admissionFee);
        document.getElementById('totalPrice').textContent = formatRupiah(totalPrice);
        proceedBtn.textContent = defaultSubmitLabel + ' (' + formatRupiah(totalPrice) + ')';
      }

      radios.forEach(function(radio) {
        radio.addEventListener('change', function() {
          selectedMethod = radio.value;
          clearError();
          updatePrices(selectedMethod);

          if (selectedMethod === 'bank') {
            bankDropdown.hidden = false;
          } else {
            bankDropdown.hidden = true;
            selectedBank = '';
            bankButtons.forEach(function(btn) {
              btn.classList.remove('active');
              btn.setAttribute('aria-pressed', 'false');
            });
          }
        });
      });

      bankButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
          selectedBank = btn.getAttribute('data-bank') || '';
          clearError();
          bankButtons.forEach(function(b) {
            const isSelected = b === btn;
            b.classList.toggle('active', isSelected);
            b.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
          });
        });
      });

      form.addEventListener('submit', function(e) {
        if (!selectedMethod) {
          e.preventDefault();
          showError('Please choose a payment method before proceeding.');
          if (radios.length > 0) {
            radios[0].focus();
          }
          return;
        }

        if (selectedMethod === 'bank' && !selectedBank) {
          e.preventDefault();
          showError('Please select a bank before proceeding.');
          if (bankButtons.length > 0) {
            bankButtons[0].focus();
          }
          return;
        }

        if (!confirm(confirmMessage)) {
          e.preventDefault();
          return;
        }

        resolvedMethodInput.value = selectedMethod === 'bank'
          ? selectedBank.toLowerCase()
          : selectedMethod.toLowerCase();

        proceedBtn.disabled = true;
        proceedBtn.textContent = 'Processing...';
      });

      window.addEventListener('pageshow', function() {
        proceedBtn.disabled = false;
        const checkedRadio = form.querySelector('input[name="paymentMethod"]:checked');
        if (checkedRadio) {
          selectedMethod = checkedRadio.value;
          updatePrices(selectedMethod);
          bankDropdown.hidden = selectedMethod !== 'bank';
        } else {
          proceedBtn.textContent = defaultSubmitLabel;
        }
      });
    })();
  </script>
</main>
