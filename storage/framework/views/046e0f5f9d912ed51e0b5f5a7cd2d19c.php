<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Rekap Kebutuhan Bahan','role' => 'juru_masak','subtitle' => 'Rencana bahan berdasarkan pesanan yang sudah terkonfirmasi.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rekap Kebutuhan Bahan','role' => 'juru_masak','subtitle' => 'Rencana bahan berdasarkan pesanan yang sudah terkonfirmasi.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('kitchen.dashboard', ['date' => $selectedDate])); ?>" class="btn-neutral min-h-10 px-3 text-xs"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-left','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-left','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Kembali ke Dapur</a>
            <a href="<?php echo e(route('kitchen.recipes')); ?>" class="btn-neutral min-h-10 px-3 text-xs"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'utensils','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'utensils','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?> Kelola Resep</a>
            <a href="<?php echo e(route('kitchen.ingredients', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'pdf'])); ?>" class="btn-forest min-h-10 px-3 text-xs"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?> Unduh PDF</a>
        </div>
     <?php $__env->endSlot(); ?>

    <?php
        $miniTumpeng = collect($recap['product_summary'])->filter(fn ($p) => ! $p['counts_toward_box_capacity'] && str_contains(strtolower($p['name']), 'mini'))->sum('quantity');
        $largeTumpeng = collect($recap['product_summary'])->filter(fn ($p) => ! $p['counts_toward_box_capacity'] && (str_contains(strtolower($p['name']), 'besar') || str_contains(strtolower($p['name']), 'large')))->sum('quantity');
        $shortageCount = collect($recap['ingredients'])->filter(fn ($i) => $i['shortage_quantity'] > 0)->count();
        $formatQty = fn ($qty, $decimal = true) => $decimal ? number_format((float) $qty, 2, ',', '.') : number_format((float) $qty, 0, ',', '.');
        $dateId = fn ($date) => \Carbon\Carbon::parse($date, 'Asia/Jakarta')->translatedFormat('d F Y');
    ?>

    <div class="space-y-5">
        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#8A5032]">Periode produksi</p>
                    <h2 class="mt-1 text-xl font-bold text-[#402719]"><?php echo e($periodLabel); ?></h2>
                    <p class="mt-1 text-sm text-[#8B8178]"><?php echo e($recap['total_orders']); ?> pesanan terkonfirmasi dalam periode ini</p>
                </div>
                <form method="GET" action="<?php echo e(route('kitchen.ingredients')); ?>" class="flex flex-wrap items-end gap-2">
                    <label class="text-xs font-medium text-[#402719]">Tanggal mulai
                        <input type="date" name="start_date" value="<?php echo e($startDate); ?>" required class="input-catering mt-1 min-h-10 w-full sm:w-auto">
                    </label>
                    <label class="text-xs font-medium text-[#402719]">Tanggal akhir
                        <input type="date" name="end_date" value="<?php echo e($endDate); ?>" required min="<?php echo e($startDate); ?>" class="input-catering mt-1 min-h-10 w-full sm:w-auto">
                    </label>
                    <button class="btn-forest min-h-10 px-4">Tampilkan</button>
                    <div class="flex gap-1 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] p-1" aria-label="Pilih periode cepat">
                        <?php $__currentLoopData = [7 => '7 Hari Kedepan', 14 => '14 hari', 30 => '30 hari']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $days => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('kitchen.ingredients', ['period' => $days])); ?>" class="rounded-lg px-2.5 py-2 text-xs font-semibold <?php echo e($selectedPeriod === $days && $startDate === $todayDate ? 'bg-[#D35400] text-white' : 'text-[#70472F] hover:bg-white'); ?>"><?php echo e($label); ?></a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </form>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan produksi">
            <?php $__currentLoopData = [
                ['label' => 'Kotak diproduksi', 'value' => number_format($recap['total_boxes'], 0, ',', '.'), 'unit' => 'kotak', 'icon' => 'package'],
                ['label' => 'Tumpeng mini', 'value' => number_format($miniTumpeng, 0, ',', '.'), 'unit' => 'pesanan', 'icon' => 'cake'],
                ['label' => 'Tumpeng besar', 'value' => number_format($largeTumpeng, 0, ',', '.'), 'unit' => 'pesanan', 'icon' => 'cake'],
                ['label' => 'Jenis bahan', 'value' => number_format(count($recap['ingredients']), 0, ',', '.'), 'unit' => 'bahan', 'icon' => 'boxes'],
                ['label' => 'Stok kurang', 'value' => number_format($shortageCount, 0, ',', '.'), 'unit' => 'jenis bahan', 'icon' => 'triangle-alert'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-3"><p class="text-sm font-medium text-[#8B8178]"><?php echo e($stat['label']); ?></p><span class="rounded-xl bg-[#FFF0E3] p-2 text-[#D35400]"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => ''.e($stat['icon']).'','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => ''.e($stat['icon']).'','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span></div>
                    <p class="mt-3 text-2xl font-bold tabular-nums text-[#402719]"><?php echo e($stat['value']); ?></p><p class="text-xs text-[#8B8178]"><?php echo e($stat['unit']); ?></p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <?php if($pendingPurchases->isNotEmpty()): ?>
            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="font-bold text-[#402719]">Menunggu konfirmasi penerimaan</h2><p class="text-sm text-[#8B8178]">Stok belum berubah sampai bahan diterima dan dikonfirmasi.</p></div></div>
                <div class="mt-3 space-y-2">
                    <?php $__currentLoopData = $pendingPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between">
                            <div><p class="font-semibold text-[#402719]"><?php echo e($purchase->purchase_number); ?> <span class="text-sm font-normal text-[#8B8178]">· <?php echo e($purchase->buyer?->name); ?></span></p><p class="text-xs text-[#8B8178]"><?php echo e($purchase->items->map(fn ($item) => $item->ingredient?->name . ' ' . $formatQty($item->quantity) . ' ' . ($item->unit?->symbol ?? ''))->join(', ')); ?></p></div>
                            <form method="POST" action="<?php echo e(route('kitchen.purchases.receive', $purchase)); ?>" onsubmit="return confirm('Konfirmasi bahwa seluruh bahan pada nota ini sudah diterima?')"><?php echo csrf_field(); ?><button class="btn-forest min-h-10 px-3 text-xs">Konfirmasi diterima</button></form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>
        <?php endif; ?>

        <?php if($recap['total_orders'] === 0): ?>
            <section class="rounded-2xl border border-dashed border-[#D8C4AE] bg-white px-5 py-12 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFF0E3] text-[#D35400]"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'calendar-search','class' => 'h-7 w-7']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'calendar-search','class' => 'h-7 w-7']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></div>
                <h2 class="mt-4 text-lg font-bold text-[#402719]">Belum ada pesanan terkonfirmasi</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-[#8B8178]">Belum ada kebutuhan produksi untuk periode <?php echo e($dateId($startDate)); ?><?php echo e($startDate !== $endDate ? ' sampai ' . $dateId($endDate) : ''); ?>. Pesanan yang dibatalkan tidak dihitung.</p>
            </section>
        <?php else: ?>
            <?php if(empty($recap['ingredients'])): ?>
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-[#70472F]">Pesanan terkonfirmasi ada, tetapi belum ada rincian resep bahan untuk periode ini. Periksa resep produk di <a class="font-semibold underline" href="<?php echo e(route('kitchen.recipes')); ?>">Kelola Resep</a>.</section>
            <?php endif; ?>
            <section class="overflow-hidden rounded-2xl border border-[#EADCCB] bg-white shadow-sm">
                <div class="flex flex-col gap-1 border-b border-[#EADCCB] px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5"><div><h2 class="font-bold text-[#402719]">Kebutuhan bahan</h2><p class="text-sm text-[#8B8178]">Jumlah dihitung dari resep tersimpan dan kuantitas pesanan.</p></div><span class="text-xs text-[#8B8178]"><?php echo e(count($recap['ingredients'])); ?> jenis bahan</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-sm">
                        <thead class="bg-[#FFF7EC] text-xs uppercase tracking-wide text-[#70472F]"><tr><th class="px-4 py-3 text-left">Nama bahan</th><th class="px-4 py-3 text-right">Kebutuhan</th><th class="px-4 py-3 text-right">Stok gudang</th><th class="px-4 py-3 text-right">Kekurangan</th><th class="px-4 py-3 text-center">Status</th><th class="px-4 py-3 text-left">Tindakan</th></tr></thead>
                        <tbody class="divide-y divide-[#F0E5D9]">
                            <?php $__currentLoopData = $recap['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $state = !empty($ing['is_checked']) && $ing['shortage_quantity'] <= 0
                                        ? 'siap_produksi'
                                        : ($ing['shopping_status'] ?? ($ing['shortage_quantity'] > 0 ? 'perlu_dibeli' : 'tersedia'));
                                    [$stateLabel, $stateClass] = match($state) {
                                        'menunggu_penerimaan' => ['Menunggu Pembelian', 'bg-amber-100 text-amber-900'],
                                        'sudah_dibeli' => ['Sudah Dibeli', 'bg-blue-100 text-blue-900'],
                                        'siap_produksi' => ['Siap Produksi', 'bg-green-100 text-green-900'],
                                        'ditugaskan_belanja' => ['Ditugaskan Belanja', 'bg-orange-100 text-orange-900'],
                                        'belum_tersedia' => ['Belum Tersedia', 'bg-slate-100 text-slate-700'],
                                        default => $ing['shortage_quantity'] > 0 ? ['Kurang', 'bg-red-100 text-red-900'] : ['Cukup', 'bg-green-100 text-green-900'],
                                    };
                                ?>
                                <tr class="align-top <?php echo e($ing['shortage_quantity'] > 0 ? 'bg-red-50/40' : ''); ?>">
                                    <td class="px-4 py-4"><p class="font-semibold text-[#402719]"><?php echo e($ing['name']); ?></p><?php if(!empty($ing['sku'])): ?><p class="mt-0.5 text-xs text-[#8B8178]"><?php echo e($ing['sku']); ?></p><?php endif; ?></td>
                                    <td class="px-4 py-4 text-right font-semibold tabular-nums text-[#402719]"><?php echo e($formatQty($ing['required_quantity'], $ing['is_decimal'])); ?> <?php echo e($ing['unit']); ?></td>
                                    <td class="px-4 py-4 text-right tabular-nums text-[#70472F]"><?php echo e($formatQty($ing['available_stock'], $ing['is_decimal'])); ?> <?php echo e($ing['unit']); ?></td>
                                    <td class="px-4 py-4 text-right font-semibold tabular-nums <?php echo e($ing['shortage_quantity'] > 0 ? 'text-red-700' : 'text-[#8B8178]'); ?>"><?php echo e($formatQty($ing['shortage_quantity'], $ing['is_decimal'])); ?> <?php echo e($ing['unit']); ?></td>
                                    <td class="px-4 py-4 text-center"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold <?php echo e($stateClass); ?>"><?php echo e($stateLabel); ?></span><?php if($ing['shortage_quantity'] > 0 && !empty($ing['assigned_buyer_name'])): ?><p class="mt-1 text-xs text-[#8B8178]"><?php echo e($ing['assigned_buyer_name']); ?></p><?php endif; ?></td>
                                    <td class="px-4 py-4">
                                        <details class="group">
                                            <summary class="cursor-pointer list-none rounded-lg border border-[#EADCCB] px-3 py-2 text-center text-xs font-semibold text-[#8A5032] hover:bg-[#FFF7EC]">Lihat detail</summary>
                                            <div class="absolute z-10 mt-2 w-[min(32rem,calc(100vw-2rem))] rounded-xl border border-[#EADCCB] bg-white p-4 text-left shadow-xl" style="position:relative; width:min(32rem,calc(100vw - 2rem));">
                                                <h3 class="font-bold text-[#402719]">Pemakaian <?php echo e($ing['name']); ?></h3>
                                                <p class="mt-1 text-xs text-[#8B8178]">Dasar hitung: resep aktif dari database · periode <?php echo e($periodLabel); ?></p>
                                                <div class="mt-3 space-y-2">
                                                    <?php $__empty_1 = true; $__currentLoopData = $ing['recipe_breakdown'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $use): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                        <div class="flex items-start justify-between gap-3 border-b border-[#F0E5D9] pb-2 text-xs"><div><p class="font-semibold text-[#402719]"><?php echo e($use['product_name']); ?></p><p class="text-[#8B8178]"><?php echo e($use['quantity']); ?> <?php echo e($use['product_unit']); ?> pada <?php echo e($use['orders_count']); ?> baris pesanan × <?php echo e($formatQty($use['recipe_per_unit'])); ?> <?php echo e($use['recipe_unit']); ?></p></div><p class="whitespace-nowrap font-semibold text-[#402719]"><?php echo e($formatQty($use['required_quantity'])); ?> <?php echo e($ing['unit']); ?></p></div>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                        <p class="text-xs text-[#8B8178]">Tidak ada rincian resep untuk bahan ini.</p>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </details>
                                        <?php if($ing['shortage_quantity'] > 0 && !empty($ing['checklist_id'])): ?>
                                            <?php if(in_array($state, ['ditugaskan_belanja', 'menunggu_penerimaan', 'sudah_dibeli'], true)): ?>
                                                <p class="mt-2 text-xs text-[#8B8178]"><?php echo e($state === 'menunggu_penerimaan' ? 'Nota diunggah; tunggu penerimaan.' : ($state === 'sudah_dibeli' ? 'Pembelian diterima.' : 'Tugas belanja telah diberikan.')); ?></p>
                                            <?php else: ?>
                                                <form method="POST" action="<?php echo e(route('kitchen.checklists.approve', $ing['checklist_id'])); ?>" class="mt-2 flex min-w-44 flex-col gap-2"><?php echo csrf_field(); ?>
                                                    <select name="assigned_buyer_id" class="input-catering min-h-9 w-full text-xs" required><option value="">Pilih petugas belanja</option><?php $__currentLoopData = $procurementStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
                                                    <button class="btn-forest min-h-9 px-2 text-xs" <?php if($procurementStaff->isEmpty()): echo 'disabled'; endif; ?>>Tugaskan Belanja</button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <?php if(!empty($recap['daily_breakdown'])): ?>
                <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
                    <div><h2 class="font-bold text-[#402719]">Rencana produksi harian</h2><p class="text-sm text-[#8B8178]">Pilih hari untuk melihat kebutuhan bahan pada tanggal tersebut.</p></div>
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                        <?php $__currentLoopData = $recap['daily_breakdown']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <details class="min-w-56 flex-1 rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-3 open:border-[#D35400] open:bg-[#FFF7EC]">
                                <summary class="cursor-pointer list-none"><p class="font-semibold text-[#402719]"><?php echo e($dateId($day['date'])); ?></p><p class="mt-1 text-xs text-[#8B8178]"><?php echo e($day['orders_count']); ?> pesanan · <?php echo e(number_format($day['total_boxes'], 0, ',', '.')); ?> kotak · <?php echo e(number_format($day['total_tumpeng'], 0, ',', '.')); ?> tumpeng</p><span class="mt-2 inline-block text-xs font-semibold text-[#D35400]"><?php echo e(count($day['ingredients'])); ?> bahan diperlukan</span></summary>
                                <a class="mt-3 block border-t border-[#EADCCB] pt-2 text-xs font-semibold text-[#8A5032] underline" href="<?php echo e(route('kitchen.ingredients', ['date' => $day['date']])); ?>">Buka rekap harian dan penugasan</a>
                                <div class="mt-3 space-y-1 border-t border-[#EADCCB] pt-2"><?php $__empty_1 = true; $__currentLoopData = $day['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dailyIng): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><div class="flex justify-between gap-2 text-xs"><span class="text-[#70472F]"><?php echo e($dailyIng['name']); ?></span><span class="whitespace-nowrap font-semibold text-[#402719]"><?php echo e($formatQty($dailyIng['required_quantity'])); ?> <?php echo e($dailyIng['unit']); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p class="text-xs text-[#8B8178]">Tidak ada kebutuhan bahan hari ini.</p><?php endif; ?></div>
                            </details>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/kitchen/ingredients.blade.php ENDPATH**/ ?>