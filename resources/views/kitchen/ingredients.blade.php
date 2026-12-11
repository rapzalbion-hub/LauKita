<x-dashboard-layout title="Rekap Kebutuhan Bahan Dapur" role="juru_masak" subtitle="Takaran total bahan yang harus disiapkan oleh juru masak berdasarkan pesanan.">
    <x-slot:headerActions>
        <div class="flex items-center gap-2">
            <a href="{{ route('kitchen.dashboard', ['date' => $date]) }}" class="btn-neutral text-xs py-2 px-3">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Kembali ke Dapur</span>
            </a>
            <a href="{{ route('kitchen.ingredients', ['date' => $date, 'export' => 'pdf']) }}" class="btn-forest text-xs py-2 px-3.5">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak Laporan</span>
            </a>
        </div>
    </x-slot:headerActions>

    <!-- Card Rekap Bahan sesuai Prototype Rekap Bahan -->
    <div class="mx-auto max-w-3xl card-surface p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-slate-600">Total Produksi ({{ $periodLabel }})</span>
                <h2 class="text-2xl font-extrabold text-slate-900 tabular-nums">{{ $recap['total_boxes'] }} Kotak</h2>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <form method="GET" action="{{ route('kitchen.ingredients') }}" class="flex items-center gap-2">
                    <label for="recap-date" class="sr-only">Tanggal</label>
                    <input type="date" id="recap-date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()" class="input-catering w-auto py-1.5 text-xs font-bold">
                    <button type="submit" class="btn-forest-outline py-1.5 px-3 text-xs">Tampilkan</button>
                </form>
                <a href="{{ route('kitchen.ingredients', ['date' => '7days']) }}"
                   class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] {{ $isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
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
                    @forelse($recap['ingredients'] as $ing)
                        <tr>
                            <td class="px-4 py-3.5 font-extrabold text-slate-900">{{ $ing['name'] }}</td>
                            <td class="px-4 py-3.5 text-right font-extrabold text-slate-900 tabular-nums">
                                {{ $ing['is_decimal'] ? number_format($ing['required_quantity'], 2, ',', '.') : number_format($ing['required_quantity'], 0, ',', '.') }} {{ $ing['unit'] }}
                            </td>
                            <td class="px-4 py-3.5 text-right text-slate-600 tabular-nums">
                                {{ $ing['is_decimal'] ? number_format($ing['available_stock'], 2, ',', '.') : number_format($ing['available_stock'], 0, ',', '.') }} {{ $ing['unit'] }}
                                @if($ing['shortage_quantity'] > 0)
                                    <span class="block text-xs font-bold text-red-700">Kurang: {{ $ing['shortage_quantity'] }} {{ $ing['unit'] }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                @if(! empty($ing['checklist_id']))
                                    <form method="POST"
                                          action="{{ route('kitchen.checklists.toggle', $ing['checklist_id']) }}"
                                          x-data="{
                                              checked: {{ $ing['is_checked'] ? 'true' : 'false' }},
                                              shortage: {{ (float) $ing['shortage_quantity'] }},
                                              busy: false,
                                              async toggle() {
                                                  if (this.busy) return;
                                                  const prev = this.checked;
                                                  this.busy = true;
                                                  this.checked = !prev;
                                                  try {
                                                      const res = await window.postChecklistJson('{{ route('kitchen.checklists.toggle', $ing['checklist_id']) }}');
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
                                        @csrf
                                        <button type="submit"
                                                :disabled="busy"
                                                :aria-pressed="checked.toString()"
                                                class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold min-h-[38px] transition-colors"
                                                :class="(checked || shortage <= 0) ? 'bg-emerald-100 text-emerald-950 border border-emerald-300' : 'bg-red-100 text-red-900 border border-red-300'">
                                            <span x-show="checked || shortage <= 0" class="inline-flex items-center gap-1.5">
                                                <x-icon name="check-circle" class="h-4 w-4 text-forest-700" />
                                                <span x-text="checked ? 'Sudah Disiapkan' : 'Stok Tersedia'">{{ $ing['is_checked'] ? 'Sudah Disiapkan' : 'Stok Tersedia' }}</span>
                                            </span>
                                            <span x-show="!checked && shortage > 0">Perlu Dibeli</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-bold {{ $ing['shortage_quantity'] <= 0 ? 'bg-emerald-100 text-emerald-950 border border-emerald-300' : 'bg-red-100 text-red-900 border border-red-300' }}">
                                        {{ $ing['shortage_quantity'] <= 0 ? 'Stok Tersedia' : 'Perlu Dibeli' }}
                                    </span>
                                @endif
                                @if(($ing['shortage_quantity'] ?? 0) > 0 && !empty($ing['checklist_id']))
                                    <div class="mt-2 text-xs text-slate-600">
                                        @if(($ing['approval_status'] ?? 'pending') === 'approved')
                                            Disetujui · {{ $ing['assigned_buyer_name'] ?? 'Pembeli ditugaskan' }}
                                        @else
                                            <form method="POST" action="{{ route('kitchen.checklists.approve', $ing['checklist_id']) }}" class="mt-2 flex flex-col gap-2">
                                                @csrf
                                                <select name="assigned_buyer_id" class="input-catering w-full text-xs" required>
                                                    <option value="">Pilih Karyawan Pengadaan</option>
                                                    @foreach($procurementStaff as $staff)<option value="{{ $staff->id }}">{{ $staff->name }}</option>@endforeach
                                                </select>
                                                <button class="btn-forest px-2 py-1.5 text-xs" @disabled($procurementStaff->isEmpty())>Setujui & Tugaskan</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-slate-600">
                                Tidak ada kebutuhan bahan untuk {{ $periodLabel }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <a href="{{ route('kitchen.ingredients', ['date' => $date, 'export' => 'pdf']) }}" class="btn-forest w-full">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak Laporan Rekap Bahan</span>
            </a>
        </div>
    </div>
</x-dashboard-layout>
