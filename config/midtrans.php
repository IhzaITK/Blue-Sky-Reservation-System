<?php
return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    'is_sandbox'  => filter_var(env('MIDTRANS_IS_SANDBOX', true), FILTER_VALIDATE_BOOLEAN),
    'finish_redirect_url' => env('MIDTRANS_FINISH_REDIRECT_URL', 'http://localhost:8000/payment/finish'),
    'unfinish_redirect_url' => env('MIDTRANS_UNFINISH_REDIRECT_URL', 'http://localhost:8000/payment/unfinish'),
    'error_redirect_url' => env('MIDTRANS_ERROR_REDIRECT_URL', 'http://localhost:8000/payment/error'),
    'notification_url' => env('MIDTRANS_NOTIFICATION_URL', 'http://your-domain.com/midtrans/notification'),

];
