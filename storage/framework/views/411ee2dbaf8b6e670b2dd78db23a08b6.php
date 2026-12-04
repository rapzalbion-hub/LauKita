<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Pembelian Bahan & Supplier','subtitle' => 'Catat nota belanja bahan baku, unggah bukti nota, dan tambah stok gudang otomatis.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Pembelian Bahan & Supplier','subtitle' => 'Catat nota belanja bahan baku, unggah bukti nota, dan tambah stok gudang otomatis.']); ?>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Daftar Histori Pembelian -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Histori Pembelian Bahan</h2>
                </div>

                <div class="divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $purchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pur): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="p-5">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <span class="text-sm font-extrabold text-slate-900"><?php echo e($pur->purchase_number); ?></span>
                                    <span class="text-xs text-slate-600">&bull; <?php echo e($pur->purchase_date->translatedFormat('d M Y')); ?></span>
                                    <p class="text-xs font-semibold text-slate-700">
                                        Supplier: <strong><?php echo e($pur->supplier?->name ?? 'Pasar Umum'); ?></strong> | Dibeli oleh: <?php echo e($pur->buyer?->name ?? 'Owner'); ?>

                                    </p>
                                </div>
                                <span class="text-base font-extrabold text-forest-800 tabular-nums">
                                    Rp<?php echo e(number_format((float) $pur->total_amount, 0, ',', '.')); ?>

                                </span>
                            </div>

                            <ul class="mt-2.5 space-y-1 rounded-lg bg-cream-50 p-3 text-xs">
                                <?php $__currentLoopData = $pur->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li class="flex justify-between">
                                        <span class="font-bold text-slate-800"><?php echo e($pItem->ingredient?->name); ?> (<?php echo e((float) $pItem->quantity); ?> <?php echo e($pItem->ingredient?->unit?->symbol); ?>)</span>
                                        <span class="font-semibold tabular-nums">@ Rp<?php echo e(number_format((float) $pItem->unit_price, 0, ',', '.')); ?> = Rp<?php echo e(number_format((float) $pItem->subtotal, 0, ',', '.')); ?></span>
                                    </li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="p-8 text-center text-sm text-slate-600">Belum ada histori pembelian bahan.</div>
                    <?php endif; ?>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    <?php echo e($purchases->links()); ?>

                </div>
            </div>
        </div>

        <!-- Form Input Pembelian & Tambah Supplier -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Input Nota Pembelian Bahan</h2>
                <p class="text-xs text-slate-600">Stok bahan akan otomatis bertambah setelah pembelian disimpan.</p>

                <form method="POST" action="<?php echo e(route('owner.purchases.store')); ?>" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="pur-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Beli</label>
                            <input type="date" id="pur-date" name="purchase_date" value="<?php echo e(now()->toDateString()); ?>" required class="input-catering">
                        </div>
                        <div>
                            <label for="pur-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                            <select id="pur-method" name="payment_method" class="input-catering">
                                <option value="tunai">Tunai</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="pur-sup" class="block text-xs font-bold text-slate-700 mb-1">Supplier</label>
                        <select id="pur-sup" name="supplier_id" class="input-catering">
                            <option value="">-- Pilih Supplier --</option>
                            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-3.5 space-y-3">
                        <span class="block text-xs font-extrabold uppercase text-forest-900">Item Bahan yang Dibeli</span>
                        <div>
                            <label for="pur-item-ing" class="block text-xs font-bold text-slate-700 mb-1">Bahan</label>
                            <select id="pur-item-ing" name="items[0][ingredient_id]" class="input-catering">
                                <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($ing->id); ?>"><?php echo e($ing->name); ?> (<?php echo e($ing->unit?->symbol); ?>) - Rp<?php echo e(number_format((float) $ing->unit_price, 0, ',', '.')); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label for="pur-item-qty" class="block text-xs font-bold text-slate-700 mb-1">Kuantitas</label>
                                <input type="number" step="0.01" id="pur-item-qty" name="items[0][quantity]" value="10" required class="input-catering font-bold tabular-nums">
                            </div>
                            <div>
                                <label for="pur-item-price" class="block text-xs font-bold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                                <input type="number" id="pur-item-price" name="items[0][unit_price]" value="14000" required class="input-catering font-bold tabular-nums">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="pur-receipt" class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Nota (Opsional)</label>
                        <input type="file" id="pur-receipt" name="receipt_photo" accept=".jpg,.jpeg,.png,.pdf" class="text-xs text-slate-700">
                    </div>

                    <div>
                        <label for="pur-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                        <input type="text" id="pur-notes" name="notes" placeholder="Catatan pembelian..." class="input-catering">
                    </div>

                    <button type="submit" class="btn-forest w-full">Simpan Pembelian &amp; Tambah Stok</button>
                </form>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Supplier Baru</h2>
                <form method="POST" action="<?php echo e(route('owner.suppliers.store')); ?>" class="mt-3 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="sup-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier</label>
                        <input type="text" id="sup-name" name="name" required placeholder="UD Pangan Makmur" class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="sup-cp" class="block text-xs font-bold text-slate-700 mb-1">Kontak Person</label>
                            <input type="text" id="sup-cp" name="contact_person" placeholder="Pak Joko" class="input-catering">
                        </div>
                        <div>
                            <label for="sup-phone" class="block text-xs font-bold text-slate-700 mb-1">No. Telepon</label>
                            <input type="text" id="sup-phone" name="phone" placeholder="0813xxxxxxxx" class="input-catering">
                        </div>
                    </div>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Simpan Supplier</button>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/purchases/index.blade.php ENDPATH**/ ?>