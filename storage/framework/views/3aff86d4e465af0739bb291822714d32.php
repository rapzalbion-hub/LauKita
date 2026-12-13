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
        ['label' => 'Rekap Bahan', 'route' => 'kitchen.ingredients', 'active' => 'kitchen.ingredients', 'icon' => 'box'],
        ['label' => 'Manajemen Resep', 'route' => 'kitchen.recipes', 'active' => 'kitchen.recipes*', 'icon' => 'receipt'],
        ['label' => 'Checklist Dapur', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'check-circle', 'target' => 'checklist-dapur'],
    ];

    $activeDateQuery = request()->query('date') ? ['date' => request()->query('date')] : [];
    $todayDateQuery = ['date' => \Carbon\Carbon::now('Asia/Jakarta')->toDateString()];

    $employeeNav = match($user?->employee_type) {
        'admin_pesanan' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Pesanan & Pembayaran', 'route' => 'employee.admin.orders.index', 'active' => 'employee.admin.*', 'icon' => 'orders'],
        ],
        'pengadaan' => [
            ['label' => 'Tugas Pengadaan', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Belanja & Nota', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'cart', 'query' => array_merge($activeDateQuery, ['type' => 'belanja_bahan']), 'matchType' => 'belanja_bahan'],
        ],
        'pengiriman' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => array_merge($activeDateQuery, ['type' => 'semua']), 'matchRangeOrOther' => true],
            ['label' => 'Tugas Pengiriman', 'route' => 'employee.deliveries.index', 'active' => 'employee.deliveries.*', 'icon' => 'truck'],
        ],
        'packing_qc' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => array_merge($activeDateQuery, ['type' => 'semua']), 'matchRangeOrOther' => true],
            ['label' => 'Packing & QC', 'route' => 'employee.quality-control.index', 'active' => 'employee.quality-control.*', 'icon' => 'check-circle'],
            ['label' => 'Tugas Packing', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'box', 'query' => array_merge($activeDateQuery, ['type' => 'packing_pesanan']), 'matchType' => 'packing_pesanan'],
        ],
        default => [
        ['label' => 'Dashboard Tugas', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => ['date' => '7days', 'type' => 'semua'], 'matchRangeOrOther' => true],
        ['label' => 'Tugas Hari Ini', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'orders', 'query' => array_merge($todayDateQuery, ['type' => 'semua']), 'matchTodayOnly' => true],
        ['label' => 'Belanja & Nota', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'cart', 'query' => array_merge($activeDateQuery, ['type' => 'belanja_bahan']), 'matchType' => 'belanja_bahan'],
        ['label' => 'Packing Pesanan', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'box', 'query' => array_merge($activeDateQuery, ['type' => 'packing_pesanan']), 'matchType' => 'packing_pesanan'],
        ['label' => 'Pengiriman', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'truck', 'query' => array_merge($activeDateQuery, ['type' => 'pengiriman']), 'matchType' => 'pengiriman'],
        ],
    };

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
    $staffRoleLabel = $effectiveRole === 'juru_masak'
        ? 'Juru Masak'
        : match($user?->employee_type) {
            'admin_pesanan' => 'Admin Pesanan dan Pembayaran',
            'pengadaan' => 'Pengadaan dan Persiapan',
            'pengiriman' => 'Pengiriman',
            'packing_qc' => 'Packing dan Quality Control',
            default => 'Karyawan',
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
<body class="h-screen h-[100dvh] overflow-hidden bg-cream-100 text-slate-900 overscroll-none" x-data="{ sidebarOpen: false, sidebarCollapsed: false, scrollToDashboardSection(id) { const scroller = document.querySelector('.dashboard-scroll'); const target = document.getElementById(id); if (!scroller || !target) return; const top = scroller.scrollTop + target.getBoundingClientRect().top - scroller.getBoundingClientRect().top; scroller.scrollTo({ top, behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' }); } }">
    <a href="#dashboard-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke area kerja
    </a>

    <div class="flex h-full overflow-hidden">
        <!-- Mobile Sidebar Backdrop -->
        <div x-show="sidebarOpen"
             @click="sidebarOpen = false"
             style="display: none;"
             class="fixed inset-0 z-40 bg-sidebar/70 lg:hidden"
             aria-hidden="true"></div>

        <!-- Sidebar gelap menjaga navigasi operasional terpisah dari area kerja. -->
        <aside id="internal-sidebar"
               :class="{
                   'translate-x-0': sidebarOpen,
                   '-translate-x-full lg:translate-x-0': !sidebarOpen,
                   'lg:w-[4.5rem]': sidebarCollapsed,
                   'lg:w-64': !sidebarCollapsed
               }"
               @keydown.escape.window="sidebarOpen = false"
               aria-label="Navigasi Sidebar"
               class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col overflow-hidden bg-sidebar text-white transition-[width,transform] duration-200 lg:static lg:h-full lg:shrink-0">

            <!-- Brand Header -->
            <div class="flex min-h-[72px] items-center justify-between gap-2 border-b border-white/10 px-3 py-3 lg:px-4">
                <a x-show="!sidebarCollapsed" href="<?php echo e(route('home')); ?>" class="flex min-w-0 items-center gap-3 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <span class="flex h-11 w-14 shrink-0 items-center justify-center rounded-lg bg-cream-100 px-1">
                        <img src="<?php echo e(asset('images/logo.webp')); ?>" alt="LauKita" width="380" height="270" class="max-h-10 w-full object-contain">
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold leading-tight text-white"><?php echo e($roleTitle); ?></span>
                        <span class="mt-0.5 block text-xs font-medium text-white/70"><?php echo e(ucfirst(str_replace('_', ' ', $effectiveRole))); ?></span>
                    </span>
                </a>
                <button type="button"
                        @click="sidebarCollapsed = !sidebarCollapsed"
                        :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                        :aria-expanded="(!sidebarCollapsed).toString()"
                        title="Ciutkan atau perluas sidebar"
                        class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white lg:inline-flex">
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
                <button type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white lg:hidden">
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
                <div class="border-b border-white/10 px-3 py-2.5 lg:px-4">
                    <p x-show="!sidebarCollapsed" class="text-[11px] font-bold uppercase tracking-wider text-white/65">Akses Cepat Portal</p>
                    <div class="mt-1.5 grid gap-1.5 text-xs font-semibold" :class="sidebarCollapsed ? 'grid-cols-1' : 'grid-cols-3'">
                        <a href="<?php echo e(route('owner.dashboard')); ?>" title="Owner" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center <?php echo e($effectiveRole === 'owner' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white'); ?>">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'dashboard','class' => 'h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'dashboard','class' => 'h-4 w-4 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span x-show="!sidebarCollapsed">Owner</span><span class="sr-only">Owner</span>
                        </a>
                        <a href="<?php echo e(route('kitchen.dashboard')); ?>" title="Dapur" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center <?php echo e($effectiveRole === 'juru_masak' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white'); ?>">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'chef','class' => 'h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'chef','class' => 'h-4 w-4 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span x-show="!sidebarCollapsed">Dapur</span><span class="sr-only">Dapur</span>
                        </a>
                        <a href="<?php echo e(route('employee.dashboard')); ?>" title="Karyawan" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center <?php echo e($effectiveRole === 'karyawan' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white'); ?>">
                            <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'users','class' => 'h-4 w-4 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'users','class' => 'h-4 w-4 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $attributes = $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__attributesOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc)): ?>
<?php $component = $__componentOriginalce262628e3a8d44dc38fd1f3965181bc; ?>
<?php unset($__componentOriginalce262628e3a8d44dc38fd1f3965181bc); ?>
<?php endif; ?><span x-show="!sidebarCollapsed">Karyawan</span><span class="sr-only">Karyawan</span>
                        </a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Navigation Links -->
            <nav aria-label="Menu Operasional" class="sidebar-scroll min-h-0 flex-1 overflow-y-auto px-2 py-3 space-y-1 lg:px-3">
                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $url = route($item['route'], $item['query'] ?? []);
                        if (! empty($item['target'])) {
                            $url .= '?' . http_build_query(['focus' => $item['target']]);
                        } else {
                            $url .= $item['hash'] ?? '';
                        }
                        $isActive = request()->routeIs($item['active']) && empty($item['hash']) && empty($item['target']);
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
                       title="<?php echo e($item['label']); ?>"
                       <?php if(! empty($item['target']) && request()->routeIs($item['active'])): ?>
                           @click.prevent="sidebarOpen = false; scrollToDashboardSection('<?php echo e($item['target']); ?>')"
                       <?php endif; ?>
                       :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-3.5'"
                       class="flex items-center rounded-lg py-2.5 text-sm transition-colors min-h-[44px] <?php echo e($isActive ? 'bg-terracotta-strong text-white font-bold shadow-sm' : 'text-white/85 font-medium hover:bg-white/10 hover:text-white'); ?>"
                       <?php if($isActive): ?> aria-current="page" <?php endif; ?>>
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => $item['icon'],'class' => 'h-[18px] w-[18px] shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'class' => 'h-[18px] w-[18px] shrink-0']); ?>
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
                        <span x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms><?php echo e($item['label']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <!-- User Profile Footer -->
            <div class="border-t border-white/10 bg-black/10 p-3 lg:p-4">
                <div class="flex items-center justify-between gap-2" :class="sidebarCollapsed ? 'lg:flex-col lg:justify-center' : ''">
                    <div class="flex min-w-0 items-center gap-2.5" :class="sidebarCollapsed ? 'lg:justify-center' : ''">
                        <span title="<?php echo e($user?->name ?? 'Owner'); ?>" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-orange text-xs font-extrabold text-dark-brown">
                            <?php echo e(strtoupper(substr($user?->name ?? 'U', 0, 2))); ?>

                        </span>
                        <div x-show="!sidebarCollapsed" class="min-w-0">
                            <p class="truncate text-xs font-bold text-white"><?php echo e($user?->name ?? 'Pengguna'); ?></p>
                            <p class="truncate text-[11px] text-emerald-200"><?php echo e($user?->email ?? ''); ?></p>
                        </div>
                    </div>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white">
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
                <div x-show="!sidebarCollapsed" class="mt-2.5 flex items-center justify-between border-t border-white/10 pt-2.5 text-xs text-white/75">
                    <a href="<?php echo e(route('home')); ?>" class="inline-flex items-center gap-1 hover:text-white underline underline-offset-2">
                        <?php if (isset($component)) { $__componentOriginalce262628e3a8d44dc38fd1f3965181bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce262628e3a8d44dc38fd1f3965181bc = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.icon','data' => ['name' => 'home','class' => 'h-3.5 w-3.5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'home','class' => 'h-3.5 w-3.5']); ?>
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
                        <span>Lihat Website Pelanggan</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Column -->
        <div class="flex flex-1 flex-col min-w-0 h-full overflow-hidden">
            <!-- Topbar -->
            <header class="relative z-30 flex min-h-[72px] shrink-0 flex-wrap items-center justify-between gap-x-4 gap-y-3 border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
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

                <div class="flex w-full min-w-0 items-center justify-between gap-2 lg:w-auto lg:justify-end">
                    <?php if(in_array($effectiveRole, ['karyawan', 'juru_masak'], true) && $user): ?>
                        <div class="flex min-w-0 items-center gap-2 rounded-xl border border-cream-200 bg-cream-50 px-2.5 py-1.5 sm:px-3">
                            <span aria-hidden="true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-orange text-xs font-extrabold text-dark-brown"><?php echo e(strtoupper(substr($user->name, 0, 2))); ?></span>
                            <div class="min-w-0 leading-tight">
                                <p class="max-w-[10rem] truncate text-sm font-bold text-dark-brown sm:max-w-[15rem]"><?php echo e($user->name); ?></p>
                                <p class="max-w-[10rem] truncate text-[11px] font-medium text-slate-600 sm:max-w-[15rem]"><?php echo e($staffRoleLabel); ?></p>
                            </div>
                        </div>
                    <?php endif; ?>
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
            <div class="dashboard-scroll min-h-0 flex-1 overflow-y-auto overscroll-none">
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
<?php /**PATH C:\PROJECT\Katering\resources\views/components/dashboard-layout.blade.php ENDPATH**/ ?>