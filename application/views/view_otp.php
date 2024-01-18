<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card">
        <div class="card-header">
          Enter OTP
        </div>
        <div class="card-body">
          <form id="otpForm">
            <div class="form-group">
              <label for="otp">Enter 4-digit OTP</label>
              <input type="text" class="form-control" id="otp" maxlength="4" pattern="\d{4}" placeholder="1234" required>
            </div>
            <button type="button" class="btn btn-primary" onclick="validateOTP()">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
