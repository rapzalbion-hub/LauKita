<x-dashboard-layout title="Administrasi Pesanan dan Pembayaran" role="karyawan">
    <div class="space-y-6 p-4 sm:p-6">
        <header><p class="text-sm font-semibold text-terracotta-700">Admin Pesanan dan Pembayaran</p><h1 class="text-2xl font-extrabold">Pesanan & Pembayaran</h1></header>
        @if(session('success'))<div class="rounded-lg bg-emerald-50 p-3 text-emerald-800">{{ session('success') }}</div>@endif
        <section class="card-surface p-4"><h2 class="mb-3 text-lg font-bold">Bukti pembayaran menunggu verifikasi</h2>
            <div class="space-y-3">
                @forelse($pendingPayments as $payment)
                    <article class="rounded-xl border border-slate-200 p-4"><div class="flex flex-wrap justify-between gap-3"><div><a class="font-bold text-terracotta-800" href="{{ route('employee.admin.orders.show', $payment->order) }}">{{ $payment->order->order_number }}</a><p>{{ $payment->order->customer_name }} · {{ ucfirst($payment->transaction_type) }} · Rp{{ number_format($payment->amount,0,',','.') }}</p></div>
                    @if($payment->proof_path)<a class="btn-forest-outline" target="_blank" rel="noopener" href="{{ asset('storage/'.$payment->proof_path) }}">Lihat bukti</a>@endif</div>
                    <div class="mt-3 flex flex-wrap gap-2"><form method="POST" action="{{ route('employee.admin.payments.verify',$payment) }}">@csrf<input type="hidden" name="action" value="approve"><button class="btn-forest">Verifikasi pembayaran</button></form>
                    <form method="POST" action="{{ route('employee.admin.payments.verify',$payment) }}" class="flex flex-wrap gap-2">@csrf<input type="hidden" name="action" value="reject"><input name="notes" required minlength="5" maxlength="500" class="input-catering" placeholder="Alasan penolakan"><button class="btn-forest-outline">Tolak bukti</button></form></div></article>
                @empty<p class="text-slate-600">Tidak ada bukti pembayaran yang menunggu verifikasi.</p>@endforelse
            </div>
        </section>
        <section class="card-surface p-4"><h2 class="mb-3 text-lg font-bold">Daftar pesanan</h2>
            <form method="GET" class="mb-4 flex flex-wrap gap-2"><input name="q" value="{{ request('q') }}" class="input-catering" placeholder="Cari nomor, nama, WhatsApp"><select name="status" class="input-catering"><option value="">Semua status</option>@foreach($statusLabels as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select><button class="btn-forest-outline">Filter</button></form>
            <div class="overflow-x-auto"><table class="w-full min-w-[780px] text-left text-sm"><thead><tr class="border-b text-slate-600"><th class="p-3">Pesanan</th><th class="p-3">Pelanggan</th><th class="p-3">Pengiriman</th><th class="p-3">Total</th><th class="p-3">Status</th><th class="p-3"></th></tr></thead><tbody>
            @foreach($orders as $order)<tr class="border-b border-slate-100"><td class="p-3 font-bold">{{ $order->order_number }}</td><td class="p-3">{{ $order->customer_name }}<br>{{ $order->customer_whatsapp }}</td><td class="p-3">{{ $order->delivery_date->format('d M Y') }}<br>{{ $order->total_boxes }} box</td><td class="p-3">Rp{{ number_format($order->total_amount,0,',','.') }}<br><span class="text-xs text-slate-500">Sisa Rp{{ number_format($order->remaining_amount,0,',','.') }}</span></td><td class="p-3">{{ $order->status_label }}<br>{{ $order->payment_status_label }}</td><td class="p-3"><a class="btn-forest-outline" href="{{ route('employee.admin.orders.show',$order) }}">Detail</a></td></tr>@endforeach
            </tbody></table></div>{{ $orders->links() }}
        </section>
    </div>
</x-dashboard-layout>
