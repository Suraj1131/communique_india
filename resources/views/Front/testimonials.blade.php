@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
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
.page-content{
	font-family: 'Poppins', sans-serif;
	width: 90%;
	margin: 0 auto;
}
		.sticky-col {
      position: sticky;
      top: 100px; /* adjust based on header height */
      height: fit-content;
    }
    .left-title {
      font-family: 'Poppins', sans-serif;
      font-size: 64px;
      font-weight: 600;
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
			<section class="section-xl ">
		<div class="container-fluid py-5">
	<div class="row">

		<!-- Left Sticky Column -->
		<div class="col-md-3 sticky-col">
			<h2 class="left-title">Diversity</h2>
			<p class="left-subtitle">We all are different. We just<br>look in the same direction.</p>
		</div>

		<!-- Right Scrollable Column -->
		<div class="col-md-9 right-content">
			<p>
				At Communique, respect for a diverse group of individuals is built into the core
				organizational ethos. Our approach to hiring and nurturing our people is built
				around competencies, which we believe are independent of categorizations
				across gender, religion, ethnicity, caste, physical ability or sexual orientation.
			</p>
			<p>
				However, we also understand the biases faced by some groups over past
				decades and thus, we consciously work towards empowering such groups,
				especially the women in our team. We are co-founded by a woman, and some
				of our top performers and leading team members are also women. We remain
				consciously aware and open to offering opportunities to a variety of people,
				including members of the LGBTQ community and the differently abled.
			</p>
			<p>
				Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ac erat
				in purus malesuada luctus. Sed nec lectus ut orci laoreet blandit. Integer
				posuere, velit at commodo congue, massa odio aliquet nunc, sit amet egestas
				lectus dolor nec lectus. Donec laoreet varius tincidunt.
			</p>
			<p>
				More and more filler text here to make the right column scrollable. Add as
				much content as you need to see the sticky effect in action.
			</p>
			<p>
				At Communique, respect for a diverse group of individuals is built into the core
				organizational ethos. Our approach to hiring and nurturing our people is built
				around competencies, which we believe are independent of categorizations
				across gender, religion, ethnicity, caste, physical ability or sexual orientation.
			</p>
			<p>
				However, we also understand the biases faced by some groups over past
				decades and thus, we consciously work towards empowering such groups,
				especially the women in our team. We are co-founded by a woman, and some
				of our top performers and leading team members are also women. We remain
				consciously aware and open to offering opportunities to a variety of people,
				including members of the LGBTQ community and the differently abled.
			</p>
			<p>
				Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum ac erat
				in purus malesuada luctus. Sed nec lectus ut orci laoreet blandit. Integer
				posuere, velit at commodo congue, massa odio aliquet nunc, sit amet egestas
				lectus dolor nec lectus. Donec laoreet varius tincidunt.
			</p>
			<p>
				More and more filler text here to make the right column scrollable. Add as
				much content as you need to see the sticky effect in action.
			</p>
			

		</div>

	</div>
</div>
</div>
</div>

		@include ("Front.includes.footer")

		<script>
			$(".testimonials").addClass("active")
		</script>
		