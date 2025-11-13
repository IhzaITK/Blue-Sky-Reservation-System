<?php

// app/Services/MidtransService.php
namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\CoreApi;
use Midtrans\Notification;
use Illuminate\Support\Str;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isSanitized = true;
        Config::$is3ds = true;
        Config::$isProduction = ! config('services.midtrans.is_sandbox', true);
    }

    /**
     * Create a Snap token (for card/redirect) or create charge for QRIS
     *
     * $type = 'snap' or 'qris'
     */
    public function createTransaction(array $payload, string $type = 'snap'): array
    {
        if ($type === 'snap') {
            // $payload must contain 'transaction_details' and optionally 'customer_details'
            $snapResponse = Snap::getSnapToken($payload);
            return [
                'type' => 'snap',
                'snap_token' => $snapResponse, // it's a plain string token
                'snap_redirect_url' => "https://app.sandbox.midtrans.com/snap/v2/vtweb/{$snapResponse}",
                'raw' => $snapResponse,
            ];

        }

        // For Charge (QRIS)
        $chargeResponse = CoreApi::charge($payload);
        return [
            'type' => $type,
            'raw' => $chargeResponse,
        ];
    }

    /**
     * Build basic transaction payload
     */
    public function buildTransactionPayload(string $orderId, int $amount, array $customer = [])
    {
        return [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $amount, // in IDR
            ],
            'customer_details' => $customer,
        ];
    }

    /**
     * Validate notification signature for Core API charge notifications.
     * Midtrans expected signature: sha512(order_id + status_code + gross_amount + server_key)
     */
    public function validateSignature(array $payload, string $signatureKey): bool
    {
        $order_id = $payload['order_id'] ?? '';
        $status_code = $payload['status_code'] ?? '';
        $gross_amount = $payload['gross_amount'] ?? '';
        $server_key = config('services.midtrans.server_key');
        $expected = hash('sha512', $order_id . $status_code . $gross_amount . $server_key);
        return hash_equals($expected, $signatureKey);
    }
}
