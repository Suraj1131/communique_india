 <!-- footer -->
 <footer class="site-footer footer-style-1 pbmit-bg-color-secondary">
     @php

         use App\Models\Master\Visual_setting;
         use App\Models\Master\General_setting;

         $setting = General_setting::where('status', 'active')->orderBy('id', 'desc')->first();
         $visual_setting = Visual_setting::where('status', 'active')->orderBy('id', 'desc')->first();

     @endphp
     <div class="footer-wrap pbmit-footer-widget-area">
         <div class="container">
             <div class="row">
                 <div class="col-md-4 d-flex align-items-start">
                     <aside class="widget">
                         <div class="textwidget">
                             <div class="pbmit-footer-logo">
                                 <a href="{{ url('/') }}">
                                     @php
                                         $slider_img = !empty($visual_setting->mini_logo_image_path)
                                             ? url('/') . Storage::url($visual_setting->mini_logo_image_path)
                                             : URL::asset('front/images/logo-white.svg');
                                     @endphp

                                     <img src="{{ $slider_img }}" alt="{{!empty($visual_setting->alt_text_mini_logo_image)?$visual_setting->alt_text_mini_logo_image:'Furnish My Nest'}}">
                                     
                                 </a>
                             </div>
                         </div>
                     </aside>
                 </div>
                 <div class="col-md-8">
                     <aside class="widget pbmit-two-column-menu">
                         <ul>
                             <li><a href="{{ url('/') }}">Home</a></li>
                             <li><a href="{{ url('about') }}">About Us</a></li>
                             <li><a href="{{ url('contact') }}">Contact Us</a></li>
                             <li><a href="{{ url('portfolio') }}">Portfolio</a></li>
                             <li><a href="{{ url('testimonials') }}">Testimonials</a></li>
                             <li><a href="{{ url('terms-condition') }}">Terms and Conditions</a></li>
                             <li><a href="{{ url('blogs') }}">Blogs</a></li>
                             <li><a href="{{ url('careers') }}">Careers</a></li>
                             <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                             
                         </ul>
                     </aside>
                 </div>

                 {{-- <div class="col-md-4">
                    <aside class="widget pbmit-two-column-menu">
                         <ul>
                             <li><a href="{{ url('careers') }}">Careers</a></li>
                             <li><a href="{{ url('blogs') }}">Blog</a></li>
                             <li><a href="{{ url('terms-condition') }}">Terms and Conditions</a></li>
                             <li><a href="{{ url('contact') }}">Contact Us</a></li>
                             <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                         </ul>
                     </aside>
                 </div> --}}
             </div>
         </div>
     </div>
     <div class="pbmit-footer-big-area-wrapper">
         <div class="footer-wrap pbmit-footer-big-area">
             <div class="container">
                 <div class="row align-items-center">
                     <div class="col-md-4 pbmit-footer-left">
                         <!-- Email -->
                         <span class="pbmit-email-text">
                             <i class="fas fa-envelope" style="color: #d2042d;"></i>
                             <a href="mailto:{{ !empty($setting->email) ? $setting->email : '' }}">
                                 {{ !empty($setting->email) ? $setting->email : '' }}
                             </a>
                         </span>

                         <!-- Phone -->
                         <span class="pbmit-phone-number">
                             <i class="fas fa-phone" style="color: #d2042d;"></i>
                             <a href="tel:{{ !empty($setting->mobile) ? $setting->mobile : '' }}">
                                 {{ !empty($setting->mobile) ? $setting->mobile : '' }}
                             </a>
                         </span>

                     </div>
                     <div class="col-md-4 pbmit-footer-right">
                         <span class="pbmit-address">
                             {{ !empty($setting->address) ? $setting->address : '' }}
                         </span>
                     </div>
                     <div class="col-md-4 pbmit-footer-right-social">
                         <ul class="pbmit-social-links">
                            @if(!empty(!empty($setting->facebook_url)))
                             <li class="pbmit-social-li pbmit-social-facebook">
                                 <a title="Facebook" href="{{$setting->facebook_url}}" target="_blank">
                                     <span><i class="pbmit-base-icon-facebook-f"></i></span>
                                 </a>
                             </li>
                             @endif
                            @if(!empty(!empty($setting->twitter_url)))
                             <li class="pbmit-social-li pbmit-social-twitter">
                                 <a title="Twitter" href="{{$setting->twitter_url}}" target="_blank">
                                     <span><i class="pbmit-base-icon-twitter-2"></i></span>
                                 </a>
                             </li>
                             @endif
                              
                            @if(!empty(!empty($setting->linkedin_url)))
                             <li class="pbmit-social-li pbmit-social-linkedin">
                                 <a title="LinkedIn" href="{{$setting->linkedin_url}}" target="_blank">
                                     <span><i class="pbmit-base-icon-linkedin-in"></i></span>
                                 </a>
                             </li>
                             @endif
                             @if(!empty(!empty($setting->instagram_url)))
                             <li class="pbmit-social-li pbmit-social-instagram">
                                 <a title="Instagram" href="{{$setting->instagram_url}}" target="_blank">
                                     <span><i class="pbmit-base-icon-instagram"></i></span>
                                 </a>
                             </li>
                             @endif
                         </ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
     <div class="pbmit-footer-text-area">
         <div class="container">
             <div class="pbmit-footer-text-inner">
                 <div class="row">
                     <div class="col-md-12">
                         <div class="pbmit-footer-copyright-text-area"> Copyright © 2025 <a href="#">Furnish My
                                 Nest</a>, All Rights Reserved.</div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </footer>
 <!-- footer End -->

 </div>
 <!-- page wrapper End -->

 <!-- Search Box Start Here -->
 <div class="pbmit-search-overlay">
     <div class="pbmit-icon-close">
         <svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="28.163" height="28.163"
             viewbox="0 0 26.163 26.163">
             <rect width="36" height="1" transform="translate(0.707) rotate(45)"></rect>
             <rect width="36" height="1" transform="translate(0 25.456) rotate(-45)"></rect>
         </svg>
     </div>
     <div class="pbmit-search-outer">
         <form class="pbmit-site-searchform">
             <input type="search" class="form-control field searchform-s" name="s" placeholder="Search …">
             <button type="submit"></button>
         </form>
     </div>
 </div>
 <!-- Search Box End Here -->

 <!-- Scroll To Top -->
 <div class="pbmit-progress-wrap">
     <svg class="pbmit-progress-circle svg-content" width="100%" height="100%" viewbox="-1 -1 102 102">
         <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"></path>
     </svg>
 </div>
 <!-- Scroll To Top End -->

 <!-- JS
  ============================================ -->
 <!-- jQuery JS -->
 <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
 <script src="{{ URL::asset('front/js/jquery.min.js') }}"></script>
 <!-- Popper JS -->
 <script src="{{ URL::asset('front/js/popper.min.js') }}"></script>
 <!-- Bootstrap JS -->
 <script src="{{ URL::asset('front/js/bootstrap.min.js') }}"></script>
 <!-- jquery Waypoints JS -->
 <script src="{{ URL::asset('front/js/jquery.waypoints.min.js') }}"></script>
 <!-- jquery Appear JS -->
 <script src="{{ URL::asset('front/js/jquery.appear.js') }}"></script>
 <!-- Numinate JS -->
 <script src="{{ URL::asset('front/js/numinate.min.js') }}"></script>
 <!-- Slick JS -->
 <script src="{{ URL::asset('front/js/swiper.min.js') }}"></script>
 <!-- Magnific JS -->
 <script src="{{ URL::asset('front/js/jquery.magnific-popup.min.js') }}"></script>
 <!-- Circle Progress JS -->
 <script src="{{ URL::asset('front/js/circle-progress.js') }}"></script>
 <!-- countdown JS -->
 <script src="{{ URL::asset('front/js/jquery.countdown.min.js') }}"></script>
 <!-- AOS -->
 <script src="{{ URL::asset('front/js/aos.js') }}"></script>
 <!-- GSAP -->
 <script src="{{ URL::asset('front/js/gsap.js') }}"></script>
 <!-- Scroll Trigger -->
 <script src="{{ URL::asset('front/js/ScrollTrigger.js') }}"></script>
 <!-- Split Text -->
 <script src="{{ URL::asset('front/js/SplitText.js') }}"></script>
 <!-- Magnetic -->
 <script src="{{ URL::asset('front/js/magnetic.js') }}"></script>
 <!-- Morphext JS -->
 <script src="{{ URL::asset('front/js/morphext.min.js') }}"></script>
 <script src="{{ URL::asset('front/js/popper.min.js') }}"></script>
 <!-- GSAP Animation -->
 <script src="{{ URL::asset('front/js/gsap-animation.js') }}"></script>
 <!-- Isotope JS -->
 <script src="{{ URL::asset('front/js/isotope.pkgd.min.js') }}"></script>
 <!-- Twentytwenty JS -->
 <script src="{{ URL::asset('front/js/jquery.event.move.js') }}"></script>
 <script src="{{ URL::asset('front/js/jquery.twentytwenty.js') }}"></script>
 <!-- Scripts JS -->
 <script src="{{ URL::asset('front/js/scripts.js') }}"></script>
 <!-- Validation Js -->
 <!-- Toaster Js -->
 <script src="{{ URL::asset('package_assets/libs/toastr/build/toastr.min.js') }}"></script>

 <script src="{{ URL::asset('package_assets/libs/validation/validate.min.js') }}"></script>

 <script>
    $('.required-field').append('<span class="text-danger">*</span>');
 </script>


 <script>
     (function() {
         function c() {
             var b = a.contentDocument || a.contentWindow.document;
             if (b) {
                 var d = b.createElement('script');
                 d.innerHTML =
                     "window.__CF$cv$params={r:'943c22d4fb9b4472',t:'MTc0NzkxNTA0OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
                 b.getElementsByTagName('head')[0].appendChild(d)
             }
         }
         if (document.body) {
             var a = document.createElement('iframe');
             a.height = 1;
             a.width = 1;
             a.style.position = 'absolute';
             a.style.top = 0;
             a.style.left = 0;
             a.style.border = 'none';
             a.style.visibility = 'hidden';
             document.body.appendChild(a);
             if ('loading' !== document.readyState) c();
             else if (window.addEventListener) document.addEventListener('DOMContentLoaded', c);
             else {
                 var e = document.onreadystatechange || function() {};
                 document.onreadystatechange = function(b) {
                     e(b);
                     'loading' !== document.readyState && (document.onreadystatechange = e, c())
                 }
             }
         }
     })();
 </script>

 <script>
     toastr.options = {
         "closeButton": true,
         "progressBar": true,
         "positionClass": "toast-bottom-right",
     }

     @if (Session::has('success'))
         toastr.success("{{ Session::get('success') }}");
     @endif

     @if (Session::has('info'))
         toastr.info("{{ Session::get('info') }}");
     @endif

     @if (Session::has('warning'))
         toastr.warning("{{ Session::get('warning') }}");
     @endif

     @if (Session::has('error'))
         toastr.error("{{ Session::get('error') }}");
     @endif
 </script>
 <script>
     function success_toast(title = '', message = '') {
         toastr.success(message);
     }

     function error_toast(title = '', message = '') {
         toastr.error(message);
     }
 </script>
 <script>
    $('.cancel-book').click(function (e) { 
        //$("#consultForm")[0].reset(); // Correctly reset the form
        $('#serviceType,#name,#phone,#email,#society_name,#area,#address,#entered_captcha').val('');
        $('div.error.text-danger').remove();
    });
      $("#consultForm").validate({
        rules: {
            service_type: {
                required: true
            },
            flat_size: {
                required: function () {
                    return $('#serviceType').val() === 'residential';
                }
            },
            flat_size_other: {
                required: function () {
                    return $('#flatSize').val() === 'Other';
                }
            },
            name: {
                required: true,
                minlength: 2
            },
            phone: {
                required: true,
                digits: true,
                minlength: 10,
                maxlength: 10
            },
            email: {
                required: true,
                email: true
            },
            //  society_name: {
            //     required: true,
                
            // },
            //  area: {
            //     required: true,
            //     maxlength: 255
            // },
            // address: {
            //     required: true,
            //     maxlength: 255
            // },
            captcha: {
                required: true,
                
            }
        },
        messages: {
            service_type: "Please select a service type",
            flat_size: "Please select a flat size",
            flat_size_other: "Please specify other flat size",
            name: {
                required: "Please enter your name",
                minlength: "Name must be at least 2 characters"
            },
            phone: {
                required: "Please enter your phone number",
                digits: "Only numbers are allowed",
                minlength: "Phone number must be 10 digits",
                maxlength: "Phone number must be 10 digits"
            },
            email: {
                required: "Please enter your email",
                email: "Enter a valid email"
            },
            society_name: {
                required: 'Please enter society name',
                
            },
             area: {
                required: 'Please enter area',
                
            },
            address: {
                required: 'Please enter address',
            
            },
            captcha: {
                required: "Please enter the captcha",
                //remote: "Captcha does not match"
            }
        },
        errorElement: "div",
        errorPlacement: function (error, element) {
            error.addClass("text-danger");
            error.insertAfter(element);
        },
        submitHandler: function (form) {
            
             const generated = document.getElementById("mainCaptcha").value.trim();
                const entered = document.getElementById("entered_captcha").value.trim();

                if (generated === entered) {
                    $('#btn-csubmit').html('Please wait...').attr('disabled',true)
                    form.submit();    
                } else {
                    let crs = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
                        let captcha = '';
                        for (let i = 0; i < 6; i++) {
                            captcha += crs.charAt(Math.floor(Math.random() * crs.length));
                    }
                    $('#mainCaptcha').val(captcha);
                    toastr.error("Incorrect Captcha. Please try again.");
                   return false;
                }
        }
    });
 </script>
 </body>

 </html>
