<?php
  $selected = $payment['selected'];
  $details  = $payment['details'];
  $car_info = $selected['car_info'];
  $price_data = $selected['price_data'];
  $modeLabels = [1 => 'Airport Transfer', 2 => 'Rent with Driver', 3 => 'Rent without Driver'];
  $modeLabel = $modeLabels[$selected['mode']] ?? 'Rent with Driver';
?>

<!-- Back Button Navigation -->
<nav class="car-booking-topbar" aria-label="Booking navigation">
  <div class="container">
    <a href="<?= base_url('car_rental/booking_step2') ?>" 
       class="car-back-btn" aria-label="Go back to review">
      <span aria-hidden="true">←</span> Back to Review
    </a>
  </div>
</nav>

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

<main id="main-content" role="main">
  <style>
    body {
      background-color: #f4f6f9;
      font-family: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    .payment-container {
      margin-top: 40px;
      margin-bottom: 60px;
    }
    .card {
      border-radius: 12px;
      border: none;
      box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }
    .card h5 {
      font-weight: 600;
    }
    .method-option {
      cursor: pointer;
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 15px;
      transition: all 0.2s ease-in-out;
      margin-bottom: 12px;
    }
    .method-option:hover {
      border-color: #007bff;
      background-color: #f0f7ff;
    }
    .method-option.active {
      border-color: #007bff;
      background-color: #e7f1ff;
    }
    .method-option input {
      margin-right: 10px;
    }
    .bank-dropdown {
      display: none;
      margin-top: 15px;
    }
    .bank-logos {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 12px;
    }
    .bank-logo {
      border: 1px solid #dee2e6;
      border-radius: 8px;
      padding: 10px;
      text-align: center;
      cursor: pointer;
      background: #fff;
      transition: all 0.2s ease;
    }
    .bank-logo:hover {
      border-color: #007bff;
      background: #f0f7ff;
    }
    .bank-logo.active {
      border-color: #007bff;
      background: #e7f1ff;
    }
    .bank-logo img {
      max-width: 80px;
      height: auto;
    }
    .price-item {
      display: flex;
      justify-content: space-between;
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
      margin-top: 15px;
      border-top: 2px solid #dee2e6;
      padding-top: 12px;
      color: #000;
    }
    #proceedBtn {
      font-weight: 600;
      padding: 12px;
      border-radius: 8px;
    }
    input[name='paymentMethod'] {
      -webkit-appearance: none;
      appearance: none;
    }
  </style>

  <div class="container payment-container">
    <button onclick="window.location.href='<?= base_url('car_rental/booking_step2') ?>'" class="btn btn-outline-secondary mb-4">
      ← Back to Review
    </button>

    <div class="row">
      <!-- Left: Payment Methods -->
      <div class="col-lg-5 mb-4">
        <div class="card p-4">
          <h5 class="mb-4">Choose Payment Method</h5>

          <!-- Bank Transfer -->
          <label class="method-option d-flex align-items-center">
            <input type="radio" name="paymentMethod" value="bank">
            <div>
              <div class="font-weight-bold">Bank Transfer</div>
            </div>
          </label>
          <div id="bankDropdown" class="bank-dropdown">
            <div class="bank-logos">
              <div class="bank-logo" onclick="selectBank('BRI', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BRI.webp" alt="BRI">
              </div>
              <div class="bank-logo" onclick="selectBank('BNI', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BNI.webp" alt="BNI">
              </div>
              <div class="bank-logo" onclick="selectBank('Mandiri', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/MANDIRI.webp" alt="Mandiri">
              </div>
              <div class="bank-logo" onclick="selectBank('Permata', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/PERMATA.webp" alt="Permata">
              </div>
              <div class="bank-logo" onclick="selectBank('BSI', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/BSI.webp" alt="BSI">
              </div>
              <div class="bank-logo" onclick="selectBank('CIMB', this)">
                <img src="https://raw.githubusercontent.com/PrinceSP/bank-images/89994d75b33f121c3d3ac787a97317e8d0fe6f92/CIMB.webp" alt="CIMB">
              </div>
            </div>
          </div>

          <!-- QRIS -->
          <label class="method-option d-flex align-items-center">
            <input type="radio" name="paymentMethod" value="qris">
            <div>
              <div class="font-weight-bold">QRIS</div>
            </div>
          </label>

          <!-- Credit Card -->
          <label class="method-option d-flex align-items-center">
            <input type="radio" name="paymentMethod" value="cc">
            <div>
              <div class="font-weight-bold">Credit Card</div>
            </div>
          </label>

          <button id="proceedBtn" class="btn btn-primary btn-block mt-4" disabled>
            Proceed to Payment
          </button>
        </div>
      </div>

      <!-- Right: Price Breakdown -->
      <div class="col-lg-7">
        <div class="card p-4">
          <h5 class="mb-2"><?= $car_info->car_name ?></h5>
          <small class="text-muted"><?= $modeLabel ?></small>
          <hr>
          <h5 class="mb-4">Price Breakdown</h5>
          <div id="priceList">
            <div class="price-item">
              <span><?= $price_data->night ?? 1 ?> day(s) x 1 unit</span>
              <span>Rp <?= number_format($price_data->price ?? 0, 0, ',', '.') ?></span>
            </div>
            <?php if (isset($price_data->driver_price) && $price_data->driver_price > 0): ?>
            <div class="price-item">
              <span>Driver Fee</span>
              <span>Rp <?= number_format($price_data->driver_price, 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <div class="price-item">
              <span>Taxes</span>
              <span>Included</span>
            </div>
            <div class="price-item">
              <span>Service Fee</span>
              <span>Rp <?= number_format($price_data->service_charge ?? 0, 0, ',', '.') ?></span>
            </div>
            <div class="price-item">
              <span>Payment Charge</span>
              <span id="admissionFee">Rp 0</span>
            </div>
            <div class="price-item price-total">
              <span>Total Price</span>
              <span id="totalPrice">Rp <?= number_format($price_data->total ?? 0, 0, ',', '.') ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const baseTotal = <?= (float) ($price_data->total ?? 0) ?>;
    let selectedMethod = "";
    let selectedBank = "";

    function formatRupiah(number) {
      return 'Rp ' + number.toLocaleString('id-ID');
    }

    function updatePrices(method) {
      let admissionFee = 0;
      let totalPrice = baseTotal;

      if (method === 'bank') {
        admissionFee = 15000;
      } else if (method === 'qris') {
        admissionFee = Math.round(baseTotal * 0.01);
      } else if (method === 'cc') {
        admissionFee = Math.round(baseTotal * 0.035);
      }
      totalPrice += admissionFee;

      document.getElementById('admissionFee').innerText = formatRupiah(admissionFee);
      document.getElementById('totalPrice').innerText = formatRupiah(totalPrice);
    }

    const options = document.querySelectorAll('.method-option');
    const proceedBtn = document.getElementById('proceedBtn');
    const bankDropdown = document.getElementById("bankDropdown");

    options.forEach(function(option) {
      option.addEventListener('click', function() {
        options.forEach(function(o) { o.classList.remove('active'); });
        option.classList.add('active');

        var input = option.querySelector('input');
        input.checked = true;
        selectedMethod = input.value;
        updatePrices(input.value);

        if (selectedMethod === "bank") {
          bankDropdown.style.display = "block";
        } else {
          bankDropdown.style.display = "none";
          selectedBank = "";
        }

        proceedBtn.disabled = false;
        proceedBtn.onclick = function() {
          if (selectedMethod === "bank" && !selectedBank) {
            alert("Please select a bank before proceeding.");
            return;
          }

          if (confirm("Do you want to proceed the payment?")) {
            var method = selectedMethod === "bank" ? selectedBank.toLowerCase() : selectedMethod.toLowerCase();
            window.location.href = "<?= base_url('car_rental/create') ?>?method=" + method;
          }
        };
      });
    });

    function selectBank(bank, el) {
      selectedBank = bank;
      document.querySelectorAll(".bank-logo").forEach(function(b) { b.classList.remove("active"); });
      el.classList.add("active");
    }
  </script>
</main>
