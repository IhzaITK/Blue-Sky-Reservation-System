<?php

namespace App\Http\Controllers;

use App\Mail\PaymentFailedMail;
use App\Mail\PaymentPendingMail;
use App\Mail\PaymentSuccessMail;
use App\Models\Reservation;
use App\Models\Payment;
use App\Services\MidtransService;
use Filament\Actions\Action;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Notification;
use App\Notifications\PaymentReceivedNotification;

class PaymentController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Create payment for a reservation.
     * Uses reservation->order->total_price as amount
     */
    public function create(Request $request, Reservation $reservation)
    {
        $order = $reservation->order;
        if (!$order) {
            return response()->json(['error' => 'Reservation has no order'], 422);
        }

        // ✅ FIXED: use correct total field
        $amount = (int) $order->total_price;

        if ($amount <= 0) {
            return response()->json(['error' => 'Invalid order total amount'], 422);
        }

        $orderId = Payment::generateMidtransOrderId($reservation->id, $order->id);

        // Persist initial payment record
        $payment = Payment::create([
            'payment_type' => $request->input('payment_type', 'qris'),
            'status' => 'pending',
            'midtrans_order_id' => $orderId,
            'order_id' => $order->id,
            'reservation_id' => $reservation->id,
            'amount' => $amount,
            'expires_at' => Carbon::now()->addMinutes(config('services.midtrans.payment_timeout_minutes', 30)),
        ]);

        // Build payload
        $customer = [
            'name' => $reservation->customer_name,
            'email' => $reservation->customer_email,
        ];
        $payload = $this->midtrans->buildTransactionPayload($orderId, $amount, $customer);

        // SNAP payment type (popup)
        if ($payment->payment_type === 'snap') {
            $resp = $this->midtrans->createTransaction($payload, 'snap');
            $payment->update([
                'raw_response' => $resp['raw'],
                'midtrans_transaction_id' => $resp['raw']['transaction_id'] ?? null,
            ]);

            return response()->json([
                'type' => 'snap',
                'snap_token' => $resp['snap_token'] ?? null,
                'redirect_url' => $resp['snap_redirect_url'] ?? null,
                'payment_id' => $payment->id,
            ]);
        }

        // QRIS payment type
        $payload['payment_type'] = 'qris';
        $payload['qris'] = ['acquirer' => 'gpn'];

        $resp = $this->midtrans->createTransaction($payload, 'qris');

        $payment->update([
            'raw_response' => $resp['raw'],
            'midtrans_transaction_id' => $resp['raw']['transaction_id'] ?? null,
            'midtrans_va_number' => $resp['raw']['qris']['qr_string'] ?? ($resp['raw']['actions'][0]['url'] ?? null),
        ]);

        return response()->json([
            'type' => 'qris',
            'qr_string' => $resp['raw']['qris']['qr_string'] ?? null,
            'qr_image_base64' => $resp['raw']['qris']['qr_image'] ?? null,
            'payment_id' => $payment->id,
            'raw' => $resp['raw'],
        ]);
    }

    /**
     * View payment page (optional) - show QR or snap token page
     */
    public function viewPayment(Reservation $reservation)
    {
        $payment = $reservation->payment;
        return view('payments.view', compact('reservation', 'payment'));
    }

    /**
     * Handle Midtrans webhook/notification
     */
    public function notification(Request $request)
    {
        $payload = $request->all();
        $signature_key = $request->header('X-Callback-Signature') ?? $request->input('signature_key') ?? null;

        $isValid = true;
        if ($signature_key) {
            $isValid = $this->midtrans->validateSignature($payload, $signature_key);
        }

        if (!$isValid) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $midOrderId = $payload['order_id'] ?? null;
        $payment = Payment::where('midtrans_order_id', $midOrderId)->first();

        if (!$payment) {
            Log::warning('Midtrans notification: payment not found', $payload);
            return response()->json(['message' => 'payment not found'], 200);
        }

        $txStatus = $payload['transaction_status'] ?? null;
        $reservation = $payment->reservation;

        // Normalize and update DB status
        switch ($txStatus) {
            case 'capture':
            case 'settlement':
            case 'success':
                $payment->status = 'paid';
                if ($reservation) {
                    $reservation->update(['status' => 'confirmed']);
                }
                if ($payment->order) {
                    $payment->order->update(['status' => 'paid']);
                }
                break;

            case 'pending':
                $payment->status = 'pending';
                if ($reservation) {
                    $reservation->update(['status' => 'pending']);
                }
                break;

            case 'deny':
            case 'cancel':
            case 'expire':
                $payment->status = 'failed';
                if ($reservation) {
                    $reservation->update(['status' => 'cancelled']);
                }
                break;

            default:
                $payment->status = 'unknown';
                
        }

        $payment->raw_response = $payload;
        $payment->save();

        // ✅ Send email only once
        if (empty($payment->email_sent)) {
            try {
                if ($payment->status === 'paid') {
                    Mail::to($reservation->customer_email)
                        ->send(new PaymentSuccessMail($reservation, $payment));

                    // 🔔 Send admin notification
                    $admins = \App\Models\User::where('is_admin', true)->get();
                    foreach ($admins as $admin) {
                        Notification::make()
                            ->title('Payment Received')
                            ->body("Reservation #{$reservation->id} has been paid successfully by {$reservation->customer_name}.")
                            ->success()
                            ->actions([
                                Action::make('View Payment')
                                    ->url(route('filament.admin.resources.payments.view', $payment))
                                    ->button()
                            ]);
                        Notification::send($admins, new PaymentReceivedNotification($reservation, $payment));

                    }

                } elseif ($payment->status === 'pending') {
                    Mail::to($reservation->customer_email)
                        ->send(new PaymentPendingMail($reservation, $payment));
                } elseif ($payment->status === 'failed') {
                    Mail::to($reservation->customer_email)
                        ->send(new PaymentFailedMail($reservation, $payment));
                }

                $payment->update(['email_sent' => true]);
            } catch (\Throwable $e) {
                Log::error('Failed to send payment email: ' . $e->getMessage());
            }
        }

        return response()->json(['message' => 'ok'], 200);
    }

    public function continuePayment($reservationId)
    {
        $reservation = \App\Models\Reservation::findOrFail($reservationId);

        // If already paid, redirect to success page
        if ($reservation->payment_status === 'paid') {
            return redirect()->route('payment.success');
        }

        // Create or retrieve Snap token again
        if (!$reservation->snap_token) {
            $midtrans = app(\App\Services\MidtransService::class);

            // prepare params array for Midtrans
            $params = [
                'transaction_details' => [
                    'order_id' => 'RES-' . $reservation->id,
                    'gross_amount' => $reservation->grand_total,
                ],
                'customer_details' => [
                    'name' => $reservation->customer_name,
                    'email' => $reservation->customer_email,
                    'phone' => $reservation->customer_phone,
                ],
            ];

            $token = $midtrans->createTransaction($params);

            $reservation->snap_token = $token;
            $reservation->save();
        }


        return view('payment.continue', [
            'reservation' => $reservation,
            'snapToken' => $reservation->snap_token,
            'clientKey' => config('midtrans.client_key'),
        ]);
    }

}
