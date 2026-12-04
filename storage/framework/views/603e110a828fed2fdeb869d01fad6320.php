<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Resep Produk & Perhitungan HPP','subtitle' => 'Komposisi bahan per unit produk, snapshot harga bahan, dan margin keuntungan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Resep Produk & Perhitungan HPP','subtitle' => 'Komposisi bahan per unit produk, snapshot harga bahan, dan margin keuntungan.']); ?>
    <!-- Pilihan Produk -->
    <div class="flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('owner.recipes.index', ['product_id' => $prod->id])); ?>"
               class="inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-bold min-h-[44px] <?php echo e($selectedProduct && $selectedProduct->id === $prod->id ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-800 border border-slate-300 hover:bg-forest-50'); ?>">
                <span><?php echo e($prod->name); ?></span>
                <span class="text-xs opacity-80">(Rp<?php echo e(number_format((float) $prod->price, 0, ',', '.')); ?>)</span>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($selectedProduct && $hppBreakdown): ?>
        <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- Breakdown HPP & Margin -->
            <div class="lg:col-span-4 space-y-4">
                <div class="card-surface p-6">
                    <span class="text-xs font-bold uppercase tracking-wider text-forest-800"><?php echo e($selectedProduct->code); ?></span>
                    <h2 class="text-xl font-extrabold text-slate-900"><?php echo e($selectedProduct->name); ?></h2>

                    <?php if(!$selectedProduct->uses_rice): ?>
                        <div class="mt-2 rounded-lg border border-amber-300 bg-amber-50 p-2.5 text-xs font-bold text-amber-950">
                            Paket ini dikonfigurasi TANPA komponen nasi/beras (1 ekor ayam bakar utuh).
                        </div>
                    <?php endif; ?>

                    <dl class="mt-4 space-y-2.5 text-sm border-t border-slate-200 pt-4">
                        <div class="flex justify-between">
                            <dt class="text-slate-600">HPP Bahan Makanan</dt>
                            <dd class="font-bold text-slate-900 tabular-nums">Rp<?php echo e(number_format($hppBreakdown['hpp_bahan'], 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600">HPP Packaging</dt>
                            <dd class="font-bold text-slate-900 tabular-nums">Rp<?php echo e(number_format($hppBreakdown['hpp_packaging'], 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-slate-600">Biaya Tambahan / Bumbu</dt>
                            <dd class="font-bold text-slate-900 tabular-nums">Rp<?php echo e(number_format($hppBreakdown['hpp_tambahan'], 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between border-t border-slate-200 pt-2.5">
                            <dt class="font-extrabold text-slate-900">HPP Total per <?php echo e($selectedProduct->unit); ?></dt>
                            <dd class="font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format($hppBreakdown['hpp_total'], 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="font-bold text-slate-700">Harga Jual</dt>
                            <dd class="font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format($hppBreakdown['harga_jual'], 0, ',', '.')); ?></dd>
                        </div>
                        <div class="flex justify-between rounded-xl bg-emerald-50 border border-emerald-200 p-3">
                            <dt class="font-extrabold text-forest-900">Laba Kotor / Unit</dt>
                            <dd class="font-extrabold text-forest-800 tabular-nums">
                                Rp<?php echo e(number_format($hppBreakdown['laba_kotor_per_unit'], 0, ',', '.')); ?>

                                (<?php echo e($hppBreakdown['margin_persen']); ?>%)
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Editor Komposisi Bahan Resep -->
            <div class="lg:col-span-8">
                <div class="card-surface p-6">
                    <h3 class="text-base font-extrabold text-slate-900">Komposisi Bahan Resep per 1 <?php echo e(ucfirst($selectedProduct->unit)); ?> <?php echo e($selectedProduct->name); ?></h3>
                    <p class="mt-0.5 text-xs text-slate-600">
                        Perubahan takaran bahan akan otomatis menghitung ulang HPP produk dan kebutuhan bahan harian dapur.
                    </p>

                    <form method="POST" action="<?php echo e(route('owner.recipes.update', $selectedProduct->id)); ?>" class="mt-4 space-y-4">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                                    <tr>
                                        <th class="px-3 py-2.5 text-left">Bahan Baku</th>
                                        <th class="px-3 py-2.5 text-left">Harga Snapshot</th>
                                        <th class="px-3 py-2.5 text-left">Takaran / Unit</th>
                                        <th class="px-3 py-2.5 text-right">Biaya HPP</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200">
                                    <?php
                                        $existingByIngredient = $selectedProduct->recipes->keyBy('ingredient_id');
                                    ?>
                                    <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $rec = $existingByIngredient->get($ing->id);
                                            $isRiceDisabled = !$selectedProduct->uses_rice && str_contains(strtolower($ing->name), 'beras');
                                        ?>
                                        <tr class="<?php echo e($rec ? 'bg-emerald-50/40' : ''); ?>">
                                            <td class="px-3 py-2.5">
                                                <input type="hidden" name="items[<?php echo e($idx); ?>][ingredient_id]" value="<?php echo e($ing->id); ?>">
                                                <span class="font-bold text-slate-900"><?php echo e($ing->name); ?></span>
                                                <span class="block text-xs text-slate-500">
                                                    SKU: <?php echo e($ing->sku); ?> <?php echo e($ing->is_packaging ? '(Packaging)' : ''); ?>

                                                </span>
                                            </td>
                                            <td class="px-3 py-2.5 tabular-nums text-xs text-slate-700">
                                                Rp<?php echo e(number_format((float) ($rec ? $rec->snapshot_unit_price : $ing->unit_price), 0, ',', '.')); ?> / <?php echo e($ing->unit?->symbol); ?>

                                            </td>
                                            <td class="px-3 py-2.5">
                                                <?php if($isRiceDisabled): ?>
                                                    <input type="hidden" name="items[<?php echo e($idx); ?>][quantity]" value="0">
                                                    <span class="text-xs font-bold text-amber-800">Tidak digunakan (Paket Tanpa Nasi)</span>
                                                <?php else: ?>
                                                    <div class="flex items-center gap-2">
                                                        <label for="rec-qty-<?php echo e($ing->id); ?>" class="sr-only">Takaran <?php echo e($ing->name); ?></label>
                                                        <input type="number"
                                                               step="0.001"
                                                               min="0"
                                                               id="rec-qty-<?php echo e($ing->id); ?>"
                                                               name="items[<?php echo e($idx); ?>][quantity]"
                                                               value="<?php echo e($rec ? (float) $rec->quantity : 0); ?>"
                                                               class="input-catering w-28 py-1.5 text-sm font-bold tabular-nums">
                                                        <span class="text-xs font-semibold text-slate-600"><?php echo e($ing->unit?->symbol); ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                            <td class="px-3 py-2.5 text-right font-bold text-slate-900 tabular-nums">
                                                Rp<?php echo e(number_format((float) ($rec?->subtotal_cost ?? 0), 0, ',', '.')); ?>

                                            </td>
                                        </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-t border-slate-200 pt-4">
                            <div class="flex items-center gap-3">
                                <label for="additional_cost" class="text-xs font-bold text-slate-700">Biaya Tambahan / Bumbu per Unit (Rp):</label>
                                <input type="number"
                                       id="additional_cost"
                                       name="additional_cost"
                                       value="<?php echo e((int) $selectedProduct->additional_cost); ?>"
                                       class="input-catering w-36 py-1.5 font-bold tabular-nums">
                            </div>

                            <button type="submit" class="btn-forest">
                                <span>Simpan Resep &amp; Hitung Ulang HPP</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\recipes\index.blade.php ENDPATH**/ ?>