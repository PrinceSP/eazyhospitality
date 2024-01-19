<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Eazy Hospitality">
  <meta name="author" content="Prince Siachin Pasombaran">
  <title>Eazy Hospitality</title>
  <link rel="shortcut icon" href="<?= base_url() ?>/asset/img/singlemhi.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url() ?>/asset/css/custom.css" type="text/css" rel="stylesheet">

</head>
<body>
  <?= $content ?>
  <?= @$js ?>
  <script type="text/javascript">
    function moveNextInput(currentInput,nextInput){
      const maxLength = currentInput.getAttribute('maxLength').length
      const currentLength = currentInput.value.length
      if (currentLength === maxLength && nextInput) {
        document.getElementById(nextInput).focus()
        validateOTP()
      }
    }

    function validateOTP() {
      // Add your OTP validation logic here

      // Example: Check if all OTP fields are filled
      const otpFields = ['otp1', 'otp2', 'otp3', 'otp4'];
      const allFieldsFilled = otpFields.every(field => document.getElementById(field).value.length === 1);
      const noneEmpty = otpFields.every(field => document.getElementById(field).value !== null);

      if (allFieldsFilled && noneEmpty) {
        // Show the new password and verify password fields
        document.getElementById('newPasswordContainer').style.display = 'block';
        document.getElementById('verifyNewPassword').style.display = 'block';
      } else {
        // Hide the new password and verify password fields if OTP fields are not filled
        document.getElementById('newPasswordContainer').style.display = 'none';
        document.getElementById('verifyNewPassword').style.display = 'none';
      }
    }

    function validatePassword(){
      const newPassword = document.getElementById('newPassword').value;
      const verifyPassword = document.getElementById('verifyPassword').value;
      // console.log(newPassword,verifyPassword);
      if (newPassword === verifyPassword) {
        alert('Passwords match! Proceed with your logic.');
      } else {
        alert('Passwords do not match.');
      }
    }
  </script>
</body>
</html>
