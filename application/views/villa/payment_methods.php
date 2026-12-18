<?php
$isPending = !empty($is_pending) && !empty($pending_booking);

if ($isPending) {
  $backUrl = base_url('mybooking?tab=villa');
  $backLabel = 'Back to My Booking';
  $headingText = 'Change Payment Method';
  $submitLabel = 'Update & Proceed to Payment';
  $confirmMessage = 'Switch your Anagata Villa payment method and proceed to the Xendit payment page?';
  $formAction = base_url('villa_payment/change_method');
  $baseVillaPrice = (float) ($pending_booking['price'] ?? 0);
} else {
  $backUrl = base_url('villa/review');
  $backLabel = 'Back to Review';
  $headingText = 'Choose Payment Method';
  $submitLabel = 'Pay Now';
  $confirmMessage = 'Create your Anagata Villa reservation and proceed to Xendit payment?';
  $formAction = base_url('villa_payment');
  $priceData = $payment['price_data'] ?? (object) [];
  $searchParams = $payment['search_params'] ?? [];
  $villaMeta = $payment['villa'] ?? ['name' => 'Anagata Villa Tanah Lot'];
  $baseVillaPrice = (float) ($priceData->total ?? 0);
}

// Xendit Virtual Account banks — BCA is enabled per Anagata Villa Xendit API specification
$villaBanks = [
  ['code' => 'BCA',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BCA.webp'],
  ['code' => 'BRI',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BRI.webp'],
  ['code' => 'BNI',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BNI.webp'],
  ['code' => 'MANDIRI',   'label' => 'Mandiri',   'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/MANDIRI.webp'],
  ['code' => 'PERMATA',   'label' => 'Permata',   'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/PERMATA.webp'],
  ['code' => 'BSI',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BSI.webp'],
  ['code' => 'CIMB',      'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/CIMB.webp'],
  ['code' => 'BJB',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BJB.webp'],
  ['code' => 'SAMPOERNA', 'label' => 'Sampoerna', 'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/SAMPOERNA.webp'],
  ['code' => 'BNC',       'img' => 'https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BNC.webp'],
];
?>

<?php if (!$isPending): ?>
  <nav class="villa-pay-steps" aria-label="Booking progress">
    <ol class="villa-pay-steps-list">
      <li class="done"><span class="circle" aria-hidden="true">&#10003;</span> Guest Details &amp; Add-Ons</li>
      <li class="sep" aria-hidden="true"></li>
      <li class="done"><span class="circle" aria-hidden="true">&#10003;</span> Review Order</li>
      <li class="sep" aria-hidden="true"></li>
      <li class="active" aria-current="step"><span class="circle" aria-hidden="true">3</span> Payment</li>
    </ol>
  </nav>
<?php endif; ?>

<main>
  <style>
    body {
      background-color: #faf7f2;
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }

    .villa-pay-steps {
      background: #ffffff;
      border-bottom: 1px solid #e6dfd5;
      padding: 16px 20px;
    }

    .villa-pay-steps-list {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 12px;
      list-style: none;
      margin: 0;
      padding: 0;
      flex-wrap: wrap;
      font-size: 0.9rem;
      font-weight: 600;
      color: #5a6670;
    }

    .villa-pay-steps-list li {
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .villa-pay-steps-list .circle {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #e2e8f0;
      color: #5a6670;
      font-size: 0.82rem;
      font-weight: 700;
    }

    .villa-pay-steps-list li.done { color: #1f7a4c; }
    .villa-pay-steps-list li.done .circle { background: #1f7a4c; color: #ffffff; }
    .villa-pay-steps-list li.active { color: #1b242b; }
    .villa-pay-steps-list li.active .circle { background: #b58342; color: #ffffff; }
    .villa-pay-steps-list li.sep { width: 32px; height: 2px; background: #e6dfd5; }

    .villa-payment-container {
      margin-top: 36px;
      margin-bottom: 60px;
    }

    .villa-payment-container .card {
      border-radius: 14px;
      border: 1px solid #e6dfd5;
      box-shadow: 0 10px 26px rgba(27, 36, 43, 0.08);
    }

    .villa-pay-fieldset {
      border: 0;
      padding: 0;
      margin: 0;
      min-inline-size: 0;
    }

    .villa-pay-legend {
      float: none;
      display: block;
      inline-size: 100%;
      padding: 0;
      margin: 0 0 0.75rem 0;
      font-weight: 700;
      font-size: 1.25rem;
      color: #1b242b;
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
      border: 1.5px solid #dfd7cc;
      border-radius: 10px;
      padding: 15px;
      min-block-size: 52px;
      inline-size: 100%;
      margin: 0;
      background-color: #ffffff;
      transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .method-option:hover {
      border-color: #b58342;
      background-color: #fdf9f2;
    }

    .method-radio:checked + .method-option {
      border-color: #b58342;
      background-color: #f7efe2;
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
    }

    .method-radio:checked + .method-option .method-indicator {
      border-color: #b58342;
    }

    .method-radio:checked + .method-option .method-indicator::after {
      content: "";
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background-color: #b58342;
    }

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
      border: 1.5px solid #dfd7cc;
      border-radius: 9px;
      background-color: #ffffff;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .bank-logo:hover {
      border-color: #b58342;
      background-color: #fdf9f2;
    }

    .bank-logo:focus-visible {
      outline: 3px solid #0b57d0;
      outline-offset: 2px;
      z-index: 1;
    }

    .bank-logo.active {
      border-color: #b58342;
      background-color: #f7efe2;
      box-shadow: inset 0 0 0 1px #b58342;
    }

    .bank-check {
      display: none;
      position: absolute;
      inset-block-start: 4px;
      inset-inline-end: 6px;
      font-size: 0.78rem;
      font-weight: 700;
      line-height: 1;
      color: #94662c;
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

    .villa-pay-btn {
      background: linear-gradient(135deg, #b58342 0%, #94662c 100%);
      border: none;
      color: #ffffff;
      font-weight: 700;
      padding: 13px 16px;
      border-radius: 10px;
      min-block-size: 50px;
      box-shadow: 0 6px 18px rgba(181, 131, 66, 0.28);
    }

    .villa-pay-btn:hover {
      filter: brightness(1.04);
      color: #ffffff;
    }

    .villa-pay-btn:focus-visible {
      outline: 3px solid #0b57d0;
      outline-offset: 2px;
    }

    .price-item {
      display: flex;
      justify-content: space-between;
      gap: 12px;
      padding: 8px 0;
      font-size: 0.95rem;
      color: #2c353d;
      border-bottom: 1px dashed #e6dfd5;
    }

    .price-item:last-child { border-bottom: none; }

    .price-total {
      font-weight: 700;
      font-size: 1.15rem;
      margin-block-start: 14px;
      border-top: 2px solid #e6dfd5;
      padding-block-start: 12px;
      color: #1b242b;
    }

    .price-total #villaTotalPrice {
      color: #b42318;
    }

    .summary-meta-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px 16px;
      padding: 12px 14px;
      background: #faf7f2;
      border: 1px solid #e6dfd5;
      border-radius: 10px;
      margin-bottom: 16px;
      font-size: 0.9rem;
    }

    .summary-meta-label {
      color: #5a6670;
      font-size: 0.78rem;
    }

    .summary-meta-value {
      font-weight: 600;
      color: #1b242b;
    }

    @media (min-width: 992px) {
      .payment-summary-card {
        position: sticky;
        top: 24px;
      }
    }

    /* Native <dialog> styling & mandatory scroll containment */
    dialog.villa-confirm-dialog {
      border: none;
      border-radius: 16px;
      padding: 0;
      max-width: min(460px, calc(100vw - 32px));
      width: 100%;
      box-shadow: 0 24px 60px rgba(0, 0, 0, 0.3);
      margin: auto;
    }

    dialog.villa-confirm-dialog[open] {
      display: flex;
      flex-direction: column;
    }

    dialog:modal {
      overscroll-behavior: contain;
    }

    dialog::backdrop {
      background: rgba(15, 23, 30, 0.6);
      overflow: hidden;
      overscroll-behavior: contain;
    }
  </style>

  <div class="container villa-payment-container">
    <a href="<?= $backUrl ?>" class="btn btn-outline-secondary mb-4">
      &larr; <?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?>
    </a>

    <div class="row align-items-start">
      <!-- Left: Xendit Payment Methods -->
      <div class="col-lg-5 mb-4">
        <div class="card p-4">
          <form id="villaPaymentMethodForm" action="<?= $formAction ?>" method="POST" novalidate>
            <?= csrf_field() ?>
            <?php if ($isPending): ?>
              <input type="hidden" name="booking_id" value="<?= htmlspecialchars((string) $pending_booking['booking_id'], ENT_QUOTES, 'UTF-8') ?>">
            <?php endif; ?>
            <input type="hidden" name="method" id="villaResolvedMethodInput" value="">

            <fieldset class="villa-pay-fieldset">
              <legend class="villa-pay-legend"><?= htmlspecialchars($headingText, ENT_QUOTES, 'UTF-8') ?></legend>
              <p class="text-muted small mb-3">
                <?= $isPending
                  ? 'Select a new Xendit payment channel for your pending Anagata Villa booking.'
                  : 'Powered by Xendit — choose your preferred Virtual Account, QRIS, or Credit Card.' ?>
              </p>

              <div class="payment-methods-list">
                <!-- Bank Transfer (VA) -->
                <div class="method-item">
                  <input type="radio" id="villa-method-bank" name="paymentMethod" value="bank" class="visually-hidden method-radio">
                  <label for="villa-method-bank" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">Bank Transfer (Virtual Account)</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>

                  <div id="villaBankDropdown" class="bank-dropdown" hidden>
                    <p class="small text-muted mb-2" id="villaBankSelectionLabel">Choose Virtual Account Bank (BCA Supported)</p>
                    <div class="bank-logos" role="group" aria-labelledby="villaBankSelectionLabel">
                      <?php foreach ($villaBanks as $bank):
                        $bankCode = (string) $bank['code'];
                        $bankLabel = (string) ($bank['label'] ?? $bankCode);
                      ?>
                        <button
                          type="button"
                          class="bank-logo"
                          data-bank="<?= htmlspecialchars($bankCode, ENT_QUOTES, 'UTF-8') ?>"
                          aria-pressed="false"
                          aria-label="Bank <?= htmlspecialchars($bankLabel, ENT_QUOTES, 'UTF-8') ?>"
                        >
                          <span class="bank-check" aria-hidden="true">&#10003;</span>
                          <img src="<?= htmlspecialchars((string) $bank['img'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($bankLabel, ENT_QUOTES, 'UTF-8') ?>" width="80" height="80">
                        </button>
                      <?php endforeach; ?>
                    </div>
                  </div>
                </div>

                <!-- QRIS -->
                <div class="method-item">
                  <input type="radio" id="villa-method-qris" name="paymentMethod" value="QRIS" class="visually-hidden method-radio">
                  <label for="villa-method-qris" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">QRIS</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>
                </div>

                <!-- Credit Card -->
                <div class="method-item">
                  <input type="radio" id="villa-method-cc" name="paymentMethod" value="CC" class="visually-hidden method-radio">
                  <label for="villa-method-cc" class="method-option d-flex align-items-center justify-content-between">
                    <span class="fw-bold">Credit Card</span>
                    <span class="method-indicator" aria-hidden="true"></span>
                  </label>
                </div>
              </div>
            </fieldset>

            <div
              id="villaPaymentError"
              class="alert alert-danger mt-3 mb-0<?= !empty($payment_error) ? '' : ' d-none' ?>"
              role="alert"
              aria-live="assertive"
            ><?= !empty($payment_error) ? htmlspecialchars((string) $payment_error, ENT_QUOTES, 'UTF-8') : '' ?></div>

            <button type="submit" id="villaProceedBtn" class="btn villa-pay-btn w-100 mt-4">
              <?= htmlspecialchars($submitLabel, ENT_QUOTES, 'UTF-8') ?>
            </button>
          </form>
        </div>
      </div>

      <!-- Right: Anagata Villa Summary & Price Breakdown -->
      <div class="col-lg-7">
        <div class="card p-4 payment-summary-card">
          <?php if ($isPending): ?>
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars((string) $pending_booking['name'], ENT_QUOTES, 'UTF-8') ?></h5>
                <small class="text-muted"><?= htmlspecialchars((string) $pending_booking['room_type'], ENT_QUOTES, 'UTF-8') ?></small>
              </div>
              <span class="badge bg-warning text-dark">Pending Payment</span>
            </div>

            <div class="summary-meta-grid">
              <div>
                <div class="summary-meta-label">Check-In</div>
                <div class="summary-meta-value"><?= htmlspecialchars((string) $pending_booking['date_start'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="summary-meta-label">Check-Out</div>
                <div class="summary-meta-value"><?= htmlspecialchars((string) $pending_booking['date_end'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="summary-meta-label">Guest Name</div>
                <div class="summary-meta-value"><?= htmlspecialchars((string) $pending_booking['customer_name'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="summary-meta-label">Booking ID</div>
                <div class="summary-meta-value">#<?= htmlspecialchars((string) $pending_booking['booking_id'], ENT_QUOTES, 'UTF-8') ?></div>
              </div>
            </div>

            <h5 class="fw-bold mb-3">Price Breakdown</h5>
            <div>
              <div class="price-item">
                <span>Anagata Villa Stay (<?= (int) $pending_booking['nights'] ?> night<?= (int) $pending_booking['nights'] > 1 ? 's' : '' ?>)</span>
                <span class="text-nowrap">Rp <?= number_format($baseVillaPrice, 0, ',', '.') ?></span>
              </div>
              <div class="price-item">
                <span>Estimated Payment Charge</span>
                <span id="villaAdmissionFee" class="text-nowrap">Rp 0</span>
              </div>
              <div class="price-item price-total">
                <span>Total Payable</span>
                <span id="villaTotalPrice" class="text-nowrap">Rp <?= number_format($baseVillaPrice, 0, ',', '.') ?></span>
              </div>
            </div>
          <?php else: ?>
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div>
                <h5 class="fw-bold mb-1"><?= htmlspecialchars((string) ($villaMeta['name'] ?? 'Anagata Villa Tanah Lot'), ENT_QUOTES, 'UTF-8') ?></h5>
                <small class="text-muted">1 Exclusive Private Villa Unit</small>
              </div>
              <span class="badge bg-dark">Xendit Checkout</span>
            </div>

            <div class="summary-meta-grid">
              <div>
                <div class="summary-meta-label">Check-In</div>
                <div class="summary-meta-value"><?= htmlspecialchars((string) ($searchParams['start_date'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="summary-meta-label">Check-Out</div>
                <div class="summary-meta-value"><?= htmlspecialchars((string) ($searchParams['end_date'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></div>
              </div>
              <div>
                <div class="summary-meta-label">Guests</div>
                <div class="summary-meta-value"><?= (int) ($searchParams['adult'] ?? 4) ?> Adult(s), <?= (int) ($searchParams['children'] ?? 0) ?> Child(ren)</div>
              </div>
              <div>
                <div class="summary-meta-label">Duration</div>
                <div class="summary-meta-value"><?= (int) ($priceData->night ?? $payment['nights'] ?? 1) ?> night(s)</div>
              </div>
            </div>

            <h5 class="fw-bold mb-3">Price Breakdown</h5>
            <div>
              <div class="price-item">
                <span>Anagata Villa (<?= (int) ($priceData->night ?? 1) ?> night<?= (int) ($priceData->night ?? 1) > 1 ? 's' : '' ?>)</span>
                <span class="text-nowrap">Rp <?= number_format((float) ($priceData->price ?? 0), 0, ',', '.') ?></span>
              </div>
              <?php if ((float) ($priceData->high_season_price ?? 0) > 0): ?>
                <div class="price-item">
                  <span>Peak Season Charge</span>
                  <span class="text-nowrap">Rp <?= number_format((float) $priceData->high_season_price, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <?php if ((float) ($priceData->extra_guest_charge ?? 0) > 0): ?>
                <div class="price-item">
                  <span>Extra Guest Surcharge (&gt;7 adults)</span>
                  <span class="text-nowrap">Rp <?= number_format((float) $priceData->extra_guest_charge, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <?php if ((float) ($priceData->deposit_charge ?? 0) > 0): ?>
                <div class="price-item">
                  <span>Deposit Charge (refundable)</span>
                  <span class="text-nowrap">Rp <?= number_format((float) $priceData->deposit_charge, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <?php if ((float) ($priceData->amenities_charge ?? 0) > 0): ?>
                <div class="price-item">
                  <span>Amenities Charge</span>
                  <span class="text-nowrap">Rp <?= number_format((float) $priceData->amenities_charge, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <?php if (!empty($priceData->additional_charge) && is_array($priceData->additional_charge)): ?>
                <?php foreach ($priceData->additional_charge as $charge): ?>
                  <?php if ((float) ($charge->price ?? 0) > 0): ?>
                    <div class="price-item">
                      <span><?= htmlspecialchars(ucfirst(str_replace('_', ' ', (string) ($charge->display ?? 'Add-on'))), ENT_QUOTES, 'UTF-8') ?></span>
                      <span class="text-nowrap">Rp <?= number_format((float) $charge->price, 0, ',', '.') ?></span>
                    </div>
                  <?php endif; ?>
                <?php endforeach; ?>
              <?php endif; ?>
              <?php if ((float) ($priceData->service_charge ?? 0) > 0): ?>
                <div class="price-item">
                  <span>Platform Fee</span>
                  <span class="text-nowrap">Rp <?= number_format((float) $priceData->service_charge, 0, ',', '.') ?></span>
                </div>
              <?php endif; ?>
              <div class="price-item">
                <span>Estimated Payment Charge</span>
                <span id="villaAdmissionFee" class="text-nowrap">Rp 0</span>
              </div>
              <div class="price-item price-total">
                <span>Total Payable</span>
                <span id="villaTotalPrice" class="text-nowrap">Rp <?= number_format($baseVillaPrice, 0, ',', '.') ?></span>
              </div>
            </div>
          <?php endif; ?>

          <p class="text-muted small mt-3 mb-0">
            Payment charge is estimated by channel. Final payable amount is confirmed on the hosted Xendit payment page.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Native <dialog>: Payment Confirmation -->
  <dialog id="villaPayConfirmDialog" class="villa-confirm-dialog" aria-labelledby="villaPayDialogTitle">
    <div class="p-4 border-bottom">
      <h1 id="villaPayDialogTitle" class="h5 fw-bold mb-0">Confirm Payment</h1>
    </div>
    <div class="p-4">
      <p class="mb-2"><?= htmlspecialchars($confirmMessage, ENT_QUOTES, 'UTF-8') ?></p>
      <p class="small text-muted mb-0">
        Selected method: <strong id="villaConfirmChannelText">-</strong><br>
        Estimated total: <strong id="villaConfirmTotalText">-</strong>
      </p>
    </div>
    <div class="p-3 bg-light border-top d-flex justify-content-end gap-2">
      <form method="dialog" class="d-flex gap-2">
        <button type="submit" value="cancel" class="btn btn-outline-secondary" autofocus>Cancel</button>
        <button type="submit" value="confirm" class="btn villa-pay-btn px-4">Continue to Payment</button>
      </form>
    </div>
  </dialog>

  <script>
    (function() {
      const basePrice = <?= json_encode($baseVillaPrice) ?>;
      const defaultSubmitLabel = <?= json_encode($submitLabel) ?>;

      const form = document.getElementById('villaPaymentMethodForm');
      const radios = Array.from(document.querySelectorAll('input[name="paymentMethod"]'));
      const bankDropdown = document.getElementById('villaBankDropdown');
      const bankButtons = Array.from(document.querySelectorAll('.bank-logo'));
      const resolvedMethodInput = document.getElementById('villaResolvedMethodInput');
      const proceedBtn = document.getElementById('villaProceedBtn');
      const errorBox = document.getElementById('villaPaymentError');
      const confirmDialog = document.getElementById('villaPayConfirmDialog');
      const confirmChannelText = document.getElementById('villaConfirmChannelText');
      const confirmTotalText = document.getElementById('villaConfirmTotalText');

      let selectedMethod = '';
      let selectedBank = '';
      let latestTotal = basePrice;
      let isConfirmed = false;

      function formatRupiah(number) {
        return 'Rp\u00A0' + Math.round(number).toLocaleString('id-ID');
      }

      function showError(msg) {
        errorBox.textContent = msg;
        errorBox.classList.remove('d-none');
      }

      function clearError() {
        errorBox.textContent = '';
        errorBox.classList.add('d-none');
      }

      function updatePrices(method) {
        let fee = 0;
        if (method === 'bank') {
          fee = 15000;
        } else if (method === 'QRIS') {
          fee = Math.round(basePrice * 0.01);
        } else if (method === 'CC') {
          fee = Math.round(basePrice * 0.039);
        }
        latestTotal = basePrice + fee;
        document.getElementById('villaAdmissionFee').textContent = formatRupiah(fee);
        document.getElementById('villaTotalPrice').textContent = formatRupiah(latestTotal);
        proceedBtn.textContent = defaultSubmitLabel + ' (' + formatRupiah(latestTotal) + ')';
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
          selectedBank = (btn.getAttribute('data-bank') || '').toUpperCase();
          clearError();
          bankButtons.forEach(function(b) {
            const active = b === btn;
            b.classList.toggle('active', active);
            b.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
        });
      });

      if (confirmDialog) {
        confirmDialog.addEventListener('close', function() {
          const choice = confirmDialog.returnValue;
          confirmDialog.returnValue = '';
          if (choice === 'confirm') {
            isConfirmed = true;
            proceedBtn.disabled = true;
            proceedBtn.textContent = 'Processing...';
            form.submit();
          }
        });
      }

      form.addEventListener('submit', function(e) {
        if (!selectedMethod) {
          e.preventDefault();
          showError('Please choose a payment method before proceeding.');
          if (radios.length > 0) radios[0].focus();
          return;
        }

        if (selectedMethod === 'bank' && !selectedBank) {
          e.preventDefault();
          showError('Please select a Virtual Account bank before proceeding.');
          if (bankButtons.length > 0) bankButtons[0].focus();
          return;
        }

        const resolvedCode = selectedMethod === 'bank' ? selectedBank : selectedMethod;
        resolvedMethodInput.value = resolvedCode;

        if (!isConfirmed && confirmDialog && typeof confirmDialog.showModal === 'function') {
          e.preventDefault();
          confirmChannelText.textContent = selectedMethod === 'bank'
            ? 'Bank Transfer (' + selectedBank + ' Virtual Account)'
            : (selectedMethod === 'CC' ? 'Credit Card' : 'QRIS');
          confirmTotalText.textContent = formatRupiah(latestTotal);
          confirmDialog.showModal();
          return;
        }

        proceedBtn.disabled = true;
        proceedBtn.textContent = 'Processing...';
      });

      window.addEventListener('pageshow', function() {
        isConfirmed = false;
        proceedBtn.disabled = false;
        const checked = form.querySelector('input[name="paymentMethod"]:checked');
        if (checked) {
          selectedMethod = checked.value;
          updatePrices(selectedMethod);
          bankDropdown.hidden = selectedMethod !== 'bank';
        } else {
          proceedBtn.textContent = defaultSubmitLabel;
        }
      });
    })();
  </script>
</main>
