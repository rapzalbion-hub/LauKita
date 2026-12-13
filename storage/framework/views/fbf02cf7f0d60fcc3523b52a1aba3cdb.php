<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Resep Produk & Perhitungan HPP','role' => ''.e(auth()->user()->role).'','subtitle' => 'Komposisi bahan per unit produk, snapshot harga bahan, dan margin keuntungan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Resep Produk & Perhitungan HPP','role' => ''.e(auth()->user()->role).'','subtitle' => 'Komposisi bahan per unit produk, snapshot harga bahan, dan margin keuntungan.']); ?>
    <?php
        $isChefRecipeView = $isChefRecipeView ?? false;
        $pendingProposals = $pendingProposals ?? collect();
        $proposalHistory = $proposalHistory ?? collect();
        $myProposals = $myProposals ?? collect();
        $proposalComparisons = $proposalComparisons ?? collect();
        $recipeHistory = $selectedProduct?->recipeVersions ?? collect();
    ?>

    <?php if(!$isChefRecipeView && $pendingProposals->isNotEmpty()): ?>
        <section class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div><p class="text-xs font-bold uppercase tracking-wide text-amber-800">Tinjauan Owner</p><h2 class="mt-1 text-lg font-bold text-[#402719]">Usulan resep menunggu keputusan</h2></div>
                <span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-amber-900"><?php echo e($pendingProposals->count()); ?> usulan</span>
            </div>
            <div class="mt-4 space-y-3">
                <?php $__currentLoopData = $pendingProposals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proposal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="rounded-xl border border-amber-200 bg-white p-4">
                        <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                            <div><h3 class="font-bold text-[#402719]"><?php echo e($proposal->product->name); ?></h3><p class="text-xs text-slate-600">Diajukan <?php echo e($proposal->submitter?->name); ?> · <?php echo e($proposal->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></p><p class="mt-2 text-sm text-[#70472F]"><?php echo e($proposal->reason); ?></p></div>
                            <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-900">Berdasarkan versi <?php echo e($proposal->baseVersion?->version_number ?? 'awal'); ?></span>
                        </div>
                        <div class="mt-3 overflow-x-auto rounded-lg border border-[#EADCCB]">
                            <table class="w-full min-w-[440px] text-xs"><thead class="bg-[#FFF7EC] text-[#70472F]"><tr><th class="px-3 py-2 text-left">Bahan</th><th class="px-3 py-2 text-right">Resep aktif</th><th class="px-3 py-2 text-right">Usulan</th></tr></thead><tbody class="divide-y divide-[#F0E5D9]">
                                <?php $__currentLoopData = $proposalComparisons[$proposal->id] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="px-3 py-2 font-medium"><?php echo e($row['name']); ?></td><td class="px-3 py-2 text-right"><?php echo e(number_format((float) $row['before'], 3, ',', '.')); ?> <?php echo e($row['before_unit']); ?></td><td class="px-3 py-2 text-right font-bold"><?php echo e(number_format((float) $row['after'], 3, ',', '.')); ?> <?php echo e($row['after_unit']); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody></table>
                        </div>
                        <p class="mt-2 text-xs text-slate-600">Biaya tambahan per unit: resep aktif Rp<?php echo e(number_format((float) ($proposal->baseVersion?->snapshot['additional_cost'] ?? 0), 0, ',', '.')); ?> · usulan Rp<?php echo e(number_format((float) $proposal->proposed_additional_cost, 0, ',', '.')); ?></p>
                        <form method="POST" action="<?php echo e(route('owner.recipes.proposals.review', $proposal)); ?>" class="mt-3 grid gap-2 sm:grid-cols-[1fr_auto_auto]"><?php echo csrf_field(); ?>
                            <label class="sr-only" for="review-notes-<?php echo e($proposal->id); ?>">Catatan keputusan</label><input id="review-notes-<?php echo e($proposal->id); ?>" name="review_notes" class="input-catering min-h-10" placeholder="Catatan keputusan atau alasan penolakan">
                            <button name="decision" value="approve" class="btn-forest min-h-10 px-4">Setujui &amp; Aktifkan</button>
                            <button name="decision" value="reject" class="min-h-10 rounded-lg border border-red-200 bg-red-50 px-4 text-sm font-semibold text-red-800">Tolak usulan</button>
                        </form>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if(!$isChefRecipeView && $proposalHistory->isNotEmpty()): ?>
        <details class="mb-6 rounded-2xl border border-[#EADCCB] bg-white p-4 sm:p-5">
            <summary class="cursor-pointer font-bold text-[#402719]">Riwayat usulan resep (<?php echo e($proposalHistory->count()); ?>)</summary>
            <div class="mt-3 divide-y divide-[#F0E5D9]">
                <?php $__currentLoopData = $proposalHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proposal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex flex-col gap-1 py-3 sm:flex-row sm:items-start sm:justify-between"><div><p class="font-semibold text-[#402719]"><?php echo e($proposal->product->name); ?> · <?php echo e($proposal->status === 'approved' ? 'Disetujui' : 'Ditolak'); ?></p><p class="text-xs text-slate-600">Diajukan <?php echo e($proposal->submitter?->name); ?> · Ditinjau <?php echo e($proposal->reviewer?->name ?? 'Owner'); ?> pada <?php echo e($proposal->reviewed_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></p><p class="text-xs text-slate-600">Alasan: <?php echo e($proposal->reason); ?><?php if($proposal->review_notes): ?> · Catatan: <?php echo e($proposal->review_notes); ?><?php endif; ?></p></div><a class="text-xs font-semibold text-[#8A5032] underline" href="<?php echo e(route('owner.recipes.index', ['product_id' => $proposal->product_id])); ?>">Buka resep</a></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </details>
    <?php endif; ?>

    <?php if($isChefRecipeView && $myProposals->isNotEmpty()): ?>
        <section class="mb-6 rounded-2xl border border-[#EADCCB] bg-white p-4 sm:p-5">
            <h2 class="font-bold text-[#402719]">Usulan resep saya</h2><p class="text-sm text-slate-600">Status dan catatan keputusan dari Owner.</p>
            <div class="mt-3 divide-y divide-[#F0E5D9]">
                <?php $__currentLoopData = $myProposals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $proposal): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php [$proposalLabel, $proposalClass] = match($proposal->status) { 'approved' => ['Disetujui', 'bg-green-100 text-green-800'], 'rejected' => ['Ditolak', 'bg-red-100 text-red-800'], default => ['Menunggu Owner', 'bg-amber-100 text-amber-900'] }; ?>
                    <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-start sm:justify-between"><div><p class="font-semibold text-[#402719]"><?php echo e($proposal->product->name); ?></p><p class="text-xs text-slate-600"><?php echo e($proposal->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?> · <?php echo e($proposal->reason); ?></p><?php if($proposal->review_notes): ?><p class="mt-1 text-xs text-slate-600">Catatan Owner: <?php echo e($proposal->review_notes); ?></p><?php endif; ?></div><span class="w-fit rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($proposalClass); ?>"><?php echo e($proposalLabel); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Pilihan Produk -->
    <div class="flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route($recipeIndexRoute ?? 'owner.recipes.index', ['product_id' => $prod->id])); ?>"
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
                    <span class="mt-2 inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($selectedProduct->recipe_is_active ? 'bg-green-100 text-green-800' : 'bg-slate-100 text-slate-700'); ?>">Resep <?php echo e($selectedProduct->recipe_is_active ? 'Aktif' : 'Nonaktif'); ?></span>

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

                    <form method="POST" action="<?php echo e($isChefRecipeView ? route($recipeProposalRoute, $selectedProduct->id) : route($recipeUpdateRoute ?? 'owner.recipes.update', $selectedProduct->id)); ?>" class="mt-4 space-y-4">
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
                                            $baseUnitId = (int) $ing->ingredient_unit_id;
                                            $storedUnitId = (int) ($rec?->ingredient_unit_id ?? 0);
                                            $recipeUnitOptions = $units->filter(fn ($unit) => (int) $unit->id === $baseUnitId
                                                || (int) $unit->id === $storedUnitId
                                                || $unitConversions->contains(fn ($conversion) =>
                                                    ((int) $conversion->from_unit_id === $baseUnitId && (int) $conversion->to_unit_id === (int) $unit->id)
                                                    || ((int) $conversion->to_unit_id === $baseUnitId && (int) $conversion->from_unit_id === (int) $unit->id)
                                                ));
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
                                                        <label class="sr-only" for="rec-unit-<?php echo e($ing->id); ?>">Satuan <?php echo e($ing->name); ?></label>
                                                        <select id="rec-unit-<?php echo e($ing->id); ?>" name="items[<?php echo e($idx); ?>][ingredient_unit_id]" class="input-catering w-24 px-2 py-1.5 text-xs">
                                                            <?php $__currentLoopData = $recipeUnitOptions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <option value="<?php echo e($unit->id); ?>" <?php if((int) ($rec?->ingredient_unit_id ?: $ing->ingredient_unit_id) === (int) $unit->id): echo 'selected'; endif; ?>><?php echo e($unit->symbol); ?></option>
                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        </select>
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
                            <?php if($isChefRecipeView): ?>
                                <div class="w-full sm:max-w-sm">
                                    <label for="recipe-reason" class="mb-1 block text-xs font-bold text-slate-700">Alasan usulan <span class="text-red-600">*</span></label>
                                    <textarea id="recipe-reason" name="reason" rows="2" required maxlength="1000" class="input-catering w-full" placeholder="Jelaskan alasan perubahan komposisi/takaran"></textarea>
                                    <button type="submit" class="btn-forest mt-2 w-full">Kirim Usulan ke Owner</button>
                                </div>
                            <?php else: ?>
                                <div class="flex w-full flex-col gap-2 sm:max-w-sm">
                                    <label for="recipe-reason" class="text-xs font-bold text-slate-700">Alasan perubahan <span class="text-red-600">*</span></label>
                                    <input id="recipe-reason" name="reason" required maxlength="1000" class="input-catering" placeholder="Contoh: penyesuaian takaran bahan">
                                    <button type="submit" class="btn-forest">Simpan sebagai Versi Resep Baru</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>

                    <?php if (! ($isChefRecipeView)): ?>
                        <div class="mt-4 space-y-3 border-t border-slate-200 pt-4">
                            <form method="POST" action="<?php echo e(route('owner.recipes.toggle', $selectedProduct)); ?>" class="grid min-w-0 grid-cols-1 items-center gap-2 sm:grid-cols-[minmax(0,1fr)_auto]"><?php echo csrf_field(); ?>
                                <input name="reason" required maxlength="1000" class="input-catering min-h-11 w-full min-w-0" placeholder="Alasan perubahan status">
                                <button class="min-h-11 whitespace-nowrap <?php echo e($selectedProduct->recipe_is_active ? 'rounded-lg border border-amber-300 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-900' : 'btn-forest'); ?>"><?php echo e($selectedProduct->recipe_is_active ? 'Nonaktifkan Resep' : 'Aktifkan Resep'); ?></button>
                            </form>
                            <?php if($selectedProduct->recipe_is_active): ?>
                                <form method="POST" action="<?php echo e(route('owner.recipes.destroy', $selectedProduct)); ?>" class="grid min-w-0 grid-cols-1 items-center gap-2 sm:grid-cols-[minmax(0,1fr)_auto]" onsubmit="return confirm('Hapus resep aktif? Snapshot versi dan riwayat tetap disimpan.');"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <input name="reason" required maxlength="1000" class="input-catering min-h-11 w-full min-w-0" placeholder="Alasan penghapusan" aria-label="Alasan penghapusan resep">
                                    <button class="min-h-11 whitespace-nowrap rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-800">Hapus Resep</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if($recipeHistory->isNotEmpty()): ?>
            <section class="mt-6 rounded-2xl border border-[#EADCCB] bg-white p-4 sm:p-5">
                <h2 class="font-bold text-[#402719]">Riwayat versi resep</h2><p class="text-sm text-slate-600">Snapshot ini tidak berubah saat resep aktif diperbarui.</p>
                <div class="mt-3 divide-y divide-[#F0E5D9]">
                    <?php $__currentLoopData = $recipeHistory; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $version): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <details class="py-3">
                            <summary class="flex cursor-pointer list-none flex-wrap items-center justify-between gap-2"><span class="font-semibold text-[#402719]">Versi <?php echo e($version->version_number); ?> · <?php echo e($version->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i')); ?></span><span class="rounded-full bg-[#FFF0E3] px-2.5 py-1 text-xs font-semibold text-[#8A5032]"><?php echo e(ucfirst($version->status)); ?></span></summary>
                            <p class="mt-2 text-xs text-slate-600"><?php echo e($version->change_reason ?: 'Tanpa alasan'); ?> · Dibuat oleh <?php echo e($version->creator?->name ?? 'Sistem'); ?><?php if($version->approver): ?> · Disetujui <?php echo e($version->approver->name); ?><?php endif; ?></p>
                            <div class="mt-2 grid gap-1 sm:grid-cols-2"><?php $__currentLoopData = $version->snapshot['items'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $versionItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php $versionIngredient = $ingredients->firstWhere('id', $versionItem['ingredient_id']); $versionUnit = $units->firstWhere('id', $versionItem['ingredient_unit_id'] ?? null); ?><div class="flex justify-between gap-3 rounded-lg bg-[#FFFCF7] px-3 py-2 text-xs"><span><?php echo e($versionIngredient?->name ?? 'Bahan tidak tersedia'); ?></span><span class="whitespace-nowrap font-semibold"><?php echo e(number_format((float) $versionItem['quantity'], 3, ',', '.')); ?> <?php echo e($versionUnit?->symbol ?? $versionIngredient?->unit?->symbol); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                        </details>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/recipes/index.blade.php ENDPATH**/ ?>