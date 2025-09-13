<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>All Products </title>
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
						<ul class="submenu">
							<li><a href="login.php">Home</a></li>
							<li><a href="#">pages</a></li>
							<li><a href="#">protfolio</a></li>
						</ul>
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
 <!--Slider - area start-->
<main>
	<section class="product-area pt-150 pb-120">
		<div class="container">
			<div class="row mb-40">
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/rice.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="addToCart.php?id=1&name=Fortune Rice&price=250">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="#" data-bs-toggle="modal" data-bs-target="#quickViewModal">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
							    <a href="addToCart.php?id=1&name=Fortune Rice&price=250" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Fortune Rice</h4>
							</div>
							<div class="product-price">
								<span>৳250.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/sugar.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="#" data-bs-toggle="modal" data-bs-target="#quickViewModal">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Gulaku Sugar</h4>
							</div>
							<div class="product-price">
								<span>৳130.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Oil.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="#" data-bs-toggle="modal" data-bs-target="#quickViewModal">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Sunflower Oil</h4>
							</div>
							<div class="product-price">
								<span>৳890.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Flour.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Maizena Flour</h4>
							</div>
							<div class="product-price">
								<span>৳60.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/egg.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Egg (Per Dozen)</h4>
							</div>
							<div class="product-price">
								<span>৳130.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Pulse.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Groceries</span>
								<h4>Mixed Dal (1 kg)</h4>
							</div>
							<div class="product-price">
								<span>৳90.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Onion.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Vegetable</span>
								<h4>Fresh Onion</h4>
							</div>
							<div class="product-price">
								<span>৳80.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/GArlic.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Vegetable</span>
								<h4>Garlic (Per kg)</h4>
							</div>
							<div class="product-price">
								<span>৳180.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/ginger.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Spicies</span>
								<h4>Ginger 1kg</h4>
							</div>
							<div class="product-price">
								<span>৳100.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Masala.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Masala</h4>
							</div>
							<div class="product-price">
								<span>৳100.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/orange.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Orange</h4>
							</div>
							<div class="product-price">
								<span>৳150.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Guava.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Guava</h4>
							</div>
							<div class="product-price">
								<span>৳60.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Grape.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Grape</h4>
							</div>
							<div class="product-price">
								<span>৳160.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Watermelon.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Watermelon</h4>
							</div>
							<div class="product-price">
								<span>৳130.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Pineapple.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Pineapple</h4>
							</div>
							<div class="product-price">
								<span>৳80.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Bringan.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Bringan</h4>
							</div>
							<div class="product-price">
								<span>৳50.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/Bannar_img/fruit drink.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Fruit Drink</h4>
							</div>
							<div class="product-price">
								<span>৳50.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/Biscuits.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Bakery-item</h4>
							</div>
							<div class="product-price">
								<span>৳50.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/milk.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Milk</h4>
							</div>
							<div class="product-price">
								<span>৳90.00</span>
							</div>
						</div>
					</div>
				</div>
				<div class="col-xl-3 col-lg-3">
					<div class="product-card mb-40">
						<div class="product-img">
							<img src="assets/img/shop/honey.png" alt="">
							<div class="shoping-icon">
								<div class="single-icon">
									<a href="">
										<i class="fa-solid fa-cart-shopping"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-heart"></i>
									</a>
								</div>
								<div class="single-icon">
									<a href="">
										<i class="fa-regular fa-eye"></i>
									</a>
								</div>
							</div>
							<div class="shop-btn-content">
								<a href="#" class="button-1">shop now</a>
							</div>
						</div>
						<div class="procuct-content">
							<div class="product_name">
								<span>Premium quiality</span>
								<h4>Honey</h4>
							</div>
							<div class="product-price">
								<span>৳250.00</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<footer class="footer-bg"  style="background-image: url(assets/img/Homepage-1/footer-bg.png)">
	<div class="footer-area pt-150 pb-60">
		<div class="container">
			<div class="row">
				<div class="col-xl-4 col-lg-6 col-md-8">
					<div class="footer-widget mb-30">
						<h3 class="ms-0">Connect with us</h3>
						<div class="footer-text">
							<p>Winged moving moveth created for shall and a divide the their days male midst shall hath doesn't won't for. Midst life.Over a great night. Green upon year</p>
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
				<div class="row justify-content-between">
					<div class="col-xl-6 col-lg-6 col-md-6">
						<div class="copyright">
							<p>Copyright © 2019 Xisen. All rights reserv</p>                   
						</div>
					</div>
					<div class="col-auto">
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