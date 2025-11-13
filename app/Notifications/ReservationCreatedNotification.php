<?php

namespace App\Notifications;

use App\Models\Reservation;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Actions\Action;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class ReservationCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reservation $reservation) {}

    public function via($notifiable): array
    {
        // Store in DB so it appears in the Filament bell
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'reservation_id' => $this->reservation->id,
            'restaurant'     => optional($this->reservation->restaurant)->name,
            'customer'       => $this->reservation->customer_name,
            'date'           => $this->reservation->date,
            'time'           => $this->reservation->time,
        ];
    }

    /**
     * Send Filament-style notification to panel.
     */
    public function sendToFilament($notifiable): void
    {
        // Dynamically detect which panel is being used
        $panelId = filament()->getCurrentPanel()?->getId() ?? 'admin';

        // Fallback to admin reservation view if other panel doesn't have it
        $routeName = "filament.{$panelId}.resources.reservations.view";
        if (!\Route::has($routeName)) {
            $routeName = 'filament.admin.resources.reservations.view';
        }

        $url = route($routeName, ['record' => $this->reservation->id]);

        // ✅ Must call ->sendToDatabase($notifiable)
        FilamentNotification::make()
            ->title('New Reservation Created')
            ->body("{$this->reservation->customer_name} booked a table at {$this->reservation->restaurant->name} on {$this->reservation->date} at {$this->reservation->time}.")
            ->icon('heroicon-o-calendar')
            ->success()
            ->actions([
                Action::make('View Reservation')
                    ->button()
                    ->url($url),
            ])
            ->sendToDatabase($notifiable); // ✅ send it!
    }
}
