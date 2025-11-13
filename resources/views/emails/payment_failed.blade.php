<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Failed</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .container {
            background: #ffffff;
            max-width: 600px;
            margin: 30px auto;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .header {
            background-color: #ff0000ff;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 25px;
        }
        .panel {
            background-color: #e9f9f0;
            border-left: 4px solid #28a745;
            padding: 15px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .footer {
            background-color: #f1f1f1;
            color: #777;
            text-align: center;
            font-size: 12px;
            padding: 15px;
        }
        .button {
            background: #28a745;
            color: #fff !important;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            display: inline-block;
            margin-top: 15px;
        }
        .highlight {
            color: #28a745;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        @if(!empty($logoBase64))
            <img src="data:image/png;base64,{{ $logoBase64 }}" alt="Logo" style="width:120px;height:auto;margin-bottom:10px;">
        @endif
        <h2>{{ config('app.name') }}</h2>
    </div>
    <div class="content">
        <h3>Payment Failed 🎉</h3>
        <p>Dear <strong>{{ $reservation->customer_name }}</strong>,</p>
        <p>We are pleased to inform you that your payment has been Failed</p>

        <div class="panel">
            <h4>Reservation Details</h4>
            <ul>
                <li><strong>Reservation ID:</strong> {{ $reservation->id }}</li>
                <li><strong>Restaurant:</strong> {{ $reservation->restaurant->name ?? 'N/A' }}</li>
                <li><strong>Date:</strong> {{ \Carbon\Carbon::parse($reservation->date)->format('l, d F Y') }}</li>
                <li><strong>Time:</strong> {{ $reservation->time }}</li>
                <li><strong>People:</strong> {{ $reservation->people_count }}</li>
            </ul>

            <h4>Payment Information</h4>
            <ul>
                <li><strong>Order ID:</strong> {{ $payment->midtrans_order_id }}</li>
                <li><strong>Amount Paid:</strong> <span class="highlight">Rp {{ number_format($payment->amount, 0, ',', '.') }}</span></li>
                <li><strong>Payment Type:</strong> {{ strtoupper($payment->payment_type ?? 'Snap') }}</li>
                <li><strong>Status:</strong> <span class="highlight">Failed</span></li>
            </ul>
        </div>

        <p>If you have any questions or changes to your reservation, please contact us at 
        <a href="mailto:reservations@blueskyhotel.com">reservations@blueskyhotel.com</a>.</p>

        <p>We look forward to welcoming you soon!</p>
        <p>Kind regards,<br><strong>{{ config('app.name') }}</strong></p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</div>
</body>
</html>
