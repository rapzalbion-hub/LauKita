<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota Pesanan <?php echo e($order->order_number); ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        .header { border-bottom: 2px solid #14532d; padding-bottom: 12px; margin-bottom: 16px; }
        .title { font-size: 18px; font-weight: bold; color: #14532d; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; font-weight: bold; }
        .right { text-align: right; }
        .summary { margin-top: 16px; width: 320px; margin-left: auto; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title"><?php echo e(\App\Models\Setting::getValue('business_name', 'LauKita Catering')); ?></div>
        <div><?php echo e(\App\Models\Setting::getValue('business_address', 'Bojonegoro')); ?> | WA: <?php echo e(\App\Models\Setting::getValue('business_whatsapp', '081234567801')); ?></div>
        <h2 style="margin: 8px 0 0 0;">INVOICE / NOTA PESANAN: <?php echo e($order->order_number); ?></h2>
    </div>

    <p>
        <strong>Pelanggan:</strong> <?php echo e($order->customer_name); ?> (<?php echo e($order->customer_whatsapp); ?>)<br>
        <strong>Alamat Pengiriman:</strong> <?php echo e($order->delivery_address); ?> (<?php echo e($order->delivery_area_name); ?>)<br>
        <strong>Tanggal &amp; Jam Pengiriman:</strong> <?php echo e($order->delivery_date->format('d/m/Y')); ?>, <?php echo e($order->delivery_time); ?> WIB<br>
        <strong>Status Pesanan:</strong> <?php echo e($order->status_label); ?> (<?php echo e($order->payment_status_label); ?>)
    </p>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th class="right">Jumlah</th>
                <th class="right">Harga Satuan</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($item->product_name); ?></td>
                    <td class="right"><?php echo e($item->quantity); ?> <?php echo e($item->unit); ?></td>
                    <td class="right">Rp<?php echo e(number_format((float) $item->unit_price, 0, ',', '.')); ?></td>
                    <td class="right">Rp<?php echo e(number_format((float) $item->subtotal, 0, ',', '.')); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td>Subtotal</td>
            <td class="right">Rp<?php echo e(number_format((float) $order->subtotal, 0, ',', '.')); ?></td>
        </tr>
        <tr>
            <td>Ongkos Kirim</td>
            <td class="right"><?php echo e($order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis'); ?></td>
        </tr>
        <tr>
            <td><strong>Total Pesanan</strong></td>
            <td class="right"><strong>Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></strong></td>
        </tr>
        <tr>
            <td>DP (<?php echo e((int) $order->dp_percentage); ?>%)</td>
            <td class="right">Rp<?php echo e(number_format((float) $order->dp_amount, 0, ',', '.')); ?></td>
        </tr>
        <tr>
            <td>Sudah Dibayar</td>
            <td class="right">Rp<?php echo e(number_format((float) $order->paid_amount, 0, ',', '.')); ?></td>
        </tr>
        <tr>
            <td><strong>Sisa Pelunasan</strong></td>
            <td class="right"><strong>Rp<?php echo e(number_format((float) $order->remaining_amount, 0, ',', '.')); ?></strong></td>
        </tr>
    </table>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\pdf\invoice.blade.php ENDPATH**/ ?>