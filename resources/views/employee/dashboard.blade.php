<x-dashboard-layout :title="$pageTitle" role="karyawan" subtitle="Daftar penugasan belanja bahan, input nota, packing pesanan, dan pengiriman.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('employee.dashboard') }}" class="flex items-center gap-2">
                <input type="hidden" name="type" value="{{ $filterType }}">
                <label for="employee-task-date" class="sr-only">Pilih Tanggal Tugas</label>
                <input type="date"
                       id="employee-task-date"
                       name="date"
                       value="{{ $selectedDate }}"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="{{ route('employee.dashboard', ['date' => '7days', 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                7 Hari Kedepan
            </a>

            <a href="{{ route('employee.dashboard', ['date' => $todayDate, 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ ! $isRangeMode && ! $isAllDates && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Hari Ini
            </a>

            <a href="{{ route('employee.dashboard', ['date' => 'all', 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isAllDates ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Semua
            </a>
        </div>
    </x-slot:headerActions>

    <div x-data="{
            totalTasks: {{ (int) $totalTasks }},
            completedTasks: {{ (int) $completedTasks }},
            pendingTasks: {{ (int) $pendingTasks }},
            dayPending: @js(collect($dailyTaskSummary)->pluck('pending_tasks', 'date')->all()),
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
            <span class="block text-xs font-bold text-sky-900">{{ $dateLabel }}</span>
            <span class="mt-1 block text-2xl sm:text-3xl font-extrabold text-sky-950 tabular-nums">
                <span x-text="totalTasks">{{ $totalTasks }}</span> Tugas
            </span>
            <span class="mt-0.5 block text-xs text-sky-800"><span x-text="pendingTasks">{{ $pendingTasks }}</span> belum selesai</span>
        </div>

        <div class="card-surface border-emerald-200 bg-emerald-50/60 p-5">
            <span class="block text-xs font-bold text-emerald-950">Selesai</span>
            <span class="mt-1 block text-2xl sm:text-3xl font-extrabold text-forest-800 tabular-nums">
                <span x-text="completedTasks">{{ $completedTasks }}</span> Selesai
            </span>
            <span class="mt-0.5 block text-xs text-emerald-800">Tercatat di sistem</span>
        </div>
    </div>

    <!-- Strip Jadwal Tugas 7 Hari Kedepan -->
    @if(! empty($dailyTaskSummary))
        <section aria-label="Jadwal Tugas 7 Hari Kedepan" class="mt-4 card-surface p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                    Jadwal Tugas 7 Hari Kedepan (Klik Tanggal untuk Filter)
                </h2>
                <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong>{{ $dateLabel }}</strong></span>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-8">
                @foreach($dailyTaskSummary as $dayRow)
                    @php
                        $isDayActive = ! $isRangeMode && ! $isAllDates && $selectedDate === $dayRow['date'];
                    @endphp
                    <a href="{{ route('employee.dashboard', ['date' => $dayRow['date'], 'type' => $filterType]) }}"
                       class="rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] {{ $isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['total_tasks'] > 0 ? 'border-sky-300 bg-sky-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400') }}">
                        <span class="block text-[11px] font-bold {{ $isDayActive ? 'text-emerald-100' : 'text-slate-600' }}">{{ $dayRow['label'] }}</span>
                        <span class="mt-0.5 block text-sm font-extrabold tabular-nums">{{ $dayRow['total_tasks'] }} Tugas</span>
                        <span class="block text-[11px] font-semibold {{ $isDayActive ? 'text-emerald-100' : 'text-sky-900' }}"><span x-text="dayPending['{{ $dayRow['date'] }}'] ?? {{ $dayRow['pending_tasks'] }}">{{ $dayRow['pending_tasks'] }}</span> belum</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Filter Kategori Tugas -->
    <div class="mt-5 flex flex-wrap items-center gap-2">
        @foreach(['semua' => 'Semua Tugas', 'belanja_bahan' => 'Belanja Bahan', 'pencatatan_pembelian' => 'Input Nota', 'persiapan_bahan' => 'Persiapan Bahan', 'packing_pesanan' => 'Packing', 'pengiriman' => 'Pengiriman'] as $tKey => $tLabel)
            <a href="{{ route('employee.dashboard', ['type' => $tKey, 'date' => $date]) }}"
               class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-bold min-h-[44px] {{ $filterType === $tKey ? 'bg-forest-700 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50' }}">
                {{ $tLabel }}
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Checklist Tugas Harian sesuai Prototype Dashboard Karyawan -->
        <div class="lg:col-span-7 space-y-4">
            <div class="card-surface p-6">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="text-base font-extrabold text-slate-900">
                            Checklist Tugas ({{ auth()->user()->isOwner() ? 'Semua Karyawan' : auth()->user()->name }})
                        </h2>
                        <p class="text-xs text-slate-600">
                            Menampilkan jadwal: <strong>{{ $dateLabel }}</strong>. Klik tombol centang untuk menandai tugas selesai secara langsung tanpa muat ulang.
                        </p>
                    </div>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($tasks as $task)
                        <div class="rounded-xl border p-4 transition-colors"
                             x-data="{
                                 openDetail: false,
                                 status: @js($task->status),
                                 completed: {{ in_array($task->status, ['selesai', 'terkirim', 'siap_dikirim'], true) ? 'true' : 'false' }},
                                 busy: false,
                                 taskDate: @js($task->task_date?->toDateString()),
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
                                         const res = await window.postChecklistJson('{{ route('employee.tasks.status', $task->id) }}', { status: nextStatus });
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
                                    @if(!($task->task_type === 'pengiriman' || ($task->task_type === 'packing_pesanan' && auth()->user()->employee_type === 'packing_qc')))
                                    <form method="POST" action="{{ route('employee.tasks.status', $task->id) }}" @submit.prevent="toggle()">
                                        @csrf
                                        <input type="hidden" name="status" :value="completed ? 'pending' : 'selesai'">
                                        <button type="submit"
                                                :disabled="busy"
                                                :aria-pressed="completed.toString()"
                                                aria-label="Tandai tugas {{ $task->title }}"
                                                class="mt-0.5 flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                                                :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300 bg-white hover:border-forest-700'">
                                            <span x-show="completed">
                                                <x-icon name="check-circle" class="h-4 w-4" />
                                            </span>
                                        </button>
                                    </form>
                                    @else
                                        <span class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-800" aria-label="Status mengikuti checklist operasional">•</span>
                                    @endif
                                    <div>
                                        <h3 class="text-sm font-extrabold transition-colors"
                                            :class="completed ? 'line-through text-slate-600' : 'text-slate-900'">
                                            {{ $task->title }}
                                        </h3>
                                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 font-bold text-slate-800">{{ \App\Models\EmployeeTask::taskTypes()[$task->task_type] ?? $task->task_type }}</span>
                                            @if($task->task_date)
                                                <span>Tanggal: <strong>{{ $task->task_date->translatedFormat('d M Y') }}</strong></span>
                                            @endif
                                            @if(auth()->user()->isOwner() && $task->assignee)
                                                <span>Petugas: <strong>{{ $task->assignee->name }}</strong></span>
                                            @endif
                                            <span>Prioritas: <strong class="uppercase">{{ $task->priority }}</strong></span>
                                            @if($task->deadline_at)
                                                <span>Deadline: <strong>{{ $task->deadline_at->format('H:i') }} WIB</strong></span>
                                            @endif
                                        </div>
                                        @if($task->description)
                                            <p class="mt-1 text-xs text-slate-600">{{ $task->description }}</p>
                                        @endif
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
                                  action="{{ route('employee.tasks.status', $task->id) }}"
                                  enctype="multipart/form-data"
                                  class="mt-3 border-t border-slate-200 pt-3 space-y-2.5">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    <div>
                                        <label for="t-status-{{ $task->id }}" class="block text-xs font-bold text-slate-700 mb-1">Status Tugas</label>
                                        <select id="t-status-{{ $task->id }}" name="status" x-model="status" class="input-catering py-1.5 text-xs">
                                            <option value="pending">Belum Selesai</option>
                                            <option value="dalam_proses">Sedang Dikerjakan</option>
                                            @if($task->task_type === 'pengiriman')
                                                <option value="dalam_perjalanan">Dalam Perjalanan</option>
                                                <option value="terkirim">Terkirim (wajib bukti)</option>
                                                <option value="bermasalah">Pengiriman Bermasalah</option>
                                            @else
                                                <option value="selesai">Selesai</option>
                                            @endif
                                        </select>
                                    </div>
                                    <div>
                                        <label for="t-file-{{ $task->id }}" class="block text-xs font-bold text-slate-700 mb-1">Upload Bukti Foto {{ $task->task_type === 'pengiriman' ? '(wajib saat Terkirim)' : '(opsional)' }}</label>
                                        <input type="file" id="t-file-{{ $task->id }}" name="proof_file" accept=".jpg,.jpeg,.png,.pdf" class="text-xs text-slate-700">
                                    </div>
                                </div>
                                <div>
                                    <label for="t-notes-{{ $task->id }}" class="block text-xs font-bold text-slate-700 mb-1">Catatan Karyawan</label>
                                    <input type="text" id="t-notes-{{ $task->id }}" name="employee_notes" value="{{ $task->employee_notes }}" placeholder="Tambahkan catatan penyelesaian..." class="input-catering py-1.5 text-xs">
                                </div>
                                <button type="submit" class="btn-forest py-1.5 px-4 text-xs">Simpan Progres Tugas</button>
                            </form>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-sm font-bold text-slate-800">
                                Tidak ada tugas untuk {{ $isAllDates ? 'kategori ini' : $dateLabel }}.
                            </p>
                            <p class="mt-1 text-xs text-slate-600">
                                Pilih tanggal lain di atas atau tampilkan jadwal 7 hari kedepan / semua tugas.
                            </p>
                            <div class="mt-4 flex flex-wrap justify-center gap-2">
                                @if(! $isRangeMode)
                                    <a href="{{ route('employee.dashboard', ['date' => '7days', 'type' => $filterType]) }}" class="btn-forest-outline text-xs">
                                        Lihat 7 Hari Kedepan
                                    </a>
                                @endif
                                @if(! $isAllDates)
                                    <a href="{{ route('employee.dashboard', ['date' => 'all', 'type' => $filterType]) }}" class="btn-neutral text-xs">
                                        Lihat Semua Tanggal
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        @if(auth()->user()->isOwner() || auth()->user()->isEmployeeType('pengadaan'))
        <!-- Form Pencatatan Nota Pembelian Bahan oleh Karyawan -->
        <div class="lg:col-span-5">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Input Nota Belanja Bahan</h2>
                <p class="text-xs text-slate-600">Catat pembelian bahan pasar agar stok gudang langsung bertambah.</p>

                <form method="POST" action="{{ route('employee.purchases.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="emp-pur-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Beli</label>
                            <input type="date" id="emp-pur-date" name="purchase_date" value="{{ now()->toDateString() }}" required class="input-catering">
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
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="emp-pur-ing" class="block text-xs font-bold text-slate-700 mb-1">Bahan yang Dibeli</label>
                        <select id="emp-pur-ing" name="items[0][ingredient_id]" class="input-catering">
                            @foreach($ingredients as $ing)
                                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit?->symbol }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="emp-pur-qty" class="block text-xs font-bold text-slate-700 mb-1">Jumlah</label>
                            <input type="number" step="0.01" id="emp-pur-qty" name="items[0][quantity]" value="10" required class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="emp-pur-price" class="block text-xs font-bold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                            <input type="number" id="emp-pur-price" name="items[0][unit_price]" value="14000" required class="input-catering font-bold tabular-nums">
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
        @endif
    </div>
    </div>
</x-dashboard-layout>
