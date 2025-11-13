<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Blue Sky Hotel Restaurants">
    <meta name="author" content="Ansonika">
    <title>Golden Palace - Blue Sky Hotel Restaurants</title>

    <!-- Favicons-->
    <link rel="shortcut icon" href="<?php echo e(asset('img/favicon.ico')); ?>" type="image/x-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital@1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Base CSS -->
    <link href="<?php echo e(asset('css/vendors.min.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/style.css')); ?>" rel="stylesheet">
    <link href="<?php echo e(asset('css/custom.css')); ?>" rel="stylesheet">
</head>

<?php if($promotion): ?>
    <div id="promo-popup" class="promo-popup">
        <div class="promo-container">
            <button id="close-promo" class="close-btn">&times;</button>
            <a href="<?php echo e(url('/event')); ?>">
                <img src="<?php echo e(asset('storage/' . $promotion->image_path)); ?>" 
                     alt="<?php echo e($promotion->title); ?>" 
                     class="promo-image">
            </a>
        </div>
    </div>

    <style>
        /* 🔹 Popup full screen dark overlay */
        .promo-popup {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease-in-out;
        }

        .promo-popup.show {
            opacity: 1;
            pointer-events: all;
        }

        /* 🔹 Container holds image and close button */
        .promo-container {
            position: relative;
            display: inline-block;
        }

        /* 🔹 Promotion image */
        .promo-image {
            width: auto;
            max-width: 600px;
            max-height: 120vh;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.4);
            animation: popIn 0.35s ease-out;
        }

        /* 🔹 Close “X” button (now attached to the image container) */
        .close-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 26px;
            color: white;
            background: rgba(0,0,0,0.5);
            border: none;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            cursor: pointer;
            line-height: 32px;
            text-align: center;
            transition: background 0.3s;
        }

        .close-btn:hover {
            background: rgba(0,0,0,0.8);
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        /* 🔹 Optional: mobile-friendly sizing */
        @media (max-width: 600px) {
            .promo-image {
                max-width: 90vw;
                max-height: 70vh;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const popup = document.getElementById('promo-popup');
            const closeBtn = document.getElementById('close-promo');

            // Show popup after 1.5s
            setTimeout(() => popup.classList.add('show'), 1500);

            // Close on click
            closeBtn.addEventListener('click', () => popup.classList.remove('show'));
            popup.addEventListener('click', e => {
                if (e.target === popup) popup.classList.remove('show');
            });
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') popup.classList.remove('show');
            });
        });
    </script>
<?php endif; ?>

<body>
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

    <main>
	    <div class="hero_single inner_pages background-image" data-background="url(img/golden.jpg)">
            <div class="opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.6)">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-xl-9 col-lg-10 col-md-8 text-center">
                            <h1>GOLDEN PALACE MENU</h1>
                            <p>Chinese Restaurant</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="frame white"></div>
        </div>

        <div class="pattern_2">
            <div class="container margin_60_40" data-cue="slideInUp">
                <div class="banner lazy" data-bg="url(img/S.png)">
					<div class="wrapper d-flex align-items-center justify-content-between opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.6)">
						<div>
							<small>SIGNATURE DISHES</small>
							<h3>START FROM RP 12.000</h3>
							<p>serving authentic Chinese cuisine</p>
							<a href="reservations.html" class="btn_1">Reserve now</a>
						</div>
					</div>
					<!-- /wrapper -->
				</div>
                <!-- ✅ CATEGORY TABS -->
				<div class="tabs_menu add_bottom_25">
					<?php
						use Illuminate\Support\Str;

						$categories = [
							'Signature Dishes',
							'Appetizer',
							'Soup',
							'Seafood',
							'Beverages',
						];
					?>

					<!-- ✅ TAB HEADERS -->
					<ul class="nav nav-tabs" role="tablist">
						<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<?php $tabId = Str::slug($category, '-'); ?>
							<li class="nav-item">
								<a 
									id="tab-<?php echo e($tabId); ?>" 
									href="#pane-<?php echo e($tabId); ?>" 
									class="nav-link <?php echo e($loop->first ? 'active' : ''); ?>" 
									data-bs-toggle="tab" 
									role="tab"
								>
									<?php echo e($category); ?>

								</a>
							</li>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
					</ul>

					<!-- ✅ TAB CONTENT -->
					<div class="tab-content add_bottom_25" role="tablist">
						<?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
							<?php $tabId = Str::slug($category, '-'); ?>

							<div 
								id="pane-<?php echo e($tabId); ?>" 
								class="tab-pane fade <?php echo e($loop->first ? 'show active' : ''); ?>" 
								role="tabpanel" 
								aria-labelledby="tab-<?php echo e($tabId); ?>"
							>
								<div class="card-body mt-4">
									<div class="row magnific-gallery">
										<?php $__empty_1 = true; $__currentLoopData = $menus->where('category', $category); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
											<div class="col-lg-6 mb-4">
												<div class="menu_item">
													<figure>
														<?php if($menu->image): ?>
															<a href="<?php echo e(asset('storage/' . $menu->image)); ?>" 
															title="<?php echo e($menu->name); ?>" 
															data-effect="mfp-zoom-in">
																<img src="<?php echo e(asset('storage/' . $menu->image)); ?>" 
																	class="lazy" 
																	alt="<?php echo e($menu->name); ?>">
															</a>
														<?php else: ?>
															<img src="<?php echo e(asset('img/no-image.jpg')); ?>" alt="No image">
														<?php endif; ?>
													</figure>
													<div class="menu_title">
														<h3><?php echo e($menu->name); ?></h3>
														<em>Rp <?php echo e(number_format($menu->price, 0, ',', '.')); ?></em>
													</div>
													<?php if($menu->description): ?>
														<p><?php echo e($menu->description); ?></p>
													<?php endif; ?>
												</div>
											</div>
										<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
											<p class="text-muted text-center">No menu items in this category yet.</p>
										<?php endif; ?>
									</div>
								</div>
							</div>
						<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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

    <script src="<?php echo e(asset('js/common_scripts.min.js')); ?>"></script>
    <script src="<?php echo e(asset('js/common_func.js')); ?>"></script>
</body>
</html>
<?php /**PATH D:\BlueSky\restoran\resources\views/golden.blade.php ENDPATH**/ ?>