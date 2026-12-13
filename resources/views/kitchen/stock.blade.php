<x-dashboard-layout title="Stok Gudang Dapur" role="juru_masak" subtitle="Pantau ketersediaan seluruh bahan baku dan kemasan di gudang (mode lihat saja).">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('kitchen.dashboard') }}" class="btn-neutral min-h-11 px-3 text-xs">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Kembali ke Dapur</span>
            </a>
            <a href="{{ route('kitchen.ingredients') }}" class="btn-forest min-h-11 px-3 text-xs">
                <x-icon name="box" class="h-4 w-4" />
                <span>Rekap Bahan</span>
            </a>
        </div>
    </x-slot:headerActions>

    @php
        $formatStock = fn ($qty, $isDecimal = true) => $isDecimal
            ? number_format((float) $qty, 2, ',', '.')
            : number_format((float) $qty, 0, ',', '.');
        $alertCount = ($counts['empty'] ?? 0) + ($counts['low'] ?? 0);
    @endphp

    <div class="space-y-5">
        <div class="rounded-2xl border border-[#EADCCB] bg-[#FFF7EC] px-4 py-3 text-xs text-[#70472F] sm:px-5">
            <strong class="text-[#402719]">Mode Lihat Saja (Read-Only):</strong>
            Perubahan stok resmi dilakukan melalui konfirmasi penerimaan belanja di menu
            <a href="{{ route('kitchen.ingredients') }}" class="font-bold text-[#8A5032] underline">Rekap Bahan</a>
            atau penyesuaian stok oleh Owner.
        </div>

        <section class="grid grid-cols-1 gap-3 sm:grid-cols-3" aria-label="Ringkasan stok gudang">
            <article class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-[#70472F]">Total Bahan Aktif</p>
                    <span class="rounded-xl bg-[#FFF0E3] p-2 text-[#8A5032]"><x-icon name="package" class="h-5 w-5" /></span>
                </div>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#402719]">{{ number_format($counts['total'], 0, ',', '.') }}</p>
                <p class="text-xs text-[#70472F]">jenis bahan &amp; kemasan</p>
            </article>

            <article class="rounded-2xl border {{ $alertCount > 0 ? 'border-amber-300 bg-amber-50/70' : 'border-[#EADCCB] bg-white' }} p-4 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-[#70472F]">Stok Menipis / Habis</p>
                    <span class="rounded-xl bg-amber-100 p-2 text-amber-800"><x-icon name="triangle-alert" class="h-5 w-5" /></span>
                </div>
                <p class="mt-2 text-2xl font-bold tabular-nums {{ $alertCount > 0 ? 'text-red-700' : 'text-[#402719]' }}">{{ number_format($alertCount, 0, ',', '.') }}</p>
                <p class="text-xs text-[#70472F]">{{ $counts['empty'] }} habis, {{ $counts['low'] }} menipis</p>
            </article>

            <article class="rounded-2xl border border-emerald-200 bg-emerald-50/50 p-4 shadow-sm">
                <div class="flex items-center justify-between gap-3">
                    <p class="text-sm font-medium text-emerald-900">Stok Aman</p>
                    <span class="rounded-xl bg-emerald-100 p-2 text-emerald-800"><x-icon name="check-circle" class="h-5 w-5" /></span>
                </div>
                <p class="mt-2 text-2xl font-bold tabular-nums text-emerald-950">{{ number_format($counts['safe'], 0, ',', '.') }}</p>
                <p class="text-xs text-emerald-900">di atas batas minimum</p>
            </article>
        </section>

        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-3 border-b border-[#F0E5D9] pb-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#402719]">Filter Stok Gudang</h2>
                    <p class="text-xs text-[#70472F]">Menampilkan {{ $ingredients->count() }} bahan baku aktif.</p>
                </div>

                <div class="inline-flex w-full shrink-0 items-center gap-1 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] p-1 sm:w-auto" role="group" aria-label="Filter status stok">
                    @foreach(['semua' => 'Semua', 'menipis' => 'Menipis / Habis', 'aman' => 'Aman'] as $stKey => $stLabel)
                        <a href="{{ route('kitchen.stock', array_filter(['q' => $search, 'category_id' => $categoryId, 'status' => $stKey])) }}"
                           class="inline-flex min-h-10 flex-1 items-center justify-center whitespace-nowrap rounded-lg px-3 py-2 text-xs font-semibold transition-colors sm:flex-none {{ $status === $stKey ? 'bg-[#8A5032] text-white shadow-sm' : 'text-[#70472F] hover:bg-white' }}">
                            {{ $stLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <form method="GET" action="{{ route('kitchen.stock') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
                <input type="hidden" name="status" value="{{ $status }}">
                <div class="sm:col-span-5">
                    <label for="stock-search" class="mb-1.5 block text-xs font-semibold text-[#402719]">Cari Bahan atau SKU</label>
                    <input id="stock-search"
                           type="text"
                           name="q"
                           value="{{ $search }}"
                           placeholder="Contoh: Beras, Ayam, atau BHN-001"
                           class="input-catering min-h-11 w-full">
                </div>
                <div class="sm:col-span-4">
                    <label for="stock-category" class="mb-1.5 block text-xs font-semibold text-[#402719]">Kategori</label>
                    <select id="stock-category" name="category_id" class="input-catering min-h-11 w-full">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" @selected($categoryId === $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 sm:col-span-3">
                    <button type="submit" class="btn-forest min-h-11 flex-1 justify-center px-4">Terapkan</button>
                    @if($search !== '' || $categoryId || $status !== 'semua')
                        <a href="{{ route('kitchen.stock') }}" class="btn-neutral min-h-11 justify-center px-3 text-xs">Reset</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-2xl border border-[#EADCCB] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-sm">
                    <thead class="bg-[#FFF7EC] text-xs uppercase tracking-wide text-[#70472F]">
                        <tr>
                            <th class="px-4 py-3 text-left">Bahan Baku</th>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-right">Stok Saat Ini</th>
                            <th class="px-4 py-3 text-right">Batas Minimum</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-left">Terakhir Dibeli</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E5D9]">
                        @forelse($ingredients as $ing)
                            @php
                                $isEmpty = (float) $ing->current_stock <= 0;
                                $isLow = ! $isEmpty && $ing->isLowStock();
                                $isDecimal = (bool) ($ing->unit?->is_decimal ?? true);
                                $unitSymbol = $ing->unit?->symbol ?? 'unit';
                                [$badgeLabel, $badgeClass] = $isEmpty
                                    ? ['Habis', 'bg-red-100 text-red-900']
                                    : ($isLow
                                        ? ['Menipis', 'bg-amber-100 text-amber-900']
                                        : ['Aman', 'bg-emerald-100 text-emerald-900']);
                            @endphp
                            <tr class="{{ $isEmpty ? 'bg-red-50/40' : ($isLow ? 'bg-amber-50/40' : '') }}">
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-[#402719]">
                                        {{ $ing->name }}
                                        @if($ing->is_packaging)
                                            <span class="ml-1 rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-semibold text-slate-700">Kemasan</span>
                                        @endif
                                    </p>
                                    <p class="mt-0.5 text-xs text-[#70472F]">{{ $ing->sku }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-xs font-medium text-[#70472F]">
                                    {{ $ing->category?->name ?? '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-right font-bold tabular-nums {{ $isEmpty ? 'text-red-700' : ($isLow ? 'text-amber-900' : 'text-[#402719]') }}">
                                    {{ $formatStock($ing->current_stock, $isDecimal) }} {{ $unitSymbol }}
                                </td>
                                <td class="px-4 py-3.5 text-right tabular-nums text-[#70472F]">
                                    {{ $formatStock($ing->minimum_stock, $isDecimal) }} {{ $unitSymbol }}
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">{{ $badgeLabel }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-xs tabular-nums text-[#70472F]">
                                    {{ $ing->last_purchased_at ? $ing->last_purchased_at->translatedFormat('d M Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-sm text-[#70472F]">
                                    Tidak ada bahan baku yang cocok dengan filter pencarian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-dashboard-layout>
