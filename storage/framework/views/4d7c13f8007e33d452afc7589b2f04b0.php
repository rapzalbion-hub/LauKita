<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Manajemen Pengeluaran Operasional','subtitle' => 'Catat biaya gas, listrik, transportasi, gaji, packaging, dan operasional dapur.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Pengeluaran Operasional','subtitle' => 'Catat biaya gas, listrik, transportasi, gaji, packaging, dan operasional dapur.']); ?>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Pengeluaran</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left">No. &amp; Tanggal</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-left">Keterangan</th>
                                <th class="px-4 py-3 text-left">Metode</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php $__empty_1 = true; $__currentLoopData = $expenses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $exp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="block font-extrabold text-slate-900"><?php echo e($exp->expense_number); ?></span>
                                        <span class="block text-xs text-slate-600"><?php echo e($exp->expense_date->translatedFormat('d M Y')); ?></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-800">
                                            <?php echo e($categories[$exp->category] ?? ucfirst($exp->category)); ?>

                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="block font-bold text-slate-900"><?php echo e($exp->title); ?></span>
                                        <?php if($exp->notes): ?>
                                            <span class="block text-xs text-slate-600"><?php echo e($exp->notes); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold uppercase text-slate-700"><?php echo e(str_replace('_', ' ', $exp->payment_method)); ?></td>
                                    <td class="px-4 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        Rp<?php echo e(number_format((float) $exp->amount, 0, ',', '.')); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-600">Belum ada catatan pengeluaran.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    <?php echo e($expenses->links()); ?>

                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catat Pengeluaran Baru</h2>
                <form method="POST" action="<?php echo e(route('owner.expenses.store')); ?>" class="mt-4 space-y-3.5">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="exp-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="exp-date" name="expense_date" value="<?php echo e(now()->toDateString()); ?>" required class="input-catering">
                    </div>
                    <div>
                        <label for="exp-cat" class="block text-xs font-bold text-slate-700 mb-1">Kategori Pengeluaran</label>
                        <select id="exp-cat" name="category" class="input-catering">
                            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($code); ?>"><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label for="exp-title" class="block text-xs font-bold text-slate-700 mb-1">Judul / Keperluan</label>
                        <input type="text" id="exp-title" name="title" required placeholder="Contoh: Isi Ulang Tabung Gas LPG 12kg" class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="exp-amount" class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                            <input type="number" id="exp-amount" name="amount" required placeholder="210000" class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="exp-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                            <select id="exp-method" name="payment_method" class="input-catering">
                                <option value="tunai">Tunai</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="exp-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                        <textarea id="exp-notes" name="notes" rows="2" placeholder="Catatan tambahan..." class="input-catering"></textarea>
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Pengeluaran</button>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\expenses\index.blade.php ENDPATH**/ ?>