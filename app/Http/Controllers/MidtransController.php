<?php

namespace App\Http\Controllers;

use App\Mail\PaymentFailedMail;
use App\Mail\PaymentSuccessMail;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReservationCreatedMail;


class MidtransController extends Controller
{
    public function __construct()
    {
        // 🔐 Midtrans Configuration
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = ! config('midtrans.is_sandbox'); // sandbox = false
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    /**
     * ✅ Create payment for an Order
     */
    public function createForOrder(Request $request, Order $order)
    {
        $reservation = $order->reservation;

        if (!$reservation) {
            return back()->with('error', 'Reservation not found for this order.');
        }

        // Get total from order table
        $amount = $order->total_price;

        // Create or get existing Payment
        $payment = Payment::firstOrCreate(
            ['order_id' => $order->id],
            [
                'reservation_id' => $reservation->id,
                'amount' => $amount,
                'status' => 'pending',
            ]
        );

        $orderId = 'order-' . $order->id . '-' . time();

        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => (float)$amount,
            ],
            'customer_details' => [
                'name' => $reservation->customer_name ?? 'Guest',
                'email' => $reservation->customer_email ?? 'no-email@example.com',
            ],
            'item_details' => [
                [
                    'id' => 'ORD-' . $order->id,
                    'price' => (float)$amount,
                    'quantity' => 1,
                    'name' => 'Order #' . $order->id,
                ],
            ],
            'callbacks' => [
                'finish' => route('midtrans.finish'),
            ],
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s O'),
                'unit' => 'minute',
                'duration' => 30,
            ],
        ];

        $snapResponse = Snap::createTransaction($params);

        $payment->update([
            'midtrans_order_id' => $orderId,
            'raw_response' => json_encode($snapResponse),
        ]);

        return redirect()->away($snapResponse->redirect_url);
    }

    /**
     * 🔔 Handle Midtrans Notification (Webhook)
     */
    public function notificationHandler(Request $request)
    {
        try {
            \Log::info('Midtrans Notification Received: ', $request->all());

            $notification = new \Midtrans\Notification();

            $transactionStatus = $notification->transaction_status;
            $orderId = $notification->order_id;
            $fraudStatus = $notification->fraud_status ?? null;

            // ✅ Find payment
            $payment = Payment::where('midtrans_order_id', $orderId)->first();
            if (!$payment) {
                \Log::error("Payment not found for order_id: " . $orderId);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            // ✅ Find reservation
            $reservation = Reservation::find($payment->reservation_id);
            if (!$reservation) {
                \Log::error("Reservation not found for payment_id: " . $payment->id);
                return response()->json(['message' => 'Reservation not found'], 404);
            }

            // ✅ Avoid double processing
            if ($payment->status === 'success' || $payment->status === 'failed') {
                \Log::warning("Duplicate notification ignored. Status already final.");
                return response()->json(['message' => 'Already processed'], 200);
            }

            // ✅ Status handling
            if ($transactionStatus === 'capture') {
                if ($fraudStatus === 'challenge') {
                    $payment->status = 'challenge';
                    $reservation->status = 'challenge';
                } else {
                    $payment->status = 'success';
                    $reservation->status = 'confirmed';
                    $this->sendSuccessEmail($reservation, $payment, $transactionStatus);
                }
            } elseif ($transactionStatus === 'settlement') {
                $payment->status = 'failed';
                $reservation->status = 'confirmed';
                $this->sendSuccessEmail($reservation, $payment, $transactionStatus);
            } elseif ($transactionStatus === 'pending') {
                $payment->status = 'pending';
                $reservation->status = 'pending';
            } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
                $payment->status = 'failed';
                $reservation->status = 'failed';
                $this->sendFailedEmail($reservation, $payment, $transactionStatus);
            }

            $payment->save();
            $reservation->save();

            \Log::info("Payment and reservation updated successfully.");
            return response()->json(['message' => 'Notification processed successfully'], 200);

        } catch (\Exception $e) {
            \Log::error('Midtrans Notification Error: ' . $e->getMessage());
            return response()->json(['message' => 'Internal Server Error'], 500);
        }
    }

    // ✅ Email send functions


    private function sendSuccessEmail($reservation, $payment, $transactionStatus)
    {
        if (in_array($transactionStatus, ['capture', 'settlement'])) {
            $payment->update(['status' => 'success']);
            $reservation->update(['status' => 'confirmed']);

            // Send success email only once
            if (empty($payment->email_sent)) {
                Mail::to($reservation->customer_email)
                    ->send(new PaymentSuccessMail($reservation, $payment));

                $payment->update(['email_sent' => true]);
            }
        }
    }

    private function sendFailedEmail($reservation, $payment, $transactionStatus)
    {
        if (in_array($transactionStatus, ['deny', 'cancel', 'expire'])) {
            $payment->update(['status' => 'failed']);
            $reservation->update(['status' => 'cancelled']);

            // Send failed email only once
            if (empty($payment->email_sent)) {
                Mail::to($reservation->customer_email)
                    ->send(new PaymentFailedMail($reservation, $payment));

                $payment->update(['email_sent' => true]);
            }
        }
    }

    public function continuePayment($orderId)
    {
        $reservation = Reservation::findOrFail($orderId);
        $order = $reservation->order; // assuming you have relation Reservation -> Order

        if (!$order) {
            return back()->with('error', 'Order not found for this reservation.');
        }

        // Prepare data for Midtrans
        $payload = [
            'transaction_details' => [
                'order_id' => 'RES-' . $reservation->id . '-' . time(),
                'gross_amount' => (int) $order->total_price,
            ],
            'customer_details' => [
                'name' => $reservation->customer_name,
                'email' => $reservation->customer_email,
            ],
        ];

        $midtrans = new MidtransService();
        $snapToken = $midtrans->createTransaction($payload);

        $snapToken = $midtrans->createTransaction($payload);

        $payment = Payment::updateOrCreate(
            ['reservation_id' => $reservation->id],
            [
                'order_id' => $order->id,
                'midtrans_order_id' => $payload['transaction_details']['order_id'],
                'amount' => $order->total_price,
                'status' => 'pending',
                'payment_url' => $snapToken['snap_redirect_url'] ?? null,
                'raw_response' => $snapToken,
            ]
        );


        return view('payment.continue', [
            'reservation' => $reservation,
            'snapToken' => $snapToken['snap_token'] ?? null,
            'payment' => $payment,
        ]);

    }



    public function finish(Request $request)
    {
        // This method is triggered when user is redirected after finishing payment UI
        $orderId = $request->order_id;

        return redirect()->route('filament.admin.resources.orders.index')
            ->with('success', 'Payment completed! Status will be updated shortly.');
    }


    /**
     * 🎉 When user returns to your app
     */

    public function callback(Request $request)
    {
        $serverKey = config('midtrans.server_key');
        $signatureKey = $request->signature_key;

        // Generate expected signature
        $expectedSignature = hash('sha512',
            $request->order_id .
            $request->status_code .
            $request->gross_amount .
            $serverKey
        );

        // Validate signature
        if ($signatureKey !== $expectedSignature) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Find payment using midtrans_order_id
        $payment = Payment::where('midtrans_order_id', $request->order_id)->first();

        if (!$payment) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        // Update payment status based on transaction_status
        $transactionStatus = $request->transaction_status;
        $fraudStatus = $request->fraud_status;

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'accept') {
                $payment->status = 'success';
            } else {
                $payment->status = 'challenge';
            }
        } elseif ($transactionStatus == 'settlement') {
            $payment->status = 'success';
        } elseif ($transactionStatus == 'pending') {
            $payment->status = 'pending';
        } elseif ($transactionStatus == 'deny' || $transactionStatus == 'cancel' || $transactionStatus == 'expire') {
            $payment->status = 'failed';
        }

        $payment->save();

        // Also update reservation or order status:
        if ($payment->reservation) {
            $payment->reservation->status = $payment->status == 'success' ? 'confirmed' : 'cancelled';
            $payment->reservation->save();
        }

        return response()->json(['message' => 'Callback processed successfully']);
    }



}
