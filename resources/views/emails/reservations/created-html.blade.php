<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reservation Confirmation</title>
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
            background-color: #004aad;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 25px;
        }
        .panel {
            background-color: #eef4ff;
            border-left: 4px solid #004aad;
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
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        @if(!empty($logoBase64))
            <img src="https://drive.google.com/file/d/1422mpyz8fmDezIxUKSYqHEa7q1NQ10BK/view?usp=sharing" alt="Logo" style="width:120px;height:auto;margin-bottom:10px;">
        @endif
        <h2>{{ config('app.name') }}</h2>
    </div>
    <div class="content">
        <h3>Reservation Confirmation</h3>
        <p>Dear <strong>{{ $reservation->customer_name }}</strong>,</p>
        <p>Thank you for your reservation!</p>

        <div class="panel">
            <h4>Reservation Details</h4>
            <ul>
                <li><strong>ID:</strong> {{ $reservation->id }}</li>
                <li><strong>Restaurant:</strong> {{ $reservation->restaurant->name ?? 'N/A' }}</li>
                <li><strong>Date:</strong> {{ $reservation->date }}</li>
                <li><strong>Time:</strong> {{ $reservation->time }}</li>
                <li><strong>People:</strong> {{ $reservation->people_count }}</li>
                <li><strong>Status:</strong> {{ ucfirst($reservation->status) }}</li>
                <li><strong>Payment:</strong> {{ $reservation->payment_id ? 'Paid' : 'Not yet paid' }}</li>
            </ul>
            <p>Please confirm your reservation and complete payment using the link below:</p>

            <p style="text-align:center;">
                <a href="{{ url('/payment/continue/' . $reservation->id) }}" style="background:#1e87f0;color:white;padding:12px 24px;border-radius:6px;text-decoration:none;">
                    Confirm & Pay Now
                </a>
            </p>
            <p>If you already paid, you can ignore this message.</p>
            <p>We look forward to serving you!</p>
        <p>Kind regards,<br><strong>{{ config('app.name') }}</strong></p>
        </div>

        <p>We look forward to serving you!</p>
        <p>Kind regards,<br><strong>{{ config('app.name') }}</strong></p>
    </div>
    <div class="footer">
        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</div>
</body>
</html>
