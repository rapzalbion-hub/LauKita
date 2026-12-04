@extends('layouts.dashboard')
@section('title', 'Pesanan Saya')
@section('page-title', 'Pesanan Saya')

@section('content')
{{-- Filter --}}
<div class="flex flex-wrap gap-2 mb-6">
    @php
        $statuses = ['', 'waiting_payment', 'waiting_verification', 'waiting_lunas', 'production', 'shipped', 'completed', 'cancelled'];
        $labels   = ['Semua', 'Menunggu Bayar', 'Verifikasi', 'Pelunasan', 'Produksi', 'Dikirim', 'Selesai', 'Dibatalkan'];
    @endphp
    @foreach($statuses as $i => $s)
        <a href="{{ route('user.orders.index', $s ? ['status' => $s] : []) }}"
           class="px-4 py-2 text-xs font-medium border transition
                  {{ request('status', '') === $s
                     ? 'bg-red-600 border-red-600 text-white'
                     : 'border-white/20 text-white/60 hover:border-white hover:text-white' }}">
            {{ $labels[$i] }}
        </a>
    @endforeach
</div>

{{-- Orders --}}
@if($orders->isEmpty())
    <div class="bg-zinc-900 border border-white/10 rounded-lg py-16 text-center">
        <p class="text-white/30 text-sm mb-4">Tidak ada pesanan ditemukan.</p>
        <a href="{{ route('shop.index') }}" class="text-red-400 hover:text-red-300 text-sm transition">Mulai Belanja →</a>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            <div class="bg-zinc-900 border border-white/10 rounded-lg overflow-hidden hover:border-white/20 transition">
                {{-- Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between px-5 py-4 border-b border-white/10 gap-3">
                    <div>
                        <p class="font-mono text-white font-semibold text-sm">{{ $order->invoice }}</p>
                        <p class="text-white/40 text-xs mt-0.5">{{ $order->created_at->format('d M Y H:i') }}</p>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="px-2.5 py-1 text-xs font-medium rounded border
                            bg-{{ $order->status_color }}-500/10 text-{{ $order->status_color }}-400 border-{{ $order->status_color }}-500/20">
                            {{ $order->status_label }}
                        </span>
                        <a href="{{ route('user.orders.show', $order) }}"
                           class="text-white/40 hover:text-white text-xs transition border-b border-white/20 pb-px">
                            Detail
                        </a>
                    </div>
                </div>

                {{-- Items --}}
                <div class="px-5 py-4">
                    @foreach($order->items->take(2) as $item)
                        <div class="flex items-center gap-3 {{ !$loop->last ? 'mb-2' : '' }}">
                            <div class="w-10 h-10 bg-zinc-800 flex-shrink-0 overflow-hidden rounded">
                                @if($item->product?->thumbnail)
                                    <img src="{{ $item->product->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-white text-xs font-medium truncate">{{ $item->product_name }}</p>
                                <p class="text-white/40 text-xs">{{ $item->variant_size }} / {{ $item->variant_color }} × {{ $item->quantity }}</p>
                            </div>
                        </div>
                    @endforeach
                    @if($order->items->count() > 2)
                        <p class="text-white/30 text-xs mt-2">+{{ $order->items->count() - 2 }} produk lainnya</p>
                    @endif
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between px-5 py-3 bg-black/20 border-t border-white/5">
                    <div class="text-xs">
                        <span class="text-white/40">Tipe: </span>
                        <span class="text-white">{{ $order->payment_type === 'dp' ? 'Down Payment' : 'Bayar Penuh' }}</span>
                    </div>
                    <div class="flex items-center gap-4">
                        @if($order->canUploadPayment())
                            <a href="{{ route('checkout.payment', $order) }}"
                               class="text-red-400 hover:text-red-300 text-xs transition">Upload Bukti →</a>
                        @endif
                        <span class="text-white font-bold text-sm">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
@endif
@endsection
