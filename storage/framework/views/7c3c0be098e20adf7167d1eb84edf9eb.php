<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Dashboard Dapur','role' => 'juru_masak','subtitle' => 'Jadwal produksi, rekap paket, dan checklist persiapan memasak ('.e($periodTitle).': '.e($periodLabel).').']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Dashboard Dapur','role' => 'juru_masak','subtitle' => 'Jadwal produksi, rekap paket, dan checklist persiapan memasak ('.e($periodTitle).': '.e($periodLabel).').']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="<?php echo e(route('kitchen.dashboard')); ?>" class="flex items-center gap-2">
                <label for="kitchen-date" class="sr-only">Tanggal Produksi</label>
                <input type="date"
                       id="kitchen-date"
                       name="date"
                       value="<?php echo e($selectedDate); ?>"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">Pilih Tanggal</button>
            </form>

            <a href="<?php echo e(route('kitchen.dashboard', ['date' => '7days'])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e($isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                7 Hari Kedepan
            </a>

            <a href="<?php echo e(route('kitchen.dashboard', ['date' => $todayDate])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e(! $isRangeMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                Hari Ini
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div x-data="{ scheduleStatusLabel: <?php echo \Illuminate\Support\Js::from(strtoupper(str_replace('_', ' ', $schedule->status)))->toHtml() ?> }"
         x-init="$nextTick(() => { if (new URLSearchParams(window.location.search).get('focus') === 'checklist-dapur') scrollToDashboardSection('checklist-dapur') })">
    <!-- 3 Kartu Utama Produksi Dapur -->
    <div id="rekap-produksi" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="card-surface border-emerald-300 bg-emerald-50/70 p-5">
            <span class="block text-xs font-bold text-emerald-950">Total Produksi (<?php echo e($periodTitle); ?>)</span>
            <span class="mt-1 block text-3xl font-extrabold text-forest-900 tabular-nums">
                <?php echo e($recap['total_boxes']); ?> Kotak
            </span>
            <span class="mt-1 block text-xs font-semibold text-forest-800">
                <?php echo e($periodLabel); ?> <?php if($recap['total_tumpeng'] > 0): ?> | + <?php echo e($recap['total_tumpeng']); ?> Tumpeng <?php endif; ?>
            </span>
        </div>

        <div class="card-surface p-5">
            <span class="block text-xs font-bold text-slate-600">Pesanan Diproduksi (<?php echo e($periodTitle); ?>)</span>
            <span class="mt-1 block text-3xl font-extrabold text-forest-800 tabular-nums">
                <?php echo e($recap['total_orders']); ?> Order
            </span>
            <span class="mt-1 block text-xs text-slate-600">Status dapur (<?php echo e(\Carbon\Carbon::parse($selectedDate)->translatedFormat('d M')); ?>): <strong x-text="scheduleStatusLabel"><?php echo e(strtoupper(str_replace('_', ' ', $schedule->status))); ?></strong></span>
        </div>

        <div class="card-surface p-5 flex flex-col justify-between">
            <span class="block text-xs font-bold text-slate-600">Kebutuhan Bahan Baku (<?php echo e($periodTitle); ?>)</span>
            <p class="mt-1 text-sm font-bold text-slate-900">
                <?php echo e(count($recap['ingredients'])); ?> jenis bahan terhitung otomatis dari resep
            </p>
            <div class="mt-3">
                <a href="<?php echo e(route('kitchen.ingredients', ['date' => $date])); ?>" class="btn-forest w-full text-xs py-2">
                    <span>Lihat Rekap Bahan</span>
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

    <!-- Strip Jadwal Produksi 7 Hari Kedepan (Klik Tanggal untuk Checklist Harian) -->
    <?php if(! empty($dailyBreakdown)): ?>
        <section aria-label="Jadwal Produksi 7 Hari Kedepan" class="mt-4 card-surface p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                    Jadwal Produksi 7 Hari Kedepan (Klik Tanggal untuk Fokus Harian)
                </h2>
                <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong><?php echo e($periodLabel); ?></strong></span>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-8">
                <?php $__currentLoopData = $dailyBreakdown; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isDayActive = ! $isRangeMode && $selectedDate === $dayRow['date'];
                    ?>
                    <a href="<?php echo e(route('kitchen.dashboard', ['date' => $dayRow['date']])); ?>"
                       class="rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] <?php echo e($isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['orders_count'] > 0 ? 'border-emerald-300 bg-emerald-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400')); ?>">
                        <span class="block text-[11px] font-bold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-slate-600'); ?>"><?php echo e($dayRow['label']); ?></span>
                        <span class="mt-0.5 block text-sm font-extrabold tabular-nums"><?php echo e($dayRow['total_boxes']); ?> Box</span>
                        <span class="block text-[11px] font-semibold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-forest-800'); ?>"><?php echo e($dayRow['orders_count']); ?> order</span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Jumlah Paket & Progress Produksi sesuai Prototype Dashboard Dapur -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Jumlah Paket -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Jumlah Paket (<?php echo e($periodTitle); ?>)</h2>
                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $recap['product_summary']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $idx => $pRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $dotColor = match($idx % 3) {
                                0 => 'bg-orange-500',
                                1 => 'bg-amber-400',
                                default => 'bg-slate-400',
                            };
                        ?>
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-cream-50 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full <?php echo e($dotColor); ?>"></span>
                                <span class="text-sm font-extrabold text-slate-900"><?php echo e($pRow['name']); ?></span>
                            </div>
                            <span class="text-base font-extrabold text-slate-900 tabular-nums"><?php echo e($pRow['quantity']); ?> <?php echo e($pRow['unit']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="text-sm text-slate-600">Belum ada paket yang dijadwalkan untuk <?php echo e($periodTitle); ?>.</p>
                    <?php endif; ?>
                </div>

                <div class="mt-5">
                    <a href="<?php echo e(route('kitchen.ingredients', ['date' => $date])); ?>" class="btn-forest w-full">
                        <span>Lihat Rekap Bahan</span>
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

            <!-- Catatan Produksi Dapur -->
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catatan Produksi Dapur (<?php echo e(\Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y')); ?>)</h2>
                <form method="POST" action="<?php echo e(route('kitchen.notes.update')); ?>" class="mt-3 space-y-3">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="production_date" value="<?php echo e($selectedDate); ?>">
                    <label for="kitchen_notes" class="sr-only">Catatan Dapur</label>
                    <textarea id="kitchen_notes" name="kitchen_notes" rows="3" placeholder="Catat kendala bahan, pembagian kompor, atau instruksi khusus packing..." class="input-catering"><?php echo e($schedule->kitchen_notes); ?></textarea>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Simpan Catatan Dapur</button>
                </form>
            </div>
        </div>

        <!-- Progress Produksi Checklist & Daftar Pesanan Dapur -->
        <div id="checklist-dapur" class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">
                    Progress Produksi (<?php echo e(\Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y')); ?>)
                </h2>
                <p class="text-xs text-slate-600">
                    Klik tahapan untuk menandai proses selesai. <?php if($isRangeMode): ?> Pilih tanggal spesifik di atas untuk mengubah checklist hari lain. <?php endif; ?>
                </p>

                <div class="mt-4 space-y-3">
                    <?php $__currentLoopData = $schedule->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <form method="POST"
                              action="<?php echo e(route('kitchen.tasks.toggle', $task->id)); ?>"
                              x-data="{
                                  completed: <?php echo e($task->is_completed ? 'true' : 'false'); ?>,
                                  completedAt: <?php echo \Illuminate\Support\Js::from($task->completed_at?->timezone('Asia/Jakarta')->format('H:i'))->toHtml() ?>,
                                  busy: false,
                                  async toggle() {
                                      if (this.busy) return;
                                      const prev = this.completed;
                                      const prevAt = this.completedAt;
                                      this.busy = true;
                                      this.completed = !prev;
                                      try {
                                          const res = await window.postChecklistJson('<?php echo e(route('kitchen.tasks.toggle', $task->id)); ?>');
                                          this.completed = !!res.is_completed;
                                          this.completedAt = res.completed_at || null;
                                          if (res.schedule_status_label) {
                                              scheduleStatusLabel = res.schedule_status_label;
                                          }
                                          window.showDashboardToast(res.message || 'Checklist dapur diperbarui.');
                                      } catch (err) {
                                          this.completed = prev;
                                          this.completedAt = prevAt;
                                          window.showDashboardToast(err.message || 'Gagal memperbarui checklist dapur.', 'error');
                                      } finally {
                                          this.busy = false;
                                      }
                                  }
                              }"
                              @submit.prevent="toggle()">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                    :disabled="busy"
                                    :aria-pressed="completed.toString()"
                                    class="w-full flex items-center justify-between rounded-xl border p-4 text-left transition-colors min-h-[52px]"
                                    :class="completed ? 'border-emerald-400 bg-emerald-50/80 text-emerald-950' : 'border-slate-200 bg-white hover:border-forest-700'">
                                <div class="flex items-center gap-3.5">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                                          :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300 bg-white'">
                                        <span x-show="completed">
                                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'h-4 w-4']); ?>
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
                                    </span>
                                    <div>
                                        <span class="block text-sm font-extrabold"><?php echo e($task->stage_name); ?></span>
                                        <span x-show="completed && completedAt" class="block text-xs text-emerald-800">
                                            Selesai pukul <span x-text="completedAt"></span> WIB
                                        </span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold" :class="completed ? 'text-forest-800' : 'text-slate-600'">
                                    <span x-text="completed ? 'Selesai' : 'Tandai Selesai'"><?php echo e($task->is_completed ? 'Selesai' : 'Tandai Selesai'); ?></span> &rarr;
                                </span>
                            </button>
                        </form>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Daftar Pelanggan & Update Status Produksi per Pesanan -->
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Daftar Pesanan (<?php echo e($periodTitle); ?>)</h2>
                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $recap['orders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ord): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="rounded-xl border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900"><?php echo e($ord->order_number); ?></span>
                                    <span class="text-xs font-bold text-slate-700">&bull; <?php echo e($ord->customer_name); ?></span>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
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
<?php endif; ?>
                                </div>
                                <p class="mt-1 text-xs font-semibold text-forest-800">
                                    Tanggal: <?php echo e($ord->delivery_date->translatedFormat('d M Y')); ?> | Jam Kirim: <?php echo e($ord->delivery_time); ?> WIB |
                                    Menu: <?php echo e($ord->items->map(fn($i) => "{$i->product_name} ({$i->quantity} {$i->unit})")->implode(', ')); ?>

                                </p>
                                <?php if($ord->notes): ?>
                                    <p class="mt-1 text-xs text-amber-900 font-medium">Catatan: <?php echo e($ord->notes); ?></p>
                                <?php endif; ?>
                            </div>

                            <form method="POST" action="<?php echo e(route('kitchen.orders.status', $ord->id)); ?>" class="flex items-center gap-2 shrink-0">
                                <?php echo csrf_field(); ?>
                                <label for="k-status-<?php echo e($ord->id); ?>" class="sr-only">Status Produksi</label>
                                <select id="k-status-<?php echo e($ord->id); ?>" name="status" class="input-catering py-1.5 text-xs">
                                    <option value="dalam_produksi" <?php if($ord->status === 'dalam_produksi'): echo 'selected'; endif; ?>>Dalam Produksi</option>
                                    <option value="packing" <?php if($ord->status === 'packing'): echo 'selected'; endif; ?>>Packing</option>
                                    <option value="siap_dikirim" <?php if($ord->status === 'siap_dikirim'): echo 'selected'; endif; ?>>Siap Dikirim</option>
                                </select>
                                <button type="submit" class="btn-forest px-3 py-1.5 text-xs">Update</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="py-6 text-center">
                            <p class="text-sm font-bold text-slate-800">Tidak ada pesanan yang perlu diproduksi untuk <?php echo e($periodTitle); ?>.</p>
                            <?php if(! $isRangeMode): ?>
                                <div class="mt-3">
                                    <a href="<?php echo e(route('kitchen.dashboard', ['date' => '7days'])); ?>" class="btn-forest-outline text-xs">
                                        Lihat 7 Hari Kedepan
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\kitchen\dashboard.blade.php ENDPATH**/ ?>