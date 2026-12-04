<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Dashboard','subtitle' => 'Ringkasan operasional LauKita Catering ('.e($periodTitle).': '.e($periodSubtitle).').']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard','subtitle' => 'Ringkasan operasional LauKita Catering ('.e($periodTitle).': '.e($periodSubtitle).').']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="<?php echo e(route('owner.dashboard')); ?>" class="flex items-center gap-2">
                <label for="owner-dashboard-date" class="sr-only">Pilih Tanggal Dashboard Owner</label>
                <input type="date"
                       id="owner-dashboard-date"
                       name="date"
                       value="<?php echo e($selectedDate); ?>"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="<?php echo e(route('owner.dashboard', ['date' => '7days'])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e($isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                7 Hari Kedepan
            </a>

            <a href="<?php echo e(route('owner.dashboard', ['date' => $todayDate])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e(! $isRangeMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                Hari Ini
            </a>

            <?php if($pendingVerificationsCount > 0): ?>
                <a href="<?php echo e(route('owner.orders.index', ['status' => 'menunggu'])); ?>" class="badge-amber py-1.5 px-3 min-h-[44px]">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bell','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bell','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                    <span><?php echo e($pendingVerificationsCount); ?> DP Pending</span>
                </a>
            <?php endif; ?>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- 4 Kartu Metrik Utama sesuai Periode Terpilih -->
    <section aria-label="Statistik Utama <?php echo e($periodTitle); ?>" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card-surface p-5">
            <span class="block text-xs font-bold text-slate-600">Omzet (<?php echo e($periodTitle); ?>)</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp<?php echo e(number_format((float) $salesToday, 0, ',', '.')); ?>

            </span>
            <p class="mt-2 text-xs font-semibold text-forest-800">
                Bulan ini: Rp<?php echo e(number_format((float) $monthSummary['total_order_value'], 0, ',', '.')); ?>

            </p>
        </div>

        <div class="card-surface border-sky-200 bg-sky-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Pesanan (<?php echo e($periodTitle); ?>)</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                <?php echo e($ordersTodayCount); ?> Pesanan
            </span>
            <p class="mt-2 text-xs font-semibold text-sky-900">
                <?php echo e($inProductionCount); ?> dalam produksi | <?php echo e($completedOrdersCount); ?> selesai
            </p>
        </div>

        <div class="card-surface border-emerald-200 bg-emerald-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Produksi (<?php echo e($periodTitle); ?>)</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                <?php echo e($boxesTodayCount); ?> Kotak
            </span>
            <p class="mt-2 text-xs font-semibold text-emerald-900">
                <?php if($isRangeMode): ?>
                    Batas harian: <?php echo e($maxDailyBoxes); ?> box/hari <?php if($tumpengPeriodCount > 0): ?> | +<?php echo e($tumpengPeriodCount); ?> tumpeng <?php endif; ?>
                <?php else: ?>
                    Kapasitas harian: <?php echo e($boxesTodayCount); ?> / <?php echo e($maxDailyBoxes); ?> box <?php if($tumpengPeriodCount > 0): ?> | +<?php echo e($tumpengPeriodCount); ?> tumpeng <?php endif; ?>
                <?php endif; ?>
            </p>
        </div>

        <div class="card-surface border-red-200 bg-red-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Belum Lunas (Piutang)</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp<?php echo e(number_format((float) $totalUnpaidAmount, 0, ',', '.')); ?>

            </span>
            <p class="mt-2 text-xs font-semibold text-red-900">
                <?php echo e($unpaidOrdersCount); ?> pesanan menunggu DP/verifikasi
            </p>
        </div>
    </section>

    <!-- Strip Ringkasan Jadwal 7 Hari Kedepan (Klik Tanggal untuk Detail) -->
    <section aria-label="Jadwal Ringkas 7 Hari Kedepan" class="mt-4 card-surface p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                Ringkasan Jadwal 7 Hari Kedepan (Klik Tanggal untuk Filter)
            </h2>
            <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong><?php echo e($periodSubtitle); ?></strong></span>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-8">
            <?php $__currentLoopData = $dailyScheduleSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isDayActive = ! $isRangeMode && $selectedDate === $dayRow['date'];
                ?>
                <a href="<?php echo e(route('owner.dashboard', ['date' => $dayRow['date']])); ?>"
                   class="rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] <?php echo e($isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['orders_count'] > 0 ? 'border-emerald-300 bg-emerald-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400')); ?>">
                    <span class="block text-[11px] font-bold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-slate-600'); ?>"><?php echo e($dayRow['label']); ?></span>
                    <span class="mt-0.5 block text-sm font-extrabold tabular-nums"><?php echo e($dayRow['total_boxes']); ?> Box</span>
                    <span class="block text-[11px] font-semibold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-forest-800'); ?>"><?php echo e($dayRow['orders_count']); ?> order</span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <!-- Baris Ringkasan Keuangan Bulan Ini (Laba Kotor, Pengeluaran, Estimasi Laba Bersih) -->
    <section aria-label="Ringkasan Keuangan Bulan Ini" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="card-surface p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-600">Penjualan Produk Bulan Ini (Accrual)</span>
                <p class="text-lg font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $monthSummary['product_sales_revenue'], 0, ',', '.')); ?></p>
            </div>
            <span class="text-xs font-bold text-forest-800">HPP: Rp<?php echo e(number_format((float) $monthSummary['total_hpp_sold'], 0, ',', '.')); ?></span>
        </div>

        <div class="card-surface p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-600">Total Pengeluaran Bulan Ini</span>
                <p class="text-lg font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $monthSummary['total_expenses'], 0, ',', '.')); ?></p>
            </div>
            <span class="text-xs font-bold text-slate-600">Operasional: Rp<?php echo e(number_format((float) $monthSummary['operational_expenses'], 0, ',', '.')); ?></span>
        </div>

        <div class="card-surface p-4 flex items-center justify-between bg-forest-50/70 border-forest-200">
            <div>
                <span class="text-xs font-bold text-forest-900">Estimasi Laba Bersih Operasional</span>
                <p class="text-lg font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format((float) $monthSummary['net_operating_profit'], 0, ',', '.')); ?></p>
            </div>
            <a href="<?php echo e(route('owner.finance.index')); ?>" class="text-xs font-bold text-forest-800 underline">Detail Laba</a>
        </div>
    </section>

    <!-- Grafik Penjualan & Pesanan Terbaru sesuai Prototype Dashboard Owner -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Grafik Penjualan 7 Hari Kedepan (Chart.js) -->
        <div class="lg:col-span-7 card-surface p-5 flex flex-col">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Grafik Penjualan 7 Hari Kedepan (IDR)</h2>
                    <p class="text-xs text-slate-600">Perbandingan nilai pesanan periode ini dengan 7 hari sebelumnya</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-bold">
                    <span class="inline-flex items-center gap-1.5 text-sky-800">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-600"></span> 7 Hari Lalu
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-forest-800">
                        <span class="h-2.5 w-2.5 rounded-full bg-forest-700"></span> Periode Ini
                    </span>
                </div>
            </div>

            <div class="mt-4 flex-1 min-h-[250px] relative">
                <canvas id="ownerSalesChart" aria-label="Grafik Penjualan 7 Hari Kedepan" role="img"></canvas>
            </div>

            <!-- Produk Terlaris -->
            <div class="mt-5 border-t border-slate-200 pt-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Produk Terlaris (<?php echo e($periodTitle); ?>)</h3>
                <div class="mt-2.5 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-lg border border-slate-200 bg-cream-50 px-3 py-2">
                            <span class="block text-xs font-bold text-slate-900 truncate"><?php echo e($tp->product_name); ?></span>
                            <span class="block text-sm font-extrabold text-forest-800 tabular-nums"><?php echo e((int) $tp->total_qty); ?> terjual</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="col-span-full text-xs text-slate-600">Belum ada data penjualan produk pada periode ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Daftar Pesanan Periode Terpilih -->
        <div class="lg:col-span-5 card-surface p-5 flex flex-col">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Pesanan (<?php echo e($periodTitle); ?>)</h2>
                <a href="<?php echo e(route('owner.orders.index')); ?>" class="text-xs font-bold text-forest-800 hover:underline">Lihat Semua</a>
            </div>

            <div class="mt-4 divide-y divide-slate-200 flex-1">
                <?php $__empty_1 = true; $__currentLoopData = $latestOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <a href="<?php echo e(route('owner.orders.show', $ord->id)); ?>" class="flex items-center justify-between gap-3 py-3 hover:bg-slate-50 px-2 rounded-lg transition-colors">
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900 truncate">
                                <?php echo e($ord->order_number); ?> <span class="font-semibold text-slate-700"><?php echo e($ord->customer_name); ?></span>
                            </p>
                            <p class="text-xs text-slate-600 truncate">
                                <?php echo e($ord->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ')); ?>

                                &bull; <?php echo e($ord->delivery_date->translatedFormat('d M Y')); ?>

                            </p>
                            <p class="text-xs font-bold text-forest-800 tabular-nums mt-0.5">
                                Total: Rp<?php echo e(number_format((float) $ord->total_amount, 0, ',', '.')); ?> (DP: Rp<?php echo e(number_format((float) $ord->dp_amount, 0, ',', '.')); ?>)
                            </p>
                        </div>
                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ord->status,'label' => $ord->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->status_label)]); ?>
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
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="py-8 text-center">
                        <p class="text-sm font-bold text-slate-800">Belum ada pesanan untuk <?php echo e($periodTitle); ?>.</p>
                        <?php if(! $isRangeMode): ?>
                            <div class="mt-3">
                                <a href="<?php echo e(route('owner.dashboard', ['date' => '7days'])); ?>" class="btn-forest-outline text-xs">
                                    Lihat 7 Hari Kedepan
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Peringatan Stok Bahan Menipis & Notifikasi Operasional -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Stok Bahan Menipis</h2>
                <a href="<?php echo e(route('owner.inventory.index')); ?>" class="text-xs font-bold text-forest-800 hover:underline">Kelola Persediaan</a>
            </div>

            <div class="mt-3 space-y-2.5">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockIngredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm">
                        <div>
                            <span class="font-extrabold text-amber-950"><?php echo e($ing->name); ?></span>
                            <span class="block text-xs text-amber-900">Minimum stok: <?php echo e((float) $ing->minimum_stock); ?> <?php echo e($ing->unit?->symbol); ?></span>
                        </div>
                        <span class="badge-red">Sisa: <?php echo e((float) $ing->current_stock); ?> <?php echo e($ing->unit?->symbol); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 text-sm font-semibold text-emerald-950">
                        Seluruh stok bahan baku berada di atas batas minimum aman.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Sistem Terbaru</h2>
                <a href="<?php echo e(route('owner.production.index')); ?>" class="text-xs font-bold text-forest-800 hover:underline">Lihat Rekap Dapur</a>
            </div>

            <div class="mt-3 space-y-2.5">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-xl border border-slate-200 bg-cream-50 px-4 py-2.5 text-sm">
                        <p class="font-bold text-slate-900"><?php echo e($notif->data['title'] ?? 'Notifikasi'); ?></p>
                        <p class="text-xs text-slate-600"><?php echo e($notif->data['message'] ?? ''); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-4 text-sm text-slate-600">
                        Tidak ada notifikasi tertunda saat ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('ownerSalesChart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            new window.Chart(canvas, {
                type: 'line',
                data: {
                    labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                    datasets: [
                        {
                            label: 'Minggu Ini',
                            data: <?php echo json_encode($currentWeekData, 15, 512) ?>,
                            borderColor: '#8A5032',
                            backgroundColor: 'rgba(21, 128, 61, 0.12)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            fill: true
                        },
                        {
                            label: 'Minggu Lalu',
                            data: <?php echo json_encode($previousWeekData, 15, 512) ?>,
                            borderColor: '#3B82F6',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            borderDash: [4, 4],
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/dashboard.blade.php ENDPATH**/ ?>