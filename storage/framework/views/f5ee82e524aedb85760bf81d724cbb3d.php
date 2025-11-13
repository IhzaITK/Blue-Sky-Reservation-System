<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Foores - Single Restaurant Version">
    <meta name="author" content="Ansonika">
    <title>Blue Sky Hotel Restaurants</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="img/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" type="image/x-icon" href="img/apple-touch-icon-57x57-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="img/apple-touch-icon-72x72-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="img/apple-touch-icon-114x114-precomposed.png">
    <link rel="apple-touch-icon" type="image/x-icon" sizes="144x144" href="img/apple-touch-icon-144x144-precomposed.png">

    <!-- GOOGLE WEB FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Lora:ital@1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="css/vendors.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <!-- SPECIFIC CSS -->
    <link href="css/wizard.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="css/custom.css" rel="stylesheet">
	<link rel="stylesheet" href="css/wickedpicker.css"/>

</head>

<body>
	<div id="preloader">
		<div data-loader="circle-side"></div>
	</div><!-- /Page Preload -->
				
	<header class="header clearfix element_to_stick">
        <div class="container-fluid">
            <div id="logo">
                <a href="<?php echo e(url('/')); ?>">
                    <img src="<?php echo e(asset('img/logo blue sky.png')); ?>" width="25" alt="">
                </a>
            </div>
            <nav class="main-menu">
                <ul>
                    <li><a href="<?php echo e(url('/')); ?>">Home</a></li>
                    <li class="submenu">
                        <a href="#0" class="show-submenu">Menu</a>
                        <ul>
                            <li><a href="<?php echo e(url('/golden')); ?>">Golden Palace</a></li>
                            <li><a href="<?php echo e(url('/sushi')); ?>">Sushi Ten</a></li>
                            <li><a href="<?php echo e(url('/garden')); ?>">Garden Restaurant</a></li>
                        </ul>
                    </li>
                    <li><a href="<?php echo e(url('/event')); ?>">Events</a></li>
                    <li><a href="<?php echo e(url('/reservation')); ?>" class="btn_top">Reservations</a></li>
                </ul>
            </nav>
        </div>
    </header>
	<!-- /header -->
	
	<main>
		<div id="carousel-home-2">
			<div class="owl-carousel owl-theme">
				<!-- Slide 1 -->
				<div class="owl-slide">
					<div class="cover lazy" style="background-image: url('img/food1.jpg');">
						<div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
							<div class="container">
								<div class="row justify-content-center justify-content-md-start">
									<div class="col-lg-12 static">
										<div class="slide-text text-center white owl-slide-animated">
											<h2 class="owl-slide-title">Enjoy<br> our unique food</h2>
											<p class="owl-slide-subtitle">Delicious food since 1973</p>
											<div class="slide-cta">
												<a class="btn_1" href="<?php echo e(url('/reservation')); ?>" role="button">Order Now</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Slide 2 -->
				<div class="owl-slide">
					<div class="cover lazy" style="background-image: url('img/food2.jpg');">
						<div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
							<div class="container">
								<div class="row justify-content-center justify-content-md-start">
									<div class="col-lg-12 static">
										<div class="slide-text text-center white owl-slide-animated">
											<h2 class="owl-slide-title">Taste<br> the difference</h2>
											<p class="owl-slide-subtitle">Crafted with love</p>
											<div class="slide-cta">
												<a class="btn_1" href="<?php echo e(url('/reservation')); ?>" role="button">Discover</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Slide 3 -->
				<div class="owl-slide">
					<div class="cover lazy" style="background-image: url('img/food3.png');">
						<div class="opacity-mask d-flex align-items-center" data-opacity-mask="rgba(0, 0, 0, 0.5)">
							<div class="container">
								<div class="row justify-content-center justify-content-md-start">
									<div class="col-lg-12 static">
										<div class="slide-text text-center white owl-slide-animated">
											<h2 class="owl-slide-title">Taste<br> the difference</h2>
											<p class="owl-slide-subtitle">Crafted with love</p>
											<div class="slide-cta">
												<a class="btn_1" href="<?php echo e(url('/reservation')); ?>" role="button">Discover</a>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div id="icon_drag_mobile"></div>
			<div class="frame white"></div>
		</div>
	
		
		
		<!--/carousel-->

		<div class="pattern_2">
		    <div class="container margin_120_100 home_intro">
		        <div class="row justify-content-center d-flex align-items-center">
		            <div class="col-lg-5 text-lg-center d-none d-lg-block" data-cue="slideInUp">
		                <figure>
		                    <img src="img/home_1_placeholder.png" data-src="img/golden.jpg" width="354" height="440" alt="" class="img-fluid lazy">
		                </figure>
		            </div>
		            <div class="col-lg-5 pt-lg-4" data-cue="slideInUp" data-delay="500">
		                <div class="main_title">
		                    <span><em></em></span>
		                    <h2>GOLDEN PALACE</h2>
		                    <p>Chinese Restaurant</p>
		                </div>
		                <p>Golden Palace is the premier Chinese restaurant in Balikpapan, serving authentic Chinese cuisine. From delicate dim sum to premium seafood dishes, each menu item is prepared by experienced chefs to provide a luxurious dining experience. Whether it’s for special occasions, business meetings, or family gatherings, Golden Palace is the ideal choice.</p>
						<a class="btn_1" href="<?php echo e(url('/golden')); ?>" role="button">Discover</a>
		            </div>
		        </div>
		        <!--/row -->
		    </div>
		    <!--/container -->
		</div>
		<div class="pattern_2">
		    <div class="container margin_120_100 home_intro">
		        <div class="row justify-content-center d-flex align-items-center">
		            <div class="col-lg-5 pt-lg-4" data-cue="slideInUp" data-delay="500">
		                <div class="main_title">
		                    <span><em></em></span>
		                    <h2>SUSHI TEN</h2>
		                    <p>Japanese Restaurant</p>
		                </div>
		                <p>Sushi Ten, formerly known as Kaizeki, is a beloved Japanese restaurant that has been a favorite for years. After undergoing rebranding and renovation in 2022, Sushi Ten now offers a refreshed ambiance and an expanded menu of Japanese specialties. From fresh sushi to traditional dishes, Sushi Ten is the top choice for Japanese cuisine in Balikpapan.</p>
		                <a class="btn_1" href="<?php echo e(url('/sushi')); ?>" role="button">Discover</a>
		            </div>
					<div class="col-lg-5 text-lg-center d-none d-lg-block" data-cue="slideInUp">
		                <figure>
		                    <img src="img/home_1_placeholder.png" data-src="img/food2.jpg" width="354" height="440" alt="" class="img-fluid lazy">
		                </figure>
		            </div>
		        </div>
		        <!--/row -->
		    </div>
		    <!--/container -->
		</div>
		<div class="pattern_2">
		    <div class="container margin_120_100 home_intro">
		        <div class="row justify-content-center d-flex align-items-center">
		            <div class="col-lg-5 text-lg-center d-none d-lg-block" data-cue="slideInUp">
		                <figure>
		                    <img src="img/home_1_placeholder.png" data-src="img/garden.jpg" width="354" height="440" alt="" class="img-fluid lazy">
		                </figure>
		            </div>
		            <div class="col-lg-5 pt-lg-4" data-cue="slideInUp" data-delay="500">
		                <div class="main_title">
		                    <span><em></em></span>
		                    <h2>GARDEN RESTAURANT</h2>
		                    <p>Mix Of Indonesian and international Restaurant</p>
		                </div>
		                <p>Garden Restaurant is a culinary destination offering a blend of Indonesian and international flavors. With a cozy atmosphere and friendly service, it’s the perfect place to enjoy breakfast, lunch, or dinner with family and colleagues. We take pride in serving fresh ingredients and a diverse menu to satisfy every guest’s taste.</p>
						<a class="btn_1" href="<?php echo e(url('/garden')); ?>" role="button">Discover</a>
		            </div>
		        </div>
		        <!--/row -->
		    </div>
		    <!--/container -->
		</div>
		<!--/pattern_2 -->

		<div class="call_section lazy" data-bg="url(img/reservetable.jpg)">
		    <div class="container clearfix">
		    	<div class="row justify-content-center">
			        <div class="col-lg-5 col-md-6 text-center">
			            <div class="box_1" data-cue="slideInUp">
			                <h2>Enjoy<span>Our Special Offer From 3 Restaurants</span></h2>
			                <p>Golden Palace || Sushi Ten || Garden Restaurant</p>
			                <a href="<?php echo e(url('/event')); ?>" class="btn_1 mt-3">See the details</a>
			            </div>
			        </div>
			    </div>
    		</div>
    	</div>
   		<!--/call_section-->
	</main>
	
	<!-- /main -->


	<footer>
		<div class="frame black"></div>
		<div class="container">
			<div class="row">
				<div class="col-xl-3 col-lg-6 col-md-6">
					<div class="footer_wp">
						<i class="icon_pin_alt"></i>
						<h3>Address</h3>
						<p>Jalan Letjend Suprapto No. 1 <br> Balikpapan Barat, Kalimantan Timur 76131</p>
					</div>
				</div>
				<div class="col-xl-3 col-lg-6 col-md-6">
					<div class="footer_wp">
						<i class="icon_tag_alt"></i>
						<h3>Reservations</h3>
						<p><a href="tel:009442323221">+62 21 1234 5678</a><br>
						<a href="mailto:reservations@Foores.com">info@blue-sky.co.id</a></p>
					</div>
				</div>         
			</div>
			<hr>
			<div class="row">
				<div class="col-sm-5">
					<p class="copy">© Blue Sky Hotel Restaurants - All rights reserved</p>
				</div>
				<div class="col-sm-7">
					<div class="follow_us">
						<ul>
							<li><a href="#"><i class="bi bi-facebook"></i></a></li>
							<li><a href="#"><i class="bi bi-instagram"></i></a></li>
							<li><a href="#"><i class="bi bi-tiktok"></i></a></li>
							<li><a href="#"><i class="bi bi-whatsapp"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</footer>
	<!--/footer-->

	<div id="toTop"></div><!-- Back to top button -->

	<!-- Modal terms -->
	<div class="modal fade" id="terms-txt" tabindex="-1" role="dialog" aria-labelledby="termsLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title" id="termsLabel">Terms and conditions</h4>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<div class="modal-body">
					<p>Lorem ipsum dolor sit amet, in porro albucius qui, in <strong>nec quod novum accumsan</strong>, mei ludus tamquam dolores id. No sit debitis meliore postulant, per ex prompta alterum sanctus, pro ne quod dicunt sensibus.</p>
					<p>Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod novum accumsan, mei ludus tamquam dolores id. No sit debitis meliore postulant, per ex prompta alterum sanctus, pro ne quod dicunt sensibus. Lorem ipsum dolor sit amet, <strong>in porro albucius qui</strong>, in nec quod novum accumsan, mei ludus tamquam dolores id. No sit debitis meliore postulant, per ex prompta alterum sanctus, pro ne quod dicunt sensibus.</p>
					<p>Lorem ipsum dolor sit amet, in porro albucius qui, in nec quod novum accumsan, mei ludus tamquam dolores id. No sit debitis meliore postulant, per ex prompta alterum sanctus, pro ne quod dicunt sensibus.</p>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>
		<!-- /.modal-dialog -->
	</div>
	<!-- /.modal -->

	<!-- COMMON SCRIPTS -->
    <script src="js/common_scripts.min.js"></script>
    <script src="js/slider_2.js"></script>
    <script src="js/common_func.js"></script>
    <script src="phpmailer/validate.js"></script>

    <!-- SPECIFIC SCRIPTS (wizard form) -->
    <script src="js/wizard/wizard_scripts.min.js"></script>
		<script src="js/wizard/wizard_func.js"></script>
		<script src="js/wickedpicker.js"></script>
		<script type="text/javascript">
            var twelveHour = $('.timepicker-12-hr').wickedpicker();
            $('.time').text('//JS Console: ' + twelveHour.wickedpicker('time'));
            $('.timepicker-24-hr').wickedpicker({twentyFour: true});
            $('.timepicker-12-hr-clearable').wickedpicker({clearable: true});
        </script>

</body>
</html><?php /**PATH D:\BlueSky\restoran\resources\views/welcome.blade.php ENDPATH**/ ?>