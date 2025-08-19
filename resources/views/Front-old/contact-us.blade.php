		@include ("Front.includes.header")

		<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> Contact Us</h1>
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
								<span><span class="post-root post post-post current-item"> Contact Us</span></span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Contact Us Content -->
		<div class="page-content">

		

			<!-- Contact Form -->
			<section class="pbmit-sticky-section">
				<div class="container">
					<div class="contact-us-bg">
						<div class="row">
							<div class="col-md-12 col-xl-5">
								<div class="pbmit-sticky-col">
									<div class="contact-us-left-area">
										<div class="pbmit-heading-subheading animation-style2">
											<h4 class="pbmit-subtitle">Contact Us</h4>
											<h2 class="pbmit-title">Happy to Answer All Your Questions</h2>
											<div class="pbmit-heading-desc">
												Consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labo et dolo cupidatat non proident, sunt in culpa qui officia deserunt anim id est laborum.
											</div>
											<ul class="pbmit-single-team-info pbmit-service-ads">
												<div class="pbmit-ads-desc ">
													<a href="callto:+123 12345678901" class="text-dark"><i class="pbmit-base-icon-phone-call-1"></i>+(123) 1234-567-8901</a>
												</div>
												<div class="pbmit-ads-desc ">
													<a href="mailto:sales@furnishmynest.com" class="text-dark"> <i class="pbmit-base-icon-email"></i>sales@furnishmynest.com</a>
												</div>
												<div class="pbmit-ads-desc text-dark">
													<i class="pbmit-base-icon-pin"></i>Chicago HQ Estica cop, Macomb,MI 48042
												</div>
												<div class="pbmit-ads-desc text-dark">
													<i class="pbmit-base-icon-time"></i>Mon-Fri 9:00 AM-6:00 PM, Sun Closed.
												</div>
											</ul>
										</div>
									</div>
								</div>
							</div>
							<div class="col-md-12 col-xl-7">
								<div class="contact-form-area">
									<div class="pbmit-heading animation-style2">
										<h2 class="pbmit-title">Send a Message</h2>
									</div>
									<form class="contact-form" method="post" id="contact-form" action="send-dummy.php">
										<div class="row">
											
											<div class="col-md-6">
												<input type="text" class="form-control" placeholder="Your Name *" name="name" required="">
											</div>
											<div class="col-md-6">
												<input type="email" class="form-control" placeholder="Your Email *" name="email" required="">
											</div>
											<div class="col-md-6">
												<input type="tel" class="form-control" placeholder="Your Phone *" name="phone" required="">
											</div>
											<div class="col-md-6">
												<input type="text" class="form-control" placeholder="Subject" name="subject" required="">
											</div>
											<div class="col-md-12">
												<textarea name="message" cols="40" rows="10" class="form-control" placeholder="Message" required=""></textarea>
											</div>

											{{-- <div class="form-group " bis_skin_checked="1">
          <div class="my-4" bis_skin_checked="1">
            <div class="d-flex gap-2 align-items-center justify-content-between m-0 " bis_skin_checked="1">
              <div class="d-flex justify-content-between w-50" bis_skin_checked="1">
                <div class="captchCs w-50">
                  <span id="captcha" class="prevent-select form-control d-flex align-items-center" style="user-select: none">w8ige82</span>
                </div>
                  <div id="buttons" class="me-5" bis_skin_checked="1">
                    <button id="refresh" class="refreshBtn mt-2" style=" background:white !important;" type="button">
                      <i class="fa fa-refresh" style="color: dark"></i>
                    </button>
                  </div>
              </div>
              <div class="p-0 w-50" bis_skin_checked="1">
				<input id="textBox" type="text" class="form-control" placeholder="Please Enter Captcha*" name="captcha" required="">
              </div>
            </div>
            <span id="output"></span>
          </div>
        </div> --}}
  <div class="row">
    <div class="col-md-6">
        <div class="mb-3 d-flex align-items-center">
          <canvas id="captcha" width="200" height="80"></canvas>
          <button type="button" class="btn btn-secondary" id="refresh-captcha">
            <i class="fa fa-refresh"></i>
          </button>
        </div>

        <div class="mb-3 d-flex align-items-center">
          <input type="text" placeholder="Enter Captcha *" class="form-control" id="captcha-input" required>
        </div>
  </div>
</div>
											
											<div class="col-md-12">
												<button class="pbmit-btn pbmit-btn-outline">
													<i class="form-btn-loader fa fa-circle-o-notch fa-spin fa-fw margin-bottom d-none"></i>
													<span class="pbmit-button-content-wrapper">
														<span class="pbmit-button-text">Submit Now</span>
													</span>
												</button>
											</div>
											<div class="col-md-12 col-lg-12 message-status"></div>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Contact Form -->

		

			

		</div>
		<!-- Contact Us Content End -->
		<!-- Iframe -->

					<div class="iframe-area">
						<iframe src="https://maps.google.com/maps?q=London%20Eye%2C%20London%2C%20United%20Kingdom&t=m&z=10&output=embed&iwloc=near" title="London Eye, London, United Kingdom" aria-label="London Eye, London, United Kingdom"></iframe>
					</div>

			<!-- Iframe End-->

		@include ("Front.includes.footer")

		<script>
			$(".contact").addClass("active")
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
      $("#captcha-form").submit(function (event) {
        event.preventDefault();

        // Validate captcha
        var captchaInput = $("#captcha-input").val();
        var captchaCode = sessionStorage.getItem("captchaCode");
        if (captchaInput != captchaCode) {
          alert("Invalid captcha code. Please try again.");
          generateCaptcha();
          $("#captcha-input").val("");
          return;
        }
        // Form validation successful, submit form
        alert("Form submitted successfully.");
        $("#captcha-form").trigger("reset");
        generateCaptcha();
      });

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
    })
		</script>