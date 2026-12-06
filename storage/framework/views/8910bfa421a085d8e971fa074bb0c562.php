<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Dashboard Owner','subtitle' => 'Ringkasan operasional LauKita · '.e($periodSubtitle).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Owner','subtitle' => 'Ringkasan operasional LauKita · '.e($periodSubtitle).'']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="grid w-full grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center lg:w-auto lg:justify-end">
            <form method="GET" action="<?php echo e(route('owner.dashboard')); ?>" class="col-span-2 flex min-w-0 items-center gap-2 sm:col-span-1">
                <label for="owner-dashboard-date" class="sr-only">Pilih Tanggal Dashboard Owner</label>
                <input type="date"
                       id="owner-dashboard-date"
                       name="date"
                       value="<?php echo e($selectedDate); ?>"
                       onchange="this.form.submit()"
                       class="input-catering min-w-0 flex-1 py-1.5 text-xs font-bold sm:w-40 sm:flex-none">
                <button type="submit" class="btn-forest shrink-0 px-3.5 py-2 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="<?php echo e(route('owner.dashboard', ['date' => $todayDate])); ?>"
               class="inline-flex min-h-11 items-center justify-center rounded-lg border px-3 py-2 text-xs font-semibold whitespace-nowrap <?php echo e(! $isRangeMode && $selectedDate === $todayDate ? 'border-terracotta-strong bg-terracotta-strong text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-cream-100'); ?>">
                Hari Ini
            </a>

            <a href="<?php echo e(route('owner.dashboard', ['date' => '7days'])); ?>"
               class="inline-flex min-h-11 items-center justify-center rounded-lg border px-3 py-2 text-xs font-semibold whitespace-nowrap <?php echo e($isRangeMode ? 'border-terracotta-strong bg-terracotta-strong text-white' : 'border-slate-300 bg-white text-slate-700 hover:bg-cream-100'); ?>">
                7 Hari
            </a>

            <a href="<?php echo e(route('owner.orders.index', ['status' => 'menunggu'])); ?>"
               aria-label="Notifikasi: <?php echo e($pendingVerificationsCount); ?> pembayaran menunggu verifikasi"
               title="<?php echo e($pendingVerificationsCount); ?> pembayaran menunggu verifikasi"
               class="relative col-span-2 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-700 hover:bg-cream-100 sm:col-span-1">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bell','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bell','class' => 'h-4 w-4']); ?>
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
                <span class="sm:hidden">Notifikasi</span>
                <?php if($pendingVerificationsCount > 0): ?>
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-terracotta-strong px-1.5 py-0.5 text-[11px] font-bold leading-none text-white tabular-nums"><?php echo e($pendingVerificationsCount); ?></span>
                <?php endif; ?>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <section aria-label="Statistik utama <?php echo e($periodTitle); ?>" class="grid grid-cols-1 gap-3 min-[480px]:grid-cols-2 xl:grid-cols-4 xl:gap-4">
        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-slate-600">Omzet · <?php echo e($periodTitle); ?></span>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-cream-100 text-warm-brown"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'wallet','class' => 'h-[18px] w-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'wallet','class' => 'h-[18px] w-[18px]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
            </div>
            <div>
                <p class="mt-3 text-xl font-bold leading-tight text-dark-brown tabular-nums sm:text-2xl">Rp<?php echo e(number_format((float) $salesToday, 0, ',', '.')); ?></p>
                <p class="mt-2 text-xs text-slate-600">
                Bulan ini: Rp<?php echo e(number_format((float) $monthSummary['total_order_value'], 0, ',', '.')); ?>

                </p>
            </div>
        </article>

        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-slate-600">Pesanan · <?php echo e($periodTitle); ?></span>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-sky-50 text-sky-800"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'orders','class' => 'h-[18px] w-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'orders','class' => 'h-[18px] w-[18px]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
            </div>
            <div>
                <p class="mt-3 text-xl font-bold leading-tight text-dark-brown tabular-nums sm:text-2xl"><?php echo e($ordersTodayCount); ?> <span class="text-base font-semibold">pesanan</span></p>
                <p class="mt-2 text-xs text-slate-600"><?php echo e($inProductionCount); ?> dalam produksi · <?php echo e($completedOrdersCount); ?> selesai</p>
            </div>
        </article>

        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-slate-600">Produksi · <?php echo e($periodTitle); ?></span>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-800"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chef','class' => 'h-[18px] w-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chef','class' => 'h-[18px] w-[18px]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
            </div>
            <div>
                <p class="mt-3 text-xl font-bold leading-tight text-dark-brown tabular-nums sm:text-2xl"><?php echo e($boxesTodayCount); ?> <span class="text-base font-semibold">box</span></p>
                <p class="mt-2 text-xs text-slate-600">
                <?php if($isRangeMode): ?>
                    Batas harian <?php echo e($maxDailyBoxes); ?> box <?php if($tumpengPeriodCount > 0): ?> · <?php echo e($tumpengPeriodCount); ?> tumpeng <?php endif; ?>
                <?php else: ?>
                    Kapasitas <?php echo e($boxesTodayCount); ?> / <?php echo e($maxDailyBoxes); ?> box <?php if($tumpengPeriodCount > 0): ?> · <?php echo e($tumpengPeriodCount); ?> tumpeng <?php endif; ?>
                <?php endif; ?>
                </p>
            </div>
        </article>

        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <div class="flex items-center justify-between gap-3">
                <span class="text-xs font-semibold text-slate-600">Belum lunas · piutang</span>
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-amber-50 text-amber-900"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-[18px] w-[18px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-[18px] w-[18px]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
            </div>
            <div>
                <p class="mt-3 text-xl font-bold leading-tight text-dark-brown tabular-nums sm:text-2xl">Rp<?php echo e(number_format((float) $totalUnpaidAmount, 0, ',', '.')); ?></p>
                <p class="mt-2 text-xs text-slate-600"><?php echo e($unpaidOrdersCount); ?> pesanan menunggu pembayaran/verifikasi</p>
            </div>
        </article>
    </section>

    <section aria-label="Jadwal produksi tujuh hari" class="card-surface mt-5 p-4 sm:p-5">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-dark-brown">Jadwal produksi</h2>
                <p class="mt-1 text-xs text-slate-600">Pilih tanggal untuk melihat ringkasan pesanan hari itu.</p>
            </div>
            <span class="text-xs font-medium text-slate-600"><?php echo e($periodSubtitle); ?></span>
        </div>
        <div class="-mx-1 overflow-x-auto px-1 pb-1 xl:overflow-visible">
            <div class="flex w-max gap-2 xl:grid xl:w-full xl:grid-cols-7">
            <?php $__currentLoopData = $dailyScheduleSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $isDayActive = $selectedDate === $dayRow['date'];
                ?>
                <a href="<?php echo e(route('owner.dashboard', ['date' => $dayRow['date']])); ?>"
                   aria-current="<?php echo e($isDayActive ? 'date' : 'false'); ?>"
                   class="min-h-[88px] w-[132px] shrink-0 rounded-xl border p-3 text-left transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta xl:w-auto <?php echo e($isDayActive ? 'border-terracotta-strong bg-orange-50 text-dark-brown' : 'border-slate-200 bg-white text-slate-700 hover:border-terracotta-strong hover:bg-cream-50'); ?>">
                    <span class="flex items-center justify-between gap-2 text-xs font-semibold <?php echo e($isDayActive ? 'text-dark-brown' : 'text-slate-600'); ?>">
                        <?php echo e($dayRow['label']); ?>

                        <?php if($dayRow['orders_count'] > 0): ?>
                            <span class="h-2 w-2 shrink-0 rounded-full bg-emerald-500" title="Ada produksi" aria-label="Ada produksi"></span>
                        <?php endif; ?>
                    </span>
                    <span class="mt-2 block text-sm font-bold tabular-nums"><?php echo e($dayRow['total_boxes']); ?> box</span>
                    <span class="mt-0.5 block text-xs text-slate-600"><?php echo e($dayRow['orders_count']); ?> pesanan <?php if($dayRow['total_tumpeng'] > 0): ?> · <?php echo e($dayRow['total_tumpeng']); ?> tumpeng <?php endif; ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan keuangan bulan ini" class="mt-5 grid grid-cols-1 gap-3 lg:grid-cols-3 lg:gap-4">
        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <h2 class="text-xs font-semibold text-slate-600">Penjualan produk bulan ini</h2>
            <p class="mt-3 text-xl font-bold text-dark-brown tabular-nums sm:text-2xl">Rp<?php echo e(number_format((float) $monthSummary['product_sales_revenue'], 0, ',', '.')); ?></p>
            <p class="mt-2 text-xs text-slate-600">HPP terjual <span class="font-semibold text-dark-brown tabular-nums">Rp<?php echo e(number_format((float) $monthSummary['total_hpp_sold'], 0, ',', '.')); ?></span></p>
        </article>

        <article class="card-surface flex min-h-36 flex-col justify-between p-4 sm:p-5">
            <h2 class="text-xs font-semibold text-slate-600">Pengeluaran bulan ini</h2>
            <p class="mt-3 text-xl font-bold text-dark-brown tabular-nums sm:text-2xl">Rp<?php echo e(number_format((float) $monthSummary['total_expenses'], 0, ',', '.')); ?></p>
            <p class="mt-2 text-xs text-slate-600">Operasional <span class="font-semibold text-dark-brown tabular-nums">Rp<?php echo e(number_format((float) $monthSummary['operational_expenses'], 0, ',', '.')); ?></span></p>
        </article>

        <article class="card-surface flex min-h-36 flex-col justify-between border-emerald-200 bg-emerald-50/50 p-4 sm:p-5">
            <h2 class="text-xs font-semibold text-emerald-900">Estimasi laba bersih operasional</h2>
            <p class="mt-3 text-xl font-bold text-emerald-900 tabular-nums sm:text-2xl">Rp<?php echo e(number_format((float) $monthSummary['net_operating_profit'], 0, ',', '.')); ?></p>
            <a href="<?php echo e(route('owner.finance.index')); ?>" class="mt-2 inline-flex min-h-9 w-fit items-center gap-1 text-xs font-semibold text-emerald-900 underline underline-offset-2">Detail laba <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
        </article>
    </section>

    <section aria-label="Grafik aktivitas tujuh hari" class="mt-5 grid min-w-0 grid-cols-1 gap-4 lg:grid-cols-2">
        <article class="card-surface flex min-w-0 flex-col p-4 sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-dark-brown">Omzet harian</h2>
                    <p class="mt-1 text-xs text-slate-600">Periode ini dibandingkan dengan 7 hari sebelumnya.</p>
                </div>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium">
                    <span class="inline-flex items-center gap-1.5 text-slate-700">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-600"></span> 7 hari lalu
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-slate-700">
                        <span class="h-2.5 w-2.5 rounded-full bg-warm-brown"></span> Periode ini
                    </span>
                </div>
            </div>

            <div class="relative mt-4 min-h-[250px] flex-1">
                <canvas id="ownerSalesChart" aria-label="Grafik omzet harian tujuh hari" role="img"></canvas>
            </div>

            <div class="mt-5 border-t border-slate-200 pt-4">
                <h3 class="text-xs font-semibold text-slate-600">Produk terlaris · <?php echo e($periodTitle); ?></h3>
                <div class="mt-2.5 grid grid-cols-2 gap-2.5 sm:grid-cols-3 xl:grid-cols-5">
                    <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="min-w-0 rounded-lg border border-slate-200 bg-cream-50 px-3 py-2">
                            <span class="block text-xs font-bold text-slate-900 truncate"><?php echo e($tp->product_name); ?></span>
                            <span class="block text-sm font-extrabold text-forest-800 tabular-nums"><?php echo e((int) $tp->total_qty); ?> terjual</span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="col-span-full text-xs text-slate-600">Belum ada data penjualan produk pada periode ini.</p>
                    <?php endif; ?>
                </div>
            </div>
        </article>

        <article class="card-surface flex min-w-0 flex-col p-4 sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-dark-brown">Pesanan dan produksi</h2>
                    <p class="mt-1 text-xs text-slate-600">Jumlah pesanan dan box per tanggal.</p>
                </div>
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium">
                    <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="h-2.5 w-2.5 rounded-sm bg-terracotta-strong"></span> Produksi (box)</span>
                    <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span> Pesanan</span>
                </div>
            </div>

            <div class="relative mt-4 min-h-[250px] flex-1">
                <canvas id="ownerOperationsChart" aria-label="Grafik jumlah box produksi dan pesanan per hari" role="img"></canvas>
            </div>
            <p class="mt-3 text-xs text-slate-600">Jadwal kosong ditampilkan sebagai nol.</p>

            <div class="mt-5 border-t border-border pt-4">
                <h3 class="text-xs font-semibold text-slate-700">Komposisi Paket A–C · <?php echo e($periodTitle); ?></h3>
                <?php if(collect($packageMixData)->sum() > 0): ?>
                    <div class="mt-3 grid items-center gap-4 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)]">
                        <div class="relative mx-auto h-40 w-full max-w-[210px]">
                            <canvas id="ownerPackageMixChart" aria-label="Komposisi jumlah paket A, B, dan C" role="img"></canvas>
                        </div>
                        <ul class="space-y-2 text-xs text-slate-700">
                            <?php $__currentLoopData = $packageMixLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="flex items-center justify-between gap-3">
                                    <span class="flex min-w-0 items-center gap-2">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full <?php echo e(['bg-terracotta-strong', 'bg-warm-brown', 'bg-orange-300'][$index] ?? 'bg-slate-400'); ?>"></span>
                                        <span class="truncate"><?php echo e($label); ?></span>
                                    </span>
                                    <span class="shrink-0 font-semibold tabular-nums"><?php echo e(number_format((int) ($packageMixData[$index] ?? 0), 0, ',', '.')); ?> box</span>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php else: ?>
                    <p class="mt-2 text-xs text-slate-600">Belum ada penjualan Paket A, B, atau C pada periode ini.</p>
                <?php endif; ?>
            </div>
        </article>
    </section>

    <section aria-label="Pesanan terbaru <?php echo e($periodTitle); ?>" class="card-surface mt-5 min-w-0 p-4 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-base font-bold text-dark-brown">Pesanan · <?php echo e($periodTitle); ?></h2>
                <p class="mt-1 text-xs text-slate-600"><?php echo e($latestOrders->count()); ?> pesanan terbaru pada periode ini.</p>
            </div>
            <a href="<?php echo e(route('owner.orders.index')); ?>" class="inline-flex min-h-10 items-center gap-1 text-xs font-semibold text-warm-brown underline underline-offset-2">Lihat semua <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-3.5 w-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></a>
        </div>

        <div class="mt-4 overflow-x-auto rounded-lg border border-slate-200">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead>
                    <tr>
                        <th class="px-3 py-3">Pesanan</th>
                        <th class="px-3 py-3">Pelanggan</th>
                        <th class="px-3 py-3">Menu</th>
                        <th class="px-3 py-3">Pengiriman</th>
                        <th class="px-3 py-3">Total / DP</th>
                        <th class="px-3 py-3">Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $latestOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="px-3 py-3 font-semibold"><a href="<?php echo e(route('owner.orders.show', $ord->id)); ?>" class="text-warm-brown underline underline-offset-2"><?php echo e($ord->order_number); ?></a></td>
                        <td class="px-3 py-3 text-slate-700"><?php echo e($ord->customer_name); ?></td>
                        <td class="max-w-64 px-3 py-3 text-slate-700"><span class="block truncate"><?php echo e($ord->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ')); ?></span></td>
                        <td class="px-3 py-3 whitespace-nowrap text-slate-700"><?php echo e($ord->delivery_date->translatedFormat('d M Y')); ?></td>
                        <td class="px-3 py-3 whitespace-nowrap tabular-nums"><span class="block font-semibold text-dark-brown">Rp<?php echo e(number_format((float) $ord->total_amount, 0, ',', '.')); ?></span><span class="text-xs text-slate-600">DP Rp<?php echo e(number_format((float) $ord->dp_amount, 0, ',', '.')); ?></span></td>
                        <td class="px-3 py-3"><?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ord->status,'label' => $ord->status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->status_label)]); ?>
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
                    <tr><td colspan="6" class="px-3 py-8 text-center text-sm text-slate-600">Belum ada pesanan untuk <?php echo e($periodTitle); ?>.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Peringatan Stok Bahan Menipis & Notifikasi Operasional -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Stok Bahan Menipis</h2>
                <a href="<?php echo e(route('owner.inventory.index')); ?>" class="text-xs font-bold text-forest-800 hover:underline">Kelola Persediaan</a>
            </div>

            <div class="mt-3 space-y-2.5">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockIngredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm">
                        <div class="min-w-0">
                            <span class="font-extrabold text-amber-950"><?php echo e($ing->name); ?></span>
                            <span class="block text-xs text-amber-900">Minimum stok: <?php echo e((float) $ing->minimum_stock); ?> <?php echo e($ing->unit?->symbol); ?></span>
                        </div>
                        <span class="badge-red shrink-0">Sisa: <?php echo e((float) $ing->current_stock); ?> <?php echo e($ing->unit?->symbol); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 text-sm font-semibold text-emerald-950">
                        Seluruh stok bahan baku berada di atas batas minimum aman.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Sistem Terbaru</h2>
                <a href="<?php echo e(route('owner.production.index')); ?>" class="text-xs font-bold text-forest-800 hover:underline">Lihat Rekap Dapur</a>
            </div>

            <div class="mt-3 space-y-2.5">
                <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="rounded-xl border border-slate-200 bg-cream-50 px-4 py-2.5 text-sm">
                        <p class="font-bold text-slate-900"><?php echo e($notif->data['title'] ?? 'Notifikasi'); ?></p>
                        <p class="text-xs text-slate-600"><?php echo e($notif->data['message'] ?? ''); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-4 text-sm text-slate-600">
                        Tidak ada notifikasi tertunda saat ini.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') return;

            const salesCanvas = document.getElementById('ownerSalesChart');
            if (salesCanvas) {
                new window.Chart(salesCanvas, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($chartLabels, 15, 512) ?>,
                        datasets: [
                            {
                                label: 'Periode ini',
                                data: <?php echo json_encode($currentWeekData, 15, 512) ?>,
                                borderColor: '#8A5032',
                                backgroundColor: 'rgba(211, 84, 0, 0.12)',
                                borderWidth: 2.5,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                tension: 0.3,
                                fill: true
                            },
                            {
                                label: '7 hari lalu',
                                data: <?php echo json_encode($previousWeekData, 15, 512) ?>,
                                borderColor: '#3B82F6',
                                backgroundColor: 'transparent',
                                borderWidth: 2,
                                borderDash: [4, 4],
                                pointRadius: 2,
                                tension: 0.3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { maxRotation: 0 } },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(64, 39, 25, 0.08)' },
                                ticks: {
                                    callback: function(val) {
                                        return 'Rp' + Number(val).toLocaleString('id-ID');
                                    }
                                }
                            }
                        }
                    }
                });
            }

            const operationsCanvas = document.getElementById('ownerOperationsChart');
            if (operationsCanvas) {
                new window.Chart(operationsCanvas, {
                    data: {
                        labels: <?php echo json_encode(collect($dailyScheduleSummary)->pluck('label')->values(), 15, 512) ?>,
                        datasets: [
                            {
                                type: 'bar',
                                label: 'Produksi (box)',
                                data: <?php echo json_encode(collect($dailyScheduleSummary)->pluck('total_boxes')->values(), 15, 512) ?>,
                                backgroundColor: 'rgba(195, 75, 0, 0.76)',
                                borderRadius: 4,
                                maxBarThickness: 28,
                                yAxisID: 'y'
                            },
                            {
                                type: 'line',
                                label: 'Pesanan',
                                data: <?php echo json_encode(collect($dailyScheduleSummary)->pluck('orders_count')->values(), 15, 512) ?>,
                                borderColor: '#3B82F6',
                                backgroundColor: '#3B82F6',
                                borderWidth: 2,
                                pointRadius: 3,
                                tension: 0.25,
                                yAxisID: 'yOrders'
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { maxRotation: 0 } },
                            y: {
                                beginAtZero: true,
                                position: 'left',
                                grid: { color: 'rgba(64, 39, 25, 0.08)' },
                                ticks: { precision: 0 }
                            },
                            yOrders: {
                                beginAtZero: true,
                                position: 'right',
                                grid: { drawOnChartArea: false },
                                ticks: { precision: 0 }
                            }
                        }
                    }
                });
            }

            const packageMixCanvas = document.getElementById('ownerPackageMixChart');
            if (packageMixCanvas) {
                new window.Chart(packageMixCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($packageMixLabels, 15, 512) ?>,
                        datasets: [{
                            data: <?php echo json_encode($packageMixData, 15, 512) ?>,
                            backgroundColor: ['#C34B00', '#8A5032', '#FFA261'],
                            borderColor: '#FFFFFF',
                            borderWidth: 2,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '66%',
                        plugins: { legend: { display: false }, tooltip: { enabled: true } }
                    }
                });
            }
        });
    </script>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\dashboard.blade.php ENDPATH**/ ?>