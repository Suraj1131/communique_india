@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')
 
		@include ("Front.includes.header")

		<style>
			.pbmit-ihbox-style-7 .pbmit-content-wrapper {
				min-height: 135px;
			}
			.about-five-left-box .ihbox-style-area {
				right: -160px;
			}
			.pbmit-miconheading-style-7:hover .pbmit-element-title,
.pbmit-miconheading-style-7:hover i {
  color: #00aeef;
}

		</style>
		 @php 
         $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
         @endphp
		@php
            $slider_img = !empty($data->banner_image_path)?url('/') . Storage::url($data->banner_image_path):'';
        @endphp
		<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper"
			style="background-image: url('{{$slider_img}}')"
		>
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

			<!-- About Start -->
			@php
				$slider_img = !empty($data->section_1_image_path)?url('/') . Storage::url($data->section_1_image_path):'';
			@endphp
			@if(!empty($data) && in_array('section-1-career',$WebPermissionArray))
			<section class="about-five-bg section-xl">
				<div class="container">
					<div class="row g-0">
						<div class="col-md-12 col-xl-6">
							<div class="about-five-left-box"
								style="background-image: url('{{$slider_img}}')"
							>
								<div class="ihbox-style-area">
									<div class="pbmit-ihbox-style-20">
										<div class="pbmit-ihbox-headingicon">
											<a class="d-flex align-items-center" href="">
												
												<h2 class="pbmit-element-title">Build Your Future With Us</h2>
											</a>
											<div class="pbmit-ihbox-contents"></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-12 col-xl-6">
							
							<div class="about-five-rightbox"
							>
								<div class="pbmit-heading-subheading animation-style2 mt-2">
									<h4 class="pbmit-subtitle">
										{{!empty($data->section_1_heading)?($data->section_1_heading):''}}
									</h4>
									<h2 class="pbmit-title">
										{{!empty($data->section_1_sub_heading)?($data->section_1_sub_heading):''}}
									</h2>
								</div>
								<div class="about-five-content">
									<p>
										{!! !empty($data->section_1_description)?($data->section_1_description):'' !!}
									</p>
								</div>
							</div>
						</div>

					</div>
				</div>
			</section>
			<!-- About End -->
			@endif
			<div class="container">
				@if(!empty($career_data) && count($career_data))
				@if(!empty($data->section_2_heading) || !empty($data->section_2_sub_heading))
				<div class="pbmit-heading-subheading animation-style2">
					<h4 class="pbmit-subtitle">
						{{!empty($data->section_2_heading)?($data->section_2_heading):''}}
					</h4>
					<h2 class="pbmit-title">
						{{!empty($data->section_2_sub_heading)?($data->section_2_sub_heading):''}}
					</h2>

				</div>
				@endif
				@endif
				<!-- Ihbox -->
				@if(!empty($career_data))
				<section class="my-0 my-sm-5">
					<div class="container-fluid p-0">

						<div class="row">
							<!-- Opening 1 -->
						@if(!empty($career_data))
							@foreach($career_data as $k => $value)
							<div class="col-lg-3 col-md-6  mb-3">
								<article class="pbmit-miconheading-style-7 swiper-slide">
									<div class="pbmit-ihbox-style-7">
										<a class="pbmit-button-inner" href="{{ url('career-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
										<div class="pbmit-ihbox-box">
											<div class="pbmit-icon-wrapper d-flex align-items-center">
												<div class="pbmit-title-wrap">
													<h2 class="pbmit-element-title">
														{{!empty($value->job_title)?($value->job_title):''}}
													</h2>
												</div>
											</div>
											

											<div class="pbmit-content-wrapper">
												
												<div class="pbmit-heading-desc">
													{!! !empty($value->short_description)?($value->short_description):'' !!}
												</div>
												<div style="font-size: 14px" class="d-flex justify-content-between">
												<p class="fw-bold"><i class="fas fa-calendar-alt me-2"></i>
													{{!empty($value->experience)?($value->experience):''}}
												</p>
												<p  class="fw-bold"><i class="fas fa-clock me-2"></i>
												{{!empty($value->job_type)?($value->job_type):''}}
												</p>
												</div>
											</div>
										</div>
										</a>
										<div class="pbmit-ihbox-btn">
											<a class="pbmit-button-inner" href="{{ url('career-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
												<span class="pbmit-button-wrapper">
													<span class="pbmit-button-text">Apply Now</span>
												</span>
											</a>
										</div>
									</div>
								</article>
							</div>
							@endforeach
						@endif

						</div>


					</div>
				</section>
				@endif
				<!-- Ihbox end -->
			</div>



		</div>

		@include ("Front.includes.footer")

		<script>
			$(".careers").addClass("active")
		</script>