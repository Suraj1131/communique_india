@section('meta-header')
@section('title', !empty($data->meta_title) ? $data->meta_title : 'COMMUNIQUE INDIA')
@section('meta_keywords', !empty($data->meta_keyword) ? $data->meta_keyword : '')
@section('meta_description', !empty($data->meta_description) ? $data->meta_description : '')

@include ('Front.includes.header')
<style>
    .pbmit-btn-outline:hover {
        background-color: #fff;
    }
</style>
@php
    $slider_img = !empty($data->banner_image_path) ? url('/') . Storage::url($data->banner_image_path) : '';
@endphp
<!-- Title Bar -->
<div class="pbmit-title-bar-wrapper" style="background-image: url('{{ $slider_img }}')">
    <div class="container">
        <div class="pbmit-title-bar-content">
            <div class="pbmit-title-bar-content-inner">
                <div class="pbmit-tbar">
                    <div class="pbmit-tbar-inner container">
                        <h1 class="pbmit-tbar-title">
                            {{ !empty($data->banner_heading) ? $data->banner_heading : '' }}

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
                                {{ !empty($data->banner_heading) ? $data->banner_heading : '' }}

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



    <!-- Contact Form -->
    <section class="pbmit-sticky-section">
        <div class="container">
            <div class="contact-us-bg">
                <div class="row">
                    <div class="col-md-12 col-xl-5">
                        <div class="pbmit-sticky-col">
                            <div class="contact-us-left-area">
                                <div class="pbmit-heading-subheading animation-style2">
                                    <h4 class="pbmit-subtitle">
                                        {{ !empty($data->contact_heading) ? $data->contact_heading : '' }}</h4>
                                    <h2 class="pbmit-title">
                                        {{ !empty($data->contact_sub_heading) ? $data->contact_sub_heading : '' }}</h2>
                                    <div class="pbmit-heading-desc">
                                        {{ !empty($data->contact_description) ? $data->contact_description : '' }}
                                    </div>
                                    <ul class="pbmit-single-team-info pbmit-service-ads">
                                        @if (!empty($data->mobile))
                                            <div class="pbmit-ads-desc ">
                                                <a href="callto:{{ !empty($data->mobile) ? $data->mobile : '' }}"
                                                    class="text-dark"><i class="pbmit-base-icon-phone-call-1"></i>
                                                    {{ !empty($data->mobile) ? $data->mobile : '' }}
                                                </a>
                                            </div>
                                        @endif
                                        @if (!empty($data->email))
                                            <div class="pbmit-ads-desc ">
                                                <a href="mailto:{{ !empty($data->email) ? $data->email : '' }}"
                                                    class="text-dark"> <i class="pbmit-base-icon-email"></i>
                                                    {{ !empty($data->email) ? $data->email : '' }}
                                                </a>
                                            </div>
                                        @endif
                                        @if (!empty($data->address))
                                            <div class="pbmit-ads-desc text-dark">
                                                <i class="pbmit-base-icon-pin"></i>
                                                {{ !empty($data->address) ? $data->address : '' }}
                                            </div>
                                        @endif
                                        @if (!empty($data->opening_hr))
                                            <div class="pbmit-ads-desc text-dark">
                                                <i
                                                    class="pbmit-base-icon-time"></i>{{ !empty($data->opening_hr) ? $data->opening_hr : '' }}.
                                                {{-- {{ !empty($data->closing_time) ? $data->closing_time : '' }} --}}
                                            </div>
                                        @endif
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
                            <form class="contact-form" method="post" id="contact-form"
                                action="{{ url('contact-us-action') }}">
                                @csrf
                                <div class="row">

                                    <div class="col-md-6">
                                        <input style="margin-bottom:0px; margin-top:15px;" type="text"
                                            class="form-control" placeholder="Your Name *" name="name" required=""
                                            onkeypress="return /[A-Z a-z]/i.test(event.key)">
                                    </div>
                                    <div class="col-md-6">
                                        <input style="margin-bottom:0px; margin-top:15px;" type="email"
                                            class="form-control" placeholder="Your Email" name="email"
                                            required="">
                                    </div>
                                    <div class="col-md-6">
                                        <input style="margin-bottom:0px; margin-top:15px;" type="tel"
                                            class="form-control" placeholder="Your Phone *" name="phone"
                                            required="" onkeypress="return /[0-9]/i.test(event.key)">
                                    </div>
                                    <div class="col-md-6">
                                        <input style="margin-bottom:0px; margin-top:15px;" type="text"
                                            class="form-control" placeholder="Subject" name="subject" required="">
                                    </div>
                                    <div class="col-md-12">
                                        <textarea style="margin-bottom:0px; margin-top:15px;" name="message" cols="40" rows="10" class="form-control"
                                            placeholder="Message" required=""></textarea>
                                    </div>


                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-6 d-flex align-items-center">
                                                <canvas id="captcha" width="200" height="80"></canvas>
                                                <button type="button" class="btn btn-secondary" id="refresh-captcha">
                                                    <i class="fa fa-refresh"></i>
                                                </button>
                                            </div>

                                            <div>
                                                <input type="text" placeholder="Enter Captcha *"
                                                    class="form-control mb-0" id="captcha-input" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-12 mt-3">
                                        <button class="pbmit-btn pbmit-btn-outline" id="btn-submit">
                                            <i
                                                class="form-btn-loader fa fa-circle-o-notch fa-spin fa-fw margin-bottom d-none"></i>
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
@if (!empty($data->map_link))
    <div class="iframe-area">

        <iframe src="{{ !empty($data->map_link) ? $data->map_link : '' }}" title="London Eye, London, United Kingdom"
            aria-label="London Eye, London, United Kingdom"></iframe>
    </div>
@endif
<!-- Iframe End-->

@include ('Front.includes.footer')

<script>
    $(".contact").addClass("active")

    $(document).ready(function() {
        // Generate captcha on page load
        generateCaptcha();
        // Handle captcha refresh button click
        $("#refresh-captcha").click(function() {
            generateCaptcha();
            $("#captcha-input").val("");
        });
        // Handle form submit
        //   $("#captcha-form").submit(function (event) {
        //     event.preventDefault();

        //     // Validate captcha
        //     var captchaInput = $("#captcha-input").val();
        //     var captchaCode = sessionStorage.getItem("captchaCode");
        //     if (captchaInput != captchaCode) {
        //       alert("Invalid captcha code. Please try again.");
        //       generateCaptcha();
        //       $("#captcha-input").val("");
        //       return;
        //     }
        //     // Form validation successful, submit form
        //     alert("Form submitted successfully.");
        //     $("#captcha-form").trigger("reset");
        //     generateCaptcha();
        //   });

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
                b.fillStyle = "rgb(" + Math.floor(Math.random() * 256) + "," + Math.floor(Math.random() * 256) +
                    "," + Math.floor(Math.random() * 256) + ")";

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


        $.validator.addMethod("isEmail", function(value, element) {
            return this.optional(element) || /^[\w\.\-]+@([\w\-]+\.)+[\w\-]{2,4}$/.test(value);
        }, "Please enter a valid email address");

        $('#contact-form').validate({
            rules: {
                name: {
                    required: true,
                    minlength: 2
                },
                email: {
                    required: true,
                    isEmail: true
                },
                phone: {
                    required: true,
                    digits: true,
                    minlength: 10,
                    maxlength: 15
                },
                subject: {
                    required: true,
                    minlength: 3
                },
                message: {
                    required: true,
                    minlength: 10
                },
                "captcha-input": {
                    required: true,
                    minlength: 4
                }
            },
            messages: {
                name: {
                    required: "Please enter your name",
                    minlength: "Name must be at least 2 characters"
                },
                email: {
                    required: "Please enter your email",
                    email: "Please enter a valid email"
                },
                phone: {
                    required: "Please enter your phone number",
                    digits: "Only digits allowed",
                    minlength: "Phone number is too short",
                    maxlength: "Phone number is too long"
                },
                subject: {
                    required: "Please enter a subject",
                    minlength: "Subject must be at least 3 characters"
                },
                message: {
                    required: "Please enter a message",
                    minlength: "Message must be at least 10 characters"
                },
                "captcha-input": {
                    required: "Please enter the captcha",
                    minlength: "Captcha is too short"
                }
            },
            errorElement: 'div',
            errorClass: 'text-danger',
            highlight: function(element) {
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element) {
                $(element).removeClass('is-invalid');
            },

            // ✅ Submit handler allowing default form submission
            submitHandler: function(form) {
                var captchaInput = $("#captcha-input").val();
                var captchaCode = sessionStorage.getItem("captchaCode");
                if (captchaInput != captchaCode) {

                    toastr.error("Invalid captcha code. Please try again");
                    generateCaptcha();
                    $("#captcha-input").val("");
                    return false;
                }
                $('#btn-submit').html('Please Wait.....').attr('disabled', true);
                form.submit(); // regular submission
            }
        });

    });
</script>
