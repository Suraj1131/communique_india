@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

@include ('Front.includes.header')
<style>
    .pbmit-accordion-style-1 .accordion-item.active {
        background-color: transparent !important;
    }

    /* @media (max-width: 1366px) {
        .portfolio-section-eight {
            padding: 100px 30px 30px 30px !important;
        }
    } */

    .pbminfotech-post-content {
        position: relative;
        overflow: hidden;
    }

    .portfolio-hover-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        margin: 20px;
        padding: 15px;
        background: #fff;
        border-radius: 15px;
        color: #fff;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease-in-out;
    }

    .pbminfotech-post-content:hover .portfolio-hover-content {
        opacity: 1;
        visibility: visible;
    }

    .p-category a {
        color: #00aeef !important;
    }

    .c-name {
        margin-bottom: 0px !important;
            line-height: 25px !important;
    }
    .c-name a {
        font-size: 22px !important;
        margin-bottom: 0px !important;
    }
    .pbmit-social-links li a:hover i {
    color: #ffffff;
}
</style>
<!-- Title Bar -->
@php
    $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
@endphp
@php
    $slider_img = !empty($data->banner_image_path) ? url('/') . Storage::url($data->banner_image_path) : '';
@endphp
<div class="pbmit-title-bar-wrapper" style="background-image: url('{{ $slider_img }}')">
    <div class="container">
        <div class="pbmit-title-bar-content">
            <div class="pbmit-title-bar-content-inner">
                <div class="pbmit-tbar">
                    <div class="pbmit-tbar-inner container">
                        <h1 class="pbmit-tbar-title">{{ !empty($data->banner_heading) ? $data->banner_heading : '' }}
                        </h1>
                    </div>
                </div>
                <div class="pbmit-breadcrumb">
                    <div class="pbmit-breadcrumb-inner">
                        <span>
                            <a title="" href="{{ url('/') }}" class="home"><span>Home</span></a>
                        </span>
                        <span class="sep">
                            <i class="pbmit-base-icon-angle-right"></i>
                        </span>
                        <span><span class="post-root post post-post current-item">
                                {{ !empty($data->banner_heading) ? $data->banner_heading : '' }}</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Title Bar End-->

<!-- Page Content -->
<div class="page-content about-us">
    @if (!empty($data) && in_array('section-1-about-us', $WebPermissionArray))
        <!-- About -->
        <section class="section-md about-us-three-sec">
            <div class="container">
                <div class="row g-0 align-items-center">
                    <div class="col-md-3 about-six-col-1">
                        <div class="pbmit-heading-subheading animation-style4">
                            <h4 class="pbmit-subtitle">
                                {{ !empty($data->section_1_heading) ? $data->section_1_heading : '' }}</h4>
                            <h2 class="pbmit-title">
                                {{ !empty($data->section_1_sub_heading) ? $data->section_1_sub_heading : '' }}</h2>
                            <div class="pmbit-heading-desc">{!! !empty($data->section_1_description) ? $data->section_1_description : '' !!}</div>
                        </div>

                    </div>
                    <div class="col-md-6 about-six-col-2">
                        <div class="about-six-img">
                            @php
                                $slider_img = !empty($data->section_1_center_image_path)
                                    ? url('/') . Storage::url($data->section_1_center_image_path)
                                    : '';
                            @endphp
                            <img src="{{ $slider_img }}" class="img-fluid" alt="{{ !empty($data->alt_text_s1_center_image) ? $data->alt_text_s1_center_image : '' }}">
                        </div>
                    </div>
                    <div class="col-md-3 about-six-col-3">
                        <div class="accordion pbmit-accordion-style-1" id="accordionExample1">
                            <div class="accordion-item active">
                                <h2 class="accordion-header" id="heading1">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                        <span class="pbmit-accordion-icon pbmit-accordion-icon-right">
                                            <span class="pbmit-accordion-icon-closed">
                                                <svg class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <span class="pbmit-accordion-icon-opened">
                                                <svg class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                        </span>
                                        <span class="pbmit-accordion-title">
                                            <span>01</span>
                                            {{ !empty($data->s1_c1_heading) ? $data->s1_c1_heading : '' }}
                                        </span>
                                    </button>
                                </h2>
                                <div id="collapse1" class="accordion-collapse collapse show" aria-labelledby="heading1"
                                    data-bs-parent="#accordionExample1">
                                    <div class="accordion-body">
                                        <p>
                                            {!! !empty($data->s1_c1_description) ? $data->s1_c1_description : '' !!}
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading2">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                        <span class="pbmit-accordion-icon pbmit-accordion-icon-right">
                                            <span class="pbmit-accordion-icon-closed">
                                                <svg class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <span class="pbmit-accordion-icon-opened">
                                                <svg class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                        </span>
                                        <span class="pbmit-accordion-title">
                                            <span>02</span>
                                            {{ !empty($data->s1_c2_heading) ? $data->s1_c2_heading : '' }}
                                        </span>
                                    </button>
                                </h2>
                                <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2"
                                    data-bs-parent="#accordionExample1">
                                    <div class="accordion-body">
                                        <p>{!! !empty($data->s1_c2_description) ? $data->s1_c2_description : '' !!}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading3">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                        <span class="pbmit-accordion-icon pbmit-accordion-icon-right">
                                            <span class="pbmit-accordion-icon-closed">
                                                <svg class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <span class="pbmit-accordion-icon-opened">
                                                <svg class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z">
                                                    </path>
                                                </svg>
                                            </span>
                                        </span>
                                        <span class="pbmit-accordion-title">
                                            <span>03</span>
                                            {{ !empty($data->s1_c3_heading) ? $data->s1_c3_heading : '' }}
                                        </span>
                                    </button>
                                </h2>
                                <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3"
                                    data-bs-parent="#accordionExample1">
                                    <div class="accordion-body">
                                        <p>{!! !empty($data->s1_c3_description) ? $data->s1_c3_description : '' !!}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- About End -->
    @endif

    @if (!empty($data) && in_array('section-2-about-us', $WebPermissionArray))
        <!-- Before After Start -->
        <section>
            <div class="container-fluid pt-5">
                <div class="row g-2">
                    <div class="col-md-12 col-xl-6">
                        <div class="before-after-left-area pbmit-bg-color-blackish">
                            <div class="pbmit-heading-subheading animation-style4">
                                <h4 class="pbmit-subtitle">
                                    {{ !empty($data->section_2_top_heading) ? $data->section_2_top_heading : '' }}</h4>
                                <h2 class="pbmit-title">
                                    {{ !empty($data->section_2_heading) ? $data->section_2_heading : '' }}</h2>
                                <div class="pbmit-heading-desc">
                                    {!! !empty($data->section_2_description) ? $data->section_2_description : '' !!}
                                </div>
                            </div>
                            <div class="row pbmit-fid-style-one">
                                <div class="col-md-6">
                                    <div class="pbminfotech-ele-fid-style-1">
                                        <div class="pbmit-fld-contents d-flex align-items-center">
                                            <div class="pbmit-circle-outer" data-digit="87" data-fill="#00aeef"
                                                data-emptyfill="" data-before="" data-after="<span>%</span>"
                                                data-thickness="1" data-size="127">
                                                <div class="pbmit-circle">
                                                    <div class="pbmit-fid-inner">
                                                        <span class="pbmit-fid-before"></span>
                                                        <span class="pbmit-number-rotate numinate"
                                                            data-appear-animation="animateDigits" data-from="0"
                                                            data-to="87" data-interval="5" data-before=""
                                                            data-before-style="" data-after=""
                                                            data-after-style="">87</span>
                                                        <span class="pbmit-fid"><span>%</span></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-fid-sub">
                                                <h3 class="pbmit-fid-title">Clients <br> Satisfactions</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="pbminfotech-ele-fid-style-1">
                                        <div class="pbmit-fld-contents d-flex align-items-center">
                                            <div class="pbmit-circle-outer" data-digit="89" data-fill="#00aeef"
                                                data-emptyfill="" data-before="" data-after="<span>%</span>"
                                                data-thickness="1" data-size="127">
                                                <div class="pbmit-circle">
                                                    <div class="pbmit-fid-inner">
                                                        <span class="pbmit-fid-before"></span>
                                                        <span class="pbmit-number-rotate numinate"
                                                            data-appear-animation="animateDigits" data-from="0"
                                                            data-to="89" data-interval="5" data-before=""
                                                            data-before-style="" data-after=""
                                                            data-after-style="">89</span>
                                                        <span class="pbmit-fid"><span>%</span></span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="pbmit-fid-sub">
                                                <h3 class="pbmit-fid-title">Work <br> Experiences</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12 col-xl-6">
                        <div class="twentytwenty-container">
                            @php
                                $slider_img = !empty($data->s2_before_image_path)
                                    ? url('/') . Storage::url($data->s2_before_image_path)
                                    : '';
                            @endphp
                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_s2_before_image) ? $data->alt_text_s2_before_image : '' }}">
                            @php
                                $slider_img = !empty($data->s2_after_image_path)
                                    ? url('/') . Storage::url($data->s2_after_image_path)
                                    : '';
                            @endphp
                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_s2_after_image) ? $data->alt_text_s2_after_image : '' }}">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Before After End -->
    @endif
    @if (!empty($portfolios) && in_array('section-3-portfolio', $WebPermissionArray))
        <!-- Portfolio Start -->
        <section class="portfolio-section-eight pbmit-element-portfolio-style-6">
            <div class="container-fluid p-0">
                <div class="row">
                    <div class="col-md-3 px-0 px-sm-4">
                        <div class="pbmit-heading-subheading animation-style4">
                            <h4 class="pbmit-subtitle">
                                {{ !empty($data->s3_portfolio_heading) ? $data->s3_portfolio_heading : '' }}
                            </h4>
                            <h2 class="pbmit-title">
                                {{ !empty($data->s3_portfolio_sub_heading) ? $data->s3_portfolio_sub_heading : '' }}
                            </h2>
                        </div>
                    </div>
                    <div class="col-md-9 px-0 px-sm-4">
                        <div class="swiper-slider" data-autoplay="false" data-loop="false" data-dots="true"
                            data-arrows="false" data-columns="3" data-margin="30" data-effect="slide">
                            <div class="swiper-wrapper">
                                 @if (!empty($portfolios[0]))
                                <div class="swiper-slide">
                                    @if (!empty($portfolios[0]))
                                        <article class="pbmit-portfolio-style-6">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[0]['slug_url']) ? $portfolios[0]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[0]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[0]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[0]['alt_text_portfolio_image']) ? $portfolios[0]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    <!-- Hidden Content for Hover -->
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[0]['slug_url']) ? $portfolios[0]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[0]['category_name']) ? $portfolios[0]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[0]['slug_url']) ? $portfolios[0]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[0]['portfolio_heading']) ? $portfolios[0]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[0]['category_name']) ? $portfolios[1]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[0]['portfolio_heading']) ? $portfolios[1]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[0]['slug_url']) ? $portfolios[0]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                    @if (!empty($portfolios[1]))
                                        <article class="pbmit-portfolio-style-6 pbmit-even">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[1]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[1]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[1]['alt_text_portfolio_image']) ? $portfolios[1]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[1]['category_name']) ? $portfolios[1]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[1]['portfolio_heading']) ? $portfolios[1]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[1]['category_name']) ? $portfolios[1]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[1]['portfolio_heading']) ? $portfolios[1]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[1]['slug_url']) ? $portfolios[1]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                </div>
                                @endif
                                @if (!empty($portfolios[2]))
                                <div class="swiper-slide">
                                    @if (!empty($portfolios[2]))
                                        <article class="pbmit-portfolio-style-6">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[2]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[2]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                             <img src="{{ $slider_img }}"
                                                                class="img-fluid" alt="{{ !empty($portfolios[2]['alt_text_portfolio_image']) ? $portfolios[2]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[2]['category_name']) ? $portfolios[2]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[2]['portfolio_heading']) ? $portfolios[2]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[2]['category_name']) ? $portfolios[2]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[2]['portfolio_heading']) ? $portfolios[2]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[2]['slug_url']) ? $portfolios[2]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                    @if (!empty($portfolios[3]))
                                        <article class="pbmit-portfolio-style-6 pbmit-even">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[3]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[3]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[3]['alt_text_portfolio_image']) ? $portfolios[3]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[3]['category_name']) ? $portfolios[3]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[3]['portfolio_heading']) ? $portfolios[3]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[3]['category_name']) ? $portfolios[3]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[3]['portfolio_heading']) ? $portfolios[3]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[3]['slug_url']) ? $portfolios[3]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                </div>
                                @endif
                                @if (!empty($portfolios[4]))
                                <div class="swiper-slide">
                                    @if (!empty($portfolios[4]))
                                        <article class="pbmit-portfolio-style-6">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[4]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[4]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[4]['alt_text_portfolio_image']) ? $portfolios[4]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[4]['category_name']) ? $portfolios[4]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[4]['portfolio_heading']) ? $portfolios[4]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[4]['category_name']) ? $portfolios[4]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[4]['portfolio_heading']) ? $portfolios[4]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[4]['slug_url']) ? $portfolios[4]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                    @if (!empty($portfolios[5]))
                                        <article class="pbmit-portfolio-style-6 pbmit-even">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[5]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[5]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}"
                                                                class="img-fluid" alt="{{ !empty($portfolios[5]['alt_text_portfolio_image']) ? $portfolios[5]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[5]['category_name']) ? $portfolios[5]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[5]['portfolio_heading']) ? $portfolios[5]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[5]['category_name']) ? $portfolios[5]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[5]['portfolio_heading']) ? $portfolios[5]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[5]['slug_url']) ? $portfolios[5]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                </div>
                                @endif 
                                @if (!empty($portfolios[6]))
                                <div class="swiper-slide">
                                    @if (!empty($portfolios[6]))
                                        <article class="pbmit-portfolio-style-6">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[6]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[6]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[6]['alt_text_portfolio_image']) ? $portfolios[6]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[6]['category_name']) ? $portfolios[6]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[6]['portfolio_heading']) ? $portfolios[6]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[6]['category_name']) ? $portfolios[6]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[6]['portfolio_heading']) ? $portfolios[6]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[6]['slug_url']) ? $portfolios[6]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                    @if (!empty($portfolios[7]))
                                        <article class="pbmit-portfolio-style-6 pbmit-even">
                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}"
                                                class="d-block text-decoration-none text-dark">
                                                <div class="pbminfotech-post-content">
                                                    <div class="pbmit-featured-img-wrapper">
                                                        <div class="pbmit-featured-wrapper">
                                                            @php
                                                                $slider_img = !empty(
                                                                    $portfolios[7]['portfolio_image_path']
                                                                )
                                                                    ? url('/') .
                                                                        Storage::url(
                                                                            $portfolios[7]['portfolio_image_path'],
                                                                        )
                                                                    : '';
                                                            @endphp
                                                            <img src="{{ $slider_img }}" class="img-fluid"
                                                                alt="{{ !empty($portfolios[7]['alt_text_portfolio_image']) ? $portfolios[7]['alt_text_portfolio_image'] : '' }}">
                                                        </div>
                                                    </div>
                                                    {{-- <div class="pbminfotech-box-content">
                                                        <div class="pbmit-port-cat">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[7]['category_name']) ? $portfolios[7]['category_name'] : '' }}

                                                            </a>
                                                        </div>
                                                        <h3 class="pbmit-portfolio-title">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[7]['portfolio_heading']) ? $portfolios[7]['portfolio_heading'] : '' }}

                                                            </a>
                                                        </h3>
                                                    </div> --}}
                                                    <div class="portfolio-hover-content">
                                                        <div class="p-category">
                                                            <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}"
                                                                rel="tag">
                                                                {{ !empty($portfolios[7]['category_name']) ? $portfolios[7]['category_name'] : '' }}
                                                            </a>
                                                        </div>
                                                        <h3 class="c-name">
                                                            <a
                                                                href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}">
                                                                {{ !empty($portfolios[7]['portfolio_heading']) ? $portfolios[7]['portfolio_heading'] : '' }}
                                                            </a>
                                                        </h3>
                                                    </div>
                                                    <a href="{{ url('portfolio-details') }}/{{ !empty($portfolios[7]['slug_url']) ? $portfolios[7]['slug_url'] : '' }}"
                                                        class="pbmit-link"></a>
                                                </div>
                                            </a>
                                        </article>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="pbmit-ihbox pbmit-ihbox-style-5 text-center">
                        <a class="pbmit-btn pbmit-btn-outline mt-3" href="{{ url('portfolio') }}">
                            <span class="pbmit-button-content-wrapper">
                                <span class="pbmit-button-text">View All</span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </section>
        <!-- Portfolio End -->
    @endif

    @if (!empty($data) && in_array('section-4-process', $WebPermissionArray))
        <!-- Process Start -->
        <section class="process-section-two pt-5 mt-0 mt-sm-5">
            <div class="container">
                <div class="position-relative text-center">
                    <div class="pbmit-heading-subheading animation-style3">
                        <h4 class="pbmit-subtitle">
                            {{ !empty($data->s4_process_heading) ? $data->s4_process_heading : '' }}</h4>
                        <h2 class="pbmit-title">
                            {{ !empty($data->s4_process_sub_heading) ? $data->s4_process_sub_heading : '' }}</h2>
                    </div>
                    <div class="pbmit-ih-highlight">
                        <h2>Process</h2>
                    </div>
                </div>     
                <div class="row pbmit-element-column-four">
                    <article class="pbmit-miconheading-style-4 col-md-6 col-lg-3">
                        <div class="pbmit-ihbox-style-4">
                            <div class="pbmit-ihbox-headingicon">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper">
                                        <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                            @php
                                                $slider_img = !empty($data->s4_process_c1_image_path)
                                                    ? url('/') . Storage::url($data->s4_process_c1_image_path)
                                                    : '';
                                            @endphp
                                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_process_c1_image) ? $data->alt_text_process_c1_image : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <h2 class="pbmit-element-title">
                                    {{ !empty($data->s4_process_c1_heading) ? $data->s4_process_c1_heading : '' }}
                                </h2>
                                <div class="pbmit-heading-desc">
                                    {!! !empty($data->s4_process_c1_description) ? $data->s4_process_c1_description : '' !!}
                                </div>
                            </div>
                        </div>
                    </article>
                    <article class="pbmit-miconheading-style-4 col-md-6 col-lg-3">
                        <div class="pbmit-ihbox-style-4">
                            <div class="pbmit-ihbox-headingicon">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper">
                                        <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                            @php
                                                $slider_img = !empty($data->s4_process_c2_image_path)
                                                    ? url('/') . Storage::url($data->s4_process_c2_image_path)
                                                    : '';
                                            @endphp
                                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_process_c2_image) ? $data->alt_text_process_c2_image : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <h2 class="pbmit-element-title">
                                    {{ !empty($data->s4_process_c2_heading) ? $data->s4_process_c2_heading : '' }}
                                </h2>
                                <div class="pbmit-heading-desc">
                                    {{ !empty($data->s4_process_c2_description) ? $data->s4_process_c2_description : '' }}
                                </div>
                            </div>
                        </div>
                    </article>
                    <article class="pbmit-miconheading-style-4 col-md-6 col-lg-3">
                        <div class="pbmit-ihbox-style-4">
                            <div class="pbmit-ihbox-headingicon">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper">
                                        <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                            @php
                                                $slider_img = !empty($data->s4_process_c3_image_path)
                                                    ? url('/') . Storage::url($data->s4_process_c3_image_path)
                                                    : '';
                                            @endphp
                                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_process_c3_image) ? $data->alt_text_process_c3_image : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <h2 class="pbmit-element-title">
                                    {{ !empty($data->s4_process_c3_heading) ? $data->s4_process_c3_heading : '' }}
                                </h2>
                                <div class="pbmit-heading-desc">
                                    {{ !empty($data->s4_process_c3_description) ? $data->s4_process_c3_description : '' }}
                                </div>
                            </div>
                        </div>
                    </article>
                    <article class="pbmit-miconheading-style-4 col-md-6 col-lg-3">
                        <div class="pbmit-ihbox-style-4">
                            <div class="pbmit-ihbox-headingicon">
                                <div class="pbmit-ihbox-icon">
                                    <div class="pbmit-ihbox-icon-wrapper">
                                        <div class="pbmit-icon-wrapper pbmit-icon-type-icon">
                                            @php
                                                $slider_img = !empty($data->s4_process_c4_image_path)
                                                    ? url('/') . Storage::url($data->s4_process_c4_image_path)
                                                    : '';
                                            @endphp
                                            <img src="{{ $slider_img }}" alt="{{ !empty($data->alt_text_process_c4_image) ? $data->alt_text_process_c4_image : '' }}">
                                        </div>
                                    </div>
                                </div>
                                <h2 class="pbmit-element-title">
                                    {{ !empty($data->s4_process_c4_heading) ? $data->s4_process_c4_heading : '' }}
                                </h2>
                                <div class="pbmit-heading-desc">
                                    {{ !empty($data->s4_process_c4_description) ? $data->s4_process_c4_description : '' }}
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                <div class="pbmit-text-editor">
                    <span class="pbmit-text-design">Hurry</span> Let’s make something great work together. Got a
                    project in mind?
                    <a href="{{ url('/contact') }}" class="pbmit-globalcolor">
                        <u>Got a project in mind?</u>
                    </a>
                </div>
            </div>
        </section>
        <!-- Process End -->
    @endif

    <!-- Team Start -->
    @if (!empty($team_members) && in_array('section-5-our-team', $WebPermissionArray))
        <section class="section-lgb pbmit-column-four">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="pbmit-heading-subheading animation-style2">
                            <h4 class="pbmit-subtitle">
                                {{ !empty($data->s5_our_team_heading) ? $data->s5_our_team_heading : '' }}</h4>
                            <h2 class="pbmit-title">
                                {{ !empty($data->s5_our_team_sub_heading) ? $data->s5_our_team_sub_heading : '' }}
                            </h2>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-6 text-end">
                        <div class="team-six-swiper-arrow swiper-btn-custom d-inline-flex flex-row-reverse"></div>
                    </div>
                </div>
                <div class="swiper-slider" data-arrows-class="team-six-swiper-arrow" data-autoplay="true"
                    data-loop="true" data-dots="true" data-arrows="true" data-columns="4" data-margin="30"
                    data-effect="slide">
                    <div class="swiper-wrapper">
                        @foreach ($team_members as $k => $value)
                            <!-- Slide1 -->
                            <article class="pbmit-team-style-2 swiper-slide">
                                <div class="pbminfotech-post-item">
                                    <div class="pbmit-featured-wrap">
                                        <div class="pbmit-featured-inner">
                                            <div class="pbmit-featured-img-wrapper">
                                                <div class="pbmit-featured-wrapper">
                                                    @php
                                                        $slider_img = !empty($value->profile_image_path)
                                                            ? url('/') . Storage::url($value->profile_image_path)
                                                            : '';
                                                    @endphp
                                                    <img src="{{ $slider_img }}" class="img-fluid"
                                                        alt="{{ !empty($value->alt_text_profile_image) ? $value->alt_text_profile_image : '' }}">
                                                </div>
                                            </div>
                                            <a class="pbmit-link" href="javascript:;"></a>
                                        </div>
                                    </div>
                                    <div class="pbminfotech-box-content">
                                        <div class="pbminfotech-box-content-inner">
                                            <h3 class="pbmit-team-title">
                                                <a href="javascript:;">
                                                    {{ !empty($value->name) ? $value->name : '' }}
                                                </a>
                                            </h3>
                                            <div class="pbminfotech-box-team-position">
                                                {{ !empty($value->designation) ? $value->designation : '' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="pbmit-team-btn">
                                        <a class="pbmit-team-text" href="javascript:void;">
                                            <i class="pbmit-base-icon-share"></i>
                                        </a>
                                        <div class="pbminfotech-box-social-links">
                                            <ul class="pbmit-social-links pbmit-team-social-links">
                                                @if (!empty($value->facebook_url))
                                                    <li class="pbmit-social-li pbmit-social-facebook">
                                                        <a href="{{ $value->facebook_url }}" title="Facebook"
                                                            target="_blank">
                                                            <span><i class="pbmit-base-icon-facebook-f"></i></span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (!empty($value->twitter_url))
                                                    <li class="pbmit-social-li pbmit-social-twitter">
                                                        <a href="{{ $value->twitter_url }}" title="Twitter"
                                                            target="_blank">
                                                            <span><i class="pbmit-base-icon-twitter-2"></i></span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (!empty($value->linkedin_url))
                                                    <li class="pbmit-social-li pbmit-social-linkedin">
                                                        <a href="{{ $value->linkedin_url }}" title="LinkedIn"
                                                            target="_blank">
                                                            <span><i class="pbmit-base-icon-linkedin-in"></i></span>
                                                        </a>
                                                    </li>
                                                @endif
                                                @if (!empty($value->instagram_url))
                                                    <li class="pbmit-social-li pbmit-social-instagram">
                                                        <a href="{{ $value->instagram_url }}" title="Instagram"
                                                            target="_blank">
                                                            <span><i class="pbmit-base-icon-instagram"></i></span>
                                                        </a>
                                                    </li>
                                                @endif
                                            </ul>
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
    <!-- Team End -->



</div>
<!-- Page Content End -->

@include ('Front.includes.footer')

<script>
    $(".about").addClass("active")
</script>
<script>
    document.addEventListener('click', function (event) {
        document.querySelectorAll('.pbmit-team-btn').forEach(function (btn) {
            if (!btn.contains(event.target)) {
                btn.querySelector('.pbminfotech-box-social-links')?.classList.remove('active');
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.pbmit-team-btn').forEach(function (btn) {
            const shareIcon = btn.querySelector('.pbmit-team-text');
            const socialBox = btn.querySelector('.pbminfotech-box-social-links');

            shareIcon.addEventListener('click', function (e) {
                e.preventDefault();
                socialBox.classList.toggle('active');
            });
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiperWrapper = document.querySelector('.swiper-slider .swiper-wrapper');
        const slides = swiperWrapper ? swiperWrapper.querySelectorAll('.swiper-slide') : [];
        const pagination = document.querySelector('.swiper-slider .swiper-pagination');

        if (slides.length === 0 && pagination) {
            pagination.style.display = 'none';
        }
    });
</script>