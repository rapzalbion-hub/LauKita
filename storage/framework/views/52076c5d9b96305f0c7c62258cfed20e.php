<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['status' => 'menunggu_dp', 'label' => null]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['status' => 'menunggu_dp', 'label' => null]); ?>
<?php foreach (array_filter((['status' => 'menunggu_dp', 'label' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $text = $label ?? match($status) {
        'pesanan_dibuat' => 'Pesanan dibuat',
        'menunggu_dp', 'belum_bayar', 'dp_menunggu_verifikasi', 'pending' => 'Menunggu DP',
        'dp_diverifikasi', 'dp_terverifikasi' => 'DP diterima',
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
?>

<span <?php echo e($attributes->merge(['class' => $badgeClass])); ?>>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    <span><?php echo e($text); ?></span>
</span>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\status-badge.blade.php ENDPATH**/ ?>