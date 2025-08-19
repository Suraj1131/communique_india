@section('meta-header')
@section('title', !empty($blog_details->meta_title) ? $blog_details->meta_title : 'Blog Details')
@section('meta_keywords', !empty($blog_details->meta_keyword) ? $blog_details->meta_keyword : '')
@section('meta_description', !empty($blog_details->meta_description) ? $blog_details->meta_description : '')
 
@include ("Front.includes.header")

		<style>
			/* From Uiverse.io by elisapi */
			.social-card {
				width: fit-content;
				height: fit-content;
				background-color: transparent;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: 15px 0;
				gap: 20px;
			}

			/* for all social containers*/
			.socialContainer {
				width: 52px;
				height: 52px;
				background-color: #d2042d;
				display: flex;
				align-items: center;
				justify-content: center;
				overflow: hidden;
				transition-duration: 0.3s;
				border-radius: 30px;
			}

			/* instagram*/
			.containerOne:hover {
				background-color: #000000;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* twitter*/
			.containerTwo:hover {
				background-color: #00acee;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* linkdin*/
			.containerThree:hover {
				background-color: #0072b1;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* Whatsapp*/
			.containerFour:hover {
				background-color: #05597a;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			.socialContainer:active {
				transform: scale(0.9);
				transition-duration: 0.3s;
			}

			.socialSvg {
				width: 17px;
			}

			.socialSvg path {
				fill: rgb(255, 255, 255);
			}

			.socialContainer:hover .socialSvg {
				animation: slide-in-top 0.3s both;
			}

			@keyframes slide-in-top {
				0% {
					transform: translateY(-50px);
					opacity: 0;
				}

				100% {
					transform: translateY(0);
					opacity: 1;
				}
			}

			.share-blog {
				margin: 20px 0;
			}

			.pbmit-blog-meta-top .pbmit-meta {
    padding-left: 0px !important;
}
		</style>
		 @php 
         $WebPermissionArray = App\Helpers\Helpers\Helper::WebSectionPermissionsData();
         @endphp
		@php
            $slider_img = !empty($data->blog_banner_image_path)?url('/') . Storage::url($data->blog_banner_image_path):'';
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
									{{!empty($blog_details->heading)?($blog_details->heading):''}}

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
									<a title="" href="{{ url('/blogs') }}" class="home"><span>Blogs</span></a>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Page Content -->
		<div class="page-content">

			<!-- Blog Details -->
			<section class="site-content blog-details">
				<div class="container">
					<div class="row">
						<div class="col-lg-9 blog-right-col">
							<div class="row">
								<div class="col-md-12 px-0 px-sm-4">
									<article>
										<div class="post blog-classic">
											<div class="pbmit-featured-img-wrapper">
												<div class="pbmit-featured-wrapper">
													@php
														$slider_img = !empty($blog_details->blog_image_path)?url('/') . Storage::url($blog_details->blog_image_path):'';
													@endphp
													<img src="{{$slider_img}}" class="img-fluid" alt="{{!empty($blog_details->alt_text)?($blog_details->alt_text):''}}">
												</div>
											</div>
											<div class="pbmit-blog-classic-inner">
												<div class="pbmit-blog-meta pbmit-blog-meta-top">

													<span class="pbmit-meta pbmit-meta-date">
														<i class="pbmit-base-icon-calendar-3"></i>
														<a href="" rel="bookmark">
															<time class="entry-date published" >
									{{!empty($blog_details->date)?date('M d, Y',strtotime($blog_details->date)):''}}

															</time>
															
														</a>
													</span>
													<span class="pbmit-meta pbmit-meta-author">
														<i class="pbmit-base-icon-user-3"></i>by
														<a class="pbmit-author-link" href="#">
									{{!empty($blog_details->added_by)?($blog_details->added_by):''}}

														</a>
													</span>

												</div>
												<div class="pbmit-entry-content">
													<p class="">
									{!! !empty($blog_details->short_description)?($blog_details->short_description):'' !!}
														 
													</p>
													
													<p>
									{!! !empty($blog_details->long_description)?($blog_details->long_description):'' !!}

													</p>
												</div>
											</div>
										</div>
										<nav class="navigation post-navigation" aria-label="Posts">
											<div class="nav-links">
												@if(!empty($prev_url_data))
												<div class="nav-previous">
													<a href="{{ url('blog-details') }}/{{!empty($prev_url_data->slug_url)?($prev_url_data->slug_url):''}}" rel="prev">
														<span class="pbmit-post-nav-icon">
															<i class="pbmit-base-icon-left-arrow-1"></i>
															<span class="pbmit-post-nav-head">Previous Post</span>
														</span>
														<span class="pbmit-post-nav-wrapper">
															<span class="pbmit-post-nav nav-title">
															{{!empty($prev_url_data->heading)?$prev_url_data->heading:''}}

															</span>
														</span>
													</a>
												</div>
												@endif
												@if(!empty($next_url_data))
												<div class="nav-next">
													<a href="{{ url('blog-details') }}/{{!empty($next_url_data->slug_url)?($next_url_data->slug_url):''}}" rel="next">
														<span class="pbmit-post-nav-icon">
															<span class="pbmit-post-nav-head">Next Post</span>
															<i class="pbmit-base-icon-next"></i>
														</span>
														<span class="pbmit-post-nav-wrapper">
															<span class="pbmit-post-nav nav-title">
															{{!empty($next_url_data->heading)?$next_url_data->heading:''}}

															</span>
														</span>
													</a>
												</div>
												@endif
											</div>
										</nav>

									</article>

								</div>
							</div>
						</div>
						<div class="col-md-12 col-lg-3 blog-left-col">
							<aside class="sidebar">

							@if(!empty($recent_blogs) && count($recent_blogs))
								<aside class="widget widget-recent-post">
									<h2 class="widget-title">Recent Posts</h2>
									<ul class="recent-post-list">
										@foreach($recent_blogs as $k => $value)
										<li class="recent-post-list-li">
											<a class="recent-post-thum" href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
												@php
													$slider_img = !empty($value->blog_image_path)?url('/') . Storage::url($value->blog_image_path):'';
												@endphp
												<img src="{{$slider_img}}" class="img-fluid" alt="{{!empty($value->alt_text)?($value->alt_text):''}}">
											</a>
											<div class="pbmit-rpw-content">
												<span class="pbmit-rpw-date">
													<a href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
														{{!empty($value->date)?date('M d, Y',strtotime($value->date)):''}}

													</a>
												</span>
												<span class="pbmit-rpw-title">
													<a href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
												{{!empty($value->heading)?($value->heading):''}}

													</a>
												</span>
											</div>
										</li>
										@endforeach
									</ul>
								</aside>
							@endif
								<div class="share-blog">

									<h5 class="m-0">Share On

									@php 
										
									$share_url = request()->url();
										
									@endphp


									</h5>
									<div class="social-card">
										<a class="socialContainer containerOne" href="https://twitter.com/intent/tweet?text=Check+this+out&url={{$share_url}}" target="_blank">
											<svg viewBox="0 0 16 16" class="socialSvg instagramSvg">
												<path d="M0.102 0H4.812L9.005 5.997L14.04 0H15.545L9.58 6.82L16 16H11.29L6.911 9.738L1.504 16H0L6.337 8.917L0.102 0Z" fill="white"/>
											</svg>
										</a>

										@php 
										
										$share_url = request()->url();

										@endphp

										<a class="socialContainer containerThree" href="https://www.linkedin.com/sharing/share-offsite/?url={{$share_url}}" target="_blank">
											<svg viewBox="0 0 448 512" class="socialSvg linkdinSvg">
												<path
													d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
											</svg>
										</a>

										<a class="socialContainer containerFour" href="https://www.facebook.com/sharer/sharer.php?u={{$share_url}}" target="_blank">
											<svg viewBox="0 0 24 24" class="socialSvg whatsappSvg">
												<path d="M8.76568 23H13.3828V13.7253H17.5429L18 9.11684H13.3828V6.78947C13.3828 6.48238 13.5045 6.18787 13.7209 5.97072C13.9374 5.75357 14.231 5.63158 14.5371 5.63158H18V1H14.5371C13.0064 1 11.5385 1.60996 10.4561 2.6957C9.37374 3.78143 8.76568 5.25401 8.76568 6.78947V9.11684H6.4571L6 13.7253H8.76568V23Z" fill="white"/>
											</svg>
										</a>
									</div>
								</div>

							@if(!empty($general_setting_data) && in_array('general-support-setting',$WebPermissionArray))

								@php
									$slider_img = !empty($general_setting_data->support_image_path)?url('/') . Storage::url($general_setting_data->support_image_path):'';
								@endphp
								<aside class="widget pbmit-service-ad"
									style="background-image: url('{{$slider_img}}')"
								>
									<div class="textwidget">
										<div class="pbmit-service-ads">
											<h5 class="pbmit-ads-subheding">Stay Inspired with Us</h5>
											<h4 class="pbmit-ads-subtitle">
												{{!empty($general_setting_data->support_heading)?($general_setting_data->support_heading):''}}

											</h4>
											<div class="pbmit-ads-desc">
												<i class="pbmit-base-icon-phone-call-1"></i>
												{{!empty($general_setting_data->support_helpline_no)?($general_setting_data->support_helpline_no):''}}

											</div>
											<a class="pbmit-btn pbmit-btn-hover-white" href="{{!empty($general_setting_data->support_button_url)?($general_setting_data->support_button_url):''}}">
												<span class="pbmit-button-content-wrapper">
													<span class="pbmit-button-text">
												{{!empty($general_setting_data->support_button_name)?($general_setting_data->support_button_name):''}}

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
			<!-- Blog Details End -->

		</div>
		<!-- Page Content End -->

		@include ("Front.includes.footer")
		<script>
			$(".blogs").addClass("active")
		</script>