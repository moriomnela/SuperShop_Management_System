<?php
session_start();
?>


<?php require('connection.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
	<!-- Start Meta -->
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- Title of Site -->
	<title>Main Page Super Shop Management System </title>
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

<body>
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
							<a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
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
								<a href="products.php">
									<i class="fa-solid fa-magnifying-glass"></i>
								</a>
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
							<div class="header__info-user ml-10">
								<button class="tp-search-toggle" type="button" onclick="window.location.href='login.php'">
									<i class="fa-regular fa-user"></i>
								</button>
							</div>
							<div class="header__info-wishlist tpcolor__greenish ml-10">
								<button class="tp-search-toggle"><i class="fa-regular fa-heart"></i></button>
							</div>
							<div class="header__info-wishlist tpcolor__greenish ml-10">
								<button class="tp-search-toggle" onclick="window.location.href='cart.php';">
								<i class="fa-solid fa-bag-shopping"></i>
							</button>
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
						<li><a href="#">Home</a>
							<ul class="submenu">
								<li><a href="index.html">Home</a></li>
								<li><a href="shop_details.html">pages</a></li>
								<li><a href="shop_details.html">protfolio</a></li>
							</ul>
						</li>
						<li><a href="groceries.php">Grocery item</a></li>
						<li><a href="fruits.php">Fruits</a></li>
						<li><a href="vegetable.php">Vegetable</a></li>
						<li><a href="snacks.php">Snacks and Drinks</a></li>
					</ul>
				</nav>
			</div>
			<div class="mobile-menu"></div>
		</div>	
	</header>
 	<!--Header- area end -->
	<main>
		<!--Slider - area start-->
		<section class="banner-area">
			<div class="swiper banner-slider">
				<div class="swiper-wrapper">
					<div class="swiper-slide single-banner-slider">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-xl-5 col-lg-6">
									<div class="slider-text">
										<span class="wow fadeInUp animated">Top products in one</span>
										<h1 class="wow fadeInUp animated">Find the best quality products</h1>
										<p class="wow fadeInUp animated"> Visit our shop, where we always put our customers first and deliver the best service.</p>
										<a href="products.php" class="button-1 wow fadeInDown animated">shop now</a>
									</div>
								</div>
								<div class="col-xl-7 col-lg-6">
									<div class="banner-img">
										<img src="assets/img/Bannar_img/grosery.png" 
										class="wow animate__animated animate__fadeInRight animate__zoomIn" alt="">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide single-banner-slider">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-xl-5 col-lg-6">
									<div class="slider-text">
										<span class="wow fadeInUp animated">Top products in one</span>
										<h1 class="wow fadeInUp animated">Explore the latest arrivals</h1>
										<p class="wow fadeInUp animated"> Visit our shop, where we always put our customers first and deliver the best service.</p>
										<a href="products.php" class="button-1 wow fadeInDown animated">shop now</a>
									</div>
								</div>
								<div class="col-xl-7 col-lg-6">
									<div class="banner-img">
										<img src="assets/img/Bannar_img/snacks.png"
										class="wow animate__animated animate__fadeInRight animate__zoomIn">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide single-banner-slider">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-xl-5 col-lg-6">
									<div class="slider-text">
										<span class="wow fadeInUp animated">Top products in one</span>
										<h1 class="wow fadeInUp animated">Get the best deals today</h1>
										<p class="wow fadeInUp animated"> Visit our shop, where we always put our customers first and deliver the best service.</p>
										<a href="products.php" class="button-1 wow fadeInDown animated">shop now</a>
									</div>
								</div>
								<div class="col-xl-7 col-lg-6">
									<div class="banner-img">
										<img src="assets/img/Bannar_img/fruits.png"
										class="wow animate__animated animate__fadeInRight animate__zoomIn">
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="swiper-slide single-banner-slider">
						<div class="container">
							<div class="row align-items-center">
								<div class="col-xl-5 col-lg-6">
									<div class="slider-text">
										<span class="wow fadeInUp animated">Top products in one</span>
										<h1 class="wow fadeInUp animated">Shop the finest items here</h1>
										<p class="wow fadeInUp animated"> Visit our shop, where we always put our customers first and deliver the best service.</p>
										<a href="products.php" class="button-1 wow fadeInDown animated">shop now</a>
									</div>
								</div>
								<div class="col-xl-7 col-lg-6">
									<div class="banner-img">
										<img src="assets/img/Bannar_img/Vegetable.png"
										class="wow animate__animated animate__fadeInRight animate__zoomIn">
									</div>
								</div>
							</div>
						</div>
					</div>
					<!-- pagination -->
				</div>
				<div class="swiper-pagination"></div>
			</div>
		</section>
		<!--Slider - area End-->

		<!--category - area start-->
		<?php
		require('connection.php'); // DB connect

		$sql = "SELECT * FROM categories";
		$result = $conn->query($sql);
		?>


		<section class="category-area">
			<div class="container">
				<div class="row mb-40">
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="groceries.php" aria-label="Groceries - 08 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/grosery.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Groceries</h6>
							<span>06 items</span>
							</div>
						</div>
						</a>
					</div>
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="fruits.php" aria-label="Vegetables 05 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/fruits.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Fruits</h6>
							<span>05 items</span>
							</div>
						</div>
						</a>
					</div>
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="vegetable.php" aria-label="Vegetables 05 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/vegetable.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Vegetables</h6>
							<span>04 items</span>
							</div>
						</div>
						</a>
					</div>
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="snacks.php" aria-label="Groceries - 08 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/snacks.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Snacks</h6>
							<span>04 items</span>
							</div>
						</div>
						</a>
					</div>
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="Fruits_Juice.php" aria-label="Groceries - 08 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/fruit drink.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Fruits Juice</h6>
							<span>02 items</span>
							</div>
						</div>
						</a>
					</div>
					<div class="col-xl-2 col-lg-3 col-md-4 col-6">
						<a class="category-card" href="Freash_Bakery.php" aria-label="Groceries - 08 items">
						<div class="category-img">
							<img src="assets/img/Bannar_img/Bakery-item.png" alt="Groceries">
						</div>
						<div class="category-content">
							<div class="category_name">
							<h6>Freash Bakery</h6>
							<span>05 items</span>
							</div>
						</div>
						</a>
					</div>
				</div>
			</div>
		</section>

		<!--category - area end-->

		<!--Product area start-->
		<section class="product-area pt-120 pb-60">
			<div class="container">
				<div class="row mb-40">
					<div class="col-xl-6 offset-xl-3">
						<div class="section-title text-center mb-20">
							<h4 class="subtitle">~ Products item ~</h4>
							<h2>Fresh & Affordable Groceries</h2>
							<p>Welcome you to our shop and promise to provide you with the best service</p>
						</div>
					</div>
				</div>
				<div class="row mb-40">
					<div class="col-xl-3 col-lg-3">
						<div class="product-card mb-40">
							<div class="product-img">
								<img src="assets/img/shop/Oil.png" alt="">
								<div class="shoping-icon">
									<div class="single-icon">
										<a href="cart.php?id=1 <?php echo $row['product_id=1']?>">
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
								<?php
									require('connection.php');

									$sql = "SELECT * FROM products";
									$result = mysqli_query($conn, $sql);

									while($row = mysqli_fetch_assoc($result)){ 
									?>
									<div class="shop-btn-content">
										<a href="addToCart.php?product_id=<?php echo $row['product_id']; ?>&quantity=1" class="button-1">
											Shop Now
										</a>
									</div>
									<?php
									}
								?>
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
								<img src="assets/img/shop/rice.png" alt="">
								<div class="shoping-icon">
									<div class="single-icon">
										<a href="addToCart.php?id=<?php echo $row['product_id']?>">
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
								<?php
									require('connection.php');

									$sql = "SELECT * FROM products";
									$result = mysqli_query($conn, $sql);

									while($row = mysqli_fetch_assoc($result)){ 
									?>
									<div class="shop-btn-content">
										<a href="addToCart.php?product_id=<?php echo $row['product_id']; ?>&quantity=1" class="button-1">
											Shop Now
										</a>
									</div>
									<?php
									}
								?>
							</div>
							<div class="procuct-content">
								<div class="product_name">
									<span>Groceries</span>
									<a href="shop_details.php">
										<h4>Fortune Rice</h4>
									</a>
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
				</div>
			</div>
		</section>
		<!--Product-area end-->
		
		<!--top seller-area start-->
		<section class="top-seller-area mt-60">
			<div class="container">
				<div class="section-title text-center mb-40">
					<h4 class="subtitle">Best sell</h4>
					<h2>Top Sellers</h2>
					<p>Our most popular products loved by customers</p>
				</div>

				<div class="row g-4">
				<!-- Product Card 1 -->
				<div class="col-xl-3 col-lg-4 col-md-6">
					<div class="product-card">
					<div class="product-img">
						<a href="shop_details.php">
						<img src="assets/img/shop/Oil.png" alt="Premium Basmati Rice">
						</a>
					</div>
					<div class="product-content">
						<h4 class="product-title">
						<a href="#">Sunflower Oil</a>
						</h4>
						<div class="product-price">
						<span>৳.890</span>
						</div>
						<div class="product-rating">
						★★★★☆ (4.5)
						</div>
						<a href="shop_details.php" class="button-4">View Details</a>
					</div>
					</div>
				</div>

				<!-- Product Card 2 -->
				<div class="col-xl-3 col-lg-4 col-md-6">
					<div class="product-card">
					<div class="product-img">
						<a href="shop_details.html">
						<img src="assets/img/shop/orange.png" alt="Fresh Apples">
						</a>
					</div>
					<div class="product-content">
						<h4 class="product-title">
						<a href="shop_details.html">Fresh Orange</a>
						</h4>
						<div class="product-price">
						<span>৳150.00</span>
						</div>
						<div class="product-rating">
						★★★★★ (5.0)
						</div>
						<a href="#" class="button-4">View Details</a>
					</div>
					</div>
				</div>

				<!-- Product Card 3 -->
				<div class="col-xl-3 col-lg-4 col-md-6">
					<div class="product-card">
					<div class="product-img">
						<a href="shop_details.html">
						<img src="assets/img/shop/milk.png" alt="Organic Milk">
						</a>
					</div>
					<div class="product-content">
						<h4 class="product-title">
						<a href="#">Organic Milk</a>
						</h4>
						<div class="product-price">
						<span>৳90.00</span>
						</div>
						<div class="product-rating">
						★★★★☆ (4.2)
						</div>
						<a href="shop_details.html" class="button-4">View Details</a>
					</div>
					</div>
				</div>

				<!-- Product Card 4 -->
				<div class="col-xl-3 col-lg-4 col-md-6">
					<div class="product-card">
					<div class="product-img">
						<a href="shop_details.html">
						<img src="assets/img/shop/honey.png" alt="Pure Honey">
						</a>
					</div>
					<div class="product-content">
						<h4 class="product-title">
						<a href="#">Pure Honey</a>
						</h4>
						<div class="product-price">
						<span>৳250.00</span>
						</div>
						<div class="product-rating">
						★★★★☆ (4.3)
						</div>
						<a href="shop_details.html" class="button-4">View Details</a>
					</div>
					</div>
				</div>
				</div>
			</div>
		</section>
		<!--top seller-area end-->
		<!--weekly offred-area start-->
		<section class="product-area pt-120 pb-60">
			<div class="container">
				<div class="row mb-40">
					<div class="col-xl-6 offset-xl-3">
						<div class="section-title text-center mb-20">
							<h4 class="subtitle">~ Products item ~</h4>
							<h2>Weekly Food Offers</h2>
							<p>Welcome you to our shop and promise to provide you with the best</p>
						</div>
					</div>
				</div>
				<div class="row mb-40">
					<div class="col-xl-3 col-lg-3">
						<div class="product-card mb-40">
							<div class="product-img">
								<img src="assets/img/shop/Oil.png" alt="">
								<div class="shoping-icon">
									<div class="single-icon">
										<a href="cart.php?id=1 <?php echo $row['product_id=1']?>">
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
								<?php
									require('connection.php');

									$sql = "SELECT * FROM products";
									$result = mysqli_query($conn, $sql);

									while($row = mysqli_fetch_assoc($result)){ 
									?>
									<div class="shop-btn-content">
										<a href="addToCart.php?product_id=<?php echo $row['product_id']; ?>&quantity=1" class="button-1">
											Shop Now
										</a>
									</div>
									<?php
									}
								?>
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
				</div>
			</div>
		</section>
		<!--weekly offred-area end-->
        <!--Blog-area start-->
		<section class="blog-area mt-60">
			<div class="container">
				<div class="section-title text-center mb-40">
				<h2>Latest Blog Posts</h2>
				<p>Stay updated with our latest articles and tips</p>
				</div>

				<div class="row g-4">
				<!-- Blog Card 1 -->
				 				<div class="col-xl-4 col-lg-4 col-md-6">
					<div class="blog-card">
					<div class="blog-img">
						<a href="shop_details.html">
						<img src="assets/img/blog/blog vegetable.png" alt="Blog Title">
						</a>
					</div>
					<div class="blog-content">
						<span class="blog-date">August 15, 2025</span>
						<h4 class="blog-title">
						<a href="https://www.bbcgoodfood.com/health/nutrition/top-20-healthiest-vegetables">Fresh Vegetables recipe</a>
						</h4>
						<p>Learn quick and delicious recipes you can prepare with fresh vegetables...</p>
						<a href="https://www.bbcgoodfood.com/health/nutrition/top-20-healthiest-vegetables" class="read-more">Read More →</a>
					</div>
					</div>
				</div>

				<!-- Blog Card 2 -->
				<div class="col-xl-4 col-lg-4 col-md-6">
					<div class="blog-card">
					<div class="blog-img">
						<a href="shop_details.html">
						<img src="assets/img/blog/grosery.png" alt="Blog Title">
						</a>
					</div>
					<div class="blog-content">
						<span class="blog-date">August 18, 2025</span>
						<h4 class="blog-title">
						<a href="https://www.goodhousekeeping.com/health/diet-nutrition/g28556528/healthiest-vegetables/">10 Healthy Grocery Items</a>
						</h4>
						<p>Discover the best grocery items for a healthy lifestyle and easy cooking tips...</p>
						<a href="https://www.goodhousekeeping.com/health/diet-nutrition/g28556528/healthiest-vegetables/" class="read-more">Read More →</a>
					</div>
					</div>
				</div>
				
				<!-- Blog Card 3 -->
				<div class="col-xl-4 col-lg-4 col-md-6">
					<div class="blog-card">
					<div class="blog-img">
						<a href="shop_details.html">
						<img src="assets/img/blog/blog-fruits.png" alt="Blog Title">
						</a>
					</div>
					<div class="blog-content">
						<span class="blog-date">August 10, 2025</span>
						<h4 class="blog-title">
						<a href="https://skinkraft.com/blogs/articles/fruits-to-eat-for-glowing-skin">Best Fruits for Summer Season</a>
						</h4>
						<p>Find out which seasonal fruits are best for keeping you fresh and hydrated...</p>
						<a href="https://skinkraft.com/blogs/articles/fruits-to-eat-for-glowing-skin" class="read-more">Read More →</a>
					</div>
					</div>
				</div>
				</div>
			</div>
		</section>
		<!--Blog-area end-->
		
		<!-- ============ Shop single product quick view modal ================= -->
		<div class="quick-view-modal modal fade" id="quickViewModal" tabindex="-1" aria-labelledby="quickViewLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content natural-scroll">
					<div class="modal-header mb-30">
						<h5 class="modal-title" id="quickViewLabel">
							<span class="icon">
							<i class="fa-regular fa-eye"></i>
							</span>
							Quick View
						</h5>
						<button type="" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
					</div>
					<div class="modal-body">
						<div class="row">
							<div class="col-xl-5">
								<div class="product-image-view">
									<div class="tab-content" id="myTabContent">
										<div class="tab-pane fade show active" id="image-1" role="tabpanel" aria-labelledby="image-view-1">
											<img src="assets/img/shop/Oil.png" alt="">
										</div>
									</div>
								</div>
							</div>
							<div class="col-xl-6 ps-xl-5">
								<div class="product-details pb-60">
									<span class="subtitle">Groceries</span>
									<h3>Sunflower Oil</h3>
									<div class="price__review">
										<h5 class="price">৳890.00</h5>
										<div class="review">
											<div class="stars">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star empty"></i>
											</div>
											<span class="total-review">(6 Reviews)</span>
										</div>
									</div>
									<p class="abt-product"> The Mineral UV Filter formulas avoid the use of any nanoparticles. Instead, a refined dispersion... </p>
									<div class="product-quantity">
										<h6 class="title">Quantity</h6>
										<div class="quantity-wrapper">
											<div class="quantity-counter">
												<div class="decreaseBtn" id="decrease">
													<svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M1 1H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
													</svg>
												</div>
												<span class="count" id="quantity">1</span>
												<div class="increaseBtn" id="increase">
													<svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
														<path d="M1 6H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
														<path d="M6 11V1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
													</svg>
												</div>
											</div>

											<a href='addToCart.php?.id=<?php echo $row["prodect_id"]?>' class="button-2">Add to cart</a>

											<div class="favorite-button">
												<div class="icon">
													<svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
													<path fill-rule="evenodd" clip-rule="evenodd" d="M1.52254 8.4852C2.19696 10.5434 4.01585 12.375 5.674 13.6961C7.36651 15.0447 9.75034 15.0409 11.4435 13.6932C13.1121 12.3651 14.9421 10.5284 15.5969 8.48848C16.3421 6.20266 15.6504 3.30724 12.9018 2.43836C11.5701 2.01911 10.0168 2.27427 8.94447 3.08817C8.7203 3.25719 8.40913 3.26047 8.18329 3.09309C7.04737 2.2554 5.56349 2.01008 4.21093 2.43836C1.46649 3.30642 0.777247 6.20184 1.52254 8.4852ZM8.56367 17C8.45995 17 8.35706 16.9754 8.26338 16.9253C8.00159 16.785 1.83524 13.4511 0.331538 8.86197C0.331338 8.86136 0.330443 8.86084 0.330371 8.8602C0.330354 8.86004 0.330342 8.86005 0.330293 8.85991C-0.613109 5.97026 0.437522 2.33904 3.82929 1.26672C4.21448 1.14448 4.60804 1.06482 5.00324 1.02657C7.27014 0.807191 9.85567 0.832092 12.124 1.0362C12.5201 1.07185 12.9117 1.14815 13.2888 1.26672C16.684 2.34071 17.738 5.97127 16.7953 8.86013C15.3407 13.3973 9.12828 16.7817 8.86479 16.9237C8.77111 16.9745 8.66739 17 8.56367 17Z" fill="currentColor"/>
													<path fill-rule="evenodd" clip-rule="evenodd" d="M13.5116 7.78932C13.1879 7.78932 12.9135 7.54564 12.8867 7.22402C12.8315 6.5496 12.3715 5.9802 11.7165 5.77262C11.3861 5.6676 11.2055 5.32054 11.3117 4.9981C11.4196 4.67483 11.7701 4.49926 12.1013 4.60099C13.2414 4.96282 14.0402 5.95312 14.1381 7.12393C14.1657 7.46278 13.9089 7.75979 13.5634 7.78686C13.5459 7.7885 13.5291 7.78932 13.5116 7.78932Z" fill="currentColor"/>
													</svg>
												</div>
											</div>
										</div>
									</div>
									<ul class="meta-wrap">
										<li><span class="key">Availability: </span> 40 In stock</li>
										<li><span class="key">Categories: </span>  Fresh Pamp</li>
										<li><span class="key">Tags: </span> Oil, fresh</li>
									</ul>
									<div class="social-links">
										<ul class="list-wrap d-flex align-items-center">
											<li><a href="https://www.facebook.com/" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
											<li><a href="https://twitter.com" target="_blank"><i class="fab fa-twitter"></i></a></li>
											<li><a href="https://www.linkedin.com/" target="_blank"><i class="fab fa-linkedin-in"></i></a></li>
											<li><a href="https://www.vimeo.com/" target="_blank"><i class="fab fa-vimeo-v"></i></a></li>
										</ul>
									</div>
									<div class="payment-method">
										<span>Guaranteed Safe & Secure Checkout</span>
										<div class="methods">
											<div class="single-method">
												<img src="assets/img/shop/payment-method-1.png" alt="img">
											</div>
											<div class="single-method">
												<img src="assets/img/shop/payment-method-2.png" alt="img">
											</div>
											<div class="single-method">
												<img src="assets/img/shop/payment-method-3.png" alt="img">
											</div>
											<div class="single-method">
												<img src="assets/img/shop/payment-method-4.png" alt="img">
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Shop-details-area-end -->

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