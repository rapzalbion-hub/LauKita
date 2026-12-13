<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['title' => null]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['title' => null]); ?>
<?php foreach (array_filter((['title' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<?php
    $appName = \App\Models\Setting::getValue('business_name', 'LauKita Catering');
    $waNumber = \App\Models\Setting::getValue('business_whatsapp', '081234567801');
    $address = \App\Models\Setting::getValue('business_address', 'Jl. Panglima Sudirman No. 45, Bojonegoro');
    $cartCount = collect(session('catering_cart', []))->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ? "{$title} - {$appName}" : "{$appName} - Katering Nasi Box & Tumpeng Bojonegoro"); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen flex flex-col bg-cream-100 text-slate-900 pt-[calc(4.5rem+env(safe-area-inset-top))] xl:pt-[calc(5rem+env(safe-area-inset-top))] overscroll-none" x-data="{ mobileMenuOpen: false, accountMenuOpen: false, customerProfileOpen: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <header class="fixed inset-x-0 top-0 z-40 border-b border-forest-200 bg-cream-100 shadow-sm">
        <div class="relative mx-auto flex h-[calc(4.5rem+env(safe-area-inset-top))] max-w-7xl items-center justify-between gap-4 px-4 pt-[env(safe-area-inset-top)] sm:px-6 xl:h-[calc(5rem+env(safe-area-inset-top))] xl:px-8">
            <a href="<?php echo e(route('home')); ?>" class="flex h-12 w-[120px] shrink-0 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
                <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita Catering" width="380" height="254" class="max-h-12 w-full object-contain">
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-5 whitespace-nowrap xl:flex 2xl:gap-7">
                <a href="<?php echo e(route('home')); ?>" <?php if(request()->routeIs('home')): ?> aria-current="page" <?php endif; ?> class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta <?php echo e(request()->routeIs('home') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown'); ?>">Home</a>
                <a href="<?php echo e(route('menu.index')); ?>" <?php if(request()->routeIs('menu.*') || request()->routeIs('checkout.*')): ?> aria-current="page" <?php endif; ?> class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta <?php echo e(request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown'); ?>">Menu</a>
                <a href="<?php echo e(route('tracking.index')); ?>" <?php if(request()->routeIs('tracking.*')): ?> aria-current="page" <?php endif; ?> class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta <?php echo e(request()->routeIs('tracking.*') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown'); ?>">Tracking Pesanan</a>
                <a href="<?php echo e(route('home')); ?>#tentang-kami" class="inline-flex min-h-11 items-center text-sm font-semibold text-warm-brown transition-colors hover:text-terracotta">Tentang</a>
                <a href="<?php echo e(route('home')); ?>#kontak-kami" class="inline-flex min-h-11 items-center text-sm font-semibold text-warm-brown transition-colors hover:text-terracotta">Kontak</a>
            </nav>

            <div class="hidden shrink-0 items-center gap-3 xl:flex">
                <a href="<?php echo e(route('cart.index')); ?>" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-forest-200 bg-white text-warm-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta" aria-label="Keranjang, <?php echo e($cartCount); ?> produk" title="Keranjang (<?php echo e($cartCount); ?>)">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cart','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart','class' => 'h-5 w-5']); ?>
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
                    <?php if($cartCount > 0): ?>
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-terracotta px-1 text-[11px] font-bold text-white tabular-nums"><?php echo e($cartCount); ?></span>
                    <?php endif; ?>
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPelanggan()): ?>
                        <a href="<?php echo e(route('customer.orders.index')); ?>" <?php if(request()->routeIs('customer.orders.index')): ?> aria-current="page" <?php endif; ?> class="inline-flex min-h-11 items-center whitespace-nowrap rounded-lg border border-forest-200 bg-white px-3 text-sm font-semibold transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta <?php echo e(request()->routeIs('customer.orders.index') ? 'border-terracotta bg-orange-50 text-terracotta' : 'text-warm-brown'); ?>">Riwayat Pesanan</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="inline-flex min-h-11 items-center whitespace-nowrap px-1 text-sm font-semibold text-warm-brown hover:text-terracotta">Dashboard</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="inline-flex min-h-11 items-center px-1 text-sm font-semibold text-warm-brown hover:text-terracotta">Masuk</a>
                <?php endif; ?>

                <a href="<?php echo e(route('checkout.index')); ?>" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-lg bg-terracotta px-4 py-2 text-sm font-bold text-white shadow-sm transition-colors hover:bg-orange-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta">Pesan Sekarang</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPelanggan()): ?>
                        <?php if (isset($component)) { $__componentOriginald246002774f82e90cecb7fe0e3b817bf = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald246002774f82e90cecb7fe0e3b817bf = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.customer-account-menu','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('customer-account-menu'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald246002774f82e90cecb7fe0e3b817bf)): ?>
<?php $attributes = $__attributesOriginald246002774f82e90cecb7fe0e3b817bf; ?>
<?php unset($__attributesOriginald246002774f82e90cecb7fe0e3b817bf); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald246002774f82e90cecb7fe0e3b817bf)): ?>
<?php $component = $__componentOriginald246002774f82e90cecb7fe0e3b817bf; ?>
<?php unset($__componentOriginald246002774f82e90cecb7fe0e3b817bf); ?>
<?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <div class="absolute right-4 top-1/2 flex -translate-y-1/2 shrink-0 items-center gap-2 sm:right-6 xl:hidden">
                <a href="<?php echo e(route('cart.index')); ?>" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-forest-200 bg-white text-warm-brown shadow-sm hover:border-terracotta hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta" aria-label="Keranjang, <?php echo e($cartCount); ?> produk">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cart','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart','class' => 'h-5 w-5']); ?>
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
                    <?php if($cartCount > 0): ?>
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-terracotta px-1 text-[11px] font-bold text-white tabular-nums"><?php echo e($cartCount); ?></span>
                    <?php endif; ?>
                </a>
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" aria-controls="mobile-nav-drawer" :aria-label="mobileMenuOpen ? 'Tutup menu' : 'Buka menu'" class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-warm-brown hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                    <span x-show="!mobileMenuOpen"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'menu','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'menu','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                    <span x-show="mobileMenuOpen"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'x','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'x','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?></span>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-transition.opacity @click="mobileMenuOpen = false" style="display:none" class="fixed inset-x-0 top-[calc(4.5rem+env(safe-area-inset-top))] bottom-0 z-40 bg-dark-brown/25 xl:hidden" aria-hidden="true"></div>
        <div id="mobile-nav-drawer" x-show="mobileMenuOpen" x-transition.origin.top @keydown.escape.window="mobileMenuOpen = false" style="display:none" class="fixed inset-x-0 top-[calc(4.5rem+env(safe-area-inset-top))] z-50 max-h-[calc(100dvh-4.5rem-env(safe-area-inset-top))] overflow-y-auto border-t border-forest-200 bg-cream-100 px-4 py-3 shadow-xl xl:hidden" role="region" aria-label="Menu navigasi">
            <nav aria-label="Navigasi pelanggan" class="mx-auto flex max-w-xl flex-col gap-1">
                <a href="<?php echo e(route('home')); ?>" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold <?php echo e(request()->routeIs('home') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100'); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'home','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'home','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Home</a>
                <a href="<?php echo e(route('menu.index')); ?>" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold <?php echo e(request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100'); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'utensils','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'utensils','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Menu</a>
                <a href="<?php echo e(route('tracking.index')); ?>" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold <?php echo e(request()->routeIs('tracking.*') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100'); ?>"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'truck','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'truck','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Tracking Pesanan</a>
                <a href="<?php echo e(route('home')); ?>#tentang-kami" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-warm-brown hover:bg-cream-100"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="11"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>Tentang LauKita</a>
                <a href="<?php echo e(route('home')); ?>#kontak-kami" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-warm-brown hover:bg-cream-100"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'phone','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Kontak</a>
                <a href="<?php echo e(route('checkout.index')); ?>" class="mt-2 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-bold text-white hover:bg-orange-700"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'arrow-right','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'arrow-right','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Pesan Sekarang</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPelanggan()): ?>
                        <div class="mt-3 rounded-xl border border-forest-200 bg-white p-2 shadow-sm">
                            <button type="button" @click="customerProfileOpen = !customerProfileOpen" :aria-expanded="customerProfileOpen.toString()" aria-controls="mobile-customer-account" class="flex min-h-12 w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-forest-200 bg-white text-sm font-bold text-dark-brown">
                                    <?php if(auth()->user()->avatar_path): ?>
                                        <img src="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url(auth()->user()->avatar_path)); ?>" alt="" class="h-full w-full object-cover">
                                    <?php else: ?>
                                        <?php echo e(\Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1))); ?>

                                    <?php endif; ?>
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold text-dark-brown"><?php echo e(auth()->user()->name); ?></span>
                                    <span class="block text-xs text-slate-600">Akun pelanggan</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-warm-brown transition-transform" :class="customerProfileOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                            <div id="mobile-customer-account" x-show="customerProfileOpen" x-collapse class="mt-1 pl-12">
                                <a href="<?php echo e(route('customer.profile.edit')); ?>" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'users','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'users','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Profil Saya</a>
                                <div class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm text-slate-500"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>Alamat Saya</div>
                                <button type="button" disabled title="Pengelolaan alamat belum tersedia" class="mb-1 ml-9 inline-flex min-h-9 items-center rounded-md border border-forest-300 px-3 text-xs font-semibold text-slate-500 disabled:cursor-not-allowed">Tambah Alamat <span class="ml-1 font-normal">Belum tersedia</span></button>
                                <a href="<?php echo e(route('customer.orders.index')); ?>" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'orders','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'orders','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Pesanan Saya</a>
                                <a href="<?php echo e(route('customer.profile.edit')); ?>#password-heading" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'settings','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'settings','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>Pengaturan Akun</a>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="mt-2 border-t border-forest-200 pt-2">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="flex min-h-11 w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-red-700 hover:bg-red-50"><?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>Keluar</button>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="mt-3 min-h-11 rounded-lg bg-cream-100 px-3 py-2.5 text-sm font-bold text-warm-brown">Buka Dashboard</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="mt-3 min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-warm-brown hover:bg-cream-100">Masuk Akun</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <!-- Feedback Banners -->
    <?php if(session('success')): ?>
        <div class="mx-auto mt-4 w-full max-w-6xl px-4 sm:px-6" role="status">
            <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-950">
                <div class="flex items-center gap-2.5">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'h-5 w-5 text-emerald-700 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'h-5 w-5 text-emerald-700 shrink-0']); ?>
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
                    <span><?php echo e(session('success')); ?></span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mx-auto mt-4 w-full max-w-6xl px-4 sm:px-6" role="alert">
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-950">
                <div class="flex items-center gap-2 font-bold text-red-900">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'h-5 w-5 text-red-700 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'h-5 w-5 text-red-700 shrink-0']); ?>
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
                    <span>Mohon periksa kembali data yang Anda masukkan:</span>
                </div>
                <ul class="mt-1.5 list-disc pl-6 space-y-0.5 font-medium">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($err); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main id="main-content" class="flex-1">
        <?php echo e($slot); ?>

    </main>

    <!-- Footer -->
    <footer id="kontak-kami" class="mt-16 border-t border-slate-200 bg-forest-900 text-white">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div>
                    <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" aria-label="LauKita Catering, beranda">
                        <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-20 w-auto max-w-[152px] rounded-lg bg-white object-contain p-1">
                    </a>
                    <p class="mt-3 text-sm text-emerald-100 leading-relaxed">
                        Layanan katering nasi kotak, ayam bakar utuh, dan tumpeng untuk acara kantor, syukuran, serta kegiatan instansi di wilayah Bojonegoro.
                    </p>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-200">Ketentuan Pemesanan</h2>
                    <ul class="mt-3 space-y-2 text-sm text-emerald-50">
                        <li>Minimum order Nasi Box (Paket A, B, C): Total 20 box (boleh dicampur)</li>
                        <li>Kapasitas produksi harian: Maksimum 300 box / hari</li>
                        <li>Pemesanan &lt; 100 box: Minimal H-3 sebelum pengiriman</li>
                        <li>Pemesanan &ge; 100 box: Minimal H-7 sebelum pengiriman</li>
                        <li>Pembayaran DP 50% &amp; Gratis Ongkir Bojonegoro (&ge; 50 box)</li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-emerald-200">Kontak &amp; Operasional</h2>
                    <ul class="mt-3 space-y-2 text-sm text-emerald-50">
                        <li>Alamat: <?php echo e($address); ?></li>
                        <li>WhatsApp: <?php echo e($waNumber); ?></li>
                        <li>Jam Operasional: <?php echo e(\App\Models\Setting::getValue('operating_hours', '07:00 - 20:00 WIB')); ?></li>
                    </ul>
                    <div class="mt-4">
                        <a href="https://wa.me/<?php echo e(preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waNumber))); ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-500 min-h-[44px]">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'phone','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','class' => 'h-4 w-4']); ?>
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
                            <span>Hubungi WhatsApp Katering</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-forest-800 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-emerald-200 gap-2">
                <p>&copy; <?php echo e(date('Y')); ?> <?php echo e($appName); ?>. Seluruh perhitungan harga, kapasitas, dan stok terhubung secara real-time.</p>
                <div class="flex items-center gap-4">
                    <a href="<?php echo e(route('menu.index')); ?>" class="hover:text-white underline">Katalog Menu</a>
                    <a href="<?php echo e(route('tracking.index')); ?>" class="hover:text-white underline">Lacak Pesanan</a>
                    <a href="<?php echo e(route('login')); ?>" class="hover:text-white underline">Portal Internal</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views/components/customer-layout.blade.php ENDPATH**/ ?>