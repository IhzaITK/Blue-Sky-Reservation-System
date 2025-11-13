<x-filament::page>
    <div class="space-y-6">

        {{-- Reservation Info --}}
        <x-filament::section heading="Reservation Information">
            <dl class="grid grid-cols-2 gap-4">
                <dt>ID</dt>
                <dd>{{ $record->id }}</dd>

                <dt>Customer</dt>
                <dd>{{ $record->customer_name ?? '-' }}</dd>

                <dt>Restaurant</dt>
                <dd>{{ $record->restaurant->name ?? '-' }}</dd>

                <dt>Date</dt>
                <dd>{{ $record->date }}</dd>

                <dt>Time</dt>
                <dd>{{ $record->time }}</dd>

                <dt>People</dt>
                <dd>{{ $record->people_count }}</dd>

                <dt>Status</dt>
                <dd>{{ ucfirst($record->status) }}</dd>
            </dl>
        </x-filament::section>

        {{-- Order Details --}}
        <x-filament::section heading="Order Details">
            @if($record->order && $record->order->menuItems->count())
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 text-left">Menu</th>
                            <th class="px-4 py-2 text-left">Quantity</th>
                            <th class="px-4 py-2 text-left">Price</th>
                            <th class="px-4 py-2 text-left">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach($record->order->menuItems as $item)
                            @php $subtotal = $item->menu->price * $item->quantity; $total += $subtotal; @endphp
                            <tr class="border-t">
                                <td class="px-4 py-2">{{ $item->menu->name }}</td>
                                <td class="px-4 py-2">{{ $item->quantity }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($item->menu->price, 0, ',', '.') }}</td>
                                <td class="px-4 py-2">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                        <tr class="border-t font-bold">
                            <td colspan="3" class="px-4 py-2 text-right">Total</td>
                            <td class="px-4 py-2">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            @else
                <p class="text-gray-500">No order details available.</p>
            @endif
        </x-filament::section>
    </div>
</x-filament::page>
