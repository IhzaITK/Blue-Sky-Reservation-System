<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Console\Commands\CancelStaleReservations;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Broadcast::channel('reservations', function ($user) {
    return $user && $user->hasAnyRole(['admin','manager','staff']);
});

Artisan::command('inspire', function () {
    $this->comment('Keep pushing forward!');
})->purpose('Display an inspiring quote');

Artisan::command('reservations:cancel-stale', function () {
    Artisan::call(CancelStaleReservations::class);
})->purpose('Cancel stale reservations');
