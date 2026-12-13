<x-dashboard-layout title="Manajemen Pengeluaran Operasional" subtitle="Catat biaya gas, listrik, transportasi, gaji, packaging, dan operasional dapur.">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="lg:col-span-8 space-y-4">
            <!-- Filter & Ringkasan Pengeluaran -->
            <div class="card-surface p-4 space-y-3">
                <form method="GET" action="{{ route('owner.expenses.index') }}" class="grid grid-cols-1 gap-2.5 sm:grid-cols-12">
                    <div class="sm:col-span-3">
                        <label for="exp-filter-q" class="block text-xs font-bold text-slate-700 mb-1">Cari</label>
                        <input type="search" id="exp-filter-q" name="q" value="{{ $search ?? '' }}" placeholder="Judul / nomor..." class="input-catering py-1.5 text-xs">
                    </div>
                    <div class="sm:col-span-3">
                        <label for="exp-filter-cat" class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select id="exp-filter-cat" name="category" class="input-catering py-1.5 text-xs">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $code => $label)
                                <option value="{{ $code }}" @selected(($activeCategory ?? '') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="exp-filter-start" class="block text-xs font-bold text-slate-700 mb-1">Dari</label>
                        <input type="date" id="exp-filter-start" name="start_date" value="{{ $startDate ?? '' }}" class="input-catering py-1.5 text-xs">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="exp-filter-end" class="block text-xs font-bold text-slate-700 mb-1">Sampai</label>
                        <input type="date" id="exp-filter-end" name="end_date" value="{{ $endDate ?? '' }}" class="input-catering py-1.5 text-xs">
                    </div>
                    <div class="sm:col-span-2 flex items-end gap-1.5">
                        <button type="submit" class="btn-forest flex-1 justify-center py-2 px-3 text-xs">Filter</button>
                        @if(filled($search ?? '') || filled($activeCategory ?? '') || filled($startDate ?? '') || filled($endDate ?? ''))
                            <a href="{{ route('owner.expenses.index') }}" class="btn-neutral justify-center py-2 px-2.5 text-xs">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-slate-200 bg-cream-50 px-4 py-2.5 text-sm">
                    <span class="text-xs font-semibold text-slate-700">
                        Total Pengeluaran (<strong class="tabular-nums">{{ $filteredCount ?? $expenses->total() }}</strong> transaksi)
                    </span>
                    <span class="text-base font-extrabold text-forest-800 tabular-nums">
                        Rp{{ number_format((float) ($filteredTotal ?? 0), 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <div class="card-surface overflow-hidden">
                <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Daftar Pengeluaran</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                            <tr>
                                <th class="px-4 py-3 text-left">No. &amp; Tanggal</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-left">Keterangan</th>
                                <th class="px-4 py-3 text-left">Metode</th>
                                <th class="px-4 py-3 text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse($expenses as $exp)
                                <tr>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="block font-extrabold text-slate-900">{{ $exp->expense_number }}</span>
                                        <span class="block text-xs text-slate-600">{{ $exp->expense_date->translatedFormat('d M Y') }}</span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-md bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-800">
                                            {{ $categories[$exp->category] ?? ucfirst($exp->category) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="block font-bold text-slate-900">{{ $exp->title }}</span>
                                        @if($exp->notes)
                                            <span class="block text-xs text-slate-600">{{ $exp->notes }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs font-semibold uppercase text-slate-700">{{ str_replace('_', ' ', $exp->payment_method) }}</td>
                                    <td class="px-4 py-3 text-right font-extrabold text-slate-900 tabular-nums">
                                        Rp{{ number_format((float) $exp->amount, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-slate-600">Belum ada catatan pengeluaran.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-slate-200 px-4 py-3">
                    {{ $expenses->links() }}
                </div>
            </div>
        </div>

        <div class="lg:col-span-4">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Catat Pengeluaran Baru</h2>
                <form method="POST" action="{{ route('owner.expenses.store') }}" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label for="exp-date" class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" id="exp-date" name="expense_date" value="{{ now()->toDateString() }}" required class="input-catering">
                    </div>
                    <div>
                        <label for="exp-cat" class="block text-xs font-bold text-slate-700 mb-1">Kategori Pengeluaran</label>
                        <select id="exp-cat" name="category" class="input-catering">
                            @foreach($categories as $code => $label)
                                <option value="{{ $code }}">{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="exp-title" class="block text-xs font-bold text-slate-700 mb-1">Judul / Keperluan</label>
                        <input type="text" id="exp-title" name="title" required placeholder="Contoh: Isi Ulang Tabung Gas LPG 12kg" class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="exp-amount" class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                            <input type="number" id="exp-amount" name="amount" required placeholder="210000" class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="exp-method" class="block text-xs font-bold text-slate-700 mb-1">Metode Bayar</label>
                            <select id="exp-method" name="payment_method" class="input-catering">
                                <option value="tunai">Tunai</option>
                                <option value="transfer_bank">Transfer Bank</option>
                                <option value="qris">QRIS</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="exp-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan</label>
                        <textarea id="exp-notes" name="notes" rows="2" placeholder="Catatan tambahan..." class="input-catering"></textarea>
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Pengeluaran</button>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
