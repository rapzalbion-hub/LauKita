<?php if (isset($component)) { $__componentOriginalfcad64dfa01b029ba835611407e96dec = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfcad64dfa01b029ba835611407e96dec = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-layout','data' => ['title' => 'Keranjang Pesanan']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Keranjang Pesanan']); ?>
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Pesanan</h1>
                <p class="mt-1 text-sm text-slate-600">Periksa kembali jumlah box atau paket tumpeng sebelum melanjutkan ke pemilihan tanggal pengiriman.</p>
            </div>
            <a href="<?php echo e(route('menu.index')); ?>" class="btn-forest-outline min-h-11 justify-center text-xs">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-4 w-4']); ?>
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
                <span>Tambah Menu Lain</span>
            </a>
        </div>

        <?php if(empty($summary['items'])): ?>
            <div class="mt-6 card-surface p-10 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-forest-50 text-forest-800">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cart','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart','class' => 'h-6 w-6']); ?>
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
                </span>
                <h2 class="mt-3 text-lg font-extrabold text-slate-900">Keranjang Pesanan Anda Masih Kosong</h2>
                <p class="mt-1 text-sm text-slate-600">Pilih Paket A, Paket B, Paket C, atau Tumpeng untuk memulai pemesanan.</p>
                <div class="mt-5">
                    <a href="<?php echo e(route('menu.index')); ?>" class="btn-forest">Lihat Katalog Menu</a>
                </div>
            </div>
        <?php else: ?>
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <form method="POST" action="<?php echo e(route('cart.update')); ?>" class="card-surface overflow-hidden">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="divide-y divide-slate-200">
                            <?php $__currentLoopData = $summary['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 sm:p-5">
                                    <div class="flex min-w-0 items-center gap-4">
                                        <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200">
                                            <?php if (isset($component)) { $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.food-illustration','data' => ['code' => $item['product']->code,'name' => $item['product_name'],'class' => 'h-16 w-20']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('food-illustration'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['code' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['product']->code),'name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['product_name']),'class' => 'h-16 w-20']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e)): ?>
<?php $attributes = $__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e; ?>
<?php unset($__attributesOriginalf4497eb02c7fde9c7eeb08c992ad970e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e)): ?>
<?php $component = $__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e; ?>
<?php unset($__componentOriginalf4497eb02c7fde9c7eeb08c992ad970e); ?>
<?php endif; ?>
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h3 class="break-words text-base font-extrabold text-slate-900"><?php echo e($item['product_name']); ?></h3>
                                            <p class="text-sm font-bold text-forest-800 tabular-nums">
                                                Rp<?php echo e(number_format((float) $item['unit_price'], 0, ',', '.')); ?> / <?php echo e($item['unit']); ?>

                                            </p>
                                            <p class="text-xs text-slate-600">
                                                <?php if($item['counts_toward_box_capacity']): ?>
                                                    Min. total 20 box (bisa campur Paket A - C)
                                                <?php else: ?>
                                                    Min. order: <?php echo e($item['min_order']); ?> <?php echo e($item['unit']); ?>

                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-4">
                                        <input type="hidden" name="items[<?php echo e($idx); ?>][product_id]" value="<?php echo e($item['product_id']); ?>">
                                        <div>
                                            <label for="qty-<?php echo e($idx); ?>" class="sr-only">Jumlah <?php echo e($item['product_name']); ?></label>
                                            <input type="number"
                                                   id="qty-<?php echo e($idx); ?>"
                                                   name="items[<?php echo e($idx); ?>][quantity]"
                                                   value="<?php echo e($item['quantity']); ?>"
                                                   min="0"
                                                   class="input-catering w-24 text-center font-bold tabular-nums">
                                        </div>
                                        <div class="min-w-[110px] shrink-0 text-right">
                                            <span class="block text-xs text-slate-500">Subtotal</span>
                                            <span class="block text-sm font-extrabold text-slate-900 tabular-nums">
                                                Rp<?php echo e(number_format((float) $item['subtotal'], 0, ',', '.')); ?>

                                            </span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="flex flex-col items-stretch gap-3 border-t border-slate-200 bg-slate-50 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                            <span class="text-xs text-slate-600">Ubah angka jumlah lalu klik Perbarui Keranjang</span>
                            <button type="submit" class="btn-forest-outline min-h-11 justify-center py-2 text-xs">Perbarui Keranjang</button>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-4">
                    <div class="card-surface p-5 space-y-4">
                        <h2 class="text-base font-extrabold text-slate-900">Ringkasan Estimasi</h2>

                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Total Nasi Box</dt>
                                <dd class="shrink-0 font-bold text-slate-900 tabular-nums"><?php echo e($summary['total_boxes']); ?> box</dd>
                            </div>
                            <?php if($summary['total_tumpeng'] > 0): ?>
                                <div class="flex justify-between gap-3">
                                    <dt class="min-w-0 text-slate-600">Total Tumpeng</dt>
                                    <dd class="shrink-0 font-bold text-slate-900 tabular-nums"><?php echo e($summary['total_tumpeng']); ?> paket</dd>
                                </div>
                            <?php endif; ?>
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Subtotal Menu</dt>
                                <dd class="shrink-0 text-right font-bold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $summary['subtotal'], 0, ',', '.')); ?></dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Estimasi Ongkir (Bojonegoro)</dt>
                                <dd class="shrink-0 text-right font-bold text-forest-800 tabular-nums">
                                    <?php if($summary['shipping_fee'] <= 0): ?>
                                        Gratis (&ge; 50 box)
                                    <?php else: ?>
                                        Rp<?php echo e(number_format((float) $summary['shipping_fee'], 0, ',', '.')); ?>

                                    <?php endif; ?>
                                </dd>
                            </div>
                            <div class="flex justify-between gap-3 border-t border-slate-200 pt-2.5 text-base">
                                <dt class="font-extrabold text-slate-900">Total Pesanan</dt>
                                <dd class="font-extrabold text-slate-900 tabular-nums">Rp<?php echo e(number_format((float) $summary['total_amount'], 0, ',', '.')); ?></dd>
                            </div>
                            <div class="flex justify-between gap-3 rounded-lg border border-forest-200 bg-forest-50 p-3">
                                <dt class="font-bold text-forest-900">DP (<?php echo e((int) $summary['dp_percentage']); ?>%)</dt>
                                <dd class="font-extrabold text-forest-800 tabular-nums">Rp<?php echo e(number_format((float) $summary['dp_amount'], 0, ',', '.')); ?></dd>
                            </div>
                        </dl>

                        <?php if($summary['total_boxes'] > 0 && $summary['total_boxes'] < 20): ?>
                            <div class="rounded-lg border border-amber-300 bg-amber-50 p-3 text-xs font-bold text-amber-950">
                                Total paket box saat ini <?php echo e($summary['total_boxes']); ?> box. Tambahkan <?php echo e(20 - $summary['total_boxes']); ?> box lagi (boleh campur Paket A - C) sebelum checkout.
                            </div>
                        <?php endif; ?>

                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn-forest w-full">
                            <span>Lanjut ke Form Pemesanan</span>
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-4 w-4']); ?>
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
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfcad64dfa01b029ba835611407e96dec)): ?>
<?php $attributes = $__attributesOriginalfcad64dfa01b029ba835611407e96dec; ?>
<?php unset($__attributesOriginalfcad64dfa01b029ba835611407e96dec); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfcad64dfa01b029ba835611407e96dec)): ?>
<?php $component = $__componentOriginalfcad64dfa01b029ba835611407e96dec; ?>
<?php unset($__componentOriginalfcad64dfa01b029ba835611407e96dec); ?>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views/customer/cart.blade.php ENDPATH**/ ?>