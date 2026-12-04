<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Kalender Produksi','subtitle' => 'Pantau kuota 300 box harian, persentase kapasitas, dan daftar pesanan per tanggal.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Kalender Produksi','subtitle' => 'Pantau kuota 300 box harian, persentase kapasitas, dan daftar pesanan per tanggal.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex items-center gap-2">
            <?php $__currentLoopData = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mKey => $mLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('owner.calendar.index', ['mode' => $mKey, 'date' => $anchorDate->toDateString()])); ?>"
                   class="inline-flex items-center rounded-lg px-3.5 py-2 text-xs font-bold min-h-[40px] <?php echo e($viewMode === $mKey ? 'bg-forest-700 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50'); ?>">
                    <?php echo e($mLabel); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- Navigasi Tanggal & Indikator Warna -->
    <div class="card-surface p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="<?php echo e(route('owner.calendar.index')); ?>" class="flex items-center gap-2">
            <input type="hidden" name="mode" value="<?php echo e($viewMode); ?>">
            <label for="calendar-date" class="text-xs font-bold text-slate-700">Pilih Tanggal:</label>
            <input type="date" id="calendar-date" name="date" value="<?php echo e($anchorDate->toDateString()); ?>" class="input-catering py-1.5 w-44">
            <button type="submit" class="btn-forest py-2 px-4 text-xs">Tampilkan</button>
        </form>

        <div class="flex flex-wrap items-center gap-4 text-xs font-bold">
            <span class="inline-flex items-center gap-1.5 text-emerald-900">
                <span class="h-3 w-3 rounded-full bg-emerald-600"></span> Hijau: Kapasitas Aman (&lt; 75%)
            </span>
            <span class="inline-flex items-center gap-1.5 text-amber-900">
                <span class="h-3 w-3 rounded-full bg-amber-500"></span> Kuning: Hampir Penuh (75-99%)
            </span>
            <span class="inline-flex items-center gap-1.5 text-red-900">
                <span class="h-3 w-3 rounded-full bg-red-600"></span> Merah: Penuh (300/300 Box)
            </span>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Grid Tanggal Kalender -->
        <div class="lg:col-span-8">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3">
                <?php $__currentLoopData = $calendar['days']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayStr => $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $hasOrders = $day['orders_count'] > 0;
                        $isSelected = $selectedDate === $dayStr;
                        $borderClass = match($day['indicator']) {
                            'merah' => 'border-red-400 bg-red-50/50',
                            'kuning' => 'border-amber-400 bg-amber-50/50',
                            default => $hasOrders ? 'border-emerald-400 bg-emerald-50/40' : 'border-slate-200 bg-white',
                        };
                    ?>
                    <a href="<?php echo e(route('owner.calendar.index', ['mode' => $viewMode, 'date' => $anchorDate->toDateString(), 'selected_date' => $dayStr])); ?>"
                       class="card-surface p-4 transition-all hover:shadow-md <?php echo e($borderClass); ?> <?php echo e($isSelected ? 'ring-2 ring-forest-800' : ''); ?>">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-extrabold text-slate-900"><?php echo e($day['carbon']->translatedFormat('d M Y')); ?></span>
                            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $day['indicator'],'label' => $day['status_label']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($day['indicator']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($day['status_label'])]); ?>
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
                        </div>

                        <div class="mt-3 space-y-1 text-xs">
                            <div class="flex justify-between">
                                <span class="text-slate-600">Jumlah Pesanan:</span>
                                <span class="font-extrabold text-slate-900 tabular-nums"><?php echo e($day['orders_count']); ?> order</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-600">Kuota Box:</span>
                                <span class="font-extrabold text-forest-800 tabular-nums"><?php echo e($day['total_boxes']); ?> / <?php echo e($day['max_boxes']); ?> box (<?php echo e($day['percentage']); ?>%)</span>
                            </div>
                        </div>

                        <!-- Progress Bar Kapasitas -->
                        <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full <?php echo e($day['indicator'] === 'merah' ? 'bg-red-600' : ($day['indicator'] === 'kuning' ? 'bg-amber-500' : 'bg-forest-700')); ?>"
                                 style="width: <?php echo e(min(100, $day['percentage'])); ?>%"></div>
                        </div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Panel Detail Produksi Tanggal Terpilih -->
        <div class="lg:col-span-4">
            <div class="card-surface p-5 sticky top-20">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div>
                        <span class="text-xs font-bold uppercase text-forest-800">Detail Jadwal Tanggal</span>
                        <h2 class="text-lg font-extrabold text-slate-900"><?php echo e(\Carbon\Carbon::parse($selectedDate)->translatedFormat('l, d F Y')); ?></h2>
                    </div>
                    <a href="<?php echo e(route('owner.production.index', ['date' => $selectedDate])); ?>" class="btn-forest px-3 py-1.5 text-xs">
                        Rekap Bahan
                    </a>
                </div>

                <?php if($selectedDayData && $selectedDayData['orders']->isNotEmpty()): ?>
                    <div class="mt-4 space-y-3">
                        <?php $__currentLoopData = $selectedDayData['orders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="rounded-xl border border-slate-200 bg-cream-50 p-3.5 text-xs">
                                <div class="flex items-center justify-between">
                                    <a href="<?php echo e(route('owner.orders.show', $ord->id)); ?>" class="font-extrabold text-slate-900 hover:text-forest-800 underline">
                                        <?php echo e($ord->order_number); ?>

                                    </a>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ord->payment_status,'label' => $ord->payment_status_label]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->payment_status),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ord->payment_status_label)]); ?>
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
                                </div>
                                <p class="mt-1 font-bold text-slate-800"><?php echo e($ord->customer_name); ?> (<?php echo e($ord->delivery_time); ?> WIB)</p>
                                <p class="mt-0.5 text-slate-600">
                                    <?php echo e($ord->items->map(fn($i) => "{$i->product_name}: {$i->quantity}")->implode(', ')); ?>

                                </p>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php else: ?>
                    <div class="py-8 text-center">
                        <p class="text-sm font-bold text-slate-800">Belum ada jadwal produksi pada tanggal ini.</p>
                        <p class="mt-1 text-xs text-slate-600">Kapasitas tersedia penuh 300 / 300 box.</p>
                    </div>
                <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/calendar/index.blade.php ENDPATH**/ ?>