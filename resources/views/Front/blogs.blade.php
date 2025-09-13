@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')
 
@include ("Front.includes.header")
		<style>
			.pbmit-ele-blog:hover .pbmit-post-title a {
				color: #00aeef;
			}
		</style>
		<!-- Title Bar -->
		 @php
            $slider_img = !empty($data->blog_banner_image_path)?url('/') . Storage::url($data->blog_banner_image_path):'';
        @endphp
		<div class="pbmit-title-bar-wrapper"
			style="background-image: url('{{$slider_img}}')"
		>
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> {{!empty($data->blog_banner_heading)?($data->blog_banner_heading):''}}</h1>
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
												{{!empty($data->blog_banner_heading)?($data->blog_banner_heading):''}}
									
								</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<div class="page-content">

			<!-- Blog Grid Col 3 -->
			<section class="section-md">
				<div class="container">
					<div class="row pbmit-element-posts-wrapper">
						@if(!empty($blog_data))
						@foreach($blog_data as $k => $value)
						<article class="pbmit-ele-blog pbmit-blog-style-1 col-md-4">
							<div class="post-item">
								<div class="pbminfotech-box-content">
									<div class="pbmit-featured-container">
										<div class="pbmit-featured-img-wrapper">
											<div class="pbmit-featured-wrapper">
												@php
													$slider_img = !empty($value->blog_image_path)?url('/') . Storage::url($value->blog_image_path):'';
												@endphp
												<img src="{{$slider_img}}" class="img-fluid" alt="{{!empty($value->alt_text)?($value->alt_text):''}}">
											</div>
										</div>
										<a class="pbmit-blog-btn" href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}" title="How To Choose The Right  Furniture Of Your Home">
											<span class="pbmit-button-icon">
												<i class="pbmit-base-icon-pbmit-up-arrow"></i>
											</span>
										</a>
										<a class="pbmit-link" href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}"></a>
									</div>
									<div class="pbmit-content-wrapper">
										<div class="pbmit-date-wraper d-flex flex-wrap align-items-center">
											<div class="pbmit-meta-date-wrapper pbmit-meta-line">
												<div class="pbmit-meta-date">
													<span class="pbmit-post-date">
														<i class="pbmit-base-icon-calendar-3"></i>
														{{!empty($value->date)?date('M d, Y',strtotime($value->date)):''}}

													</span>
												</div>
											</div>
											<div class="pbmit-meta-author pbmit-meta-line">
												<span class="pbmit-post-author">
													<i class="pbmit-base-icon-user-3"></i><span>By</span>
												{{!empty($value->added_by)?($value->added_by):''}}

												</span>
											</div>
										</div>
										<h3 class="pbmit-post-title">
											<a href="{{ url('blog-details') }}/{{!empty($value->slug_url)?($value->slug_url):''}}">
												{{!empty($value->heading)?($value->heading):''}}

											</a>
										</h3>
										<div class="pbminfotech-box-desc">
												{!! !empty($value->short_description)?substr($value->short_description,0,130):'' !!}
												{{strlen($value->short_description>130)?'...':''}}
										</div>
									</div>
								</div>
							</div>
						</article>
						@endforeach
						@endif
					</div>
					<div class="pagination" style=" display: flex;justify-content: center;">
					<ul class="wg-pagination justify-content-center">
                    {{ $blog_data->links() }}
                    </ul>
					</div>
				</div>
			</section>
			<!-- Blog Grid Col 3 End -->

		</div>

		@include ("Front.includes.footer")

		<script>
			$(".blogs").addClass("active")
		</script>