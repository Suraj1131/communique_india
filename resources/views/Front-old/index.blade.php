<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>COMMUNIQUE INDIA</title>
    <meta name="robots" content="noindex, follow">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('front/images/fevicon.png') }}">
    <!-- CSS
         ============================================ -->
    <!-- {{ URL::asset('front/css/style.min.css') }} -->
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/bootstrap.min.css') }}">
    <!-- Fontawesome -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/fontawesome.css') }}">
    <!-- Flaticon -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/flaticon.css') }}">
    <!-- Base Icons -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/pbminfotech-base-icons.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <!-- Themify Icons -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/themify-icons.css') }}">
    <!-- Slick -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/swiper.min.css') }}">
    <!-- Magnific -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/magnific-popup.css') }}">
    <!-- AOS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/aos.css') }}">
    <!-- Shortcode CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/shortcode.css') }}">
    <!-- Base CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/base.css') }}">
    <!-- Style CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/style.css') }}">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/responsive.css') }}">

    <style>
        .star-rating i {
            color: #ffffff;
            /* gold */
            margin-right: 3px;
            font-size: 15px;
        }

        .pbmit-ihbox-style-2 .pbmit-ihbox-icon-wrapper,
        .pbmit-ihbox-style-2 .pbmit-ihbox-icon-type-image,
        .pbmit-ihbox-style-2 .pbmit-ihbox-icon-type-text,
        .pbmit-ihbox-style-2 .pbmit-ihbox-svg-wrapper {
            font-size: unset !important;
            line-height: 25px;
            display: inline-block;
            padding: 0 15px;
        }
    </style>


</head>

<body>

    <!-- page wrapper -->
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
                                            <!-- <img class="logo-img" src="{{ URL::asset('front/images/logo.svg') }}" alt="Xinterio"> -->
                                            <h4>Logo</h4>

                                        </a>
                                    </h1>
                                    <div class="pbmit-sticky-corner  pbmit-top-right-corner">
                                        <svg width="20" height="20" viewbox="0 0 20 20" fill=""
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red"></path>
                                        </svg>
                                    </div>
                                    <div class="pbmit-sticky-corner pbmit-bottom-left-corner">
                                        <svg width="20" height="20" viewbox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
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
                                                <svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg"
                                                    width="20.163" height="20.163" viewbox="0 0 26.163 26.163">
                                                    <rect width="36" height="1"
                                                        transform="translate(0.707) rotate(45)"></rect>
                                                    <rect width="36" height="1"
                                                        transform="translate(0 25.456) rotate(-45)"></rect>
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
                                                        <li><a href="{{ url('services') }}">Residential Design</a>
                                                        </li>
                                                        <li><a href="{{ url('services') }}">Commercial Interiors</a>
                                                        </li>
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
                                                <li class="contact"><a href="{{ url('contact') }}">Contact Us</a>
                                                </li>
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
            <div class="pbmit-slider-area pbmit-slider-one">
                <div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="true"
                    data-arrows="false" data-columns="1" data-margin="0" data-effect="fade">
                    <div class="swiper-wrapper">
                        <!-- Slide1 -->
                        <div class="swiper-slide">
                            <div class="pbmit-slider-item">
                                <!-- <div class="pbmit-slider-bg" style="background-image: url(images/banner-slider-img/demo1-slide-01.jpg);"></div> -->
                                <div class="pbmit-slider-bg"
                                    style="background-image: url('{{ asset('front/images/banner-slider-img/demo1-slide-01.jpg') }}')">
                                </div>

                                <div class="container">
                                    <div class="row text-center">
                                        <div class="col-md-12">
                                            <div class="pbmit-slider-content">
                                                <h5 class="pbmit-sub-title transform-top transform-delay-1">
                                                    barcelona,spain</h5>
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    Clamp Guard 52 <br> Luxurious Apartments
                                                </h2>
                                                <div class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                    <a class="pbmit-btn pbmit-btn-outline" href="#">
                                                        <span class="pbmit-button-content-wrapper">
                                                            <span class="pbmit-button-text">Appeal To</span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slide2 -->
                        <div class="swiper-slide">
                            <div class="pbmit-slider-item">
                                <div class="pbmit-slider-bg"
                                    style="background-image: url('{{ asset('front/images/banner-slider-img/demo1-slide-02.jpg') }}')">
                                </div>
                                <div class="container">
                                    <div class="row text-center">
                                        <div class="col-md-12">
                                            <div class="pbmit-slider-content">
                                                <h5 class="pbmit-sub-title transform-top transform-delay-1">Xinterio
                                                    features</h5>
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    Design Spaces To <br> Make Wonderful Living
                                                </h2>
                                                <div class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                    <a class="pbmit-btn pbmit-btn-outline" href="#">
                                                        <span class="pbmit-button-content-wrapper">
                                                            <span class="pbmit-button-text">Take Counsel</span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slide3 -->
                        <div class="swiper-slide">
                            <div class="pbmit-slider-item">
                                <div class="pbmit-slider-bg">
                                    <video autoplay muted loop playsinline
                                        class="w-100 h-100 object-fit-cover">
                                        <source src="{{ asset('front/images/banner-slider-img/slide-video.mp4') }}"
                                            type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>


                                </div>

                                <div class="container">
                                    <div class="row text-center">
                                        <div class="col-md-12">
                                            <div class="pbmit-slider-content">
                                                <h5 class="pbmit-sub-title transform-top transform-delay-1">Design
                                                    Business</h5>
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    What Are the Steps <br> to Remodelling a House?
                                                </h2>
                                                <div class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                    <a class="pbmit-btn pbmit-btn-outline" href="#">
                                                        <span class="pbmit-button-content-wrapper">
                                                            <span class="pbmit-button-text">Take Counsel</span>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pbmit-slider-dots-corner">
                        <div class="pbmit-sticky-corner pbmit-top-right-corner">
                            <svg width="20" height="20" viewbox="0 0 20 20" fill=""
                                xmlns="http://www.w3.org/2000/svg" data-stylerecorder="true">
                                <path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red" data-stylerecorder="true">
                                </path>
                            </svg>
                        </div>
                        <div class="pbmit-sticky-corner pbmit-bottom-left-corner">
                            <svg width="20" height="20" viewbox="0 0 20 20" fill=""
                                xmlns="http://www.w3.org/2000/svg" data-stylerecorder="true">
                                <path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red" data-stylerecorder="true">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header Main Area End Here -->




        <!-- Page Content -->
        <div class="page-content">

            <!-- About -->
            <section class="section-xl">
                <div class="container">
                    <div class="row g-0">
                        <div class="col-md-12 col-xl-6">
                            <div class="about-one-leftbox">
                                <div class="ihbox-style-area">
                                    <div class="pbmit-ihbox-style-12">
                                        <div class="pbmit-ihbox-headingicon">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                    <img src="{{ URL::asset('front/images/trophy_transparent.png') }}"
                                                        alt="">
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">Best Awarded <br>Company </h2>
                                            </div>
                                            <div class="pbmit-sticky-corner  pbmit-bottom-left-corner">
                                                <svg width="30" height="30" viewbox="0 0 30 30"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M30 30V0C30 16 16 30 0 30H30Z"></path>
                                                </svg>
                                            </div>
                                            <div class="pbmit-sticky-corner pbmit-top-right-corner">
                                                <svg width="30" height="30" viewbox="0 0 30 30"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M30 30V0C30 16 16 30 0 30H30Z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-6">
                            <div class="about-one-rightbox">
                                <div class="pbmit-heading-subheading animation-style2">
                                    <h4 class="pbmit-subtitle">since 1986</h4>
                                    <h2 class="pbmit-title">We Design Thoughtful, Liveable Spaces.</h2>
                                    <div class="pbmit-heading-desc">
                                        Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua quis ipsum
                                        suspendisse ultrices gravida risus commodo viverra maecenas.
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <article class="pbmit-miconheading-style-9">
                                            <div class="pbmit-ihbox-style-9">
                                                <div class="pbmit-ihbox-box d-flex align-items-center">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-ihbox-contents">
                                                        <h2 class="pbmit-element-title">
                                                            Commercial
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="pbmit-miconheading-style-9">
                                            <div class="pbmit-ihbox-style-9">
                                                <div class="pbmit-ihbox-box d-flex align-items-center">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-ihbox-contents">
                                                        <h2 class="pbmit-element-title">
                                                            Industrial
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="pbmit-miconheading-style-9">
                                            <div class="pbmit-ihbox-style-9">
                                                <div class="pbmit-ihbox-box d-flex align-items-center">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-ihbox-contents">
                                                        <h2 class="pbmit-element-title">
                                                            Residential
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                    <div class="col-md-6">
                                        <article class="pbmit-miconheading-style-9">
                                            <div class="pbmit-ihbox-style-9">
                                                <div class="pbmit-ihbox-box d-flex align-items-center">
                                                    <div class="pbmit-ihbox-icon">
                                                        <div class="pbmit-ihbox-icon-wrapper">
                                                            <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                                <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                                    alt="">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-ihbox-contents">
                                                        <h2 class="pbmit-element-title">
                                                            Corporate
                                                        </h2>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                                <div class="pbmit-ihbox pbmit-ihbox-style-5 pt-5">
                                    <a class="pbmit-btn pbmit-btn-outline mt-3" href="{{ url('about') }}">
                                        <span class="pbmit-button-content-wrapper">
                                            <span class="pbmit-button-text">More About</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- About End -->

            <!-- Fid Start -->
            <section class="section-lgb">
                <div class="container">
                    <div class="row">
                        <div class="col-md-6 col-xl-3">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">
                                        <div class="pbmit-fid-icon-title">
                                            <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                <img src="{{ URL::asset('front/images/person.png') }}">
                                            </div>
                                            <span class="pbmit-fid-title">Happy Client Review</span>
                                        </div>
                                        <h4 class="pbmit-fid-inner">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="235"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">235</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">
                                        <div class="pbmit-fid-icon-title">
                                            <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                <img src="{{ URL::asset('front/images/person.png') }}">
                                            </div>
                                            <span class="pbmit-fid-title">Work Departments</span>
                                        </div>
                                        <h4 class="pbmit-fid-inner">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="420"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">420</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">
                                        <div class="pbmit-fid-icon-title">
                                            <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                <img src="{{ URL::asset('front/images/person.png') }}">
                                            </div>
                                            <span class="pbmit-fid-title">Our Happy Client</span>
                                        </div>
                                        <h4 class="pbmit-fid-inner">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="30"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">30</span>
                                            <span class="pbmit-fid"><span>K</span></span>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">
                                        <div class="pbmit-fid-icon-title">
                                            <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                <img src="{{ URL::asset('front/images/person.png') }}">
                                            </div>
                                            <span class="pbmit-fid-title">Staff Members</span>
                                        </div>
                                        <h4 class="pbmit-fid-inner">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="305"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">305</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Fid End -->

            <!-- Service Start -->
            <section class="pbmit-extend-animation service-one pbmit-bg-color-secondary">
                <div class="container">
                    <div class="text-center position-relative">
                        <div class="pbmit-heading-subheading text-center animation-style2">
                            <h4 class="pbmit-subtitle">What We Do</h4>
                            <h2 class="pbmit-title">What We Offer for You</h2>
                        </div>
                        <div class="pbmit-service-highlight">
                            <h2>Services</h2>
                        </div>
                    </div>
                    <div class="swiper-slider" data-autoplay="false" data-loop="true" data-dots="false"
                        data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
                        <div class="swiper-wrapper">
                            <!-- Slide1 -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-01.jpg') }}"
                                                        class="img-fluid" alt="service-01">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-service-icon elementor-icon">
                                            <i class=""></i>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="#" rel="tag">Kitchen</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="#">Transforming Rooms</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>The interior professional worker’s available in the xinterio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('services') }}"
                                        title="Transforming Rooms">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                            <!-- Slide2 -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-02.jpg') }}"
                                                        class="img-fluid" alt="service-01">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-service-icon elementor-icon">
                                            <i class=""></i>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="#" rel="tag">Kitchen</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="#">Weaving Dreams</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>The interior professional worker’s available in the xinterio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('services') }}"
                                        title="Weaving Dreams">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                            <!-- Slide3 -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-03.jpg') }}"
                                                        class="img-fluid" alt="service-01">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-service-icon elementor-icon">
                                            <i class=""></i>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="#" rel="tag">Kitchen</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="#">Interior Decorator</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>The interior professional worker’s available in the xinterio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('services') }}"
                                        title="Interior Decorator">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                            <!-- Slide4 -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-04.jpg') }}"
                                                        class="img-fluid" alt="service-01">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-service-icon elementor-icon">
                                            <i class=""></i>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="#" rel="tag">Kitchen</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="#">Professional Interior</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>The interior professional worker’s available in the xinterio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('services') }}"
                                        title="Professional Interior">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                            <!-- Slide5 -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-05.jpg') }}"
                                                        class="img-fluid" alt="service-01">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-service-icon elementor-icon">
                                            <i class=""></i>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="#" rel="tag">Kitchen</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="#">Interior Work Plan</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>The interior professional worker’s available in the xinterio</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('services') }}"
                                        title="Interior Work Plan">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="pbmit-service-text">
                            <p>Need more services based on your demand? <span class="pbmit-globalcolor">Contact
                                    us</span></p>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Service End -->

            <!-- Ihbox Start -->
            <section class="section-md">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12 col-xl-4">
                            <div class="pbmit-heading-subheading animation-style2">
                                <h4 class="pbmit-subtitle">since 1986</h4>
                                <h2 class="pbmit-title">Why Choose Us</h2>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-6">
                            <div class="pbmit-heading-desc">
                                There are many variations of passages of form, by injected humour, or <br> randomised
                                words which don’t look even.
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-2">
                            <a class="pbmit-btn pbmit-btn-outline" href="#">
                                <span class="pbmit-button-content-wrapper">
                                    <span class="pbmit-button-text">Book Consult</span>
                                </span>
                            </a>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <div class="col-md-3 ihbox-one-left-col">
                            <div class="row">
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    5 Years Warranty
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    Latest Technologies
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    High-Quality Designs
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                        <div class="col-md-6 ihbox-one-img-col">
                            <div class="ihbox-imgbox">
                                <img src="{{ URL::asset('front/images/homepage-1/ih-single-img-01.png') }}"
                                    class="img-fluid" alt="">
                            </div>
                        </div>
                        <div class="col-md-3 ihbox-one-right-col">
                            <div class="row">
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    Transparent Pricing
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    Professional Team
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                                <article class="pbmit-miconheading-style-8 col-md-12">
                                    <div class="pbmit-ihbox-style-8">
                                        <div class="pbmit-ihbox-box d-flex">
                                            <div class="pbmit-ihbox-icon">
                                                <div class="pbmit-ihbox-icon-wrapper">
                                                    <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ URL::asset('front/images/commercial.png') }}"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-ihbox-contents">
                                                <h2 class="pbmit-element-title">
                                                    Award Winning
                                                </h2>
                                                <div class="pbmit-heading-desc">We offer competitive and affordable
                                                    rates for our interior design .</div>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Ihbox End -->

            <!-- Marquee Start -->
            <section class="marquee-one">
                <div class="container-fluid p-0">
                    <div class="swiper-slider marquee">
                        <div class="swiper-wrapper">
                            <article class="pbmit-marquee-effect-style-1 swiper-slide">
                                <div class="pbmit-tag-wrapper">
                                    <h2 class="pbmit-element-title" data-text="Master Bedroom ">
                                        Master Bedroom
                                    </h2>
                                </div>
                            </article>
                            <article class="pbmit-marquee-effect-style-1 swiper-slide">
                                <div class="pbmit-tag-wrapper">
                                    <h2 class="pbmit-element-title" data-text="Living Room">
                                        Living Room
                                    </h2>
                                </div>
                            </article>
                            <article class="pbmit-marquee-effect-style-1 swiper-slide">
                                <div class="pbmit-tag-wrapper">
                                    <h2 class="pbmit-element-title" data-text="Kitchen">
                                        Kitchen
                                    </h2>
                                </div>
                            </article>
                            <article class="pbmit-marquee-effect-style-1 swiper-slide">
                                <div class="pbmit-tag-wrapper">
                                    <h2 class="pbmit-element-title" data-text="Best Gallery">
                                        Best Gallery
                                    </h2>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Marquee End -->

            <!-- Portfolio Start -->
            <section class="pbmit-bg-color-light portfolio-one pbmit-sortable-yes">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-12 col-xl-4">
                            <div class="pbmit-heading-subheading animation-style2">
                                <h4 class="pbmit-subtitle">Process</h4>
                                <h2 class="pbmit-title">Our Latest Project</h2>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-8">
                            <div class="pbmit-sortable-list">
                                <ul class="pbmit-sortable-list-ul">
                                    <li><a href="#" class="pbmit-sortable-link pbmit-selected"
                                            data-category="*" data-sortby="*">All</a></li>
                                    <li><a href="#" class="pbmit-sortable-link"
                                            data-sortby="architecture">Architecture</a></li>
                                    <li><a href="#" class="pbmit-sortable-link"
                                            data-sortby="bedroom">Bedroom</a></li>
                                    <li><a href="#" class="pbmit-sortable-link"
                                            data-sortby="furniture">Furniture</a></li>
                                    <li><a href="#" class="pbmit-sortable-link"
                                            data-sortby="interior">Interior</a></li>
                                    <li><a href="#" class="pbmit-sortable-link"
                                            data-sortby="kitchen">Kitchen</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="row pbmit-element-posts-wrapper">
                        <article class="pbmit-portfolio-style-3 col-md-4 bedroom">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-01.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Bedroom</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Innovation</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                        <article class="pbmit-portfolio-style-3 col-md-4 furniture">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-02.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Furniture</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Minimalism</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                        <article class="pbmit-portfolio-style-3 col-md-4 interior">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-03.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Interior</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Lighting</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                        <article class="pbmit-portfolio-style-3 col-md-4 kitchen">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-02.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Kitchen</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Bold Tiles</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                        <article class="pbmit-portfolio-style-3 col-md-4 bedroom">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-05.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Bedroom</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Clean Lines</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                        <article class="pbmit-portfolio-style-3 col-md-4 architecture">
                            <div class="pbminfotech-post-content">
                                <div class="pbmit-featured-img-wrapper">
                                    <div class="pbmit-featured-wrapper">
                                        <img src="{{ URL::asset('front/images/homepage-1/portfolio/portfolio-06.jpg') }}"
                                            class="img-fluid" alt="portfolio-01">
                                    </div>
                                </div>
                                <div class="pbminfotech-box-content">
                                    <div class="pbminfotech-titlebox">
                                        <div class="pbmit-port-cat">
                                            <a href="#" rel="tag">Architecture</a>
                                        </div>
                                        <h3 class="pbmit-portfolio-title">
                                            <a href="#">Integral</a>
                                        </h3>
                                    </div>
                                </div>
                                <div class="pbmit-portfolio-btn">
                                    <a href="#">
                                        <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                    </a>
                                </div>
                                <a class="pbmit-link" href="#"></a>
                            </div>
                        </article>
                    </div>
                    <div class="pbmit-ihbox pbmit-ihbox-style-5 text-center">
                        <a class="pbmit-btn pbmit-btn-outline mt-3" href="{{ url('portfolio') }}">
                            <span class="pbmit-button-content-wrapper">
                                <span class="pbmit-button-text">View All</span>
                            </span>
                        </a>
                    </div>
                </div>
            </section>
            <!-- Portfolio End -->



            <!-- Testimonial Start -->
            <section class="pbmit-bg-color-light testimonial-one">
                <div class="container pbmit-col-stretched-yes pbmit-col-right">
                    <div class="pbmit-col-stretched-right">
                        <div class="row g-0">
                            <div class="col-md-12 col-lg-3">
                                <div class="pbmit-testimonialbox-left">
                                    <div class="pbmit-heading-subheading animation-style2">
                                        <h4 class="pbmit-subtitle">Client feedback</h4>
                                        <h2 class="pbmit-title">Hear From Clients.</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-9 pbmit-testimonialbox-right">
                                <div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="false"
                                    data-arrows="true" data-columns="2.6" data-margin="30" data-effect="slide">
                                    <div class="swiper-wrapper">
                                        <!-- Slide1 -->
                                        <article class="pbmit-testimonial-style-1 swiper-slide">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbmit-box-content-wrap">
                                                    <div class="pbminfotech-box-star-ratings">
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                    </div>
                                                    <div class="pbminfotech-box-desc">
                                                        <blockquote class="pbminfotech-testimonial-text">
                                                            <p>Their team are easy to work with and helped me make
                                                                amazing websites in a short amount of time. Thanks guys
                                                                for all your hard work. Trust us we looked for a very
                                                                long time.</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="pbminfotech-box-author">
                                                        <div class="pbmit-auther-content">
                                                            <h3 class="pbminfotech-box-title">Olivia Cruz</h3>
                                                            <div class="pbminfotech-testimonial-detail">Grorgia, USA
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbminfotech-box-img">
                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                <img src="{{ URL::asset('front/images/homepage-1/reviewer/reviewer-01.jpg') }}"
                                                                    class="img-fluid" alt="reviewer-04">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                        <!-- Slide2 -->
                                        <article class="pbmit-testimonial-style-1 swiper-slide">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbmit-box-content-wrap">
                                                    <div class="pbminfotech-box-star-ratings">
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                    </div>
                                                    <div class="pbminfotech-box-desc">
                                                        <blockquote class="pbminfotech-testimonial-text">
                                                            <p>Their team are easy to work with and helped me make
                                                                amazing websites in a short amount of time. Thanks guys
                                                                for all your hard work. Trust us we looked for a very
                                                                long time.</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="pbminfotech-box-author">
                                                        <div class="pbmit-auther-content">
                                                            <h3 class="pbminfotech-box-title">Martin Bailey</h3>
                                                            <div class="pbminfotech-testimonial-detail">Grorgia, USA
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbminfotech-box-img">
                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                <img src="{{ URL::asset('front/images/homepage-1/reviewer/reviewer-02.jpg') }}"
                                                                    class="img-fluid" alt="reviewer-04">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                        <!-- Slide3 -->
                                        <article class="pbmit-testimonial-style-1 swiper-slide">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbmit-box-content-wrap">
                                                    <div class="pbminfotech-box-star-ratings">
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                    </div>
                                                    <div class="pbminfotech-box-desc">
                                                        <blockquote class="pbminfotech-testimonial-text">
                                                            <p>Their team are easy to work with and helped me make
                                                                amazing websites in a short amount of time. Thanks guys
                                                                for all your hard work. Trust us we looked for a very
                                                                long time.</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="pbminfotech-box-author">
                                                        <div class="pbmit-auther-content">
                                                            <h3 class="pbminfotech-box-title">Alex Zender</h3>
                                                            <div class="pbminfotech-testimonial-detail">Grorgia, USA
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbminfotech-box-img">
                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                <img src="{{ URL::asset('front/images/homepage-1/reviewer/reviewer-03.jpg') }}"
                                                                    class="img-fluid" alt="reviewer-04">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                        <!-- Slide4 -->
                                        <article class="pbmit-testimonial-style-1 swiper-slide">
                                            <div class="pbminfotech-post-item">
                                                <div class="pbmit-box-content-wrap">
                                                    <div class="pbminfotech-box-star-ratings">
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                        <i class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                    </div>
                                                    <div class="pbminfotech-box-desc">
                                                        <blockquote class="pbminfotech-testimonial-text">
                                                            <p>Their team are easy to work with and helped me make
                                                                amazing websites in a short amount of time. Thanks guys
                                                                for all your hard work. Trust us we looked for a very
                                                                long time.</p>
                                                        </blockquote>
                                                    </div>
                                                    <div class="pbminfotech-box-author">
                                                        <div class="pbmit-auther-content">
                                                            <h3 class="pbminfotech-box-title">Robert Gold</h3>
                                                            <div class="pbminfotech-testimonial-detail">Grorgia, USA
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="pbminfotech-box-img">
                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                <img src="{{ URL::asset('front/images/homepage-1/reviewer/reviewer-04.jpg') }}"
                                                                    class="img-fluid" alt="reviewer-04">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="ihbox-style-area">
                        <div class="pbmit-ihbox-style-2">
                            <div class="pbmit-ihbox-headingicon">
                                <div class="pbmit-ihbox-contents d-flex align-items-center">
                                    <div class="pbmit-title-wrap">
                                        <h2 class="pbmit-element-title">4.5</h2>
                                    </div>
                                    <div class="pbmit-icon-wrap">
                                        <div class="pbmit-ihbox-svg">
                                            <div class="pbmit-ihbox-svg-wrapper">
                                                <div class="star-rating">
                                                    <i class="fas fa-star"></i> <!-- full -->
                                                    <i class="fas fa-star"></i> <!-- full -->
                                                    <i class="fas fa-star"></i> <!-- full -->
                                                    <i class="fas fa-star"></i> <!-- full -->
                                                    <i class="fas fa-star-half-alt"></i> <!-- half -->
                                                </div>
                                            </div>
                                        </div>
                                        <h4 class="pbmit-element-heading">
                                            2,488 Rating
                                        </h4>
                                    </div>
                                </div>
                                {{-- <div class="pbmit-ihbox-contents d-flex align-items-center">
                                    <div class="pbmit-title-wrap">
                                        <h2 class="pbmit-element-title">4.5</h2>
                                    </div>
                                    <div class="pbmit-icon-wrap ps-2">
                                        <div class="star-rating">
                                            <i class="fas fa-star"></i> <!-- full -->
                                            <i class="fas fa-star"></i> <!-- full -->
                                            <i class="fas fa-star"></i> <!-- full -->
                                            <i class="fas fa-star"></i> <!-- full -->
                                            <i class="fas fa-star-half-alt"></i> <!-- half -->
                                        </div>
                                        <h4 class="pbmit-element-heading mt-1">
                                            2,488 Rating
                                        </h4>
                                    </div>
                                </div> --}}

                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Testimonial End -->

            <!-- Client Start -->
            <section class="section-lgb pbmit-bg-color-light">
                <div class="container">
                    <div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="false"
                        data-arrows="false" data-columns="6" data-margin="0" data-effect="slide">
                        <div class="swiper-wrapper">
                            <!-- Slide1 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-01.png') }}"
                                                class="img-fluid" alt="">

                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-01.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide2 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-02.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-02.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide3 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-03.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-03.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide4 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-04.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-04.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide5 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-05.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-05.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide6 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-06.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-06.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide7 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-07.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-07.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                            <!-- Slide8 -->
                            <article class="pbmit-client-style-1 swiper-slide">
                                <div class="pbmit-border-wrapper">
                                    <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                        <h4 class="pbmit-hide">Client 12</h4>
                                        <div class="pbmit-client-hover-img">
                                            <img src="{{ URL::asset('front/images/homepage-1/client/client-global-08.png') }}"
                                                class="img-fluid" alt="">
                                        </div>
                                        <div class="pbmit-featured-img-wrapper">
                                            <div class="pbmit-featured-wrapper">
                                                <img src="{{ URL::asset('front/images/homepage-1/client/client-grey-08.png') }}"
                                                    class="img-fluid" alt="">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Client End -->

            <!-- Video Start -->
            <section class="pbmit-bg-color-secondary video-section-one fadeIn animated animated-slow">
                <div class="pbmit-bg-overlay"></div>
                <div class="container">
                    <div class="text-center">
                        <div class="pbmit-heading-subheading-style-1 animation-style4">
                            <h4 class="pbmit-subtitle">Make a Call</h4>
                            <h2 class="pbmit-title">We make the creative interior <br>solutions for <span
                                    id="js-rotating">Manufacture, Development, Composition, Explanation</span></h2>
                        </div>
                        <div class="play-button">
                            <a class="pbmit-btn pbmit-btn-outline mt-3 border border-white"
                                href="{{ url('contact') }}">
                                <span class="pbmit-button-content-wrapper">
                                    <span class="pbmit-button-text text-white">Contact Us</span>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Video Start -->

            <!-- Blog Start -->
            <section class="section-md">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="pbmit-heading-subheading animation-style4">
                                <h4 class="pbmit-subtitle">What we do</h4>
                                <h2 class="pbmit-title">Latest Posts & Articles</h2>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="blog-btn">
                                <a class="pbmit-btn pbmit-btn-outline" href="{{ url('blogs') }}">
                                    <span class="pbmit-button-content-wrapper">
                                        <span class="pbmit-button-text">See all blogs</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row g-0 align-items-center">
                        <div class="col-md-12 col-xl-4">
                            <div class="row">
                                <div class="blog-one-left-col">
                                    <article class="pbmit-ele-blog pbmit-blog-style-2 col-md-12">
                                        <div class="post-item">
                                            <div class="pbminfotech-box-content">
                                                <div class="pbminfotech-content-inner">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            <img src="{{ URL::asset('front/images/homepage-1/blog/blog-01.jpg') }}"
                                                                class="img-fluid" alt="">
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-meta-wraper">
                                                        <div class="pbmit-meta-date-wrapper pbmit-meta-line">
                                                            <div class="pbmit-meta-date">
                                                                <span class="pbmit-post-date">
                                                                    <i class="pbmit-base-icon-calendar-3"></i>May 09.
                                                                    2024
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-meta-author pbmit-meta-line">
                                                            <span class="pbmit-post-author">
                                                                <i class="pbmit-base-icon-user-3"></i>
                                                                <span>By</span>admin
                                                            </span>
                                                        </div>
                                                        <div class="pbmit-content-wrapper">
                                                            <h3 class="pbmit-post-title">
                                                                <a href="#">Frequently Utilized Metal Welding
                                                                    System</a>
                                                            </h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                    <article class="pbmit-ele-blog pbmit-blog-style-2 col-md-12">
                                        <div class="post-item">
                                            <div class="pbminfotech-box-content">
                                                <div class="pbminfotech-content-inner">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            <img src="{{ URL::asset('front/images/homepage-1/blog/blog-02.jpg') }}"
                                                                class="img-fluid" alt="">
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-meta-wraper">
                                                        <div class="pbmit-meta-date-wrapper pbmit-meta-line">
                                                            <div class="pbmit-meta-date">
                                                                <span class="pbmit-post-date">
                                                                    <i class="pbmit-base-icon-calendar-3"></i>May 09.
                                                                    2024
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-meta-author pbmit-meta-line">
                                                            <span class="pbmit-post-author">
                                                                <i class="pbmit-base-icon-user-3"></i>
                                                                <span>By</span>admin
                                                            </span>
                                                        </div>
                                                        <div class="pbmit-content-wrapper">
                                                            <h3 class="pbmit-post-title">
                                                                <a href="#">How Does One Go About Buying
                                                                    Furniture?</a>
                                                            </h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                    <article class="pbmit-ele-blog pbmit-blog-style-2 col-md-12">
                                        <div class="post-item">
                                            <div class="pbminfotech-box-content">
                                                <div class="pbminfotech-content-inner">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            <img src="{{ URL::asset('front/images/homepage-1/blog/blog-03.jpg') }}"
                                                                class="img-fluid" alt="">
                                                        </div>
                                                    </div>
                                                    <div class="pbmit-meta-wraper">
                                                        <div class="pbmit-meta-date-wrapper pbmit-meta-line">
                                                            <div class="pbmit-meta-date">
                                                                <span class="pbmit-post-date">
                                                                    <i class="pbmit-base-icon-calendar-3"></i>May 09.
                                                                    2024
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-meta-author pbmit-meta-line">
                                                            <span class="pbmit-post-author">
                                                                <i class="pbmit-base-icon-user-3"></i>
                                                                <span>By</span>admin
                                                            </span>
                                                        </div>
                                                        <div class="pbmit-content-wrapper">
                                                            <h3 class="pbmit-post-title">
                                                                <a href="#">Four Ways for Creating Extra Space
                                                                    in Small Homes</a>
                                                            </h3>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 col-xl-8">
                            <div class="blog-one-right-col">
                                <article class="pbmit-ele-blog pbmit-blog-style-3">
                                    <div class="post-item d-flex">
                                        <div class="pbmit-featured-container">
                                            <div class="pbmit-bg-image"
                                                style="background-image: url('{{ asset('front/images/homepage-1/blog/blog-04b.jpg') }}')">

                                                <div class="pbmit-featured-img-wrapper">
                                                    <div class="pbmit-featured-wrapper">
                                                        <img src="{{ URL::asset('front/images/homepage-1/blog/blog-04.jpg') }}"
                                                            class="img-fluid" alt="blog-01">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbminfotech-box-wrap">
                                            <div class="pbminfotech-box-content">
                                                <div class="pbmit-date-admin-wraper d-flex align-items-center">
                                                    <div class="pbmit-meta-date pbmit-meta-line">
                                                        <span class="pbmit-post-date">
                                                            <i class="pbmit-base-icon-calendar-3"></i>May 09. 2024
                                                        </span>
                                                    </div>
                                                    <div class="pbmit-meta-author pbmit-meta-line">
                                                        <span class="pbmit-post-author">
                                                            <i class="pbmit-base-icon-user-3"></i>
                                                            <span>By</span>admin
                                                        </span>
                                                    </div>
                                                </div>
                                                <h3 class="pbmit-post-title">
                                                    <a href="#">How To Choose The Right Furniture Of Your
                                                        Home</a>
                                                </h3>
                                                <div class="pbminfotech-box-desc">
                                                    Modest, recently established interior design company that seeks to
                                                    address a variety of topics, including…
                                                </div>
                                            </div>
                                            <a class="pbmit-blog-btn" href="#">
                                                <span class="pbmit-button-icon">
                                                    <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Blog End -->

        </div>
        <!-- Page Content End -->

        @include ('Front.includes.footer')

        <script>
            $(".home").addClass("active")
        </script>

        <script>
            const rating = 4.5; // example rating
            const starContainer = document.querySelector('.star-rating');
            let starsHTML = '';

            for (let i = 1; i <= 5; i++) {
                if (i <= Math.floor(rating)) {
                    starsHTML += '<i class="fas fa-star"></i>';
                } else if (i - rating < 1) {
                    starsHTML += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    starsHTML += '<i class="far fa-star"></i>';
                }
            }

            starContainer.innerHTML = starsHTML;
        </script>
