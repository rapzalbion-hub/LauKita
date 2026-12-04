
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['type' => null, 'message' => null, 'dismissible' => true]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['type' => null, 'message' => null, 'dismissible' => true]); ?>
<?php foreach (array_filter((['type' => null, 'message' => null, 'dismissible' => true]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
// Auto-detect dari session jika tidak ada props eksplisit
if (!$type && !$message) {
    if (session('success')) { $type = 'success'; $message = session('success'); }
    elseif (session('error'))   { $type = 'error';   $message = session('error'); }
    elseif (session('warning')) { $type = 'warning'; $message = session('warning'); }
    elseif (session('info'))    { $type = 'info';    $message = session('info'); }
}

$styles = [
    'success' => 'bg-green-500/10 border-green-500/30 text-green-400',
    'error'   => 'bg-red-500/10 border-red-500/30 text-red-400',
    'warning' => 'bg-yellow-500/10 border-yellow-500/30 text-yellow-400',
    'info'    => 'bg-blue-500/10 border-blue-500/30 text-blue-400',
];
$icons = [
    'success' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    'error'   => 'M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z',
    'warning' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
    'info'    => 'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
];
$style = $styles[$type] ?? $styles['info'];
$icon  = $icons[$type] ?? $icons['info'];
?>

<?php if($type && $message): ?>
<div x-data="{ show: true }"
     x-show="show"
     class="border rounded-lg px-4 py-3 text-sm flex items-start gap-3 <?php echo e($style); ?>">
    <svg class="w-5 h-5 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="<?php echo e($icon); ?>"/>
    </svg>
    <span class="flex-1"><?php echo e($message); ?></span>
    <?php if($dismissible): ?>
        <button @click="show = false" class="opacity-60 hover:opacity-100 transition flex-shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    <?php endif; ?>
</div>
<?php endif; ?>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\alert.blade.php ENDPATH**/ ?>