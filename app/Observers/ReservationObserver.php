<?php

namespace App\Observers;

use App\Models\Reservation;
use App\Models\Customer;
use App\Mail\ReservationCreatedMail;
use Illuminate\Support\Facades\Mail;

class ReservationObserver
{
    /**
     * Handle events after a reservation is created.
     */
    public function created(Reservation $reservation)
    {
        // Insert new customer
        Customer::create([
            'name' => $reservation->customer_name,
            'email' => $reservation->customer_email,
            'phone' => null,
        ]);

        $paymentLink = url("/payment/continue/{$reservation->id}");


        // Send confirmation email
        try {
            if ($reservation->customer_email) {
                Mail::to($reservation->customer_email)
                    ->send(new ReservationCreatedMail($reservation, $paymentLink));
            }
        } catch (\Exception $e) {
            \Log::error('Failed to send reservation email: ' . $e->getMessage());
        }
    }
}
