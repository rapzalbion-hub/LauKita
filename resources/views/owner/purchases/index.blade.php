@php
    $ingredientsJs = $ingredients->map(fn ($ing) => [
        'id' => (string) $ing->id,
        'name' => $ing->name,
        'unit' => $ing->unit?->symbol ?? '',
        'price' => (float) $ing->unit_price,
    ])->values();
    $firstIngredient = $ingredients->first();
@endphp

<x-dashboard-layout title="Pembelian Bahan & Supplier" subtitle="Catat nota belanja bahan baku multi-item, unggah bukti nota, dan pantau penerimaan stok gudang.">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Daftar Histori Pembelian -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">Histori Pembelian Bahan</h2>
                    <span class="text-xs font-semibold text-slate-600 tabular-nums">{{ $purchases->total() }} nota tercatat</span>
                </div>

                <div class="divide-y divide-slate-200">
                    @forelse($purchases as $pur)
                        @php
                            $isAwaitingReceipt = ($pur->status ?? 'received') === 'awaiting_receipt';
                        @endphp
                        <div class="p-5">
                            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-extrabold text-slate-900">{{ $pur->purchase_number }}</span>
                                        <span class="text-xs text-slate-600">&bull; {{ $pur->purchase_date->translatedFormat('d M Y') }}</span>
                                        @if($isAwaitingReceipt)
                                            <span class="badge-amber">Menunggu Penerimaan Dapur</span>
                                        @else
                                            <span class="badge-green">Diterima &amp; Masuk Stok</span>
                                        @endif
                                    </div>
                                    <p class="mt-1 text-xs font-semibold text-slate-700">
                                        Supplier: <strong>{{ $pur->supplier?->name ?? 'Pasar Umum' }}</strong> | Dibeli oleh: {{ $pur->buyer?->name ?? 'Owner' }}
                                    </p>
                                    @if($pur->notes)
                                        <p class="mt-0.5 text-xs text-slate-600">Catatan: {{ $pur->notes }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 text-base font-extrabold text-forest-800 tabular-nums">
                                    Rp{{ number_format((float) $pur->total_amount, 0, ',', '.') }}
                                </span>
                            </div>

                            <ul class="mt-2.5 space-y-1 rounded-lg bg-cream-50 p-3 text-xs">
                                @foreach($pur->items as $pItem)
                                    <li class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-bold text-slate-800">{{ $pItem->ingredient?->name }} ({{ (float) $pItem->quantity }} {{ $pItem->ingredient?->unit?->symbol }})</span>
                                        <span class="font-semibold tabular-nums">@ Rp{{ number_format((float) $pItem->unit_price, 0, ',', '.') }} = Rp{{ number_format((float) $pItem->subtotal, 0, ',', '.') }}</span>
                                    </li>
                                @endforeach
                            </ul>

                            @if($pur->receipt_photo_path || $pur->payment_proof_path)
                                <div class="mt-2.5 flex flex-wrap items-center gap-3">
                                    @if($pur->receipt_photo_path)
                                        <a href="{{ \App\Services\MediaStorage::url($pur->receipt_photo_path) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-bold text-forest-800 hover:border-forest-700 hover:bg-cream-50">
                                            <x-icon name="receipt" class="h-3.5 w-3.5" />
                                            <span>Lihat Foto Nota</span>
                                        </a>
                                    @endif
                                    @if($pur->payment_proof_path)
                                        <a href="{{ \App\Services\MediaStorage::url($pur->payment_proof_path) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="inline-flex min-h-9 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-bold text-slate-700 hover:border-forest-700 hover:bg-cream-50">
                                            <x-icon name="download" class="h-3.5 w-3.5" />
                                            <span>Lihat Bukti Bayar</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="p-8 text-center text-sm text-slate-600">Belum ada histori pembelian bahan.</div>
                    @endforelse
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $purchases->links() }}
                </div>
            </div>
        </div>

        <!-- Form Input Pembelian Multi-Item & Tambah Supplier -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6"
                 x-data="{
                    ingredients: {{ Js::from($ingredientsJs) }},
                    rows: [{
                        ingredient_id: @js((string) ($firstIngredient?->id ?? '')),
                        quantity: 10,
                        unit_price: {{ (float) ($firstIngredient?->unit_price ?? 0) }}
                    }],
                    addRow() {
                        const first = this.ingredients[0] || { id: '', price: 0 };
                        this.rows.push({
                            ingredient_id: first.id,
                            quantity: 1,
                            unit_price: first.price
                        });
                    },
                    removeRow(index) {
                        if (this.rows.length <= 1) return;
                        this.rows.splice(index, 1);
                    },
                    syncPrice(index) {
                        const row = this.rows[index];
                        const found = this.ingredients.find(i => i.id === String(row.ingredient_id));
                        if (found) {
                            row.unit_price = found.price;
                        }
                    },
                    rowSubtotal(row) {
                        return (parseFloat(row.quantity) || 0) * (parseFloat(row.unit_price) || 0);
                    },
                    grandTotal() {
                        return this.rows.reduce((sum, r) => sum + this.rowSubtotal(r), 0);
                    },
                    formatRupiah(val) {
                        return 'Rp' + Math.round(Number(val || 0)).toLocaleString('id-ID');
                    }
                 }">
                <h2 class="text-base font-extrabold text-slate-900">Input Nota Pembelian Bahan</h2>
                <p class="text-xs text-slate-600">Dapat mencatat beberapa bahan sekaligus dalam satu nota. Stok otomatis bertambah saat disimpan.</p>

                <form method="POST" action="{{ route('owner.purchases.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="pur-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Beli</label>
                            <input type="date" id="pur-date" name="purchase_date" value="{{ old('purchase_date', now()->toDateString()) }}" required class="input-catering">
                        </div>
                        <div>
                            <label for="pur-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                            <select id="pur-method" name="payment_method" class="input-catering">
                                <option value="tunai">Tunai</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="pur-sup" class="block text-xs font-bold text-slate-700 mb-1">Supplier</label>
                        <select id="pur-sup" name="supplier_id" class="input-catering">
                            <option value="">Pilih Supplier (Opsional)</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-3.5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase text-forest-900">Item Bahan yang Dibeli</span>
                            <button type="button"
                                    @click="addRow()"
                                    class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-forest-700 bg-white px-2.5 py-1 text-xs font-bold text-forest-800 hover:bg-forest-50">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                <span>Tambah Baris</span>
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(row, idx) in rows" :key="idx">
                                <div class="rounded-lg border border-slate-200 bg-white p-3 space-y-2.5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[11px] font-bold text-slate-600" x-text="'Item #' + (idx + 1)"></span>
                                        <button type="button"
                                                x-show="rows.length > 1"
                                                @click="removeRow(idx)"
                                                class="inline-flex min-h-8 items-center rounded px-2 text-xs font-bold text-red-700 hover:bg-red-50">
                                            Hapus
                                        </button>
                                    </div>
                                    <div>
                                        <label :for="'pur-item-ing-' + idx" class="block text-xs font-bold text-slate-700 mb-1">Bahan</label>
                                        <select :id="'pur-item-ing-' + idx"
                                                :name="`items[${idx}][ingredient_id]`"
                                                x-model="row.ingredient_id"
                                                @change="syncPrice(idx)"
                                                required
                                                class="input-catering">
                                            @foreach($ingredients as $ing)
                                                <option value="{{ $ing->id }}">{{ $ing->name }} ({{ $ing->unit?->symbol }}) - Rp{{ number_format((float) $ing->unit_price, 0, ',', '.') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label :for="'pur-item-qty-' + idx" class="block text-xs font-bold text-slate-700 mb-1">Kuantitas</label>
                                            <input type="number"
                                                   step="0.01"
                                                   min="0.01"
                                                   :id="'pur-item-qty-' + idx"
                                                   :name="`items[${idx}][quantity]`"
                                                   x-model.number="row.quantity"
                                                   required
                                                   class="input-catering font-bold tabular-nums">
                                        </div>
                                        <div>
                                            <label :for="'pur-item-price-' + idx" class="block text-xs font-bold text-slate-700 mb-1">Harga Satuan (Rp)</label>
                                            <input type="number"
                                                   min="0"
                                                   :id="'pur-item-price-' + idx"
                                                   :name="`items[${idx}][unit_price]`"
                                                   x-model.number="row.unit_price"
                                                   required
                                                   class="input-catering font-bold tabular-nums">
                                        </div>
                                    </div>
                                    <div class="flex justify-between border-t border-slate-100 pt-1.5 text-xs">
                                        <span class="text-slate-600">Subtotal baris</span>
                                        <span class="font-extrabold text-slate-900 tabular-nums" x-text="formatRupiah(rowSubtotal(row))">Rp0</span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div class="flex items-center justify-between border-t border-slate-200 pt-2.5 text-sm">
                            <span class="font-bold text-slate-800">Estimasi Total Nota</span>
                            <span class="text-base font-extrabold text-forest-800 tabular-nums" x-text="formatRupiah(grandTotal())">Rp0</span>
                        </div>
                    </div>

                    <div>
                        <label for="pur-receipt" class="block text-xs font-bold text-slate-700 mb-1">Upload Foto Nota (Opsional)</label>
                        <input type="file" id="pur-receipt" name="receipt_photo" accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-700 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-2 file:font-semibold file:text-slate-800 hover:file:bg-cream-200">
                    </div>

                    <div>
                        <label for="pur-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                        <input type="text" id="pur-notes" name="notes" placeholder="Catatan pembelian..." class="input-catering">
                    </div>

                    <button type="submit" class="btn-forest w-full">Simpan Pembelian &amp; Tambah Stok</button>
                </form>
            </div>

            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Supplier Baru</h2>
                <form method="POST" action="{{ route('owner.suppliers.store') }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="sup-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Supplier</label>
                        <input type="text" id="sup-name" name="name" required placeholder="UD Pangan Makmur" class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="sup-cp" class="block text-xs font-bold text-slate-700 mb-1">Kontak Person</label>
                            <input type="text" id="sup-cp" name="contact_person" placeholder="Pak Joko" class="input-catering">
                        </div>
                        <div>
                            <label for="sup-phone" class="block text-xs font-bold text-slate-700 mb-1">No. Telepon</label>
                            <input type="text" id="sup-phone" name="phone" placeholder="0813xxxxxxxx" class="input-catering">
                        </div>
                    </div>
                    <button type="submit" class="btn-forest-outline w-full text-xs">Simpan Supplier</button>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
