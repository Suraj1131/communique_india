<!doctype html>
<html class="no-js" lang="en">

<head>
    @php

    use App\Models\Master\Visual_setting;
    use App\Models\Master\General_setting;

    $setting = General_setting::where('status', 'active')->orderBy('id', 'desc')->first();
    $visual_setting = Visual_setting::where('status', 'active')->orderBy('id', 'desc')->first();

    @endphp
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>@yield('title', 'COMMUNIQUE INDIA')</title>
    <meta name="description" content="@yield('meta_description')">
    <meta name="keywords" content="@yield('meta_keywords')">
    @yield('meta-header')

    <meta name="robots" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <!-- Favicon -->
    @php
    $slider_img = !empty($visual_setting->favicon_image_path)
    ? url('/') . Storage::url($visual_setting->favicon_image_path)
    : URL::asset('front/images/Furnish Mynest fevicon.svg');
    @endphp
    <link rel="shortcut icon" type="image/x-icon" href="{{ $slider_img }}">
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
    <!-- Twentytwenty CSS -->
    <link rel="stylesheet" href="{{ URL::asset('front/css/twentytwenty.css') }}">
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
    <!-- Toastr Css -->
    <link rel="stylesheet" href="{{ URL::asset('package_assets/libs/toastr/build/toastr.min.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800&display=swap" rel="stylesheet">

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
                                        <a href="{{ url('/') }}">
                                            <!-- @php
                                                $slider_img = !empty($visual_setting->logo_image_path)
                                                    ? url('/') . Storage::url($visual_setting->logo_image_path)
                                                    : URL::asset('front/images/logo.svg');
                                            @endphp -->
                                            <img class="logo-img" src="{{URL::asset('front/images/communique_logo.png')}}">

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
                                                <li class="home d-none">
                                                    <a href="{{ url('/') }}">Home</a>
                                                </li>
                                                <li class="portfolio d-none">
                                                    <a href="{{ url('portfolio') }}">Portfolio</a>

                                                </li>
                                                @php

                                                $header_service_list = App\Models\Services::where(
                                                'status',
                                                'active',
                                                )
                                                ->select(['id', 'service_name', 'slug_url'])
                                                ->orderBy('service_name', 'asc')
                                                ->get();
                                                @endphp

                                                <li class="dropdown services d-none">
                                                    <a href="#">Services</a>
                                                    @if (!empty($header_service_list))
                                                    <ul>
                                                        @foreach ($header_service_list as $k => $value)
                                                        <li class="residential"><a
                                                                href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">
                                                                {{ !empty($value->service_name) ? $value->service_name : '' }}
                                                            </a></li>
                                                        @endforeach

                                                    </ul>
                                                    @endif
                                                </li>
                                                <li class="about">
                                                    <a href="{{ url('about') }}">About Us</a>

                                                </li>
                                                <li class="work">
                                                    <a href="#">Work</a>
                                                </li>
                                                <li class="diversity">
                                                    <a href="{{ url('diversity') }}">Diversity</a>
                                                </li>
                                                <li class="connect">
                                                    <a href="{{ url('connect') }}">Connect</a>
                                                </li>
                                                <li class="upcoming">
                                                    <a href="{{ url('upcoming') }}">Upcoming</a>
                                                </li>



                                                <li class="testimonials d-none">
                                                    <a href="{{ url('testimonials') }}">Testimonials</a>

                                                </li>
                                                <li class="careers d-none">
                                                    <a href="{{ url('careers') }}">Careers</a>

                                                </li>
                                                <li class="blogs d-none">
                                                    <a href="{{ url('blogs') }}">Blogs</a>

                                                </li>
                                                <li class="contact d-none"><a href="{{ url('contact') }}">Contact Us</a>
                                                </li>
                                                <li class="social-item ms-5">
                                                    <a href="https://www.linkedin.com/yourprofile" class="ms-0" aria-label="LinkedIn" target="_blank" rel="noopener">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </a>
                                                    <a href="https://www.instagram.com/yourprofile" class="mx-0" aria-label="Instagram" target="_blank" rel="noopener">
                                                        <i class="fa-brands fa-instagram"></i>
                                                    </a>
                                                    <a class="blogs" href="{{ url('blogs') }}" class="mx-0" aria-label="Blog">
                                                        <i class="fa-solid fa-blog"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Header Main Area End Here -->


        <!-- Sticky Header Main Area -->
        <header class="site-header header-style-1 sticky-header" style="display: none;">
            <div class="pbmit-header-overlay shadow">
                <div class="pbmit-main-header-area bg-black">
                    <div class="container-fluid">
                        <div class="pbmit-header-content d-flex justify-content-between align-items-center">
                            <div class="pbmit-logo-button-area d-flex justify-content-between align-items-center">
                                <div class="site-branding">
                                    <h1 class="site-title">
                                        <a href="{{ url('/') }}">
                                            <img class="logo-img" src="{{URL::asset('front/images/communique_logo.png')}}">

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
                            </div>
                            <div class="site-navigation">
                                <nav class="main-menu navbar-expand-xl navbar-light">
                                    <div class="navbar-header">
                                        <!-- Toggle Button -->
                                        <button class="navbar-toggler" type="button" style="color: black !important">
                                            <i class="pbmit-base-icon-menu-1"></i>
                                        </button>
                                    </div>
                                    <div class="pbmit-mobile-menu-bg"></div>
                                    <div class="collapse navbar-collapse clearfix show" id="pbmit-menu">
                                        <div class="pbmit-menu-wrap">
                                            <span class="closepanel">
                                                <svg class="qodef-svg--close qodef-m"
                                                    xmlns="http://www.w3.org/2000/svg" width="20.163" height="20.163"
                                                    viewbox="0 0 26.163 26.163">
                                                    <rect width="36" height="1"
                                                        transform="translate(0.707) rotate(45)"></rect>
                                                    <rect width="36" height="1"
                                                        transform="translate(0 25.456) rotate(-45)"></rect>
                                                </svg>
                                            </span>
                                            <ul class="navigation clearfix">
                                                <li class="home d-none">
                                                    <a href="{{ url('/') }}">Home</a>
                                                </li>
                                                <li class="portfolio d-none">
                                                    <a href="{{ url('portfolio') }}">Portfolio</a>

                                                </li>
                                                @php

                                                $header_service_list = App\Models\Services::where(
                                                'status',
                                                'active',
                                                )
                                                ->select(['id', 'service_name', 'slug_url'])
                                                ->orderBy('service_name', 'asc')
                                                ->get();
                                                @endphp

                                                <li class="dropdown services d-none">
                                                    <a href="#">Services</a>
                                                    @if (!empty($header_service_list))
                                                    <ul>
                                                        @foreach ($header_service_list as $k => $value)
                                                        <li class="residential"><a
                                                                href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">
                                                                {{ !empty($value->service_name) ? $value->service_name : '' }}
                                                            </a></li>
                                                        @endforeach

                                                    </ul>
                                                    @endif
                                                </li>
                                                <li class="about">
                                                    <a href="{{ url('about') }}">About Us</a>

                                                </li>
                                                <li class="work">
                                                    <a href="#">Work</a>
                                                </li>
                                                <li class="diversity">
                                                    <a href="{{ url('diversity') }}">Diversity</a>
                                                </li>
                                                <li class="connect">
                                                    <a href="{{ url('connect') }}">Connect</a>
                                                </li>
                                                <li class="upcoming">
                                                    <a href="{{ url('upcoming') }}">Upcoming</a>
                                                </li>



                                                <li class="testimonials d-none">
                                                    <a href="{{ url('testimonials') }}">Testimonials</a>

                                                </li>
                                                <li class="careers d-none">
                                                    <a href="{{ url('careers') }}">Careers</a>

                                                </li>
                                                <li class="blogs d-none">
                                                    <a href="{{ url('blogs') }}">Blogs</a>

                                                </li>
                                                <li class="contact d-none"><a href="{{ url('contact') }}">Contact Us</a>
                                                </li>
                                                <li class="social-item ms-5">
                                                    <a href="https://www.linkedin.com/yourprofile" class="ms-0" aria-label="LinkedIn" target="_blank" rel="noopener">
                                                        <i class="fa-brands fa-linkedin-in"></i>
                                                    </a>
                                                    <a href="https://www.instagram.com/yourprofile" class="mx-0" aria-label="Instagram" target="_blank" rel="noopener">
                                                        <i class="fa-brands fa-instagram"></i>
                                                    </a>
                                                    <a class="blogs" href="{{ url('blogs') }}" class="mx-0" aria-label="Blog">
                                                        <i class="fa-solid fa-blog"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </header>