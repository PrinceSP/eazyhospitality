<main>
  <div class="booking-container">
    <div class="hotel-content">
      <h3>Hotel Details</h3>
      <hr>
      <div class="booking-details-content">
        <img src="<?=$room->project_photo[1] ?>" alt="image">
        <div class="hotel-info">
          <div>
            <h4><strong><?=$room->project_name ?></strong></h4>
            <h6>
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="#44f" class="bi bi-geo-alt-fill" viewBox="0 0 16 16">
                <path d="M8 16s6-5.686 6-10A6 6 0 0 0 2 6c0 4.314 6 10 6 10zm0-7a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/>
              </svg>
              <?=$room->project_name == "Anagata Tanjung Benoa Bali" ? "Jalan Telaga Waja No.5, Tanjung Benoa, Kuta Selatan" : ($room->project_name == "Anagata Canggu Bali" ? "Jalan Pantai Barawa No.99, Tibubeneng, Kuta Utara" : "JALAN JIMBARAN HIJAU KELOD, BADUNG 80361 BALI, Indonesia") ;?>
            </h6>
          </div>
        </div>
      </div>
      <hr>
      <br/>
      <div class="hotel-details-content">
        <div class="hotel-info-title">
          <h6>ID Member</h6>
          <h6>ID KTP</h6>
          <h6>Customer Name</h6>
          <h6>Purchased On</h6>
          <h6>Room Type</h6>
          <h6>Bed Size</h6>
          <h6>Notes</h6>
        </div>
        <div class="hotel-info-data">
          <h6><?=$room->id_member?></h6>
          <h6><?=@$bookingDetails->id_ktp?></h6>
          <h6><?=$room->customer_name?></h6>
          <h6><?=$room->purchased_on?></h6>
          <h6><?=$room->room_type?></h6>
          <h6><?=@$bookingDetails->bed_size?></h6>
          <h6><?php echo @$bookingDetails->notes == '' ? "-" : @$bookingDetails->notes?></h6>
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
            <p class="content-detail"><?=$room->customer_name?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Check-In</p>
            <p class="content-detail"><?=$room->date_start?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Check-Out</p>
            <p class="content-detail"><?=$room->date_end?></p>
          </div>
        </div>
        <hr>
        <div class="booking-details-content">
          <div class="booking-item">
            <p class="content-label">Payment Method</p>
            <p class="content-detail"><?=@$json->payment_method?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Payment Status</p>
            <p class="content-detail payment-status"><?=@$json->payment_status?></p>
          </div>
          <div class="booking-item">
            <p class="content-label">Transaction Status</p>
            <p class="content-detail payment-status"><?=@$bookingDetails->transaction_status?></p>
          </div>
        </div>
        <hr>
        <div class="booking-details-content">
          <button type="button" name="buttonReceipt" class="btn btn-primary">Receipt</button>
          <button type="button" name="buttonConfirmation" class="btn btn-primary">Booking Confirmation</button>
        </div>
        <br>
      </div>
      <br>
      <div>
        <p>By clicking this button, you acknowledge that you have read and agreed the Terms & Condition of Eazy Hospitality.</p>
        <button type="Submit" name="cancellation" class="btn btn-danger">Cancel</button>
      </div>
    </div>
  </div>
</main>
