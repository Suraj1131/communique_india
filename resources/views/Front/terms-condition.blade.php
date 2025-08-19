		@section('meta-header')
@section('title', !empty($service_details->meta_title) ? $service_details->meta_title : 'Furnish My Nest')
@section('meta_keywords', !empty($service_details->meta_keyword) ? $service_details->meta_keyword : '')
@section('meta_description', !empty($service_details->meta_description) ? $service_details->meta_description : '')

		@include ("Front.includes.header")

		<!-- Title Bar -->
     @php
      $slider_img = !empty($data->banner_image)?url('/') . Storage::url($data->banner_image):'';
    @endphp
		<div class="pbmit-title-bar-wrapper"
    style="background-image: url('{{$slider_img}}')"
    >
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> Terms and Conditions</h1>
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
								<span><span class="post-root post post-post current-item"> Terms and Conditions</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<div class="page-content">

			<div class="terms_main_div">
    
    {!! !empty($data->description)?$data->description:'' !!}

      </div> 

		</div>

		@include ("Front.includes.footer")

		{{-- <script>
			$(".blogs").addClass("active")
		</script> --}}