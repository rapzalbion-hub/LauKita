<x-dashboard-layout title="Dashboard Dapur" role="juru_masak" subtitle="Jadwal produksi, rekap paket, dan checklist persiapan memasak ({{ $periodTitle }}: {{ $periodLabel }}).">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('kitchen.dashboard') }}" class="flex items-center gap-2">
                <label for="kitchen-date" class="sr-only">Tanggal Produksi</label>
                <input type="date"
                       id="kitchen-date"
                       name="date"
                       value="{{ $selectedDate }}"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">Pilih Tanggal</button>
            </form>

            <a href="{{ route('kitchen.dashboard', ['date' => '7days']) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                7 Hari Kedepan
            </a>

            <a href="{{ route('kitchen.dashboard', ['date' => $todayDate]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ ! $isRangeMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Hari Ini
            </a>
        </div>
    </x-slot:headerActions>

    <div x-data="{ scheduleStatusLabel: @js(strtoupper(str_replace('_', ' ', $schedule->status))) }"
         x-init="$nextTick(() => { if (new URLSearchParams(window.location.search).get('focus') === 'checklist-dapur') scrollToDashboardSection('checklist-dapur') })">
    @if(($pendingReceiptCount ?? 0) > 0 || ! empty($qcReworkNotesByOrder))
        <div class="mb-4 space-y-3">
            @if(($pendingReceiptCount ?? 0) > 0)
                <div class="flex flex-col gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between" role="status">
                    <div class="flex items-start gap-2.5">
                        <x-icon name="box" class="mt-0.5 h-5 w-5 shrink-0 text-amber-800" />
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-amber-950">{{ $pendingReceiptCount }} pembelian bahan menunggu konfirmasi penerimaan</p>
                            <p class="text-xs text-amber-900">Periksa nota belanja dan konfirmasi penerimaan di Rekap Bahan agar stok gudang diperbarui.</p>
                        </div>
                    </div>
                    <a href="{{ route('kitchen.ingredients', ['date' => $date]) }}" class="btn-forest min-h-11 shrink-0 justify-center px-3.5 py-2 text-xs">
                        Konfirmasi Penerimaan
                    </a>
                </div>
            @endif

            @if(! empty($qcReworkNotesByOrder))
                <div class="flex items-start gap-2.5 rounded-2xl border border-red-300 bg-red-50 p-4" role="alert">
                    <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0 text-red-700" />
                    <div class="min-w-0">
                        <p class="text-sm font-extrabold text-red-950">{{ count($qcReworkNotesByOrder) }} pesanan dikembalikan dari QC untuk perbaikan</p>
                        <p class="text-xs text-red-900">Periksa catatan perbaikan QC pada daftar pesanan di bawah, lalu lanjutkan ke tahap Packing setelah selesai diperbaiki.</p>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- 3 Kartu Utama Produksi Dapur -->
    <div id="rekap-produksi" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="card-surface border-emerald-300 bg-emerald-50/70 p-5">
            <span class="block text-xs font-bold text-emerald-950">Total Produksi ({{ $periodTitle }})</span>
            <span class="mt-1 block text-3xl font-extrabold text-forest-900 tabular-nums">
                {{ $recap['total_boxes'] }} Kotak
            </span>
            <span class="mt-1 block text-xs font-semibold text-forest-800">
                {{ $periodLabel }} @if($recap['total_tumpeng'] > 0) | + {{ $recap['total_tumpeng'] }} Tumpeng @endif
            </span>
        </div>

        <div class="card-surface p-5">
            <span class="block text-xs font-bold text-slate-600">Pesanan Diproduksi ({{ $periodTitle }})</span>
            <span class="mt-1 block text-3xl font-extrabold text-forest-800 tabular-nums">
                {{ $recap['total_orders'] }} Order
            </span>
            <span class="mt-1 block text-xs text-slate-600">Status dapur ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M') }}): <strong x-text="scheduleStatusLabel">{{ strtoupper(str_replace('_', ' ', $schedule->status)) }}</strong></span>
        </div>

        <div class="card-surface p-5 flex flex-col justify-between">
            <span class="block text-xs font-bold text-slate-600">Kebutuhan Bahan Baku ({{ $periodTitle }})</span>
            <p class="mt-1 text-sm font-bold text-slate-900">
                {{ count($recap['ingredients']) }} jenis bahan terhitung otomatis dari resep
            </p>
            <div class="mt-3">
                <a href="{{ route('kitchen.ingredients', ['date' => $date]) }}" class="btn-forest w-full text-xs py-2">
                    <span>Lihat Rekap Bahan</span>
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </div>

    <!-- Strip Jadwal Produksi 7 Hari Kedepan (Klik Tanggal untuk Checklist Harian) -->
    @if(! empty($dailyBreakdown))
        <section aria-label="Jadwal Produksi 7 Hari Kedepan" class="mt-4 card-surface p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                    Jadwal Produksi 7 Hari Kedepan (Klik Tanggal untuk Fokus Harian)
                </h2>
                <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong>{{ $periodLabel }}</strong></span>
            </div>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-8">
                @foreach($dailyBreakdown as $dayRow)
                    @php
                        $isDayActive = ! $isRangeMode && $selectedDate === $dayRow['date'];
                    @endphp
                    <a href="{{ route('kitchen.dashboard', ['date' => $dayRow['date']]) }}"
                       class="rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] {{ $isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['orders_count'] > 0 ? 'border-emerald-300 bg-emerald-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400') }}">
                        <span class="block text-[11px] font-bold {{ $isDayActive ? 'text-emerald-100' : 'text-slate-600' }}">{{ $dayRow['label'] }}</span>
                        <span class="mt-0.5 block text-sm font-extrabold tabular-nums">{{ $dayRow['total_boxes'] }} Box</span>
                        <span class="block text-[11px] font-semibold {{ $isDayActive ? 'text-emerald-100' : 'text-forest-800' }}">{{ $dayRow['orders_count'] }} order</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Jumlah Paket & Progress Produksi sesuai Prototype Dashboard Dapur -->
    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Jumlah Paket -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Jumlah Paket ({{ $periodTitle }})</h2>
                <div class="mt-4 space-y-3">
                    @forelse($recap['product_summary'] as $idx => $pRow)
                        @php
                            $dotColor = match($idx % 3) {
                                0 => 'bg-orange-500',
                                1 => 'bg-amber-400',
                                default => 'bg-slate-400',
                            };
                        @endphp
                        <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-cream-50 px-4 py-3">
                            <div class="flex items-center gap-3">
                                <span class="h-3 w-3 rounded-full {{ $dotColor }}"></span>
                                <span class="text-sm font-extrabold text-slate-900">{{ $pRow['name'] }}</span>
                            </div>
                            <span class="text-base font-extrabold text-slate-900 tabular-nums">{{ $pRow['quantity'] }} {{ $pRow['unit'] }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada paket yang dijadwalkan untuk {{ $periodTitle }}.</p>
                    @endforelse
                </div>

                <div class="mt-5">
                    <a href="{{ route('kitchen.ingredients', ['date' => $date]) }}" class="btn-forest w-full">
                        <span>Lihat Rekap Bahan</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <!-- Catatan Produksi Dapur -->
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catatan Produksi Dapur ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }})</h2>
                <form method="POST" action="{{ route('kitchen.notes.update') }}" class="mt-3 space-y-3">
                    @csrf
                    <input type="hidden" name="production_date" value="{{ $selectedDate }}">
                    <label for="kitchen_notes" class="sr-only">Catatan Dapur</label>
                    <textarea id="kitchen_notes" name="kitchen_notes" rows="3" placeholder="Catat kendala bahan, pembagian kompor, atau instruksi khusus packing..." class="input-catering">{{ $schedule->kitchen_notes }}</textarea>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Simpan Catatan Dapur</button>
                </form>
            </div>
        </div>

        <!-- Progress Produksi Checklist & Daftar Pesanan Dapur -->
        <div id="checklist-dapur" class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">
                    Progress Produksi ({{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d M Y') }})
                </h2>
                <p class="text-xs text-slate-600">
                    Klik tahapan untuk menandai proses selesai. @if($isRangeMode) Pilih tanggal spesifik di atas untuk mengubah checklist hari lain. @endif
                </p>

                <div class="mt-4 space-y-3">
                    @foreach($schedule->tasks as $task)
                        <form method="POST"
                              action="{{ route('kitchen.tasks.toggle', $task->id) }}"
                              x-data="{
                                  completed: {{ $task->is_completed ? 'true' : 'false' }},
                                  completedAt: @js($task->completed_at?->timezone('Asia/Jakarta')->format('H:i')),
                                  busy: false,
                                  async toggle() {
                                      if (this.busy) return;
                                      const prev = this.completed;
                                      const prevAt = this.completedAt;
                                      this.busy = true;
                                      this.completed = !prev;
                                      try {
                                          const res = await window.postChecklistJson('{{ route('kitchen.tasks.toggle', $task->id) }}');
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
                            @csrf
                            <button type="submit"
                                    :disabled="busy"
                                    :aria-pressed="completed.toString()"
                                    class="w-full flex items-center justify-between rounded-xl border p-4 text-left transition-colors min-h-[52px]"
                                    :class="completed ? 'border-emerald-400 bg-emerald-50/80 text-emerald-950' : 'border-slate-200 bg-white hover:border-forest-700'">
                                <div class="flex items-center gap-3.5">
                                    <span class="flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                                          :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300 bg-white'">
                                        <span x-show="completed">
                                            <x-icon name="check-circle" class="h-4 w-4" />
                                        </span>
                                    </span>
                                    <div>
                                        <span class="block text-sm font-extrabold">{{ $task->stage_name }}</span>
                                        <span x-show="completed && completedAt" class="block text-xs text-emerald-800">
                                            Selesai pukul <span x-text="completedAt"></span> WIB
                                        </span>
                                    </div>
                                </div>
                                <span class="text-xs font-bold" :class="completed ? 'text-forest-800' : 'text-slate-600'">
                                    <span x-text="completed ? 'Selesai' : 'Tandai Selesai'">{{ $task->is_completed ? 'Selesai' : 'Tandai Selesai' }}</span> &rarr;
                                </span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <!-- Daftar Pelanggan & Update Status Produksi per Pesanan -->
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Daftar Pesanan ({{ $periodTitle }})</h2>
                <div class="mt-4 space-y-3">
                    @forelse($recap['orders'] as $ord)
                        @php
                            $reworkInfo = $qcReworkNotesByOrder[$ord->id] ?? null;
                            $canUpdateFromKitchen = in_array($ord->status, ['dp_diverifikasi', 'dalam_produksi', 'packing'], true);
                            $qcPassed = $ord->qualityCheck && $ord->qualityCheck->result === 'passed' && $ord->qualityCheck->checked_at;
                        @endphp
                        <div class="rounded-xl border {{ $reworkInfo ? 'border-red-300 bg-red-50/40' : 'border-slate-200' }} p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900">{{ $ord->order_number }}</span>
                                    <span class="text-xs font-bold text-slate-700">&bull; {{ $ord->customer_name }}</span>
                                    <x-status-badge :status="$ord->status" :label="$ord->status_label" />
                                </div>
                                <p class="mt-1 text-xs font-semibold text-forest-800">
                                    Tanggal: {{ $ord->delivery_date->translatedFormat('d M Y') }} | Jam Kirim: {{ $ord->delivery_time }} WIB |
                                    Menu: {{ $ord->items->map(fn($i) => "{$i->product_name} ({$i->quantity} {$i->unit})")->implode(', ') }}
                                </p>
                                @if($ord->notes)
                                    <p class="mt-1 text-xs text-amber-900 font-medium">Catatan: {{ $ord->notes }}</p>
                                @endif
                                @if($reworkInfo)
                                    <div class="mt-2 rounded-lg border border-red-300 bg-white px-3 py-2 text-xs text-red-950" role="alert">
                                        <p class="font-extrabold">Perlu Perbaikan QC @if($reworkInfo['created_at']) ({{ $reworkInfo['created_at'] }} WIB) @endif</p>
                                        <p class="mt-0.5 font-medium">{{ $reworkInfo['notes'] }}</p>
                                    </div>
                                @endif
                            </div>

                            @if($canUpdateFromKitchen)
                                <form method="POST" action="{{ route('kitchen.orders.status', $ord->id) }}" class="flex items-center gap-2 shrink-0">
                                    @csrf
                                    <label for="k-status-{{ $ord->id }}" class="sr-only">Status Produksi</label>
                                    <select id="k-status-{{ $ord->id }}" name="status" class="input-catering min-h-11 py-1.5 text-xs">
                                        <option value="dalam_produksi" @selected($ord->status === 'dalam_produksi')>Dalam Produksi</option>
                                        <option value="packing" @selected($ord->status === 'packing')>Packing (Siap Diperiksa QC)</option>
                                        @if($qcPassed)
                                            <option value="siap_dikirim" @selected($ord->status === 'siap_dikirim')>Siap Dikirim</option>
                                        @endif
                                    </select>
                                    <button type="submit" class="btn-forest min-h-11 px-3 py-1.5 text-xs">Update</button>
                                </form>
                            @else
                                <div class="shrink-0 rounded-lg border border-slate-200 bg-cream-50 px-3 py-2 text-xs font-semibold text-slate-700">
                                    @if($ord->status === 'dikonfirmasi')
                                        Menunggu verifikasi DP
                                    @elseif(in_array($ord->status, ['siap_dikirim', 'dalam_pengiriman', 'terkirim', 'selesai'], true))
                                        Tahap dapur selesai
                                    @else
                                        {{ $ord->status_label }}
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-6 text-center">
                            <p class="text-sm font-bold text-slate-800">Tidak ada pesanan yang perlu diproduksi untuk {{ $periodTitle }}.</p>
                            @if(! $isRangeMode)
                                <div class="mt-3">
                                    <a href="{{ route('kitchen.dashboard', ['date' => '7days']) }}" class="btn-forest-outline text-xs">
                                        Lihat 7 Hari Kedepan
                                    </a>
                                </div>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
    </div>
</x-dashboard-layout>
