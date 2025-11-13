<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Filament\Resources\Reservations\ReservationResource;
use App\Mail\ReservationCreatedMail;
use App\Models\Customer;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Mail;


class CreateReservation extends CreateRecord
{
    protected static string $resource = ReservationResource::class;

    protected function afterCreate(): void
    {
        $reservation = $this->record;

        // Get the existing order (already created by Reservation::created)
        $order = $reservation->order;
        $totalAmount = $order->total_price ?? 0;

        // ✅ Midtrans Snap Payment Request
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = !config('midtrans.is_sandbox');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $payload = [
            'transaction_details' => [
                'order_id'     => 'ORDER-' . $order->id . '-' . time(),
                'gross_amount' => $totalAmount,
            ],
            'customer_details' => [
                'name' => $reservation->customer_name,
                'email'      => $reservation->customer_email,
                'phone'      => $reservation->customer_phone,
            ],
        ];
        

        $snapTransaction = \Midtrans\Snap::createTransaction($payload);

        // ✅ Create Payment
        $payment = $reservation->payment()->create([
            'midtrans_order_id' => $payload['transaction_details']['order_id'],
            'amount'            => $totalAmount,
            'status'            => 'pending',
            'payment_type'      => 'snap',
            'payment_url'       => $snapTransaction->redirect_url,
            'raw_response'      => $snapTransaction,
        ]);

        // ✅ Attach payment to order
        $order->update(['payment_id' => $payment->id]);

        // ✅ Send Email
        \Mail::to($reservation->customer_email)->send(
            new ReservationCreatedMail($reservation, $payment->payment_url)
        );
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Always create a new customer — never check existing
        $customer = \App\Models\Customer::create([
            'name' => $data['customer_name'] ?? null,
            'email' => $data['customer_email'] ?? null,
            'phone' => $data['customer_phone'] ?? null,
        ]);

        // Assign the new customer ID to the reservation
        $data['customer_id'] = $customer->id;

        return $data;
    }


}
