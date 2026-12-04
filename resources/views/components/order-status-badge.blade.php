{{--
    Komponen: order-status-badge
    Kegunaan: Menampilkan badge warna-warni untuk status pesanan
    Penggunaan: <x-order-status-badge :status="$order->status" />
--}}
@props(['status'])

@php
    $labels = [
        'waiting_payment'      => 'Menunggu Pembayaran',
        'waiting_verification' => 'Menunggu Verifikasi',
        'waiting_lunas'        => 'Menunggu Pelunasan',
        'production'           => 'Dalam Produksi',
        'packing'              => 'Packing',
        'shipped'              => 'Dikirim',
        'completed'            => 'Selesai',
        'cancelled'            => 'Dibatalkan',
    ];

    $classes = [
        'waiting_payment'      => 'bg-yellow-500/10 text-yellow-400 border-yellow-500/20',
        'waiting_verification' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
        'waiting_lunas'        => 'bg-orange-500/10 text-orange-400 border-orange-500/20',
        'production'           => 'bg-purple-500/10 text-purple-400 border-purple-500/20',
        'packing'              => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20',
        'shipped'              => 'bg-cyan-500/10 text-cyan-400 border-cyan-500/20',
        'completed'            => 'bg-green-500/10 text-green-400 border-green-500/20',
        'cancelled'            => 'bg-red-500/10 text-red-400 border-red-500/20',
    ];

    $label = $labels[$status] ?? $status;
    $class = $classes[$status] ?? 'bg-white/5 text-white/60 border-white/10';
@endphp

<span class="inline-flex items-center px-2.5 py-1 text-xs font-medium border rounded {{ $class }}">
    {{ $label }}
</span>
