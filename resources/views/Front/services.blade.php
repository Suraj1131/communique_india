@section('meta-header')
@section('title', !empty($service_details->meta_title) ? $service_details->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($service_details->meta_keyword) ? $service_details->meta_keyword : '')
@section('meta_description', !empty($service_details->meta_description) ? $service_details->meta_description : '')

@include ('Front.includes.header')
<style>
    .preview-img {
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .preview-img:hover {
        transform: scale(1.03);
    }

    .all-post-list ul li a.active {
        color: #00aeef;
    }

    .accordion-button:not(.collapsed) .pbmit-accordion-title {
        color: #00aeef;
    }
    .pbmit-accordion-icon-opened {
    display: none;
}
@media (max-width: 575px) {
  #modalImage {
    width: 100% !important;
    height: auto !important; /* keeps aspect ratio */
  }
}

</style>
@php
    $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
@endphp
@php
    $slider_img = !empty($service_details->banner_image_path)
        ? url('/') . Storage::url($service_details->banner_image_path)
        : '';
@endphp
<!-- Title Bar -->
<div class="pbmit-title-bar-wrapper" style="background-image: url('{{ $slider_img }}')">
    <div class="container">
        <div class="pbmit-title-bar-content">
            <div class="pbmit-title-bar-content-inner">
                <div class="pbmit-tbar">
                    <div class="pbmit-tbar-inner container">
                        <h1 class="pbmit-tbar-title">
                            {{ !empty($service_details->service_name) ? $service_details->service_name : '' }}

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
                        <span>
                            <span>Services</span>
                        </span>
                        <span class="sep">
                            <i class="pbmit-base-icon-angle-right"></i>
                        </span>


                        <span><span class="post-root post post-post current-item">
                                {{ !empty($service_details->service_name) ? $service_details->service_name : '' }}
                            </span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Title Bar End-->

<!-- Page Content -->
<div class="page-content">

    <!-- Service Details -->
    <section class="site-content service-details">
        <div class="container">
            <div class="row">
                <div class="col-lg-9 service-right-col">
                    <div class="pbmit-service-feature-image">
                        @php
                            $slider_img = !empty($service_details->service_image_path)
                                ? url('/') . Storage::url($service_details->service_image_path)
                                : '';
                        @endphp
                        <img src="{{ $slider_img }}" class="img-fluid w-100"
                            alt="{{ !empty($service_details->alt_text) ? $service_details->alt_text : '' }}">
                    </div>
                    <div class="pbmit-entry-content">
                        <div class="pbmit-service-content">
                            <div class="pbmit-heading mb-3 animation-style2">
                                {!! !empty($service_details->description_1) ? $service_details->description_1 : '' !!}
                            </div>

                            <!-- foreach(json_decode($Services->key_point, true) as $index => $point) -->
                            @if (!empty($service_details->key_point))
                                @php
                                    $total = count(json_decode($service_details->key_point, true));
                                    $left_cols = ceil($total / 2);
                                    $right_cols = $total - $left_cols;
                                    $key_data = json_decode($service_details->key_point, true);
                                    '';

                                @endphp
                                <div class="row">
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            @for ($i = 0; $i < $left_cols; $i++)
                                                <li class="list-group-item">
                                                    <span class="pbmit-icon-list-icon">
                                                        <i aria-hidden="true"
                                                            class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
                                                    </span>
                                                    <span class="pbmit-icon-list-text">
                                                        {{ $key_data[$i] }}
                                                    </span>
                                                </li>
                                            @endfor
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-borderless">
                                            @for ($j = $left_cols; $j < $total; $j++)
                                                <li class="list-group-item">
                                                    <span class="pbmit-icon-list-icon">
                                                        <i aria-hidden="true"
                                                            class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
                                                    </span>
                                                    <span class="pbmit-icon-list-text">
                                                        {{ $key_data[$j] }}
                                                    </span>
                                                </li>
                                            @endfor
                                        </ul>
                                    </div>
                                </div>
                            @endif
                            <!-- Image Grid -->
                            @if (!empty($service_images))
                                <div class="service-det-img">
                                    <div class="row">
                                        @foreach ($service_images->chunk(2) as $imagePair)
                                            @foreach ($imagePair as $value)
                                                <div class="col-md-6 text-center">
                                                    <div class="pbmit-animation-style1">
                                                        @php
                                                            $slider_img = !empty($value->service_s2_image_path)
                                                                ? url('/') . Storage::url($value->service_s2_image_path)
                                                                : '';
                                                        @endphp
                                                        <img src="{{ $slider_img }}" class="img-fluid preview-img"
                                                            alt="{{!empty($value->alt_text)?$value->alt_text:''}}" onclick="openPreview(this.src)">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- Modal Structure -->
                            <div id="imgPreviewModal" class="modal" tabindex="-1" onclick="closePreview()"
                                style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);z-index:1050;justify-content:center;align-items:center;">
                                <img id="modalImage" style="border-radius:5px; height: 450px">
                            </div>


                            <div>
                                {!! !empty($service_details->description_2) ? $service_details->description_2 : '' !!}
                            </div>
                            <div class="fid-style-rea">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="pbminfotech-ele-fid-style-3">
                                            <div class="pbmit-fld-contents">
                                                <div class="pbmit-circle-outer" data-digit="87" data-fill="#00aeef"
                                                    data-emptyfill="" data-before="" data-after="<span>%</span>"
                                                    data-thickness="1.5" data-size="153">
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
                                                    <h3 class="pbmit-fid-title">3D modeling</h3>
                                                    <div class="pbmit-heading-desc">Studio provides a full range of 3D
                                                        interior modeling</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="pbminfotech-ele-fid-style-3">
                                            <div class="pbmit-fld-contents">
                                                <div class="pbmit-circle-outer" data-digit="57" data-fill="#00aeef"
                                                    data-emptyfill="" data-before="" data-after="<span>%</span>"
                                                    data-thickness="1.5" data-size="153">
                                                    <div class="pbmit-circle">
                                                        <div class="pbmit-fid-inner">
                                                            <span class="pbmit-fid-before"></span>
                                                            <span class="pbmit-number-rotate numinate"
                                                                data-appear-animation="animateDigits" data-from="0"
                                                                data-to="57" data-interval="5" data-before=""
                                                                data-before-style="" data-after=""
                                                                data-after-style="">57</span>
                                                            <span class="pbmit-fid"><span>%</span></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-fid-sub">
                                                    <h3 class="pbmit-fid-title">Room Measurement</h3>
                                                    <div class="pbmit-heading-desc">Studio provides a full range of 3D
                                                        interior modeling</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="pbminfotech-ele-fid-style-3">
                                            <div class="pbmit-fld-contents">
                                                <div class="pbmit-circle-outer" data-digit="99" data-fill="#00aeef"
                                                    data-emptyfill="" data-before="" data-after="<span>%</span>"
                                                    data-thickness="1.5" data-size="153">
                                                    <div class="pbmit-circle">
                                                        <div class="pbmit-fid-inner">
                                                            <span class="pbmit-fid-before"></span>
                                                            <span class="pbmit-number-rotate numinate"
                                                                data-appear-animation="animateDigits" data-from="0"
                                                                data-to="99" data-interval="5" data-before=""
                                                                data-before-style="" data-after=""
                                                                data-after-style="">99</span>
                                                            <span class="pbmit-fid"><span>%</span></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="pbmit-fid-sub">
                                                    <h3 class="pbmit-fid-title">2d planning</h3>
                                                    <div class="pbmit-heading-desc">Studio provides a full range of 3D
                                                        interior modeling</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="pbmit-heading mb-3 animation-style2">
                                <h3 class="pbmit-title">
                                    {{ !empty($service_details->faq_heading) ? $service_details->faq_heading : '' }}
                                </h3>
                            </div>
                            <p>
                                {{ !empty($service_details->faq_description) ? $service_details->faq_description : '' }}
                            </p>
                            {{-- @if (!empty($service_faq))
									<div class="accordion" id="accordionExample1">
										@foreach ($service_faq as $key => $value)
										<div class="accordion-item active">
											<h2 class="accordion-header" id="heading1">
												<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
													<span class="pbmit-accordion-icon pbmit-accordion-icon-right">
														<span class="pbmit-accordion-icon-closed">
															<svg class="e-font-icon-svg e-fas-plus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32 14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h144v144c0 17.67 14.33 32 32 32h32c17.67 0 32-14.33 32-32V304h144c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
															</svg>
														</span>
														<span class="pbmit-accordion-icon-opened">
															<svg class="e-font-icon-svg e-fas-minus" viewbox="0 0 448 512" xmlns="http://www.w3.org/2000/svg">
																<path d="M416 208H32c-17.67 0-32 14.33-32 32v32c0 17.67 14.33 32 32 32h384c17.67 0 32-14.33 32-32v-32c0-17.67-14.33-32-32-32z"></path>
															</svg>
														</span>
													</span>
													<span class="pbmit-accordion-title">
														{{!empty($value->faq_question)?($value->faq_question):''}}
													</span>
												</button>
											</h2>
											<div id="collapse1" class="accordion-collapse collapse {{($key==0)?'show':''}}" aria-labelledby="heading1" data-bs-parent="#accordionExample1">
												<div class="accordion-body">
													<p>
														{{!empty($value->faq_answer)?($value->faq_answer):''}}
													</p>
												</div>
											</div>
										</div>
										@endforeach
									</div>
									@endif --}}
                            @if (!empty($service_faq))
                                <div class="accordion" id="accordionExample1">
                                    @foreach ($service_faq as $key => $value)
                                        @php
                                            $headingId = 'heading' . $key;
                                            $collapseId = 'collapse' . $key;
                                        @endphp
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="{{ $headingId }}">
                                                <button class="accordion-button {{ $key != 0 ? 'collapsed' : '' }}"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#{{ $collapseId }}"
                                                    aria-expanded="{{ $key == 0 ? 'true' : 'false' }}"
                                                    aria-controls="{{ $collapseId }}">
                                                    <span class="pbmit-accordion-icon pbmit-accordion-icon-right">
                                                        <span class="pbmit-accordion-icon-closed">
                                                            <!-- Plus icon -->
                                                            <svg class="e-font-icon-svg e-fas-plus"
                                                                viewBox="0 0 448 512"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M416 208H272V64c0-17.67-14.33-32-32-32h-32c-17.67 0-32
         14.33-32 32v144H32c-17.67 0-32 14.33-32 32v32c0
         17.67 14.33 32 32 32h144v144c0 17.67 14.33
         32 32 32h32c17.67 0 32-14.33
         32-32V304h144c17.67 0 32-14.33
         32-32v-32c0-17.67-14.33-32-32-32z" />
                                                            </svg>
                                                        </span>
                                                        <span class="pbmit-accordion-icon-opened">
                                                            <!-- Minus icon -->
                                                            <svg class="e-font-icon-svg e-fas-minus"
                                                                viewBox="0 0 448 512"
                                                                xmlns="http://www.w3.org/2000/svg">
                                                                <path d="M416 208H32c-17.67 0-32 14.33-32
         32v32c0 17.67 14.33 32 32 32h384c17.67 0
         32-14.33 32-32v-32c0-17.67-14.33-32-32-32z" />
                                                            </svg>
                                                        </span>
                                                    </span>
                                                    <span class="pbmit-accordion-title">
                                                        {{ $value->faq_question ?? '' }}
                                                    </span>
                                                </button>
                                            </h2>
                                            <div id="{{ $collapseId }}"
                                                class="accordion-collapse collapse {{ $key == 0 ? 'show' : '' }}"
                                                aria-labelledby="{{ $headingId }}"
                                                data-bs-parent="#accordionExample1">
                                                <div class="accordion-body">
                                                    <p>{{ $value->faq_answer ?? '' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
                <div class="col-lg-3 service-left-col sidebar">
                    <aside class="service-sidebar">
                        @if (!empty($service_list))
                            <aside class="widget post-list">
                                <h2 class="widget-title">Our Service</h2>
                                <div class="all-post-list">
                                    <ul>
                                        @foreach ($service_list as $k => $value)
                                            <li><a class="{{ $back_slug == $value->slug_url ? 'active' : '' }}"
                                                    href="{{ url('services') }}/{{ !empty($value->slug_url) ? $value->slug_url : '' }}">
                                                    {{ !empty($value->service_name) ? $value->service_name : '' }}
                                                </a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            </aside>
                        @endif
                        @php
                            $slider_img = !empty($general_setting_data->support_image_path)
                                ? url('/') . Storage::url($general_setting_data->support_image_path)
                                : '';
                        @endphp

                        @if (!empty($general_setting_data) && in_array('general-support-setting', $WebPermissionArray))
                            <aside class="widget pbmit-service-ad"
                                style="background-image: url('{{ $slider_img }}')">
                                <div class="textwidget">
                                    <div class="pbmit-service-ads">
                                        <h5 class="pbmit-ads-subheding">Stay Inspired with Us</h5>
                                        <h4 class="pbmit-ads-subtitle">
                                            {{ !empty($general_setting_data->support_heading) ? $general_setting_data->support_heading : '' }}

                                        </h4>
                                        <div class="pbmit-ads-desc">
                                            <i class="pbmit-base-icon-phone-call-1"></i>
                                            {{ !empty($general_setting_data->support_helpline_no) ? $general_setting_data->support_helpline_no : '' }}

                                        </div>
                                        <a class="pbmit-btn pbmit-btn-hover-white"
                                            href="{{ !empty($general_setting_data->support_button_url) ? $general_setting_data->support_button_url : '' }}">
                                            <span class="pbmit-button-content-wrapper">
                                                <span class="pbmit-button-text">
                                                    {{ !empty($general_setting_data->support_button_name) ? $general_setting_data->support_button_name : '' }}

                                                </span>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            </aside>
                        @endif
                    </aside>
                </div>
            </div>
        </div>
    </section>
    <!-- Service Details End -->

</div>
<!-- Page Content End -->

@include ('Front.includes.footer')
<script>
    $(".services").addClass("active")
    $(".residential").addClass("active")
</script>
<script>
    function openPreview(src) {
        const modal = document.getElementById('imgPreviewModal');
        const modalImg = document.getElementById('modalImage');
        modalImg.src = src;
        modal.style.display = 'flex';
    }

    function closePreview() {
        document.getElementById('imgPreviewModal').style.display = 'none';
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const accordions = document.querySelectorAll('#accordionExample1 .accordion-button');

        accordions.forEach(function (btn) {
            const iconClosed = btn.querySelector('.pbmit-accordion-icon-closed');
            const iconOpened = btn.querySelector('.pbmit-accordion-icon-opened');

            const updateIcons = () => {
                if (btn.classList.contains('collapsed')) {
                    iconClosed.style.display = 'inline-block';
                    iconOpened.style.display = 'none';
                } else {
                    iconClosed.style.display = 'none';
                    iconOpened.style.display = 'inline-block';
                }
            };

            // Initial update on load
            updateIcons();

            // Toggle on click
            btn.addEventListener('click', function () {
                // Allow Bootstrap to toggle first, then run our update after slight delay
                setTimeout(() => {
                    accordions.forEach(b => {
                        const icClosed = b.querySelector('.pbmit-accordion-icon-closed');
                        const icOpened = b.querySelector('.pbmit-accordion-icon-opened');
                        if (b.classList.contains('collapsed')) {
                            icClosed.style.display = 'inline-block';
                            icOpened.style.display = 'none';
                        } else {
                            icClosed.style.display = 'none';
                            icOpened.style.display = 'inline-block';
                        }
                    });
                }, 300);
            });
        });
    });
</script>

