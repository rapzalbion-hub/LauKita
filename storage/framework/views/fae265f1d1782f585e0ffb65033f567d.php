
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['status']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['status']); ?>
<?php foreach (array_filter((['status']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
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
?>

<span class="<?php echo e($class); ?>">
    <?php echo e($label); ?>

</span>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\order-status-badge.blade.php ENDPATH**/ ?>