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
    $cartCount = count(session('catering_cart', []));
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
<body class="min-h-screen flex flex-col bg-cream-100 text-slate-900 pt-[calc(4.5rem+env(safe-area-inset-top))] pb-[calc(4rem+env(safe-area-inset-bottom))] lg:pb-0 overscroll-none" x-data="{ mobileMenuOpen: false, accountMenuOpen: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <!-- Header / Navbar Pelanggan sesuai Prototype (Fixed di atas tanpa space) -->
    <header class="fixed top-0 left-0 right-0 z-40 border-b border-slate-200 bg-cream-50">
        <div class="relative mx-auto flex h-[calc(4.5rem+env(safe-area-inset-top))] max-w-6xl items-center justify-between px-4 pt-[env(safe-area-inset-top)] sm:px-6">
            <a href="<?php echo e(route('home')); ?>" class="flex min-h-11 min-w-0 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
                <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-14 w-auto max-w-[110px] object-contain">
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7">
                <a href="<?php echo e(route('home')); ?>" class="text-sm font-semibold transition-colors py-2 <?php echo e(request()->routeIs('home') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800'); ?>">
                    Home
                </a>
                <a href="<?php echo e(route('menu.index')); ?>" class="text-sm font-semibold transition-colors py-2 <?php echo e(request()->routeIs('menu.*') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800'); ?>">
                    Menu
                </a>
                <a href="<?php echo e(route('tracking.index')); ?>" class="text-sm font-semibold transition-colors py-2 <?php echo e(request()->routeIs('tracking.*') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800'); ?>">
                    Tracking Pesanan
                </a>
                <a href="<?php echo e(route('home')); ?>#tentang-kami" class="text-sm font-semibold text-slate-700 hover:text-forest-800 py-2">
                    Tentang
                </a>
                <a href="<?php echo e(route('home')); ?>#kontak-kami" class="text-sm font-semibold text-slate-700 hover:text-forest-800 py-2">
                    Kontak
                </a>
            </nav>

            <!-- Action Buttons -->
            <div class="hidden lg:flex items-center gap-3">
                <a href="<?php echo e(route('cart.index')); ?>" class="relative inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 min-h-[44px]" aria-label="Keranjang Pesanan">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cart','class' => 'h-4 w-4 text-forest-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart','class' => 'h-4 w-4 text-forest-800']); ?>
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
                    <span>Keranjang</span>
                    <?php if($cartCount > 0): ?>
                        <span class="ml-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-forest-700 px-1.5 text-xs font-bold text-white tabular-nums">
                            <?php echo e($cartCount); ?>

                        </span>
                    <?php endif; ?>
                </a>

                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPelanggan()): ?>
                        <a href="<?php echo e(route('customer.orders.index')); ?>" class="btn-forest-outline">
                            <span>Riwayat Pesanan</span>
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="btn-forest-outline">
                            <span>Dashboard (<?php echo e(ucfirst(str_replace('_', ' ', auth()->user()->role))); ?>)</span>
                        </a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="text-sm font-semibold text-slate-700 hover:text-forest-800 px-3 py-2 min-h-[44px] inline-flex items-center">
                        Masuk
                    </a>
                <?php endif; ?>

                <a href="<?php echo e(route('checkout.index')); ?>" class="btn-forest">
                    <span>Pesan Sekarang</span>
                </a>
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

            <!-- Mobile Hamburger Trigger -->
            <div class="flex items-center gap-2 lg:hidden">
                <a href="<?php echo e(route('cart.index')); ?>" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-800" aria-label="Keranjang Pesanan">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'cart','class' => 'h-5 w-5 text-forest-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'cart','class' => 'h-5 w-5 text-forest-800']); ?>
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
                        <span class="absolute -top-1 -right-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-forest-700 px-1 text-[11px] font-bold text-white">
                            <?php echo e($cartCount); ?>

                        </span>
                    <?php endif; ?>
                </a>
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="mobile-nav-drawer"
                        :aria-label="mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                        class="inline-flex h-11 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                    <span>Menu</span>
                </button>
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
        </div>

        <!-- Mobile Slide Menu -->
        <div id="mobile-nav-drawer"
             x-show="mobileMenuOpen"
             @keydown.escape.window="mobileMenuOpen = false"
             style="display: none;"
             class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-2">
                <a href="<?php echo e(route('home')); ?>" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Home</a>
                <a href="<?php echo e(route('menu.index')); ?>" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Menu Katering</a>
                <a href="<?php echo e(route('checkout.index')); ?>" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Form Pemesanan</a>
                <a href="<?php echo e(route('tracking.index')); ?>" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Tracking Pesanan</a>
                <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->isPelanggan()): ?>
                        <a href="<?php echo e(route('customer.orders.index')); ?>" class="min-h-11 rounded-lg bg-forest-50 px-3 py-2.5 text-sm font-bold text-forest-900">Riwayat Pesanan Saya</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('dashboard')); ?>" class="min-h-11 rounded-lg bg-forest-50 px-3 py-2.5 text-sm font-bold text-forest-900">Buka Dashboard</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-forest-800 hover:bg-forest-50">Masuk Akun / Staff</a>
                <?php endif; ?>
            </div>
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

    <!-- Mobile Bottom Navigation Bar sesuai Prototype (Home, Menu, Tracking, Kontak) -->
    <nav aria-label="Navigasi Bawah Mobile" class="fixed inset-x-0 bottom-0 z-40 flex min-h-16 items-center justify-around border-t border-slate-200 bg-white pb-[calc(0.375rem+env(safe-area-inset-bottom))] pt-1.5 shadow-lg lg:hidden">
        <a href="<?php echo e(route('home')); ?>" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 <?php echo e(request()->routeIs('home') ? 'text-forest-800' : 'text-slate-600'); ?>">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'home','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'home','class' => 'h-5 w-5']); ?>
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
            <span class="mt-0.5">Home</span>
        </a>
        <a href="<?php echo e(route('menu.index')); ?>" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 <?php echo e(request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'text-forest-800' : 'text-slate-600'); ?>">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'utensils','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'utensils','class' => 'h-5 w-5']); ?>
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
            <span class="mt-0.5">Menu</span>
        </a>
        <a href="<?php echo e(route('tracking.index')); ?>" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 <?php echo e(request()->routeIs('tracking.*') ? 'text-forest-800' : 'text-slate-600'); ?>">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'truck','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'truck','class' => 'h-5 w-5']); ?>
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
            <span class="mt-0.5">Tracking</span>
        </a>
        <a href="#kontak-kami" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold text-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'phone','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'phone','class' => 'h-5 w-5']); ?>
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
            <span class="mt-0.5">Kontak</span>
        </a>
    </nav>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\customer-layout.blade.php ENDPATH**/ ?>