@section('meta-header')
@section('title', !empty($portfolio_details->meta_title) ? $portfolio_details->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($portfolio_details->meta_keyword) ? $portfolio_details->meta_keyword : '')
@section('meta_description', !empty($portfolio_details->meta_description) ? $portfolio_details->meta_description : '')

@include ("Front.includes.header")
		<style>
  .preview-img {
    cursor: zoom-in;
    transition: transform 0.2s ease;
  }

  .preview-img:hover {
    transform: scale(1.03);
  }
  .site-content {
    padding-top: 0px !important;
    padding-bottom: 30px;
}
</style>
@php 
         $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
@endphp
@php
	$slider_img = !empty($portfolio_details->banner_image_path)?url('/') . Storage::url($portfolio_details->banner_image_path):'';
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
                                {{!empty($portfolio_details->portfolio_heading)?($portfolio_details->portfolio_heading):''}}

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
									<a title="" href="{{ url('/portfolio') }}" class="home"><span>Portfolio</span></a>
								</span>
								<span class="sep">
									<i class="pbmit-base-icon-angle-right"></i>
								</span>
								<span><span class="post-root post post-post current-item"> 
                                {{!empty($portfolio_details->portfolio_heading)?($portfolio_details->portfolio_heading):''}}

								</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Contact Us Content -->
		<div class="page-content">

			<section class="site-content">
				<div class="container">
					<article class="portfolio-single">
						@if(!empty($portfolio_details) && in_array('section-1-portfolio-a',$WebPermissionArray))
						<div class="pbmit-short-description">
							<h3>
                                {{!empty($portfolio_details->overview_heading)?$portfolio_details->overview_heading:'Overview'}}

							</h3>
							<p> 

                                {!! !empty($portfolio_details->description_1)?($portfolio_details->description_1):'' !!}

							</p>
						</div>
						<div class="pbmit-single-project-details-list">
							<h3>Project info</h3>
							<div class="pbmit-portfolio-lines-wrapper">
								<ul class="pbmit-portfolio-lines-ul">
									@if(!empty($portfolio_details->architect))
									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Architect : </span>
										<span class="pbmit-portfolio-line-value">{{$portfolio_details->architect}}</span>
									</li>
									@else
									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Architect : </span>
										<span class="pbmit-portfolio-line-value">-</span>
									</li>
									@endif
									@if(!empty($portfolio_details->client))
									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Client : </span>
										<span class="pbmit-portfolio-line-value">{{$portfolio_details->client}}</span>
									</li>
									@endif
									@if(!empty($portfolio_details->terms))
									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Terms : </span>
										<span class="pbmit-portfolio-line-value">{{$portfolio_details->terms}}</span>
									</li>
									@endif
									@if(!empty($portfolio_details->project_type))
									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Project Type : </span>
										<span class="pbmit-portfolio-line-value">{{$portfolio_details->project_type}}</span>
									</li>
									@endif
									@if(!empty($portfolio_details->strategy))

									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Strategy : </span>
										<span class="pbmit-portfolio-line-value">{{$portfolio_details->strategy}}</span>
									</li>
									@endif
									@if(!empty($portfolio_details->date))

									<li class="pbmit-portfolio-line-li">
										<span class="pbmit-portfolio-line-title">Date : </span>
										<span class="pbmit-portfolio-line-value">{{date('M d, Y',strtotime($portfolio_details->date))}}</span>
									</li>
									@endif
								</ul>
							</div>
						</div>
						@php
							$slider_img = !empty($portfolio_details->portfolio_image_path)?url('/') . Storage::url($portfolio_details->portfolio_image_path):'';
						@endphp
						@if(!empty($slider_img))
						<div class="pbmit-featured-img-wrapper">
							<img src="{{$slider_img}}" class="w-100" alt="{{!empty($portfolio_details->alt_text_portfolio_image)?$portfolio_details->alt_text_portfolio_image:''}}">
						</div>
						@endif
						<div class="pbmit-entry-content">
							<p class="">
                                {!! !empty($portfolio_details->description_2)?($portfolio_details->description_2):'' !!}
							</p>
							<div class="ihbox-style-area" style="display: none;">
								<div class="row g-0">
									
									<div class="col-md-6 col-xl-3">
										<div class="pbmit-ihbox-style-14">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-icon-wrapper">
													<h2 class="pbmit-element-title">[30m2]</h2>
													<div class="pbmit-heading-desc">Bedroom</div>
												</div>
											</div>
										</div>
									</div>
									
									<div class="col-md-6 col-xl-3">
										<div class="pbmit-ihbox-style-14">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-icon-wrapper">
													<h2 class="pbmit-element-title">[22m2]</h2>
													<div class="pbmit-heading-desc">Bathroom</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-6 col-xl-3">
										<div class="pbmit-ihbox-style-14">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-icon-wrapper">
													<h2 class="pbmit-element-title">[28m2]</h2>
													<div class="pbmit-heading-desc">Workspace</div>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-6 col-xl-3">
										<div class="pbmit-ihbox-style-14">
											<div class="pbmit-ihbox-box">
												<div class="pbmit-icon-wrapper">
													<h2 class="pbmit-element-title">[15m2]</h2>
													<div class="pbmit-heading-desc">Kitchen area</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							@if(!empty($portfolio_images))
								<div class="pf-img-box">
									@foreach($portfolio_images->chunk(2) as $chunk)
										<div class="row {{ !$loop->first ? 'mt-4' : '' }}">
											@foreach($chunk as $image)
												<div class="col-md-6">
													<div class="pbmit-animation-style{{ $loop->index % 2 == 0 ? '1 me-md-3 first-img' : '2 ms-md-3' }}">
														@php
															$slider_img = !empty($image->portfolio_s2_image_path) ? url('/') . Storage::url($image->portfolio_s2_image_path) : '';
														@endphp
														@if($slider_img)
															<img src="{{ $slider_img }}" class="img-fluid preview-img" alt="{{!empty($image->alt_text) ?$image->alt_text:''}}" onclick="openPreview(this.src)">
														@endif
													</div>
												</div>
											@endforeach
										</div>
									@endforeach
								</div>
							@endif


							<!-- Modal Structure -->
							<div id="imgPreviewModal" class="modal" tabindex="-1" onclick="closePreview()" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);z-index:1050;justify-content:center;align-items:center;">
							<img id="modalImage" style="border-radius:5px; height: 450px">
							</div>
							@endif

						@if(!empty($portfolio_details) && in_array('section-3-portfolio-a',$WebPermissionArray))

							<div class="py-5">
								<div class="pbmit-heading animation-style2">
									<h2 class="pbmit-title">
                                {{!empty($portfolio_details->section_3_heading)?($portfolio_details->section_3_heading):''}}
									</h2>
								</div>
								<div>
                                {!! !empty($portfolio_details->section_3_description)?($portfolio_details->section_3_description):'' !!}
									
								</div>
								@if(!empty($portfolio_details->section_3_quote))
								<div class="ihbox-style-15-area">
									<div class="pbmit-ihbox-style-15">
										<div class="pbmit-ihbox-box d-flex">
											<div class="pbmit-ihbox-icon">
												<div class="pbmit-ihbox-icon-wrapper pbmit-icon-type-icon">
													<i class="pbmit-xinterio-icon pbmit-xinterio-icon-quote-left"></i>
												</div>
											</div>
											<div class="pbmit-ihbox-contents">
												<div class="pbmit-heading-desc">
                                				{{!empty($portfolio_details->section_3_quote)?($portfolio_details->section_3_quote):''}}

												</div>
												<h2 class="pbmit-element-title">
                                				{{!empty($portfolio_details->section_3_name)?($portfolio_details->section_3_name):''}}
													
												</h2>
											</div>
										</div>
									</div>
								</div>
								@endif
							</div>
							@php
								$slider_img = !empty($portfolio_details->section_3_video_path)?url('/') . Storage::url($portfolio_details->section_3_video_path):'';
								$slider_vid = !empty($portfolio_details->section_3_video_yt_path)?$portfolio_details->section_3_video_yt_path:'';

							@endphp
							@if(!empty($slider_img) && !empty($slider_vid))
							<div class="portfolio-video-bg animated fadeInRight animated-slow"
							style="background-image: url('{{$slider_img}}')"
							>
								<div class="play-button">
									<a class="pbmit-icon pbmin-lightbox-video" href="{{$slider_vid}}">
										<i class="fa fa-play"></i>
									</a>
								</div>
							</div>
							@endif
							@endif
						</div>
						<nav class="navigation post-navigation" aria-label="Posts">
							<div class="nav-links">
								@if(!empty($prev_url_data))
								<div class="nav-previous">
									<a href="{{url('portfolio-details')}}/{{!empty($prev_url_data->slug_url)?$prev_url_data->slug_url:''}}" rel="prev">
										<span class="pbmit-post-nav-icon">
											<i class="pbmit-base-icon-left-arrow-1"></i>
											<span class="pbmit-post-nav-head">Previous</span>
										</span>
										<span class="pbmit-post-nav-wrapper">
											<span class="pbmit-post-nav nav-title">
												{{!empty($prev_url_data->portfolio_heading)?$prev_url_data->portfolio_heading:''}}

											</span>
										</span>
									</a>
								</div>
								@endif
								@if(!empty($next_url_data))
								<div class="nav-next">
									<a href="{{url('portfolio-details')}}/{{!empty($next_url_data->slug_url)?$next_url_data->slug_url:''}}" rel="next">
										<span class="pbmit-post-nav-icon">
											<span class="pbmit-post-nav-head">Next</span>
											<i class="pbmit-base-icon-next"></i>
										</span>
										<span class="pbmit-post-nav-wrapper">
											<span class="pbmit-post-nav nav-title">
												{{!empty($next_url_data->portfolio_heading)?$next_url_data->portfolio_heading:''}}
											</span>
										</span>
									</a>
								</div>
								@endif
							</div>
						</nav>
					</article>
				</div>
			</section>



		</div>
		<!-- Contact Us Content End -->

		@include ("Front.includes.footer")

		<script>
			$(".portfolio").addClass("active")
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