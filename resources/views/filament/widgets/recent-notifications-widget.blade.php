<x-filament::section>
    <x-slot name="heading">
        Recent Notifications
    </x-slot>

    @if($notifications->isEmpty())
        <div class="text-sm text-gray-500">
            No notifications yet.
        </div>
    @else
        <ul class="divide-y divide-gray-200">
            @foreach($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $reservationId = $data['reservation_id'] ?? null;
                    $restaurant = $data['restaurant'] ?? 'Unknown Restaurant';
                    $customer = $data['customer'] ?? 'Unknown Customer';
                    $date = $data['date'] ?? null;
                    $time = $data['time'] ?? null;

                    // Build Filament admin route for reservation
                    $url = $reservationId
                        ? route('filament.admin.resources.reservations.view', ['record' => $reservationId])
                        : null;
                @endphp

                <li class="py-3">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-semibold text-gray-800">
                                {{ $customer }} made a reservation
                            </p>
                            <p class="text-sm text-gray-600">
                                {{ $restaurant }} – {{ $date }} at {{ $time }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        @if($url)
                            <a href="{{ $url }}"
                               class="inline-flex items-center text-xs bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-md px-3 py-1 transition">
                                View
                            </a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-filament::section>
