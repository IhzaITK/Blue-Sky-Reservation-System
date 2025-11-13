<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Receipt #<?php echo e($order->id); ?></title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; margin: 20px; }
        h2, h3 { margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f3f3f3; }
        .total { text-align: right; font-weight: bold; }
        .footer { margin-top: 30px; font-size: 12px; text-align: center; color: #777; }
    </style>
</head>
<body>
    <h2>Receipt - Order #<?php echo e($order->id); ?></h2>

    <p><strong>Restaurant:</strong> <?php echo e($order->reservation->restaurant->name ?? '-'); ?></p>
    <p><strong>Reservation ID:</strong> <?php echo e($order->reservation_id); ?></p>
    <p><strong>Date:</strong> <?php echo e($order->created_at->format('d M Y H:i')); ?></p>

    <h3>Order Details</h3>
    <table>
        <thead>
            <tr>
                <th>Menu Item</th>
                <th>Qty</th>
                <th>Price (IDR)</th>
                <th>Total (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($detail->menu->name ?? '-'); ?></td>
                    <td><?php echo e($detail->quantity); ?></td>
                    <td><?php echo e(number_format($detail->price, 0, ',', '.')); ?></td>
                    <td><?php echo e(number_format($detail->total_price, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="total">Grand Total</td>
                <td class="total"><?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Thank you for your order!</p>
    </div>
</body>
</html>
<?php /**PATH D:\BlueSky\restoran\resources\views/exports/order-receipt.blade.php ENDPATH**/ ?>