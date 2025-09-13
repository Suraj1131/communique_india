@section('meta-header')
@section('title', !empty($career_data->meta_title) ? $career_data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($career_data->meta_keyword) ? $career_data->meta_keyword : '')
@section('meta_description', !empty($career_data->meta_description) ? $career_data->meta_description : '')
 
		@include ("Front.includes.header")

		<style>
			.pbmit-ihbox-style-7 .pbmit-content-wrapper {
				min-height: 135px;
			}

			.team-single .pbmit-entry-content .list-group {
				flex-direction: column;
			}
			.pbmit-btn-outline:hover {
    background-color: #fff;
}
.pbmit-heading, .pbmit-heading-subheading, .pbmit-heading-subheading-style-1 {
    margin-bottom: 0px !important;
}
.team-single .comment-respond {
    padding: 20px 30px !important;
}
/* .pin-spacer {
	height: 1800px !important;
} */
		</style>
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
									{{!empty($career_data->job_title)?($career_data->job_title):''}}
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
									<a title="" href="{{ url('/careers') }}" class="career"><span>Careers</span></a>
								</span>
								<span class="sep">
									<i class="pbmit-base-icon-angle-right"></i>
								</span>
								<span><span class="post-root post post-post current-item"> 
									{{!empty($career_data->job_title)?($career_data->job_title):''}}
								</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<section class="team-single">
			<div class="container">
				<div class="pbmit-team-single-info">
					<div class="row">
						<div class="col-md-12 col-xl-7 px-0 px-sm-4">
							<div class="pbmit-entry-content">
								<div class="pbmit-heading animation-style2">
									<h3 class="pbmit-title">
										{{!empty($career_data->job_title)?($career_data->job_title):''}}
									</h3>
								</div>


								<div>
									<p class="mb-1"><strong class="fw-bold">Experience:</strong> 
									{{!empty($career_data->experience)?($career_data->experience):''}}
								</p>
									<p class="mb-3"><strong class="fw-bold">Job Type:</strong> 
									{{!empty($career_data->job_type)?($career_data->job_type):''}}
								</p>
								</div>



								<div class="">
									{!! !empty($career_data->long_description)?($career_data->long_description):'' !!}
								</div>
								@if(!empty($career_data->key_responsibilities))
								<div class="text-editor-box">
									<h5 class="pbmit-title">Key Responsibilities</h5>
									{!! $career_data->key_responsibilities !!}

								</div>
								@endif
								@if(!empty($career_data->requirements))
								<div class="text-editor-box">
									<h5 class="pbmit-title">Requirements</h5>
									{!! $career_data->requirements !!}
									
								</div>
								@endif
								@if(!empty($career_data->perks_benefits))
								<div class="text-editor-box">
									<h5 class="pbmit-title">Perks & Benefits</h5>
									{!! $career_data->perks_benefits !!}
								</div>
								@endif
								<div class="text-editor-box">
									<h5 class="pbmit-title">How to Apply</h5>
									<p>
										If you are passionate about design and want to make an impact, we’d love to hear from you. Please send your resume and portfolio to
										<a href="mailto:careers@yourcompany.com">careers@furnishmynest.com</a>. Make sure to include “Interior Designer Application” in the subject line.
									</p>
								</div>
							</div>

						</div>
						<div class="col-md-12 col-xl-5 px-0 px-sm-4">
							<div class="pbmit-sticky-col">
								<div class="comment-respond">
									<div class="pbmit-heading animation-style2">
										<h3 class="pbmit-title mb-3">Apply Now</h3>
									</div>
									<div class="comment-form">
										<form name="career-form" id="career-form" method="post" action="{{url('career-apply-action')}}" enctype="multipart/form-data" >
											@csrf
											<input type="hidden" name="job_id" value="{{!empty($career_data->id)?Crypt::encrypt($career_data->id):''}}" >
											<div class="row">
												<div class="col-md-6">
													<input style="margin-top: 15px; margin-bottom:0px" type="text" placeholder="Your Name *" class="form-control" name="name" onkeypress="return /[A-Z a-z]/i.test(event.key)">
												</div>
												<div class="col-md-6">
													<input style="margin-top: 15px; margin-bottom:0px" class="form-control" placeholder="Your Email *" name="email" type="email">
												</div>
												<div class="col-md-12">
													<input style="margin-top: 15px; margin-bottom:0px" class="form-control" placeholder="Your Mobile *" name="mobile" type="text" onkeypress="return /[0-9]/i.test(event.key)">
												</div>
												

												<div class="col-md-12">
													<textarea style="margin-top: 15px; margin-bottom:0px" class="form-control" id="comment" placeholder="Message *" name="message" cols="45" rows="8"></textarea>
												</div>

												<div class="col-md-12">
													<div class="input-group d-flex flex-column">
														<input style="margin-top: 15px; margin-bottom:0px" type="file" class="form-control w-100 align-content-center" id="inputGroupFile02" name="resume" accept=".doc,.docx,.pdf">
													</div>
												</div>

												<div class="row">
													<div class="col-md-7">
														<div class="d-flex flex-wrap align-items-center">
														<canvas id="captcha" width="200" height="80"></canvas>
														<button type="button" class="btn btn-secondary" id="refresh-captcha">
															<i class="fa fa-refresh"></i>
														</button>
														</div>

														<div class="mb-3 ">
														<input style="margin-top: 15px; margin-bottom:0px" type="text" placeholder="Enter Captcha *" class="form-control" id="captcha-input" required>
														</div>
												</div>
												</div>

												<div class="col-md-12">
													<button class="pbmit-btn pbmit-btn-outline" type="submit" name="btn-submit" id="btn-submit">
														<span class="pbmit-button-content-wrapper">
															<span class="pbmit-button-text">Submit</span>
														</span>
													</button>
												</div>
											</div>
										</form>
									</div>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>
		</section>

		@include ("Front.includes.footer")

		<script>
			$(".careers").addClass("active")
		</script>
		<script>
	// 		// Refresh CAPTCHA
    // $("#refresh").click(function() {
    //     let newCaptcha = Math.random().toString(36).substring(2, 8);
    //     $("#captcha").text(newCaptcha);
    // });
	$(document).ready(function () {
      // Generate captcha on page load
      generateCaptcha();
      // Handle captcha refresh button click
      $("#refresh-captcha").click(function () {
        generateCaptcha();
        $("#captcha-input").val("");
      });
      // Handle form submit
    //   $("#captcha-form").submit(function (event) {
    //     event.preventDefault();

        // Validate captcha
        // var captchaInput = $("#captcha-input").val();
        // var captchaCode = sessionStorage.getItem("captchaCode");
        // if (captchaInput != captchaCode) {
        //   alert("Invalid captcha code. Please try again.");
        //   generateCaptcha();
        //   $("#captcha-input").val("");
        //   return;
        // }
        // Form validation successful, submit form
        // alert("Form submitted successfully.");
        // $("#captcha-form").trigger("reset");
        // generateCaptcha();
     // });

      // Define the function generateCaptcha()
      function generateCaptcha() {
        // Get the canvas element with ID captcha and create an instance of its canvas rendering context
        var a = $("#captcha")[0],
            b = a.getContext("2d");
          // Clear the canvas
          b.clearRect(0, 0, a.width, a.height);
          // Define the string of characters that can be included in the captcha
          var f = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789",
              e = "",
              g = -45,
              h = 45,
              i = h - g,
              j = 20,
              k = 30,
              l = k - j;
          // Generate each character of the captcha
          for (var m = 0; m < 6; m++) {
            // Select random letter from the pool to be part of the captcha
            var n = f.charAt(Math.floor(Math.random() * f.length));
            e += n;
            
            // Set up the text formatting
            b.font = j + Math.random() * l + "px Arial";
            b.textAlign = "center";
            b.textBaseline = "middle";
            
            // Set the color of the text
            b.fillStyle = "rgb(" + Math.floor(Math.random() * 256) + "," + Math.floor(Math.random() * 256) + "," + Math.floor(Math.random() * 256) + ")";
        
            // Add the character to the canvas
            var o = g + Math.random() * i;
            b.translate(20 + m * 30, a.height / 2);
            b.rotate(o * Math.PI / 180);
            b.fillText(n, 0, 0);
            b.rotate(-1 * o * Math.PI / 180);
            b.translate(-(20 + m * 30), -1 * a.height / 2);
          }
          // Set the captcha code in session storage
          sessionStorage.setItem("captchaCode", e);
      }


	  $.validator.addMethod("fileExtension", function (value, element, param) {
			if (value) {
				var extension = value.split('.').pop().toLowerCase();
				return $.inArray(extension, param) !== -1;
			}
			return false;
		}, "Invalid file type. Allowed: {0},{1},{2}");

		$.validator.addMethod("fileSize", function (value, element, param) {
			if (element.files.length > 0) {
				return element.files[0].size <= param * 1024 * 1024; // param in MB
			}
			return true; // Let required rule handle empty case
		}, "File size must be less than {0} MB");

		$.validator.addMethod("isEmail", function (value, element) {
			return this.optional(element) || /^[\w\.\-]+@([\w\-]+\.)+[\w\-]{2,4}$/.test(value);
		}, "Please enter a valid email address");

		$("#career-form").validate({
			rules: {
				name: {
					required: true,
					minlength: 2
				},
				email: {
					required: true,
					isEmail: true
				},
				mobile: {
					required: true,
					digits: true,
					minlength: 10,
					maxlength: 15
				},
				message: {
					required: true,
					minlength: 10
				},
				resume: {
					required: true,
					fileExtension: ["pdf", "doc", "docx"],
					fileSize: 2
				},
				captcha: {
					required: true
				}
			},
			messages: {
				name: {
					required: "Please enter your name",
					minlength: "Your name must consist of at least 2 characters"
				},
				email: {
					required: "Please enter your email",
					email: "Please enter a valid email address"
				},
				mobile: {
					required: "Please enter your mobile number",
					digits: "Please enter only digits",
					minlength: "Mobile number must be at least 10 digits",
					maxlength: "Mobile number can't be more than 15 digits"
				},
				message: {
					required: "Please enter a message",
					minlength: "Message must be at least 10 characters long"
				},
				resume: {
					required: "Please upload your resume",
					fileExtension: "Only PDF, DOC, and DOCX files are allowed"
				},
				captcha: {
					required: "Please enter the captcha"
				}
			},
			errorElement: 'div',
			errorClass: 'invalid-feedback',
			highlight: function (element) {
				$(element).addClass('is-invalid');
			},
			unhighlight: function (element) {
				$(element).removeClass('is-invalid');
			},
			submitHandler: function (form) {
				var captchaInput = $("#captcha-input").val();
				var captchaCode = sessionStorage.getItem("captchaCode");
				if (captchaInput != captchaCode) {
			
				toastr.error("Invalid captcha code. Please try again");
					generateCaptcha();
					$("#captcha-input").val("");
					return false;
				}
				$('#btn-submit').html('Please Wait.....').attr('disabled',true);
				form.submit(); // Default form submission (no AJAX)
			}
		});
    });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const submitBtn = document.getElementById('btn-submit');
    const form = document.getElementById('career-form');

    submitBtn.addEventListener('click', function (e) {
      // Add or ensure .pin-spacer exists before form submission
      let spacer = document.querySelector('.pin-spacer');
      if (!spacer) {
        spacer = document.createElement('div');
        spacer.className = 'pin-spacer';
        document.body.appendChild(spacer);
      } else {
        spacer.classList.add('pin-spacer');
      }

      // Set height with !important using inline style
      spacer.style.setProperty('height', '1800px', 'important');

      // Allow form submission to proceed naturally
      // Do not use preventDefault here
    });
  });
</script>
