@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'Furnish My Nest')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')
@include ("Front.includes.header")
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
    </style>
		@php 
         $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
        @endphp
		@php
            $slider_img = !empty($data->banner_image_path)?url('/') . Storage::url($data->banner_image_path):'';
        @endphp
		<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper" style="background-image: url('{{$slider_img}}')">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> 
                                    {{!empty($data->banner_heading)?($data->banner_heading):''}}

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
                                    {{!empty($data->banner_heading)?($data->banner_heading):''}}

								</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<div class="page-content">
			@if(!empty($testimonial_list) && in_array('section-1-testimonial',$WebPermissionArray))
			<!-- Testimonial Start -->
			<section class="section-xl overflow-hidden">
				<div class="container pbmit-col-stretched-yes pbmit-col-left p-0">
					<div class="row g-0">
						<div class="col-md-12 col-xl-7">
							<div class="testimonial-four-box pbmit-col-stretched-left">
								@php
									$slider_img = !empty($data->section_1_image_path)?url('/') . Storage::url($data->section_1_image_path):'';
								@endphp
								<div class="testimonial-four-bg"
									style="background-image: url('{{$slider_img}}')"
								></div>
								<div class="ihbox-style-area pbmit-iconbox-20-new">
									<div class="pbmit-ihbox-style-20">
										<div class="pbmit-ihbox-headingicon">
											<a class="pbmin-lightbox-video  d-flex" href="{{!empty($data->section_1_yt_url)?($data->section_1_yt_url):''}}" style="height: 35px">
												<div class="pbmit-ihbox-icon">
													<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
														<i class="pbmit-base-icon-play-button-1"></i>
													</div>
												</div>
												<h2 class="pbmit-element-title">Watch our video</h2>
											</a>
											<div class="pbmit-ihbox-contents"></div>
										</div>
									</div>
								</div>
								@if(!empty($testimonial_list))
								<div class="testimonial-four-spacing">
									<div class="testimonial-four-inner">
										<div class="swiper-slider" data-autoplay="true" data-loop="true" data-dots="false" data-arrows="true" data-columns="1" data-margin="30" data-effect="slide">
											<div class="swiper-wrapper">
												<!-- Slide1 -->
												@php 
													$avg_rating=0; 
													$rating_sum = 0;
													$ttl = 0;
													
												@endphp
		                                        @foreach($testimonial_list as $kt => $value)

												<article class="pbmit-testimonial-style-4 swiper-slide">
													<div class="pbminfotech-post-item">
														<div class="pbmit-box-content-wrap">
															<div class="pbminfotech-box-star-ratings">
																@php 
																	$rt = !empty($value->testimonial_rating)?$value->testimonial_rating:0;
																	$rating_sum = $rating_sum + $rt;
																	$ttl++;
																@endphp
																@if($value->testimonial_rating)
                                                        		@for($t=0;$t<$value->testimonial_rating;$t++)
																
																<i class="pbmit-base-icon-star-1 pbmit-active"></i>
																@endfor
                                                        		@endif
																
															</div>
															<div class="pbminfotech-box-desc">
																<blockquote class="pbminfotech-testimonial-text">
                                                                {{!empty($value->testimonial_description)?$value->testimonial_description:''}}
																	<p></p>
																</blockquote>
															</div>
															<div class="pbminfotech-box-author d-flex flex-column align-items-start">
																<img style="height: 50px; border-radius: 50%; width: 50px; object-fit:cover;" src="{{ !empty($value->testimonial_profile_image_path)?url('/') . Storage::url($value->testimonial_profile_image_path):URL::asset('front/images/person.png') }}" alt="{{!empty($value->alt_text_profile_image)?$value->alt_text_profile_image:''}}" class="img-fluid" alt="{{!empty($value->alt_text)?$value->alt_text:''}}">	
																<div class="pbmit-auther-content">
																	<h3 class="pbminfotech-box-title">
																		{{!empty($value->testimonial_name)?$value->testimonial_name:''}}
																	</h3>
																	<div class="pbminfotech-testimonial-detail">
                                                                		{{!empty($value->testimonial_location)?$value->testimonial_location:''}}
										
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
								@endif
							</div>
						</div>
						
						<div class="col-md-12 col-xl-5 pbmit-col-stretched-yes pbmit-col-right">
							<div class="testimonial-four-rightbox">
								<div class="pbmit-col-stretched-right"></div>
								<div class="pbmit-heading-subheading animation-style4">
									<h4 class="pbmit-subtitle">{{!empty($data->section_1_heading)?($data->section_1_heading):''}}</h4>
									<h2 class="pbmit-title">{{!empty($data->section_1_sub_heading)?($data->section_1_sub_heading):''}}</h2>
								</div>
								<div class="ihbox-style-2-area">
									<div class="pbmit-ihbox-style-2">
										<div class="pbmit-ihbox-headingicon">
											{{-- <div class="pbmit-ihbox-contents d-flex align-items-center">
												<div class="pbmit-title-wrap">
													<h2 class="pbmit-element-title">
														
													</h2>
												</div>
												<div class="pbmit-icon-wrap">
													<div class="pbmit-ihbox-svg">
														<div class="pbmit-ihbox-svg-wrapper">
															<svg xmlns="http://www.w3.org/2000/svg" width="512" height="90.51" viewbox="0 0 512 90.51">
																<path d="M89.26,29.43l-24.9-3.62L53.23,3.33c-2.2-4.44-9.48-4.44-11.68,0L30.42,25.81,5.58,29.43A6.52,6.52,0,0,0,2,40.55L20,58.11,15.74,82.88a6.51,6.51,0,0,0,9.46,6.87l22.19-11.7,22.25,11.7a6.5,6.5,0,0,0,3,.75,6.51,6.51,0,0,0,6.43-7.62L74.86,58.11l18-17.56a6.52,6.52,0,0,0-3.62-11.12Z"></path>
																<path d="M193.55,29.43l-24.9-3.62L157.52,3.33c-2.2-4.44-9.48-4.44-11.68,0L134.71,25.81l-24.84,3.62a6.52,6.52,0,0,0-3.61,11.12l18,17.56L120,82.88a6.52,6.52,0,0,0,9.47,6.87l22.19-11.7,22.25,11.7a6.5,6.5,0,0,0,3,.75,6.51,6.51,0,0,0,6.43-7.62l-4.24-24.77,18-17.56a6.52,6.52,0,0,0-3.62-11.12Z"></path>
																<path d="M297.84,29.43l-24.9-3.62L261.81,3.33c-2.2-4.44-9.48-4.44-11.68,0L239,25.81l-24.84,3.62a6.52,6.52,0,0,0-3.61,11.12l18,17.56-4.25,24.77a6.52,6.52,0,0,0,9.47,6.87L256,78.05l22.25,11.7a6.5,6.5,0,0,0,3,.75,6.51,6.51,0,0,0,6.43-7.62l-4.24-24.77,18-17.56a6.52,6.52,0,0,0-3.62-11.12Z"></path>
																<path d="M402.13,29.43l-24.9-3.62L366.1,3.33c-2.2-4.44-9.48-4.44-11.69,0L343.29,25.81l-24.84,3.62a6.52,6.52,0,0,0-3.61,11.12l18,17.56L328.6,82.88a6.52,6.52,0,0,0,9.47,6.87l22.18-11.7,22.26,11.7a6.5,6.5,0,0,0,3,.75A6.51,6.51,0,0,0,392,82.88l-4.24-24.77,18-17.56a6.52,6.52,0,0,0-3.61-11.12Z"></path>
																<path d="M511.68,33.86a6.54,6.54,0,0,0-5.26-4.43l-24.9-3.62L470.39,3.33c-2.2-4.44-9.48-4.44-11.69,0L447.58,25.81l-24.84,3.62a6.52,6.52,0,0,0-3.61,11.12l18,17.56-4.25,24.77a6.52,6.52,0,0,0,6.42,7.62,6.61,6.61,0,0,0,3.05-.75l22.19-11.7,22.26,11.7a6.46,6.46,0,0,0,6.86-.5,6.53,6.53,0,0,0,2.59-6.37L492,58.11l18-17.56A6.54,6.54,0,0,0,511.68,33.86Z"></path>
															</svg>
														</div>
													</div>
													<h4 class="pbmit-element-heading">
														{{!empty($ttl)?($ttl):0}} Rating(s)
													</h4>
												</div>
											</div> --}}
											<div class="pbmit-ihbox-contents d-flex align-items-center">
                                    <div class="pbmit-title-wrap">
                                        <h2 class="pbmit-element-title">
														@php 
														if(!empty($rating_sum)){
															$avg_rating = $rating_sum/($kt+1);
														}
														@endphp
														{{number_format($avg_rating,1)}}
										</h2>
                                    </div>
                                    <div class="pbmit-icon-wrap">
                                        <div class="pbmit-ihbox-svg">
                                            <div class="pbmit-ihbox-svg-wrapper">
                                                <div class="star-rating">
											@if(!empty($avg_rating))
											 	@php
													$fullStars = floor($avg_rating);
													$hasHalfStar = ($avg_rating - $fullStars) > 0.4;
													$totalStars = $fullStars + ($hasHalfStar ? 1 : 0);
												@endphp
												
												{{-- Full Stars --}}
												@for($i = 0; $i < $fullStars; $i++)
													<i class="fas fa-star"></i>
												@endfor

												{{-- Half Star --}}
												@if($hasHalfStar)
													<i class="fas fa-star-half-alt"></i>
												@endif

												{{-- Empty Stars --}}
												@for($i = $totalStars; $i < 5; $i++)
													<i class="far fa-star"></i>
												@endfor
											@endif
                                        </div>
                                            </div>
                                        </div>
                                        <h4 class="pbmit-element-heading text-sm-start text-center  mt-1">
                                            {{!empty($ttl)?($ttl):0}} Rating(s)
                                        </h4>
                                    </div>
                                </div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			@endif
			<!-- Testimonial End -->
			@if(!empty($testimonial_clients))
			<!-- Client Start -->
			<section class="section-xl pt-0 overflow-hidden">
				<div class="container">
					<div class="row g-4">
						@foreach($testimonial_clients as $k => $value)
						<article class="pbmit-client-style-1 pbmit-col-20">
							<div class="pbmit-border-wrapper">
								<div class="pbmit-client-wrapper pbmit-client-with-hover-img">
									<h4 class="pbmit-hide">Client 01</h4>
									<div class="pbmit-client-hover-img">
										  @php
                                                $slider_img = !empty($value->testimonial_client_image_path)?url('/') . Storage::url($value->testimonial_client_image_path):'';
                                            @endphp
										<img src="{{$slider_img}}" class="w-100" alt="{{!empty($value->alt_text)?$value->alt_text:''}}">

									</div>
									<div class="pbmit-featured-img-wrapper">
										<div class="pbmit-featured-wrapper">
											<img src="{{$slider_img}}" class="w-100" alt="{{!empty($value->alt_text)?$value->alt_text:''}}">
										</div>
									</div>
								</div>
							</div>
						</article>
						@endforeach
					</div>
				</div>
			</section>
			<!-- Client Start -->
			@endif
		</div>

		@include ("Front.includes.footer")

		<script>
			$(".testimonials").addClass("active")
		</script>
		