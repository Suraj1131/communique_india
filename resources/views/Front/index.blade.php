@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'Furnish My Nest')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

@include ('Front.includes.header')
<!-- Favicon -->
<link rel="shortcut icon" type="image/x-icon" href="{{ URL::asset('front/images/Furnish Mynest fevicon.svg') }}">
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

    .pbmit-ele-service:hover .pbmit-service-title a {
        color: #d2042d !important;
    }

    .pbmit-portfolio-style-3:hover .pbmit-portfolio-title a {
        color: #d2042d;
    }

    .pbmit-portfolio-title a {
        transition: color 0.3s ease;
    }

    .pbmit-element-posts-wrapper {
        min-height: 500px !important;
        align-content: center;
        justify-content: center;
    }

    .ihbox-one-img-col .ihbox-imgbox {
        padding-left: 0px !important;
        padding-right: 0px !important;
    }

    .portfolio-one .pbmit-sortable-list a:before {
        content: unset !important;
    }

    .pbmit-blog-btn:hover .pbmit-button-icon i {
        color: #ffffff !important;
    }
</style>


</head>

<body>

    <!-- page wrapper -->
    <div class="page-wrapper">

        <!-- Header Main Area -->
        @php
            $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
        @endphp
        @if (!empty($data))
            <header class="site-header header-style-1">
                <div class="pbmit-header-overlay d-none">
                    <div class="pbmit-main-header-area">
                        <div class="container-fluid">
                            <div class="pbmit-header-content d-flex justify-content-between align-items-center">
                                <div class="pbmit-logo-button-area d-flex justify-content-between align-items-center">
                                    <div class="site-branding">
                                        <h1 class="site-title">
                                            <a href="#">
                                                 @php

                                                    $visual_setting = App\Models\Master\Visual_setting::where('status', 'active')->orderBy('id', 'desc')->first();

                                                    $slider_img = !empty($visual_setting->logo_image_path)
                                                    ? url('/') . Storage::url($visual_setting->logo_image_path)
                                                    : URL::asset('front/images/logo.svg');
                                                @endphp
                                                <img class="logo-img" src="{{$slider_img}}"
                                                    alt="Furnish My Nest">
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
                                                    <svg class="qodef-svg--close qodef-m"
                                                        xmlns="http://www.w3.org/2000/svg" width="20.163"
                                                        height="20.163" viewbox="0 0 26.163 26.163">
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
                                                                    <li><a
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

                                                    <li class="book-consult book-consult-btn"><a class="pbmit-btn"
                                                            href="#" data-bs-toggle="modal"
                                                            data-bs-target="#bookConsultModal">
                                                            <span class="pbmit-button-content-wrapper">
                                                                <span class="pbmit-button-text book-a-cunsult-a">Book
                                                                    Free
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
                                                <span class="pbmit-button-text">Book Free Consult</span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="pbmit-slider-area pbmit-slider-one">
                    @if (!empty($data))
                        <div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="true"
                            data-arrows="false" data-columns="1" data-margin="0" data-effect="fade">
                            <div class="swiper-wrapper">
                                <!-- Slide1 -->
                                @if (in_array('section-1-banner-1', $WebPermissionArray))
                                    <div class="swiper-slide">
                                        <div class="pbmit-slider-item">
                                            <!-- <div class="pbmit-slider-bg" style="background-image: url(images/banner-slider-img/demo1-slide-01.jpg);"></div> -->
                                            @php
                                                $slider_img = !empty($data->s1_banner_media_path)
                                                    ? url('/') . Storage::url($data->s1_banner_media_path)
                                                    : '';
                                                $extension = !empty($data->s1_banner_media_path)
                                                    ? pathinfo($data->s1_banner_media_path, PATHINFO_EXTENSION)
                                                    : 'jpg';
                                            @endphp
                                            @if ($extension != 'mp4')
                                                <div class="pbmit-slider-bg"
                                                    style="background-image: url('{{ $slider_img }}')">
                                                </div>
                                            @elseif($extension == 'mp4')
                                                <div class="pbmit-slider-bg">
                                                    <video autoplay muted loop playsinline
                                                        class="w-100 object-fit-cover"
                                                        style="height: 800px; object-fit: cover;">
                                                        <source src="{{ $slider_img }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            @endif
                                            <div class="container">
                                                <div class="row text-center">
                                                    <div class="col-md-12">
                                                        <div class="pbmit-slider-content">
                                                            @if (!empty($data->s1_banner_heading))
                                                                <h5
                                                                    class="pbmit-sub-title transform-top transform-delay-1">
                                                                    {{ $data->s1_banner_heading }} </h5>
                                                            @endif
                                                            @if (!empty($data->s1_banner_sub_heading))
                                                                <h2
                                                                    class="pbmit-title transform-bottom-1 transform-delay-2">
                                                                    {{ $data->s1_banner_sub_heading }}
                                                                </h2>
                                                            @endif
                                                            <div
                                                                class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                                <a class="pbmit-btn pbmit-btn-outline"
                                                                    href="{{ !empty($data->s1_banner_button_url) ? $data->s1_banner_button_url : '#' }}">
                                                                    <span class="pbmit-button-content-wrapper">
                                                                        <span class="pbmit-button-text">
                                                                            {{ !empty($data->s1_banner_button_name) ? $data->s1_banner_button_name : '' }}
                                                                        </span>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('section-1-banner-2', $WebPermissionArray))
                                    <div class="swiper-slide">
                                        <div class="pbmit-slider-item">
                                            <!-- <div class="pbmit-slider-bg" style="background-image: url(images/banner-slider-img/demo1-slide-01.jpg);"></div> -->
                                            @php
                                                $slider_img = !empty($data->s2_banner_media_path)
                                                    ? url('/') . Storage::url($data->s2_banner_media_path)
                                                    : '';
                                                $extension = !empty($data->s2_banner_media_path)
                                                    ? pathinfo($data->s2_banner_media_path, PATHINFO_EXTENSION)
                                                    : '';
                                            @endphp
                                            @if ($extension != 'mp4')
                                                <div class="pbmit-slider-bg"
                                                    style="background-image: url('{{ $slider_img }}')">
                                                </div>
                                            @elseif($extension == 'mp4')
                                                <div class="pbmit-slider-bg">
                                                    <video autoplay muted loop playsinline
                                                        class="w-100 object-fit-cover"
                                                        style="height: 800px; object-fit: cover;">
                                                        <source src="{{ $slider_img }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            @endif

                                            <div class="container">
                                                <div class="row text-center">
                                                    <div class="col-md-12">
                                                        <div class="pbmit-slider-content">
                                                            @if (!empty($data->s2_banner_heading))
                                                                <h5
                                                                    class="pbmit-sub-title transform-top transform-delay-1">
                                                                    {{ $data->s2_banner_heading }} </h5>
                                                            @endif
                                                            @if (!empty($data->s2_banner_sub_heading))
                                                                <h2
                                                                    class="pbmit-title transform-bottom-1 transform-delay-2">
                                                                    {{ $data->s2_banner_sub_heading }}
                                                                </h2>
                                                            @endif
                                                            <div
                                                                class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                                <a class="pbmit-btn pbmit-btn-outline"
                                                                    href="{{ !empty($data->s2_banner_button_url) ? $data->s2_banner_button_url : '#' }}">
                                                                    <span class="pbmit-button-content-wrapper">
                                                                        <span class="pbmit-button-text">
                                                                            {{ !empty($data->s2_banner_button_name) ? $data->s2_banner_button_name : '' }}
                                                                        </span>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (in_array('section-1-banner-3', $WebPermissionArray))
                                    <div class="swiper-slide">
                                        <div class="pbmit-slider-item">
                                            <!-- <div class="pbmit-slider-bg" style="background-image: url(images/banner-slider-img/demo1-slide-01.jpg);"></div> -->
                                            @php
                                                $slider_img = !empty($data->s3_banner_media_path)
                                                    ? url('/') . Storage::url($data->s3_banner_media_path)
                                                    : '';
                                                $extension = !empty($data->s3_banner_media_path)
                                                    ? pathinfo($data->s3_banner_media_path, PATHINFO_EXTENSION)
                                                    : '';
                                            @endphp
                                            @if ($extension != 'mp4')
                                                <div class="pbmit-slider-bg"
                                                    style="background-image: url('{{ $slider_img }}')">
                                                </div>
                                            @elseif($extension == 'mp4')
                                                <div class="pbmit-slider-bg">
                                                    <video autoplay muted loop playsinline
                                                        class="w-100 object-fit-cover"
                                                        style="height: 800px; object-fit: cover;">
                                                        <source src="{{ $slider_img }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                            @endif

                                            <div class="container">
                                                <div class="row text-center">
                                                    <div class="col-md-12">
                                                        <div class="pbmit-slider-content">
                                                            @if (!empty($data->s3_banner_heading))
                                                                <h5
                                                                    class="pbmit-sub-title transform-top transform-delay-1">
                                                                    {{ $data->s3_banner_heading }} </h5>
                                                            @endif
                                                            @if (!empty($data->s3_banner_sub_heading))
                                                                <h2
                                                                    class="pbmit-title transform-bottom-1 transform-delay-2">
                                                                    {{ $data->s3_banner_sub_heading }}
                                                                </h2>
                                                            @endif
                                                            <div
                                                                class="pbmit-button-wrap transform-bottom-1 transform-delay-3">
                                                                <a class="pbmit-btn pbmit-btn-outline"
                                                                    href="{{ !empty($data->s3_banner_button_url) ? $data->s3_banner_button_url : '#' }}">
                                                                    <span class="pbmit-button-content-wrapper">
                                                                        <span class="pbmit-button-text">
                                                                            {{ !empty($data->s3_banner_button_name) ? $data->s3_banner_button_name : '' }}
                                                                        </span>
                                                                    </span>
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                            <div class="pbmit-slider-dots-corner">
                                <div class="pbmit-sticky-corner pbmit-top-right-corner">
                                    <svg width="20" height="20" viewbox="0 0 20 20" fill=""
                                        xmlns="http://www.w3.org/2000/svg" data-stylerecorder="true">
                                        <path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red"
                                            data-stylerecorder="true">
                                        </path>
                                    </svg>
                                </div>
                                <div class="pbmit-sticky-corner pbmit-bottom-left-corner">
                                    <svg width="20" height="20" viewbox="0 0 20 20" fill=""
                                        xmlns="http://www.w3.org/2000/svg" data-stylerecorder="true">
                                        <path d="M20 20V0C20 16 16 20 0 20H20Z" fill="red"
                                            data-stylerecorder="true">
                                        </path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </header>
        @endif
        <!-- Header Main Area End Here -->




        <!-- Page Content -->
        <div class="page-content">

            <!-- About -->
            @if (!empty($about_us) && in_array('section-2-about-us-counter', $WebPermissionArray))
                <section class="section-xl">
                    <div class="container">
                        <div class="row g-0">
                            <div class="col-md-12 col-xl-6">
                                @php
                                    $bgImg = '';
                                    if ($about_us->s2_aboutus_main_path) {
                                        $bgImg = url('/') . Storage::url($about_us->s2_aboutus_main_path);
                                    }
                                @endphp
                                <div class="about-one-leftbox"
                                    style="{{ !empty($bgImg) ? 'background-image:url(' . $bgImg . ')!important' : '' }}">
                                    <div class="ihbox-style-area">
                                        <div class="pbmit-ihbox-style-12">
                                            <div class="pbmit-ihbox-headingicon">
                                                <div class="pbmit-ihbox-icon">
                                                    <div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
                                                        <img src="{{ !empty($about_us->s2_aboutus_card_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_card_image_path) : '' }}"
                                                            alt="{{ !empty($about_us->alt_text_s2_aboutus_card) ? $about_us->alt_text_s2_aboutus_card : '' }}">
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($about_us->s2_aboutus_card_name) ? $about_us->s2_aboutus_card_name : '' }}
                                                    </h2>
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
                                        <h4 class="pbmit-subtitle">
                                            {{ !empty($about_us->s2_aboutus_top_heading) ? $about_us->s2_aboutus_top_heading : '' }}

                                        </h4>
                                        <h2 class="pbmit-title">
                                            {{ !empty($about_us->s2_aboutus_heading) ? $about_us->s2_aboutus_heading : '' }}

                                        </h2>
                                        <div class="pbmit-heading-desc">
                                            {{ !empty($about_us->s2_aboutus_description) ? $about_us->s2_aboutus_description : '' }}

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
                                                                    <img src="{{ !empty($about_us->s2_aboutus_category_c1_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_category_c1_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_category_c1_image) ? $about_us->alt_text_s2_aboutus_category_c1_image : '' }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-ihbox-contents">
                                                            <h2 class="pbmit-element-title">
                                                                {{ !empty($about_us->s2_aboutus_category_c1_heading) ? $about_us->s2_aboutus_category_c1_heading : '' }}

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
                                                                    <img src="{{ !empty($about_us->s2_aboutus_category_c2_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_category_c2_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_category_c2_image) ? $about_us->alt_text_s2_aboutus_category_c2_image : '' }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-ihbox-contents">
                                                            <h2 class="pbmit-element-title">
                                                                {{ !empty($about_us->s2_aboutus_category_c2_heading) ? $about_us->s2_aboutus_category_c2_heading : '' }}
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
                                                                    <img src="{{ !empty($about_us->s2_aboutus_category_c3_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_category_c3_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_category_c3_image) ? $about_us->alt_text_s2_aboutus_category_c3_image : '' }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-ihbox-contents">
                                                            <h2 class="pbmit-element-title">
                                                                {{ !empty($about_us->s2_aboutus_category_c3_heading) ? $about_us->s2_aboutus_category_c3_heading : '' }}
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
                                                                    <img src="{{ !empty($about_us->s2_aboutus_category_c4_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_category_c4_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_category_c4_image) ? $about_us->alt_text_s2_aboutus_category_c4_image : '' }}">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-ihbox-contents">
                                                            <h2 class="pbmit-element-title">
                                                                {{ !empty($about_us->s2_aboutus_category_c4_heading) ? $about_us->s2_aboutus_category_c4_heading : '' }}
                                                            </h2>
                                                        </div>
                                                    </div>
                                                </div>
                                            </article>
                                        </div>
                                    </div>
                                    <div class="pbmit-ihbox pbmit-ihbox-style-5 pt-2 pt-sm-5">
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
            @endif
            <!-- About End -->
            @if (!empty($about_us) && in_array('section-2-about-us-counter', $WebPermissionArray))
                <!-- Fid Start -->
                <section class="section-lgb">
                    <div class="container">
                        <div class="row">
                            <div class="col-6 col-md-6 col-xl-3">
                                <div class="pbminfotech-ele-fid-style-2">
                                    <div class="pbmit-fld-contents">
                                        <div class="pbmit-fld-wrap">
                                            <div class="pbmit-fid-icon-title">
                                                <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                    <img src="{{ !empty($about_us->s2_aboutus_counter_c1_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_counter_c1_image_path) : URL::asset('front/images/person.png') }}"
                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_counter_c1_image) ? $about_us->alt_text_s2_aboutus_counter_c1_image : '' }}">
                                                </div>
                                                <span
                                                    class="pbmit-fid-title">{{ !empty($about_us->s2_aboutus_counter_c1_name) ? $about_us->s2_aboutus_counter_c1_name : '' }}</span>
                                            </div>
                                            <h4 class="pbmit-fid-inner">
                                                <span class="pbmit-fid-before"></span>
                                                <span class="pbmit-number-rotate numinate"
                                                    data-appear-animation="animateDigits" data-from="0"
                                                    data-to="{{ !empty($about_us->s2_aboutus_counter_c1_count) ? $about_us->s2_aboutus_counter_c1_count : '' }}"
                                                    data-interval="1" data-before="" data-before-style=""
                                                    data-after="" data-after-style="">
                                                    {{ !empty($about_us->s2_aboutus_counter_c1_count) ? $about_us->s2_aboutus_counter_c1_count : '' }}
                                                </span>
                                                <span class="pbmit-fid"><sup>+</sup></span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-xl-3">
                                <div class="pbminfotech-ele-fid-style-2">
                                    <div class="pbmit-fld-contents">
                                        <div class="pbmit-fld-wrap">
                                            <div class="pbmit-fid-icon-title">
                                                <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                    <img src="{{ !empty($about_us->s2_aboutus_counter_c2_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_counter_c2_image_path) : URL::asset('front/images/person.png') }}"
                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_counter_c2_image) ? $about_us->alt_text_s2_aboutus_counter_c2_image : '' }}">
                                                </div>
                                                <span
                                                    class="pbmit-fid-title">{{ !empty($about_us->s2_aboutus_counter_c2_name) ? $about_us->s2_aboutus_counter_c2_name : '' }}</span>
                                            </div>
                                            <h4 class="pbmit-fid-inner">
                                                <span class="pbmit-fid-before"></span>
                                                <span class="pbmit-number-rotate numinate"
                                                    data-appear-animation="animateDigits" data-from="0"
                                                    data-to="{{ !empty($about_us->s2_aboutus_counter_c2_count) ? $about_us->s2_aboutus_counter_c2_count : '' }}"
                                                    data-interval="1" data-before="" data-before-style=""
                                                    data-after="" data-after-style="">
                                                    {{ !empty($about_us->s2_aboutus_counter_c2_count) ? $about_us->s2_aboutus_counter_c2_count : '' }}
                                                </span>
                                                <span class="pbmit-fid"><sup>+</sup></span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-xl-3">
                                <div class="pbminfotech-ele-fid-style-2">
                                    <div class="pbmit-fld-contents">
                                        <div class="pbmit-fld-wrap">
                                            <div class="pbmit-fid-icon-title">
                                                <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                    <img src="{{ !empty($about_us->s2_aboutus_counter_c3_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_counter_c3_image_path) : URL::asset('front/images/person.png') }}"
                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_counter_c3_image) ? $about_us->alt_text_s2_aboutus_counter_c3_image : '' }}">
                                                </div>
                                                <span
                                                    class="pbmit-fid-title">{{ !empty($about_us->s2_aboutus_counter_c3_name) ? $about_us->s2_aboutus_counter_c3_name : '' }}</span>
                                            </div>
                                            <h4 class="pbmit-fid-inner">
                                                <span class="pbmit-fid-before"></span>
                                                <span class="pbmit-number-rotate numinate"
                                                    data-appear-animation="animateDigits" data-from="0"
                                                    data-to="{{ !empty($about_us->s2_aboutus_counter_c3_count) ? $about_us->s2_aboutus_counter_c3_count : '' }}"
                                                    data-interval="1" data-before="" data-before-style=""
                                                    data-after="" data-after-style="">
                                                    {{ !empty($about_us->s2_aboutus_counter_c3_count) ? $about_us->s2_aboutus_counter_c3_count : '' }}
                                                </span>
                                                <span class="pbmit-fid"><span>K</span></span>
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6 col-md-6 col-xl-3">
                                <div class="pbminfotech-ele-fid-style-2">
                                    <div class="pbmit-fld-contents">
                                        <div class="pbmit-fld-wrap">
                                            <div class="pbmit-fid-icon-title">
                                                <div class="pbmit-sbox-icon-wrapper pbmit-icon-type-icon">
                                                    <img src="{{ !empty($about_us->s2_aboutus_counter_c4_image_path) ? url('/') . Storage::url($about_us->s2_aboutus_counter_c4_image_path) : URL::asset('front/images/person.png') }}"
                                                        alt="{{ !empty($about_us->alt_text_s2_aboutus_counter_c4_image) ? $about_us->alt_text_s2_aboutus_counter_c4_image : '' }}">
                                                </div>
                                                <span
                                                    class="pbmit-fid-title">{{ !empty($about_us->s2_aboutus_counter_c4_name) ? $about_us->s2_aboutus_counter_c4_name : '' }}</span>
                                            </div>
                                            <h4 class="pbmit-fid-inner">
                                                <span class="pbmit-fid-before"></span>
                                                <span class="pbmit-number-rotate numinate"
                                                    data-appear-animation="animateDigits" data-from="0"
                                                    data-to="{{ !empty($about_us->s2_aboutus_counter_c4_count) ? $about_us->s2_aboutus_counter_c4_count : '' }}"
                                                    data-interval="1" data-before="" data-before-style=""
                                                    data-after="" data-after-style="">
                                                    {{ !empty($about_us->s2_aboutus_counter_c4_count) ? $about_us->s2_aboutus_counter_c4_count : '' }}

                                                </span>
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
            @endif
            <!-- Service Start -->'
            @if (!empty($service_list) && in_array('section-3-services', $WebPermissionArray))
                <section class="pbmit-extend-animation service-one pbmit-bg-color-secondary">
                    <div class="container">
                        <div class="text-center position-relative">
                            <div class="pbmit-heading-subheading text-center animation-style2">
                                <h4 class="pbmit-subtitle">
                                    {{ !empty($about_us->s3_service_heading) ? $about_us->s3_service_heading : '' }}

                                </h4>
                                <h2 class="pbmit-title">
                                    {{ !empty($about_us->s3_service_sub_heading) ? $about_us->s3_service_sub_heading : '' }}

                                </h2>
                            </div>
                            <div class="pbmit-service-highlight">
                                <h2>Services</h2>
                            </div>
                        </div>
                        <div class="swiper-slider" data-autoplay="false" data-loop="false" data-dots="false"
                            data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
                            <div class="swiper-wrapper justify-content-start justify-content-sm-center">
                                <!-- Slide1 -->
                                @foreach ($service_list as $ke => $value)
                                    <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                        <div class="pbminfotech-post-item">
                                            <div class="pbminfotech-box-content">
                                                <div class="pbmit-service-image-wrapper">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty($value->service_image_path)
                                                                    ? url('/') .
                                                                        Storage::url($value->service_image_path)
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($value->alt_text) ? $value->alt_text : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-service-icon elementor-icon">
                                                    <i class=""></i>
                                                </div>
                                                <div class="pbmit-content-box">
                                                    <div class="pbmit-serv-cat">
                                                        <a href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"
                                                            rel="tag"></a>
                                                    </div>
                                                    <h3 class="pbmit-service-title">
                                                        <a
                                                            href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">
                                                            {{ !empty($value->service_name) ? $value->service_name : '' }}

                                                        </a>
                                                    </h3>
                                                    <div class="pbmit-service-description">
                                                        <p>
                                                            {{ !empty($value->description_1) ? substr(strip_tags($value->description_1), 0, 80) . '...' : '' }}

                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                            <a class="pbmit-service-btn"
                                                href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"
                                                title="{{ !empty($value->service_name) ? $value->service_name : '' }}">
                                                <span class="pbmit-button-icon">
                                                    <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                                </span>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="pbmit-service-text">
                                <p>Need more services based on your demand? <span class="pbmit-globalcolor">
                                        <a class="" style="color:#d2042d;" href="{{ url('contact') }}">Contact
                                            us</a></span></p>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Service End -->

            <!-- Ihbox Start -->
            @if (!empty($what_we_do) && in_array('section-4-why-choose-us', $WebPermissionArray))
                <section class="section-md">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12 col-xl-4">
                                <div class="pbmit-heading-subheading animation-style2">
                                    <h4 class="pbmit-subtitle">
                                        {{ !empty($what_we_do->s4_chooseus_top_heading) ? $what_we_do->s4_chooseus_top_heading : '' }}

                                    </h4>
                                    <h2 class="pbmit-title">
                                        {{ !empty($what_we_do->s4_chooseus_heading) ? $what_we_do->s4_chooseus_heading : '' }}

                                    </h2>
                                </div>
                            </div>
                            <div class="col-md-12 col-xl-6">
                                <div class="pbmit-heading-desc">
                                    {{ !empty($what_we_do->s4_chooseus_description) ? $what_we_do->s4_chooseus_description : '' }}

                                </div>
                            </div>
                            <div class="col-md-12 col-xl-2">
                                <a class="pbmit-btn pbmit-btn-outline"
                                    href="{{ !empty($what_we_do->s4_chooseus_button_url) ? $what_we_do->s4_chooseus_button_url : '' }}">
                                    <span class="pbmit-button-content-wrapper">
                                        <span class="pbmit-button-text">
                                            {{ !empty($what_we_do->s4_chooseus_button_name) ? $what_we_do->s4_chooseus_button_name : '' }}

                                        </span>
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c1_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c1_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c1_image) ? $what_we_do->alt_text_s4_chooseus_c1_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c1_heading) ? $what_we_do->s4_chooseus_c1_heading : '' }}
                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c1_description) ? $what_we_do->s4_chooseus_c1_description : '' }}

                                                    </div>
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c2_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c2_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c2_image) ? $what_we_do->alt_text_s4_chooseus_c2_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c2_heading) ? $what_we_do->s4_chooseus_c2_heading : '' }}

                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c2_description) ? $what_we_do->s4_chooseus_c2_description : '' }}

                                                    </div>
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c3_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c3_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c3_image) ? $what_we_do->alt_text_s4_chooseus_c3_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c3_heading) ? $what_we_do->s4_chooseus_c3_heading : '' }}

                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c3_description) ? $what_we_do->s4_chooseus_c3_description : '' }}

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            </div>
                            <div class="col-md-6 ihbox-one-img-col">
                                <div class="ihbox-imgbox">
                                    <img src="{{ !empty($what_we_do->s4_chooseus_center_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_center_image_path) : URL::asset('front/images/commercial.png') }}"
                                        class="img-fluid"
                                        alt="{{ !empty($what_we_do->alt_text_s4_chooseus_center_image) ? $what_we_do->alt_text_s4_chooseus_center_image : '' }}">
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c4_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c4_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c4_image) ? $what_we_do->alt_text_s4_chooseus_c4_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c4_heading) ? $what_we_do->s4_chooseus_c4_heading : '' }}

                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c4_description) ? $what_we_do->s4_chooseus_c4_description : '' }}

                                                    </div>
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c5_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c5_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c5_image) ? $what_we_do->alt_text_s4_chooseus_c5_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c5_heading) ? $what_we_do->s4_chooseus_c5_heading : '' }}

                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c5_description) ? $what_we_do->s4_chooseus_c5_description : '' }}

                                                    </div>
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
                                                            <img src="{{ !empty($what_we_do->s4_chooseus_c6_image_path) ? url('/') . Storage::url($what_we_do->s4_chooseus_c6_image_path) : URL::asset('front/images/commercial.png') }}"
                                                                alt="{{ !empty($what_we_do->alt_text_s4_chooseus_c6_image) ? $what_we_do->alt_text_s4_chooseus_c6_image : '' }}">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-ihbox-contents">
                                                    <h2 class="pbmit-element-title">
                                                        {{ !empty($what_we_do->s4_chooseus_c6_heading) ? $what_we_do->s4_chooseus_c6_heading : '' }}

                                                    </h2>
                                                    <div class="pbmit-heading-desc">
                                                        {{ !empty($what_we_do->s4_chooseus_c6_description) ? $what_we_do->s4_chooseus_c6_description : '' }}

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Ihbox End -->
            @if (!empty($portfolio_categories))
                <!-- Marquee Start -->
                <section class="marquee-one">
                    <div class="container-fluid p-0">
                        <div class="swiper-slider marquee">
                            <div class="swiper-wrapper">
                                @foreach ($portfolio_categories as $k => $value)
                                    <article class="pbmit-marquee-effect-style-1 swiper-slide">
                                        <div class="pbmit-tag-wrapper">
                                            <h2 class="pbmit-element-title"
                                                data-text=" {{ !empty($value->category) ? $value->category : '' }} ">
                                                {{ !empty($value->category) ? $value->category : '' }}
                                            </h2>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Marquee End -->

            @if (!empty($data) && !empty($portfolio_categories) && in_array('section-5-process', $WebPermissionArray))
                <!-- Portfolio Start -->
                <section class="pbmit-bg-color-light portfolio-one pbmit-sortable-yes">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-12 col-xl-4">
                                <div class="pbmit-heading-subheading animation-style2">
                                    <h4 class="pbmit-subtitle">
                                        {{ !empty($data->s5_process_heading) ? $data->s5_process_heading : '' }}

                                    </h4>
                                    <h2 class="pbmit-title">
                                        {{ !empty($data->s5_process_sub_heading) ? $data->s5_process_sub_heading : '' }}

                                    </h2>
                                </div>
                            </div>
                            @if (!empty($portfolio_categories))
                                <div class="col-md-12 col-xl-8">
                                    <div class="pbmit-sortable-list">
                                        <ul class="pbmit-sortable-list-ul">
                                            <li><a href="javascript:void(0)"
                                                    class="pbmit-sortable-link pbmit-selected portfolio-sort"
                                                    data-id="all_0" data-status="yes" data-category="*"
                                                    data-sortby="*">All</a></li>
                                            @foreach ($portfolio_categories as $k => $value)
                                                <li><a href="javascript:void(0)"
                                                        class="pbmit-sortable-link portfolio-sort"
                                                        data-id="pf_{{ !empty($value->id) ? $value->id : '' }}"
                                                        data-sortby="pf_{{ !empty($value->category) ? str_replace(' ', '_', $value->category) : '' }}">
                                                        {{ !empty($value->category) ? $value->category : '' }}
                                                    </a></li>
                                            @endforeach

                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="row pbmit-element-posts-wrapper">
                            @if (!empty($portfolios))
                                <div class="row p-0" id="all-div-art">
                                    @foreach ($portfolios as $key => $value)
                                        <article class="pbmit-portfolio-style-3 col-md-4 pf_all all-port"
                                            id="all-port-div">
                                            <div class="row">
                                                <div class="col-md-4 mt-1 mb-1">
                                                    <div class="pbminfotech-post-content">
                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                @php
                                                                    $slider_img = !empty($value->portfolio_image_path)
                                                                        ? url('/') .
                                                                            Storage::url($value->portfolio_image_path)
                                                                        : '';
                                                                @endphp
                                                                <img src="{{ $slider_img }}" class="img-fluid"
                                                                    alt="{{ !empty($value->alt_text_portfolio_image) ? $value->alt_text_portfolio_image : '' }}">
                                                            </div>
                                                        </div>
                                                        <div class="pbminfotech-box-content">
                                                            <div class="pbminfotech-titlebox">
                                                                <div class="pbmit-port-cat">
                                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"
                                                                        rel="tag">
                                                                        {{ !empty($value->category_name) ? $value->category_name : '' }}

                                                                    </a>
                                                                </div>
                                                                <h3 class="pbmit-portfolio-title">
                                                                    <a
                                                                        href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">
                                                                        {{ !empty($value->portfolio_heading) ? $value->portfolio_heading : '' }}
                                                                    </a>
                                                                </h3>
                                                            </div>
                                                        </div>
                                                        <div class="pbmit-portfolio-btn">
                                                            <a href="#">
                                                                <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                                            </a>
                                                        </div>
                                                        <a class="pbmit-link"
                                                            href="{{ url('portfolio-details') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}"></a>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            @endif
                            <div class="row comm"></div>

                            @if (!empty($portfolio_categories))
                                @foreach ($portfolio_categories as $k => $value)
                                    <div class="pbmit-portfolio-style-3 dyn-wrap col-md-4 ppf_{{ !empty($value->category) ? str_replace(' ', '_', $value->category) : '' }} cat_wise_port"
                                        id="id_{{ !empty($value->category) ? str_replace(' ', '_', $value->category) : '' }}">

                                    </div>
                                @endforeach
                            @endif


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
            @endif


            <!-- Testimonial Start -->
            @if (!empty($testimonials) && in_array('section-6-client-feedback', $WebPermissionArray))
                <section class="pbmit-bg-color-light testimonial-one">
                    <div class="container pbmit-col-stretched-yes pbmit-col-right">
                        <div class="pbmit-col-stretched-right">
                            <div class="row g-0">
                                <div class="col-md-12 col-lg-3">
                                    <div class="pbmit-testimonialbox-left">
                                        <div class="pbmit-heading-subheading animation-style2">
                                            <h4 class="pbmit-subtitle">
                                                {{ !empty($data->s6_feedback_heading) ? $data->s6_feedback_heading : '' }}
                                            </h4>
                                            <h2 class="pbmit-title">
                                                {{ !empty($data->s6_feedback_sub_heading) ? $data->s6_feedback_sub_heading : '' }}

                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12 col-lg-9 pbmit-testimonialbox-right">
                                    <div class="swiper-slider" data-autoplay="true" data-loop="false"
                                        data-dots="false" data-arrows="true" data-columns="2.6" data-margin="30"
                                        data-effect="slide">
                                        <div class="swiper-wrapper">
                                            <!-- Slide1 -->
                                            @php
                                                $avg_rating = 0;
                                                $rating_sum = 0;
                                                $ttl = 0;
                                            @endphp
                                            @foreach ($testimonials as $kt => $value)
                                                <article {{ $kt }}
                                                    class="pbmit-testimonial-style-1 swiper-slide">
                                                    <div class="pbminfotech-post-item">
                                                        <div class="pbmit-box-content-wrap">
                                                            <div class="pbminfotech-box-star-ratings">
                                                                @php
                                                                    $rt = !empty($value->testimonial_rating)
                                                                        ? $value->testimonial_rating
                                                                        : 0;
                                                                    $rating_sum = $rating_sum + $rt;
                                                                    $ttl++;
                                                                @endphp
                                                                @if ($value->testimonial_rating)
                                                                    @for ($t = 0; $t < $value->testimonial_rating; $t++)
                                                                        <i
                                                                            class="pbmit-base-icon-star-1 pbmit-active"></i>
                                                                    @endfor
                                                                @endif

                                                            </div>
                                                            <div class="pbminfotech-box-desc">
                                                                <blockquote class="pbminfotech-testimonial-text">
                                                                    <p>
                                                                        {{ !empty($value->testimonial_description) ? $value->testimonial_description : '' }}
                                                                    </p>
                                                                </blockquote>
                                                            </div>
                                                            <div class="pbminfotech-box-author">
                                                                <div class="pbmit-auther-content">
                                                                    <h3 class="pbminfotech-box-title">
                                                                        {{ !empty($value->testimonial_name) ? $value->testimonial_name : '' }}
                                                                    </h3>
                                                                    <div class="pbminfotech-testimonial-detail">
                                                                        {{ !empty($value->testimonial_location) ? $value->testimonial_location : '' }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="pbminfotech-box-img">
                                                                <div class="pbmit-featured-img-wrapper">
                                                                    <div class="pbmit-featured-wrapper">
                                                                        <img src="{{ !empty($value->testimonial_profile_image_path) ? url('/') . Storage::url($value->testimonial_profile_image_path) : URL::asset('front/images/person.png') }}"
                                                                            class="img-fluid"
                                                                            alt="{{ !empty($value->alt_text_profile_image) ? $value->alt_text_profile_image : '' }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </article>
                                            @endforeach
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
                                            <h2 class="pbmit-element-title">
                                                @php
                                                    if (!empty($rating_sum)) {
                                                        $avg_rating = $rating_sum / ($kt + 1);
                                                    }
                                                @endphp
                                                {{ number_format($avg_rating, 1) }}
                                            </h2>
                                        </div>
                                        <div class="pbmit-icon-wrap">
                                            <div class="pbmit-ihbox-svg">
                                                <div class="pbmit-ihbox-svg-wrapper">
                                                    <div class="star-rating-a" style="color:white">
                                                        @if (!empty($avg_rating))
                                                            @php
                                                                $fullStars = floor($avg_rating);
                                                                $hasHalfStar = $avg_rating - $fullStars > 0.4;
                                                                $totalStars = $fullStars + ($hasHalfStar ? 1 : 0);
                                                            @endphp

                                                            {{-- Full Stars --}}
                                                            @for ($i = 0; $i < $fullStars; $i++)
                                                                <i class="fas fa-star"></i>
                                                            @endfor

                                                            {{-- Half Star --}}
                                                            @if ($hasHalfStar)
                                                                <i class="fas fa-star-half-alt"></i>
                                                            @endif

                                                            {{-- Empty Stars --}}
                                                            @for ($i = $totalStars; $i < 5; $i++)
                                                                <i class="far fa-star"></i>
                                                            @endfor
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <h4 class="pbmit-element-heading text-sm-start text-center mt-1">
                                                {{ !empty($ttl) ? $ttl : 0 }} Rating(s)
                                            </h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Testimonial End -->

            <!-- Client Start -->
            @if (!empty($testimonial_clients) && in_array('section-6-client-feedback', $WebPermissionArray))
                <section class="section-lgb pbmit-bg-color-light">
                    <div class="container">
                        <div class="swiper-slider" data-autoplay="true" data-loop="false" data-dots="false"
                            data-arrows="false" data-columns="6" data-margin="0" data-effect="slide">
                            <div class="swiper-wrapper">
                                @foreach ($testimonial_clients as $k => $value)
                                    <article class="pbmit-client-style-1 swiper-slide">
                                        <div class="pbmit-border-wrapper">
                                            <div class="pbmit-client-wrapper pbmit-client-with-hover-img">
                                                <h4 class="pbmit-hide">Client 12</h4>
                                                <div class="pbmit-client-hover-img">
                                                    @php
                                                        $slider_img = !empty($value->testimonial_client_image_path)
                                                            ? url('/') .
                                                                Storage::url($value->testimonial_client_image_path)
                                                            : '';
                                                    @endphp
                                                    <img src="{{ $slider_img }}" class="img-fluid"
                                                        alt="">

                                                </div>
                                                <div class="pbmit-featured-img-wrapper">
                                                    <div class="pbmit-featured-wrapper">
                                                        <img src="{{ $slider_img }}" class="img-fluid"
                                                            alt="">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Client End -->
            @if (!empty($data) && in_array('section-7-call-to-action', $WebPermissionArray))
                <!-- Video Start -->
                <section class="pbmit-bg-color-secondary video-section-one fadeIn animated animated-slow">
                    @php
                        $slider_img = !empty($data->s7_call_image_path)
                            ? url('/') . Storage::url($data->s7_call_image_path)
                            : '';
                    @endphp
                    <div class="pbmit-bg-overlay" style="background-image: url('{{ $slider_img }}')"></div>
                    <div class="container">
                        <div class="text-center">
                            <div class="pbmit-heading-subheading-style-1 animation-style4">
                                <h4 class="pbmit-subtitle">
                                    {{ !empty($data->s7_call_heading) ? $data->s7_call_heading : '' }}
                                </h4>
                                <h2 class="pbmit-title">
                                    {{ !empty($data->s7_call_sub_heading) ? $data->s7_call_sub_heading : '' }}
                                </h2>
                            </div>
                            <div class="play-button">
                                <a class="pbmit-btn pbmit-btn-outline mt-3 border border-white"
                                    href="{{ !empty($data->s7_button_url) ? $data->s7_button_url : url('contact') }}">
                                    <span class="pbmit-button-content-wrapper">
                                        <span
                                            class="pbmit-button-text text-white">{{ !empty($data->s7_button_name) ? $data->s7_button_name : '' }}</span>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Video Start -->
            @endif
            <!-- Blog Start -->
            @if (!empty($blogs) && in_array('section-8-blogs', $WebPermissionArray))
                <section class="section-md">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="pbmit-heading-subheading animation-style4">
                                    <h4 class="pbmit-subtitle">
                                        {{ !empty($data->s8_blog_heading) ? $data->s8_blog_heading : '' }}

                                    </h4>
                                    <h2 class="pbmit-title">
                                        {{ !empty($data->s8_blog_sub_heading) ? $data->s8_blog_sub_heading : '' }}

                                    </h2>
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
                                        @php
                                            $latest_blog = null;
                                        @endphp

                                        @foreach ($blogs as $k => $value)
                                            @if ($k == 0)
                                                @php
                                                    $latest_blog = $value;
                                                @endphp
                                            @else
                                                @php
                                                    $slider_img = !empty($value->blog_image_path)
                                                        ? url('/') . Storage::url($value->blog_image_path)
                                                        : '';
                                                @endphp
                                                <article class="pbmit-ele-blog pbmit-blog-style-2 col-md-12">
                                                    <div class="post-item">
                                                        <div class="pbminfotech-box-content">
                                                            <div class="pbminfotech-content-inner">
                                                                <div class="pbmit-featured-img-wrapper">
                                                                    <div class="pbmit-featured-wrapper">
                                                                        <img src="{{ $slider_img }}"
                                                                            class="img-fluid"
                                                                            alt="{{ !empty($value->alt_text) ? $value->alt_text : '' }}">
                                                                    </div>
                                                                </div>
                                                                <div class="pbmit-meta-wraper">
                                                                    <div
                                                                        class="pbmit-meta-date-wrapper pbmit-meta-line">
                                                                        <div class="pbmit-meta-date">
                                                                            <span class="pbmit-post-date">
                                                                                <i
                                                                                    class="pbmit-base-icon-calendar-3"></i>
                                                                                {{ !empty($value->date) ? date('M d,  Y', strtotime($value->date)) : '' }}
                                                                            </span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="pbmit-meta-author pbmit-meta-line">
                                                                        <span class="pbmit-post-author">
                                                                            <i class="pbmit-base-icon-user-3"></i>
                                                                            <span>By</span>
                                                                            {{ !empty($value->added_by) ? $value->added_by : '' }}
                                                                        </span>
                                                                    </div>
                                                                    <div class="pbmit-content-wrapper">
                                                                        <h3 class="pbmit-post-title">
                                                                            <a
                                                                                href="{{ !empty($value->slug_url) ? url('blog-details') . '/' . $value->slug_url : '' }}">
                                                                                {{ !empty($value->heading) ? $value->heading : '' }}
                                                                            </a>
                                                                        </h3>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </article>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-xl-8">
                                <div class="blog-one-right-col">
                                    @if (!empty($latest_blog))
                                        @php
                                            $slider_img = !empty($latest_blog->blog_image_path)
                                                ? url('/') . Storage::url($latest_blog->blog_image_path)
                                                : '';
                                        @endphp
                                        <article class="pbmit-ele-blog pbmit-blog-style-3">
                                            <div class="post-item d-flex">
                                                <div class="pbmit-featured-container">
                                                    <div class="pbmit-bg-image"
                                                        style="background-image: url('{{ asset('front/images/homepage-1/blog/blog-04b.jpg') }}')">

                                                        <div class="pbmit-featured-img-wrapper">
                                                            <div class="pbmit-featured-wrapper">
                                                                <img src="{{ URL::asset('front/images/homepage-1/blog/blog-04.jpg') }}"
                                                                    class="img-fluid"
                                                                    alt="{{ !empty($value->alt_text) ? $value->alt_text : '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbminfotech-box-wrap">
                                                    <div class="pbminfotech-box-content">
                                                        <div
                                                            class="pbmit-date-admin-wraper d-flex flex-wrap align-items-center">
                                                            <div class="pbmit-meta-date pbmit-meta-line">
                                                                <span class="pbmit-post-date">
                                                                    <i class="pbmit-base-icon-calendar-3"></i>
                                                                    {{ !empty($latest_blog->date) ? date('M d,  Y', strtotime($latest_blog->date)) : '' }}

                                                                </span>
                                                            </div>
                                                            <div class="pbmit-meta-author pbmit-meta-line">
                                                                <span class="pbmit-post-author">
                                                                    <i class="pbmit-base-icon-user-3"></i>
                                                                    <span>By</span>
                                                                    {{ !empty($latest_blog->added_by) ? $latest_blog->added_by : '' }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <h3 class="pbmit-post-title">
                                                            <a
                                                                href="{{ !empty($latest_blog->slug_url) ? url('blog-details') . '/' . $latest_blog->slug_url : '' }}">
                                                                {{ !empty($latest_blog->heading) ? $latest_blog->heading : '' }}
                                                            </a>
                                                        </h3>
                                                        <div class="pbminfotech-box-desc">

                                                            {{ !empty($latest_blog->short_description) ? substr($latest_blog->short_description, 0, 123) . (strlen($latest_blog->short_description) > 123 ? '...' : '') : '' }}
                                                        </div>
                                                    </div>
                                                    <a class="pbmit-blog-btn"
                                                        href="{{ !empty($latest_blog->slug_url) ? url('blog-details') . '/' . $latest_blog->slug_url : '' }}">
                                                        <span class="pbmit-button-icon">
                                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                                        </span>
                                                    </a>
                                                </div>
                                            </div>
                                        </article>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            @endif
            <!-- Blog End -->

        </div>
        <!-- Page Content End -->

        @include ('Front.includes.footer')

        <script>
            $(".home").addClass("active")
        </script>
        <script>
            jQuery(window).on('scroll', function() {
                const $stickyHeader = jQuery('.sticky-header');
                const isScrolled = jQuery(this).scrollTop() > 50;

                if (isScrolled && !$stickyHeader.hasClass('is-visible')) {
                    $stickyHeader
                        .addClass('is-visible')
                        .css({
                            "position": "fixed",
                            "top": "0",
                            "left": "0",
                            "right": "0",
                            "z-index": "999",
                            "background": "#fff",
                            "margin": "0",
                            "width": "100%",
                            "box-shadow": "0 4px 12px rgba(0, 0, 0, 0.25)"
                        })
                        .fadeIn(200);

                    $stickyHeader.find('.pbmit-header-content').css({
                        'background-color': '#fff',
                        'padding': '0 10px'
                    });
                    $stickyHeader.find('.site-navigation ul.navigation > li > a').css('color', '#000000');
                    $stickyHeader.find('.site-branding .pbmit-bottom-left-corner').addClass('force-bottom');
                    $stickyHeader.find('.pbmit-main-header-area > .container-fluid').css('padding', '0');
                } else if (!isScrolled && $stickyHeader.hasClass('is-visible')) {
                    $stickyHeader
                        .removeClass('is-visible')
                        .fadeOut(200);
                }
            });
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
        <script>
            var base_url = "{{ url('/') }}";

            $(document).ready(function() {
                setTimeout(function() {
                    $('article.all-port .row > div')
                        .removeClass('col-md-4')
                        .addClass('col-md-12');

                }, 300); // Wait 0.3 seconds
            });
            $('.cat_wise_port').hide();
            $('.portfolio-sort').click(function(e) {
                let category_id = $(this).attr('data-id').split('_')[1];
                let data_id = $(this).attr('data-id');
                let data_sortby = $(this).attr('data-sortby');
                $('.cat_wise_port').hide();
                $('.portfolio-sort').removeClass('pbmit-selected');
                $(this).addClass('pbmit-selected');

                if (data_sortby != '*') {

                    //$('#all-port-div').hide();
                    $('.all-port').hide();
                    //return false;
                } else {
                    $('.dyn-artical').hide();
                    //$('#all-port-div').show();
                    $('.all-port').show();
                    return false;

                }
                if (category_id != '') {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // CSRF token in header
                        },
                        type: "post",
                        url: base_url + "/get-portfolios-by-category-id",
                        data: {
                            category_id: category_id,
                            data_id: data_id,
                            data_sortby: data_sortby,
                            index_page: 'yes'
                        },
                        dataType: "json",
                        beforeSend: function() {

                        },
                        success: function(response) {
                            if (response.status) {
                                let data_id = response.data_id;
                                let data_sortby = response.data_sortby;
                                let html = response.html;

                                // Check if element with class matching data_sortby exists
                                if ($('.' + data_sortby).length > 0) {
                                    $('.dyn-artical').hide()
                                    //$('.' + data_sortby).html(html);
                                    $('.' + data_sortby).show();
                                } else {
                                    $('.dyn-artical').hide()
                                    $('.comm').before(html);
                                    $('.' + data_sortby).show();
                                }
                            } else {
                                //let html = '<div class="alert alert-info text-center h4"> <i class="fa fa-window-close"></i> Sorry! No data found</div>';
                                //$('.comm').append(html); // fallback message
                            }
                        }
                    });
                }
            });
        </script>
