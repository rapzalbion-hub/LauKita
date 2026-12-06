<?php
    $reportTypes = [
        'laba_rugi' => 'Laporan Laba Rugi',
        'pesanan' => 'Laporan Pesanan',
        'penjualan' => 'Laporan Penjualan',
        'produksi' => 'Laporan Produksi',
        'bahan' => 'Laporan Bahan',
        'pembelian' => 'Laporan Pembelian',
        'inventory' => 'Laporan Inventory',
        'pengeluaran' => 'Laporan Pengeluaran',
        'pembayaran' => 'Laporan Pembayaran',
        'refund' => 'Laporan Refund',
        'karyawan' => 'Laporan Karyawan',
    ];
?>

<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Pusat Laporan & Export Data','subtitle' => '11 Laporan operasional dan keuangan lengkap dengan filter periode serta export PDF, Excel, dan CSV.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pusat Laporan & Export Data','subtitle' => '11 Laporan operasional dan keuangan lengkap dengan filter periode serta export PDF, Excel, dan CSV.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'pdf']))); ?>" class="btn-forest text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'printer','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'printer','class' => 'h-4 w-4']); ?>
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
                <span>Export PDF</span>
            </a>
            <a href="<?php echo e(route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'excel']))); ?>" class="btn-forest-outline text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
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
                <span>Export Excel</span>
            </a>
            <a href="<?php echo e(route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'csv']))); ?>" class="btn-neutral text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'download','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'download','class' => 'h-4 w-4']); ?>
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
                <span>Export CSV</span>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- Pilihan 11 Jenis Laporan -->
    <div class="flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = $reportTypes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rKey => $rLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('owner.reports.index', array_merge(request()->query(), ['type' => $rKey]))); ?>"
               class="inline-flex items-center rounded-lg px-3.5 py-2 text-xs font-bold min-h-[40px] <?php echo e($reportType === $rKey ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50'); ?>">
                <?php echo e($rLabel); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Filter Periode, Produk, Status, Karyawan -->
    <div class="mt-4 card-surface p-4">
        <form method="GET" action="<?php echo e(route('owner.reports.index')); ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
            <input type="hidden" name="type" value="<?php echo e($reportType); ?>">
            <div class="sm:col-span-3">
                <label for="rep-start" class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                <input type="date" id="rep-start" name="start_date" value="<?php echo e($startDate); ?>" class="input-catering py-1.5 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label for="rep-end" class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                <input type="date" id="rep-end" name="end_date" value="<?php echo e($endDate); ?>" class="input-catering py-1.5 text-xs">
            </div>
            <div class="sm:col-span-2">
                <label for="rep-prod" class="block text-xs font-bold text-slate-700 mb-1">Filter Produk</label>
                <select id="rep-prod" name="product_id" class="input-catering py-1.5 text-xs">
                    <option value="">Semua Produk</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($p->id); ?>" <?php if((int) $productId === $p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="rep-emp" class="block text-xs font-bold text-slate-700 mb-1">Filter Karyawan</label>
                <select id="rep-emp" name="employee_id" class="input-catering py-1.5 text-xs">
                    <option value="">Semua Karyawan</option>
                    <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($emp->id); ?>" <?php if((int) $employeeId === $emp->id): echo 'selected'; endif; ?>><?php echo e($emp->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="btn-forest w-full py-2 text-xs">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Konten Laporan -->
    <div class="mt-6 card-surface p-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900"><?php echo e($reportTypes[$reportType] ?? 'Laporan'); ?></h2>
                <p class="text-xs text-slate-600">Periode: <?php echo e(\Carbon\Carbon::parse($startDate)->translatedFormat('d M Y')); ?> s/d <?php echo e(\Carbon\Carbon::parse($endDate)->translatedFormat('d M Y')); ?></p>
            </div>
        </div>

        <?php if($reportType === 'laba_rugi'): ?>
            <div class="mt-5 max-w-2xl space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">Penjualan Produk (Subtotal Tanpa Ongkir)</span>
                    <span class="font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($financeSummary['product_sales_revenue'], 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">HPP Produk yang Terjual</span>
                    <span class="font-bold text-slate-800 tabular-nums">Rp<?php echo e(number_format($financeSummary['total_hpp_sold'], 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between border-b border-slate-200 py-2.5 text-base">
                    <span class="font-extrabold text-slate-900">Laba Kotor</span>
                    <span class="font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($financeSummary['gross_profit'], 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">Biaya Operasional Non-Bahan</span>
                    <span class="font-bold text-slate-800 tabular-nums">Rp<?php echo e(number_format($financeSummary['operational_expenses'], 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between rounded-xl bg-emerald-50 border border-emerald-300 p-4 text-base">
                    <span class="font-extrabold text-forest-950">Laba Bersih Operasional</span>
                    <span class="font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format($financeSummary['net_operating_profit'], 0, ',', '.')); ?></span>
                </div>
                <div class="pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Kas Masuk (DP + Pelunasan)</span>
                        <span class="text-sm font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format($financeSummary['total_cash_received'], 0, ',', '.')); ?></span>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Total Refund</span>
                        <span class="text-sm font-extrabold text-red-700 tabular-nums">Rp<?php echo e(number_format($financeSummary['total_refunds'], 0, ',', '.')); ?></span>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Cashflow Bersih</span>
                        <span class="text-sm font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($financeSummary['net_cashflow'], 0, ',', '.')); ?></span>
                    </div>
                </div>
            </div>
        <?php elseif(in_array($reportType, ['pesanan', 'penjualan', 'produksi'], true)): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-left">Pelanggan</th>
                            <th class="px-3 py-2.5 text-left">Tanggal Kirim</th>
                            <th class="px-3 py-2.5 text-right">Total Box</th>
                            <th class="px-3 py-2.5 text-right">Total (Rp)</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-extrabold text-slate-900"><?php echo e($o->order_number); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($o->customer_name); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($o->delivery_date->format('d/m/Y')); ?></td>
                                <td class="px-3 py-2.5 text-right font-bold tabular-nums"><?php echo e($o->total_boxes); ?> box</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp<?php echo e(number_format((float) $o->total_amount, 0, ',', '.')); ?></td>
                                <td class="px-3 py-2.5 text-center"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $o->status,'label' => $o->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($o->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($o->status_label)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="py-6 text-center text-slate-600">Tidak ada data pada periode ini.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif(in_array($reportType, ['bahan', 'inventory'], true)): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">SKU</th>
                            <th class="px-3 py-2.5 text-left">Nama Bahan</th>
                            <th class="px-3 py-2.5 text-right">Stok Saat Ini</th>
                            <th class="px-3 py-2.5 text-right">Stok Minimum</th>
                            <th class="px-3 py-2.5 text-right">Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-3 py-2.5 font-bold"><?php echo e($ing->sku); ?></td>
                                <td class="px-3 py-2.5 font-extrabold text-slate-900"><?php echo e($ing->name); ?></td>
                                <td class="px-3 py-2.5 text-right font-bold tabular-nums"><?php echo e((float) $ing->current_stock); ?> <?php echo e($ing->unit?->symbol); ?></td>
                                <td class="px-3 py-2.5 text-right tabular-nums"><?php echo e((float) $ing->minimum_stock); ?> <?php echo e($ing->unit?->symbol); ?></td>
                                <td class="px-3 py-2.5 text-right tabular-nums">Rp<?php echo e(number_format((float) $ing->unit_price, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php elseif($reportType === 'pembelian'): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Nota</th>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Supplier</th>
                            <th class="px-3 py-2.5 text-left">Pembeli</th>
                            <th class="px-3 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-extrabold"><?php echo e($p->purchase_number); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($p->purchase_date->format('d/m/Y')); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($p->supplier?->name ?? '-'); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($p->buyer?->name ?? '-'); ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp<?php echo e(number_format((float) $p->total_amount, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pembelian.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif($reportType === 'pengeluaran'): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pengeluaran</th>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Kategori</th>
                            <th class="px-3 py-2.5 text-left">Keterangan</th>
                            <th class="px-3 py-2.5 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-bold"><?php echo e($e->expense_number); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($e->expense_date->format('d/m/Y')); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($e->category); ?></td>
                                <td class="px-3 py-2.5 font-semibold"><?php echo e($e->title); ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp<?php echo e(number_format((float) $e->amount, 0, ',', '.')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pengeluaran.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif($reportType === 'pembayaran'): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pembayaran</th>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-left">Jenis &amp; Metode</th>
                            <th class="px-3 py-2.5 text-right">Nominal</th>
                            <th class="px-3 py-2.5 text-center">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pay): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-bold"><?php echo e($pay->payment_number); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($pay->order?->order_number); ?></td>
                                <td class="px-3 py-2.5 uppercase text-xs font-bold"><?php echo e($pay->transaction_type); ?> / <?php echo e($pay->payment_method); ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp<?php echo e(number_format((float) $pay->amount, 0, ',', '.')); ?></td>
                                <td class="px-3 py-2.5 text-center"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pembayaran.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif($reportType === 'refund'): ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Refund</th>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-center">Batal H-</th>
                            <th class="px-3 py-2.5 text-right">DP Dibayar</th>
                            <th class="px-3 py-2.5 text-right">Nominal Refund</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $refunds; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ref): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5 font-bold"><?php echo e($ref->refund_number); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($ref->order?->order_number); ?></td>
                                <td class="px-3 py-2.5 text-center">H-<?php echo e($ref->days_before_delivery); ?></td>
                                <td class="px-3 py-2.5 text-right tabular-nums">Rp<?php echo e(number_format((float) $ref->dp_paid_amount, 0, ',', '.')); ?></td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp<?php echo e(number_format((float) $ref->refund_amount, 0, ',', '.')); ?></td>
                                <td class="px-3 py-2.5 text-center"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ref->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ref->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="6" class="py-6 text-center text-slate-600">Tidak ada data refund.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Judul Tugas</th>
                            <th class="px-3 py-2.5 text-left">Karyawan</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        <?php $__empty_1 = true; $__currentLoopData = $employeeTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="px-3 py-2.5"><?php echo e($t->task_date->format('d/m/Y')); ?></td>
                                <td class="px-3 py-2.5 font-bold"><?php echo e($t->title); ?></td>
                                <td class="px-3 py-2.5"><?php echo e($t->assignee?->name); ?></td>
                                <td class="px-3 py-2.5 text-center"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $t->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="py-6 text-center text-slate-600">Tidak ada data tugas karyawan.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/reports/index.blade.php ENDPATH**/ ?>