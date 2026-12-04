<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; padding: 24px 12px; background: #FFF7EC; color: #402719; font-family: Poppins, Arial, sans-serif; }
        .card { max-width: 600px; margin: 0 auto; overflow: hidden; border: 1px solid #EADCCB; border-radius: 16px; background: #fff; }
        .header { padding: 20px 24px; background: #402719; }
        .brand { color: #FFA261; font-size: 20px; font-weight: 700; }
        .content { padding: 28px 24px; }
        h1 { margin: 0 0 16px; font-size: 22px; }
        p { color: #334155; font-size: 14px; line-height: 1.6; }
        .detail { margin: 16px 0; padding: 14px; border: 1px solid #EADCCB; border-radius: 10px; background: #FFFBF6; }
        .label { margin-bottom: 4px; color: #705B49; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .value { color: #402719; font-size: 14px; font-weight: 700; overflow-wrap: anywhere; }
        .button { display: inline-block; margin-top: 12px; padding: 13px 20px; border-radius: 8px; background: #8A5032; color: #fff !important; font-size: 14px; font-weight: 700; text-decoration: none; }
        .footer { padding: 16px 24px; border-top: 1px solid #EADCCB; color: #705B49; font-size: 12px; text-align: center; }
        @media (max-width: 420px) { .content { padding: 24px 18px; } .header { padding: 18px; } }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <strong class="brand">LauKita Catering</strong>
        </div>
        <div class="content">
            <h1>Pesananmu sedang dikirim</h1>
            <p>Halo <?php echo e($order->customer_name); ?>, pesanan kateringmu sedang dalam proses pengiriman.</p>
            <div class="detail">
                <div class="label">Nomor Pesanan</div>
                <div class="value"><?php echo e($order->order_number); ?></div>
            </div>
            <div class="detail">
                <div class="label">Alamat Pengiriman</div>
                <div class="value"><?php echo e($order->delivery_address); ?></div>
            </div>
            <div class="detail">
                <div class="label">Jadwal Pengiriman</div>
                <div class="value"><?php echo e($order->delivery_date->translatedFormat('d M Y')); ?>, <?php echo e($order->delivery_time); ?> WIB</div>
            </div>
            <a class="button" href="<?php echo e(route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $order->customer_whatsapp])); ?>">Lihat status pesanan</a>
        </div>
        <div class="footer">
            <strong>LauKita Catering</strong> &middot; Katering Bojonegoro<br>
            Email ini dikirim otomatis. Jangan balas email ini.
        </div>
    </div>
</body>
</html>

<?php /**PATH C:\PROJECT\Katering\resources\views\emails\order-shipped.blade.php ENDPATH**/ ?>