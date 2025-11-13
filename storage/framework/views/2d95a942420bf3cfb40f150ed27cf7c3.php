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
    <link href="../css/vendors.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">

    <!-- SPECIFIC CSS -->
    <link href="../css/wizard.css" rel="stylesheet">

    <!-- YOUR CUSTOM CSS -->
    <link href="../css/custom.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/wickedpicker.css"/>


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
        </div>
    </header>
	<!-- /header -->
	
	<main class="pattern_2">
		
		<div class="container margin_60_40">
		    <div class="row justify-content-center">
		        <div class="col-lg-4">
		        	<div class="box_booking_2">
		                <div class="head">
		                    <div class="title">
							<a href="<?php echo e(url('/')); ?>">
								<img src="<?php echo e(asset('img/logo blue sky.png')); ?>">
							</a>
		                </div>
		                </div>
		                <!-- /head -->
		                <div class="main">
		                	<div id="confirm">
								<div class="icon icon--order-success svg add_bottom_15">
									<svg xmlns="http://www.w3.org/2000/svg" width="72" height="72">
										<g fill="none" stroke="#8EC343" stroke-width="2">
											<circle cx="36" cy="36" r="35" style="stroke-dasharray:240px, 240px; stroke-dashoffset: 480px;"></circle>
											<path d="M17.417,37.778l9.93,9.909l25.444-25.393" style="stroke-dasharray:50px, 50px; stroke-dashoffset: 0px;"></path>
										</g>
									</svg>
								</div>
								<h3>Order Confirmed!</h3>
                                <a href="<?php echo e(url('/')); ?>" class="btn_top">Back to Home</a>
							</div>
		                </div>
		            </div>
		            <!-- /box_booking -->
		        </div>
		        <!-- /col -->
		    </div>
		    <!-- /row -->
		</div>
		<!-- /container -->
		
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
	
	<!-- COMMON SCRIPTS -->
    <script src="../js/common_scripts.min.js"></script>
    <script src="../js/common_func.js"></script>
    <script src="../phpmailer/validate.js"></script>

</body>
</html><?php /**PATH D:\BlueSky\restoran\resources\views/payment/finish.blade.php ENDPATH**/ ?>