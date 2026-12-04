<x-dashboard-layout title="Produksi & Rekap Kebutuhan Bahan" subtitle="Perhitungan kebutuhan bahan otomatis dari resep produk untuk tanggal produksi terpilih.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('owner.production.index', ['date' => $date, 'export' => 'pdf']) }}" class="btn-forest text-xs py-2 px-3.5">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak / Export PDF</span>
            </a>
            <a href="{{ route('owner.production.index', ['date' => $date, 'export' => 'csv']) }}" class="btn-forest-outline text-xs py-2 px-3.5">
                <x-icon name="download" class="h-4 w-4" />
                <span>Export Excel / CSV</span>
            </a>
        </div>
    </x-slot:headerActions>

    <!-- Pemilih Tanggal Produksi -->
    <div class="card-surface p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="GET" action="{{ route('owner.production.index') }}" class="flex flex-wrap items-center gap-3">
            <label for="prod-date" class="text-sm font-extrabold text-slate-900">Tanggal Produksi:</label>
            <input type="date" id="prod-date" name="date" value="{{ $date }}" class="input-catering py-1.5 w-44 font-bold">
            <label class="inline-flex items-center gap-2 text-xs font-bold text-slate-700">
                <input type="checkbox" name="confirmed_only" value="1" @checked($onlyConfirmed) class="rounded border-slate-300 text-forest-700">
                <span>Hanya pesanan sudah dikonfirmasi/DP terverifikasi</span>
            </label>
            <button type="submit" class="btn-forest py-2 px-4 text-xs">Hitung Kebutuhan</button>
        </form>

        <div class="flex items-center gap-4 text-sm font-extrabold">
            <span class="rounded-lg bg-emerald-50 border border-emerald-200 px-3 py-1.5 text-forest-900 tabular-nums">
                Total Produksi: {{ $recap['total_boxes'] }} Kotak
            </span>
            <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-slate-900 tabular-nums">
                {{ $recap['total_orders'] }} Order
            </span>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Kiri: Jumlah Paket & Progress Checklist Dapur -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Rekap Jumlah Produk ({{ \Carbon\Carbon::parse($date)->translatedFormat('d M Y') }})</h2>
                <div class="mt-3 divide-y divide-slate-200">
                    @forelse($recap['product_summary'] as $pRow)
                        <div class="flex items-center justify-between py-2.5 text-sm">
                            <span class="font-bold text-slate-900">{{ $pRow['name'] }}</span>
                            <span class="font-extrabold text-forest-800 tabular-nums">{{ $pRow['quantity'] }} {{ $pRow['unit'] }}</span>
                        </div>
                    @empty
                        <p class="py-4 text-xs text-slate-600">Tidak ada pesanan aktif untuk tanggal ini.</p>
                    @endforelse
                </div>
            </div>

            <!-- Checklist 6 Tahap Progress Produksi Real-Time -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Progress Produksi Dapur</h2>
                <p class="text-xs text-slate-600">Sinkron secara real-time dengan Dashboard Juru Masak</p>

                <div class="mt-4 space-y-2.5">
                    @foreach($schedule->tasks as $task)
                        <form method="POST"
                              action="{{ route('owner.production.tasks.toggle', $task->id) }}"
                              x-data="{
                                  completed: {{ $task->is_completed ? 'true' : 'false' }},
                                  completedAt: @js($task->completed_at?->timezone('Asia/Jakarta')->format('H:i')),
                                  completedBy: @js($task->completedByUser?->name),
                                  busy: false,
                                  async toggle() {
                                      if (this.busy) return;
                                      const prev = this.completed;
                                      const prevAt = this.completedAt;
                                      const prevBy = this.completedBy;
                                      this.busy = true;
                                      this.completed = !prev;
                                      try {
                                          const res = await window.postChecklistJson('{{ route('owner.production.tasks.toggle', $task->id) }}');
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
                            @csrf
                            <div class="flex items-center gap-3">
                                <span class="flex h-6 w-6 items-center justify-center rounded-full transition-colors"
                                      :class="completed ? 'bg-forest-700 text-white' : 'border-2 border-slate-300'">
                                    <span x-show="completed">
                                        <x-icon name="check-circle" class="h-4 w-4" />
                                    </span>
                                </span>
                                <div>
                                    <span class="text-sm font-bold text-slate-900">{{ $task->stage_name }}</span>
                                    <span x-show="completed && completedAt" class="block text-[11px] text-emerald-800">
                                        Selesai <span x-text="completedAt"></span> <span x-show="completedBy">oleh <span x-text="completedBy"></span></span>
                                    </span>
                                </div>
                            </div>
                            <button type="submit" :disabled="busy" :aria-pressed="completed.toString()" class="btn-neutral px-3 py-1 text-xs">
                                <span x-text="completed ? 'Batalkan' : 'Tandai Selesai'">{{ $task->is_completed ? 'Batalkan' : 'Tandai Selesai' }}</span>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Tabel Rekap Bahan Otomatis sesuai Prototype Rekap Bahan -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Perhitungan Otomatis dari Resep</span>
                        <h2 class="text-xl font-extrabold text-slate-900">Total Produksi: {{ $recap['total_boxes'] }} Kotak</h2>
                    </div>
                    <span class="text-xs font-semibold text-slate-600">{{ \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y') }}</span>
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
                            @forelse($recap['ingredients'] as $ing)
                                <tr class="hover:bg-cream-50/70">
                                    <td class="px-3 py-3">
                                        <span class="font-extrabold text-slate-900">{{ $ing['name'] }}</span>
                                        @if($ing['assigned_buyer_name'])
                                            <span class="block text-[11px] font-semibold text-forest-800">Belanja: {{ $ing['assigned_buyer_name'] }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        {{ $ing['is_decimal'] ? number_format($ing['required_quantity'], 2, ',', '.') : number_format($ing['required_quantity'], 0, ',', '.') }} {{ $ing['unit'] }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-semibold text-slate-700 tabular-nums">
                                        {{ $ing['is_decimal'] ? number_format($ing['available_stock'], 2, ',', '.') : number_format($ing['available_stock'], 0, ',', '.') }} {{ $ing['unit'] }}
                                    </td>
                                    <td class="px-3 py-3 text-right font-extrabold tabular-nums {{ $ing['shortage_quantity'] > 0 ? 'text-red-700' : 'text-emerald-800' }}">
                                        {{ $ing['shortage_quantity'] > 0 ? ($ing['is_decimal'] ? number_format($ing['shortage_quantity'], 2, ',', '.') : number_format($ing['shortage_quantity'], 0, ',', '.')) . ' ' . $ing['unit'] : '0' }}
                                    </td>
                                    <td class="px-3 py-3 text-center">
                                        <x-status-badge :status="$ing['status']" :label="$ing['status_label']" />
                                    </td>
                                    <td class="px-3 py-3 text-right">
                                        <form method="POST"
                                              action="{{ route('owner.production.checklists.toggle', $ing['checklist_id']) }}"
                                              x-data="{
                                                  checked: {{ $ing['is_checked'] ? 'true' : 'false' }},
                                                  busy: false,
                                                  async toggle() {
                                                      if (this.busy) return;
                                                      const prev = this.checked;
                                                      this.busy = true;
                                                      this.checked = !prev;
                                                      try {
                                                          const res = await window.postChecklistJson('{{ route('owner.production.checklists.toggle', $ing['checklist_id']) }}');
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
                                            @csrf
                                            <button type="submit"
                                                    :disabled="busy"
                                                    :aria-pressed="checked.toString()"
                                                    class="inline-flex items-center rounded-lg border px-2.5 py-1 text-xs font-bold min-h-[36px] transition-colors"
                                                    :class="checked ? 'border-emerald-300 bg-emerald-100 text-emerald-950' : 'border-slate-300 bg-white text-slate-700'">
                                                <span x-text="checked ? 'Siap' : 'Tandai'">{{ $ing['is_checked'] ? 'Siap' : 'Tandai' }}</span>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-600">
                                        Belum ada kebutuhan bahan untuk tanggal produksi ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Form Penugasan Belanja Kekurangan Bahan kepada Karyawan -->
                <form method="POST" action="{{ route('owner.production.assign-shopping') }}" class="mt-6 border-t border-slate-200 pt-5">
                    @csrf
                    <input type="hidden" name="production_date" value="{{ $date }}">
                    <h3 class="text-sm font-extrabold text-slate-900">Tugaskan Belanja Bahan kepada Karyawan</h3>
                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-12 gap-3">
                        <div class="sm:col-span-5">
                            <label for="buyer-emp" class="sr-only">Pilih Karyawan</label>
                            <select id="buyer-emp" name="employee_id" class="input-catering">
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->job_title }})</option>
                                @endforeach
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
</x-dashboard-layout>
