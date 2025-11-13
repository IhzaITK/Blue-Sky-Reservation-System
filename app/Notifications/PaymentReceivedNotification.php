<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Contracts\Queue\ShouldQueue;

class PaymentReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $reservation;
    protected $payment;

    public function __construct($reservation, $payment)
    {
        $this->reservation = $reservation;
        $this->payment = $payment;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Payment Received for #' . $this->reservation->id,
            'body' => 'Rp ' . number_format($this->payment->amount,0,',','.') . ' — ' . ($this->reservation->customer_name ?? ''),
            'url' => route('filament.resources.payments.view', $this->payment->id) ?? null,
            'reservation_id' => $this->reservation->id,
            'payment_id' => $this->payment->id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage($this->toDatabase($notifiable));
    }
}
