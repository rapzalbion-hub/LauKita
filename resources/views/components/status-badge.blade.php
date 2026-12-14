@props(['status' => 'menunggu_dp', 'label' => null])

@php
    $text = $label ?? match($status) {
        'pesanan_dibuat' => 'Pesanan dibuat',
        'menunggu_dp', 'belum_bayar', 'dp_menunggu_verifikasi', 'pending' => 'Menunggu DP',
        'dp_diverifikasi' => 'Dikonfirmasi (Siap Masak)',
        'dp_terverifikasi' => 'DP terverifikasi',
        'dikonfirmasi', 'tersedia', 'verified', 'completed', 'selesai', 'lunas' => match($status) {
            'dikonfirmasi' => 'Dikonfirmasi',
            'tersedia' => 'Tersedia',
            'lunas' => 'Lunas',
            default => 'Selesai',
        },
        'dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'dalam_proses', 'sebagian_dibayar' => match($status) {
            'packing' => 'Packing',
            'siap_dikirim' => 'Siap dikirim',
            'dalam_pengiriman' => 'Pengiriman',
            'sebagian_dibayar' => 'Sebagian dibayar',
            default => 'Produksi',
        },
        'dibatalkan', 'ditolak', 'rejected', 'perlu_dibeli', 'merah' => match($status) {
            'perlu_dibeli' => 'Perlu dibeli',
            'ditolak', 'rejected' => 'Ditolak',
            default => 'Dibatalkan',
        },
        default => ucfirst(str_replace('_', ' ', (string) $status)),
    };

    $badgeClass = match($status) {
        'pesanan_dibuat', 'menunggu_dp', 'belum_bayar', 'dp_menunggu_verifikasi', 'pending', 'kuning', 'ditugaskan_belanja' => 'badge-amber',
        'dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'dalam_proses', 'sebagian_dibayar' => 'badge-blue',
        'dp_diverifikasi', 'dp_terverifikasi', 'dikonfirmasi', 'selesai', 'lunas', 'tersedia', 'sudah_dibeli', 'verified', 'completed', 'hijau' => 'badge-green',
        'dibatalkan', 'ditolak', 'rejected', 'perlu_dibeli', 'merah', 'refund_sebagian', 'refund_penuh' => 'badge-red',
        default => 'badge-slate',
    };
@endphp

<span {{ $attributes->merge(['class' => $badgeClass]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    <span>{{ $text }}</span>
</span>
