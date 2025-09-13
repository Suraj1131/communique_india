@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'Communiqueindia')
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
        color: #00aeef !important;
    }

    .pbmit-portfolio-style-3:hover .pbmit-portfolio-title a {
        color: #00aeef;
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
        <header class="site-header header-style-1 mb-5">
            <div class="pbmit-slider-area pbmit-slider-one">
                <div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="true"
                    data-arrows="false" data-columns="1" data-margin="0" data-effect="fade">
                    <div class="swiper-wrapper">
                        <!-- Slide1 -->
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
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    What Are the Steps <br> to Remodelling a House?
                                                </h2>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Slide2 -->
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
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    What Are the Steps <br> to Remodelling a House?
                                                </h2>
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
                                                <h2 class="pbmit-title transform-bottom-1 transform-delay-2">
                                                    What Are the Steps <br> to Remodelling a House?
                                                </h2>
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
        @endif
        <!-- Header Main Area End Here -->




        <!-- Page Content -->
        <div class="page-content">


            <section class="vision-section container">
                <!-- Small title -->
                <p class="vision-label">Vision</p>

                <!-- Big heading -->
                <h2 class="vision-heading">
                    We’re a diverse team of creative disruptors driven to bring brands and their audiences closer
                    by building experiences that mean more.
                </h2>

                <!-- Footer links row -->
                <div class="row">
                    <div class="col-md-3 footer-links">
                        <p class="mb-1">Live Events</p>
                        <p class="mb-1">Brand Activations</p>
                        <p class="mb-1">Digital Campaigns</p>
                    </div>
                    <div class="col-md-3 footer-links">
                        <p class="mb-1">Brand Experience Spaces</p>
                        <p class="mb-1">Film + Production</p>
                    </div>
                    <div class="col-md-6 d-flex align-items-end justify-content-md-end">
                        <a href="#" class="read-more">Read More →</a>
                    </div>
                </div>
            </section>



            <!-- Service Start -->'

            <section class="pbmit-extend-animation service-one pbmit-bg-color-secondary">
                <div class="  container">
                    <div class="logo-section">
                        <p class="logo-label">BRANDS WE WORK WITH</p>
                        <!-- Row 1 -->
                        <div class="logo-slider">
                            <div class="logo-track">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <!-- duplicate for infinite loop -->
                                <img src="{{URL::asset('front/images/client/client-global-02.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-03.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-02.png')}}" alt="Logo">
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="logo-slider">
                            <div class="logo-track reverse">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <!-- duplicate for infinite loop -->
                                <img src="{{URL::asset('front/images/client/client-global-04.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-05.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-02.png')}}" alt="Logo">
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div class="logo-slider">
                            <div class="logo-track">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <!-- duplicate for infinite loop -->
                                <img src="{{URL::asset('front/images/client/client-global-06.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-07.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-01.png')}}" alt="Logo">
                                <img src="{{URL::asset('front/images/client/client-global-02.png')}}" alt="Logo">
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            <!-- Service End -->


            <section class="event-section">
                <h2 class="event-heading container">Spotlight 2025</h2>
                <!-- Event 1 -->
                <div class="event-container container reveal">
                    <div class="event-left">
                        <h3 class="event-title">GOOGLE FOR INDIA 2023</h3>
                        <div class="event-stats">
                            <div class="stat">
                                <h2>850+</h2><span>Attendees</span>
                            </div>
                            <div class="stat">
                                <h2>2M+</h2><span>Social Media Coverage</span>
                            </div>
                            <div class="stat">
                                <h2>12K+</h2><span>Online Viewers</span>
                            </div>
                        </div>
                        <p class="event-desc">
                            Showcase how Google is offering the best of their AI expertise to solve
                            for India at scale, responsibly. Enabling free & limitless exploration
                            by keeping them safe online.
                        </p>
                        <a href="#" class="read-more">READ MORE <span>→</span></a>
                    </div>
                    <div class="event-right">
                        <a href="{{ url('work-details') }}">
                            <img src="https://static.wixstatic.com/media/7f8371_f9cab32b46204d79b376d1c9219bf35c~mv2.jpg" alt="Google for India" />
                        </a>
                    </div>

                </div>

                <!-- Event 2 -->
                <div class="event-container container reveal">

                    <div class="event-right">
                        <a href="{{ url('work-details') }}">
                        <img src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf" alt="Microsoft AI Summit" />
                        </a>
                    </div>
                    <div class="event-left">
                        <h3 class="event-title">MICROSOFT AI SUMMIT</h3>
                        <div class="event-stats">
                            <div class="stat">
                                <h2>500+</h2><span>Developers</span>
                            </div>
                            <div class="stat">
                                <h2>1M+</h2><span>Livestream Views</span>
                            </div>
                            <div class="stat">
                                <h2>200+</h2><span>Workshops</span>
                            </div>
                        </div>
                        <p class="event-desc">
                            Bringing developers, leaders, and innovators together to explore the
                            future of AI and its responsible use for enterprises.
                        </p>
                        <a href="#" class="read-more">READ MORE <span>→</span></a>
                    </div>
                </div>

                <!-- Event 3 -->
                <div class="event-container container reveal">
                    <div class="event-left">
                        <h3 class="event-title">AMAZON CLOUD CONFERENCE</h3>
                        <div class="event-stats">
                            <div class="stat">
                                <h2>1K+</h2><span>Enterprises</span>
                            </div>
                            <div class="stat">
                                <h2>3M+</h2><span>Online Audience</span>
                            </div>
                            <div class="stat">
                                <h2>50+</h2><span>Global Speakers</span>
                            </div>
                        </div>
                        <p class="event-desc">
                            Exploring the next generation of cloud computing, serverless solutions,
                            and AI-powered infrastructures with global experts.
                        </p>
                        <a href="#" class="read-more">READ MORE <span>→</span></a>
                    </div>
                    <div class="event-right">
                        <a href="{{ url('work-details') }}">
                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f" alt="Amazon Cloud Conference" />
                        </a>
                    </div>
                </div>
            </section>


            <section class="section-lgb">
                <div class="container">
                    <div class="row row-cols-5">
                        <div class="col">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">

                                        <h4 class="pbmit-fid-inner mb-1">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="235"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">23</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                        <div class="pbmit-fid-icon-title">
                                            <span class="pbmit-fid-title">YEARS</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">

                                        <h4 class="pbmit-fid-inner mb-1">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="420"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">75</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                        <div class="pbmit-fid-icon-title">
                                            <span class="pbmit-fid-title">NATIONAL + <br> INTERNATIONAL AWARDS</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">

                                        <h4 class="pbmit-fid-inner mb-1">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="305"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">110</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                        <div class="pbmit-fid-icon-title">
                                            <span class="pbmit-fid-title">PEOPLE IN OUR TEAM</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">

                                        <h4 class="pbmit-fid-inner mb-1">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="305"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">150</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                        <div class="pbmit-fid-icon-title">
                                            <span class="pbmit-fid-title">BRANDS</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col">
                            <div class="pbminfotech-ele-fid-style-2">
                                <div class="pbmit-fld-contents">
                                    <div class="pbmit-fld-wrap">

                                        <h4 class="pbmit-fid-inner mb-1">
                                            <span class="pbmit-fid-before"></span>
                                            <span class="pbmit-number-rotate numinate"
                                                data-appear-animation="animateDigits" data-from="0" data-to="305"
                                                data-interval="1" data-before="" data-before-style="" data-after=""
                                                data-after-style="">2000</span>
                                            <span class="pbmit-fid"><sup>+</sup></span>
                                        </h4>
                                        <div class="pbmit-fid-icon-title">
                                            <span class="pbmit-fid-title">PROJECTS</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>




            <section class="pbmit-extend-animation service-one pbmit-bg-color-secondary">
                <div class="container">
                    <div class="text-center position-relative">
                        <div class="pbmit-heading-subheading text-center animation-style2">
                            <!-- <h4 class="pbmit-subtitle">What We Do</h4> -->
                            <h2 class="pbmit-title">Our Work</h2>
                        </div>
                        <div class="pbmit-service-highlight">
                            <h2>Our Work</h2>
                        </div>
                    </div>
                    <div class="swiper-slider" data-autoplay="false" data-loop="true" data-dots="false"
                        data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
                        <div class="swiper-wrapper">
                            <!-- Live Events -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-01.jpg') }}"
                                                        class="img-fluid" alt="Live Events">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="{{ url('work-details') }}" rel="tag">Events</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{ url('work-details') }}">Live Events</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>Crafting unforgettable experiences through impactful live events.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('work-details') }}" title="Live Events">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>

                            <!-- Brand Activations -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-02.jpg') }}"
                                                        class="img-fluid" alt="Brand Activations">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="{{ url('work-details') }}" rel="tag">Branding</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{ url('work-details') }}">Brand Activations</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>Driving engagement with innovative brand activation campaigns.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('work-details') }}" title="Brand Activations">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>

                            <!-- Digital Campaigns -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-03.jpg') }}"
                                                        class="img-fluid" alt="Digital Campaigns">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="{{ url('work-details') }}" rel="tag">Digital</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{ url('work-details') }}">Digital Campaigns</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>Creative digital campaigns that connect with audiences online.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('work-details') }}" title="Digital Campaigns">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>

                            <!-- Digital Experience Spaces -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-04.jpg') }}"
                                                        class="img-fluid" alt="Digital Experience Spaces">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="{{ url('work-details') }}" rel="tag">Experience</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{ url('work-details') }}">Digital Experience Spaces</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>Immersive digital spaces designed for brand storytelling.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('work-details') }}" title="Digital Experience Spaces">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>

                            <!-- Film + Production -->
                            <article class="pbmit-ele-service pbmit-service-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbminfotech-box-content">
                                        <div class="pbmit-service-image-wrapper">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    <img src="{{ URL::asset('front/images/homepage-1/service/service-05.jpg') }}"
                                                        class="img-fluid" alt="Film + Production">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="pbmit-content-box">
                                            <div class="pbmit-serv-cat">
                                                <a href="{{ url('work-details') }}" rel="tag">Production</a>
                                            </div>
                                            <h3 class="pbmit-service-title">
                                                <a href="{{ url('work-details') }}">Film + Production</a>
                                            </h3>
                                            <div class="pbmit-service-description">
                                                <p>High-quality film and production services that bring ideas to life.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <a class="pbmit-service-btn" href="{{ url('work-details') }}" title="Film + Production">
                                        <span class="pbmit-button-icon">
                                            <i class="pbmit-base-icon-pbmit-up-arrow"></i>
                                        </span>
                                    </a>
                                </div>
                            </article>
                        </div>

                    </div>
                </div>
            </section>
            <!-- Service End -->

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
                            "background": "#000000",
                            "margin": "0",
                            "width": "100%",
                            "box-shadow": "0 4px 12px rgba(0, 0, 0, 0.25)"
                        })
                        .fadeIn(200);

                    $stickyHeader.find('.pbmit-header-content').css({
                        'background-color': '#000000',
                        'padding': '0 10px'
                    });
                    $stickyHeader.find('.site-navigation ul.navigation > li > a').css('color', '#fff');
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

        <script>
            const reveals = document.querySelectorAll('.reveal');
            const obs = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('active');
                            obs.unobserve(entry.target); // reveal only once
                        }
                    });
                }, {
                    threshold: 0.2
                }
            );

            reveals.forEach((el) => obs.observe(el));
        </script>