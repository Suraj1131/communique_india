		@include ("Front.includes.header")

		<style>
			/* From Uiverse.io by elisapi */
			.social-card {
				width: fit-content;
				height: fit-content;
				background-color: transparent;
				display: flex;
				align-items: center;
				justify-content: center;
				padding: 15px 0;
				gap: 20px;
			}

			/* for all social containers*/
			.socialContainer {
				width: 52px;
				height: 52px;
				background-color: #bb9a65;
				display: flex;
				align-items: center;
				justify-content: center;
				overflow: hidden;
				transition-duration: 0.3s;
				border-radius: 30px;
			}

			/* instagram*/
			.containerOne:hover {
				background-color: #000000;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* twitter*/
			.containerTwo:hover {
				background-color: #00acee;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* linkdin*/
			.containerThree:hover {
				background-color: #0072b1;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			/* Whatsapp*/
			.containerFour:hover {
				background-color: #05597a;
				transition-duration: 0.3s;
				transform: scale(1.2);
			}

			.socialContainer:active {
				transform: scale(0.9);
				transition-duration: 0.3s;
			}

			.socialSvg {
				width: 17px;
			}

			.socialSvg path {
				fill: rgb(255, 255, 255);
			}

			.socialContainer:hover .socialSvg {
				animation: slide-in-top 0.3s both;
			}

			@keyframes slide-in-top {
				0% {
					transform: translateY(-50px);
					opacity: 0;
				}

				100% {
					transform: translateY(0);
					opacity: 1;
				}
			}

			.share-blog {
				margin: 20px 0;
			}
		</style>

		<!-- Title Bar -->
		<div class="pbmit-title-bar-wrapper">
			<div class="container">
				<div class="pbmit-title-bar-content">
					<div class="pbmit-title-bar-content-inner">
						<div class="pbmit-tbar">
							<div class="pbmit-tbar-inner container">
								<h1 class="pbmit-tbar-title"> How Does One Go About Buying Furniture?</h1>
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
									<a title="" href="#" class="home"><span>Blogs</span></a>
								</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- Title Bar End-->

		<!-- Page Content -->
		<div class="page-content">

			<!-- Blog Details -->
			<section class="site-content blog-details">
				<div class="container">
					<div class="row">
						<div class="col-lg-9 blog-right-col">
							<div class="row">
								<div class="col-md-12">
									<article>
										<div class="post blog-classic">
											<div class="pbmit-featured-img-wrapper">
												<div class="pbmit-featured-wrapper">
													<img src="{{URL::asset('front/images/blog/blog-02-img.jpg')}}" class="img-fluid" alt="">
												</div>
											</div>
											<div class="pbmit-blog-classic-inner">
												<div class="pbmit-blog-meta pbmit-blog-meta-top">

													<span class="pbmit-meta pbmit-meta-date">
														<i class="pbmit-base-icon-calendar-3"></i>
														<a href="" rel="bookmark">
															<time class="entry-date published" datetime="2023-08-29T09:05:54+00:00">May 9, 2024</time>
															<time class="updated pbmit-hide" datetime="2023-10-19T05:42:54+00:00">May 22, 2024</time>
														</a>
													</span>
													<span class="pbmit-meta pbmit-meta-author">
														<i class="pbmit-base-icon-user-3"></i>by
														<a class="pbmit-author-link" href="#">COMMUNIQUE INDIA</a>
													</span>

												</div>
												<div class="pbmit-entry-content">
													<p class="">
														Modest, recently established interior design company that seeks to address a variety of topics, including social justice, equality of opportunity, sustainability, and providing space for up-and-coming artists and craftspeople as well as the most underprivileged.
													</p>
													<p>Sadly, or thankfully, interiors are not the subject of these notions. In actuality, a product that is inexpensive now will cost more in the long run. To better understand this idea, consider a £20 desk. Although it might appear like a wonderful deal at first, its low cost indicates that it was likely made with subpar materials. The internet is a great place to find inspiration for interior design. However, where do you even begin? Of course, with the greatest blogs about interior design! These decorating blogs include all the subjects you’ll need to make your house feel like home.</p>
													<blockquote>
														<p>“Their team are easy to work with and helped me make amazing websites. Thanks guys for all your hard work. Trust us we looked for a very long time.”<cite>satisfied client</cite></p>
													</blockquote>
													<div class="pbmit-block-columns row g-0">
														<div class="pbmit-block-column col-md-12 col-xl-6">
															<figure>
																<img src="{{URL::asset('front/images/blog/blog-details-01.jpg')}}" class="img-fluid w-100" alt="">
															</figure>
														</div>
														<div class="pbmit-block-column col-md-12 col-xl-6">
															<figure>
																<img src="{{URL::asset('front/images/blog/blog-details-02.jpg')}}" class="img-fluid w-100" alt="">
															</figure>
														</div>
													</div>
													<h3>The Price Of Affordable Interior Design</h3>
													<p>Attractive interior design available here like as conceptual development, space planning, communicating with the stakeholders of a project and execution of the design. Full-service design basically means that <span class="pbmit-globalcolor"><u>the interior design studio</u></span> manages the bulk of the work involved in a renovation. Also designers make interior safe, and beautiful for almost every type of building.</p>
													<ul class="list-group list-group-borderless">
														<li class="list-group-item">
															<span class="pbmit-icon-list-icon">
																<i aria-hidden="true" class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
															</span>
															<span class="pbmit-icon-list-text">How Can a Computer in a Cabinet Get Cooling?</span>
														</li>
														<li class="list-group-item">
															<span class="pbmit-icon-list-icon">
																<i aria-hidden="true" class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
															</span>
															<span class="pbmit-icon-list-text">11 Essential Do-It-Yourself Interior Design Tools for Novices!</span>
														</li>
														<li class="list-group-item">
															<span class="pbmit-icon-list-icon">
																<i aria-hidden="true" class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
															</span>
															<span class="pbmit-icon-list-text">How Can You Design A Special Work Area For Yourself?</span>
														</li>
														<li class="list-group-item">
															<span class="pbmit-icon-list-icon">
																<i aria-hidden="true" class="pbmit-xinterio-icon pbmit-xinterio-icon-tick-mark"></i>
															</span>
															<span class="pbmit-icon-list-text">Five Eye-Catching Self-Adhesive Wallpaper Ideas!</span>
														</li>
													</ul>
													<p>Interior design consulting service that adds sensibility to world-class dining establishments, lodgings, workplaces, and residences. You can trust that our work will be of the highest caliber since we uphold honesty, reliability, and safety.</p>
												</div>
											</div>
										</div>
										<nav class="navigation post-navigation" aria-label="Posts">
											<div class="nav-links">
												<div class="nav-previous">
													<a href="" rel="prev">
														<span class="pbmit-post-nav-icon">
															<i class="pbmit-base-icon-left-arrow-1"></i>
															<span class="pbmit-post-nav-head">Previous Post</span>
														</span>
														<span class="pbmit-post-nav-wrapper">
															<span class="pbmit-post-nav nav-title">How Does One Go About Buying Furniture?</span>
														</span>
													</a>
												</div>
												<div class="nav-next">
													<a href="#" rel="next">
														<span class="pbmit-post-nav-icon">
															<span class="pbmit-post-nav-head">Next Post</span>
															<i class="pbmit-base-icon-next"></i>
														</span>
														<span class="pbmit-post-nav-wrapper">
															<span class="pbmit-post-nav nav-title">How To Choose The Right Furniture Of Your Home</span>
														</span>
													</a>
												</div>
											</div>
										</nav>

									</article>

								</div>
							</div>
						</div>
						<div class="col-md-12 col-lg-3 blog-left-col">
							<aside class="sidebar">


								<aside class="widget widget-recent-post">
									<h2 class="widget-title">Recent Posts</h2>
									<ul class="recent-post-list">
										<li class="recent-post-list-li">
											<a class="recent-post-thum" href="">
												<img src="{{URL::asset('front/images/recent-post/blog-01.jpg')}}" class="img-fluid" alt="">
											</a>
											<div class="pbmit-rpw-content">
												<span class="pbmit-rpw-date">
													<a href="">May 9, 2024</a>
												</span>
												<span class="pbmit-rpw-title">
													<a href="">How To Choose The Right Furniture Of Your Home</a>
												</span>
											</div>
										</li>
										<li class="recent-post-list-li">
											<a class="recent-post-thum" href="">
												<img src="{{URL::asset('front/images/recent-post/blog-02.jpg')}}" class="img-fluid" alt="">
											</a>
											<div class="pbmit-rpw-content">
												<span class="pbmit-rpw-date">
													<a href="">May 9, 2024</a>
												</span>
												<span class="pbmit-rpw-title">
													<a href="">Frequently Utilized Metal Welding System</a>
												</span>
											</div>
										</li>
										<li class="recent-post-list-li">
											<a class="recent-post-thum" href="">
												<img src="{{URL::asset('front/images/recent-post/blog-03.jpg')}}" class="img-fluid" alt="">
											</a>
											<div class="pbmit-rpw-content">
												<span class="pbmit-rpw-date">
													<a href="">May 9, 2024</a>
												</span>
												<span class="pbmit-rpw-title">
													<a href="">How Does One Go About Buying Furniture?</a>
												</span>
											</div>
										</li>
									</ul>
								</aside>

								<div class="share-blog">

									<h5 class="m-0">Share On</h5>
									<div class="social-card">
										<a class="socialContainer containerOne" href="#">
											<svg viewBox="0 0 16 16" class="socialSvg instagramSvg">
												<path d="M0.102 0H4.812L9.005 5.997L14.04 0H15.545L9.58 6.82L16 16H11.29L6.911 9.738L1.504 16H0L6.337 8.917L0.102 0Z" fill="white"/>
											</svg>
										</a>

									

										<a class="socialContainer containerThree" href="#">
											<svg viewBox="0 0 448 512" class="socialSvg linkdinSvg">
												<path
													d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"></path>
											</svg>
										</a>

										<a class="socialContainer containerFour" href="#">
											<svg viewBox="0 0 24 24" class="socialSvg whatsappSvg">
												<path d="M8.76568 23H13.3828V13.7253H17.5429L18 9.11684H13.3828V6.78947C13.3828 6.48238 13.5045 6.18787 13.7209 5.97072C13.9374 5.75357 14.231 5.63158 14.5371 5.63158H18V1H14.5371C13.0064 1 11.5385 1.60996 10.4561 2.6957C9.37374 3.78143 8.76568 5.25401 8.76568 6.78947V9.11684H6.4571L6 13.7253H8.76568V23Z" fill="white"/>
											</svg>
										</a>
									</div>
								</div>


								<aside class="widget pbmit-service-ad">
									<div class="textwidget">
										<div class="pbmit-service-ads">
											<h5 class="pbmit-ads-subheding">Stay Inspired with Us</h5>
											<h4 class="pbmit-ads-subtitle">Subscribe to Our Design Newsletter</h4>
											<div class="pbmit-ads-desc">
												<i class="pbmit-base-icon-phone-call-1"></i>+(123) 1234-567-8901
											</div>
											<a class="pbmit-btn pbmit-btn-hover-white" href="{{ url('contact') }}">
												<span class="pbmit-button-content-wrapper">
													<span class="pbmit-button-text">Contact Now</span>
												</span>
											</a>
										</div>
									</div>
								</aside>
							</aside>
						</div>
					</div>
				</div>
			</section>
			<!-- Blog Details End -->

		</div>
		<!-- Page Content End -->

		@include ("Front.includes.footer")
		<script>
			$(".blogs").addClass("active")
		</script>