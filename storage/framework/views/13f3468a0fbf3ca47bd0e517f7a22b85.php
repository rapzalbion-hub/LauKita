<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan <?php echo e(strtoupper($reportType)); ?> LauKita Catering</title>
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
        <h2 style="margin:0;color:#14532d;"><?php echo e(\App\Models\Setting::getValue('business_name', 'LauKita Catering')); ?> - LAPORAN <?php echo e(strtoupper(str_replace('_', ' ', $reportType))); ?></h2>
        <div>Periode: <?php echo e($startDate); ?> s/d <?php echo e($endDate); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Komponen Keuangan</th>
                <th class="right">Nominal (IDR)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penjualan Produk (Accrual)</td>
                <td class="right">Rp<?php echo e(number_format($financeSummary['product_sales_revenue'], 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>HPP Produk Terjual</td>
                <td class="right">Rp<?php echo e(number_format($financeSummary['total_hpp_sold'], 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td><strong>Laba Kotor</strong></td>
                <td class="right"><strong>Rp<?php echo e(number_format($financeSummary['gross_profit'], 0, ',', '.')); ?></strong></td>
            </tr>
            <tr>
                <td>Biaya Operasional Non-Bahan</td>
                <td class="right">Rp<?php echo e(number_format($financeSummary['operational_expenses'], 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td><strong>Laba Bersih Operasional</strong></td>
                <td class="right"><strong>Rp<?php echo e(number_format($financeSummary['net_operating_profit'], 0, ',', '.')); ?></strong></td>
            </tr>
            <tr>
                <td>Pembayaran Diterima (DP + Pelunasan)</td>
                <td class="right">Rp<?php echo e(number_format($financeSummary['total_cash_received'], 0, ',', '.')); ?></td>
            </tr>
            <tr>
                <td>Total Refund</td>
                <td class="right">Rp<?php echo e(number_format($financeSummary['total_refunds'], 0, ',', '.')); ?></td>
            </tr>
        </tbody>
    </table>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\pdf\report.blade.php ENDPATH**/ ?>