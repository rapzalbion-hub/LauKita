<x-dashboard-layout title="Packing dan Quality Control" :role="auth()->user()?->isOwner() ? 'owner' : 'karyawan'" subtitle="Pemeriksaan pesanan sebelum diserahkan ke pengiriman.">
    <div class="mx-auto min-w-0 max-w-7xl space-y-6 p-4 sm:p-6 lg:p-8">
        <header class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <p class="text-sm font-bold uppercase tracking-[0.12em] text-forest-700">Packing &amp; Quality Control</p>
                <h1 class="mt-1 break-words text-2xl font-extrabold text-dark-brown sm:text-3xl">Packing &amp; Quality Control</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Cocokkan isi pesanan, pastikan kemasan layak, lalu catat hasil pemeriksaan sebelum kurir mengambil pesanan.</p>
            </div>
            <span class="inline-flex w-fit items-center rounded-full border border-forest-200 bg-cream-50 px-3 py-1.5 text-xs font-bold text-forest-800">{{ now()->timezone('Asia/Jakarta')->translatedFormat('l, d F Y') }}</span>
        </header>

        <section aria-label="Ringkasan pemeriksaan" class="grid min-w-0 grid-cols-2 gap-3 xl:grid-cols-4">
            <article class="min-w-0 rounded-2xl border border-forest-100 bg-white p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-slate-500">Perlu Diproses</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-dark-brown">{{ number_format($stats['total']) }}</p>
                <p class="mt-1 text-xs text-slate-600">Antrean QC dan perbaikan</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-amber-200 bg-amber-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-amber-800">Menunggu QC</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-amber-950">{{ number_format($stats['waiting']) }}</p>
                <p class="mt-1 text-xs text-amber-900">Belum ada hasil pemeriksaan</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-emerald-800">Lolos QC</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-emerald-950">{{ number_format($stats['passed']) }}</p>
                <p class="mt-1 text-xs text-emerald-900">Siap atau sudah diserahkan ke kurir</p>
            </article>
            <article class="min-w-0 rounded-2xl border border-red-200 bg-red-50 p-4 shadow-sm sm:p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-red-800">Perlu Perbaikan</p>
                <p class="mt-2 text-3xl font-extrabold tabular-nums text-red-950">{{ number_format($stats['rework']) }}</p>
                <p class="mt-1 text-xs text-red-900">Dikembalikan ke dapur dengan catatan</p>
            </article>
        </section>

        <form method="GET" action="{{ route('employee.quality-control.index') }}" class="flex min-w-0 flex-col gap-3 rounded-2xl border border-forest-100 bg-white p-4 shadow-sm sm:flex-row sm:items-end">
            <div class="min-w-0 flex-1">
                <label for="qc-status-filter" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-600">Status QC</label>
                <select id="qc-status-filter" name="status" class="input-catering min-h-11 w-full">
                    <option value="">Semua antrean &amp; riwayat</option>
                    <option value="waiting" @selected(($activeStatus ?? '') === 'waiting')>Menunggu QC</option>
                    <option value="rework" @selected(($activeStatus ?? '') === 'rework')>Perlu Perbaikan</option>
                    <option value="passed" @selected(($activeStatus ?? '') === 'passed')>Lolos QC</option>
                </select>
            </div>
            <div class="min-w-0 flex-1">
                <label for="qc-date-filter" class="mb-1 block text-xs font-bold uppercase tracking-wide text-slate-600">Tanggal pengiriman</label>
                <input id="qc-date-filter" type="date" name="date" value="{{ $selectedDate ?? '' }}" class="input-catering min-h-11 w-full tabular-nums">
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="btn-forest min-h-11 justify-center px-5">Terapkan</button>
                <a href="{{ route('employee.quality-control.index', array_filter(['date' => $todayDate ?? now('Asia/Jakarta')->toDateString(), 'status' => $activeStatus ?? ''])) }}"
                   class="btn-neutral min-h-11 justify-center px-4 text-xs font-bold {{ ($selectedDate ?? '') === ($todayDate ?? now('Asia/Jakarta')->toDateString()) ? 'border-forest-700 bg-forest-50 text-forest-900' : '' }}">
                    Hari Ini
                </a>
                <a href="{{ route('employee.quality-control.index') }}" class="btn-forest-outline min-h-11 justify-center px-4">Reset</a>
            </div>
        </form>

        <section class="min-w-0 space-y-4" aria-labelledby="qc-orders-heading">
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div>
                    <h2 id="qc-orders-heading" class="text-xl font-extrabold text-dark-brown">Daftar Pesanan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pesanan selesai dimasak dan pemeriksaan QC sebelumnya.</p>
                </div>
                <span class="text-xs font-semibold text-slate-500">{{ $orders->total() }} pesanan</span>
            </div>

            @forelse($orders as $order)
                @php
                    $qc = $order->qualityCheck;
                    $qcState = $qc?->result ?? 'pending';
                    $isQueue = $order->status === 'packing' || $qcState === 'needs_rework';
                    $stateLabel = match($qcState) {
                        'passed' => 'Lolos QC',
                        'needs_rework' => 'Perlu Perbaikan',
                        default => 'Menunggu QC',
                    };
                    $stateClass = match($qcState) {
                        'passed' => 'border-emerald-200 bg-emerald-50 text-emerald-900',
                        'needs_rework' => 'border-red-200 bg-red-50 text-red-900',
                        default => 'border-amber-200 bg-amber-50 text-amber-950',
                    };
                    $checkLabels = [
                        'quantity_matches' => 'Jumlah pesanan sesuai',
                        'package_matches' => 'Jenis paket sesuai',
                        'food_complete' => 'Kelengkapan makanan sesuai',
                        'packaging_clean' => 'Kemasan bersih dan tertutup',
                        'no_damaged_or_missing_food' => 'Tidak ada makanan tertinggal atau rusak',
                    ];
                @endphp

                <article class="min-w-0 overflow-hidden rounded-2xl border border-forest-100 bg-white shadow-sm">
                    <div class="flex min-w-0 flex-col gap-4 border-b border-cream-200 p-4 sm:p-5 lg:flex-row lg:items-start lg:justify-between">
                        <div class="min-w-0 flex-1">
                            <div class="flex min-w-0 flex-wrap items-center gap-2">
                                <h3 class="break-all text-lg font-extrabold text-dark-brown">{{ $order->order_number }}</h3>
                                <span class="inline-flex items-center rounded-full border px-2.5 py-1 text-xs font-bold {{ $stateClass }}">{{ $stateLabel }}</span>
                                @if($qcState === 'needs_rework')<span class="text-xs font-semibold text-slate-500">Status pesanan: {{ $order->status_label }}</span>@endif
                            </div>
                            <p class="mt-1 break-words text-sm font-semibold text-slate-800">{{ $order->customer_name }}</p>
                            <div class="mt-3 flex min-w-0 flex-wrap gap-x-4 gap-y-1 text-xs text-slate-600">
                                <span>Pengiriman: <strong class="text-slate-800">{{ $order->delivery_date->translatedFormat('d M Y') }} &middot; {{ \Illuminate\Support\Str::of($order->delivery_time)->substr(0, 5) }} WIB</strong></span>
                                <span><strong class="text-slate-800">{{ number_format($order->total_boxes) }} kotak</strong></span>
                                @if($order->total_tumpeng > 0)<span><strong class="text-slate-800">{{ number_format($order->total_tumpeng) }} tumpeng</strong></span>@endif
                            </div>
                        </div>
                        @if($isQueue)
                            <a href="#qc-form-{{ $order->id }}" class="btn-forest min-h-11 w-full shrink-0 justify-center px-4 py-2.5 text-sm sm:w-auto">
                                {{ $qcState === 'needs_rework' ? 'Periksa Ulang' : ($qc ? 'Lanjutkan Pemeriksaan' : 'Lakukan Pemeriksaan') }}
                            </a>
                        @else
                            <a href="#qc-result-{{ $order->id }}" class="inline-flex min-h-11 w-full shrink-0 items-center justify-center rounded-xl border border-forest-300 px-4 py-2.5 text-sm font-bold text-forest-800 hover:bg-cream-50 sm:w-auto">Lihat Hasil QC</a>
                        @endif
                    </div>

                    <div class="grid min-w-0 gap-5 p-4 sm:p-5 lg:grid-cols-[minmax(0,1.25fr)_minmax(16rem,.75fr)]">
                        <div class="min-w-0">
                            <h4 class="text-sm font-extrabold text-dark-brown">Rincian Paket</h4>
                            <div class="mt-3 space-y-3">
                                @foreach($order->items as $item)
                                    <div class="min-w-0 rounded-xl border border-cream-200 bg-cream-50/70 p-3">
                                        <div class="flex min-w-0 flex-wrap items-baseline justify-between gap-2">
                                            <p class="break-words text-sm font-bold text-slate-900">{{ $item->product?->name ?? $item->product_name }}</p>
                                            <p class="shrink-0 text-xs font-bold text-forest-800">{{ number_format($item->quantity) }} {{ $item->unit }}</p>
                                        </div>
                                        <div class="mt-2 flex flex-wrap gap-1.5">
                                            @forelse(($item->product?->contents_list ?? []) as $content)
                                                <span class="max-w-full break-words rounded-full border border-forest-100 bg-white px-2.5 py-1 text-[11px] font-medium text-slate-700">{{ $content }}</span>
                                            @empty
                                                <span class="text-xs italic text-slate-500">Komposisi belum diisi pada data produk.</span>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($order->notes)
                                <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-3 text-xs text-amber-950">
                                    <strong class="block font-extrabold">Catatan khusus pelanggan:</strong>
                                    <span class="mt-0.5 block">{{ $order->notes }}</span>
                                </div>
                            @endif
                        </div>

                        @if($isQueue)
                            <div class="min-w-0 self-start rounded-xl border border-cream-200 bg-[#FFFCF7] p-4" id="qc-form-{{ $order->id }}">
                                <details class="group" @if($qcState === 'needs_rework' || ($qc && $qcState === 'pending')) open @endif>
                                    <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 text-sm font-extrabold text-dark-brown [&::-webkit-details-marker]:hidden">
                                        <span>{{ $qcState === 'needs_rework' ? 'Perbaikan yang diminta' : ($qc ? 'Lanjutkan pemeriksaan' : 'Form pemeriksaan QC') }}</span>
                                        <span class="text-forest-700 transition group-open:rotate-180" aria-hidden="true">
                                            <x-icon name="chevron-left" class="h-4 w-4 -rotate-90" />
                                        </span>
                                    </summary>
                                    @if($qcState === 'needs_rework')
                                        @if($order->status === 'dalam_produksi')
                                            <div class="my-3 rounded-lg border border-amber-300 bg-amber-50 p-3 text-xs font-semibold text-amber-950">
                                                Pesanan masih diperbaiki di dapur. Tunggu Juru Masak mengubah status kembali ke Packing sebelum pemeriksaan ulang.
                                            </div>
                                        @elseif($order->status === 'packing')
                                            <div class="my-3 rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-xs font-semibold text-emerald-950">
                                                Dapur telah mengembalikan pesanan ke tahap Packing. Silakan lakukan pemeriksaan ulang.
                                            </div>
                                        @endif
                                    @endif
                                    @if($qcState === 'needs_rework' && $qc?->notes)
                                        <div class="my-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-900"><strong>Catatan sebelumnya:</strong> {{ $qc->notes }}</div>
                                    @endif
                                    <form method="POST" action="{{ route('employee.quality-control.store', $order) }}" enctype="multipart/form-data" class="mt-3 min-w-0 space-y-4">
                                        @csrf
                                        <fieldset class="space-y-2.5">
                                            <legend class="mb-2 text-xs font-bold uppercase tracking-wide text-slate-500">Checklist pemeriksaan</legend>
                                            @foreach($checkLabels as $key => $label)
                                                <label class="flex min-h-12 min-w-0 items-start gap-3 rounded-xl border border-cream-200 bg-white p-3 text-sm leading-5 text-slate-800 hover:border-forest-300">
                                                    <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $qc?->{$key} ?? false)) class="mt-0.5 h-4 w-4 shrink-0 rounded border-slate-300 text-forest-700 focus:ring-forest-600">
                                                    <span class="min-w-0 break-words">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </fieldset>

                                        <div>
                                            <label for="qc-notes-{{ $order->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Catatan QC <span class="font-normal text-slate-500">(wajib jika perlu perbaikan)</span></label>
                                            <textarea id="qc-notes-{{ $order->id }}" name="notes" rows="3" maxlength="1000" class="min-h-24 w-full min-w-0 rounded-xl border border-cream-300 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-forest-600 focus:outline-none focus:ring-2 focus:ring-forest-100" placeholder="Catat komponen yang kurang atau kondisi yang perlu diperbaiki...">{{ old('notes', $qc?->notes) }}</textarea>
                                        </div>

                                        <div x-data="{ preview: null }" class="min-w-0">
                                            <label for="qc-photo-{{ $order->id }}" class="mb-1.5 block text-xs font-bold text-slate-700">Foto hasil packing <span class="font-normal text-slate-500">(opsional, JPG/PNG/WebP maks. 5 MB)</span></label>
                                            <input id="qc-photo-{{ $order->id }}" name="photo" type="file" accept="image/jpeg,image/png,image/webp" @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" class="block w-full min-w-0 rounded-xl border border-cream-300 bg-white p-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-2 file:text-xs file:font-bold file:text-dark-brown">
                                            <template x-if="preview"><img :src="preview" alt="Pratinjau foto QC" class="mt-3 max-h-56 w-full rounded-xl border border-cream-300 object-cover"></template>
                                            @if($qc?->photo_path)
                                                <a x-show="!preview" href="{{ \App\Services\MediaStorage::url($qc->photo_path) }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-10 items-center text-xs font-bold text-forest-800 underline">Lihat foto pemeriksaan tersimpan</a>
                                            @endif
                                        </div>

                                        <div class="grid min-w-0 gap-2 sm:grid-cols-2">
                                            <button type="submit" name="decision" value="save" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-forest-300 bg-white px-3 py-2 text-sm font-bold text-forest-800 hover:bg-cream-50">Simpan Pemeriksaan</button>
                                            <button type="submit"
                                                    name="decision"
                                                    value="pass"
                                                    @disabled($order->status !== 'packing')
                                                    @if($order->status !== 'packing') title="Tunggu Juru Masak mengembalikan status ke Packing" @endif
                                                    class="inline-flex min-h-11 items-center justify-center rounded-xl bg-emerald-700 px-3 py-2 text-sm font-bold text-white hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50">
                                                Lolos QC
                                            </button>
                                            <button type="submit" name="decision" value="rework" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-red-300 bg-red-50 px-3 py-2 text-sm font-bold text-red-800 hover:bg-red-100 sm:col-span-2">Perlu Perbaikan</button>
                                        </div>
                                    </form>
                                </details>
                            </div>
                        @else
                            <div class="min-w-0 rounded-xl border border-emerald-200 bg-emerald-50/70 p-4" id="qc-result-{{ $order->id }}">
                                <h4 class="text-sm font-extrabold text-emerald-950">Hasil pemeriksaan &middot; {{ $qc?->result === 'passed' ? 'Lolos QC' : $stateLabel }}</h4>
                                <p class="mt-1 break-words text-xs text-emerald-900">Diperiksa oleh {{ $qc?->checkedBy?->name ?? 'Karyawan QC' }}{{ $qc?->checked_at ? ' | '.$qc->checked_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i').' WIB' : '' }}</p>
                                <ul class="mt-3 space-y-2 text-xs text-emerald-950">
                                    @foreach($checkLabels as $key => $label)
                                        <li class="flex min-w-0 items-start gap-2">
                                            <span class="mt-0.5 shrink-0 font-extrabold" aria-hidden="true">
                                                @if($qc?->{$key})
                                                    <x-icon name="check" class="h-3.5 w-3.5 text-emerald-700" />
                                                @else
                                                    -
                                                @endif
                                            </span>
                                            <span class="break-words">{{ $label }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if($qc?->notes)<p class="mt-3 break-words border-t border-emerald-200 pt-3 text-sm text-emerald-950"><strong>Catatan:</strong> {{ $qc->notes }}</p>@endif
                                @if($qc?->photo_path)<a class="mt-3 inline-flex min-h-10 items-center text-xs font-bold text-emerald-900 underline" href="{{ \App\Services\MediaStorage::url($qc->photo_path) }}" target="_blank" rel="noopener noreferrer">Lihat foto QC</a>@endif
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-forest-200 bg-white px-5 py-12 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-cream-100 text-forest-800" aria-hidden="true">
                        <x-icon name="check-circle" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-3 text-base font-extrabold text-dark-brown">Antrean QC kosong</h3>
                    <p class="mx-auto mt-1 max-w-md text-sm text-slate-600">Pesanan akan muncul di sini setelah juru masak mengubah tahapnya ke Packing.</p>
                </div>
            @endforelse

            <div class="min-w-0">{{ $orders->onEachSide(1)->links() }}</div>
        </section>
    </div>
</x-dashboard-layout>

