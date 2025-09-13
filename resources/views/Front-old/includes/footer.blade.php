 <!-- footer -->
 <footer class="site-footer footer-style-1 pbmit-bg-color-secondary">
     <div class="footer-wrap pbmit-footer-widget-area">
         <div class="container">
             <div class="row">
                 <div class="col-md-4">
                     <aside class="widget pbmit-two-column-menu">
                         <ul>
                             <li><a href="{{ url('/') }}">Home</a></li>
                             <li><a href="{{ url('about') }}">About Us</a></li>
                             <li><a href="#">Services</a></li>
                             <li><a href="#">Portfolio</a></li>
                             <li><a href="{{ url('testimonials') }}">Testimonials</a></li>
                         </ul>
                     </aside>
                 </div>
                 <div class="col-md-4">
                     <aside class="widget">
                         <div class="textwidget">
                             <div class="pbmit-footer-logo">
                                 <img src="{{URL::asset('front/images/logo-white.svg')}}" alt="">
                             </div>
                         </div>
                     </aside>
                 </div>
                 <div class="col-md-4">
                    <aside class="widget pbmit-two-column-menu">
                         <ul>
                             <li><a href="{{ url('careers') }}">Careers</a></li>
                             <li><a href="{{ url('blogs') }}">Blog</a></li>
                             <li><a href="{{ url('terms-condition') }}">Terms and Conditions</a></li>
                             <li><a href="{{ url('contact') }}">Contact Us</a></li>
                             <li><a href="{{ url('privacy-policy') }}">Privacy Policy</a></li>
                         </ul>
                     </aside>
                 </div>
             </div>
         </div>
     </div>
     <div class="pbmit-footer-big-area-wrapper">
         <div class="footer-wrap pbmit-footer-big-area">
             <div class="container">
                 <div class="row align-items-center">
                     <div class="col-md-4 pbmit-footer-left">
                         <span class="pbmit-email-text"> <a href="mailto:sales@furnishmynest.com" class="__cf_email__" data-cfemail="7a121f1616153a1f021b170a161f54191517">sales@furnishmynest.com</a></span>
                         <span class="pbmit-phone-number"><a href="callto:+79 2589 63598"> +79 2589 63598</a></span>
                     </div>
                     <div class="col-md-4 pbmit-footer-right">
                         <span class="pbmit-address"> Chicago HQ Estica cop, <br>Macomb,MI 48042</span>
                     </div>
                     <div class="col-md-4 pbmit-footer-right-social">
                         <ul class="pbmit-social-links">
                             <li class="pbmit-social-li pbmit-social-facebook">
                                 <a title="Facebook" href="#" target="_blank">
                                     <span><i class="pbmit-base-icon-facebook-f"></i></span>
                                 </a>
                             </li>
                             <li class="pbmit-social-li pbmit-social-twitter">
                                 <a title="Twitter" href="#" target="_blank">
                                     <span><i class="pbmit-base-icon-twitter-2"></i></span>
                                 </a>
                             </li>
                             <li class="pbmit-social-li pbmit-social-linkedin">
                                 <a title="LinkedIn" href="#" target="_blank">
                                     <span><i class="pbmit-base-icon-linkedin-in"></i></span>
                                 </a>
                             </li>
                             <li class="pbmit-social-li pbmit-social-instagram">
                                 <a title="Instagram" href="#" target="_blank">
                                     <span><i class="pbmit-base-icon-instagram"></i></span>
                                 </a>
                             </li>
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
                         <div class="pbmit-footer-copyright-text-area"> Copyright © 2024 <a href="#">COMMUNIQUE INDIA</a>, All Rights Reserved.</div>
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
         <svg class="qodef-svg--close qodef-m" xmlns="http://www.w3.org/2000/svg" width="28.163" height="28.163" viewbox="0 0 26.163 26.163">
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
 <script src="{{URL::asset('front/js/jquery.min.js')}}"></script>
 <!-- Popper JS -->
 <script src="{{URL::asset('front/js/popper.min.js')}}"></script>
 <!-- Bootstrap JS -->
 <script src="{{URL::asset('front/js/bootstrap.min.js')}}"></script>
 <!-- jquery Waypoints JS -->
 <script src="{{URL::asset('front/js/jquery.waypoints.min.js')}}"></script>
 <!-- jquery Appear JS -->
 <script src="{{URL::asset('front/js/jquery.appear.js')}}"></script>
 <!-- Numinate JS -->
 <script src="{{URL::asset('front/js/numinate.min.js')}}"></script>
 <!-- Slick JS -->
 <script src="{{URL::asset('front/js/swiper.min.js')}}"></script>
 <!-- Magnific JS -->
 <script src="{{URL::asset('front/js/jquery.magnific-popup.min.js')}}"></script>
 <!-- Circle Progress JS -->
 <script src="{{URL::asset('front/js/circle-progress.js')}}"></script>
 <!-- countdown JS -->
 <script src="{{URL::asset('front/js/jquery.countdown.min.js')}}"></script>
 <!-- AOS -->
 <script src="{{URL::asset('front/js/aos.js')}}"></script>
 <!-- GSAP -->
 <script src="{{URL::asset('front/js/gsap.js')}}"></script>
 <!-- Scroll Trigger -->
 <script src="{{URL::asset('front/js/ScrollTrigger.js')}}"></script>
 <!-- Split Text -->
 <script src="{{URL::asset('front/js/SplitText.js')}}"></script>
 <!-- Magnetic -->
 <script src="{{URL::asset('front/js/magnetic.js')}}"></script>
 <!-- Morphext JS -->
 <script src="{{URL::asset('front/js/morphext.min.js')}}"></script>
 <script src="{{URL::asset('front/js/popper.min.js')}}"></script>
 <!-- GSAP Animation -->
 <script src="{{URL::asset('front/js/gsap-animation.js')}}"></script>
 <!-- Isotope JS -->
 <script src="{{URL::asset('front/js/isotope.pkgd.min.js')}}"></script>
 	<!-- Twentytwenty JS -->
	<script src="{{URL::asset('front/js/jquery.event.move.js')}}"></script>
	<script src="{{URL::asset('front/js/jquery.twentytwenty.js')}}"></script> 
 <!-- Scripts JS -->
 <script src="{{URL::asset('front/js/scripts.js')}}"></script>

 <script>
     (function() {
         function c() {
             var b = a.contentDocument || a.contentWindow.document;
             if (b) {
                 var d = b.createElement('script');
                 d.innerHTML = "window.__CF$cv$params={r:'943c22d4fb9b4472',t:'MTc0NzkxNTA0OC4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";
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
 </body>

 </html>