<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Keuangan - Laporan Laba Rugi & Cashflow','subtitle' => 'Perhitungan akuntansi Accrual (Laba Kotor & Laba Bersih) serta Cashflow tanpa double counting.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Keuangan - Laporan Laba Rugi & Cashflow','subtitle' => 'Perhitungan akuntansi Accrual (Laba Kotor & Laba Bersih) serta Cashflow tanpa double counting.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <form method="GET" action="<?php echo e(route('owner.finance.index')); ?>" class="flex flex-wrap items-center gap-2">
            <label for="fin-start" class="sr-only">Dari Tanggal</label>
            <input type="date" id="fin-start" name="start_date" value="<?php echo e($startDate); ?>" class="input-catering py-1.5 text-xs">
            <span class="text-xs font-bold text-slate-600">s/d</span>
            <label for="fin-end" class="sr-only">Sampai Tanggal</label>
            <input type="date" id="fin-end" name="end_date" value="<?php echo e($endDate); ?>" class="input-catering py-1.5 text-xs">
            <button type="submit" class="btn-forest py-1.5 px-3.5 text-xs">Filter Periode</button>
        </form>
     <?php $__env->endSlot(); ?>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Card Laporan Laba Rugi sesuai Prototype Keuangan - Laporan Laba Rugi -->
        <div class="lg:col-span-6 space-y-6">
            <div class="card-surface p-6 sm:p-7">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Laporan Laba Rugi (Accrual)</span>
                        <h2 class="text-xl font-extrabold text-slate-900">Laporan Laba Rugi</h2>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-bold text-slate-800">
                        <?php echo e(\Carbon\Carbon::parse($startDate)->translatedFormat('d M')); ?> - <?php echo e(\Carbon\Carbon::parse($endDate)->translatedFormat('d M Y')); ?>

                    </span>
                </div>

                <dl class="mt-5 space-y-3.5 text-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">Penjualan Produk (<?php echo e($summary['total_boxes_sold']); ?> box)</dt>
                        <dd class="text-base font-extrabold text-slate-900 tabular-nums">
                            Rp<?php echo e(number_format($summary['product_sales_revenue'], 0, ',', '.')); ?>

                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">HPP Produk Terjual (Snapshot Resep)</dt>
                        <dd class="text-base font-bold text-slate-800 tabular-nums">
                            Rp<?php echo e(number_format($summary['total_hpp_sold'], 0, ',', '.')); ?>

                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <dt class="font-extrabold text-slate-900">Laba Kotor (Penjualan &minus; HPP)</dt>
                        <dd class="text-lg font-extrabold text-slate-900 tabular-nums">
                            Rp<?php echo e(number_format($summary['gross_profit'], 0, ',', '.')); ?>

                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">Biaya Operasional (Gas, Transport, Gaji, dll)</dt>
                        <dd class="text-base font-bold text-slate-800 tabular-nums">
                            Rp<?php echo e(number_format($summary['operational_expenses'], 0, ',', '.')); ?>

                        </dd>
                    </div>

                    <!-- Highlight Hijau Laba Bersih sesuai Prototype -->
                    <div class="flex items-center justify-between rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3.5">
                        <dt class="text-base font-extrabold text-forest-950">Laba Bersih</dt>
                        <dd class="text-xl font-extrabold text-forest-800 tabular-nums">
                            Rp<?php echo e(number_format($summary['net_operating_profit'], 0, ',', '.')); ?>

                        </dd>
                    </div>
                </dl>

                <!-- Grafik Batang Laba/Penjualan Harian sesuai Prototype -->
                <div class="mt-6 h-52 relative">
                    <canvas id="financeProfitBarChart" aria-label="Grafik Laba Rugi Mingguan" role="img"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pemisahan Nilai Pesanan vs Cashflow Diterima (DP, Pelunasan, Refund, Piutang) -->
        <div class="lg:col-span-6 space-y-6">
            <div class="card-surface p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Arus Kas Aktual (Cashflow)</span>
                <h2 class="text-lg font-extrabold text-slate-900">Rincian Kas Masuk, Piutang &amp; Refund</h2>
                <p class="text-xs text-slate-600">DP dan Pelunasan dicatat terpisah dan tidak dihitung ganda sebagai penjualan.</p>

                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Total Nilai Pesanan ( + Ongkir)</dt>
                        <dd class="mt-1 text-lg font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($summary['total_order_value'], 0, ',', '.')); ?></dd>
                    </div>
                    <div class="rounded-xl border border-emerald-300 bg-emerald-50/70 p-3.5">
                        <dt class="text-xs font-bold text-emerald-950">Pembayaran Diterima (Verified)</dt>
                        <dd class="mt-1 text-lg font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format($summary['total_cash_received'], 0, ',', '.')); ?></dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Penerimaan DP 50%</dt>
                        <dd class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($summary['dp_received'], 0, ',', '.')); ?></dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Penerimaan Pelunasan</dt>
                        <dd class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($summary['pelunasan_received'], 0, ',', '.')); ?></dd>
                    </div>
                    <div class="rounded-xl border border-amber-300 bg-amber-50/60 p-3.5">
                        <dt class="text-xs font-bold text-amber-950">Sisa Piutang Pelanggan</dt>
                        <dd class="mt-1 text-base font-extrabold text-amber-900 tabular-nums">Rp<?php echo e(number_format($summary['customer_receivables'], 0, ',', '.')); ?></dd>
                    </div>
                    <div class="rounded-xl border border-red-200 bg-red-50/60 p-3.5">
                        <dt class="text-xs font-bold text-red-900">Total Refund Pembatalan</dt>
                        <dd class="mt-1 text-base font-extrabold text-red-800 tabular-nums">Rp<?php echo e(number_format($summary['total_refunds'], 0, ',', '.')); ?></dd>
                    </div>
                </dl>

                <div class="mt-4 border-t border-slate-200 pt-4 flex items-center justify-between text-sm">
                    <span class="font-bold text-slate-700">Penerimaan per Metode:</span>
                    <span class="text-xs font-semibold text-slate-700 tabular-nums">
                        Transfer: Rp<?php echo e(number_format($summary['cash_by_method']['transfer_bank'], 0, ',', '.')); ?> |
                        QRIS: Rp<?php echo e(number_format($summary['cash_by_method']['qris'], 0, ',', '.')); ?> |
                        Tunai: Rp<?php echo e(number_format($summary['cash_by_method']['tunai'], 0, ',', '.')); ?>

                    </span>
                </div>
            </div>

            <!-- Riwayat Pembayaran Masuk Terbaru -->
            <div class="card-surface p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Transaksi Pembayaran Terbaru</h3>
                    <a href="<?php echo e(route('owner.reports.index', ['type' => 'pembayaran'])); ?>" class="text-xs font-bold text-forest-800 underline">Laporan Lengkap</a>
                </div>
                <div class="mt-3 divide-y divide-slate-200 text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $recentPayments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between py-2.5">
                            <div>
                                <span class="font-bold text-slate-900"><?php echo e($pay->payment_number); ?></span>
                                <span class="text-slate-600">&bull; <?php echo e($pay->order?->order_number); ?> (<?php echo e(strtoupper($pay->transaction_type)); ?>)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format((float) $pay->amount, 0, ',', '.')); ?></span>
                                <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $pay->verification_status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pay->verification_status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="py-4 text-slate-600">Belum ada pembayaran.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('financeProfitBarChart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            const bars = <?php echo json_encode($dailyBars, 15, 512) ?>;
            new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: bars.map(b => b.label),
                    datasets: [
                        {
                            label: 'Penjualan',
                            data: bars.map(b => b.revenue),
                            backgroundColor: '#2E7D32',
                            borderRadius: 6
                        },
                        {
                            label: 'Laba Kotor',
                            data: bars.map(b => b.gross_profit),
                            backgroundColor: '#A5D6A7',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(val) {
                                    return 'Rp' + Number(val).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $attributes = $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__attributesOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7)): ?>
<?php $component = $__componentOriginal895f6ef515592ffd4805667c75b9d7a7; ?>
<?php unset($__componentOriginal895f6ef515592ffd4805667c75b9d7a7); ?>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/finance/index.blade.php ENDPATH**/ ?>