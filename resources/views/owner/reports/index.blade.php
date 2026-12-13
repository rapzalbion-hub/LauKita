@php
    $reportTypes = [
        'laba_rugi' => 'Laporan Laba Rugi',
        'pesanan' => 'Laporan Pesanan',
        'penjualan' => 'Laporan Penjualan',
        'produksi' => 'Laporan Produksi',
        'bahan' => 'Laporan Bahan',
        'pembelian' => 'Laporan Pembelian',
        'inventory' => 'Laporan Inventory',
        'pengeluaran' => 'Laporan Pengeluaran',
        'pembayaran' => 'Laporan Pembayaran',
        'refund' => 'Laporan Refund',
        'karyawan' => 'Laporan Karyawan',
    ];
    $expenseCategoryLabels = \App\Models\Expense::categories();
@endphp

<x-dashboard-layout title="Pusat Laporan & Export Data" subtitle="11 Laporan operasional dan keuangan lengkap dengan filter periode serta export PDF, Excel, dan CSV.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'pdf'])) }}" class="btn-forest text-xs py-2 px-3">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Export PDF</span>
            </a>
            <a href="{{ route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'excel'])) }}" class="btn-forest-outline text-xs py-2 px-3">
                <x-icon name="download" class="h-4 w-4" />
                <span>Export Excel</span>
            </a>
            <a href="{{ route('owner.reports.index', array_merge(request()->query(), ['type' => $reportType, 'export' => 'csv'])) }}" class="btn-neutral text-xs py-2 px-3">
                <x-icon name="download" class="h-4 w-4" />
                <span>Export CSV</span>
            </a>
        </div>
    </x-slot:headerActions>

    <!-- Pilihan 11 Jenis Laporan -->
    <div class="flex flex-wrap items-center gap-2">
        @foreach($reportTypes as $rKey => $rLabel)
            <a href="{{ route('owner.reports.index', array_merge(request()->query(), ['type' => $rKey])) }}"
               class="inline-flex items-center rounded-lg px-3.5 py-2 text-xs font-bold min-h-[40px] {{ $reportType === $rKey ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-300 hover:bg-forest-50' }}">
                {{ $rLabel }}
            </a>
        @endforeach
    </div>

    <!-- Filter Periode, Produk, Status, Karyawan -->
    <div class="mt-4 card-surface p-4">
        <form method="GET" action="{{ route('owner.reports.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
            <input type="hidden" name="type" value="{{ $reportType }}">
            <div class="sm:col-span-3">
                <label for="rep-start" class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                <input type="date" id="rep-start" name="start_date" value="{{ $startDate }}" class="input-catering py-1.5 text-xs">
            </div>
            <div class="sm:col-span-3">
                <label for="rep-end" class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                <input type="date" id="rep-end" name="end_date" value="{{ $endDate }}" class="input-catering py-1.5 text-xs">
            </div>
            <div class="sm:col-span-2">
                <label for="rep-prod" class="block text-xs font-bold text-slate-700 mb-1">Filter Produk</label>
                <select id="rep-prod" name="product_id" class="input-catering py-1.5 text-xs">
                    <option value="">Semua Produk</option>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" @selected((int) $productId === $p->id)>{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2">
                <label for="rep-emp" class="block text-xs font-bold text-slate-700 mb-1">Filter Karyawan</label>
                <select id="rep-emp" name="employee_id" class="input-catering py-1.5 text-xs">
                    <option value="">Semua Karyawan</option>
                    @foreach($employees as $emp)
                        <option value="{{ $emp->id }}" @selected((int) $employeeId === $emp->id)>{{ $emp->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 flex items-end">
                <button type="submit" class="btn-forest w-full py-2 text-xs">Terapkan Filter</button>
            </div>
        </form>
    </div>

    <!-- Konten Laporan -->
    <div class="mt-6 card-surface p-6">
        <div class="flex items-center justify-between border-b border-slate-200 pb-4">
            <div>
                <h2 class="text-lg font-extrabold text-slate-900">{{ $reportTypes[$reportType] ?? 'Laporan' }}</h2>
                <p class="text-xs text-slate-600">Periode: {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}</p>
            </div>
        </div>

        @if($reportType === 'laba_rugi')
            <div class="mt-5 max-w-2xl space-y-3 text-sm">
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">Penjualan Produk (Subtotal Tanpa Ongkir)</span>
                    <span class="font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($financeSummary['product_sales_revenue'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">HPP Produk yang Terjual</span>
                    <span class="font-bold text-slate-800 tabular-nums">Rp{{ number_format($financeSummary['total_hpp_sold'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-200 py-2.5 text-base">
                    <span class="font-extrabold text-slate-900">Laba Kotor</span>
                    <span class="font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($financeSummary['gross_profit'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-b border-slate-100 py-2">
                    <span class="font-semibold text-slate-700">Biaya Operasional Non-Bahan</span>
                    <span class="font-bold text-slate-800 tabular-nums">Rp{{ number_format($financeSummary['operational_expenses'], 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between rounded-xl bg-emerald-50 border border-emerald-300 p-4 text-base">
                    <span class="font-extrabold text-forest-950">Laba Bersih Operasional</span>
                    <span class="font-extrabold text-forest-800 tabular-nums">Rp{{ number_format($financeSummary['net_operating_profit'], 0, ',', '.') }}</span>
                </div>
                <div class="pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Kas Masuk (DP + Pelunasan)</span>
                        <span class="text-sm font-extrabold text-forest-800 tabular-nums">Rp{{ number_format($financeSummary['total_cash_received'], 0, ',', '.') }}</span>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Total Refund</span>
                        <span class="text-sm font-extrabold text-red-700 tabular-nums">Rp{{ number_format($financeSummary['total_refunds'], 0, ',', '.') }}</span>
                    </div>
                    <div class="rounded-lg border border-slate-200 p-3">
                        <span class="block text-slate-600">Cashflow Bersih</span>
                        <span class="text-sm font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($financeSummary['net_cashflow'], 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @elseif(in_array($reportType, ['pesanan', 'penjualan', 'produksi'], true))
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-left">Pelanggan</th>
                            <th class="px-3 py-2.5 text-left">Tanggal Kirim</th>
                            <th class="px-3 py-2.5 text-right">Total Box</th>
                            <th class="px-3 py-2.5 text-right">Total (Rp)</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($orders as $o)
                            <tr>
                                <td class="px-3 py-2.5 font-extrabold text-slate-900">
                                    <a href="{{ route('owner.orders.show', $o->id) }}" class="text-warm-brown underline underline-offset-2 hover:text-terracotta">
                                        {{ $o->order_number }}
                                    </a>
                                </td>
                                <td class="px-3 py-2.5">{{ $o->customer_name }}</td>
                                <td class="px-3 py-2.5">{{ $o->delivery_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-2.5 text-right font-bold tabular-nums">{{ $o->total_boxes }} box</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp{{ number_format((float) $o->total_amount, 0, ',', '.') }}</td>
                                <td class="px-3 py-2.5 text-center"><x-status-badge :status="$o->status" :label="$o->status_label" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-600">Tidak ada data pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif(in_array($reportType, ['bahan', 'inventory'], true))
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">SKU</th>
                            <th class="px-3 py-2.5 text-left">Nama Bahan</th>
                            <th class="px-3 py-2.5 text-right">Stok Saat Ini</th>
                            <th class="px-3 py-2.5 text-right">Stok Minimum</th>
                            <th class="px-3 py-2.5 text-right">Harga Satuan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @foreach($ingredients as $ing)
                            <tr>
                                <td class="px-3 py-2.5 font-bold">{{ $ing->sku }}</td>
                                <td class="px-3 py-2.5 font-extrabold text-slate-900">{{ $ing->name }}</td>
                                <td class="px-3 py-2.5 text-right font-bold tabular-nums">{{ (float) $ing->current_stock }} {{ $ing->unit?->symbol }}</td>
                                <td class="px-3 py-2.5 text-right tabular-nums">{{ (float) $ing->minimum_stock }} {{ $ing->unit?->symbol }}</td>
                                <td class="px-3 py-2.5 text-right tabular-nums">Rp{{ number_format((float) $ing->unit_price, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @elseif($reportType === 'pembelian')
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Nota</th>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Supplier</th>
                            <th class="px-3 py-2.5 text-left">Pembeli</th>
                            <th class="px-3 py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($purchases as $p)
                            <tr>
                                <td class="px-3 py-2.5 font-extrabold">{{ $p->purchase_number }}</td>
                                <td class="px-3 py-2.5">{{ $p->purchase_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-2.5">{{ $p->supplier?->name ?? '-' }}</td>
                                <td class="px-3 py-2.5">{{ $p->buyer?->name ?? '-' }}</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp{{ number_format((float) $p->total_amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pembelian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif($reportType === 'pengeluaran')
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pengeluaran</th>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Kategori</th>
                            <th class="px-3 py-2.5 text-left">Keterangan</th>
                            <th class="px-3 py-2.5 text-right">Nominal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($expenses as $e)
                            <tr>
                                <td class="px-3 py-2.5 font-bold">{{ $e->expense_number }}</td>
                                <td class="px-3 py-2.5">{{ $e->expense_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-2.5">{{ $expenseCategoryLabels[$e->category] ?? ucfirst(str_replace('_', ' ', (string) $e->category)) }}</td>
                                <td class="px-3 py-2.5 font-semibold">{{ $e->title }}</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp{{ number_format((float) $e->amount, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif($reportType === 'pembayaran')
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Pembayaran</th>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-left">Jenis &amp; Metode</th>
                            <th class="px-3 py-2.5 text-right">Nominal</th>
                            <th class="px-3 py-2.5 text-center">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($payments as $pay)
                            <tr>
                                <td class="px-3 py-2.5 font-bold">{{ $pay->payment_number }}</td>
                                <td class="px-3 py-2.5">
                                    @if($pay->order)
                                        <a href="{{ route('owner.orders.show', $pay->order->id) }}" class="font-semibold text-warm-brown underline underline-offset-2 hover:text-terracotta">
                                            {{ $pay->order->order_number }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 uppercase text-xs font-bold">{{ $pay->transaction_type }} / {{ $pay->payment_method }}</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp{{ number_format((float) $pay->amount, 0, ',', '.') }}</td>
                                <td class="px-3 py-2.5 text-center"><x-status-badge :status="$pay->verification_status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-600">Tidak ada data pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @elseif($reportType === 'refund')
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">No. Refund</th>
                            <th class="px-3 py-2.5 text-left">No. Pesanan</th>
                            <th class="px-3 py-2.5 text-center">Batal H-</th>
                            <th class="px-3 py-2.5 text-right">DP Dibayar</th>
                            <th class="px-3 py-2.5 text-right">Nominal Refund</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($refunds as $ref)
                            <tr>
                                <td class="px-3 py-2.5 font-bold">{{ $ref->refund_number }}</td>
                                <td class="px-3 py-2.5">
                                    @if($ref->order)
                                        <a href="{{ route('owner.orders.show', $ref->order->id) }}" class="font-semibold text-warm-brown underline underline-offset-2 hover:text-terracotta">
                                            {{ $ref->order->order_number }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-3 py-2.5 text-center">H-{{ $ref->days_before_delivery }}</td>
                                <td class="px-3 py-2.5 text-right tabular-nums">Rp{{ number_format((float) $ref->dp_paid_amount, 0, ',', '.') }}</td>
                                <td class="px-3 py-2.5 text-right font-extrabold tabular-nums">Rp{{ number_format((float) $ref->refund_amount, 0, ',', '.') }}</td>
                                <td class="px-3 py-2.5 text-center"><x-status-badge :status="$ref->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-slate-600">Tidak ada data refund.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                        <tr>
                            <th class="px-3 py-2.5 text-left">Tanggal</th>
                            <th class="px-3 py-2.5 text-left">Judul Tugas</th>
                            <th class="px-3 py-2.5 text-left">Karyawan</th>
                            <th class="px-3 py-2.5 text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($employeeTasks as $t)
                            <tr>
                                <td class="px-3 py-2.5">{{ $t->task_date->format('d/m/Y') }}</td>
                                <td class="px-3 py-2.5 font-bold">{{ $t->title }}</td>
                                <td class="px-3 py-2.5">{{ $t->assignee?->name }}</td>
                                <td class="px-3 py-2.5 text-center"><x-status-badge :status="$t->status" /></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-6 text-center text-slate-600">Tidak ada data tugas karyawan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-dashboard-layout>
