@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

@include ("Front.includes.header")

<style>
    .page-content {
        font-family: 'Poppins', sans-serif;
        width: 90%;
        margin: 0 auto;
    }

    .sticky-col {
        position: sticky;
        top: 100px;
        height: fit-content;
    }

    .left-title {
        font-family: 'Poppins', sans-serif;
        font-size: 64px;
        font-weight: 600;
		line-height: 60px;
    }

    .left-subtitle {
        font-size: 20px;
        margin-top: 10px;
    }

    .right-content p {
        font-size: 16px;
        line-height: 1.7;
        margin-bottom: 20px;
    }
</style>

<!-- Title Bar -->
@php
$slider_img = !empty($data->banner_image)?url('/') . Storage::url($data->banner_image):'';
@endphp
<div class="pbmit-title-bar-wrapper" style="background-image: url('{{$slider_img}}')">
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

<!-- <div class="page-content">

	<div class="terms_main_div">


		{!! !empty($data->description)?$data->description:'' !!}


	</div>

</div> -->

<div class="page-content">
    <section class="section-xl ">
        <div class="container-fluid py-5">
            <div class="row shadow p-3 rounded-5">

                <!-- Left Sticky Column -->
                <div class="col-md-3  sticky-col">
                    <h2 class="left-title mt-5">Privacy Policy</h2>
                    <!-- <p class="left-subtitle">We all are different. We just<br>look in the same direction.</p> -->
                </div>

                <!-- Right Scrollable Column -->
                <div class="col-md-9 pt-5 right-content">
					{!! !empty($data->description)?$data->description:'' !!}
                </div>

            </div>
        </div>
</div>

@include ("Front.includes.footer")