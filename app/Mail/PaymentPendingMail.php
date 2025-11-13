<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentPendingMail extends Mailable
{
    use Queueable, SerializesModels;

    public $reservation;
    public $payment;

    public function __construct(Reservation $reservation, Payment $payment)
    {
        $this->reservation = $reservation;
        $this->payment = $payment;
    }

    public function build()
    {
        $logoPath = public_path('img/logo.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        return $this->subject('Payment Successful — ' . config('app.name'))
            ->view('emails.payment_success')
            ->with([
                'reservation' => $this->reservation,
                'payment' => $this->payment,
                'logoBase64' => $logoBase64,
            ]);
    }
}
