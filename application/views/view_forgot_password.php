<!-- view_forgot_password.php -->

<div class="container mt-5">
   <div class="row justify-content-center">
     <div class="col-md-6">
       <div class="card">
         <div class="card-header">
           Forgot Password
         </div>
         <div class="card-body">
           <?php if (isset($success_message)) : ?>
                <!-- Bootstrap Alert for Success Message -->
                <div id="successMessage" class="alert alert-success" role="alert">
                    <?php echo $success_message; ?>
                </div>
                <script>
                    // Automatically hide the success message after 5 seconds (5000 milliseconds)
                    setTimeout(function(){
                        document.getElementById("successMessage").style.display = "none";
                    }, 5000);
                </script>
            <?php endif; ?>
           <form method="post" id="forgotPasswordForm" action="<?= base_url('forgotpassword') ?>">
             <div class="form-group">
               <label for="email">Email address</label>
               <input name="forgotPasswordemail" type="text" class="form-control" id="emailForgot" placeholder="Enter your email" required>
             </div>
             <button type="submit" class="btn btn-primary" id="resetPasswordLink">Request OTP to email</button>
           </form>
         </div>
       </div>
     </div>
   </div>
 </div>
