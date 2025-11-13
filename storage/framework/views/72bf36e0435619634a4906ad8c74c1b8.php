<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Blue Sky Hotel Restaurants - Events and Promotions">
    <title>Events & Promotions | Blue Sky Hotel Restaurants</title>

    <link rel="shortcut icon" href="<?php echo e(asset('img/favicon.ico')); ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital@1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="<?php echo e(asset('css/vendors.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/shop.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet">

    <style>
        /* ✅ Uniform card & image styling */
        .grid_item {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100%;
            text-align: center;
            transition: transform 0.3s ease;
        }

        .grid_item:hover {
            transform: translateY(-5px);
        }

        .grid_item figure {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 250px; /* set equal height for all images */
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f9f9f9;
        }

        .grid_item figure img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* ensures equal scaling and no distortion */
            transition: transform 0.4s ease;
        }

        .grid_item figure:hover img {
            transform: scale(1.05);
        }

        .grid_item figure .ribbon {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
        }

        .grid_item h3 {
            margin-top: 10px;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .grid_item p {
            font-size: 0.9rem;
            color: #555;
        }

        .price_box {
            margin-top: 8px;
            font-size: 0.85rem;
            color: #888;
        }
    </style>
</head>

<body>

<div id="preloader"><div data-loader="circle-side"></div></div>

<header>
    <div class="layer"></div>
    <div class="container-fluid">
        <div id="logo">
            <a href="<?php echo e(url('/')); ?>">
                    <img src="<?php echo e(asset('img/logo blue sky.png')); ?>" width="25" alt="">
            </a>
        </div>
        <a href="#0" class="open_close"><i class="icon_menu"></i><span>Menu</span></a>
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
                <li><a href="<?php echo e(url('/event')); ?>" class="show-submenu active">Events</a></li>
                <li><a href="<?php echo e(url('/reservation')); ?>" class="btn_top">Reservations</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    <div class="hero_single inner_pages background-image" data-background="url('<?php echo e(asset('img/Bannergarden.png')); ?>')">
        <div class="opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.6)">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-9 col-lg-10 col-md-8 text-center">
                        <h1>Special Offers</h1>
                        <p>Enjoy our latest promotions and events</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="frame white"></div>
    </div>

    <div class="container margin_60_40">
        <div class="row small-gutters">

            <?php $__empty_1 = true; $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-6 col-md-4 col-xl-3" data-cue="slideInUp">
                    <div class="grid_item">
                        <figure>
                            <span class="ribbon off">
                                <?php echo e(now()->between($promo->start_date, $promo->end_date) ? 'Ongoing' : 'Upcoming'); ?>

                            </span>
                            <a href="#">
                                <img 
                                    src="<?php echo e(asset('storage/' . $promo->image_path)); ?>"
                                    alt="<?php echo e($promo->title); ?>">
                            </a>
                        </figure>
                        <h3><?php echo e($promo->title); ?></h3>
                        <p class="mt-2"><?php echo e(Str::limit($promo->description, 80)); ?></p>
                        <div class="price_box">
                            <span class="new_price">
                                From <?php echo e(\Carbon\Carbon::parse($promo->start_date)->format('M d, Y')); ?>

                                to <?php echo e(\Carbon\Carbon::parse($promo->end_date)->format('M d, Y')); ?>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-center">
                    <p>No active or upcoming events at the moment.</p>
                </div>
            <?php endif; ?>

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

<div id="toTop"></div>

<script src="<?php echo e(asset('js/common_scripts.min.js')); ?>"></script>
<script src="<?php echo e(asset('js/common_func.js')); ?>"></script>
<script src="<?php echo e(asset('phpmailer/validate.js')); ?>"></script>
</body>
</html>
<?php /**PATH D:\BlueSky\restoran\resources\views/event.blade.php ENDPATH**/ ?>