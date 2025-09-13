<!doctype html>
<html class="no-js" lang="en">

<head>
	<meta charset="utf-8">
	<meta http-equiv="x-ua-compatible" content="ie=edge">
	<title>COMMUNIQUE INDIA</title>
	<meta name="robots" content="">
	<meta name="description" content="">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{URL::asset('front/images/fevicon.png')}}">
	<!-- CSS
         ============================================ -->
	<!-- {{URL::asset('front/css/style.min.css')}} -->
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/bootstrap.min.css')}}">
	<!-- Fontawesome -->
	<link rel="stylesheet" href="{{URL::asset('front/css/fontawesome.css')}}">
	<!-- Flaticon -->
	<link rel="stylesheet" href="{{URL::asset('front/css/flaticon.css')}}">
	<!-- Base Icons -->
	<link rel="stylesheet" href="{{URL::asset('front/css/pbminfotech-base-icons.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
	<!-- Themify Icons -->
	<link rel="stylesheet" href="{{URL::asset('front/css/themify-icons.css')}}">
	<!-- Slick -->
	<link rel="stylesheet" href="{{URL::asset('front/css/swiper.min.css')}}">
	<!-- Magnific -->
	<link rel="stylesheet" href="{{URL::asset('front/css/magnific-popup.css')}}">
	<!-- Twentytwenty CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/twentytwenty.css')}}">
	<!-- AOS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/aos.css')}}">
	<!-- Shortcode CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/shortcode.css')}}">
	<!-- Base CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/base.css')}}">
	<!-- Style CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/style.css')}}">
	<!-- Responsive CSS -->
	<link rel="stylesheet" href="{{URL::asset('front/css/responsive.css')}}">

</head>

<body>
	<!-- Page Wrapper -->
	<div class="page-wrapper">

		<!-- Header Main Area -->
		<header class="site-header header-style-1">
			<div class="pbmit-header-overlay">
				<div class="pbmit-main-header-area">
					<div class="container-fluid">
						<div class="pbmit-header-content d-flex justify-content-between align-items-center">
							<div class="pbmit-logo-button-area d-flex justify-content-between align-items-center">
								<div class="site-branding">
									<h1 class="site-title">
										<a href="#">
											<!-- <img class="logo-img" src="{{URL::asset('front/images/logo.svg')}}" alt="COMMUNIQUE INDIA"> -->
											<h4>Logo</h4>
										</a>
									</h1>
									<div class="pbmit-sticky-corner  pbmit-top-right-corner">
										<svg width="20" height="20" viewbox="0 0 20 20" fill="" xmlns="http://www.w3.org/2000/svg">
											<path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red"></path>
										</svg>
									</div>
									<div class="pbmit-sticky-corner pbmit-bottom-left-corner">
										<svg width="20" height="20" viewbox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
											<path d="M20 20V0C20 12 12 20 0 20H20Z" fill="red"></path>
										</svg>
									</div>
								</div>
								<!-- <div class="pbmit-button-box">
									<div class="pbmit-header-button">
										<a href="tel:+1(212)%20255-511">
											<span class="pbmit-header-button-text-1">+1(212) 255-511</span>
											<span class="pbmit-header-button-text-2">tel:+1(212) 255-511</span>
										</a>
									</div>
								</div> -->
							</div>
							<div class="site-navigation">
								<nav class="main-menu navbar-expand-xl navbar-light">
									<div class="navbar-header">
										<!-- Toggle Button -->
										<button class="navbar-toggler" type="button">
											<i class="pbmit-base-icon-menu-1"></i>
										</button>
									</div>
									<div class="pbmit-mobile-menu-bg"></div>
									<div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
										<div class="pbmit-menu-wrap">
											<span class="closepanel">
												<svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="20.163" height="20.163" viewbox="0 0 26.163 26.163">
													<rect width="36" height="1" transform="translate(0.707) rotate(45)"></rect>
													<rect width="36" height="1" transform="translate(0 25.456) rotate(-45)"></rect>
												</svg>
											</span>
											<ul class="navigation clearfix">
												<li class="dropdown home">
													<a href="{{ url('/') }}">Home</a>

												</li>
												<li class="dropdown about">
													<a href="{{ url('about') }}">About Us</a>

												</li>
												<li class="dropdown services">
													<a href="#">Services</a>
													<ul>
														<li class="residential"><a href="{{ url('services') }}">Residential Design</a></li>
														<li><a href="{{ url('services') }}">Commercial Interiors</a></li>
														<li><a href="{{ url('services') }}">Modular Kitchens</a></li>
														<li><a href="{{ url('services') }}">Space Planning</a></li>
														<li><a href="{{ url('services') }}">Renovation</a></li>
													</ul>
												</li>
												<li class="dropdown portfolio">
													<a href="{{ url('portfolio') }}">Portfolio</a>

												</li>
												<li class="dropdown testimonials">
													<a href="{{ url('testimonials') }}">Testimonials</a>

												</li>
												<li class="dropdown careers">
													<a href="{{ url('careers') }}">Careers</a>

												</li>
												<li class="dropdown blogs">
													<a href="{{ url('blogs') }}">Blogs</a>

												</li>
												<li class="contact"><a href="{{ url('contact') }}">Contact Us</a></li>
											</ul>
										</div>
									</div>
								</nav>
							</div>
							<div class="pbmit-right-box d-flex align-items-center">

								<div class="pbmit-button-box-second">
									<a class="pbmit-btn" href="{{ url('contact') }}">
										<span class="pbmit-button-content-wrapper">
											<span class="pbmit-button-text">Book Consult</span>
										</span>
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</header>
		<!-- Header Main Area End Here -->