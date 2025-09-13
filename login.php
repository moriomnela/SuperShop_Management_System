<?php 
session_start();

$errors = [
    'login' => $_SESSION['login_error']?? '',
    'register' => $_SESSION['register_error']?? '',
];
$activeForm = $_SESSION['active_form']?? 'login';

session_unset();

function showError($error){
    return !empty($error) ? "<p class='error-message'>$error</p>":'';
}

function isActiveForm($formName,$activeForm){
    return $formName === $activeForm ? 'active':'';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>Login and Sign in</title>
	<!-- Favicons -->
	<link rel="icon" type="image/png" href="assets/img/Homepage-1/favicon-1.png">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="assets/css/bootstrap.min.css">
	<!-- aminated CSS -->
	<link rel="stylesheet" href="assets/css/animate.min.css">
	<!-- font awesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<!-- Animate CSS -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- Nice Select CSS -->
	<link rel="stylesheet" href="assets/css/nice-select.css">
	<!-- Swiper -->
   <link rel="stylesheet" href="assets/css/swiper-bundle.min.css"> 
	<!-- Magnific -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- Mean menu -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- default CSS -->
	<link rel="stylesheet" href="assets/css/default.css">
	<!-- Custom CSS -->
	<link rel="stylesheet" href="assets/css/style.css"> 
	<link rel="stylesheet" href="assets/css/themify-icons.css">
	<link rel="stylesheet" href="assets/css/responsive.css">
	<!-- slick CSS -->
	 <link rel="stylesheet" href="assets/css/slick.css">
</head>

<body >
   <!--Header- area Start-->
<header>
	<div class="header-area-top align-items-center">
      <div class="container">
		<div class="row">
			 <div class="col-xl-6">
					<ul>
						<li>
							<i class="far fa-clock"></i>
							<span>"Monday - Friday : 10 AM to 8PM"</span> 
						</li>
					</ul>
			 </div>
			 <div class="col-xl-6">
				<ul class="top_header_logo">
					<li>
						<a href="#"><i class="fab fa-facebook-f"></i></a>
					</li>
					<li>
						<a href="#"><i class="fab fa-twitter"></i></a>
					</li>
					<li>
						<a href="#"><i class="fab fa-linkedin-in"></i></a>
					</li>
					<li>
						<a href="#"><i class="fab fa-instagram"></i></a>
					</li>
				</ul>
			 </div>
		</div>
      </div>
    </div>
	<div class="header-main">
	   <div class="container">
			<div class="row align-items-center">
				<div class="col-xl-3">
					<div class="logo">
						<a href="#">
							<img src="assets/img/logo-2.png" alt="">
						</a>
					</div>
		        </div>
				<div class="col-xl-5">
					<div class="search-bar">
						<input type="text"name="search" placeholder="Enter your product name....">
						<i class="fa-solid fa-magnifying-glass"></i>
					</div>
				</div>
				<div class="col-xl-2">
					<div class="contactinfo">
						<div class="call-icon">
							<i class="fa-solid fa-phone"></i>
						</div>
						<div class="content">
							<span>Call Us</span>
							<a href="tel:+1234567890">01934580820</a>
						</div>
					</div>
			   </div>
			   <div class="col-xl-2">
					<div class="header__icon d-flex align-items-center justify-content-end">
						<div class="header__info-user  ml-10">
							<button class="tp-search-toggle"><i class="fa-regular fa-user"></i></button>
						</div>
						<div class="header__info-wishlist tpcolor__greenish ml-10">
							<button class="tp-search-toggle"><i class="fa-regular fa-heart"></i></button>
						</div>
						<div class="header__info-cart tpcolor__oasis ml-10 tp-cart-toggle">
							<button class="tp-search-toggle"><i class="fa-solid fa-bag-shopping"></i></i></button>
						</div>
					</div>
			   </div>
		   </div>
	    </div>
    </div>
    <div class="header_menu">
		<div class="main-menu text-center pt-20 pb-20">
			<nav id="mobile-menu">
				<ul>
					<li><a href="index.php">Home</a>
					</li>
					<li><a href="#">Grocery item</a></li>
					<li><a href="#">Snacks and Drinks</a></li>
					<li><a href="#">Fruits</a></li>
					<li><a href="#">Vegetable</a></li>
				</ul>
			</nav>
		</div>
		<div class="mobile-menu"></div>
	</div>	
</header>
 <!--Header- area end -->
<main>
    <div class="container auth-section">
        <div class="row g-4">
            <!-- Login Box -->
            <div class="col-lg-6">
                <div class="auth-box">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2">
                            <i class="fa-regular fa-user"></i>
                        </div>
                        <div>
                            <div class="auth-title">Login Here</div>
                            <div class="auth-desc">Your personal data will be used to support your experience throughout this website, to manage access to your account.</div>
                        </div>
                    </div>
                    <div class="form-box" id="login-form">
                        <form action="index.php" method="post">
                            <?=showError($errors ['login']);?>
                            <div class="mb-3">
                                <input type="text"  name="email" class="form-control" placeholder="Username / email address">
                            </div>
                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Password">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="remember">
                                    <label class="form-check-label" for="remember">Remember me</label>
                                </div>
                                <a href="#" class="forgot-link">Forget Password</a>
                            </div>
                            <button type="submit" class="btn-login">Login Now →</button> 
                       </form>
                    </div>
                </div>
            </div>
            <!-- Signup Box -->
            <div class="col-lg-6">
                <div class="auth-box">
                    <div class="d-flex align-items-center mb-3">
                        <div class="me-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="#555" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-lock"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <div>
                            <div class="auth-title">Sign Up</div>
                            <div class="auth-desc">Your personal data will be used to support your experience throughout this website, to manage access to your account.</div>
                        </div>
                    </div>
                  <div class="from-box" id="register-form">
                        <form action="Customer_details.php"  method="POST">
                            <?= showError($errors ['register']);?>
                            <div class="mb-3">
                                <input type="text"  name="reg_name"  class="form-control" placeholder="User name">
                            </div>
                            <div class="mb-3">
                                <input type="email"   name="reg_email" class="form-control" placeholder="Email address">
                            </div>
                            <div class="mb-3">
                                <input type="password"  name="reg_password" class="form-control" placeholder="Password">
                            </div>
                            <p class="mt-2">Already Have Account?</p>
                            <button type="submit" class="btn-register" name="register">Register Now →</button>
                        </form>
                  </div>
                </div>
            </div>
        </div>
    </div>
</main>
<footer class="footer-bg"  style="background-image: url(assets/img/Homepage-1/footer-bg.png)">
	<div class="footer-area pt-150 pb-60">
		<div class="container">
			<div class="row">
				<div class="col-xl-4 col-lg-6 col-md-8">
					<div class="footer-widget mb-30">
						<div class="footer-text">
							<img src="assets/img/Homepage-1/logo (1).png" alt="">
							<p>Winged moving moveth created for shall and a divide the their days male midst shall hath doesn't won't for.
								 Midst life.Over a great night. Green upon years rule ying.</p>
						</div>
						<div class="footer-social">
							<li>
								<a href="#"><i class="fab fa-facebook-f"></i></a>
							</li>
							<li>
								<a href="#"><i class="fab fa-twitter"></i></a>
							</li>
							<li>
								<a href="#"><i class="fab fa-linkedin-in"></i></a>
							</li>
							<li>
								<a href="#"><i class="fab fa-instagram"></i></a>
							</li>
						</div>
					</div>
				</div>
				<div class="col-xl-2 col-lg-3 col-md-4">
					<div class="footer-widget">
						<h3>About Us</h3>
						<ul>
							<li><a href="#">Managed Website</a></li>
							<li><a href="#">Power Tools</a></li>
							<li><a href="#">Marketing Service</a></li>
							<li><a href="#">Customer Service</a></li>
							<li><a href="#">Manage Reputation</a></li>
						</ul>
					</div>
				</div>
				<div class="col-xl-2 col-lg-3 col-md-4">
					<div class="footer-widget">
						<h3>Quick Links</h3>
						<ul>
							<li><a href="#">Store Hours</a></li>
							<li><a href="#">Brand Assets</a></li>
							<li><a href="#">Marketing Service</a></li>
							<li><a href="#">Customer Service</a></li>
							<li><a href="#">Manage Reputation</a></li>
						</ul>
					</div>
				</div>
				<div class="col-xl-2 col-lg-3 col-md-4">
					<div class="footer-widget">
						<h3>My Account</h3>
						<ul>
							<li><a href="#">Press Inquiries</a></li>
							<li><a href="#">Media Directories</a></li>
							<li><a href="#">Investor Relations</a></li>
							<li><a href="#">Terms of Service</a></li>
							<li><a href="#">Speaker Request</a></li>
						</ul>
					</div>
				</div>
				<div class="col-xl-2 col-lg-3 col-md-4">
					<div class="footer-widget">
						<h3>Resources</h3>
						<ul>
							<li><a href="#">Application Security</a></li>
							<li><a href="#">Software Policy</a></li>
							<li><a href="#">Supply Chain</a></li>
							<li><a href="#">Agencies Relation</a></li>
							<li><a href="#">Manage Reputation</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="copyright-area">
		<div class="container">
			<div class="copyright-border">
				<div class="row">
					<div class="col-xl-6 col-lg-6 col-md-6">
						<div class="copyright">
							<p>Copyright © 2019 Xisen. All rights reserv</p>                   
						</div>
					</div>
					<div class="col-xl-6 col-lg-6 col-md-6">
						<div class="footer-menu">
							<ul>
								<li>About</li>
								<li>Tips & Tricks</li>
								<li>Service</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>

	<!-- Scroll Btn End -->
	 <script src="script.js"></script>
	<!-- Main JS -->
	<script src="assets/js/jquery-3.6.0.min.js"></script>
	<!-- Bootstrap JS -->
	<script src="assets/js/bootstrap.min.js"></script>
	<!-- wow JS -->
	<script src="assets/js/wow.min.js"></script>
	<!-- Counter up -->
	<script src="assets/js/jquery.counterup.min.js"></script>
	<!-- Popper JS -->
	<script src="assets/js/popper.min.js"></script>
	<!-- Progressbar JS -->
	<script src="assets/js/progressbar.min.js"></script>
	<!-- Magnific JS -->
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<!-- Swiper JS -->
	<script src="assets/js/swiper-bundle.min.js"></script>
	<!-- Waypoints JS -->
	<script src="assets/js/jquery.waypoints.min.js"></script>
	<!-- Isotope JS -->
	<script src="assets/js/isotope.pkgd.min.js"></script>
	<!-- Mean menu -->
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/wow/1.1.2/wow.min.js"></script>
	<!-- Custom JS -->
	<script src="assets/js/custom.js"></script>
	<script src="assets/js/main.js"></script>
	<script src="assets/js/fontawesome.min.js"></script>
	<script src="assets/js/slick.min.js"></script>
	<!-- one-page nav JS -->
	<script src="assets/js/one-page-nav-min.js"></script>
</body>

</html>