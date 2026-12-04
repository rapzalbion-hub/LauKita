@extends('layouts.dashboard')
@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')
@section('page-subtitle', $order->invoice)

@section('content')
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- LEFT: Main info --}}
    <div class="xl:col-span-2 space-y-6">

        {{-- Status Timeline --}}
        <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
            <h2 class="font-semibold text-white mb-6">Status Pesanan</h2>
            <div class="relative">
                {{-- Vertical line --}}
                <div class="absolute left-4 top-4 bottom-4 w-px bg-white/10"></div>
                <div class="space-y-6">
                    @foreach($timeline as $step)
                        <div class="flex items-start gap-4 relative">
                            {{-- Icon --}}
                            <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 relative z-10
                                {{ $step['done']   ? 'bg-green-500 border-2 border-green-400' : '' }}
                                {{ $step['active'] ? 'bg-red-600 border-2 border-red-400 ring-4 ring-red-600/20' : '' }}
                                {{ $step['pending'] ? 'bg-zinc-800 border-2 border-white/10' : '' }}">
                                @if($step['done'])
                                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                @elseif($step['active'])
                                    <div class="w-2 h-2 bg-white rounded-full"></div>
                                @else
                                    <div class="w-2 h-2 bg-white/20 rounded-full"></div>
                                @endif
                            </div>
                            <div class="pt-1">
                                <p class="font-medium text-sm {{ $step['active'] ? 'text-white' : ($step['done'] ? 'text-green-400' : 'text-white/30') }}">
                                    {{ $step['label'] }}
                                </p>
                                @if($step['active'])
                                    <p class="text-white/40 text-xs mt-0.5">Status saat ini</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Order Items --}}
        <div class="bg-zinc-900 border border-white/10 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10">
                <h2 class="font-semibold text-white">Item Pesanan</h2>
            </div>
            <div class="divide-y divide-white/5">
                @foreach($order->items as $item)
                    <div class="flex items-center gap-4 px-6 py-4">
                        <div class="w-14 h-14 bg-zinc-800 rounded overflow-hidden flex-shrink-0">
                            @if($item->product?->thumbnail)
                                <img src="{{ $item->product->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-white font-medium text-sm">{{ $item->product_name }}</p>
                            <p class="text-white/40 text-xs">{{ $item->variant_size }} / {{ $item->variant_color }}</p>
                            <p class="text-white/40 text-xs mt-0.5">× {{ $item->quantity }} × {{ $item->formatted_price }}</p>
                        </div>
                        <span class="text-white font-semibold text-sm">{{ $item->formatted_subtotal }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Shipping Info --}}
        @if($order->status === 'shipped' || $order->tracking_number)
            <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
                <h2 class="font-semibold text-white mb-4">Info Pengiriman</h2>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-white/40 text-xs mb-1">Kurir</p>
                        <p class="text-white">{{ strtoupper($order->courier ?? '-') }}</p>
                    </div>
                    <div>
                        <p class="text-white/40 text-xs mb-1">No. Resi</p>
                        <p class="text-white font-mono">{{ $order->tracking_number ?? '-' }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Payment History --}}
        <div class="bg-zinc-900 border border-white/10 rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-white/10">
                <h2 class="font-semibold text-white">Riwayat Pembayaran</h2>
            </div>

            @if($order->payments->isEmpty())
                <div class="px-6 py-8 text-center text-white/30 text-sm">Belum ada pembayaran.</div>
            @else
                <div class="divide-y divide-white/5">
                    @foreach($order->payments as $payment)
                        <div class="px-6 py-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <div class="flex items-center gap-2 mb-1">
                                        <span class="text-white font-medium text-sm">
                                            {{ $payment->payment_type === 'dp' ? 'Down Payment' : ($payment->payment_type === 'lunas' ? 'Pelunasan' : 'Pembayaran Penuh') }}
                                        </span>
                                        <span class="px-2 py-0.5 text-xs rounded border
                                            {{ $payment->status === 'approved' ? 'bg-green-500/10 text-green-400 border-green-500/20' : '' }}
                                            {{ $payment->status === 'rejected' ? 'bg-red-500/10 text-red-400 border-red-500/20' : '' }}
                                            {{ $payment->status === 'pending'  ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20' : '' }}">
                                            {{ $payment->status_label }}
                                        </span>
                                    </div>
                                    <p class="text-white/40 text-xs">{{ $payment->created_at->format('d M Y H:i') }}</p>
                                    @if($payment->status === 'rejected' && $payment->rejection_reason)
                                        <div class="mt-2 p-3 bg-red-500/10 border border-red-500/20 rounded text-xs text-red-400">
                                            <strong>Alasan ditolak:</strong> {{ $payment->rejection_reason }}
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right flex-shrink-0">
                                    <p class="text-white font-bold">{{ $payment->formatted_amount }}</p>
                                    @if($payment->proof)
                                        <a href="{{ $payment->proof_url }}" target="_blank"
                                           class="text-white/40 hover:text-white text-xs transition">Lihat Bukti →</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Upload new proof if rejected --}}
            @php $lastPayment = $order->payments->first(); @endphp
            @if($lastPayment?->status === 'rejected' || $order->status === 'waiting_payment')
                <div class="px-6 pb-6">
                    <div class="bg-red-500/5 border border-red-500/20 p-4 rounded">
                        <p class="text-red-400 text-sm font-medium mb-3">
                            {{ $lastPayment?->status === 'rejected' ? 'Upload ulang bukti pembayaran:' : 'Belum ada pembayaran, upload bukti bayar:' }}
                        </p>
                        <a href="{{ route('checkout.payment', $order) }}"
                           class="inline-block bg-red-600 hover:bg-red-700 text-white px-5 py-2.5 text-sm font-medium transition">
                            Upload Bukti Pembayaran
                        </a>
                    </div>
                </div>
            @endif

            {{-- Upload pelunasan --}}
            @if($order->status === 'waiting_lunas')
                <div class="px-6 pb-6">
                    <div class="bg-yellow-500/5 border border-yellow-500/20 p-4 rounded">
                        <p class="text-yellow-400 text-sm font-medium mb-1">Selesaikan pelunasan sebelum:</p>
                        <p class="text-white font-bold mb-3">{{ $order->deadline_payment?->format('d M Y') }}</p>
                        <form action="{{ route('user.orders.upload-lunas', $order) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="amount" value="{{ intval($order->remaining_payment) }}">
                            <div class="flex items-center gap-3">
                                <input type="file" name="proof" accept="image/*" required
                                       class="text-white/60 text-xs file:mr-3 file:py-2 file:px-4 file:border file:border-white/20 file:bg-zinc-800 file:text-white file:text-xs file:cursor-pointer">
                                <button type="submit"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-black px-4 py-2 text-sm font-bold transition whitespace-nowrap">
                                    Upload Pelunasan ({{ $order->formatted_remaining }})
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>

    {{-- RIGHT: Summary --}}
    <div class="space-y-6">

        {{-- Order Summary Card --}}
        <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
            <h2 class="font-semibold text-white mb-4">Ringkasan Pesanan</h2>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-white/50">Invoice</span>
                    <span class="text-white font-mono text-xs">{{ $order->invoice }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-white/50">Tipe</span>
                    <span class="text-white">{{ $order->payment_type === 'dp' ? 'Down Payment' : 'Bayar Penuh' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-white/50">Subtotal</span>
                    <span class="text-white">{{ $order->formatted_total }}</span>
                </div>
                @if($order->payment_type === 'dp')
                    <div class="flex justify-between">
                        <span class="text-white/50">DP Dibayar</span>
                        <span class="text-white">{{ $order->formatted_dp }}</span>
                    </div>
                    <div class="flex justify-between border-t border-white/10 pt-3">
                        <span class="text-white font-medium">Sisa Pelunasan</span>
                        <span class="text-red-400 font-bold">{{ $order->formatted_remaining }}</span>
                    </div>
                    @if($order->deadline_payment)
                        <div class="flex justify-between text-xs">
                            <span class="text-white/40">Deadline</span>
                            <span class="text-white/60 {{ $order->isDeadlinePassed() ? 'text-red-400' : '' }}">
                                {{ $order->deadline_payment->format('d M Y') }}
                                {{ $order->isDeadlinePassed() ? '(LEWAT)' : '' }}
                            </span>
                        </div>
                    @endif
                @endif
            </div>
        </div>

        {{-- Shipping Address --}}
        <div class="bg-zinc-900 border border-white/10 rounded-lg p-6">
            <h2 class="font-semibold text-white mb-4">Alamat Pengiriman</h2>
            @php $addr = $order->shipping_address; @endphp
            <div class="text-sm text-white/60 space-y-1">
                <p class="text-white font-medium">{{ $addr['name'] ?? '-' }}</p>
                <p>{{ $addr['phone'] ?? '-' }}</p>
                <p>{{ $addr['address'] ?? '-' }}</p>
                <p>{{ $addr['city'] ?? '' }}, {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="space-y-3">
            <a href="{{ route('user.orders.invoice', $order) }}"
               class="flex items-center justify-center gap-2 w-full border border-white/20 hover:border-white text-white py-3 text-sm font-medium transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Download Invoice PDF
            </a>

            @if($order->status === 'waiting_payment')
                <form action="{{ route('user.orders.cancel', $order) }}" method="POST"
                      onsubmit="return confirm('Yakin ingin membatalkan pesanan?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-full border border-red-600/50 hover:border-red-600 text-red-400 hover:text-red-300 py-3 text-sm font-medium transition">
                        Batalkan Pesanan
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
