<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="indonesia jaman sekarang - Premium site template for INDONESIA JAMAN SEKARANG agencies, transfers and tickets.">
    <meta name="author" content="Prince Siachin Pasombaran">
    <title>INDONESIA JAMAN SEKARANG</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="<?=base_url()?>/asset/img/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="<?=base_url()?>/asset/img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?=base_url()?>/asset/img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?=base_url()?>/asset/img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="<?=base_url()?>/asset/img/apple-touch-icon-144x144-precomposed.png">
    <!-- GOOGLE WEB FONT -->
    <link href="https://fonts.googleapis.com/css?family=Gochi+Hand|Montserrat:300,400,700" rel="stylesheet">
    <!-- COMMON CSS -->
	  <link href="<?=base_url()?>/asset/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?=base_url()?>/asset/css/style.css" rel="stylesheet">
	  <link href="<?=base_url()?>/asset/css/vendors.css" rel="stylesheet">

	<!-- CUSTOM CSS -->
	  <link href="<?=base_url()?>/asset/css/custom.css" type="text/css" rel="stylesheet">

</head>

<body>

    <div id="preloader">
        <div class="sk-spinner sk-spinner-wave">
            <div class="sk-rect1"></div>
            <div class="sk-rect2"></div>
            <div class="sk-rect3"></div>
            <div class="sk-rect4"></div>
            <div class="sk-rect5"></div>
        </div>
    </div>
    <!-- End Preload -->

    <div class="layer"></div>
    <!-- Mobile menu overlay mask -->

    <!-- Header================================================== -->
    <header>


        <div class="container">
            <div class="row">
                <div class="col-3">
                    <div id="logo_home">
						<h1>
							<a href="<?=base_url() ?>" title="INDONESIA JAMAN SEKARANG">INDONESIA JAMAN SEKARANG</a></h1>
                    </div>
                </div>
                <nav class="col-9" style="text-align: right;">
                    <a class="cmn-toggle-switch cmn-toggle-switch__htx open_close" href="javascript:void(0);"><span>Menu mobile</span></a>
                    <div class="main-menu">
                        <div id="header_menu">
                            <img src="<?=base_url()?>/asset/img/logo_sticky.png" width="160" height="34" alt="INDONESIA JAMAN SEKARANG" data-retina="true">
                        </div>
                        <a href="#" class="open_close" id="close_in"><i class="icon_set_1_icon-77"></i></a>
                         <ul>
                    	<?php

						if ($this->session->userdata('token') != "")
						{
							echo '<li class="submenu" ><a href="'.base_url().'" >Home | </a></li>';
							echo '<li class="submenu" ><a href="'.base_url('myproperty').'" >My Property | </a></li>';
							echo '<li class="submenu" ><a href="'.base_url('profile').'" >Profile | </a></li>';
							echo '<li class="submenu"><a href="'.base_url('mybooking').'" >My Booking | </a></li>';
							echo '<li class="submenu"><a href="'.base_url("login/logout").'">LOGOUT</a></li>';
						}
						else
						{
							echo '<li class="submenu" ><a href="'.base_url('login').'" >Sign in  | </a></li>';
							echo '<li class="submenu"><a href="'.base_url('register').'" >Sign Up</a></li>';
						}
                        ?>
                        </ul>

                    </div><!-- End main-menu -->
					<ul id="top_tools">
<!--                    	<?php

						if ($this->session->userdata('token') != "")
						{
							echo '<li style="border-right: 1px solid"><a href="'.base_url().'" >Home</a></li>';
							echo '<li style="border-right: 1px solid"><a href="'.base_url('myproperty').'" >My Property</a></li>';
							echo '<li style="border-right: 1px solid"><a href="'.base_url('profile').'" >Profile</a></li>';
							echo '<li style="border-right: 1px solid"><a href="'.base_url('mybooking').'" >My Booking</a></li>';
							echo '<li><a href="'.base_url("login/logout").'">LOGOUT</a></li>';
						}
						else
						{
							echo '<li style="border-right: 1px solid"><a href="'.base_url('login').'" >Sign in</a></li>';
							echo '<li><a href="'.base_url('register').'" >Sign Up</a></li>';
//							echo '<li><a href="#sign-in-dialog" id="access_link">Sign in</a></li>';
						}
                        ?>
-->
                    </ul>

                </nav>
            </div>
        </div><!-- container -->
    </header><!-- End Header -->

<!-- load content -->
		<?=$content?>

	<!-- End main -->

    <footer class="revealed">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3>Contact us</h3>

                    <a href="https://api.whatsapp.com/send?phone=+628111717535&text=Halo, I Need More Information"> <img src="<?=base_url('asset/img')?>/whatsapp.png" alt="" width="20px" /> +62 811-1717-535</a>
                    <br/> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Monday to Friday 09.00am – 06.00pm (WIB)
                    <br/><br/>
                    <a href="mailto:support@eazyproperty.co.id" > <img src="<?=base_url('asset/img')?>/mail-icon.png" alt="" width="20px" /> support@eazyproperty.co.id</a>
                </div>
                <div class="col-md-3">
                    <h3>About</h3>
                    <ul>
                        <li><a href="#">About Us</a></li>
                        <li><a href="<?=base_url('faq')?>">FAQ</a></li>
                        <li><a href="<?=base_url('login')?>">Sign in</a></li>
                         <li><a href="<?=base_url('tac')?>">Terms and Condition</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h3>Discover</h3>
                    <ul>
                        <li><a href="#">Community blog</a></li>
                        <li><a href="#">Tour guide</a></li>
                        <li><a href="#">Wishlist</a></li>
                         <li><a href="#">Gallery</a></li>
                    </ul>
                </div>
            </div><!-- End row -->
            <div class="row">
                <div class="col-md-12">
                    <div id="social_footer">
                        <ul>
                            <li><a href="#"><i class="icon-facebook"></i></a></li>
                            <li><a href="#"><i class="icon-twitter"></i></a></li>
                            <li><a href="#"><i class="icon-instagram"></i></a></li>
                            <li><a href="#"><i class="icon-youtube-play"></i></a></li>
                        </ul>
                        <p>© Indonesia Jaman Sekarang 2023</p>
                    </div>
                </div>
            </div><!-- End row -->
        </div><!-- End container -->
    </footer><!-- End footer -->

	<div id="toTop"></div><!-- Back to top button -->

	<!-- Search Menu -->
	<div class="search-overlay-menu">
		<span class="search-overlay-close"><i class="icon_set_1_icon-77"></i></span>
		<form role="search" id="searchform" method="get">
			<input value="" name="q" type="search" placeholder="Search..." />
			<button type="submit"><i class="icon_set_1_icon-78"></i>
			</button>
		</form>
	</div><!-- End Search Menu -->

	<!-- Sign In Popup -->
	<div id="sign-in-dialog" class="zoom-anim-dialog mfp-hide">
		<div class="small-dialog-header">
			<h3>Sign In</h3>
		</div>
		<form method="post" action="<?=base_url('login/logpros')?>">
			<div class="sign-in-wrapper">
				<div class="form-group">
					<label>Email</label>
					<input type="text" class="form-control" name="email" id="email">
					<i class="icon_mail_alt"></i>
				</div>
				<div class="form-group">
					<label>Password</label>
					<input type="password" class="form-control" name="password" id="password" value="">
					<i class="icon_lock_alt"></i>
				</div>
				<div class="clearfix add_bottom_15">
					<div class="checkboxes float-left">
						<input id="remember-me" type="checkbox" name="check">
						<label for="remember-me">Remember Me</label>
					</div>
					<div class="float-right"><a id="forgot" href="javascript:void(0);">Forgot Password?</a></div>
				</div>
				<div class="text-center"><input type="submit" value="Log In" class="btn_login"></div>
				<div class="text-center">
					Don’t have an account? <a href="javascript:void(0);">Register</a>
				</div>
				<div id="forgot_pw">
					<div class="form-group">
						<label>Please confirm login email below</label>
						<input type="email" class="form-control" name="email_forgot" id="email_forgot">
						<i class="icon_mail_alt"></i>
					</div>
					<p>You will receive an email containing a link allowing you to reset your password to a new preferred one.</p>
					<div class="text-center"><input type="submit" value="Reset Password" class="btn_1"></div>
				</div>
			</div>
		</form>
		<!--form -->
	</div>
	<!-- /Sign In Popup -->

    <!-- Common scripts -->
    <script src="<?=base_url()?>/asset/js/jquery-2.2.4.min.js"></script>
    <script src="<?=base_url()?>/asset/js/common_scripts_min.js"></script>
    <script src="<?=base_url()?>/asset/js/functions.js"></script>
    <script src="https://kit.fontawesome.com/ae07725800.js" crossorigin="anonymous"></script>

	<!-- NOTIFY BUBBLES  -->
<!--	<script src="<?=base_url()?>/asset/js/notify_func.js"></script>-->

	<?=@$js?>
<!--dibawah untuk page 2-->


<!--end dibawah untuk page 2-->

</body>

</html>
