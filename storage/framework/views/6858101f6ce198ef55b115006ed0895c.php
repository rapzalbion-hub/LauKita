<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Manajemen Pelanggan','subtitle' => 'Database pelanggan katering, nomor WhatsApp, alamat pengiriman, dan total transaksi.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Pelanggan','subtitle' => 'Database pelanggan katering, nomor WhatsApp, alamat pengiriman, dan total transaksi.']); ?>
    <div class="card-surface overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Daftar Pelanggan Terdaftar</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama Pelanggan</th>
                        <th class="px-4 py-3 text-left">WhatsApp &amp; Email</th>
                        <th class="px-4 py-3 text-left">Area &amp; Alamat</th>
                        <th class="px-4 py-3 text-center">Jumlah Order</th>
                        <th class="px-4 py-3 text-right">Total Nilai Pesanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cust): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3.5 font-extrabold text-slate-900"><?php echo e($cust->name); ?></td>
                            <td class="px-4 py-3.5">
                                <span class="block font-bold text-slate-800 tabular-nums"><?php echo e($cust->whatsapp); ?></span>
                                <span class="block text-xs text-slate-500"><?php echo e($cust->email ?? '-'); ?></span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block text-xs font-bold text-forest-800"><?php echo e($cust->area_name); ?></span>
                                <span class="block text-xs text-slate-600"><?php echo e($cust->address); ?></span>
                            </td>
                            <td class="px-4 py-3.5 text-center font-extrabold tabular-nums"><?php echo e($cust->orders_count); ?></td>
                            <td class="px-4 py-3.5 text-right font-extrabold text-forest-800 tabular-nums">
                                Rp<?php echo e(number_format((float) ($cust->orders_sum_total_amount ?? 0), 0, ',', '.')); ?>

                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-600">Belum ada data pelanggan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            <?php echo e($customers->links()); ?>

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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\customers\index.blade.php ENDPATH**/ ?>