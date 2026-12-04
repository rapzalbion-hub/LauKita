<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['title' => 'Dashboard', 'role' => null, 'subtitle' => null]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['title' => 'Dashboard', 'role' => null, 'subtitle' => null]); ?>
<?php foreach (array_filter((['title' => 'Dashboard', 'role' => null, 'subtitle' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<?php
    $appName = \App\Models\Setting::getValue('business_name', 'LauKita Catering');
    $user = auth()->user();
    $effectiveRole = $role ?? ($user?->role ?? 'owner');

    $ownerNav = [
        ['label' => 'Dashboard', 'route' => 'owner.dashboard', 'active' => 'owner.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Pesanan', 'route' => 'owner.orders.index', 'active' => 'owner.orders.*', 'icon' => 'orders'],
        ['label' => 'Kalender', 'route' => 'owner.calendar.index', 'active' => 'owner.calendar.*', 'icon' => 'calendar'],
        ['label' => 'Produk', 'route' => 'owner.products.index', 'active' => 'owner.products.*', 'icon' => 'utensils'],
        ['label' => 'Resep & HPP', 'route' => 'owner.recipes.index', 'active' => 'owner.recipes.*', 'icon' => 'receipt'],
        ['label' => 'Produksi & Bahan', 'route' => 'owner.production.index', 'active' => 'owner.production.*', 'icon' => 'chef'],
        ['label' => 'Persediaan', 'route' => 'owner.inventory.index', 'active' => 'owner.inventory.*', 'icon' => 'box'],
        ['label' => 'Pembelian', 'route' => 'owner.purchases.index', 'active' => 'owner.purchases.*', 'icon' => 'cart'],
        ['label' => 'Pengeluaran', 'route' => 'owner.expenses.index', 'active' => 'owner.expenses.*', 'icon' => 'receipt'],
        ['label' => 'Keuangan', 'route' => 'owner.finance.index', 'active' => 'owner.finance.*', 'icon' => 'wallet'],
        ['label' => 'Laporan', 'route' => 'owner.reports.index', 'active' => 'owner.reports.*', 'icon' => 'chart'],
        ['label' => 'Karyawan & Tugas', 'route' => 'owner.employees.index', 'active' => 'owner.employees.*', 'icon' => 'users'],
        ['label' => 'Pelanggan', 'route' => 'owner.customers.index', 'active' => 'owner.customers.*', 'icon' => 'users'],
        ['label' => 'Pengaturan', 'route' => 'owner.settings.index', 'active' => 'owner.settings.*', 'icon' => 'settings'],
    ];

    $kitchenNav = [
        ['label' => 'Dashboard Dapur', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Rekap Produksi', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'chef', 'hash' => '#rekap-produksi'],
        ['label' => 'Rekap Bahan', 'route' => 'kitchen.ingredients', 'active' => 'kitchen.ingredients', 'icon' => 'box'],
        ['label' => 'Checklist Dapur', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'check-circle', 'hash' => '#checklist-dapur'],
    ];

    $activeDateQuery = request()->query('date') ? ['date' => request()->query('date')] : [];
    $todayDateQuery = ['date' => \Carbon\Carbon::now('Asia/Jakarta')->toDateString()];

    $employeeNav = [
        ['label' => 'Dashboard Tugas', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => ['date' => '7days', 'type' => 'semua'], 'matchRangeOrOther' => true],
        ['label' => 'Tugas Hari Ini', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'orders', 'query' => array_merge($todayDateQuery, ['type' => 'semua']), 'matchTodayOnly' => true],
        ['label' => 'Belanja & Nota', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'cart', 'query' => array_merge($activeDateQuery, ['type' => 'belanja_bahan']), 'matchType' => 'belanja_bahan'],
        ['label' => 'Packing Pesanan', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'box', 'query' => array_merge($activeDateQuery, ['type' => 'packing_pesanan']), 'matchType' => 'packing_pesanan'],
        ['label' => 'Pengiriman', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'truck', 'query' => array_merge($activeDateQuery, ['type' => 'pengiriman']), 'matchType' => 'pengiriman'],
    ];

    $navItems = match($effectiveRole) {
        'juru_masak' => $kitchenNav,
        'karyawan' => $employeeNav,
        default => $ownerNav,
    };

    $roleTitle = match($effectiveRole) {
        'juru_masak' => 'Dapur Juru Masak',
        'karyawan' => 'Portal Karyawan',
        default => $appName,
    };
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title); ?> - <?php echo e($appName); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="h-screen h-[100dvh] overflow-hidden bg-cream-100 text-slate-900 overscroll-none" x-data="{ sidebarOpen: false }">
    <a href="#dashboard-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke area kerja
    </a>

    <div class="flex h-full overflow-hidden">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             style="display: none;"
             class="fixed inset-0 z-40 bg-forest-950/70 lg:hidden"
             aria-hidden="true"></div>

        <!-- Sidebar gelap menjaga navigasi operasional terpisah dari area kerja. -->
        <aside id="internal-sidebar"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               @keydown.escape.window="sidebarOpen = false"
               aria-label="Navigasi Sidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-forest-900 text-white transition-transform duration-200 lg:static lg:h-full lg:shrink-0">

            <!-- Brand Header -->
            <div class="flex items-center justify-between border-b border-forest-800 px-5 py-4">
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-soft-orange text-forest-950 font-extrabold">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chef','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chef','class' => 'h-5 w-5']); ?>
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
                    </span>
                    <div>
                        <span class="block text-base font-extrabold tracking-tight text-white leading-tight"><?php echo e($roleTitle); ?></span>
                        <span class="block text-xs font-medium text-emerald-200"><?php echo e(ucfirst(str_replace('_', ' ', $effectiveRole))); ?></span>
                    </div>
                </a>
                <button type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-emerald-100 hover:bg-forest-800 lg:hidden">
                    <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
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
<?php endif; ?>
                </button>
            </div>

            <!-- Role Switcher shortcut if logged in as Owner -->
            <?php if($user && $user->isOwner()): ?>
                <div class="border-b border-forest-800 bg-forest-950/40 px-4 py-2.5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">Akses Cepat Portal</p>
                    <div class="mt-1.5 grid grid-cols-3 gap-1.5 text-xs font-semibold">
                        <a href="<?php echo e(route('owner.dashboard')); ?>" class="rounded-md px-2 py-1.5 text-center <?php echo e($effectiveRole === 'owner' ? 'bg-forest-700 text-white font-bold' : 'text-emerald-100 hover:bg-forest-800'); ?>">Owner</a>
                        <a href="<?php echo e(route('kitchen.dashboard')); ?>" class="rounded-md px-2 py-1.5 text-center <?php echo e($effectiveRole === 'juru_masak' ? 'bg-forest-700 text-white font-bold' : 'text-emerald-100 hover:bg-forest-800'); ?>">Dapur</a>
                        <a href="<?php echo e(route('employee.dashboard')); ?>" class="rounded-md px-2 py-1.5 text-center <?php echo e($effectiveRole === 'karyawan' ? 'bg-forest-700 text-white font-bold' : 'text-emerald-100 hover:bg-forest-800'); ?>">Karyawan</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Navigation Links -->
            <nav aria-label="Menu Operasional" class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $url = route($item['route'], $item['query'] ?? []) . ($item['hash'] ?? '');
                        $isActive = request()->routeIs($item['active']) && empty($item['hash']);
                        if ($isActive && $effectiveRole === 'karyawan') {
                            $reqType = request()->query('type', 'semua');
                            $reqDate = request()->query('date', '7days');
                            if (! empty($item['matchTodayOnly'])) {
                                $isActive = $reqType === 'semua' && $reqDate === $todayDateQuery['date'];
                            } elseif (! empty($item['matchRangeOrOther'])) {
                                $isActive = $reqType === 'semua' && $reqDate !== $todayDateQuery['date'];
                            } elseif (isset($item['matchType'])) {
                                $isActive = $reqType === $item['matchType'];
                            }
                        }
                    ?>
                    <a href="<?php echo e($url); ?>"
                       class="flex items-center gap-3 rounded-lg px-3.5 py-2.5 text-sm transition-colors min-h-[44px] <?php echo e($isActive ? 'bg-forest-700 text-white font-bold shadow-sm' : 'text-emerald-100 font-medium hover:bg-forest-800 hover:text-white'); ?>"
                       <?php if($isActive): ?> aria-current="page" <?php endif; ?>>
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $item['icon'],'class' => 'h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'class' => 'h-4 w-4 shrink-0']); ?>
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
                        <span><?php echo e($item['label']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <!-- User Profile Footer -->
            <div class="border-t border-forest-800 bg-forest-950/50 p-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-orange text-xs font-extrabold text-forest-950">
                            <?php echo e(strtoupper(substr($user?->name ?? 'U', 0, 2))); ?>

                        </span>
                        <div class="min-w-0">
                            <p class="truncate text-xs font-bold text-white"><?php echo e($user?->name ?? 'Pengguna'); ?></p>
                            <p class="truncate text-[11px] text-emerald-200"><?php echo e($user?->email ?? ''); ?></p>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-emerald-200 hover:bg-forest-800 hover:text-white">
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
                        </button>
                    </form>
                </div>
                <div class="mt-2.5 pt-2.5 border-t border-forest-800/80 flex items-center justify-between text-xs text-emerald-200">
                    <a href="<?php echo e(route('home')); ?>" class="hover:text-white underline inline-flex items-center gap-1">
                        <span>Lihat Website Pelanggan</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Column -->
        <div class="flex flex-1 flex-col min-w-0 h-full overflow-hidden">
            <!-- Topbar -->
            <header class="relative z-30 flex flex-wrap min-h-[72px] shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-cream-50 px-4 py-3 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button"
                            @click="sidebarOpen = true"
                            aria-label="Buka menu sidebar"
                            aria-controls="internal-sidebar"
                            :aria-expanded="sidebarOpen.toString()"
                            class="inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-800 lg:hidden">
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
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900"><?php echo e($title); ?></h1>
                        <?php if($subtitle): ?>
                            <p class="text-xs sm:text-sm font-medium text-slate-600"><?php echo e($subtitle); ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <?php if(isset($headerActions)): ?>
                        <?php echo e($headerActions); ?>

                    <?php else: ?>
                        <span class="hidden sm:inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-cream-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'calendar','class' => 'h-4 w-4 text-forest-800']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'calendar','class' => 'h-4 w-4 text-forest-800']); ?>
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
                            <span><?php echo e(\Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d M Y')); ?></span>
                        </span>
                    <?php endif; ?>
                </div>
            </header>

            <!-- Scrollable Content Wrapper -->
            <div class="flex-1 overflow-y-auto overscroll-none">
                <!-- Alerts -->
                <div class="px-4 sm:px-6">
                    <?php if(session('success')): ?>
                        <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-950" role="status">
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
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-950" role="alert">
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
                                <span>Terdapat kesalahan validasi:</span>
                            </div>
                            <ul class="mt-1 list-disc pl-6 space-y-0.5 font-medium">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($err); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Page Body -->
                <main id="dashboard-main" class="p-4 sm:p-6">
                    <?php echo e($slot); ?>

                </main>
            </div>
        </div>
    </div>

    <!-- Real-time Toast Feedback untuk Aksi Checklist Tanpa Reload -->
    <div x-data="{ show: false, message: '', type: 'success', timer: null }"
         x-on:dashboard-toast.window="
             message = $event.detail.message || 'Perubahan disimpan.';
             type = $event.detail.type || 'success';
             show = true;
             clearTimeout(timer);
             timer = setTimeout(() => { show = false }, 2600);
         "
         x-show="show"
         x-transition.opacity.duration.200ms
         style="display: none;"
         role="status"
         aria-live="polite"
         class="fixed bottom-5 right-5 z-50 max-w-sm rounded-xl border px-4 py-3 text-sm font-bold shadow-lg"
         :class="type === 'error' ? 'border-red-300 bg-red-50 text-red-950' : 'border-emerald-300 bg-emerald-50 text-emerald-950'">
        <div class="flex items-center gap-2.5">
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'h-5 w-5 shrink-0','xShow' => 'type !== \'error\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'h-5 w-5 shrink-0','x-show' => 'type !== \'error\'']); ?>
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
            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'alert','class' => 'h-5 w-5 shrink-0 text-red-700','xShow' => 'type === \'error\'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'alert','class' => 'h-5 w-5 shrink-0 text-red-700','x-show' => 'type === \'error\'']); ?>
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
            <span x-text="message"></span>
        </div>
    </div>
</body>
</html>
<?php /**PATH C:\PROJECT\Katering\resources\views\components\dashboard-layout.blade.php ENDPATH**/ ?>