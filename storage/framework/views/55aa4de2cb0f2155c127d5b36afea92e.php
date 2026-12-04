
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['name', 'title' => '', 'maxWidth' => 'md']) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['name', 'title' => '', 'maxWidth' => 'md']); ?>
<?php foreach (array_filter((['name', 'title' => '', 'maxWidth' => 'md']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
$maxWidths = [
    'sm'  => 'sm:max-w-sm',
    'md'  => 'sm:max-w-md',
    'lg'  => 'sm:max-w-lg',
    'xl'  => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
];
$maxWidthClass = $maxWidths[$maxWidth] ?? $maxWidths['md'];
?>

<div x-data="{ show: false }"
     x-on:open-modal.window="$event.detail === '<?php echo e($name); ?>' ? show = true : null"
     x-on:close-modal.window="$event.detail === '<?php echo e($name); ?>' ? show = false : null"
     x-on:keydown.escape.window="show = false"
     x-show="show"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;">

    
    <div x-show="show"
         x-transition:enter="ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-black/80 backdrop-blur-sm"
         @click="show = false">
    </div>

    
    <div class="flex min-h-full items-center justify-center p-4">
        <div x-show="show"
             x-transition:enter="ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="ease-in duration-150"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="relative w-full <?php echo e($maxWidthClass); ?> bg-zinc-900 border border-white/10 shadow-2xl">

            
            <?php if($title): ?>
                <div class="flex items-center justify-between px-6 py-4 border-b border-white/10">
                    <h3 class="font-semibold text-white"><?php echo e($title); ?></h3>
                    <button @click="show = false" class="text-white/40 hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>

            
            <div class="px-6 py-5">
                <?php echo e($slot); ?>

            </div>

            
            <?php if(isset($footer)): ?>
                <div class="px-6 py-4 border-t border-white/10 flex items-center justify-end gap-3">
                    <?php echo e($footer); ?>

                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\modal.blade.php ENDPATH**/ ?>