<x-dashboard-layout title="Manajemen Pelanggan" subtitle="Database pelanggan katering, nomor WhatsApp, alamat pengiriman, dan total transaksi.">
    <div class="card-surface overflow-hidden">
        <div class="border-b border-slate-200 px-5 py-4 flex items-center justify-between">
            <h2 class="text-base font-extrabold text-slate-900">Daftar Pelanggan Terdaftar</h2>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($customers as $cust)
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-slate-600">Belum ada data pelanggan.</td>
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
