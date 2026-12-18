<?php
  $buttons = "";
  $pendingBookingId = (string) ($booking_id ?? ($room->id ?? ''));
  switch ($status) {
    case 'Open':
      $payNowLink = !empty($room->payment_page_url)
        ? '<a class="btn btn-success text-light" href="' . safe_url($room->payment_page_url) . '">Pay Now</a>'
        : '';
      $changePaymentLink = $pendingBookingId !== ''
        ? '<a class="btn btn-warning text-dark fw-semibold" href="' . base_url('payment_methods/pending/' . rawurlencode($pendingBookingId)) . '"><i class="bi bi-credit-card me-1" aria-hidden="true"></i>Payment Method</a>'
        : '';
      $buttons = '
          <hr>
          <div class="booking-details-content flex-wrap" style="gap: 12px;">
            ' . $payNowLink . '
            ' . $changePaymentLink . '
          </div>
          <br>
        </div>
        <br>
      ';
      break;
    case 'Expired':
      $buttons = NULL;
      break;
    case 'Cancelled':
      $buttons = NULL;
      break;
    case 'Settled':
      $buttons = '
        <hr>
        <div class="booking-details-content">
          <a type="button" name="buttonReceipt" class="btn btn-primary text-light" href="' . safe_url($room->receipt ?? '') . '"><i class="me-2 bi bi-download"></i>Download Receipt </a>
          <a type="button" name="buttonConfirmation" class="btn btn-outline-secondary text-dark" href="' . safe_url($room->confirmation ?? '') . '">Booking Confirmation <i class="ms-2 bi bi-download"></i></a>
        </div>
        <br>
      </div>';
      break;
    default:
      break;
  }
 ?>
<main>
  <div class="booking-container">
    <div class="hotel-content">
      <h3>Hotel Details</h3>
      <hr>
      <div class="booking-details-content">
        <img src="<?= safe_url($room->project_photo[1] ?? '') ?>" alt="img-hotel">
        <div class="hotel-info">
          <div>
            <h4><strong><?= e($room->project_name ?? '') ?></strong></h4>
            <h6>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#44f" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
              </svg>
              <?=$room->project_name == "Anagata Tanjung Benoa Bali" ? "Jalan Telaga Waja No.5, Tanjung Benoa, Kuta Selatan" : ($room->project_name == "Anagata Canggu Bali" ? "Jalan Pantai Barawa No.99, Tibubeneng, Kuta Utara" : "Jl. Pantai Berawa No.99, Tibubeneng, Badung, Bali 80361") ;?>
            </h6>
          </div>
        </div>
      </div>
      <hr>
      <br/>
      <div class="hotel-details-content">
        <div class="hotel-info-title">
          <h6>ID Member</h6>
          <h6>Customer Name</h6>
          <h6>Purchased On</h6>
          <h6>Room Type</h6>
        </div>
        <div class="hotel-info-data">
          <h6><?= e($room->id_member ?? '') ?></h6>
          <h6><?= e($room->customer_name ?? '') ?></h6>
          <h6><?= e($room->purchased_on ?? '') ?></h6>
          <h6><?= e($room->room_type ?? '') ?></h6>
        </div>
      </div>
    </div>
    <div class="booking-content">
      <div style="border:1px solid #e3e3e3;background-color: #fff;">
        <h3>Booking Details</h3>
        <hr>
        <div class="booking-details-content">
          <div class="booking-item">
            <p class="content-label">Booked By</p>
            <p class="content-detail"><?= e($room->customer_name ?? '') ?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Check-In</p>
            <p class="content-detail"><?= e($room->date_start ?? '') ?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Check-Out</p>
            <p class="content-detail"><?= e($room->date_end ?? '') ?></p>
          </div>
        </div>
      <?=$buttons ?>
    </div>
  </div>
</main>
