<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Inventory & Persediaan Bahan','subtitle' => 'Manajemen stok bahan baku, stok minimum, stok opname, dan riwayat stock movement.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Inventory & Persediaan Bahan','subtitle' => 'Manajemen stok bahan baku, stok minimum, stok opname, dan riwayat stock movement.']); ?>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Tabel Daftar Persediaan Bahan -->
        <div class="lg:col-span-8 space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Stok Bahan Baku &amp; Kemasan</h2>
                    <span class="text-xs font-semibold text-slate-600"><?php echo e($ingredients->count()); ?> bahan terdaftar</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left">SKU &amp; Nama Bahan</th>
                                <th class="px-4 py-3 text-left">Kategori &amp; Supplier</th>
                                <th class="px-4 py-3 text-right">Stok Saat Ini</th>
                                <th class="px-4 py-3 text-right">Stok Min.</th>
                                <th class="px-4 py-3 text-right">Harga Rata-rata</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="hover:bg-cream-50/70">
                                    <td class="px-4 py-3">
                                        <span class="block font-extrabold text-slate-900"><?php echo e($ing->name); ?></span>
                                        <span class="block text-xs text-slate-500"><?php echo e($ing->sku); ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="block font-bold text-slate-800"><?php echo e($ing->category?->name ?? 'Umum'); ?></span>
                                        <span class="block text-slate-600"><?php echo e($ing->supplier?->name ?? '-'); ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        <?php echo e((float) $ing->current_stock); ?> <?php echo e($ing->unit?->symbol); ?>

                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600 tabular-nums">
                                        <?php echo e((float) $ing->minimum_stock); ?> <?php echo e($ing->unit?->symbol); ?>

                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-forest-800 tabular-nums">
                                        Rp<?php echo e(number_format($ing->getEffectivePrice(), 0, ',', '.')); ?>

                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ing->isLowStock() ? 'perlu_dibeli' : 'tersedia','label' => $ing->isLowStock() ? 'Menipis' : 'Aman']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ing->isLowStock() ? 'perlu_dibeli' : 'tersedia'),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ing->isLowStock() ? 'Menipis' : 'Aman')]); ?>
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
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Stock Movement -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Riwayat Pergerakan Stok (Stock Movements)</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="border-b border-slate-200 bg-slate-50 font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-3 py-2 text-left">Waktu</th>
                                <th class="px-3 py-2 text-left">Bahan</th>
                                <th class="px-3 py-2 text-left">Jenis</th>
                                <th class="px-3 py-2 text-right">Perubahan</th>
                                <th class="px-3 py-2 text-right">Sebelum &rarr; Sesudah</th>
                                <th class="px-3 py-2 text-left">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php $__empty_1 = true; $__currentLoopData = $movements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mov): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-3 py-2.5 tabular-nums text-slate-600"><?php echo e($mov->created_at->format('d/m/Y H:i')); ?></td>
                                    <td class="px-3 py-2.5 font-bold text-slate-900"><?php echo e($mov->ingredient?->name); ?></td>
                                    <td class="px-3 py-2.5 uppercase font-bold <?php echo e($mov->movement_type === 'in' ? 'text-emerald-800' : ($mov->movement_type === 'out' ? 'text-red-700' : 'text-amber-800')); ?>">
                                        <?php echo e($mov->movement_type); ?>

                                    </td>
                                    <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">
                                        <?php echo e((float) $mov->quantity); ?> <?php echo e($mov->ingredient?->unit?->symbol); ?>

                                    </td>
                                    <td class="px-3 py-2.5 text-right tabular-nums text-slate-700">
                                        <?php echo e((float) $mov->stock_before); ?> &rarr; <strong><?php echo e((float) $mov->stock_after); ?></strong>
                                    </td>
                                    <td class="px-3 py-2.5 text-slate-600"><?php echo e($mov->notes); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-slate-600">Belum ada riwayat transaksi stok.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Catat Pergerakan Stok & Tambah Bahan Baru -->
        <div class="lg:col-span-4 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catat Transaksi Stok / Opname</h2>
                <form method="POST" action="<?php echo e(route('owner.inventory.movements.store')); ?>" class="mt-4 space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="mov-ing" class="block text-xs font-bold text-slate-700 mb-1">Pilih Bahan</label>
                        <select id="mov-ing" name="ingredient_id" class="input-catering">
                            <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ing->id); ?>"><?php echo e($ing->name); ?> (Stok: <?php echo e((float) $ing->current_stock); ?> <?php echo e($ing->unit?->symbol); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="mov-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis Transaksi</label>
                            <select id="mov-type" name="movement_type" class="input-catering">
                                <option value="in">Stok Masuk (+)</option>
                                <option value="out">Stok Keluar (-)</option>
                                <option value="opname">Stok Opname (Set Aktual)</option>
                                <option value="adjustment">Penyesuaian (+/-)</option>
                            </select>
                        </div>
                        <div>
                            <label for="mov-qty" class="block text-xs font-bold text-slate-700 mb-1">Kuantitas</label>
                            <input type="number" step="0.01" id="mov-qty" name="quantity" required placeholder="10" class="input-catering font-bold tabular-nums">
                        </div>
                    </div>
                    <div>
                        <label for="mov-notes" class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                        <input type="text" id="mov-notes" name="notes" required placeholder="Contoh: Pemakaian produksi harian / Opname gudang" class="input-catering">
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Stock Movement</button>
                </form>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Master Bahan Baru</h2>
                <form method="POST" action="<?php echo e(route('owner.inventory.ingredients.store')); ?>" class="mt-4 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="ing-sku" class="block text-xs font-bold text-slate-700 mb-1">SKU</label>
                            <input type="text" id="ing-sku" name="sku" placeholder="BHN-011" required class="input-catering">
                        </div>
                        <div>
                            <label for="ing-unit" class="block text-xs font-bold text-slate-700 mb-1">Satuan</label>
                            <select id="ing-unit" name="ingredient_unit_id" class="input-catering">
                                <?php $__currentLoopData = $units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($u->id); ?>"><?php echo e($u->name); ?> (<?php echo e($u->symbol); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="ing-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Bahan</label>
                        <input type="text" id="ing-name" name="name" placeholder="Minyak Goreng" required class="input-catering">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label for="ing-price" class="block text-xs font-bold text-slate-700 mb-1">Harga/Satuan</label>
                            <input type="number" id="ing-price" name="unit_price" value="16000" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="ing-stock" class="block text-xs font-bold text-slate-700 mb-1">Stok Awal</label>
                            <input type="number" step="0.01" id="ing-stock" name="current_stock" value="20" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="ing-min" class="block text-xs font-bold text-slate-700 mb-1">Stok Min.</label>
                            <input type="number" step="0.01" id="ing-min" name="minimum_stock" value="5" required class="input-catering tabular-nums">
                        </div>
                    </div>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Tambah Bahan</button>
                </form>
            </div>
        </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\inventory\index.blade.php ENDPATH**/ ?>