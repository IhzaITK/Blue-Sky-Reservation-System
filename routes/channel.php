<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Broadcast::channel('reservations', function ($user) {
    return $user && $user->hasAnyRole(['admin','manager','staff']);
});
