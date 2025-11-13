@extends('layouts.app')
@section('content')
<h2>Payment for Reservation #{{ $reservation->id }}</h2>
@if($payment)
    <p>Status: {{ $payment->status }}</p>
    @if($payment->midtrans_va_number)
        <p>Scan this QR or use VA: </p>
        {{-- If midtrans gives a qr_image as base64 --}}
        @if(isset($payment->raw_response['qris']['qr_image']))
            <img src="data:image/png;base64,{{ $payment->raw_response['qris']['qr_image'] }}" alt="QR">
        @else
            <pre>{{ $payment->midtrans_va_number }}</pre>
        @endif
    @endif
@else
    <p>No payment created yet. <a href="{{ route('reservations.payments.create', $reservation) }}" onclick="event.preventDefault(); fetch(this.href, { method: 'POST' }).then(r=>r.json()).then(console.log)">Create payment</a></p>
@endif
@endsection
