<?php
namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use App\Models\Reservation;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;

class NewReservationCreated implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public $reservation;

    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation->load('restaurant');
    }

    public function broadcastOn()
    {
        return new PrivateChannel('reservations');
    }

    public function broadcastAs() { return 'reservation.created'; }

    public function broadcastWith()
    {
        return [
            'id'=>$this->reservation->id,
            'customer_name'=>$this->reservation->customer_name,
            'restaurant'=>$this->reservation->restaurant?->name,
            'date'=>$this->reservation->date?->toDateString(),
            'time'=>$this->reservation->time,
        ];
    }
}
