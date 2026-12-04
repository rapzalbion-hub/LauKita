<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['code' => 'PKT-A', 'name' => 'Menu AyamQu', 'class' => 'h-44 w-full', 'photoPath' => null]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['code' => 'PKT-A', 'name' => 'Menu AyamQu', 'class' => 'h-44 w-full', 'photoPath' => null]); ?>
<?php foreach (array_filter((['code' => 'PKT-A', 'name' => 'Menu AyamQu', 'class' => 'h-44 w-full', 'photoPath' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    $upperCode = strtoupper((string) $code);
    $lowerName = strtolower((string) $name);

    if ($photoPath && str_starts_with($photoPath, 'images/')) {
        $imgSrc = asset($photoPath);
    } elseif ($photoPath) {
        $imgSrc = asset('storage/' . $photoPath);
    } elseif (str_contains($upperCode, 'HERO') || str_contains($lowerName, 'hidangan utama')) {
        $imgSrc = asset('images/hero-banner.webp');
    } elseif (str_contains($upperCode, 'TMP-BESAR') || str_contains($lowerName, 'tumpeng besar')) {
        $imgSrc = asset('images/tumpeng-besar.webp');
    } elseif (str_contains($upperCode, 'TMP') || str_contains($lowerName, 'tumpeng')) {
        $imgSrc = asset('images/tumpeng-mini.webp');
    } elseif (str_contains($upperCode, 'PKT-C') || str_contains($lowerName, 'paket c')) {
        $imgSrc = asset('images/paket-c.webp');
    } elseif (str_contains($upperCode, 'PKT-B') || str_contains($lowerName, 'paket b')) {
        $imgSrc = asset('images/paket-b.webp');
    } else {
        $imgSrc = asset('images/paket-a.webp');
    }
?>

<div <?php echo e($attributes->merge(['class' => "relative overflow-hidden bg-cream-100 flex items-center justify-center {$class}"])); ?>>
    <img src="<?php echo e($imgSrc); ?>"
         alt="Foto <?php echo e($name); ?>"
         width="400"
         height="280"
         loading="lazy"
         class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
</div>
<?php /**PATH C:\PROJECT\Katering\resources\views/components/food-illustration.blade.php ENDPATH**/ ?>