<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => $pageTitle,'role' => 'karyawan','subtitle' => 'Daftar penugasan belanja bahan, input nota, packing pesanan, dan pengiriman.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($pageTitle),'role' => 'karyawan','subtitle' => 'Daftar penugasan belanja bahan, input nota, packing pesanan, dan pengiriman.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="<?php echo e(route('employee.dashboard')); ?>" class="flex items-center gap-2">
                <input type="hidden" name="type" value="<?php echo e($filterType); ?>">
                <label for="employee-task-date" class="sr-only">Pilih Tanggal Tugas</label>
                <input type="date"
                       id="employee-task-date"
                       name="date"
                       value="<?php echo e($selectedDate); ?>"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="<?php echo e(route('employee.dashboard', ['date' => '7days', 'type' => $filterType])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e($isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                7 Hari Kedepan
            </a>

            <a href="<?php echo e(route('employee.dashboard', ['date' => $todayDate, 'type' => $filterType])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e(! $isRangeMode && ! $isAllDates && ! $isOverdueMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                Hari Ini
            </a>

            <a href="<?php echo e(route('employee.dashboard', ['date' => 'all', 'type' => $filterType])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e($isAllDates ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                Semua
            </a>
            <a href="<?php echo e(route('employee.dashboard', ['date' => 'overdue', 'type' => $filterType])); ?>"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap <?php echo e($isOverdueMode ? 'bg-red-100 text-red-900 border border-red-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-red-50'); ?>">
                Lewat Tenggat <span class="ml-1 rounded-full bg-red-100 px-1.5 py-0.5 text-red-800"><?php echo e($overdueTaskCount); ?></span>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <div x-data="{
            totalTasks: <?php echo e((int) $totalTasks); ?>,
            completedTasks: <?php echo e((int) $completedTasks); ?>,
            pendingTasks: <?php echo e((int) $pendingTasks); ?>,
            dayPending: <?php echo \Illuminate\Support\Js::from(collect($dailyTaskSummary)->pluck('pending_tasks', 'date')->all())->toHtml() ?>,
            syncSummary(wasCompleted, isCompleted, taskDate) {
                if (wasCompleted === isCompleted) return;
                if (isCompleted) {
                    this.completedTasks++;
                    this.pendingTasks = Math.max(0, this.pendingTasks - 1);
                    if (taskDate && this.dayPending[taskDate] !== undefined) {
                        this.dayPending[taskDate] = Math.max(0, this.dayPending[taskDate] - 1);
                    }
                } else {
                    this.completedTasks = Math.max(0, this.completedTasks - 1);
                    this.pendingTasks++;
                    if (taskDate && this.dayPending[taskDate] !== undefined) {
                        this.dayPending[taskDate]++;
                    }
                }
            }
        }">
    <!-- 2 Kartu Ringkasan Tugas sesuai Prototype Dashboard Karyawan -->
    <div class="grid grid-cols-2 gap-4 sm:max-w-lg">
        <div class="card-surface border-sky-200 bg-sky-50/60 p-5">
            <span class="block text-xs font-bold text-sky-900"><?php echo e($dateLabel); ?></span>
            <span class="mt-1 block text-2xl sm:text-3xl font-extrabold text-sky-950 tabular-nums">
                <span x-text="totalTasks"><?php echo e($totalTasks); ?></span> Tugas
            </span>
            <span class="mt-0.5 block text-xs text-sky-800"><span x-text="pendingTasks"><?php echo e($pendingTasks); ?></span> belum selesai</span>
        </div>

        <div class="card-surface border-emerald-200 bg-emerald-50/60 p-5">
            <span class="block text-xs font-bold text-emerald-950">Selesai</span>
            <span class="mt-1 block text-2xl sm:text-3xl font-extrabold text-forest-800 tabular-nums">
                <span x-text="completedTasks"><?php echo e($completedTasks); ?></span> Selesai
            </span>
            <span class="mt-0.5 block text-xs text-emerald-800">Tercatat di sistem</span>
        </div>
    </div>

    <section aria-label="Fokus kerja" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
        <a href="<?php echo e(route('employee.dashboard', ['date' => $todayDate, 'type' => $filterType])); ?>"
           class="card-surface flex min-h-[92px] items-center justify-between gap-4 border-l-4 border-l-terracotta-strong p-4 hover:bg-cream-50">
            <span>
                <span class="block text-sm font-bold text-dark-brown">Tugas hari ini</span>
                <span class="mt-1 block text-xs text-slate-600">Jadwal <?php echo e(\Carbon\Carbon::parse($todayDate)->translatedFormat('d M Y')); ?></span>
            </span>
            <span class="text-2xl font-extrabold tabular-nums text-dark-brown"><?php echo e($todayTaskCount); ?></span>
        </a>
        <a href="<?php echo e(route('employee.dashboard', ['date' => 'overdue', 'type' => $filterType])); ?>"
           class="card-surface flex min-h-[92px] items-center justify-between gap-4 border-l-4 <?php echo e($overdueTaskCount > 0 ? 'border-l-red-500' : 'border-l-emerald-600'); ?> p-4 hover:bg-cream-50">
            <span>
                <span class="block text-sm font-bold text-dark-brown">Lewat tenggat</span>
                <span class="mt-1 block text-xs text-slate-600">Tugas terbuka yang melewati deadline</span>
            </span>
            <span class="text-2xl font-extrabold tabular-nums <?php echo e($overdueTaskCount > 0 ? 'text-red-700' : 'text-emerald-700'); ?>"><?php echo e($overdueTaskCount); ?></span>
        </a>
    </section>

    <!-- Strip Jadwal Tugas 7 Hari Kedepan -->
    <?php if(! empty($dailyTaskSummary)): ?>
        <section aria-label="Jadwal Tugas 7 Hari Kedepan" class="mt-4 card-surface p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                    Jadwal Tugas 7 Hari Kedepan (Klik Tanggal untuk Filter)
                </h2>
                <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong><?php echo e($dateLabel); ?></strong></span>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-1">
                <?php $__currentLoopData = $dailyTaskSummary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dayRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isDayActive = ! $isRangeMode && ! $isAllDates && ! $isOverdueMode && $selectedDate === $dayRow['date'];
                    ?>
                    <a href="<?php echo e(route('employee.dashboard', ['date' => $dayRow['date'], 'type' => $filterType])); ?>"
                       class="min-w-[112px] flex-1 rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] <?php echo e($isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['total_tasks'] > 0 ? 'border-sky-300 bg-sky-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400')); ?>">
                        <span class="block text-[11px] font-bold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-slate-600'); ?>"><?php echo e($dayRow['label']); ?></span>
                        <span class="mt-0.5 block text-sm font-extrabold tabular-nums"><?php echo e($dayRow['total_tasks']); ?> Tugas</span>
                        <span class="block text-[11px] font-semibold <?php echo e($isDayActive ? 'text-emerald-100' : 'text-sky-900'); ?>"><span x-text="dayPending['<?php echo e($dayRow['date']); ?>'] ?? <?php echo e($dayRow['pending_tasks']); ?>"><?php echo e($dayRow['pending_tasks']); ?></span> belum</span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Filter Kategori Tugas -->
    <div class="mt-5 flex flex-wrap items-center gap-2">
        <?php $__currentLoopData = ['semua' => 'Semua Tugas', 'belanja_bahan' => 'Belanja Bahan', 'pencatatan_pembelian' => 'Input Nota', 'persiapan_bahan' => 'Persiapan Bahan', 'packing_pesanan' => 'Packing', 'pengiriman' => 'Pengiriman']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tKey => $tLabel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('employee.dashboard', ['type' => $tKey, 'date' => $date])); ?>"
               class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-bold min-h-[44px] <?php echo e($filterType === $tKey ? 'bg-forest-700 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50'); ?>">
                <?php echo e($tLabel); ?>

            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Checklist Tugas Harian sesuai Prototype Dashboard Karyawan -->
        <div class="lg:col-span-7 space-y-4">
            <div class="card-surface p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">
                            Checklist Tugas (<?php echo e(auth()->user()->isOwner() ? 'Semua Karyawan' : auth()->user()->name); ?>)
                        </h2>
                        <p class="text-xs text-slate-600">
                            Menampilkan jadwal: <strong><?php echo e($dateLabel); ?></strong>. Klik tombol centang untuk menandai tugas selesai secara langsung tanpa muat ulang.
                        </p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    <?php $__empty_1 = true; $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $taskIsClosed = in_array($task->status, ['selesai', 'terkirim', 'siap_dikirim'], true);
                            $taskIsOverdue = ! $taskIsClosed && $task->deadline_at && $task->deadline_at->lt(now('Asia/Jakarta'));
                            $taskStatusLabels = [
                                'pending' => 'Belum dimulai',
                                'dalam_proses' => 'Sedang dikerjakan',
                                'selesai' => 'Selesai',
                                'siap_dikirim' => 'Siap dikirim',
                                'dalam_perjalanan' => 'Dalam perjalanan',
                                'terkirim' => 'Terkirim',
                                'bermasalah' => 'Perlu tindak lanjut',
                            ];
                        ?>
                        <div class="rounded-xl border p-4 transition-colors <?php echo e($taskIsOverdue ? 'border-red-300 bg-red-50/40' : 'border-slate-200 bg-white'); ?>"
                             x-data="{
                                 openDetail: false,
                                 status: <?php echo \Illuminate\Support\Js::from($task->status)->toHtml() ?>,
                                 completed: <?php echo e(in_array($task->status, ['selesai', 'terkirim', 'siap_dikirim'], true) ? 'true' : 'false'); ?>,
                                 busy: false,
                                 taskDate: <?php echo \Illuminate\Support\Js::from($task->task_date?->toDateString())->toHtml() ?>,
                                 async toggle() {
                                     if (this.busy) return;
                                     const prevCompleted = this.completed;
                                     const prevStatus = this.status;
                                     const nextCompleted = !prevCompleted;
                                     const nextStatus = nextCompleted ? 'selesai' : 'pending';
                                     this.busy = true;
                                     this.completed = nextCompleted;
                                     this.status = nextStatus;
                                     syncSummary(prevCompleted, nextCompleted, this.taskDate);
                                     try {
                                         const res = await window.postChecklistJson('<?php echo e(route('employee.tasks.status', $task->id)); ?>', { status: nextStatus });
                                         this.status = res.status;
                                         this.completed = !!res.is_completed;
                                         window.showDashboardToast(res.message || 'Status tugas diperbarui.');
                                     } catch (err) {
                                         this.completed = prevCompleted;
                                         this.status = prevStatus;
                                         syncSummary(nextCompleted, prevCompleted, this.taskDate);
                                         window.showDashboardToast(err.message || 'Gagal memperbarui status tugas.', 'error');
                                     } finally {
                                         this.busy = false;
                                     }
                                 }
                             }"
                             :class="completed ? 'border-emerald-300 bg-emerald-50/50' : 'border-slate-200 bg-white'">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-3">
                                    <?php if(!($task->task_type === 'pengiriman' || ($task->task_type === 'packing_pesanan' && auth()->user()->employee_type === 'packing_qc'))): ?>
                                    <form method="POST" action="<?php echo e(route('employee.tasks.status', $task->id)); ?>" @submit.prevent="toggle()">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="status" :value="completed ? 'pending' : 'selesai'">
                                        <button type="submit"
                                                :disabled="busy"
                                                :aria-pressed="completed.toString()"
                                                aria-label="Tandai tugas <?php echo e($task->title); ?>"
                                                class="mt-0.5 flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                                                :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300 bg-white hover:border-forest-700'">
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
                                        </button>
                                    </form>
                                    <?php else: ?>
                                        <span class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-800" aria-label="Status mengikuti checklist operasional">•</span>
                                    <?php endif; ?>
                                    <div>
                                        <h3 class="text-sm font-extrabold transition-colors"
                                            :class="completed ? 'line-through text-slate-600' : 'text-slate-900'">
                                            <?php echo e($task->title); ?>

                                        </h3>
                                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 font-bold text-slate-800"><?php echo e(\App\Models\EmployeeTask::taskTypes()[$task->task_type] ?? $task->task_type); ?></span>
                                            <span class="rounded-full px-2 py-0.5 font-bold <?php echo e($taskIsClosed ? 'bg-emerald-100 text-emerald-800' : ($task->status === 'dalam_proses' || $task->status === 'dalam_perjalanan' ? 'bg-blue-100 text-blue-800' : ($taskIsOverdue || $task->status === 'bermasalah' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900'))); ?>"><?php echo e($taskStatusLabels[$task->status] ?? str_replace('_', ' ', $task->status)); ?></span>
                                            <?php if($taskIsOverdue): ?>
                                                <span class="rounded-full bg-red-100 px-2 py-0.5 font-bold text-red-800">Terlambat</span>
                                            <?php endif; ?>
                                            <?php if($task->task_date): ?>
                                                <span>Tanggal: <strong><?php echo e($task->task_date->translatedFormat('d M Y')); ?></strong></span>
                                            <?php endif; ?>
                                            <?php if(auth()->user()->isOwner() && $task->assignee): ?>
                                                <span>Petugas: <strong><?php echo e($task->assignee->name); ?></strong></span>
                                            <?php endif; ?>
                                            <span>Prioritas: <strong class="uppercase"><?php echo e($task->priority); ?></strong></span>
                                            <?php if($task->deadline_at): ?>
                                                <span>Deadline: <strong><?php echo e($task->deadline_at->timezone('Asia/Jakarta')->translatedFormat('d M, H:i')); ?> WIB</strong></span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if($task->description): ?>
                                            <p class="mt-1 text-xs text-slate-600"><?php echo e($task->description); ?></p>
                                        <?php endif; ?>
                                        <?php if($task->employee_notes): ?>
                                            <p class="mt-2 text-xs text-slate-700"><strong>Catatan terakhir:</strong> <?php echo e($task->employee_notes); ?></p>
                                        <?php endif; ?>
                                        <?php if($task->order): ?>
                                            <div class="mt-3 rounded-lg border border-forest-200 bg-cream-50 p-3 text-xs text-slate-700">
                                                <p class="font-bold text-dark-brown">Pesanan <?php echo e($task->order->order_number); ?> · <?php echo e($task->order->customer_name); ?></p>
                                                <?php if($task->order->items->isNotEmpty()): ?>
                                                    <ul class="mt-1 space-y-0.5">
                                                        <?php $__currentLoopData = $task->order->items->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $orderItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                            <li><?php echo e($orderItem->product_name); ?> · <?php echo e($orderItem->quantity); ?> <?php echo e($orderItem->unit); ?></li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                        <?php if($task->order->items->count() > 5): ?>
                                                            <li class="font-medium text-slate-500">dan <?php echo e($task->order->items->count() - 5); ?> item lainnya</li>
                                                        <?php endif; ?>
                                                    </ul>
                                                <?php endif; ?>
                                                <?php if($task->task_type === 'pengiriman'): ?>
                                                    <p class="mt-2">Alamat: <?php echo e($task->order->delivery_address); ?></p>
                                                    <p>Kontak: <?php echo e($task->order->customer_whatsapp); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <?php if($task->attachments->isNotEmpty()): ?>
                                            <div class="mt-3">
                                                <p class="text-xs font-bold text-slate-700">Bukti yang sudah diunggah</p>
                                                <ul class="mt-1 flex flex-wrap gap-2">
                                                    <?php $__currentLoopData = $task->attachments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $attachment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <li>
                                                            <a href="<?php echo e(\Illuminate\Support\Facades\Storage::url($attachment->file_path)); ?>" target="_blank" rel="noopener" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-forest-200 bg-white px-3 text-xs font-semibold text-forest-800 underline-offset-2 hover:underline">
                                                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'receipt','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'receipt','class' => 'h-4 w-4']); ?>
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
                                                                <?php echo e($attachment->file_name ?: 'Lihat bukti'); ?>

                                                            </a>
                                                            <?php if($attachment->caption): ?>
                                                                <span class="ml-1 text-xs text-slate-600"><?php echo e($attachment->caption); ?></span>
                                                            <?php endif; ?>
                                                        </li>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <button type="button" @click="openDetail = !openDetail" class="btn-neutral px-2.5 py-1 text-xs">
                                    Catatan / Bukti
                                </button>
                            </div>

                            <!-- Form Catatan & Upload Bukti Tugas -->
                            <form x-show="openDetail"
                                  style="display: none;"
                                  method="POST"
                                  action="<?php echo e(route('employee.tasks.status', $task->id)); ?>"
                                  enctype="multipart/form-data"
                                  class="mt-3 border-t border-slate-200 pt-3 space-y-2.5">
                                <?php echo csrf_field(); ?>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <div>
                                        <label for="t-status-<?php echo e($task->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Status Tugas</label>
                                        <select id="t-status-<?php echo e($task->id); ?>" name="status" x-model="status" class="input-catering py-1.5 text-xs">
                                            <option value="pending">Belum Selesai</option>
                                            <option value="dalam_proses">Sedang Dikerjakan</option>
                                            <?php if($task->task_type === 'pengiriman'): ?>
                                                <option value="dalam_perjalanan">Dalam Perjalanan</option>
                                                <option value="terkirim">Terkirim (wajib bukti)</option>
                                                <option value="bermasalah">Pengiriman Bermasalah</option>
                                            <?php else: ?>
                                                <option value="selesai">Selesai</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="t-file-<?php echo e($task->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Upload Bukti Foto <?php echo e($task->task_type === 'pengiriman' ? '(wajib saat Terkirim)' : '(opsional)'); ?></label>
                                        <input type="file" id="t-file-<?php echo e($task->id); ?>" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" class="text-xs text-slate-700">
                                    </div>
                                </div>
                                <div>
                                    <label for="t-notes-<?php echo e($task->id); ?>" class="block text-xs font-bold text-slate-700 mb-1">Catatan Karyawan</label>
                                    <input type="text" id="t-notes-<?php echo e($task->id); ?>" name="employee_notes" value="<?php echo e($task->employee_notes); ?>" placeholder="Tambahkan catatan penyelesaian..." class="input-catering py-1.5 text-xs">
                                </div>
                                <button type="submit" class="btn-forest py-1.5 px-4 text-xs">Simpan Progres Tugas</button>
                            </form>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="py-8 text-center">
                            <p class="text-sm font-bold text-slate-800">
                                Tidak ada tugas untuk <?php echo e($isAllDates ? 'kategori ini' : $dateLabel); ?>.
                            </p>
                            <p class="mt-1 text-xs text-slate-600">
                                Pilih tanggal lain di atas atau tampilkan jadwal 7 hari kedepan / semua tugas.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                <?php if(! $isRangeMode): ?>
                                    <a href="<?php echo e(route('employee.dashboard', ['date' => '7days', 'type' => $filterType])); ?>" class="btn-forest-outline text-xs">
                                        Lihat 7 Hari Kedepan
                                    </a>
                                <?php endif; ?>
                                <?php if(! $isAllDates): ?>
                                    <a href="<?php echo e(route('employee.dashboard', ['date' => 'all', 'type' => $filterType])); ?>" class="btn-neutral text-xs">
                                        Lihat Semua Tanggal
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if(auth()->user()->isOwner() || auth()->user()->isEmployeeType('pengadaan')): ?>
        <!-- Form Pencatatan Nota Pembelian Bahan oleh Karyawan -->
        <div class="lg:col-span-5">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Input Nota Belanja Bahan</h2>
                <p class="text-xs text-slate-600">Unggah nota setelah belanja. Stok diperbarui setelah Juru Masak mengonfirmasi bahan diterima.</p>

                <form method="POST" action="<?php echo e(route('employee.purchases.store')); ?>" enctype="multipart/form-data" class="mt-4 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="emp-pur-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Beli</label>
                            <input type="date" id="emp-pur-date" name="purchase_date" value="<?php echo e(now()->toDateString()); ?>" required class="input-catering">
                        </div>
                        <div>
                            <label for="emp-pur-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                            <select id="emp-pur-method" name="payment_method" class="input-catering">
                                <option value="tunai">Tunai</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="emp-pur-sup" class="block text-xs font-bold text-slate-700 mb-1">Supplier</label>
                        <select id="emp-pur-sup" name="supplier_id" class="input-catering">
                            <option value="">-- Pasar / Supplier Umum --</option>
                            <?php $__currentLoopData = $suppliers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($sup->id); ?>"><?php echo e($sup->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div>
                        <label for="emp-pur-ing" class="block text-xs font-bold text-slate-700 mb-1">Bahan yang Dibeli</label>
                        <select id="emp-pur-ing" name="items[0][ingredient_id]" class="input-catering">
                            <?php $__currentLoopData = $ingredients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($ing->id); ?>"><?php echo e($ing->name); ?> (<?php echo e($ing->unit?->symbol); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="emp-pur-qty" class="block text-xs font-bold text-slate-700 mb-1">Jumlah</label>
                            <input type="number" step="0.01" min="0.01" id="emp-pur-qty" name="items[0][quantity]" placeholder="Jumlah sesuai pembelian" required class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="emp-pur-price" class="block text-xs font-bold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" min="1" id="emp-pur-price" name="items[0][unit_price]" placeholder="Harga per satuan" required class="input-catering font-bold tabular-nums">
                        </div>
                    </div>

                    <div>
                        <label for="emp-pur-photo" class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Nota (Wajib)</label>
                        <input type="file" id="emp-pur-photo" name="receipt_photo" accept=".jpg,.jpeg,.png,.pdf" required class="text-xs text-slate-700">
                    </div>

                    <button type="submit" class="btn-forest w-full">Simpan Nota Pembelian</button>
                </form>
            </div>
        </div>
        <?php endif; ?>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/employee/dashboard.blade.php ENDPATH**/ ?>