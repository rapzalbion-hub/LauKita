<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Manajemen Pesanan','subtitle' => 'Verifikasi DP, konfirmasi jadwal produksi, dan cetak nota pesanan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Pesanan','subtitle' => 'Verifikasi DP, konfirmasi jadwal produksi, dan cetak nota pesanan.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <a href="<?php echo e(route('owner.orders.index', array_merge(request()->query(), ['export' => 'csv']))); ?>" class="btn-forest-outline text-xs py-2 px-3.5">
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
     <?php $__env->endSlot(); ?>

    <!-- Search & Filter Bar sesuai Prototype Manajemen Pesanan -->
    <div class="card-surface p-4 sm:p-5">
        <form method="GET" action="<?php echo e(route('owner.orders.index')); ?>" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
            <div class="sm:col-span-4">
                <label for="search-q" class="sr-only">Cari nama atau nomor pesanan</label>
                <input type="search" id="search-q" name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari nama / nomor pesanan..." class="input-catering">
            </div>

            <div class="sm:col-span-3">
                <label for="filter-status" class="sr-only">Filter Status</label>
                <select id="filter-status" name="status" class="input-catering">
                    <option value="semua">Semua Status Pesanan</option>
                    <?php $__currentLoopData = \App\Models\Order::statusLabels(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php if(request('status') === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="filter-date" class="sr-only">Tanggal Pengiriman</label>
                <input type="date" id="filter-date" name="delivery_date" value="<?php echo e(request('delivery_date')); ?>" class="input-catering">
            </div>

            <div class="sm:col-span-2">
                <label for="filter-product" class="sr-only">Produk</label>
                <select id="filter-product" name="product_id" class="input-catering">
                    <option value="">Semua Paket</option>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prod): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($prod->id); ?>" <?php if((int) request('product_id') === $prod->id): echo 'selected'; endif; ?>><?php echo e($prod->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" class="btn-forest w-full px-3">Filter</button>
            </div>
        </form>

        <!-- 4 Kartu Ringkasan Status sesuai Prototype Manajemen Pesanan -->
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                <span class="block text-xs font-bold text-slate-600">Total Order</span>
                <span class="mt-1 block text-2xl font-extrabold text-slate-900 tabular-nums"><?php echo e($counts['total']); ?></span>
            </div>
            <div class="rounded-xl border border-amber-300 bg-amber-50/50 p-3.5">
                <span class="block text-xs font-bold text-amber-900">Menunggu DP</span>
                <span class="mt-1 block text-2xl font-extrabold text-red-700 tabular-nums"><?php echo e($counts['menunggu_dp']); ?></span>
            </div>
            <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-3.5">
                <span class="block text-xs font-bold text-sky-900">Produksi</span>
                <span class="mt-1 block text-2xl font-extrabold text-sky-900 tabular-nums"><?php echo e($counts['produksi']); ?></span>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5">
                <span class="block text-xs font-bold text-emerald-900">Selesai</span>
                <span class="mt-1 block text-2xl font-extrabold text-forest-800 tabular-nums"><?php echo e($counts['selesai']); ?></span>
            </div>
        </div>

        <!-- Quick Pill Filter Tabs (Semua | Menunggu | Dikonfirmasi | Produksi | Selesai) -->
        <div class="mt-4 flex flex-wrap items-center gap-2">
            <?php $__currentLoopData = ['semua' => 'Semua', 'menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi', 'produksi' => 'Produksi', 'selesai' => 'Selesai']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tabKey => $tabLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('owner.orders.index', ['status' => $tabKey])); ?>"
                   class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-bold min-h-[38px] <?php echo e($activeTab === $tabKey ? 'bg-forest-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200'); ?>">
                    <?php echo e($tabLabel); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <!-- Tabel Pesanan sesuai Prototype Manajemen Pesanan -->
    <div class="mt-5 card-surface overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-700">
                    <tr>
                        <th class="px-4 py-3.5">No. Order</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Tanggal Kirim</th>
                        <th class="px-4 py-3.5">Paket &amp; Jumlah</th>
                        <th class="px-4 py-3.5">Total &amp; DP</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="hover:bg-cream-50/70">
                            <td class="px-4 py-3.5 font-extrabold text-slate-900 whitespace-nowrap">
                                <a href="<?php echo e(route('owner.orders.show', $order->id)); ?>" class="hover:text-forest-800 underline">
                                    <?php echo e($order->order_number); ?>

                                </a>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block font-bold text-slate-900"><?php echo e($order->customer_name); ?></span>
                                <span class="block text-xs text-slate-600 tabular-nums"><?php echo e($order->customer_whatsapp); ?></span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-slate-800">
                                <?php echo e($order->delivery_date->translatedFormat('d M Y')); ?>

                                <span class="block text-xs text-slate-500"><?php echo e($order->delivery_time); ?> WIB</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block font-semibold text-slate-900">
                                    <?php echo e($order->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ')); ?>

                                </span>
                                <span class="block text-xs text-slate-600 tabular-nums">Total: <?php echo e($order->total_boxes); ?> box</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap tabular-nums">
                                <span class="block font-extrabold text-slate-900">Rp<?php echo e(number_format((float) $order->total_amount, 0, ',', '.')); ?></span>
                                <span class="block text-xs text-forest-800 font-semibold">Dibayar: Rp<?php echo e(number_format((float) $order->paid_amount, 0, ',', '.')); ?></span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $order->status,'label' => $order->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->status_label)]); ?>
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
                                    <span class="text-[11px] font-semibold text-slate-600"><?php echo e($order->payment_status_label); ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="<?php echo e(route('owner.orders.show', $order->id)); ?>" class="btn-forest-outline px-3 py-1.5 text-xs">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center">
                                <p class="text-base font-bold text-slate-900">Tidak ada pesanan yang ditemukan.</p>
                                <p class="mt-1 text-xs text-slate-600">Ubah filter pencarian atau buat pesanan baru melalui halaman pelanggan.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            <?php echo e($orders->links()); ?>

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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\orders\index.blade.php ENDPATH**/ ?>