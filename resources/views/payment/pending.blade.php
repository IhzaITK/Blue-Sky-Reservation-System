<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Foores - Single Restaurant Version">
    <meta name="author" content="Ansonika">
    <title>Blue Sky Hotel Restaurants - Payment Pending</title>

    <!-- Favicons -->
    <link rel="shortcut icon" href="{{ asset('img/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('img/apple-touch-icon-57x57-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="72x72" href="{{ asset('img/apple-touch-icon-72x72-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="114x114" href="{{ asset('img/apple-touch-icon-114x114-precomposed.png') }}">
    <link rel="apple-touch-icon" sizes="144x144" href="{{ asset('img/apple-touch-icon-144x144-precomposed.png') }}">

    <!-- GOOGLE WEB FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital@1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- BASE CSS -->
    <link href="{{ asset('css/vendors.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <!-- SPECIFIC CSS -->
    <link href="{{ asset('css/wizard.css') }}" rel="stylesheet">

    <!-- CUSTOM CSS -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/wickedpicker.css') }}">
</head>

<body>

    <div id="preloader">
        <div data-loader="circle-side"></div>
    </div>
				
    <header class="header clearfix element_to_stick">
        <div class="container-fluid">
            <div id="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('img/logo blue sky.png') }}" width="25" alt="">
                </a>
            </div>
        </div>
    </header>
	
    <main class="pattern_2">
        <div class="container margin_60_40">
            <div class="row justify-content-center">
                <div class="col-lg-4">
                    <div class="box_booking_2">
                        <div class="head">
                            <div class="title">
                                <a href="{{ url('/') }}">
                                    <img src="{{ asset('img/logo blue sky.png') }}">
                                </a>
                            </div>
                        </div>
                        <div class="main">
                            <div id="confirm">
                                <div class="icon icon--order-pending svg add_bottom_15">
                                    <!-- 🕓 PENDING SVG ICON -->
                                    <svg xmlns="http://www.w3.org/2000/svg" width="72" height="72">
                                        <g fill="none" stroke="#F1C40F" stroke-width="2">
                                            <circle cx="36" cy="36" r="35" style="stroke-dasharray:240px,240px;stroke-dashoffset:480px;"></circle>
                                            <path d="M36 18 v18 l12 6" style="stroke-dasharray:60px,60px;stroke-dashoffset:0px;"></path>
                                        </g>
                                    </svg>
                                </div>
                                <h3>Payment Pending</h3>
                                <p>Your payment is currently being processed.<br>
                                   Please wait a few moments and check your email for further information</p>
                                <a href="{{ url('/') }}" class="btn_top">Back to Home</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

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
                        <p>
                            <a href="tel:+622112345678">+62 21 1234 5678</a><br>
                            <a href="mailto:info@blue-sky.co.id">info@blue-sky.co.id</a>
                        </p>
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

    <div id="toTop"></div>
	
    <!-- COMMON SCRIPTS -->
    <script src="{{ asset('js/common_scripts.min.js') }}"></script>
    <script src="{{ asset('js/common_func.js') }}"></script>
    <script src="{{ asset('phpmailer/validate.js') }}"></script>

</body>
</html>
