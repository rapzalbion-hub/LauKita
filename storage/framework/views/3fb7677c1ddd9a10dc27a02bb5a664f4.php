<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Rekap Kebutuhan Bahan Dapur','role' => 'juru_masak','subtitle' => 'Takaran total bahan yang harus disiapkan oleh juru masak berdasarkan pesanan.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Rekap Kebutuhan Bahan Dapur','role' => 'juru_masak','subtitle' => 'Takaran total bahan yang harus disiapkan oleh juru masak berdasarkan pesanan.']); ?>
     <?php $__env->slot('headerActions', null, []); ?> 
        <div class="flex items-center gap-2">
            <a href="<?php echo e(route('kitchen.dashboard', ['date' => $date])); ?>" class="btn-neutral text-xs py-2 px-3">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                <span>Kembali ke Dapur</span>
            </a>
            <a href="<?php echo e(route('kitchen.ingredients', ['date' => $date, 'export' => 'pdf'])); ?>" class="btn-forest text-xs py-2 px-3.5">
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
                <span>Cetak Laporan</span>
            </a>
        </div>
     <?php $__env->endSlot(); ?>

    <!-- Card Rekap Bahan sesuai Prototype Rekap Bahan -->
    <div class="mx-auto max-w-3xl card-surface p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Produksi (<?php echo e($periodLabel); ?>)</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tabular-nums"><?php echo e($recap['total_boxes']); ?> Kotak</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="<?php echo e(route('kitchen.ingredients')); ?>" class="flex items-center gap-2">
                    <label for="recap-date" class="sr-only">Tanggal</label>
                    <input type="date" id="recap-date" name="date" value="<?php echo e($selectedDate); ?>" onchange="this.form.submit()" class="input-catering w-auto py-1.5 text-xs font-bold">
                    <button type="submit" class="btn-forest-outline py-1.5 px-3 text-xs">Tampilkan</button>
                </form>
                <a href="<?php echo e(route('kitchen.ingredients', ['date' => '7days'])); ?>"
                   class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] <?php echo e($isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'); ?>">
                    7 Hari Kedepan
                </a>
            </div>
        </div>

        <div class="mt-4 overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Bahan</th>
                        <th class="px-4 py-3 text-right">Jumlah Kebutuhan</th>
                        <th class="px-4 py-3 text-right">Stok Gudang</th>
                        <th class="px-4 py-3 text-center">Status Persiapan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <?php $__empty_1 = true; $__currentLoopData = $recap['ingredients']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ing): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="px-4 py-3.5 font-extrabold text-slate-900"><?php echo e($ing['name']); ?></td>
                            <td class="px-4 py-3.5 text-right font-extrabold text-slate-900 tabular-nums">
                                <?php echo e($ing['is_decimal'] ? number_format($ing['required_quantity'], 2, ',', '.') : number_format($ing['required_quantity'], 0, ',', '.')); ?> <?php echo e($ing['unit']); ?>

                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-600 tabular-nums">
                                <?php echo e($ing['is_decimal'] ? number_format($ing['available_stock'], 2, ',', '.') : number_format($ing['available_stock'], 0, ',', '.')); ?> <?php echo e($ing['unit']); ?>

                                <?php if($ing['shortage_quantity'] > 0): ?>
                                    <span class="block text-xs font-bold text-red-700">Kurang: <?php echo e($ing['shortage_quantity']); ?> <?php echo e($ing['unit']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <?php if(! empty($ing['checklist_id'])): ?>
                                    <form method="POST"
                                          action="<?php echo e(route('kitchen.checklists.toggle', $ing['checklist_id'])); ?>"
                                          x-data="{
                                              checked: <?php echo e($ing['is_checked'] ? 'true' : 'false'); ?>,
                                              shortage: <?php echo e((float) $ing['shortage_quantity']); ?>,
                                              busy: false,
                                              async toggle() {
                                                  if (this.busy) return;
                                                  const prev = this.checked;
                                                  this.busy = true;
                                                  this.checked = !prev;
                                                  try {
                                                      const res = await window.postChecklistJson('<?php echo e(route('kitchen.checklists.toggle', $ing['checklist_id'])); ?>');
                                                      this.checked = !!res.is_checked;
                                                      window.showDashboardToast(res.message || 'Status persiapan bahan diperbarui.');
                                                  } catch (err) {
                                                      this.checked = prev;
                                                      window.showDashboardToast(err.message || 'Gagal memperbarui status bahan.', 'error');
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
                                                class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold min-h-[38px] transition-colors"
                                                :class="(checked || shortage <= 0) ? 'bg-emerald-100 text-emerald-950 border border-emerald-300' : 'bg-red-100 text-red-900 border border-red-300'">
                                            <span x-show="checked || shortage <= 0" class="inline-flex items-center gap-1.5">
                                                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'h-4 w-4 text-forest-700']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'h-4 w-4 text-forest-700']); ?>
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
                                                <span x-text="checked ? 'Sudah Disiapkan' : 'Stok Tersedia'"><?php echo e($ing['is_checked'] ? 'Sudah Disiapkan' : 'Stok Tersedia'); ?></span>
                                            </span>
                                            <span x-show="!checked && shortage > 0">Perlu Dibeli</span>
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold <?php echo e($ing['shortage_quantity'] <= 0 ? 'bg-emerald-100 text-emerald-950 border border-emerald-300' : 'bg-red-100 text-red-900 border border-red-300'); ?>">
                                        <?php echo e($ing['shortage_quantity'] <= 0 ? 'Stok Tersedia' : 'Perlu Dibeli'); ?>

                                    </span>
                                <?php endif; ?>
                                <?php if(($ing['shortage_quantity'] ?? 0) > 0 && !empty($ing['checklist_id'])): ?>
                                    <div class="mt-2 text-xs text-slate-600">
                                        <?php if(($ing['approval_status'] ?? 'pending') === 'approved'): ?>
                                            Disetujui · <?php echo e($ing['assigned_buyer_name'] ?? 'Pembeli ditugaskan'); ?>

                                        <?php else: ?>
                                            <form method="POST" action="<?php echo e(route('kitchen.checklists.approve', $ing['checklist_id'])); ?>" class="mt-2 flex flex-col gap-2">
                                                <?php echo csrf_field(); ?>
                                                <select name="assigned_buyer_id" class="input-catering w-full text-xs" required>
                                                    <option value="">Pilih Karyawan Pengadaan</option>
                                                    <?php $__currentLoopData = $procurementStaff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $staff): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($staff->id); ?>"><?php echo e($staff->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <button class="btn-forest px-2 py-1.5 text-xs" <?php if($procurementStaff->isEmpty()): echo 'disabled'; endif; ?>>Setujui & Tugaskan</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-600">
                                Tidak ada kebutuhan bahan untuk <?php echo e($periodLabel); ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="<?php echo e(route('kitchen.ingredients', ['date' => $date, 'export' => 'pdf'])); ?>" class="btn-forest w-full">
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
                <span>Cetak Laporan Rekap Bahan</span>
            </a>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\kitchen\ingredients.blade.php ENDPATH**/ ?>