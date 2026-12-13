<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kebutuhan Bahan <?php echo e($recap['production_date']); ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #402719; font-size: 12px; margin: 24px; }
        .header { border-bottom: 2px solid #D35400; padding-bottom: 10px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #EADCCB; padding: 8px; text-align: left; }
        th { background: #FFF7EC; }
        .right { text-align: right; }
        .summary { margin: 12px 0; border: 1px solid #EADCCB; padding: 10px; background: #FFFCF7; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;color:#8A5032;">LAUKITA · REKAP KEBUTUHAN BAHAN</h2>
        <div>Periode produksi: <?php echo e($recap['production_date']); ?> · Dicetak <?php echo e(now()->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></div>
    </div>

    <div class="summary"><strong><?php echo e(number_format($recap['total_orders'], 0, ',', '.')); ?> pesanan terkonfirmasi</strong> · <?php echo e(number_format($recap['total_boxes'], 0, ',', '.')); ?> kotak · <?php echo e(number_format($recap['total_tumpeng'], 0, ',', '.')); ?> tumpeng</div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Bahan</th>
                <th class="right">Total Kebutuhan</th>
                <th class="right">Stok Gudang</th>
                <th class="right">Kekurangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recap['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($ing['sku']); ?></td>
                    <td><?php echo e($ing['name']); ?></td>
                    <td class="right"><?php echo e(number_format($ing['required_quantity'], 3, ',', '.')); ?> <?php echo e($ing['unit']); ?></td>
                    <td class="right"><?php echo e(number_format($ing['available_stock'], 3, ',', '.')); ?> <?php echo e($ing['unit']); ?></td>
                    <td class="right"><?php echo e(number_format($ing['shortage_quantity'], 3, ',', '.')); ?> <?php echo e($ing['unit']); ?></td>
                    <td><?php echo e($ing['status_label']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" style="text-align:center;padding:18px">Tidak ada pesanan terkonfirmasi pada periode ini.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views/pdf/ingredient-recap.blade.php ENDPATH**/ ?>