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

    $label = $labels[$status] ?? $status;
    $class = match ($status) {
        'waiting_payment', 'waiting_lunas' => 'badge-amber',
        'waiting_verification', 'production', 'packing', 'shipped' => 'badge-blue',
        'completed' => 'badge-green',
        'cancelled' => 'badge-red',
        default => 'badge-slate',
    };
@endphp

<span class="{{ $class }}">
    {{ $label }}
</span>
