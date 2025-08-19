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

    <title>@yield('title', 'Furnish My Nest')</title>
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
                                            @php
                                                $slider_img = !empty($visual_setting->logo_image_path)
                                                    ? url('/') . Storage::url($visual_setting->logo_image_path)
                                                    : URL::asset('front/images/logo.svg');
                                            @endphp
                                            <img class="logo-img" src="{{ $slider_img }}" alt="{{!empty($visual_setting->alt_text_logo_image)?$visual_setting->alt_text_logo_image:'Furnish My Nest'}}">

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
                                                <li class="home">
                                                    <a href="{{ url('/') }}">Home</a>
                                                </li>
                                                <li class="portfolio">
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

                                                <li class="dropdown services">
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

                                                
                                                
                                                <li class="testimonials">
                                                    <a href="{{ url('testimonials') }}">Testimonials</a>

                                                </li>
                                                <li class="careers">
                                                    <a href="{{ url('careers') }}">Careers</a>

                                                </li>
                                                <li class="blogs">
                                                    <a href="{{ url('blogs') }}">Blogs</a>

                                                </li>
                                                <li class="contact"><a href="{{ url('contact') }}">Contact Us</a>
                                                </li>
                                                <li class="book-consult book-consult-btn"><a class="pbmit-btn" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#bookConsultModal">
                                                        <span class="pbmit-button-content-wrapper">
                                                            <span class="pbmit-button-text book-a-cunsult-a">Book Free
                                                                Consult</span>
                                                        </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                            <div class="pbmit-right-box d-flex align-items-center">

                                <div class=" pbmit-button-box-second">
                                    <a class="pbmit-btn" href="#" data-bs-toggle="modal"
                                        data-bs-target="#bookConsultModal">
                                        <span class="pbmit-button-content-wrapper">
                                            <span class="pbmit-button-text book-a-cunsult-a">Book Free Consult</span>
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


        <!-- Sticky Header Main Area -->
        <header class="site-header header-style-1 sticky-header" style="display: none;">
            <div class="pbmit-header-overlay shadow">
                <div class="pbmit-main-header-area bg-white">
                    <div class="container-fluid">
                        <div class="pbmit-header-content d-flex justify-content-between align-items-center">
                            <div class="pbmit-logo-button-area d-flex justify-content-between align-items-center">
                                <div class="site-branding">
                                    <h1 class="site-title">
                                        <a href="{{ url('/') }}">
                                            @php
                                                $slider_img = !empty($visual_setting->logo_image_path)
                                                    ? url('/') . Storage::url($visual_setting->logo_image_path)
                                                    : URL::asset('front/images/logo.svg');
                                            @endphp
                                            <img class="logo-img" src="{{ $slider_img }}" alt="Furnish My Nest">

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
                                                <li class="home">
                                                    <a href="{{ url('/') }}">Home</a>
                                                </li>
                                                <li class="portfolio">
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

                                                <li class="dropdown services">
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

                                                
                                                
                                                <li class="testimonials">
                                                    <a href="{{ url('testimonials') }}">Testimonials</a>

                                                </li>
                                                <li class="careers">
                                                    <a href="{{ url('careers') }}">Careers</a>

                                                </li>
                                                <li class="blogs">
                                                    <a href="{{ url('blogs') }}">Blogs</a>

                                                </li>
                                                <li class="contact"><a href="{{ url('contact') }}">Contact Us</a>
                                                </li>
                                                <li class="book-consult book-consult-btn"><a class="pbmit-btn" href="#"
                                                        data-bs-toggle="modal" data-bs-target="#bookConsultModal">
                                                        <span class="pbmit-button-content-wrapper">
                                                            <span class="pbmit-button-text book-a-cunsult-a">Book Free
                                                                Consult</span>
                                                        </span>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                            <div class="pbmit-right-box d-flex align-items-center">

                                <div class="pbmit-button-box-second">
                                    <a class="pbmit-btn" href="#" data-bs-toggle="modal"
                                        data-bs-target="#bookConsultModal">
                                        <span class="pbmit-button-content-wrapper">
                                            <span class="pbmit-button-text book-a-cunsult-a">Book Free Consult</span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Modal -->
        <div class="modal fade" data-bs-backdrop="static" id="bookConsultModal" tabindex="-1"
            aria-labelledby="bookConsultLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header px-4">
                        <h5 class="modal-title" id="bookConsultLabel">
                            Book a Free <span style="color: #d2042d;">Consultation</span>
                        </h5>

                        <button type="button" class="btn-close cancel-book" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>

                    <form id="consultForm" name="consultForm" method="post"
                        action="{{ url('book-consult-mail-action') }}">
                        @csrf
                        <div class="modal-body px-4">
                            <!-- Service Type in its own row -->
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label for="serviceType" class="form-label required-field">Service Type</label>
                                    <select class="form-select custom-form-select" name="service_type"
                                        id="serviceType" required>
                                        <option value="">--Select--</option>
                                        <option value="commercial">Commercial</option>
                                        <option value="residential">Residential</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Flat Size and Other Flat Size Input in a new row -->
                            <div class="row" id="flatSizeGroup" style="display: none;">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label required-field">Flat Size</label>
                                    <select class="form-select custom-form-select" name="flat_size" id="flatSize">
                                        <option value="">Select Flat Size</option>
                                        <option value="1BHK">1BHK</option>
                                        <option value="2BHK">2BHK</option>
                                        <option value="3BHK">3BHK</option>
                                        <option value="4BHK">4BHK</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="mb-3 col-md-6" id="otherFlatSizeContainer" style="display: none;">
                                    <label class="form-label required-field">Other Flat Size</label>
                                    <input type="text" class="form-control custom-form-control"
                                        name="flat_size_other" id="otherFlatSizeInput"
                                        placeholder="Specify Other Flat Size">
                                </div>
                            </div>


                            <!-- Name + Phone -->
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label required-field">Name</label>
                                    <input name="name" id="name" type="text"
                                        class="form-control custom-form-control" placeholder="Enter Name" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label required-field">Phone Number</label>
                                    <input name="phone" id="phone" type="tel"
                                        class="form-control custom-form-control" placeholder="Enter Phone Number"
                                        required>
                                </div>
                            </div>

                            <!-- Email + Society Name -->
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label required-field">Email</label>
                                    <input name="email" id="email" type="email"
                                        class="form-control custom-form-control" placeholder="Enter Email">
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label">Society Name</label>
                                    <input name="society_name" id="society_name" type="text"
                                        class="form-control custom-form-control" placeholder="Enter Society Name">
                                </div>
                            </div>

                            <!-- Area -->
                            <div class="mb-3">
                                <label class="form-label">Area</label>
                                <input name="area" id="area" type="text"
                                    class="form-control custom-form-control" placeholder="Enter Area">
                            </div>

                            <!-- Address -->
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" id="address" class="form-control" style="border: 1px solid #a9a9a9" rows="2"
                                    placeholder="Enter Address"></textarea>
                            </div>

                            <!-- generate Captcha start-->
                            <div class="row  captcha-main">
                                <!-- Captcha Code Display -->
                                <div class="col-4 col-md-5 single-input-wrap w-40 input-info position-relative mb-2">
                                    <input type="text" class="form-control custom-form-control" name="main_capcha"
                                        id="mainCaptcha" disabled style="pointer-events: none !important;" />
                                </div>

                                <!-- Refresh Button -->
                                <div class="col-2 col-md-1 form-group captcha-generate-image mb-2">
                                    <div class="ReloadBtn" onclick="generate()" id="Button" title="Reload Image"
                                        style="cursor: pointer;">
                                        <button type="button" class="btn btn-secondary w-100" id="refresh-captcha" style="padding: 7px;">
                                            <i class="fa fa-refresh"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Captcha Input -->
                                <div class="col-6 col-md-6 single-input-wrap input-info position-relative captcha-msg mb-2">
                                    <input type="text" name="captcha" id="entered_captcha"
                                        class="form-control error custom-form-control" placeholder="Enter Captcha"
                                        autocomplete="off" aria-invalid="true">
                                </div>
                            </div>

                            <!-- generate Captcha end -->


                        </div>

                        <div class="modal-footer justify-content-start px-4">
                            <button type="submit" class="btn" id="btn-csubmit"
                                style="background-color: #d2042d; color: white;">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        <!-- JS for Conditional Logic -->
        <script>
            const serviceType = document.getElementById("serviceType");
            const flatSizeGroup = document.getElementById("flatSizeGroup");
            const flatSize = document.getElementById("flatSize");
            const otherFlatSizeInput = document.getElementById("otherFlatSizeInput");
            const otherFlatSizeContainer = document.getElementById("otherFlatSizeContainer");

            serviceType.addEventListener("change", () => {
                flatSizeGroup.style.display = serviceType.value === "residential" ? "flex" : "none";
                otherFlatSizeContainer.style.display = "none";
            });

            flatSize.addEventListener("change", () => {
                otherFlatSizeContainer.style.display = flatSize.value === "Other" ? "block" : "none";
            });
        </script>


        <script>
            // Generate random captcha string
            function generateCaptchaString(length = 6) {
                const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                let captcha = '';
                for (let i = 0; i < length; i++) {
                    captcha += chars.charAt(Math.floor(Math.random() * chars.length));
                }
                return captcha;
            }

            // Set captcha to input
            function generate() {
                const captcha = generateCaptchaString();
                document.getElementById("mainCaptcha").value = captcha;
            }

            // Validate captcha
            function validateCaptcha() {
                const generated = document.getElementById("mainCaptcha").value.trim();
                const entered = document.getElementById("entered_captcha").value.trim();

                if (generated === entered) {
                    alert("Captcha verified successfully!");
                    return true;
                } else {
                    alert("Incorrect Captcha. Please try again.");
                    return false;
                }
            }

            // Generate on load
            window.onload = generate;
        </script>





        <!-- Sticky Header Main Area End Here -->
