<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekap Kebutuhan Bahan <?php echo e($recap['production_date']); ?></title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; color: #0f172a; font-size: 12px; margin: 24px; }
        .header { border-bottom: 2px solid #14532d; padding-bottom: 10px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #cbd5e1; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;color:#14532d;">REKAP KEBUTUHAN BAHAN PRODUKSI</h2>
        <div>Tanggal Produksi: <?php echo e($recap['production_date']); ?> | Total Produksi: <?php echo e($recap['total_boxes']); ?> Kotak (<?php echo e($recap['total_orders']); ?> Pesanan)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Nama Bahan</th>
                <th class="right">Total Kebutuhan</th>
                <th class="right">Stok Tersedia</th>
                <th class="right">Kekurangan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $recap['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e($ing['sku']); ?></td>
                    <td><?php echo e($ing['name']); ?></td>
                    <td class="right"><?php echo e($ing['required_quantity']); ?> <?php echo e($ing['unit']); ?></td>
                    <td class="right"><?php echo e($ing['available_stock']); ?> <?php echo e($ing['unit']); ?></td>
                    <td class="right"><?php echo e($ing['shortage_quantity']); ?> <?php echo e($ing['unit']); ?></td>
                    <td><?php echo e($ing['status_label']); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\pdf\ingredient-recap.blade.php ENDPATH**/ ?>