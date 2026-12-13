<x-customer-layout title="Riwayat Pesanan Saya">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold text-slate-900">Riwayat Pesanan Saya</h1>
                <p class="mt-1 text-sm text-slate-600">Daftar seluruh pesanan katering yang terhubung dengan akun Anda.</p>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn-forest min-h-11 justify-center">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Buat Pesanan Baru</span>
            </a>
        </div>

        <div class="mt-6 space-y-4">
            @forelse($orders as $order)
                <div class="card-surface p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="break-all text-base font-extrabold text-slate-900">{{ $order->order_number }}</span>
                            <x-status-badge :status="$order->status" :label="$order->status_label" />
                            <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                        </div>
                        <p class="mt-1 text-xs text-slate-600">
                            Tanggal Kirim: <strong>{{ $order->delivery_date->translatedFormat('d M Y') }}</strong> |
                            Menu: {{ $order->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ') }}
                        </p>
                        <p class="mt-1 text-sm font-extrabold text-forest-800 tabular-nums">
                            Total: Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                            (DP: Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }} | Dibayar: Rp{{ number_format((float) $order->paid_amount, 0, ',', '.') }})
                        </p>
                    </div>

                    <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                        @if($order->remaining_amount > 0 && !in_array($order->status, ['dibatalkan', 'ditolak'], true))
                            <a href="{{ route('payment.show', $order->order_number) }}" class="btn-forest min-h-11 justify-center px-3.5 py-2 text-xs">
                                Bayar / Upload Bukti
                            </a>
                        @endif
                        <a href="{{ route('customer.orders.invoice', ['orderNumber' => $order->order_number]) }}" class="btn-neutral min-h-11 justify-center px-3.5 py-2 text-xs">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Invoice PDF</span>
                        </a>
                        <a href="{{ route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $order->customer_whatsapp]) }}" class="btn-forest-outline min-h-11 justify-center px-3.5 py-2 text-xs">
                            Detail &amp; Tracking
                        </a>
                    </div>
                </div>
            @empty
                <div class="card-surface p-10 text-center">
                    <p class="text-base font-bold text-slate-900">Belum ada riwayat pesanan pada akun ini.</p>
                    <p class="mt-1 text-sm text-slate-600">Mulai buat pesanan katering untuk acara Anda atau lacak dengan nomor pesanan.</p>
                    <div class="mt-4 flex flex-col justify-center gap-3 sm:flex-row">
                        <a href="{{ route('checkout.index') }}" class="btn-forest min-h-11 justify-center">Pesan Sekarang</a>
                        <a href="{{ route('tracking.index') }}" class="btn-forest-outline min-h-11 justify-center">Lacak Nomor Pesanan</a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $orders->links() }}
        </div>
    </div>
</x-customer-layout>
