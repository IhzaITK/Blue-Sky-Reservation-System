import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY || 'local_key',
    wsHost: window.location.hostname,
    wsPort: import.meta.env.VITE_WEBSOCKETS_PORT ?? 6001,
    forceTLS: false,
    disableStats: true,
});

window.Echo.private('reservations')
    .listen('.reservation.created', (e) => {
        const msg = `${e.customer_name} — ${e.restaurant} on ${e.date} ${e.time}`;
        // Filament v4 global notifier: `Filament` global exists; fallback to alert.
        if (window.Filament?.notify) {
            Filament.notify('success', msg);
        } else if (window.Filament?.toast) {
            Filament.toast({title:'New Reservation', message: msg, type: 'success'});
        } else {
            alert('New reservation: '+msg);
        }
    });
