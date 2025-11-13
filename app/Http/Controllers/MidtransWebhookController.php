<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = ! config('midtrans.is_sandbox');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function handle(Request $request)
    {
        // Use Midtrans Notification helper to parse
        $notification = new Notification();

        $transactionStatus = $notification->transaction_status ?? $request->input('transaction_status');
        $fraudStatus = $notification->fraud_status ?? $request->input('fraud_status');
        $orderId = $notification->order_id ?? $request->input('order_id');

        // Find payment by midtrans order id
        $payment = Payment::where('midtrans_order_id', $orderId)->first();

        if (! $payment) {
            // Optionally log or attempt to find by order id pattern
            \Log::warning("Midtrans webhook: payment not found for order_id: {$orderId}");
            return response()->json(['message' => 'Payment not found'], 404);
        }

        // Save raw response
        $payment->raw_response = array_merge($payment->raw_response ?? [], $request->all());
        $payment->save();

        // Map midtrans statuses to local
        $newStatus = $payment->status;

        switch ($transactionStatus) {
            case 'capture':
                if ($fraudStatus === 'challenge') {
                    $newStatus = 'pending';
                } else {
                    $newStatus = 'paid';
                }
                break;
            case 'settlement':
                $newStatus = 'paid';
                break;
            case 'pending':
                $newStatus = 'pending';
                break;
            case 'deny':
                $newStatus = 'failed';
                break;
            case 'cancel':
            case 'expire':
                $newStatus = 'failed';
                break;
            default:
                $newStatus = $payment->status;
        }

        $payment->update(['status' => $newStatus]);

        // Update reservation based on payment status
        $reservation = $payment->reservation;

        if ($newStatus === 'paid') {
            $reservation->markPaid();
        } elseif (in_array($transactionStatus, ['cancel','expire','deny'])) {
            $reservation->markCancelled();
        }

        return response()->json(['message' => 'ok']);
    }
}
