<x-dashboard-layout title="Manajemen Karyawan, Penugasan & Audit Log" subtitle="Kelola akun Juru Masak dan 4 Karyawan, tetapkan tugas harian, serta pantau histori aktivitas.">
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
                            @foreach($staff as $member)
                                <tr>
                                    <td class="px-4 py-3">
                                        <span class="block font-extrabold text-slate-900">{{ $member->name }}</span>
                                        <span class="block text-xs text-slate-600">{{ $member->email }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="rounded bg-forest-50 px-2 py-0.5 text-xs font-bold uppercase text-forest-900 border border-forest-200">
                                            {{ $member->role }}
                                        </span>
                                        <span class="block text-xs text-slate-600 mt-0.5">{{ \App\Models\User::EMPLOYEE_TYPES[$member->employee_type] ?? $member->job_title }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-bold tabular-nums">{{ $member->assigned_tasks_count }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <x-status-badge :status="$member->is_active ? 'tersedia' : 'dibatalkan'" :label="$member->is_active ? 'Aktif' : 'Nonaktif'" />
                                    </td>
                                    <td class="px-4 py-3 text-right" x-data="{ resetOpen: false }" @keydown.escape.window="resetOpen = false">
                                        @if($member->isKaryawan())
                                            <form method="POST" action="{{ route('owner.employees.specialization.update', $member) }}" class="mb-2 flex items-center justify-end gap-1.5">
                                                @csrf
                                                @method('PUT')
                                                <label for="employee-type-{{ $member->id }}" class="sr-only">Spesialisasi {{ $member->name }}</label>
                                                <select id="employee-type-{{ $member->id }}" name="employee_type" class="max-w-44 rounded-lg border border-slate-300 px-2 py-1.5 text-xs text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                                                    <option value="">Pilih spesialisasi</option>
                                                    @foreach(\App\Models\User::EMPLOYEE_TYPES as $type => $label)
                                                        <option value="{{ $type }}" @selected($member->employee_type === $type)>{{ $label }}</option>
                                                    @endforeach
                                                </select>
                                                <button type="submit" class="btn-neutral px-2.5 py-1.5 text-xs">Simpan</button>
                                            </form>
                                        @endif
                                        @if($member->id !== auth()->id())
                                            <div class="flex flex-wrap items-center justify-end gap-1.5">
                                                <button type="button"
                                                        @click="resetOpen = !resetOpen"
                                                        :aria-expanded="resetOpen.toString()"
                                                        class="btn-forest-outline px-2.5 py-1 text-xs">
                                                    Reset Password
                                                </button>
                                                <form method="POST" action="{{ route('owner.employees.toggle', $member->id) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="btn-neutral px-2.5 py-1 text-xs">
                                                        {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            </div>
                                            <form x-show="resetOpen"
                                                  style="display: none;"
                                                  method="POST"
                                                  action="{{ route('owner.employees.reset-password', $member->id) }}"
                                                  class="mt-2 flex flex-wrap items-center justify-end gap-1.5 rounded-lg border border-slate-200 bg-cream-50 p-2 text-left">
                                                @csrf
                                                <label for="reset-pass-{{ $member->id }}" class="sr-only">Password baru untuk {{ $member->name }}</label>
                                                <input type="password"
                                                       id="reset-pass-{{ $member->id }}"
                                                       name="new_password"
                                                       required
                                                       minlength="6"
                                                       placeholder="Password baru (min. 6)"
                                                       class="input-catering min-h-9 w-44 py-1 text-xs">
                                                <button type="submit" class="btn-forest min-h-9 px-3 py-1 text-xs">Simpan</button>
                                                <button type="button" @click="resetOpen = false" class="btn-neutral min-h-9 px-2.5 py-1 text-xs">Batal</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Daftar Tugas Karyawan -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Monitoring Tugas Karyawan</h2>
                <div class="mt-3 space-y-2.5">
                    @foreach($tasks as $task)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 rounded-xl border border-slate-200 p-3.5 text-sm">
                            <div>
                                <p class="font-extrabold text-slate-900">{{ $task->title }}</p>
                                <p class="text-xs text-slate-600">
                                    Ditugaskan ke: <strong>{{ $task->assignee?->name }}</strong> &bull;
                                    Tanggal: {{ $task->task_date->format('d/m/Y') }} &bull;
                                    Prioritas: <strong class="uppercase">{{ $task->priority }}</strong>
                                </p>
                            </div>
                            <x-status-badge :status="$task->status" />
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Audit Log Aktivitas Penting -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Audit Log Sistem</h2>
                <div class="mt-3 divide-y divide-slate-200 text-xs">
                    @forelse($auditLogs as $log)
                        <div class="py-2.5 flex items-center justify-between gap-3">
                            <div>
                                <span class="rounded bg-slate-100 px-1.5 py-0.5 font-mono font-bold text-slate-800">{{ $log->action }}</span>
                                <span class="ml-1 font-semibold text-slate-900">{{ $log->description }}</span>
                                <span class="block text-slate-500 mt-0.5">Oleh: {{ $log->user?->name ?? 'Sistem / Pelanggan' }} ({{ $log->ip_address }})</span>
                            </div>
                            <time class="text-slate-500 tabular-nums shrink-0">{{ $log->created_at->format('d/m H:i') }}</time>
                        </div>
                    @empty
                        <p class="py-4 text-slate-600">Belum ada audit log.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Form Buat Tugas Karyawan & Buat Akun Staff -->
        <div class="lg:col-span-4 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tetapkan Tugas Baru ke Karyawan</h2>
                <form method="POST" action="{{ route('owner.tasks.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="task-title" class="block text-xs font-bold text-slate-700 mb-1">Judul Tugas</label>
                        <input type="text" id="task-title" name="title" required placeholder="Contoh: Packing 100 Paket A" class="input-catering">
                    </div>
                    <div>
                        <label for="task-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis Tugas</label>
                        <select id="task-type" name="task_type" class="input-catering">
                            @foreach(\App\Models\EmployeeTask::taskTypes() as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="task-emp" class="block text-xs font-bold text-slate-700 mb-1">Pilih Karyawan</label>
                        <select id="task-emp" name="assigned_to" class="input-catering">
                            @foreach($staff->where('role', 'karyawan') as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->job_title }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="task-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                            <input type="date" id="task-date" name="task_date" value="{{ now()->toDateString() }}" required class="input-catering">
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
        <form method="POST" action="{{ route('owner.employees.store') }}" class="mt-4 space-y-3">
                    @csrf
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
                                @foreach(\App\Models\User::EMPLOYEE_TYPES as $type => $label)
                                    <option value="{{ $type }}">{{ $label }}</option>
                                @endforeach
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
</x-dashboard-layout>
