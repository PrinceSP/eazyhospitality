<script type="text/javascript">
  document.addEventListener("DOMContentLoaded",()=>{
    document.getElementById("loginAuth").addEventListener('click', () => window.location.href = "<?=base_url('login')?>");
    document.getElementById("signUpAuth").addEventListener('click', () => window.location.href = "<?=base_url('register')?>");
  })
</script>
<div class="unauthorized">
  <div class="unauthorized-contents">
    <h4>Unauthorized Access</h4>
    <h2>Sorry, you're not authorized to access this page</h2>
    <p>You may need to <strong style="color:#8a61f2;">log in</strong> or <strong style="color:#8a61f2;">sign up</strong> for an account. If you are already logged in, there may be a problem with your account permissions.</p>
    <div>
      <button id="loginAuth" type="button" class="btn btn-lg btn-primary">Login</button>
      <p>Don't have an account?</p>
      <button id="signUpAuth" type="button" class="btn btn-lg btn-outline-dark">Sign up</button>
    </div>
  </div>
</div>
