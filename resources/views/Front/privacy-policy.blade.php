@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'Furnish My Nest')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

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
								<h1 class="pbmit-tbar-title"> Privacy Policy</h1>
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
								<span><span class="post-root post post-post current-item"> Privacy Policy</span></span>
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