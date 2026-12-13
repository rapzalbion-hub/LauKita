<?php ($accountUser = auth()->user()); ?>

<div class="relative shrink-0">
    <button type="button"
            @click="accountMenuOpen = !accountMenuOpen"
            @keydown.escape.window="accountMenuOpen = false"
            :aria-expanded="accountMenuOpen.toString()"
            aria-controls="customer-account-dropdown"
            aria-label="Menu akun <?php echo e($accountUser->name); ?>"
            :class="accountMenuOpen ? 'border-terracotta bg-orange-50 ring-2 ring-orange-100' : 'border-forest-200 bg-white'"
            class="inline-flex min-h-11 max-w-44 items-center gap-2 rounded-lg border px-2 py-2 text-sm font-semibold text-warm-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta sm:px-2.5">
        <span class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-full bg-cream-100 text-xs font-extrabold text-dark-brown" aria-hidden="true">
            <?php if($accountUser->avatar_path): ?>
                <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($accountUser->avatar_path)); ?>" alt="" class="h-full w-full object-cover">
            <?php else: ?>
                <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($accountUser->name, 0, 1))); ?>

            <?php endif; ?>
        </span>
        <span class="hidden max-w-28 truncate sm:inline"><?php echo e($accountUser->name); ?></span>
        <svg class="h-4 w-4" :class="accountMenuOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
    </button>

    <div id="customer-account-dropdown"
         x-show="accountMenuOpen"
         @click.outside="accountMenuOpen = false"
         style="display: none;"
         class="absolute right-0 top-full z-50 mt-2 w-64 max-w-[calc(100vw-2rem)] rounded-xl border border-forest-300 bg-white p-2 shadow-xl ring-1 ring-dark-brown/5">
        <p class="mb-1 truncate rounded-lg bg-cream-100 px-3 py-2 text-sm font-bold text-dark-brown"><?php echo e($accountUser->name); ?></p>
        <a href="<?php echo e(route('customer.profile.edit')); ?>" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown transition-colors hover:bg-cream-100">Profil Saya</a>
        <span class="flex min-h-11 items-center justify-between rounded-lg px-3 py-2 text-sm text-slate-500" aria-disabled="true"><span class="inline-flex items-center gap-2"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Alamat Saya</span><span class="text-xs">Belum tersedia</span></span>
        <button type="button" disabled title="Pengelolaan alamat belum tersedia" class="mb-1 ml-3 inline-flex min-h-9 items-center rounded-md border border-forest-300 px-3 text-xs font-semibold text-slate-500 disabled:cursor-not-allowed">Tambah Alamat <span class="ml-1 font-normal">Belum tersedia</span></button>
        <a href="<?php echo e(route('customer.orders.index')); ?>" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown transition-colors hover:bg-cream-100">Pesanan Saya</a>
        <a href="<?php echo e(route('customer.profile.edit')); ?>#password-heading" class="flex min-h-11 items-center rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown transition-colors hover:bg-cream-100">Pengaturan Akun</a>
        <a href="<?php echo e(route('user.notifications')); ?>" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown transition-colors hover:bg-cream-100">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'bell','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'bell','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span>Notifikasi</span>
        </a>
        <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-1 border-t border-forest-200 pt-1">
            <?php echo csrf_field(); ?>
            <button type="submit" class="inline-flex min-h-11 w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm font-semibold text-red-700 hover:bg-red-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-700">
                <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'logout','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'logout','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</div>
<?php /**PATH C:\PROJECT\Katering\resources\views/components/customer-account-menu.blade.php ENDPATH**/ ?>