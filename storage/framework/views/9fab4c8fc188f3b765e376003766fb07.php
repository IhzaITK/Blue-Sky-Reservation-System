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

	<div id="loader_form">
		<div data-loader="circle-side-2"></div>
	</div><!-- /loader_form -->
				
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
                    <li><a href="<?php echo e(url(path: '/reservation')); ?>" class="btn_top">Reservations</a></li>
                </ul>
            </nav>
        </div>
    </header>
	
	<main>

    <div class="hero_single inner_pages background-image" data-background="url(img/reservetable.jpg)">
        <div class="opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.6)">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-9 col-lg-10 col-md-8">
                        <h1>Reserve a Table</h1>
                        <p>For the perfect moment</p>
                    </div>
                </div>
                <!-- /row -->
            </div>
        </div>
        <div class="frame white"></div>
    </div>
    <!-- /hero_single -->

    <div class="pattern_2">
        <div class="container margin_120_100 pb-0">
            <div class="row justify-content-center">
                <div class="col-lg-6 text-center d-none d-lg-block" data-cue="slideInUp">
                    <img src="img/gg/chef2.png" width="400" height="733" alt="" class="img-fluid">
                </div>
                <div class="col-lg-6 col-md-8" data-cue="slideInUp">
                    <div class="main_title">
                        <span><em></em></span>
                        <h2>Reserve a table</h2>
                        <p>or Call us at 0344 32423453</p>
                    </div>
                    <!-- Reservation Form -->
                    <form action="<?php echo e(url('/reservation/store')); ?>" method="POST" class="reservation_form" id="reservation_form">
                        <?php echo csrf_field(); ?>

                        <div class="form-group mb-3">
                            <label for="restaurant_id">Select Restaurant</label>
                            <select name="restaurant_id" id="restaurant_id" class="form-control" required>
                                <option value="">-- Choose Restaurant --</option>
                                <?php $__currentLoopData = \App\Models\Restaurant::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $restaurant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($restaurant->id); ?>"><?php echo e($restaurant->name); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="customer_name">Your Name</label>
                            <input type="text" name="customer_name" id="customer_name" class="form-control" placeholder="Enter your name" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="customer_email">Email</label>
                            <input type="email" name="customer_email" id="customer_email" class="form-control" placeholder="Enter your email" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="customer_phone">Phone Number</label>
                            <input type="text" name="customer_phone" id="customer_phone" class="form-control" placeholder="Enter your phone number" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="date">Date</label>
                            <input type="date" name="date" id="date" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="time">Time</label>
                            <input type="time" name="time" id="time" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="people_count">Number of People</label>
                            <input type="number" name="people_count" id="people_count" class="form-control" min="1" value="1" max="50" required>
                        </div>

                        <div class="form-group mb-3">
                            <label>Menu Selection</label>
                            <!-- Menu & Drink Section -->
                            <!-- Menu & Drink Section (with grand total) -->
                            <div id="menu_repeater_container">
                                <div id="menu_repeater" class="menu-repeater">
                                    <div class="menu-item row align-items-center mb-3 p-3 shadow-sm rounded bg-white position-relative">
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold text-secondary small mb-1">Menu</label>
                                        <select name="menu_items[0][menu_id]" class="form-select menu-select rounded-pill" required>
                                            <option value="">-- Select Menu --</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold text-secondary small mb-1">Quantity</label>
                                        <input type="number" name="menu_items[0][quantity]" value="1" min="1" class="form-control quantity rounded-pill text-center">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold text-secondary small mb-1">Total (Rp)</label>
                                        <div class="total-display text-dark fw-semibold rounded-pill mt-1">Rp 0</div>
                                        <input type="hidden" name="menu_items[0][total_price]" class="total-price" value="0">
                                    </div>

                                    <div class="col-md-2 d-flex justify-content-end align-items-center mt-3">
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-circle remove-menu" title="Remove">✕</button>
                                    </div>

                                    <input type="hidden" name="menu_items[0][price]" class="price" value="0">
                                </div>

                                </div>

                                <div class="text-start mt-3">
                                    <button type="button" id="add_menu_item" class="btn btn-outline-primary fw-semibold rounded-pill px-4">+ Add Menu</button>
                                </div>

                                <div class="row mt-4 align-items-center">
                                    <div class="col-md-8 text-end">
                                        <h6 class="fw-semibold text-secondary">Grand Total:</h6>
                                    </div>
                                    <div class="col-md-4">
                                        <h4 id="grand_total_display" class="fw-bold text-primary mb-0">Rp 0</h4>
                                        <input type="hidden" name="grand_total" id="grand_total_input" value="0">
                                    </div>
                                </div>
                            </div>



                            <!-- Script to handle dynamic menus, prices, totals and grand total -->
                            <script>
                            document.addEventListener("DOMContentLoaded", function() {
                                const menuRepeater = document.getElementById("menu_repeater");
                                const restaurantSelect = document.getElementById("restaurant_id");
                                const addMenuButton = document.getElementById("add_menu_item");
                                const grandTotalDisplay = document.getElementById("grand_total_display");
                                const grandTotalInput = document.getElementById("grand_total_input");

                                // Helper: format number as IDR currency (visible only)
                                function formatIDR(value) {
                                    if (isNaN(value) || value === null) value = 0;
                                    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(value);
                                }

                                // Load menus for a restaurant into a <select>
                                async function loadMenus(restaurantId, selectElement) {
                                    selectElement.innerHTML = '<option value="">-- Select Menu --</option>';
                                    if (!restaurantId) return;

                                    try {
                                        const res = await fetch(`/api/menus/${restaurantId}`);
                                        if (!res.ok) return;
                                        const data = await res.json();
                                        data.forEach(menu => {
                                            const option = document.createElement("option");
                                            option.value = menu.id;
                                            option.textContent = menu.name;
                                            // keep price as data attribute (raw number)
                                            option.dataset.price = menu.price ?? 0;
                                            selectElement.appendChild(option);
                                        });
                                    } catch (err) {
                                        console.error('Failed to load menus:', err);
                                    }
                                }

                                // Update row total from price * quantity
                                function updateRowTotal(row) {
                                    const qtyEl = row.querySelector(".quantity");
                                    const priceEl = row.querySelector(".price");
                                    const totalEl = row.querySelector(".total-price");
                                    const totalDisplay = row.querySelector(".total-display");

                                    const qty = parseFloat(qtyEl?.value || 0);
                                    const price = parseFloat(priceEl?.value || 0);
                                    const total = price * qty;

                                    if (totalEl) totalEl.value = total;
                                    if (totalDisplay) totalDisplay.textContent = "Rp " + total.toLocaleString("id-ID");

                                    updateGrandTotal();
                                }


                                // Update grand total by summing row totals
                                function updateGrandTotal() {
                                    let sum = 0;
                                    menuRepeater.querySelectorAll(".total-price").forEach(el => {
                                        const v = parseFloat(el.value || 0);
                                        if (!isNaN(v)) sum += v;
                                    });
                                    grandTotalInput.value = Number(sum.toFixed(2));              // raw number submitted to server
                                    grandTotalDisplay.textContent = formatIDR(sum);             // formatted visible display
                                }

                                // When restaurant changes: reload menus in every select, clear price/totals
                                restaurantSelect.addEventListener("change", function() {
                                    const restaurantId = this.value;
                                    const selects = menuRepeater.querySelectorAll(".menu-select");
                                    selects.forEach(sel => {
                                        loadMenus(restaurantId, sel);
                                        // clear row's price & total
                                        const row = sel.closest(".menu-item");
                                        row.querySelector(".price").value = "";
                                        row.querySelector(".total-price").value = "";
                                        row.querySelector(".quantity").value = 1;
                                    });
                                    updateGrandTotal();
                                });

                                // Delegated change handler for menu selects and quantity inputs
                                menuRepeater.addEventListener("change", function (e) {
                                    const target = e.target;
                                    const row = target.closest(".menu-item");
                                    if (!row) return;

                                    if (target.classList.contains("menu-select")) {
                                        const selected = target.options[target.selectedIndex];
                                        const price = parseFloat(selected?.dataset?.price || 0);
                                        row.querySelector(".price").value = price;
                                        updateRowTotal(row);
                                    }

                                    if (target.classList.contains("quantity")) {
                                        updateRowTotal(row);
                                    }
                                });

                                // Add new menu item row
                                addMenuButton.addEventListener("click", function() {
                                    const index = menuRepeater.querySelectorAll(".menu-item").length;
                                    const template = menuRepeater.firstElementChild.cloneNode(true);

                                    // Reset values and update input/select names to use new index
                                    template.querySelectorAll("input, select").forEach(el => {
                                        // Update the bracketed index: menu_items[0][field] -> menu_items[index][field]
                                        if (el.name && el.name.includes("menu_items")) {
                                            const newName = el.name.replace(/\[\d+\]/, `[${index}]`);
                                            el.name = newName;
                                        }
                                        if (el.classList.contains("quantity")) {
                                            el.value = 1;
                                        } else if (el.classList.contains("price") || el.classList.contains("total-price")) {
                                            el.value = "";
                                        } else if (el.classList.contains("menu-select")) {
                                            el.innerHTML = '<option value="">-- Select Menu --</option>';
                                            // Populate options for current selected restaurant
                                            const restaurantId = restaurantSelect.value;
                                            if (restaurantId) {
                                                loadMenus(restaurantId, el);
                                            }
                                        }
                                    });

                                    menuRepeater.appendChild(template);
                                    updateGrandTotal();
                                });

                                // Remove row (delegated)
                                menuRepeater.addEventListener("click", function(e) {
                                    if (e.target.classList.contains("remove-menu")) {
                                        const rows = menuRepeater.querySelectorAll(".menu-item");
                                        if (rows.length <= 1) return; // keep at least one row
                                        const row = e.target.closest(".menu-item");
                                        if (row) {
                                            row.remove();
                                            // Re-index names so backend receives continuous indices (0..n-1)
                                            menuRepeater.querySelectorAll(".menu-item").forEach((r, idx) => {
                                                r.querySelectorAll("input, select").forEach(el => {
                                                    if (el.name && el.name.includes("menu_items")) {
                                                        el.name = el.name.replace(/\[\d+\]/, `[${idx}]`);
                                                    }
                                                });
                                            });
                                            updateGrandTotal();
                                        }
                                    }
                                });

                                // Initial load: if a restaurant already selected on page load, populate first select
                                const initialRestaurant = restaurantSelect.value;
                                if (initialRestaurant) {
                                    menuRepeater.querySelectorAll(".menu-select").forEach(sel => {
                                        loadMenus(initialRestaurant, sel);
                                    });
                                }
                                updateGrandTotal();
                            });
                            </script>

                        </div>

                        <div class="text-center mt-4">
                            <button type="button" id="showConfirmModal" class="btn_1 gradient full-width">Reserve Now</button>
                        </div>
                    </form>

                    <!-- JS to dynamically add menu items -->
                    <!--<script>
                        const restaurantSelect = document.getElementById('restaurant_id');
                        const menuRepeater = document.getElementById('menu_repeater');

                        async function loadMenus(restaurantId) {
                            const res = await fetch(`/reservation/menus/${restaurantId}`);
                            const menus = await res.json();

                            // Update all menu dropdowns
                            menuRepeater.querySelectorAll('select[name^="menu_items"]').forEach(select => {
                                select.innerHTML = `<option value="">-- Select Menu --</option>`;
                                menus.forEach(menu => {
                                    const opt = document.createElement('option');
                                    opt.value = menu.id;
                                    opt.textContent = menu.name;
                                    select.appendChild(opt);
                                });
                            });
                        }

                        // When restaurant changes
                        restaurantSelect.addEventListener('change', e => {
                            const id = e.target.value;
                            if (id) loadMenus(id);
                        });

                        // Add new menu item dynamically
                        document.getElementById('addMenuItem').addEventListener('click', function () {
                            const count = menuRepeater.querySelectorAll('.menu-item').length;
                            const newItem = document.createElement('div');
                            newItem.classList.add('menu-item', 'd-flex', 'mb-2');
                            newItem.innerHTML = `
                                <select name="menu_items[${count}][menu_id]" class="form-control me-2" required>
                                    <option value="">-- Select Menu --</option>
                                </select>
                                <input type="number" name="menu_items[${count}][quantity]" class="form-control" min="1" value="1" required>
                                <button type="button" class="btn btn-sm btn-danger ms-2 removeMenuItem">&times;</button>
                            `;
                            menuRepeater.appendChild(newItem);

                            // Load menus for the selected restaurant
                            const selectedRestaurant = restaurantSelect.value;
                            if (selectedRestaurant) loadMenus(selectedRestaurant);

                            // Enable removing menu rows
                            newItem.querySelector('.removeMenuItem').addEventListener('click', function() {
                                newItem.remove();
                            });
                        });
                    </script> -->
                    <!-- Include Midtrans Snap JS -->
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>
                    <script src="https://app.sandbox.midtrans.com/snap/snap.js" 
                            data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>

                    <script>
                    document.getElementById('reservation_form').addEventListener('submit', function(e) {
                        e.preventDefault();
                        const form = this;

                        fetch("<?php echo e(route('reservation.store')); ?>", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                                'Accept': 'application/json',
                            },
                            body: new FormData(form)
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.snapToken) {
                                // ✅ Open Midtrans payment popup
                                window.snap.pay(data.snapToken, {
                                    onSuccess: function(result) {
                                        console.log('Payment success:', result);
                                        window.location.href = '/payment/finish';
                                    },
                                    onPending: function(result) {
                                        console.log('Payment pending:', result);
                                        window.location.href = '/payment/pending';
                                    },
                                    onError: function(result) {
                                        console.log('Payment failed:', result);
                                        window.location.href = '/payment/failed';
                                    },
                                    onClose: function() {
                                        // ✅ User closed popup, notify them and send fallback link
                                        alert('You closed the payment popup. A payment link has been sent to your email so you can finish later.');
                                        
                                        // Optional: trigger backend route to resend payment link
                                        fetch(`/payment/resend-link/${data.reservation_id}`, {
                                            method: 'POST',
                                            headers: {
                                                'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value,
                                            }
                                        });
                                    }
                                });
                            } else if (data.error) {
                                alert('Error: ' + data.error);
                            } else {
                                alert('Failed to initialize payment.');
                            }
                        })
                        .catch(err => {
                            console.error('Payment init failed:', err);
                            alert('Something went wrong, please try again.');
                        });
                    });
                    </script>
                    <script>
                        document.getElementById('people_count').addEventListener('input', function() {
                        if (this.value > 50) this.value = 50;
                        });
                    </script>



                </div>
            </div>
        </div>
        <!-- /container -->
    </div>
    <!-- /pattern_2 -->
    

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

    <!-- Reservation Confirmation Modal -->
    <div class="modal fade" id="confirmReservationModal" tabindex="-1" aria-labelledby="confirmReservationLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4">
        <div class="modal-header bg-primary text-white">
            <h5 class="modal-title" id="confirmReservationLabel">Confirm Your Reservation</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
            <h6 class="fw-semibold mb-3">Reservation Details</h6>
            <ul class="list-unstyled mb-4" id="reservationDetailsList"></ul>

            <h6 class="fw-semibold mb-3">Menu Ordered</h6>
            <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                <th>Menu</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Total (Rp)</th>
                </tr>
            </thead>
            <tbody id="menuSummaryBody"></tbody>
            <tfoot>
                <tr>
                <th colspan="2" class="text-end">Grand Total:</th>
                <th class="text-end text-primary" id="grandTotalSummary">Rp 0</th>
                </tr>
            </tfoot>
            </table>
        </div>

        <div class="modal-footer">
            <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Cancel</button>
            <button type="button" id="confirmPayBtn" class="btn btn-primary rounded-pill">Confirm & Pay</button>
        </div>
        </div>
    </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
        const confirmModal = new bootstrap.Modal(document.getElementById('confirmReservationModal'));
        const showConfirmBtn = document.getElementById('showConfirmModal');
        const confirmPayBtn = document.getElementById('confirmPayBtn');
        const form = document.getElementById('reservation_form');

        showConfirmBtn.addEventListener('click', function() {
            const restaurant = document.getElementById('restaurant_id');
            const name = document.getElementById('customer_name');
            const email = document.getElementById('customer_email');
            const phone = document.getElementById('customer_phone');
            const date = document.getElementById('date');
            const time = document.getElementById('time');
            const people = document.getElementById('people_count');

            // Build reservation info summary
            const detailsList = document.getElementById('reservationDetailsList');
            detailsList.innerHTML = `
            <li><strong>Restaurant:</strong> ${restaurant.options[restaurant.selectedIndex]?.text || '-'}</li>
            <li><strong>Name:</strong> ${name.value}</li>
            <li><strong>Email:</strong> ${email.value}</li>
            <li><strong>Phone:</strong> ${phone.value}</li>
            <li><strong>Date:</strong> ${date.value}</li>
            <li><strong>Time:</strong> ${time.value}</li>
            <li><strong>People:</strong> ${people.value}</li>
            `;

            // Build menu summary
            const menuBody = document.getElementById('menuSummaryBody');
            menuBody.innerHTML = '';

            document.querySelectorAll('.menu-item').forEach(row => {
            const menuSelect = row.querySelector('.menu-select');
            const menuName = menuSelect.options[menuSelect.selectedIndex]?.text || '-';
            const qty = row.querySelector('.quantity').value;
            const totalDisplay = row.querySelector('.total-display').textContent;

            menuBody.insertAdjacentHTML('beforeend', `
                <tr>
                <td>${menuName}</td>
                <td class="text-center">${qty}</td>
                <td class="text-end">${totalDisplay}</td>
                </tr>
            `);
            });

            // Update grand total
            const grandTotal = document.getElementById('grand_total_display').textContent;
            document.getElementById('grandTotalSummary').textContent = grandTotal;

            // Show the modal
            confirmModal.show();
        });

        confirmPayBtn.addEventListener('click', function() {
                confirmModal.hide();
                // Trigger the form submission (it will run the fetch POST in your earlier script)
                form.dispatchEvent(new Event('submit'));
            });
        });
        </script>
        <script>
        document.addEventListener("DOMContentLoaded", function () {
            const dateInput = document.getElementById("date");
            const timeInput = document.getElementById("time");

            // --- Prevent past dates ---
            const today = new Date();
            const yyyy = today.getFullYear();
            const mm = String(today.getMonth() + 1).padStart(2, '0');
            const dd = String(today.getDate()).padStart(2, '0');
            const minDate = `${yyyy}-${mm}-${dd}`;
            dateInput.setAttribute("min", minDate);

            // --- Prevent past times if "today" is selected ---
            dateInput.addEventListener("change", function () {
                const selectedDate = new Date(this.value);
                const now = new Date();

                if (
                    selectedDate.getFullYear() === now.getFullYear() &&
                    selectedDate.getMonth() === now.getMonth() &&
                    selectedDate.getDate() === now.getDate()
                ) {
                    // Set min time to current hour & minute
                    const hh = String(now.getHours()).padStart(2, '0');
                    const min = String(now.getMinutes()).padStart(2, '0');
                    timeInput.setAttribute("min", `${hh}:${min}`);
                } else {
                    // Remove restriction for future days
                    timeInput.removeAttribute("min");
                }
            });
            dateInput.addEventListener("input", function () {
                if (this.value < minDate) this.value = minDate;
            });

        });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function () {
                const dateInput = document.getElementById("date");
                const timeInput = document.getElementById("time");

                // --- Helper: format number with leading zero ---
                function pad(num) {
                    return String(num).padStart(2, '0');
                }

                // --- Helper: get today's date string (YYYY-MM-DD) ---
                function getTodayString() {
                    const now = new Date();
                    return `${now.getFullYear()}-${pad(now.getMonth() + 1)}-${pad(now.getDate())}`;
                }

                // --- Apply today's min date ---
                const minDate = getTodayString();
                dateInput.setAttribute("min", minDate);

                // --- Create warnings ---
                const dateWarning = document.createElement("small");
                const timeWarning = document.createElement("small");
                dateWarning.style.color = "red";
                dateWarning.style.display = "none";
                dateWarning.textContent = "You cannot select a past date.";
                timeWarning.style.color = "red";
                timeWarning.style.display = "none";
                timeWarning.textContent = "You cannot select a past time.";
                dateInput.parentNode.appendChild(dateWarning);
                timeInput.parentNode.appendChild(timeWarning);

                // --- Function to update time min if today is selected ---
                function updateTimeRestriction() {
                    const selectedDate = dateInput.value;
                    const now = new Date();
                    const todayStr = getTodayString();

                    if (selectedDate === todayStr) {
                        const minTime = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
                        timeInput.setAttribute("min", minTime);
                    } else {
                        timeInput.removeAttribute("min");
                    }
                }

                // --- Date change handler ---
                dateInput.addEventListener("change", function () {
                    const selectedDate = this.value;

                    if (selectedDate < minDate) {
                        this.value = minDate;
                        dateWarning.style.display = "block";
                    } else {
                        dateWarning.style.display = "none";
                    }

                    updateTimeRestriction();
                });

                // --- Time change handler ---
                timeInput.addEventListener("change", function () {
                    const selectedDate = dateInput.value;
                    const now = new Date();
                    const todayStr = getTodayString();

                    if (!selectedDate) {
                        timeWarning.style.display = "block";
                        timeWarning.textContent = "Please select a date first.";
                        this.value = "";
                        return;
                    }

                    timeWarning.style.display = "none";

                    if (selectedDate === todayStr) {
                        const currentTime = `${pad(now.getHours())}:${pad(now.getMinutes())}`;
                        if (this.value < currentTime) {
                            this.value = "";
                            timeWarning.style.display = "block";
                            timeWarning.textContent = "You cannot select a past time today.";
                        } else {
                            timeWarning.style.display = "none";
                        }
                    }
                });

                // --- Update every minute so time restriction always current ---
                setInterval(updateTimeRestriction, 60 * 1000);
            });
            </script>



</body>
</html><?php /**PATH D:\BlueSky\restoran\resources\views/reservation.blade.php ENDPATH**/ ?>