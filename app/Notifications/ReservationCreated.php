<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Reservation;

class ReservationCreatesd extends Notification
{
    use Queueable;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    public function via($notifiable)
    {
        return ['mail']; // 👈 Send via email
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Reservation at Blue Sky Hotel')
            ->greeting('Hello ' . $this->reservation->customer_name . '!')
            ->line('Thank you for your reservation at ' . $this->reservation->restaurant->name . '.')
            ->line('Date: ' . $this->reservation->date)
            ->line('Time: ' . $this->reservation->time)
            ->line('Number of People: ' . $this->reservation->people_count)
            ->line('Status: ' . ucfirst($this->reservation->status))
            ->action('View Your Reservation', url('/reservations/' . $this->reservation->id))
            ->line('We look forward to serving you!');
    }
}
