<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GardenController;
use App\Http\Controllers\GoldenController;
use App\Http\Controllers\SushiController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\MidtransController;

// ========== PUBLIC ROUTES ==========
Route::get('/', fn() => view('welcome'));

Route::get('/reservation', [ReservationController::class, 'showForm'])->name('reservation.form');
Route::post('/reservation', [ReservationController::class, 'submitForm'])->name('reservation.submit');

Route::get('/golden', [GoldenController::class, 'goldenPalace'])->name('golden.menu');
Route::get('/garden', [GardenController::class, 'gardenRestaurant'])->name('garden.menu');
Route::get('/sushi', [SushiController::class, 'sushiTen'])->name('sushi.menu');
Route::get('/event', [EventController::class, 'index'])->name('event');

// Dynamic API route for menus
Route::get('/reservation/menus/{restaurant}', function($restaurantId) {
    return \App\Models\Menu::where('restaurant_id', $restaurantId)->get(['id', 'name']);
});
Route::get('/api/menus/{restaurant}', function ($restaurantId) {
    return \App\Models\Menu::where('restaurant_id', $restaurantId)->select('id','name','price')->get();
});

// ========== AUTH PROTECTED USER ROUTES ==========
Route::middleware(['auth', 'verified'])->group(function () {

    // Initiate Snap Payment for an Order
    Route::get('/payment/order/{order}', [MidtransController::class, 'createForOrder'])
        ->name('midtrans.create');

    // After payment redirect from Midtrans
    Route::get('/midtrans/finish', [MidtransController::class, 'finish'])
        ->name('midtrans.finish');
});

// ========== MIDTRANS WEBHOOK (IMPORTANT) ==========
// ✅ Midtrans will POST payment status to this endpoint
// ✅ Must disable CSRF because Midtrans is an external service
Route::post('/midtrans/notification', [MidtransController::class, 'notificationHandler'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('midtrans.notification');

Route::get('/payment/finish', function () {
    return view('payment.finish');
})->name('payment.finish');

Route::get('/payment/pending', function () {
    return view('payment.pending');
})->name('payment.pending');

Route::get('/payment/failed', function () {
    return view('payment.failed');
})->name('payment.failed');

Route::post('/reservation/store', [ReservationController::class, 'store'])->name('reservation.store');
Route::get('/api/menus/{restaurant}', [ReservationController::class, 'getMenus']);
Route::get('/payment/continue/{id}', [MidtransController::class, 'continuePayment'])
    ->name('payment.continue');

    