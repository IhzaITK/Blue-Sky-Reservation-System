<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Continue Payment - <?php echo e(config('app.name')); ?></title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo e(config('services.midtrans.client_key')); ?>"></script>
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
        .pay-btn {
            display: inline-block;
            background-color: #1e87f0;
            color: #fff;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
            border: none;
            cursor: pointer;
        }
        .pay-btn:hover {
            background-color: #0f6ecd;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2><?php echo e(config('app.name')); ?></h2>
    </div>
    <div class="content">
        <h3>Reservation Payment</h3>
        <p>Dear <strong><?php echo e($reservation->customer_name); ?></strong>,</p>
        <p>Your reservation is ready for payment. Please review your details below:</p>

        <div class="panel">
            <h4>Reservation Details</h4>
            <ul>
                <li><strong>ID:</strong> <?php echo e($reservation->id); ?></li>
                <li><strong>Restaurant:</strong> <?php echo e($reservation->restaurant->name ?? 'N/A'); ?></li>
                <li><strong>Date:</strong> <?php echo e($reservation->date); ?></li>
                <li><strong>Time:</strong> <?php echo e($reservation->time); ?></li>
                <li><strong>People:</strong> <?php echo e($reservation->people_count); ?></li>
                <li><strong>Status:</strong> <?php echo e(ucfirst($reservation->status)); ?></li>
                <li><strong>Total Amount:</strong> Rp <?php echo e(number_format($payment->amount, 0, ',', '.')); ?></li>
            </ul>

            <div style="text-align:center; margin-top:20px;">
                <button id="pay-button" class="pay-btn">Pay Now</button>
            </div>

            <p style="margin-top:20px;">If you already paid, you can safely ignore this message.</p>
        </div>

        <p>Kind regards,<br><strong><?php echo e(config('app.name')); ?></strong></p>
    </div>
    <div class="footer">
        &copy; <?php echo e(date('Y')); ?> <?php echo e(config('app.name')); ?>. All rights reserved.
    </div>
</div>

<script>
    const payButton = document.getElementById('pay-button');
    const snapToken = <?php echo json_encode($snapToken, 15, 512) ?>;

    if (!snapToken) {
        alert('Error: Missing payment token.');
    }

    payButton.addEventListener('click', function () {
        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                alert('Payment successful!');
                window.location.href = '/';
            },
            onPending: function (result) {
                alert('Payment is pending.');
                console.log(result);
            },
            onError: function (result) {
                alert('Payment failed.');
                console.error(result);
            },
            onClose: function () {
                alert('You closed the payment popup without finishing the payment.');
            }
        });
    });
</script>
</body>
</html>
<?php /**PATH D:\BlueSky\restoran\resources\views/payment/continue.blade.php ENDPATH**/ ?>