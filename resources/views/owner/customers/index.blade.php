<x-dashboard-layout title="Manajemen Pelanggan" subtitle="Database pelanggan katering, nomor WhatsApp, alamat pengiriman, dan total transaksi.">
    <div class="card-surface overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Daftar Pelanggan Terdaftar</h2>
            <form method="GET" action="{{ route('owner.customers.index') }}" class="flex w-full items-center gap-2 sm:w-auto">
                <label for="customer-search-q" class="sr-only">Cari nama, WhatsApp, atau alamat pelanggan</label>
                <input type="search"
                       id="customer-search-q"
                       name="q"
                       value="{{ $search ?? request('q') }}"
                       placeholder="Cari nama, WA, atau alamat..."
                       class="input-catering min-w-0 flex-1 py-2 text-xs sm:w-64 sm:flex-none">
                <button type="submit" class="btn-forest shrink-0 px-3.5 py-2 text-xs">Cari</button>
                @if(filled($search ?? request('q')))
                    <a href="{{ route('owner.customers.index') }}" class="btn-neutral shrink-0 px-3 py-2 text-xs">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-200 bg-slate-50 text-xs font-bold uppercase text-slate-700">
                    <tr>
                        <th class="px-4 py-3 text-left">Nama Pelanggan</th>
                        <th class="px-4 py-3 text-left">WhatsApp &amp; Email</th>
                        <th class="px-4 py-3 text-left">Area &amp; Alamat</th>
                        <th class="px-4 py-3 text-center">Jumlah Order</th>
                        <th class="px-4 py-3 text-right">Total Nilai Pesanan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $cust)
                        @php
                            $waClean = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $cust->whatsapp));
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5 font-extrabold text-slate-900">{{ $cust->name }}</td>
                            <td class="px-4 py-3.5">
                                <span class="block font-bold text-slate-800 tabular-nums">{{ $cust->whatsapp }}</span>
                                <span class="block text-xs text-slate-500">{{ $cust->email ?? '-' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="block text-xs font-bold text-forest-800">{{ $cust->area_name }}</span>
                                <span class="block text-xs text-slate-600">{{ $cust->address }}</span>
                            </td>
                            <td class="px-4 py-3.5 text-center font-extrabold tabular-nums">{{ $cust->orders_count }}</td>
                            <td class="px-4 py-3.5 text-right font-extrabold text-forest-800 tabular-nums">
                                Rp{{ number_format((float) ($cust->orders_sum_total_amount ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('owner.orders.index', ['q' => $cust->whatsapp]) }}" class="btn-forest-outline px-3 py-1.5 text-xs">
                                        Lihat Pesanan
                                    </a>
                                    @if($waClean)
                                        <a href="https://wa.me/{{ $waClean }}" target="_blank" rel="noopener noreferrer" class="btn-neutral px-3 py-1.5 text-xs">
                                            <x-icon name="phone" class="h-3.5 w-3.5" />
                                            <span>WA</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-slate-600">
                                {{ filled($search ?? request('q')) ? 'Tidak ada pelanggan yang cocok dengan pencarian Anda.' : 'Belum ada data pelanggan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-slate-200 px-4 py-3">
            {{ $customers->links() }}
        </div>
    </div>
</x-dashboard-layout>
