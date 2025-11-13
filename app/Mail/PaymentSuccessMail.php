<?php

namespace App\Mail;

use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentSuccessMail extends Mailable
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
        // ✅ Embed logo as Base64 (optional)
        $logoPath = public_path('img/logo.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $type = pathinfo($logoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($logoPath);
            $logoBase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }

        // ✅ Generate QR code using QuickChart API (no extra package)
        $qrData = url('/reservation/' . $this->reservation->id);
        $qrUrl = 'https://quickchart.io/qr?text=' . urlencode($qrData) . '&size=250';

        return $this->subject('Payment Successful — ' . config('app.name'))
            ->view('emails.payment_success')
            ->with([
                'reservation' => $this->reservation,
                'payment' => $this->payment,
                'logoBase64' => $logoBase64,
                'qrUrl' => $qrUrl, // 👈 Pass QR image URL to view
            ]);
    }
}
