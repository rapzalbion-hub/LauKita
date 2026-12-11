<?php if (isset($component)) { $__componentOriginal895f6ef515592ffd4805667c75b9d7a7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal895f6ef515592ffd4805667c75b9d7a7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-layout','data' => ['title' => 'Manajemen Karyawan, Penugasan & Audit Log','subtitle' => 'Kelola akun Juru Masak dan 4 Karyawan, tetapkan tugas harian, serta pantau histori aktivitas.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('dashboard-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Manajemen Karyawan, Penugasan & Audit Log','subtitle' => 'Kelola akun Juru Masak dan 4 Karyawan, tetapkan tugas harian, serta pantau histori aktivitas.']); ?>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Daftar Akun Staff & Tugas -->
        <div class="lg:col-span-8 space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Akun Internal (Owner, Juru Masak, 4 Karyawan)</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left">Nama &amp; Email</th>
                                <th class="px-4 py-3 text-left">Role &amp; Jabatan</th>
                                <th class="px-4 py-3 text-center">Jumlah Tugas</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <?php $__currentLoopData = $staff; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="block font-extrabold text-slate-900"><?php echo e($member->name); ?></span>
                                        <span class="block text-xs text-slate-600"><?php echo e($member->email); ?></span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="rounded bg-forest-50 px-2 py-0.5 text-xs font-bold uppercase text-forest-900 border border-forest-200">
                                            <?php echo e($member->role); ?>

                                        </span>
                                        <span class="block text-xs text-slate-600 mt-0.5"><?php echo e(\App\Models\User::EMPLOYEE_TYPES[$member->employee_type] ?? $member->job_title); ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold tabular-nums"><?php echo e($member->assigned_tasks_count); ?></td>
                                    <td class="px-4 py-3 text-center">
                                        <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $member->is_active ? 'tersedia' : 'dibatalkan','label' => $member->is_active ? 'Aktif' : 'Nonaktif']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member->is_active ? 'tersedia' : 'dibatalkan'),'label' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($member->is_active ? 'Aktif' : 'Nonaktif')]); ?>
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
                                    <td class="px-4 py-3 text-right">
                                        <?php if($member->isKaryawan()): ?>
                                            <form method="POST" action="<?php echo e(route('owner.employees.specialization.update', $member)); ?>" class="mb-2 flex items-center justify-end gap-1.5">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PUT'); ?>
                                                <label for="employee-type-<?php echo e($member->id); ?>" class="sr-only">Spesialisasi <?php echo e($member->name); ?></label>
                                                <select id="employee-type-<?php echo e($member->id); ?>" name="employee_type" class="max-w-44 rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                                                    <option value="">Pilih spesialisasi</option>
                                                    <?php $__currentLoopData = \App\Models\User::EMPLOYEE_TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <option value="<?php echo e($type); ?>" <?php if($member->employee_type === $type): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </select>
                                                <button type="submit" class="btn-neutral px-2.5 py-1.5 text-xs">Simpan</button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if($member->id !== auth()->id()): ?>
                                            <form method="POST" action="<?php echo e(route('owner.employees.toggle', $member->id)); ?>" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn-neutral px-2.5 py-1 text-xs">
                                                    <?php echo e($member->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Daftar Tugas Karyawan -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Monitoring Tugas Karyawan</h2>
                <div class="mt-3 space-y-2.5">
                    <?php $__currentLoopData = $tasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-xl border border-slate-200 p-3.5 text-sm">
                            <div>
                                <p class="font-extrabold text-slate-900"><?php echo e($task->title); ?></p>
                                <p class="text-xs text-slate-600">
                                    Ditugaskan ke: <strong><?php echo e($task->assignee?->name); ?></strong> &bull;
                                    Tanggal: <?php echo e($task->task_date->format('d/m/Y')); ?> &bull;
                                    Prioritas: <strong class="uppercase"><?php echo e($task->priority); ?></strong>
                                </p>
                            </div>
                            <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $task->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($task->status)]); ?>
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
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <!-- Audit Log Aktivitas Penting -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Audit Log Sistem</h2>
                <div class="mt-3 divide-y divide-slate-200 text-xs">
                    <?php $__empty_1 = true; $__currentLoopData = $auditLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono font-bold text-slate-800"><?php echo e($log->action); ?></span>
                                <span class="ml-1 font-semibold text-slate-900"><?php echo e($log->description); ?></span>
                                <span class="block text-slate-500 mt-0.5">Oleh: <?php echo e($log->user?->name ?? 'Sistem / Pelanggan'); ?> (<?php echo e($log->ip_address); ?>)</span>
                            </div>
                            <time class="text-slate-500 tabular-nums shrink-0"><?php echo e($log->created_at->format('d/m H:i')); ?></time>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="py-4 text-slate-600">Belum ada audit log.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Form Buat Tugas Karyawan & Buat Akun Staff -->
        <div class="lg:col-span-4 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tetapkan Tugas Baru ke Karyawan</h2>
                <form method="POST" action="<?php echo e(route('owner.tasks.store')); ?>" class="mt-4 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="task-title" class="block text-xs font-bold text-slate-700 mb-1">Judul Tugas</label>
                        <input type="text" id="task-title" name="title" required placeholder="Contoh: Packing 100 Paket A" class="input-catering">
                    </div>
                    <div>
                        <label for="task-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis Tugas</label>
                        <select id="task-type" name="task_type" class="input-catering">
                            <?php $__currentLoopData = \App\Models\EmployeeTask::taskTypes(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($code); ?>"><?php echo e($label); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div>
                        <label for="task-emp" class="block text-xs font-bold text-slate-700 mb-1">Pilih Karyawan</label>
                        <select id="task-emp" name="assigned_to" class="input-catering">
                            <?php $__currentLoopData = $staff->where('role', 'karyawan'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $emp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($emp->id); ?>"><?php echo e($emp->name); ?> (<?php echo e($emp->job_title); ?>)</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="task-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" id="task-date" name="task_date" value="<?php echo e(now()->toDateString()); ?>" required class="input-catering">
                        </div>
                        <div>
                            <label for="task-prio" class="block text-xs font-bold text-slate-700 mb-1">Prioritas</label>
                            <select id="task-prio" name="priority" class="input-catering">
                                <option value="normal">Normal</option>
                                <option value="tinggi">Tinggi</option>
                                <option value="rendah">Rendah</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="task-desc" class="block text-xs font-bold text-slate-700 mb-1">Instruksi Detail</label>
                        <textarea id="task-desc" name="description" rows="2" placeholder="Rincian tugas..." class="input-catering"></textarea>
                    </div>
                    <button type="submit" class="btn-forest w-full">Tetapkan Tugas</button>
                </form>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Akun Karyawan / Juru Masak</h2>
        <form method="POST" action="<?php echo e(route('owner.employees.store')); ?>" class="mt-4 space-y-3">
                    <?php echo csrf_field(); ?>
                    <div>
                        <label for="emp-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="emp-name" name="name" required placeholder="Nama Karyawan" class="input-catering">
                    </div>
                    <div>
                        <label for="emp-email" class="block text-xs font-bold text-slate-700 mb-1">Email Login</label>
                        <input type="email" id="emp-email" name="email" required placeholder="nama@domain.com" class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="emp-role" class="block text-xs font-bold text-slate-700 mb-1">Role</label>
                            <select id="emp-role" name="role" class="input-catering">
                                <option value="karyawan">Karyawan</option>
                                <option value="juru_masak">Juru Masak</option>
                                <option value="owner">Owner</option>
                            </select>
                        </div>
                        <div>
                            <label for="emp-type" class="block text-xs font-bold text-slate-700 mb-1">Spesialisasi Karyawan</label>
                            <select id="emp-type" name="employee_type" class="input-catering">
                                <option value="">Pilih jika role Karyawan</option>
                                <?php $__currentLoopData = \App\Models\User::EMPLOYEE_TYPES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type); ?>"><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="emp-pass" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi Awal</label>
                        <input type="password" id="emp-pass" name="password" required placeholder="Minimal 6 karakter" class="input-catering">
                    </div>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Buat Akun Staff</button>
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
<?php /**PATH C:\PROJECT\Katering\resources\views\owner\employees\index.blade.php ENDPATH**/ ?>