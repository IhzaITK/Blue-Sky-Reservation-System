<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ReservationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public Reservation $reservation;
    public string $paymentLink;

    public function __construct(Reservation $reservation, string $paymentLink)
    {
        $this->reservation = $reservation;
        $this->paymentLink = $paymentLink;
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

        return $this->subject('Reservation Confirmation')
            ->view('emails.reservations.created-html')
            ->with([
                'reservation' => $this->reservation,
                'logoBase64' => $logoBase64,
                'paymentLink' => $this->paymentLink, // ✅ Pass it to the Blade view
            ]);
    }
}
