@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Selamat datang, ' . auth()->user()->name)

@section('content')
{{-- Stats Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['label' => 'Pesanan Aktif',          'value' => $stats['active'],               'color' => 'blue',   'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['label' => 'Menunggu Verifikasi',    'value' => $stats['waiting_verification'],  'color' => 'yellow', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Menunggu Pelunasan',     'value' => $stats['waiting_lunas'],         'color' => 'red',    'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z'],
            ['label' => 'Pesanan Selesai',        'value' => $stats['completed'],             'color' => 'green',  'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];
        $colorMap = [
            'blue'   => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
            'yellow' => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
            'red'    => 'bg-red-500/10 text-red-400 border-red-500/20',
            'green'  => 'bg-green-500/10 text-green-400 border-green-500/20',
        ];
    @endphp

    @foreach($cards as $card)
        <div class="bg-zinc-900 border border-white/10 p-5 rounded-lg">
            <div class="flex items-start justify-between mb-3">
                <div class="w-10 h-10 rounded-lg border {{ $colorMap[$card['color']] }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/>
                    </svg>
                </div>
            </div>
            <div class="font-bebas text-4xl text-white tracking-wider">{{ $card['value'] }}</div>
            <p class="text-white/40 text-xs mt-1">{{ $card['label'] }}</p>
        </div>
    @endforeach
</div>

{{-- Recent Orders --}}
<div class="bg-zinc-900 border border-white/10 rounded-lg mb-8">
    <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
        <h2 class="font-semibold text-white">Pesanan Terbaru</h2>
        <a href="{{ route('user.orders.index') }}" class="text-white/40 hover:text-white text-xs transition">Lihat Semua →</a>
    </div>

    @if($recentOrders->isEmpty())
        <div class="py-12 text-center text-white/30">
            <p class="text-sm">Belum ada pesanan.</p>
            <a href="{{ route('shop.index') }}" class="inline-block mt-4 text-red-400 hover:text-red-300 text-sm transition">Mulai Belanja →</a>
        </div>
    @else
        <div class="divide-y divide-white/5">
            @foreach($recentOrders as $order)
                <div class="flex items-center justify-between px-6 py-4 hover:bg-white/2 transition">
                    <div class="min-w-0 flex-1">
                        <p class="text-white font-medium text-sm font-mono">{{ $order->invoice }}</p>
                        <p class="text-white/40 text-xs mt-0.5">
                            {{ $order->items->count() }} item · {{ $order->created_at->format('d M Y') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-4 ml-4">
                        <span class="text-white font-medium text-sm">{{ $order->formatted_total }}</span>
                        <span class="px-2.5 py-1 rounded text-xs font-medium border
                            {{ $order->status_color === 'green'  ? 'bg-green-500/10 text-green-400 border-green-500/20'  : '' }}
                            {{ $order->status_color === 'red'    ? 'bg-red-500/10 text-red-400 border-red-500/20'        : '' }}
                            {{ $order->status_color === 'yellow' ? 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20' : '' }}
                            {{ $order->status_color === 'blue'   ? 'bg-blue-500/10 text-blue-400 border-blue-500/20'    : '' }}
                            {{ !in_array($order->status_color, ['green','red','yellow','blue']) ? 'bg-white/5 text-white/60 border-white/10' : '' }}
                        ">
                            {{ $order->status_label }}
                        </span>
                        <a href="{{ route('user.orders.show', $order) }}"
                           class="text-white/40 hover:text-white text-xs transition">Detail →</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

{{-- Notifications --}}
@if($notifications->isNotEmpty())
    <div class="bg-zinc-900 border border-white/10 rounded-lg">
        <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
            <h2 class="font-semibold text-white">Notifikasi Terbaru</h2>
            <a href="{{ route('user.notifications') }}" class="text-white/40 hover:text-white text-xs transition">Lihat Semua →</a>
        </div>
        <div class="divide-y divide-white/5">
            @foreach($notifications as $notif)
                <div class="flex items-start gap-3 px-6 py-4 {{ !$notif->is_read ? 'bg-red-600/5' : '' }}">
                    <div class="w-8 h-8 rounded-full bg-zinc-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-white text-sm font-medium">{{ $notif->title }}</p>
                        <p class="text-white/50 text-xs mt-0.5">{{ $notif->message }}</p>
                        <p class="text-white/20 text-xs mt-1">{{ $notif->created_at->diffForHumans() }}</p>
                    </div>
                    @if(!$notif->is_read)
                        <div class="w-2 h-2 bg-red-500 rounded-full mt-2 flex-shrink-0"></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
