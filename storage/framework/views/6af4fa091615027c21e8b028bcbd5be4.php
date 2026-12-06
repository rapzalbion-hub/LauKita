<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Produksi & Rekap Kebutuhan Bahan','subtitle' => 'Perhitungan kebutuhan bahan otomatis dari resep produk untuk tanggal produksi terpilih.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Produksi & Rekap Kebutuhan Bahan','subtitle' => 'Perhitungan kebutuhan bahan otomatis dari resep produk untuk tanggal produksi terpilih.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex flex-wrap items-center gap-2">
            <a href="<?php echo e(route('owner.production.index', ['date' => $date, 'export' => 'pdf'])); ?>" class="btn-forest text-xs py-2 px-3.5">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                <span>Cetak / Export PDF</span>
            </a>
            <a href="<?php echo e(route('owner.production.index', ['date' => $date, 'export' => 'csv'])); ?>" class="btn-forest-outline text-xs py-2 px-3.5">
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
                <span>Export Excel / CSV</span>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- Pemilih Tanggal Produksi -->
    <div class="card-surface p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="<?php echo e(route('owner.production.index')); ?>" class="flex flex-wrap items-center gap-3">
            <label for="prod-date" class="text-sm font-extrabold text-slate-900">Tanggal Produksi:</label>
            <input type="date" id="prod-date" name="date" value="<?php echo e($date); ?>" class="input-catering py-1.5 w-44 font-bold">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                <input type="checkbox" name="confirmed_only" value="1" <?php if($onlyConfirmed): echo 'checked'; endif; ?> class="rounded border-slate-300 text-forest-700">
                <span>Hanya pesanan sudah dikonfirmasi/DP terverifikasi</span>
            </label>
            <button type="submit" class="btn-forest py-2 px-4 text-xs">Hitung Kebutuhan</button>
        </form>

        <div class="flex items-center gap-4 text-sm font-extrabold">
            <span class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-forest-900 tabular-nums">
                Total Produksi: <?php echo e($recap['total_boxes']); ?> Kotak
            </span>
            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-900 tabular-nums">
                <?php echo e($recap['total_orders']); ?> Order
            </span>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Jumlah Paket & Progress Checklist Dapur -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Rekap Jumlah Produk (<?php echo e(\Carbon\Carbon::parse($date)->translatedFormat('d M Y')); ?>)</h2>
                <div class="mt-3 divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $recap['product_summary']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pRow): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="flex items-center justify-between py-2.5 text-sm">
                            <span class="font-bold text-slate-900"><?php echo e($pRow['name']); ?></span>
                            <span class="font-extrabold text-forest-800 tabular-nums"><?php echo e($pRow['quantity']); ?> <?php echo e($pRow['unit']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="py-4 text-xs text-slate-600">Tidak ada pesanan aktif untuk tanggal ini.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Checklist 6 Tahap Progress Produksi Real-Time -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Progress Produksi Dapur</h2>
                <p class="text-xs text-slate-600">Sinkron secara real-time dengan Dashboard Juru Masak</p>

                <div class="mt-4 space-y-2.5">
                    <?php $__currentLoopData = $schedule->tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <form method="POST"
                              action="<?php echo e(route('owner.production.tasks.toggle', $task->id)); ?>"
                              x-data="{
                                  completed: <?php echo e($task->is_completed ? 'true' : 'false'); ?>,
                                  completedAt: <?php echo \Illuminate\Support\Js::from($task->completed_at?->timezone('Asia/Jakarta')->format('H:i'))->toHtml() ?>,
                                  completedBy: <?php echo \Illuminate\Support\Js::from($task->completedByUser?->name)->toHtml() ?>,
                                  busy: false,
                                  async toggle() {
                                      if (this.busy) return;
                                      const prev = this.completed;
                                      const prevAt = this.completedAt;
                                      const prevBy = this.completedBy;
                                      this.busy = true;
                                      this.completed = !prev;
                                      try {
                                          const res = await window.postChecklistJson('<?php echo e(route('owner.production.tasks.toggle', $task->id)); ?>');
                                          this.completed = !!res.is_completed;
                                          this.completedAt = res.completed_at || null;
                                          this.completedBy = res.completed_by_name || null;
                                          window.showDashboardToast(res.message || 'Tahap produksi diperbarui.');
                                      } catch (err) {
                                          this.completed = prev;
                                          this.completedAt = prevAt;
                                          this.completedBy = prevBy;
                                          window.showDashboardToast(err.message || 'Gagal memperbarui tahap produksi.', 'error');
                                      } finally {
                                          this.busy = false;
                                      }
                                  }
                              }"
                              @submit.prevent="toggle()"
                              class="flex items-center justify-between rounded-xl border p-3 transition-colors"
                              :class="completed ? 'bg-emerald-50/70 border-emerald-300' : 'bg-white border-slate-200'">
                            <?php echo csrf_field(); ?>
                            <div class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full transition-colors"
                                      :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300'">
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
                                    <span class="text-sm font-bold text-slate-900"><?php echo e($task->stage_name); ?></span>
                                    <span x-show="completed && completedAt" class="block text-[11px] text-emerald-800">
                                        Selesai <span x-text="completedAt"></span> <span x-show="completedBy">oleh <span x-text="completedBy"></span></span>
                                    </span>
                                </div>
                            </div>
                            <button type="submit" :disabled="busy" :aria-pressed="completed.toString()" class="btn-neutral px-3 py-1 text-xs">
                                <span x-text="completed ? 'Batalkan' : 'Tandai Selesai'"><?php echo e($task->is_completed ? 'Batalkan' : 'Tandai Selesai'); ?></span>
                            </button>
                        </form>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Rekap Bahan Otomatis sesuai Prototype Rekap Bahan -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Perhitungan Otomatis dari Resep</span>
                        <h2 class="text-xl font-extrabold text-slate-900">Total Produksi: <?php echo e($recap['total_boxes']); ?> Kotak</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-600"><?php echo e(\Carbon\Carbon::parse($date)->translatedFormat('l, d F Y')); ?></span>
                </div>

                <div class="mt-4 overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-3 py-3 text-left">Bahan</th>
                                <th class="px-3 py-3 text-right">Kebutuhan</th>
                                <th class="px-3 py-3 text-right">Stok Tersedia</th>
                                <th class="px-3 py-3 text-right">Kekurangan</th>
                                <th class="px-3 py-3 text-center">Status</th>
                                <th class="px-3 py-3 text-right">Checklist</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php $__empty_1 = true; $__currentLoopData = $recap['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-cream-50/70">
                                    <td class="px-3 py-3">
                                        <span class="font-extrabold text-slate-900"><?php echo e($ing['name']); ?></span>
                                        <?php if($ing['assigned_buyer_name']): ?>
                                            <span class="block text-[11px] font-semibold text-forest-800">Belanja: <?php echo e($ing['assigned_buyer_name']); ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        <?php echo e($ing['is_decimal'] ? number_format($ing['required_quantity'], 2, ',', '.') : number_format($ing['required_quantity'], 0, ',', '.')); ?> <?php echo e($ing['unit']); ?>

                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-slate-700 tabular-nums">
                                        <?php echo e($ing['is_decimal'] ? number_format($ing['available_stock'], 2, ',', '.') : number_format($ing['available_stock'], 0, ',', '.')); ?> <?php echo e($ing['unit']); ?>

                                    </td>
                                    <td class="px-3 py-3 text-right font-extrabold tabular-nums <?php echo e($ing['shortage_quantity'] > 0 ? 'text-red-700' : 'text-emerald-800'); ?>">
                                        <?php echo e($ing['shortage_quantity'] > 0 ? ($ing['is_decimal'] ? number_format($ing['shortage_quantity'], 2, ',', '.') : number_format($ing['shortage_quantity'], 0, ',', '.')) . ' ' . $ing['unit'] : '0'); ?>

                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $ing['status'],'label' => $ing['status_label']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ing['status']),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ing['status_label'])]); ?>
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
                                    </td>
                                    <td class="px-3 py-3 text-right">
                                        <form method="POST"
                                              action="<?php echo e(route('owner.production.checklists.toggle', $ing['checklist_id'])); ?>"
                                              x-data="{
                                                  checked: <?php echo e($ing['is_checked'] ? 'true' : 'false'); ?>,
                                                  busy: false,
                                                  async toggle() {
                                                      if (this.busy) return;
                                                      const prev = this.checked;
                                                      this.busy = true;
                                                      this.checked = !prev;
                                                      try {
                                                          const res = await window.postChecklistJson('<?php echo e(route('owner.production.checklists.toggle', $ing['checklist_id'])); ?>');
                                                          this.checked = !!res.is_checked;
                                                          window.showDashboardToast(res.message || 'Status checklist bahan diperbarui.');
                                                      } catch (err) {
                                                          this.checked = prev;
                                                          window.showDashboardToast(err.message || 'Gagal memperbarui checklist bahan.', 'error');
                                                      } finally {
                                                          this.busy = false;
                                                      }
                                                  }
                                              }"
                                              @submit.prevent="toggle()">
                                            <?php echo csrf_field(); ?>
                                            <button type="submit"
                                                    :disabled="busy"
                                                    :aria-pressed="checked.toString()"
                                                    class="inline-flex items-center rounded-lg border px-2.5 py-1 text-xs font-bold min-h-[36px] transition-colors"
                                                    :class="checked ? 'border-emerald-300 bg-emerald-100 text-emerald-950' : 'border-slate-300 bg-white text-slate-700'">
                                                <span x-text="checked ? 'Siap' : 'Tandai'"><?php echo e($ing['is_checked'] ? 'Siap' : 'Tandai'); ?></span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-600">
                                        Belum ada kebutuhan bahan untuk tanggal produksi ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Form Penugasan Belanja Kekurangan Bahan kepada Karyawan -->
                <form method="POST" action="<?php echo e(route('owner.production.assign-shopping')); ?>" class="mt-6 border-t border-slate-200 pt-5">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="production_date" value="<?php echo e($date); ?>">
                    <h3 class="text-sm font-extrabold text-slate-900">Tugaskan Belanja Bahan kepada Karyawan</h3>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-5">
                            <label for="buyer-emp" class="sr-only">Pilih Karyawan</label>
                            <select id="buyer-emp" name="employee_id" class="input-catering">
                                <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?> (<?php echo e($emp->job_title); ?>)</option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="sm:col-span-4">
                            <label for="buyer-notes" class="sr-only">Catatan Belanja</label>
                            <input type="text" id="buyer-notes" name="notes" placeholder="Catatan belanja pasar..." class="input-catering">
                        </div>
                        <div class="sm:col-span-3">
                            <button type="submit" class="btn-forest w-full text-xs">Tugaskan Belanja</button>
                        </div>
                    </div>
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
<?php /**PATH C:\PROJECT\Katering\resources\views/owner/production/index.blade.php ENDPATH**/ ?>