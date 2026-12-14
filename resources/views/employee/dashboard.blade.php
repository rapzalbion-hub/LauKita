<x-dashboard-layout :title="$pageTitle" role="karyawan" subtitle="Daftar penugasan belanja bahan, input nota, packing pesanan, dan pengiriman.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('employee.dashboard') }}" class="flex w-full items-center gap-2 sm:w-auto">
                <input type="hidden" name="type" value="{{ $filterType }}">
                <label for="employee-task-date" class="sr-only">Pilih Tanggal Tugas</label>
                <input type="date"
                       id="employee-task-date"
                       name="date"
                       value="{{ $selectedDate }}"
                       onchange="this.form.submit()"
                       class="input-catering min-w-0 flex-1 sm:w-auto py-2 text-xs font-bold">
                <button type="submit" class="btn-forest min-h-11 shrink-0 py-2 px-3.5 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="{{ route('employee.dashboard', ['date' => '7days', 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                7 Hari Kedepan
            </a>

            <a href="{{ route('employee.dashboard', ['date' => $todayDate, 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ ! $isRangeMode && ! $isAllDates && ! $isOverdueMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Hari Ini
            </a>

            <a href="{{ route('employee.dashboard', ['date' => 'all', 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isAllDates ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Semua
            </a>
            <a href="{{ route('employee.dashboard', ['date' => 'overdue', 'type' => $filterType]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isOverdueMode ? 'bg-red-100 text-red-900 border border-red-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-red-50' }}">
                Lewat Tenggat <span class="ml-1 rounded-full bg-red-100 px-1.5 py-0.5 text-red-800">{{ $overdueTaskCount }}</span>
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

    <section aria-label="Fokus kerja" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
        <a href="{{ route('employee.dashboard', ['date' => $todayDate, 'type' => $filterType]) }}"
           class="card-surface flex min-h-[92px] items-center justify-between gap-4 border-l-4 border-l-terracotta-strong p-4 hover:bg-cream-50">
            <span>
                <span class="block text-sm font-bold text-dark-brown">Tugas hari ini</span>
                <span class="mt-1 block text-xs text-slate-600">Jadwal {{ \Carbon\Carbon::parse($todayDate)->translatedFormat('d M Y') }}</span>
            </span>
            <span class="text-2xl font-extrabold tabular-nums text-dark-brown">{{ $todayTaskCount }}</span>
        </a>
        <a href="{{ route('employee.dashboard', ['date' => 'overdue', 'type' => $filterType]) }}"
           class="card-surface flex min-h-[92px] items-center justify-between gap-4 border-l-4 {{ $overdueTaskCount > 0 ? 'border-l-red-500' : 'border-l-emerald-600' }} p-4 hover:bg-cream-50">
            <span>
                <span class="block text-sm font-bold text-dark-brown">Lewat tenggat</span>
                <span class="mt-1 block text-xs text-slate-600">Tugas terbuka yang melewati deadline</span>
            </span>
            <span class="text-2xl font-extrabold tabular-nums {{ $overdueTaskCount > 0 ? 'text-red-700' : 'text-emerald-700' }}">{{ $overdueTaskCount }}</span>
        </a>
    </section>

    <!-- Strip Jadwal Tugas 7 Hari Kedepan -->
    @if(! empty($dailyTaskSummary))
        <section aria-label="Jadwal Tugas 7 Hari Kedepan" class="mt-4 card-surface p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                    Jadwal Tugas 7 Hari Kedepan (Klik Tanggal untuk Filter)
                </h2>
                <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong>{{ $dateLabel }}</strong></span>
            </div>
            <div class="flex gap-2 overflow-x-auto pb-1">
                @foreach($dailyTaskSummary as $dayRow)
                    @php
                        $isDayActive = ! $isRangeMode && ! $isAllDates && ! $isOverdueMode && $selectedDate === $dayRow['date'];
                    @endphp
                    <a href="{{ route('employee.dashboard', ['date' => $dayRow['date'], 'type' => $filterType]) }}"
                       class="min-w-[112px] flex-1 rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] {{ $isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['total_tasks'] > 0 ? 'border-sky-300 bg-sky-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400') }}">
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
        @foreach(($visibleTaskTypes ?? ['semua' => 'Semua Tugas']) as $tKey => $tLabel)
            <a href="{{ route('employee.dashboard', ['type' => $tKey, 'date' => $date]) }}"
               class="inline-flex items-center rounded-full px-4 py-1.5 text-xs font-bold min-h-[44px] {{ $filterType === $tKey ? 'bg-forest-700 text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50' }}">
                {{ $tLabel }}
            </a>
        @endforeach
    </div>

    @php
        $showPurchaseForm = auth()->user()->isOwner() || auth()->user()->isEmployeeType('pengadaan');
    @endphp
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Checklist Tugas Harian sesuai Prototype Dashboard Karyawan -->
        <div class="{{ $showPurchaseForm ? 'lg:col-span-7' : 'lg:col-span-12' }} space-y-4">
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
                        @php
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
                        @endphp
                        <div class="rounded-xl border p-4 transition-colors {{ $taskIsOverdue ? 'border-red-300 bg-red-50/40' : 'border-slate-200 bg-white' }}"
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
                                    @php
                                        $isProcurementShoppingTask = $task->task_type === 'belanja_bahan' && auth()->user()->isEmployeeType('pengadaan');
                                        $disableQuickToggle = $task->task_type === 'pengiriman'
                                            || ($task->task_type === 'packing_pesanan' && auth()->user()->isEmployeeType('packing_qc'))
                                            || $isProcurementShoppingTask;
                                    @endphp
                                    @if(! $disableQuickToggle)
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
                                    @elseif($taskIsClosed)
                                        <span class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-forest-700 text-white" aria-label="Tugas selesai melalui alur operasional">
                                            <x-icon name="check-circle" class="h-4 w-4" />
                                        </span>
                                    @else
                                        <span class="mt-0.5 inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-800" aria-label="Status mengikuti checklist operasional">&bull;</span>
                                    @endif
                                    <div>
                                        <h3 class="text-sm font-extrabold transition-colors"
                                            :class="completed ? 'line-through text-slate-600' : 'text-slate-900'">
                                            {{ $task->title }}
                                        </h3>
                                        <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-600">
                                            <span class="rounded bg-slate-100 px-2 py-0.5 font-bold text-slate-800">{{ \App\Models\EmployeeTask::taskTypes()[$task->task_type] ?? $task->task_type }}</span>
                                            <span class="rounded-full px-2 py-0.5 font-bold {{ $taskIsClosed ? 'bg-emerald-100 text-emerald-800' : ($task->status === 'dalam_proses' || $task->status === 'dalam_perjalanan' ? 'bg-blue-100 text-blue-800' : ($taskIsOverdue || $task->status === 'bermasalah' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-900')) }}">{{ $taskStatusLabels[$task->status] ?? str_replace('_', ' ', $task->status) }}</span>
                                            @if($taskIsOverdue)
                                                <span class="rounded-full bg-red-100 px-2 py-0.5 font-bold text-red-800">Terlambat</span>
                                            @endif
                                            @if($task->task_date)
                                                <span>Tanggal: <strong>{{ $task->task_date->translatedFormat('d M Y') }}</strong></span>
                                            @endif
                                            @if(auth()->user()->isOwner() && $task->assignee)
                                                <span>Petugas: <strong>{{ $task->assignee->name }}</strong></span>
                                            @endif
                                            <span>Prioritas: <strong class="uppercase">{{ $task->priority }}</strong></span>
                                            @if($task->deadline_at)
                                                <span>Deadline: <strong>{{ $task->deadline_at->timezone('Asia/Jakarta')->translatedFormat('d M, H:i') }} WIB</strong></span>
                                            @endif
                                        </div>
                                        @if($task->description)
                                            <p class="mt-1 text-xs text-slate-600">{{ $task->description }}</p>
                                        @endif
                                        @if($task->employee_notes)
                                            <p class="mt-2 text-xs text-slate-700"><strong>Catatan terakhir:</strong> {{ $task->employee_notes }}</p>
                                        @endif
                                        @if($task->order)
                                            <div class="mt-3 rounded-lg border border-forest-200 bg-cream-50 p-3 text-xs text-slate-700">
                                                <p class="font-bold text-dark-brown">Pesanan {{ $task->order->order_number }} · {{ $task->order->customer_name }}</p>
                                                @if($task->order->items->isNotEmpty())
                                                    <ul class="mt-1 space-y-0.5">
                                                        @foreach($task->order->items->take(5) as $orderItem)
                                                            <li>{{ $orderItem->product_name }} · {{ $orderItem->quantity }} {{ $orderItem->unit }}</li>
                                                        @endforeach
                                                        @if($task->order->items->count() > 5)
                                                            <li class="font-medium text-slate-500">dan {{ $task->order->items->count() - 5 }} item lainnya</li>
                                                        @endif
                                                    </ul>
                                                @endif
                                                @if($task->task_type === 'pengiriman')
                                                    <p class="mt-2">Alamat: {{ $task->order->delivery_address }}</p>
                                                    <p>Kontak: {{ $task->order->customer_whatsapp }}</p>
                                                @endif
                                            </div>
                                        @endif
                                        @if($task->attachments->isNotEmpty())
                                            <div class="mt-3">
                                                <p class="text-xs font-bold text-slate-700">Bukti yang sudah diunggah</p>
                                                <ul class="mt-1 flex flex-wrap gap-2">
                                                    @foreach($task->attachments as $attachment)
                                                        <li>
                                                            <a href="{{ \App\Services\MediaStorage::url($attachment->file_path) }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-forest-200 bg-white px-3 text-xs font-semibold text-forest-800 underline-offset-2 hover:underline">
                                                                <x-icon name="receipt" class="h-4 w-4" />
                                                                {{ $attachment->file_name ?: 'Lihat bukti' }}
                                                            </a>
                                                            @if($attachment->caption)
                                                                <span class="ml-1 text-xs text-slate-600">{{ $attachment->caption }}</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if($task->task_type === 'packing_pesanan' && auth()->user()->isEmployeeType('packing_qc'))
                                    <a href="{{ route('employee.quality-control.index') }}" class="btn-forest min-h-10 shrink-0 px-3 py-1.5 text-xs">
                                        Buka Packing &amp; QC
                                    </a>
                                @elseif($isProcurementShoppingTask)
                                    @if(! $taskIsClosed)
                                        <a href="#form-input-nota" class="btn-forest min-h-10 shrink-0 px-3 py-1.5 text-xs">
                                            Input Nota
                                        </a>
                                    @endif
                                @else
                                    <button type="button" @click="openDetail = !openDetail" class="btn-neutral min-h-10 shrink-0 px-2.5 py-1 text-xs">
                                        Catatan / Bukti
                                    </button>
                                @endif
                            </div>

                            <!-- Form Catatan & Upload Bukti Tugas -->
                            @if(! ($task->task_type === 'packing_pesanan' && auth()->user()->isEmployeeType('packing_qc')) && ! $isProcurementShoppingTask)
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
                            @endif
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

        @if($showPurchaseForm)
        <!-- Form Pencatatan Nota Pembelian Bahan oleh Karyawan -->
        @php
            $assignedByIngredient = ($assignedChecklists ?? collect())->keyBy('ingredient_id');
            $firstIngredient = $ingredients->first();
            $defaultFirstQty = $firstIngredient && $assignedByIngredient->has($firstIngredient->id)
                ? (float) $assignedByIngredient->get($firstIngredient->id)->shortage_quantity
                : '';
            $ingredientMeta = $ingredients->mapWithKeys(function ($ing) use ($assignedByIngredient) {
                $chk = $assignedByIngredient->get($ing->id);
                return [$ing->id => [
                    'shortage' => $chk ? (float) $chk->shortage_quantity : null,
                    'unit' => $ing->unit?->symbol ?? '',
                ]];
            });
            $assignedRowsPayload = ($assignedChecklists ?? collect())->map(fn ($chk) => [
                'ingredient_id' => (string) $chk->ingredient_id,
                'quantity' => (float) $chk->shortage_quantity,
                'unit_price' => '',
            ])->values();
            $supplierMeta = ($suppliers ?? collect())->mapWithKeys(function ($sup) {
                $digits = preg_replace('/[^0-9]/', '', (string) $sup->phone);
                $wa = str_starts_with($digits, '0') ? '62' . substr($digits, 1) : $digits;
                return [(string) $sup->id => [
                    'contact' => $sup->contact_person,
                    'phone' => $sup->phone,
                    'wa' => $wa,
                    'address' => $sup->address,
                ]];
            });
        @endphp
        <div id="form-input-nota" class="lg:col-span-5">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Input Nota Belanja Bahan</h2>
                <p class="mt-0.5 text-xs text-slate-600">Unggah nota setelah belanja. Stok diperbarui setelah Juru Masak mengonfirmasi bahan diterima.</p>

                @if(auth()->user()->isEmployeeType('pengadaan') && $ingredients->isEmpty())
                    <div class="mt-4 rounded-xl border border-dashed border-[#D8C4AE] bg-[#FFF7EC] p-5 text-center">
                        <p class="text-sm font-bold text-[#402719]">Belum ada bahan yang ditugaskan</p>
                        <p class="mt-1 text-xs text-[#70472F]">
                            Form input nota akan aktif otomatis setelah Juru Masak menugaskan kekurangan bahan di menu Rekap Bahan.
                        </p>
                    </div>
                @else
                    <div x-data="{
                            meta: @js($ingredientMeta),
                            suppliers: @js($supplierMeta),
                            assignedRows: @js($assignedRowsPayload),
                            selectedSupplier: '',
                            rows: [{ ingredient_id: '{{ $firstIngredient?->id ?? '' }}', quantity: '{{ $defaultFirstQty }}', unit_price: '' }],
                            addRow() {
                                this.rows.push({ ingredient_id: '{{ $firstIngredient?->id ?? '' }}', quantity: '{{ $defaultFirstQty }}', unit_price: '' });
                            },
                            loadAllTargets() {
                                if (this.assignedRows.length > 0) {
                                    this.rows = this.assignedRows.map(r => ({ ...r }));
                                }
                            },
                            removeRow(idx) {
                                if (this.rows.length > 1) this.rows.splice(idx, 1);
                            },
                            syncQty(row) {
                                const info = this.meta[row.ingredient_id];
                                if (info && info.shortage) row.quantity = info.shortage;
                            },
                            get activeSupplier() {
                                return this.selectedSupplier ? (this.suppliers[this.selectedSupplier] || null) : null;
                            },
                            get grandTotal() {
                                return this.rows.reduce((sum, r) => sum + ((parseFloat(r.quantity) || 0) * (parseFloat(r.unit_price) || 0)), 0);
                            }
                        }">
                        @if(($assignedChecklists ?? collect())->isNotEmpty())
                            <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 p-3.5 text-xs">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-bold text-amber-950">Daftar target belanja aktif ({{ $assignedChecklists->count() }} bahan):</p>
                                    @if($assignedChecklists->count() > 1)
                                        <button type="button"
                                                @click="loadAllTargets()"
                                                class="rounded-lg border border-amber-300 bg-white px-2.5 py-1 text-[11px] font-bold text-[#8A5032] hover:bg-[#FFF7EC]">
                                            Muat Semua Target ({{ $assignedChecklists->count() }})
                                        </button>
                                    @endif
                                </div>
                                <ul class="mt-1.5 space-y-1 text-amber-900">
                                    @foreach($assignedChecklists as $chk)
                                        <li class="flex items-center justify-between gap-2">
                                            <span class="font-semibold">{{ $chk->ingredient?->name }}</span>
                                            <span class="tabular-nums font-bold">
                                                {{ number_format((float) $chk->shortage_quantity, 2, ',', '.') }} {{ $chk->ingredient?->unit?->symbol }}
                                                ({{ $chk->production_date->translatedFormat('d M') }})
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST"
                              action="{{ route('employee.purchases.store') }}"
                              enctype="multipart/form-data"
                              class="mt-4 space-y-3">
                            @csrf
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="emp-pur-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Beli</label>
                                    <input type="date" id="emp-pur-date" name="purchase_date" value="{{ now()->toDateString() }}" required class="input-catering min-h-11">
                                </div>
                                <div>
                                    <label for="emp-pur-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                                    <select id="emp-pur-method" name="payment_method" class="input-catering min-h-11">
                                        <option value="tunai">Tunai</option>
                                        <option value="transfer_bank">Transfer Bank</option>
                                        <option value="qris">QRIS</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <label for="emp-pur-sup" class="block text-xs font-bold text-slate-700 mb-1">Supplier</label>
                                <select id="emp-pur-sup" name="supplier_id" x-model="selectedSupplier" class="input-catering min-h-11">
                                    <option value="">-- Pasar / Supplier Umum --</option>
                                    @foreach($suppliers as $sup)
                                        <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                                    @endforeach
                                </select>
                                <template x-if="activeSupplier">
                                    <div class="mt-2 rounded-lg border border-[#EADCCB] bg-[#FFF7EC] px-3 py-2 text-xs text-[#402719] space-y-0.5">
                                        <p x-show="activeSupplier.contact">Kontak: <strong x-text="activeSupplier.contact"></strong></p>
                                        <p x-show="activeSupplier.address" class="text-[#70472F]" x-text="activeSupplier.address"></p>
                                        <div x-show="activeSupplier.phone" class="pt-1 flex flex-wrap items-center gap-2">
                                            <span class="font-semibold tabular-nums" x-text="activeSupplier.phone"></span>
                                            <a :href="'https://wa.me/' + activeSupplier.wa"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="font-bold text-[#8A5032] underline">
                                                Chat WA Supplier
                                            </a>
                                        </div>
                                    </div>
                                </template>
                            </div>

                            <div class="space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-bold text-slate-700">Daftar Bahan pada Nota</span>
                                    <button type="button" @click="addRow()" class="btn-neutral min-h-9 px-2.5 py-1 text-xs font-bold">+ Tambah Baris</button>
                                </div>

                                <template x-for="(row, idx) in rows" :key="idx">
                                    <div class="rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-3 space-y-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <label :for="'emp-pur-ing-' + idx" class="text-xs font-bold text-[#402719]">Bahan #<span x-text="idx + 1"></span></label>
                                            <button type="button" x-show="rows.length > 1" @click="removeRow(idx)" class="text-xs font-bold text-red-700 hover:underline">Hapus</button>
                                        </div>
                                        <select :id="'emp-pur-ing-' + idx"
                                                :name="'items[' + idx + '][ingredient_id]'"
                                                x-model="row.ingredient_id"
                                                @change="syncQty(row)"
                                                required
                                                class="input-catering min-h-11 w-full text-xs">
                                            @foreach($ingredients as $ing)
                                                @php $chk = $assignedByIngredient->get($ing->id); @endphp
                                                <option value="{{ $ing->id }}">
                                                    {{ $ing->name }} ({{ $ing->unit?->symbol }})@if($chk) - target {{ number_format((float) $chk->shortage_quantity, 2, ',', '.') }}@endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="grid grid-cols-2 gap-2">
                                            <div>
                                                <label :for="'emp-pur-qty-' + idx" class="block text-[11px] font-bold text-slate-700 mb-1">Jumlah</label>
                                                <input type="number" step="0.01" min="0.01" :id="'emp-pur-qty-' + idx" :name="'items[' + idx + '][quantity]'" x-model="row.quantity" placeholder="Jumlah" required class="input-catering min-h-11 font-bold tabular-nums text-xs">
                                            </div>
                                            <div>
                                                <label :for="'emp-pur-price-' + idx" class="block text-[11px] font-bold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                                                <input type="number" min="1" :id="'emp-pur-price-' + idx" :name="'items[' + idx + '][unit_price]'" x-model="row.unit_price" placeholder="Harga" required class="input-catering min-h-11 font-bold tabular-nums text-xs">
                                            </div>
                                        </div>
                                    </div>
                                </template>

                                <div class="flex items-center justify-between rounded-xl bg-[#FFF7EC] px-3.5 py-2.5 text-xs font-bold text-[#402719]">
                                    <span>Estimasi Total Nota</span>
                                    <span class="tabular-nums text-sm text-[#8A5032]" x-text="'Rp' + Math.round(grandTotal).toLocaleString('id-ID')">Rp0</span>
                                </div>
                            </div>

                            <div>
                                <label for="emp-pur-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Belanja (Opsional)</label>
                                <input type="text"
                                       id="emp-pur-notes"
                                       name="notes"
                                       value="{{ old('notes') }}"
                                       placeholder="Contoh: Beli di Pasar Kota, harga ayam naik Rp1.000"
                                       class="input-catering min-h-11 text-xs">
                            </div>

                            <div>
                                <label for="emp-pur-photo" class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Nota (Wajib, JPG/PNG/PDF maks 5 MB)</label>
                                <input type="file" id="emp-pur-photo" name="receipt_photo" accept=".jpg,.jpeg,.png,.pdf" required class="block w-full rounded-xl border border-[#EADCCB] bg-white p-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FFF0E3] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#402719]">
                            </div>

                            <button type="submit" class="btn-forest min-h-11 w-full justify-center">Simpan Nota Pembelian</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
        @endif
    </div>

    @if($showPurchaseForm)
        @php
            $awaitingReceiptCount = ($recentPurchases ?? collect())->where('status', 'awaiting_receipt')->count();
        @endphp
        <section class="mt-6 card-surface p-5 sm:p-6" aria-labelledby="procurement-history-heading">
            <div class="flex flex-col gap-3 border-b border-[#F0E5D9] pb-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 id="procurement-history-heading" class="text-base font-extrabold text-[#402719]">Riwayat Nota Belanja Saya</h2>
                    <p class="text-xs text-[#70472F]">Pantau status penerimaan dapur dan rekap nominal belanja untuk pertanggungjawaban kas.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="rounded-xl border border-[#EADCCB] bg-[#FFF7EC] px-3 py-1.5 font-bold text-[#402719] tabular-nums">
                        Belanja Hari Ini: Rp{{ number_format((float) ($todaySpentTotal ?? 0), 0, ',', '.') }}
                    </span>
                    @if($awaitingReceiptCount > 0)
                        <span class="rounded-xl border border-amber-300 bg-amber-50 px-3 py-1.5 font-bold text-amber-950 tabular-nums">
                            {{ $awaitingReceiptCount }} menunggu diterima dapur
                        </span>
                    @endif
                </div>
            </div>

            <div class="mt-4 space-y-3 md:hidden">
                @forelse(($recentPurchases ?? collect()) as $pur)
                    @php
                        [$purLabel, $purClass] = match ($pur->status) {
                            'awaiting_receipt' => ['Menunggu Diterima Dapur', 'bg-amber-100 text-amber-900'],
                            'received', 'completed' => ['Sudah Diterima Dapur', 'bg-emerald-100 text-emerald-900'],
                            default => [ucfirst(str_replace('_', ' ', (string) $pur->status)), 'bg-slate-100 text-slate-800'],
                        };
                    @endphp
                    <article class="rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-3.5 space-y-2.5">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-extrabold text-sm text-[#402719]">{{ $pur->purchase_number }}</p>
                                <p class="text-xs text-[#70472F] tabular-nums">{{ $pur->purchase_date?->translatedFormat('d M Y') }} &middot; {{ strtoupper(str_replace('_', ' ', (string) $pur->payment_method)) }}</p>
                            </div>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold {{ $purClass }}">{{ $purLabel }}</span>
                        </div>
                        <div class="text-xs text-[#402719]">
                            <p class="font-bold">{{ $pur->supplier?->name ?? 'Pasar / Supplier Umum' }}</p>
                            <p class="mt-0.5 text-[#70472F] leading-relaxed">
                                {{ $pur->items->map(fn ($i) => ($i->ingredient?->name ?? 'Bahan') . ' ' . number_format((float) $i->quantity, 2, ',', '.') . ' ' . ($i->ingredient?->unit?->symbol ?? ''))->implode(', ') }}
                            </p>
                            @if($pur->notes)
                                <p class="mt-1 text-[11px] italic text-[#70472F]">Catatan: {{ $pur->notes }}</p>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#F0E5D9] pt-2.5">
                            <p class="text-sm font-extrabold tabular-nums text-[#402719]">Rp{{ number_format((float) $pur->total_amount, 0, ',', '.') }}</p>
                            @if($pur->receipt_photo_path)
                                <a href="{{ \App\Services\MediaStorage::url($pur->receipt_photo_path) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn-neutral inline-flex min-h-10 items-center px-3 py-1.5 text-xs font-bold">
                                    Lihat Nota
                                </a>
                            @else
                                <span class="text-xs text-slate-400">Tanpa foto nota</span>
                            @endif
                        </div>
                    </article>
                @empty
                    <p class="py-6 text-center text-sm text-[#70472F]">Belum ada riwayat nota belanja yang tercatat.</p>
                @endforelse
            </div>

            <div class="mt-4 hidden overflow-x-auto md:block">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-[#FFF7EC] text-xs uppercase tracking-wide text-[#70472F]">
                        <tr>
                            <th class="px-4 py-3">No. Nota &amp; Tanggal</th>
                            <th class="px-4 py-3">Supplier &amp; Rincian Bahan</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3">Status Dapur</th>
                            <th class="px-4 py-3 text-right">Nota</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E5D9]">
                        @forelse(($recentPurchases ?? collect()) as $pur)
                            @php
                                [$purLabel, $purClass] = match ($pur->status) {
                                    'awaiting_receipt' => ['Menunggu Diterima Dapur', 'bg-amber-100 text-amber-900'],
                                    'received', 'completed' => ['Sudah Diterima Dapur', 'bg-emerald-100 text-emerald-900'],
                                    default => [ucfirst(str_replace('_', ' ', (string) $pur->status)), 'bg-slate-100 text-slate-800'],
                                };
                            @endphp
                            <tr class="hover:bg-[#FFFCF7]">
                                <td class="px-4 py-3.5 align-top">
                                    <p class="font-extrabold text-[#402719]">{{ $pur->purchase_number }}</p>
                                    <p class="text-xs text-[#70472F] tabular-nums">{{ $pur->purchase_date?->translatedFormat('d M Y') }} &middot; {{ strtoupper(str_replace('_', ' ', (string) $pur->payment_method)) }}</p>
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    <p class="text-xs font-bold text-[#402719]">{{ $pur->supplier?->name ?? 'Pasar / Supplier Umum' }}</p>
                                    <p class="mt-0.5 text-xs text-[#70472F]">
                                        {{ $pur->items->map(fn ($i) => ($i->ingredient?->name ?? 'Bahan') . ' ' . number_format((float) $i->quantity, 2, ',', '.') . ' ' . ($i->ingredient?->unit?->symbol ?? ''))->implode(', ') }}
                                    </p>
                                    @if($pur->notes)
                                        <p class="mt-0.5 text-[11px] italic text-[#70472F]">Catatan: {{ $pur->notes }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right align-top font-extrabold tabular-nums text-[#402719]">
                                    Rp{{ number_format((float) $pur->total_amount, 0, ',', '.') }}
                                </td>
                                <td class="px-4 py-3.5 align-top">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $purClass }}">{{ $purLabel }}</span>
                                    @if($pur->received_at)
                                        <p class="mt-1 text-[11px] text-[#70472F] tabular-nums">
                                            {{ $pur->receiver?->name ?? 'Dapur' }} &middot; {{ $pur->received_at->timezone('Asia/Jakarta')->translatedFormat('d M, H:i') }} WIB
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-right align-top">
                                    @if($pur->receipt_photo_path)
                                        <a href="{{ \App\Services\MediaStorage::url($pur->receipt_photo_path) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn-neutral inline-flex min-h-10 items-center gap-1.5 px-3 py-1.5 text-xs font-bold">
                                            <x-icon name="receipt" class="h-4 w-4" />
                                            <span>Lihat Foto Nota</span>
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-500">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-sm text-[#70472F]">
                                    Belum ada riwayat nota belanja yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
    </div>
</x-dashboard-layout>
