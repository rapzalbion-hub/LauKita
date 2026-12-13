<x-dashboard-layout title="Manajemen Pesanan" subtitle="Verifikasi DP, konfirmasi jadwal produksi, dan cetak nota pesanan.">
    <x-slot:headerActions>
        <a href="{{ route('owner.orders.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="btn-forest-outline text-xs py-2 px-3.5">
            <x-icon name="download" class="h-4 w-4" />
            <span>Export CSV</span>
        </a>
    </x-slot:headerActions>

    <!-- Search & Filter Bar sesuai Prototype Manajemen Pesanan -->
    <div class="card-surface p-4 sm:p-5">
        <form method="GET" action="{{ route('owner.orders.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-12">
            <div class="sm:col-span-4">
                <label for="search-q" class="sr-only">Cari nama atau nomor pesanan</label>
                <input type="search" id="search-q" name="q" value="{{ request('q') }}" placeholder="Cari nama / nomor pesanan..." class="input-catering">
            </div>

            <div class="sm:col-span-3">
                <label for="filter-status" class="sr-only">Filter Status</label>
                <select id="filter-status" name="status" class="input-catering">
                    <option value="semua">Semua Status Pesanan</option>
                    @foreach(\App\Models\Order::statusLabels() as $code => $label)
                        <option value="{{ $code }}" @selected(request('status') === $code)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-2">
                <label for="filter-date" class="sr-only">Tanggal Pengiriman</label>
                <input type="date" id="filter-date" name="delivery_date" value="{{ request('delivery_date') }}" class="input-catering">
            </div>

            <div class="sm:col-span-2">
                <label for="filter-product" class="sr-only">Produk</label>
                <select id="filter-product" name="product_id" class="input-catering">
                    <option value="">Semua Paket</option>
                    @foreach($products as $prod)
                        <option value="{{ $prod->id }}" @selected((int) request('product_id') === $prod->id)>{{ $prod->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-1">
                <button type="submit" class="btn-forest w-full px-3">Filter</button>
            </div>
        </form>

        <!-- 4 Kartu Ringkasan Status sesuai Prototype Manajemen Pesanan -->
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                <span class="block text-xs font-bold text-slate-600">Total Order</span>
                <span class="mt-1 block text-2xl font-extrabold text-slate-900 tabular-nums">{{ $counts['total'] }}</span>
            </div>
            <div class="rounded-xl border border-amber-300 bg-amber-50/50 p-3.5">
                <span class="block text-xs font-bold text-amber-900">Menunggu DP</span>
                <span class="mt-1 block text-2xl font-extrabold text-red-700 tabular-nums">{{ $counts['menunggu_dp'] }}</span>
            </div>
            <div class="rounded-xl border border-sky-200 bg-sky-50/50 p-3.5">
                <span class="block text-xs font-bold text-sky-900">Produksi</span>
                <span class="mt-1 block text-2xl font-extrabold text-sky-900 tabular-nums">{{ $counts['produksi'] }}</span>
            </div>
            <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-3.5">
                <span class="block text-xs font-bold text-emerald-900">Selesai</span>
                <span class="mt-1 block text-2xl font-extrabold text-forest-800 tabular-nums">{{ $counts['selesai'] }}</span>
            </div>
        </div>

        <!-- Quick Pill Filter Tabs (Semua | Bukti Bayar Pending | Menunggu | Dikonfirmasi | Produksi | Selesai) -->
        <div class="mt-4 flex flex-wrap items-center gap-2">
            @foreach([
                'semua' => 'Semua',
                'pending_payment' => 'Bukti Bayar Pending',
                'menunggu' => 'Menunggu',
                'dikonfirmasi' => 'Dikonfirmasi',
                'produksi' => 'Produksi',
                'selesai' => 'Selesai',
            ] as $tabKey => $tabLabel)
                <a href="{{ route('owner.orders.index', ['status' => $tabKey]) }}"
                   class="inline-flex min-h-11 items-center gap-1.5 rounded-full px-4 py-1.5 text-xs font-bold transition-colors {{ $activeTab === $tabKey ? 'bg-forest-700 text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    <span>{{ $tabLabel }}</span>
                    @if($tabKey === 'pending_payment' && ($counts['pending_payments'] ?? 0) > 0)
                        <span class="inline-flex min-w-5 items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] font-extrabold tabular-nums {{ $activeTab === $tabKey ? 'bg-white text-forest-800' : 'bg-orange-600 text-white' }}">
                            {{ $counts['pending_payments'] }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>
    </div>

    <!-- Tabel Pesanan sesuai Prototype Manajemen Pesanan -->
    <div class="mt-5 card-surface overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-700">
                    <tr>
                        <th class="px-4 py-3.5">No. Order</th>
                        <th class="px-4 py-3.5">Pelanggan</th>
                        <th class="px-4 py-3.5">Tanggal Kirim</th>
                        <th class="px-4 py-3.5">Paket &amp; Jumlah</th>
                        <th class="px-4 py-3.5">Total &amp; DP</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-4 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-cream-50/70">
                            <td class="px-4 py-3.5 font-extrabold text-slate-900 whitespace-nowrap">
                                <a href="{{ route('owner.orders.show', $order->id) }}" class="hover:text-forest-800 underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block font-bold text-slate-900">{{ $order->customer_name }}</span>
                                <span class="block text-xs text-slate-600 tabular-nums">{{ $order->customer_whatsapp }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap font-semibold text-slate-800">
                                {{ $order->delivery_date->translatedFormat('d M Y') }}
                                <span class="block text-xs text-slate-500">{{ $order->delivery_time }} WIB</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block font-semibold text-slate-900">
                                    {{ $order->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ') }}
                                </span>
                                <span class="block text-xs text-slate-600 tabular-nums">Total: {{ $order->total_boxes }} box</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap tabular-nums">
                                <span class="block font-extrabold text-slate-900">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
                                <span class="block text-xs text-forest-800 font-semibold">Dibayar: Rp{{ number_format((float) $order->paid_amount, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <div class="flex flex-col items-start gap-1">
                                    <x-status-badge :status="$order->status" :label="$order->status_label" />
                                    <span class="text-[11px] font-semibold text-slate-600">{{ $order->payment_status_label }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <a href="{{ route('owner.orders.show', $order->id) }}" class="btn-forest-outline px-3 py-1.5 text-xs">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-10 text-center">
                                <p class="text-base font-bold text-slate-900">Tidak ada pesanan yang ditemukan.</p>
                                <p class="mt-1 text-xs text-slate-600">Ubah filter pencarian atau buat pesanan baru melalui halaman pelanggan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            {{ $orders->links() }}
        </div>
    </div>
</x-dashboard-layout>
