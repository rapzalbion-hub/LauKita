<x-dashboard-layout title="Rekap Kebutuhan Bahan" role="juru_masak" subtitle="Rencana bahan berdasarkan pesanan yang sudah terkonfirmasi.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('kitchen.dashboard', ['date' => $selectedDate]) }}" class="btn-neutral min-h-10 px-3 text-xs"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke Dapur</a>
            <a href="{{ route('kitchen.recipes') }}" class="btn-neutral min-h-10 px-3 text-xs"><x-icon name="utensils" class="h-4 w-4" /> Kelola Resep</a>
            <a href="{{ route('kitchen.ingredients', ['start_date' => $startDate, 'end_date' => $endDate, 'export' => 'pdf']) }}" class="btn-forest min-h-10 px-3 text-xs"><x-icon name="printer" class="h-4 w-4" /> Unduh PDF</a>
        </div>
    </x-slot:headerActions>

    @php
        $miniTumpeng = collect($recap['product_summary'])->filter(fn ($p) => ! $p['counts_toward_box_capacity'] && str_contains(strtolower($p['name']), 'mini'))->sum('quantity');
        $largeTumpeng = collect($recap['product_summary'])->filter(fn ($p) => ! $p['counts_toward_box_capacity'] && (str_contains(strtolower($p['name']), 'besar') || str_contains(strtolower($p['name']), 'large')))->sum('quantity');
        $shortageCount = collect($recap['ingredients'])->filter(fn ($i) => $i['shortage_quantity'] > 0)->count();
        $formatQty = fn ($qty, $decimal = true) => $decimal ? number_format((float) $qty, 2, ',', '.') : number_format((float) $qty, 0, ',', '.');
        $dateId = fn ($date) => \Carbon\Carbon::parse($date, 'Asia/Jakarta')->translatedFormat('d F Y');
    @endphp

    <div class="space-y-5">
        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-4 border-b border-[#F0E5D9] pb-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="min-w-0">
                    <p class="text-[11px] font-bold uppercase tracking-[.14em] text-[#8A5032]">Periode produksi</p>
                    <h2 class="mt-1 text-lg font-bold leading-snug text-[#402719] sm:text-xl">{{ $periodLabel }}</h2>
                    <p class="mt-0.5 text-xs text-[#70472F] sm:text-sm">{{ $recap['total_orders'] }} pesanan terkonfirmasi dalam periode ini</p>
                </div>

                <div class="inline-flex w-full shrink-0 items-center gap-1 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] p-1 sm:w-auto" role="group" aria-label="Pilih periode cepat">
                    @foreach([7 => '7 Hari Kedepan', 14 => '14 hari', 30 => '30 hari'] as $days => $label)
                        <a href="{{ route('kitchen.ingredients', ['period' => $days]) }}"
                           class="inline-flex min-h-10 flex-1 items-center justify-center whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold transition-colors sm:flex-none {{ $selectedPeriod === $days && $startDate === $todayDate && $isRangeMode ? 'bg-[#8A5032] text-white shadow-sm' : 'text-[#70472F] hover:bg-white' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            </div>

            <form method="GET" action="{{ route('kitchen.ingredients') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
                <div class="sm:col-span-5 lg:col-span-4">
                    <label for="ing-start-date" class="mb-1.5 block text-xs font-semibold text-[#402719]">Tanggal mulai</label>
                    <input id="ing-start-date" type="date" name="start_date" value="{{ $startDate }}" required class="input-catering min-h-11 w-full tabular-nums">
                </div>
                <div class="sm:col-span-5 lg:col-span-4">
                    <label for="ing-end-date" class="mb-1.5 block text-xs font-semibold text-[#402719]">Tanggal akhir</label>
                    <input id="ing-end-date" type="date" name="end_date" value="{{ $endDate }}" required min="{{ $startDate }}" class="input-catering min-h-11 w-full tabular-nums">
                </div>
                <div class="sm:col-span-2 lg:col-span-2">
                    <button type="submit" class="btn-forest min-h-11 w-full justify-center px-4">Tampilkan</button>
                </div>
            </form>
        </section>

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5" aria-label="Ringkasan produksi">
            @foreach([
                ['label' => 'Kotak diproduksi', 'value' => number_format($recap['total_boxes'], 0, ',', '.'), 'unit' => 'kotak', 'icon' => 'package'],
                ['label' => 'Tumpeng mini', 'value' => number_format($miniTumpeng, 0, ',', '.'), 'unit' => 'pesanan', 'icon' => 'cake'],
                ['label' => 'Tumpeng besar', 'value' => number_format($largeTumpeng, 0, ',', '.'), 'unit' => 'pesanan', 'icon' => 'cake'],
                ['label' => 'Jenis bahan', 'value' => number_format(count($recap['ingredients']), 0, ',', '.'), 'unit' => 'bahan', 'icon' => 'boxes'],
                ['label' => 'Stok kurang', 'value' => number_format($shortageCount, 0, ',', '.'), 'unit' => 'jenis bahan', 'icon' => 'triangle-alert'],
            ] as $stat)
                <article class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                    <div class="flex items-center justify-between gap-3"><p class="text-sm font-medium text-[#8B8178]">{{ $stat['label'] }}</p><span class="rounded-xl bg-[#FFF0E3] p-2 text-[#D35400]"><x-icon name="{{ $stat['icon'] }}" class="h-5 w-5" /></span></div>
                    <p class="mt-3 text-2xl font-bold tabular-nums text-[#402719]">{{ $stat['value'] }}</p><p class="text-xs text-[#8B8178]">{{ $stat['unit'] }}</p>
                </article>
            @endforeach
        </section>

        @if($pendingPurchases->isNotEmpty())
            <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 sm:p-5">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between"><div><h2 class="font-bold text-[#402719]">Menunggu konfirmasi penerimaan</h2><p class="text-sm text-[#8B8178]">Stok belum berubah sampai bahan diterima dan dikonfirmasi.</p></div></div>
                <div class="mt-3 space-y-2">
                    @foreach($pendingPurchases as $purchase)
                        <div class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-white p-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-semibold text-[#402719]">{{ $purchase->purchase_number }} <span class="text-sm font-normal text-[#8B8178]">&middot; {{ $purchase->buyer?->name }}</span></p>
                                <p class="text-xs text-[#8B8178]">{{ $purchase->items->map(fn ($item) => $item->ingredient?->name . ' ' . $formatQty($item->quantity) . ' ' . ($item->unit?->symbol ?? $item->ingredient?->unit?->symbol ?? ''))->join(', ') }}</p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if($purchase->receipt_photo_path)
                                    <a href="{{ \App\Services\MediaStorage::url($purchase->receipt_photo_path) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-neutral min-h-11 px-3 py-2 text-xs font-semibold">
                                        <x-icon name="receipt" class="h-4 w-4" />
                                        <span>Lihat Foto Nota</span>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('kitchen.purchases.receive', $purchase) }}" onsubmit="return confirm('Konfirmasi bahwa seluruh bahan pada nota ini sudah diterima?')">
                                    @csrf
                                    <button type="submit" class="btn-forest min-h-11 px-3 py-2 text-xs">Konfirmasi diterima</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($recap['total_orders'] === 0)
            <section class="rounded-2xl border border-dashed border-[#D8C4AE] bg-white px-5 py-12 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-[#FFF0E3] text-[#D35400]"><x-icon name="calendar-search" class="h-7 w-7" /></div>
                <h2 class="mt-4 text-lg font-bold text-[#402719]">Belum ada pesanan terkonfirmasi</h2>
                <p class="mx-auto mt-1 max-w-md text-sm text-[#8B8178]">Belum ada kebutuhan produksi untuk periode {{ $dateId($startDate) }}{{ $startDate !== $endDate ? ' sampai ' . $dateId($endDate) : '' }}. Pesanan yang dibatalkan tidak dihitung.</p>
            </section>
        @else
            @if(empty($recap['ingredients']))
                <section class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-[#70472F]">Pesanan terkonfirmasi ada, tetapi belum ada rincian resep bahan untuk periode ini. Periksa resep produk di <a class="font-semibold underline" href="{{ route('kitchen.recipes') }}">Kelola Resep</a>.</section>
            @endif
            <section class="overflow-hidden rounded-2xl border border-[#EADCCB] bg-white shadow-sm">
                <div class="flex flex-col gap-1 border-b border-[#EADCCB] px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5"><div><h2 class="font-bold text-[#402719]">Kebutuhan bahan</h2><p class="text-sm text-[#8B8178]">Jumlah dihitung dari resep tersimpan dan kuantitas pesanan.</p></div><span class="text-xs text-[#8B8178]">{{ count($recap['ingredients']) }} jenis bahan</span></div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[850px] text-sm">
                        <thead class="bg-[#FFF7EC] text-xs uppercase tracking-wide text-[#70472F]"><tr><th class="px-4 py-3 text-left">Nama bahan</th><th class="px-4 py-3 text-right">Kebutuhan</th><th class="px-4 py-3 text-right">Stok gudang</th><th class="px-4 py-3 text-right">Kekurangan</th><th class="px-4 py-3 text-center">Status</th><th class="px-4 py-3 text-left">Tindakan</th></tr></thead>
                        <tbody class="divide-y divide-[#F0E5D9]">
                            @foreach($recap['ingredients'] as $index => $ing)
                                @php
                                    $state = !empty($ing['is_checked']) && $ing['shortage_quantity'] <= 0
                                        ? 'siap_produksi'
                                        : ($ing['shopping_status'] ?? ($ing['shortage_quantity'] > 0 ? 'perlu_dibeli' : 'tersedia'));
                                    [$stateLabel, $stateClass] = match($state) {
                                        'menunggu_penerimaan' => ['Menunggu Pembelian', 'bg-amber-100 text-amber-900'],
                                        'sudah_dibeli' => ['Sudah Dibeli', 'bg-blue-100 text-blue-900'],
                                        'siap_produksi' => ['Siap Produksi', 'bg-green-100 text-green-900'],
                                        'ditugaskan_belanja' => ['Ditugaskan Belanja', 'bg-orange-100 text-orange-900'],
                                        'belum_tersedia' => ['Belum Tersedia', 'bg-slate-100 text-slate-700'],
                                        default => $ing['shortage_quantity'] > 0 ? ['Kurang', 'bg-red-100 text-red-900'] : ['Cukup', 'bg-green-100 text-green-900'],
                                    };
                                @endphp
                                <tr class="align-top {{ $ing['shortage_quantity'] > 0 ? 'bg-red-50/40' : '' }}">
                                    <td class="px-4 py-4"><p class="font-semibold text-[#402719]">{{ $ing['name'] }}</p>@if(!empty($ing['sku']))<p class="mt-0.5 text-xs text-[#8B8178]">{{ $ing['sku'] }}</p>@endif</td>
                                    <td class="px-4 py-4 text-right font-semibold tabular-nums text-[#402719]">{{ $formatQty($ing['required_quantity'], $ing['is_decimal']) }} {{ $ing['unit'] }}</td>
                                    <td class="px-4 py-4 text-right tabular-nums text-[#70472F]">{{ $formatQty($ing['available_stock'], $ing['is_decimal']) }} {{ $ing['unit'] }}</td>
                                    <td class="px-4 py-4 text-right font-semibold tabular-nums {{ $ing['shortage_quantity'] > 0 ? 'text-red-700' : 'text-[#8B8178]' }}">{{ $formatQty($ing['shortage_quantity'], $ing['is_decimal']) }} {{ $ing['unit'] }}</td>
                                    <td class="px-4 py-4 text-center"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $stateClass }}">{{ $stateLabel }}</span>@if($ing['shortage_quantity'] > 0 && !empty($ing['assigned_buyer_name']))<p class="mt-1 text-xs text-[#8B8178]">{{ $ing['assigned_buyer_name'] }}</p>@endif</td>
                                    <td class="px-4 py-4">
                                        <details class="group">
                                            <summary class="cursor-pointer list-none rounded-lg border border-[#EADCCB] px-3 py-2 text-center text-xs font-semibold text-[#8A5032] hover:bg-[#FFF7EC]">Lihat detail</summary>
                                            <div class="absolute z-10 mt-2 w-[min(32rem,calc(100vw-2rem))] rounded-xl border border-[#EADCCB] bg-white p-4 text-left shadow-xl" style="position:relative; width:min(32rem,calc(100vw - 2rem));">
                                                <h3 class="font-bold text-[#402719]">Pemakaian {{ $ing['name'] }}</h3>
                                                <p class="mt-1 text-xs text-[#8B8178]">Dasar hitung: resep aktif dari database · periode {{ $periodLabel }}</p>
                                                <div class="mt-3 space-y-2">
                                                    @forelse($ing['recipe_breakdown'] ?? [] as $use)
                                                        <div class="flex items-start justify-between gap-3 border-b border-[#F0E5D9] pb-2 text-xs"><div><p class="font-semibold text-[#402719]">{{ $use['product_name'] }}</p><p class="text-[#8B8178]">{{ $use['quantity'] }} {{ $use['product_unit'] }} pada {{ $use['orders_count'] }} baris pesanan × {{ $formatQty($use['recipe_per_unit']) }} {{ $use['recipe_unit'] }}</p></div><p class="whitespace-nowrap font-semibold text-[#402719]">{{ $formatQty($use['required_quantity']) }} {{ $ing['unit'] }}</p></div>
                                                    @empty
                                                        <p class="text-xs text-[#8B8178]">Tidak ada rincian resep untuk bahan ini.</p>
                                                    @endforelse
                                                </div>
                                            </div>
                                        </details>
                                        @if($ing['shortage_quantity'] > 0 && !empty($ing['checklist_id']))
                                            @if(in_array($state, ['ditugaskan_belanja', 'menunggu_penerimaan', 'sudah_dibeli'], true))
                                                <p class="mt-2 text-xs text-[#8B8178]">{{ $state === 'menunggu_penerimaan' ? 'Nota diunggah; tunggu penerimaan.' : ($state === 'sudah_dibeli' ? 'Pembelian diterima.' : 'Tugas belanja telah diberikan.') }}</p>
                                            @else
                                                <form method="POST" action="{{ route('kitchen.checklists.approve', $ing['checklist_id']) }}" class="mt-2 flex min-w-44 flex-col gap-2">@csrf
                                                    <label for="buyer-{{ $ing['checklist_id'] }}" class="sr-only">Pilih petugas belanja untuk {{ $ing['name'] }}</label>
                                                    <select id="buyer-{{ $ing['checklist_id'] }}" name="assigned_buyer_id" class="input-catering min-h-11 w-full text-xs" required><option value="">Pilih petugas belanja</option>@foreach($procurementStaff as $staff)<option value="{{ $staff->id }}">{{ $staff->name }}</option>@endforeach</select>
                                                    <button type="submit" class="btn-forest min-h-11 px-2 text-xs" @disabled($procurementStaff->isEmpty())>Tugaskan Belanja</button>
                                                </form>
                                            @endif
                                        @elseif($ing['shortage_quantity'] <= 0 && !empty($ing['checklist_id']))
                                            <form method="POST"
                                                  action="{{ route('kitchen.checklists.toggle', $ing['checklist_id']) }}"
                                                  x-data="{
                                                      checked: {{ !empty($ing['is_checked']) ? 'true' : 'false' }},
                                                      busy: false,
                                                      async toggle() {
                                                          if (this.busy) return;
                                                          const prev = this.checked;
                                                          this.busy = true;
                                                          this.checked = !prev;
                                                          try {
                                                              const res = await window.postChecklistJson('{{ route('kitchen.checklists.toggle', $ing['checklist_id']) }}');
                                                              this.checked = !!res.is_checked;
                                                              window.showDashboardToast(res.message || 'Checklist persiapan bahan diperbarui.');
                                                          } catch (err) {
                                                              this.checked = prev;
                                                              window.showDashboardToast(err.message || 'Gagal memperbarui checklist bahan.', 'error');
                                                          } finally {
                                                              this.busy = false;
                                                          }
                                                      }
                                                  }"
                                                  @submit.prevent="toggle()"
                                                  class="mt-2">
                                                @csrf
                                                <button type="submit"
                                                        :disabled="busy"
                                                        :aria-pressed="checked.toString()"
                                                        class="inline-flex min-h-11 w-full items-center justify-center gap-1.5 rounded-lg border px-3 py-2 text-xs font-semibold transition-colors"
                                                        :class="checked ? 'border-emerald-400 bg-emerald-50 text-emerald-900' : 'border-[#EADCCB] bg-white text-[#402719] hover:bg-[#FFF7EC]'">
                                                    <x-icon name="check-circle" class="h-4 w-4 shrink-0" />
                                                    <span x-text="checked ? 'Siap Produksi' : 'Tandai Siap'">{{ !empty($ing['is_checked']) ? 'Siap Produksi' : 'Tandai Siap' }}</span>
                                                </button>
                                            </form>
                                        @elseif($ing['shortage_quantity'] > 0 && empty($ing['checklist_id']))
                                            <p class="mt-2 text-xs text-[#70472F]">
                                                Pilih tanggal spesifik di <strong>Rencana produksi harian</strong> di bawah untuk menugaskan belanja.
                                            </p>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            @if(!empty($recap['daily_breakdown']))
                <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
                    <div><h2 class="font-bold text-[#402719]">Rencana produksi harian</h2><p class="text-sm text-[#8B8178]">Pilih hari untuk melihat kebutuhan bahan pada tanggal tersebut.</p></div>
                    <div class="mt-4 flex gap-3 overflow-x-auto pb-2">
                        @foreach($recap['daily_breakdown'] as $day)
                            <details class="min-w-56 flex-1 rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-3 open:border-[#D35400] open:bg-[#FFF7EC]">
                                <summary class="cursor-pointer list-none"><p class="font-semibold text-[#402719]">{{ $dateId($day['date']) }}</p><p class="mt-1 text-xs text-[#8B8178]">{{ $day['orders_count'] }} pesanan · {{ number_format($day['total_boxes'], 0, ',', '.') }} kotak · {{ number_format($day['total_tumpeng'], 0, ',', '.') }} tumpeng</p><span class="mt-2 inline-block text-xs font-semibold text-[#D35400]">{{ count($day['ingredients']) }} bahan diperlukan</span></summary>
                                <a class="mt-3 block border-t border-[#EADCCB] pt-2 text-xs font-semibold text-[#8A5032] underline" href="{{ route('kitchen.ingredients', ['date' => $day['date']]) }}">Buka rekap harian dan penugasan</a>
                                <div class="mt-3 space-y-1 border-t border-[#EADCCB] pt-2">@forelse($day['ingredients'] as $dailyIng)<div class="flex justify-between gap-2 text-xs"><span class="text-[#70472F]">{{ $dailyIng['name'] }}</span><span class="whitespace-nowrap font-semibold text-[#402719]">{{ $formatQty($dailyIng['required_quantity']) }} {{ $dailyIng['unit'] }}</span></div>@empty<p class="text-xs text-[#8B8178]">Tidak ada kebutuhan bahan hari ini.</p>@endforelse</div>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-dashboard-layout>
