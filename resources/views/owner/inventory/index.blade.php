<x-dashboard-layout title="Inventory & Persediaan Bahan" subtitle="Manajemen stok bahan baku, stok minimum, stok opname, dan riwayat stock movement.">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Tabel Daftar Persediaan Bahan -->
        <div class="lg:col-span-8 space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Stok Bahan Baku &amp; Kemasan</h2>
                    <span class="text-xs font-semibold text-slate-600">{{ $ingredients->count() }} bahan terdaftar</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left">SKU &amp; Nama Bahan</th>
                                <th class="px-4 py-3 text-left">Kategori &amp; Supplier</th>
                                <th class="px-4 py-3 text-right">Stok Saat Ini</th>
                                <th class="px-4 py-3 text-right">Stok Min.</th>
                                <th class="px-4 py-3 text-right">Harga Rata-rata</th>
                                <th class="px-4 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @foreach($ingredients as $ing)
                                <tr class="hover:bg-cream-50/70">
                                    <td class="px-4 py-3">
                                        <span class="block font-extrabold text-slate-900">{{ $ing->name }}</span>
                                        <span class="block text-xs text-slate-500">{{ $ing->sku }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <span class="block font-bold text-slate-800">{{ $ing->category?->name ?? 'Umum' }}</span>
                                        <span class="block text-slate-600">{{ $ing->supplier?->name ?? '-' }}</span>
                                    </td>
                                    <td class="px-4 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        {{ (float) $ing->current_stock }} {{ $ing->unit?->symbol }}
                                    </td>
                                    <td class="px-4 py-3 text-right text-slate-600 tabular-nums">
                                        {{ (float) $ing->minimum_stock }} {{ $ing->unit?->symbol }}
                                    </td>
                                    <td class="px-4 py-3 text-right font-semibold text-forest-800 tabular-nums">
                                        Rp{{ number_format($ing->getEffectivePrice(), 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <x-status-badge :status="$ing->isLowStock() ? 'perlu_dibeli' : 'tersedia'" :label="$ing->isLowStock() ? 'Menipis' : 'Aman'" />
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Riwayat Stock Movement -->
            <div class="card-surface p-5">
                <h2 class="text-base font-extrabold text-slate-900">Riwayat Pergerakan Stok (Stock Movements)</h2>
                <div class="mt-3 overflow-x-auto">
                    <table class="w-full text-xs">
                        <thead class="border-b border-slate-200 bg-slate-50 font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-3 py-2 text-left">Waktu</th>
                                <th class="px-3 py-2 text-left">Bahan</th>
                                <th class="px-3 py-2 text-left">Jenis</th>
                                <th class="px-3 py-2 text-right">Perubahan</th>
                                <th class="px-3 py-2 text-right">Sebelum &rarr; Sesudah</th>
                                <th class="px-3 py-2 text-left">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($movements as $mov)
                                <tr>
                                    <td class="px-3 py-2.5 tabular-nums text-slate-600">{{ $mov->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="px-3 py-2.5 font-bold text-slate-900">{{ $mov->ingredient?->name }}</td>
                                    <td class="px-3 py-2.5 uppercase font-bold {{ $mov->movement_type === 'in' ? 'text-emerald-800' : ($mov->movement_type === 'out' ? 'text-red-700' : 'text-amber-800') }}">
                                        {{ $mov->movement_type }}
                                    </td>
                                    <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">
                                        {{ (float) $mov->quantity }} {{ $mov->ingredient?->unit?->symbol }}
                                    </td>
                                    <td class="px-3 py-2.5 text-right tabular-nums text-slate-700">
                                        {{ (float) $mov->stock_before }} &rarr; <strong>{{ (float) $mov->stock_after }}</strong>
                                    </td>
                                    <td class="px-3 py-2.5 text-slate-600">{{ $mov->notes }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-3 py-6 text-center text-slate-600">Belum ada riwayat transaksi stok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Form Catat Pergerakan Stok & Tambah Bahan Baru -->
        <div class="lg:col-span-4 space-y-6">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catat Transaksi Stok / Opname</h2>
                <form method="POST" action="{{ route('owner.inventory.movements.store') }}" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label for="mov-ing" class="block text-xs font-bold text-slate-700 mb-1">Pilih Bahan</label>
                        <select id="mov-ing" name="ingredient_id" class="input-catering">
                            @foreach($ingredients as $ing)
                                <option value="{{ $ing->id }}">{{ $ing->name }} (Stok: {{ (float) $ing->current_stock }} {{ $ing->unit?->symbol }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="mov-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis Transaksi</label>
                            <select id="mov-type" name="movement_type" class="input-catering">
                                <option value="in">Stok Masuk (+)</option>
                                <option value="out">Stok Keluar (-)</option>
                                <option value="opname">Stok Opname (Set Aktual)</option>
                                <option value="adjustment">Penyesuaian (+/-)</option>
                            </select>
                        </div>
                        <div>
                            <label for="mov-qty" class="block text-xs font-bold text-slate-700 mb-1">Kuantitas</label>
                            <input type="number" step="0.01" id="mov-qty" name="quantity" required placeholder="10" class="input-catering font-bold tabular-nums">
                        </div>
                    </div>
                    <div>
                        <label for="mov-notes" class="block text-xs font-bold text-slate-700 mb-1">Keterangan</label>
                        <input type="text" id="mov-notes" name="notes" required placeholder="Contoh: Pemakaian produksi harian / Opname gudang" class="input-catering">
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Stock Movement</button>
                </form>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Master Bahan Baru</h2>
                <form method="POST" action="{{ route('owner.inventory.ingredients.store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="ing-sku" class="block text-xs font-bold text-slate-700 mb-1">SKU</label>
                            <input type="text" id="ing-sku" name="sku" placeholder="BHN-011" required class="input-catering">
                        </div>
                        <div>
                            <label for="ing-unit" class="block text-xs font-bold text-slate-700 mb-1">Satuan</label>
                            <select id="ing-unit" name="ingredient_unit_id" class="input-catering">
                                @foreach($units as $u)
                                    <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->symbol }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="ing-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Bahan</label>
                        <input type="text" id="ing-name" name="name" placeholder="Minyak Goreng" required class="input-catering">
                    </div>
                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label for="ing-price" class="block text-xs font-bold text-slate-700 mb-1">Harga/Satuan</label>
                            <input type="number" id="ing-price" name="unit_price" value="16000" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="ing-stock" class="block text-xs font-bold text-slate-700 mb-1">Stok Awal</label>
                            <input type="number" step="0.01" id="ing-stock" name="current_stock" value="20" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="ing-min" class="block text-xs font-bold text-slate-700 mb-1">Stok Min.</label>
                            <input type="number" step="0.01" id="ing-min" name="minimum_stock" value="5" required class="input-catering tabular-nums">
                        </div>
                    </div>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Tambah Bahan</button>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
