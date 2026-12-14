@props(['title' => 'Dashboard', 'role' => null, 'subtitle' => null])
@php
    $appName = \App\Models\Setting::getValue('business_name', 'LauKita Catering');
    $user = auth()->user();
    $effectiveRole = $role ?? ($user?->role ?? 'owner');

    $ownerPendingPaymentBadge = $effectiveRole === 'owner'
        ? \App\Models\Payment::where('verification_status', 'pending')->count()
        : 0;
    $ownerPendingRecipeBadge = $effectiveRole === 'owner'
        ? \App\Models\RecipeChangeProposal::where('status', 'pending')->count()
        : 0;
    $ownerQcBadge = $effectiveRole === 'owner'
        ? \App\Models\Order::where('status', 'packing')->count()
        : 0;
    $ownerDeliveryBadge = $effectiveRole === 'owner'
        ? \App\Models\EmployeeTask::where('task_type', 'pengiriman')
            ->whereIn('status', ['pending', 'dalam_proses', 'dalam_perjalanan', 'bermasalah'])
            ->count()
        : 0;

    $ownerNav = [
        ['label' => 'Dashboard', 'route' => 'owner.dashboard', 'active' => 'owner.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Pesanan', 'route' => 'owner.orders.index', 'active' => 'owner.orders.*', 'icon' => 'orders', 'badge' => $ownerPendingPaymentBadge, 'badgeLabel' => 'bukti bayar pending'],
        ['label' => 'Kalender', 'route' => 'owner.calendar.index', 'active' => 'owner.calendar.*', 'icon' => 'calendar'],
        ['label' => 'Produk', 'route' => 'owner.products.index', 'active' => 'owner.products.*', 'icon' => 'utensils'],
        ['label' => 'Resep & HPP', 'route' => 'owner.recipes.index', 'active' => 'owner.recipes.*', 'icon' => 'receipt', 'badge' => $ownerPendingRecipeBadge, 'badgeLabel' => 'usulan resep pending'],
        ['label' => 'Produksi & Bahan', 'route' => 'owner.production.index', 'active' => 'owner.production.*', 'icon' => 'chef'],
        ['label' => 'Packing & QC', 'route' => 'employee.quality-control.index', 'active' => 'employee.quality-control.*', 'icon' => 'check-circle', 'badge' => $ownerQcBadge, 'badgeLabel' => 'pesanan menunggu QC'],
        ['label' => 'Pengiriman', 'route' => 'employee.deliveries.index', 'active' => 'employee.deliveries.*', 'icon' => 'truck', 'badge' => $ownerDeliveryBadge, 'badgeLabel' => 'pengiriman aktif'],
        ['label' => 'Persediaan', 'route' => 'owner.inventory.index', 'active' => 'owner.inventory.*', 'icon' => 'box'],
        ['label' => 'Pembelian', 'route' => 'owner.purchases.index', 'active' => 'owner.purchases.*', 'icon' => 'cart'],
        ['label' => 'Pengeluaran', 'route' => 'owner.expenses.index', 'active' => 'owner.expenses.*', 'icon' => 'receipt'],
        ['label' => 'Keuangan', 'route' => 'owner.finance.index', 'active' => 'owner.finance.*', 'icon' => 'wallet'],
        ['label' => 'Laporan', 'route' => 'owner.reports.index', 'active' => 'owner.reports.*', 'icon' => 'chart'],
        ['label' => 'Karyawan & Tugas', 'route' => 'owner.employees.index', 'active' => 'owner.employees.*', 'icon' => 'users'],
        ['label' => 'Pelanggan', 'route' => 'owner.customers.index', 'active' => 'owner.customers.*', 'icon' => 'users'],
        ['label' => 'Pengaturan', 'route' => 'owner.settings.index', 'active' => 'owner.settings.*', 'icon' => 'settings'],
    ];

    $kitchenPendingReceiptBadge = $effectiveRole === 'juru_masak'
        ? \App\Models\Purchase::where('status', 'awaiting_receipt')->count()
        : 0;

    $kitchenNav = [
        ['label' => 'Dashboard Dapur', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'dashboard'],
        ['label' => 'Rekap Bahan', 'route' => 'kitchen.ingredients', 'active' => 'kitchen.ingredients', 'icon' => 'box', 'badge' => $kitchenPendingReceiptBadge, 'badgeLabel' => 'belanja menunggu penerimaan'],
        ['label' => 'Stok Gudang', 'route' => 'kitchen.stock', 'active' => 'kitchen.stock', 'icon' => 'package'],
        ['label' => 'Manajemen Resep', 'route' => 'kitchen.recipes', 'active' => 'kitchen.recipes*', 'icon' => 'receipt'],
        ['label' => 'Checklist Dapur', 'route' => 'kitchen.dashboard', 'active' => 'kitchen.dashboard', 'icon' => 'check-circle', 'target' => 'checklist-dapur'],
    ];

    $activeDateQuery = request()->query('date') ? ['date' => request()->query('date')] : [];
    $todayDateQuery = ['date' => \Carbon\Carbon::now('Asia/Jakarta')->toDateString()];

    $employeeAdminBadge = ($effectiveRole === 'karyawan' && $user?->employee_type === 'admin_pesanan')
        ? \App\Models\Payment::where('verification_status', 'pending')->count()
            + \App\Models\Order::whereNull('confirmed_at')->whereIn('status', ['pesanan_dibuat', 'menunggu_dp'])->count()
            + \App\Models\Order::where('status', 'terkirim')->where('remaining_amount', '>', 0)->count()
        : 0;
    $employeeProcurementBadge = ($effectiveRole === 'karyawan' && $user?->employee_type === 'pengadaan')
        ? \App\Models\DailyIngredientChecklist::where('assigned_buyer_id', $user->id)
            ->where('approval_status', 'approved')
            ->where('shopping_status', 'ditugaskan_belanja')
            ->count()
        : 0;
    $employeeQcBadge = ($effectiveRole === 'karyawan' && $user?->employee_type === 'packing_qc')
        ? \App\Models\Order::where('status', 'packing')->count()
        : 0;
    $employeeDeliveryBadge = ($effectiveRole === 'karyawan' && $user?->employee_type === 'pengiriman')
        ? \App\Models\EmployeeTask::where('assigned_to', $user->id)
            ->where('task_type', 'pengiriman')
            ->whereIn('status', ['pending', 'dalam_proses', 'dalam_perjalanan', 'bermasalah'])
            ->count()
        : 0;

    $employeeNav = match($user?->employee_type) {
        'admin_pesanan' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Pesanan & Pembayaran', 'route' => 'employee.admin.orders.index', 'active' => ['employee.admin.orders.index', 'employee.admin.orders.show'], 'icon' => 'orders', 'badge' => $employeeAdminBadge, 'badgeLabel' => 'perlu ditindaklanjuti'],
            ['label' => 'Cek Kapasitas', 'route' => 'employee.admin.capacity.index', 'active' => 'employee.admin.capacity.*', 'icon' => 'calendar'],
            ['label' => 'Input Pesanan Manual', 'route' => 'employee.admin.orders.create', 'active' => 'employee.admin.orders.create', 'icon' => 'plus'],
        ],
        'pengadaan' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'orders', 'query' => array_merge($activeDateQuery, ['type' => 'umum']), 'matchTypes' => ['umum', 'dokumentasi']],
            ['label' => 'Tugas Pengadaan', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => array_merge($activeDateQuery, ['type' => 'semua']), 'excludeTypes' => ['belanja_bahan', 'umum', 'dokumentasi']],
            ['label' => 'Belanja & Nota', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'cart', 'query' => array_merge($activeDateQuery, ['type' => 'belanja_bahan']), 'matchType' => 'belanja_bahan', 'badge' => $employeeProcurementBadge, 'badgeLabel' => 'bahan ditugaskan belanja'],
        ],
        'pengiriman' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard'],
            ['label' => 'Tugas Pengiriman', 'route' => 'employee.deliveries.index', 'active' => 'employee.deliveries.*', 'icon' => 'truck', 'badge' => $employeeDeliveryBadge, 'badgeLabel' => 'pengiriman aktif'],
        ],
        'packing_qc' => [
        ['label' => 'Tugas Lain', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => array_merge($activeDateQuery, ['type' => 'semua']), 'excludeType' => 'packing_pesanan'],
            ['label' => 'Packing & QC', 'route' => 'employee.quality-control.index', 'active' => 'employee.quality-control.*', 'icon' => 'check-circle', 'badge' => $employeeQcBadge, 'badgeLabel' => 'pesanan menunggu QC'],
            ['label' => 'Tugas Packing', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'box', 'query' => array_merge($activeDateQuery, ['type' => 'packing_pesanan']), 'matchType' => 'packing_pesanan'],
        ],
        default => [
        ['label' => 'Dashboard Tugas', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'dashboard', 'query' => ['date' => '7days', 'type' => 'semua'], 'matchRangeOrOther' => true],
        ['label' => 'Tugas Hari Ini', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'orders', 'query' => array_merge($todayDateQuery, ['type' => 'semua']), 'matchTodayOnly' => true],
        ['label' => 'Admin Pesanan', 'route' => 'employee.admin.orders.index', 'active' => 'employee.admin.*', 'icon' => 'orders'],
        ['label' => 'Belanja & Nota', 'route' => 'employee.dashboard', 'active' => 'employee.dashboard', 'icon' => 'cart', 'query' => array_merge($activeDateQuery, ['type' => 'belanja_bahan']), 'matchType' => 'belanja_bahan'],
        ['label' => 'Packing & QC', 'route' => 'employee.quality-control.index', 'active' => 'employee.quality-control.*', 'icon' => 'check-circle'],
        ['label' => 'Tugas Pengiriman', 'route' => 'employee.deliveries.index', 'active' => 'employee.deliveries.*', 'icon' => 'truck'],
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
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} - {{ $appName }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-[100dvh] overflow-x-hidden lg:h-screen lg:h-[100dvh] lg:overflow-hidden bg-cream-100 text-slate-900 overscroll-none" x-data="{ sidebarOpen: false, sidebarCollapsed: false, scrollToDashboardSection(id) { const scroller = document.querySelector('.dashboard-scroll'); const target = document.getElementById(id); if (!target) return; const behavior = window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'; if (window.innerWidth >= 1024 && scroller) { const top = scroller.scrollTop + target.getBoundingClientRect().top - scroller.getBoundingClientRect().top; scroller.scrollTo({ top, behavior }); } else { target.scrollIntoView({ behavior, block: 'start' }); } } }">
    <a href="#dashboard-main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke area kerja
    </a>

    <div class="flex min-h-[100dvh] lg:h-full lg:overflow-hidden">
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
                <a x-show="!sidebarCollapsed" href="{{ route('home') }}" class="flex min-w-0 items-center gap-3 rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                    <span class="flex h-11 w-14 shrink-0 items-center justify-center rounded-lg bg-cream-100 px-1">
                        <img src="{{ asset('images/logo.webp') }}" alt="LauKita" width="380" height="270" class="max-h-10 w-full object-contain">
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-bold leading-tight text-white">{{ $roleTitle }}</span>
                        <span class="mt-0.5 block text-xs font-medium text-white/70">{{ ucfirst(str_replace('_', ' ', $effectiveRole)) }}</span>
                    </span>
                </a>
                <button type="button"
                        @click="sidebarCollapsed = !sidebarCollapsed"
                        :aria-label="sidebarCollapsed ? 'Perluas sidebar' : 'Ciutkan sidebar'"
                        :aria-expanded="(!sidebarCollapsed).toString()"
                        title="Ciutkan atau perluas sidebar"
                        class="hidden h-9 w-9 shrink-0 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white lg:inline-flex">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
                <button type="button"
                        @click="sidebarOpen = false"
                        aria-label="Tutup sidebar"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white lg:hidden">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <!-- Role Switcher shortcut if logged in as Owner -->
            @if($user && $user->isOwner())
                <div class="border-b border-white/10 px-3 py-2.5 lg:px-4">
                    <p x-show="!sidebarCollapsed" class="text-[11px] font-bold uppercase tracking-wider text-white/65">Akses Cepat Portal</p>
                    <div class="mt-1.5 grid gap-1.5 text-xs font-semibold" :class="sidebarCollapsed ? 'grid-cols-1' : 'grid-cols-3'">
                        <a href="{{ route('owner.dashboard') }}" title="Owner" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center {{ $effectiveRole === 'owner' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            <x-icon name="dashboard" class="h-4 w-4 shrink-0" /><span x-show="!sidebarCollapsed">Owner</span><span class="sr-only">Owner</span>
                        </a>
                        <a href="{{ route('kitchen.dashboard') }}" title="Dapur" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center {{ $effectiveRole === 'juru_masak' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            <x-icon name="chef" class="h-4 w-4 shrink-0" /><span x-show="!sidebarCollapsed">Dapur</span><span class="sr-only">Dapur</span>
                        </a>
                        <a href="{{ route('employee.dashboard') }}" title="Karyawan" class="flex min-h-9 items-center justify-center gap-1 rounded-md px-2 text-center {{ $effectiveRole === 'karyawan' ? 'bg-terracotta-strong text-white font-bold' : 'text-white/80 hover:bg-white/10 hover:text-white' }}">
                            <x-icon name="users" class="h-4 w-4 shrink-0" /><span x-show="!sidebarCollapsed">Karyawan</span><span class="sr-only">Karyawan</span>
                        </a>
                    </div>
                </div>
            @endif

            <!-- Navigation Links -->
            <nav aria-label="Menu Operasional" class="sidebar-scroll min-h-0 flex-1 overflow-y-auto px-2 py-3 space-y-1 lg:px-3">
                @foreach($navItems as $item)
                    @php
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
                            } elseif (! empty($item['matchTypes'])) {
                                $isActive = in_array($reqType, $item['matchTypes'], true);
                            } elseif (isset($item['excludeType'])) {
                                $isActive = $reqType !== $item['excludeType'];
                            } elseif (! empty($item['excludeTypes'])) {
                                $isActive = ! in_array($reqType, $item['excludeTypes'], true);
                            }
                        }
                    @endphp
                    <a href="{{ $url }}"
                       title="{{ $item['label'] }}{{ ! empty($item['badge']) ? ' (' . $item['badge'] . ' ' . ($item['badgeLabel'] ?? 'pending') . ')' : '' }}"
                       @if(! empty($item['target']) && request()->routeIs($item['active']))
                           @click.prevent="sidebarOpen = false; scrollToDashboardSection('{{ $item['target'] }}')"
                       @endif
                       :class="sidebarCollapsed ? 'justify-center px-3' : 'gap-3 px-3.5'"
                       class="relative flex items-center rounded-lg py-2.5 text-sm transition-colors min-h-[44px] {{ $isActive ? 'bg-terracotta-strong text-white font-bold shadow-sm' : 'text-white/85 font-medium hover:bg-white/10 hover:text-white' }}"
                       @if($isActive) aria-current="page" @endif>
                        <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0" />
                        <span x-show="!sidebarCollapsed" x-transition.opacity.duration.150ms class="min-w-0 flex-1 truncate">{{ $item['label'] }}</span>
                        @if(! empty($item['badge']) && $item['badge'] > 0)
                            <span x-show="!sidebarCollapsed"
                                  aria-label="{{ $item['badge'] }} {{ $item['badgeLabel'] ?? 'menunggu' }}"
                                  class="inline-flex min-w-5 shrink-0 items-center justify-center rounded-full px-1.5 py-0.5 text-[11px] font-extrabold leading-none tabular-nums {{ $isActive ? 'bg-white text-dark-brown' : 'bg-soft-orange text-dark-brown' }}">
                                {{ $item['badge'] }}
                            </span>
                            <span x-show="sidebarCollapsed"
                                  style="display: none;"
                                  aria-hidden="true"
                                  class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-soft-orange"></span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <!-- User Profile Footer -->
            <div class="border-t border-white/10 bg-black/10 p-3 lg:p-4">
                <div class="flex items-center justify-between gap-2" :class="sidebarCollapsed ? 'lg:flex-col lg:justify-center' : ''">
                    <div class="flex min-w-0 items-center gap-2.5" :class="sidebarCollapsed ? 'lg:justify-center' : ''">
                        <span title="{{ $user?->name ?? 'Owner' }}" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-orange text-xs font-extrabold text-dark-brown">
                            {{ strtoupper(substr($user?->name ?? 'U', 0, 2)) }}
                        </span>
                        <div x-show="!sidebarCollapsed" class="min-w-0">
                            <p class="truncate text-xs font-bold text-white">{{ $user?->name ?? 'Pengguna' }}</p>
                            <p class="truncate text-[11px] text-emerald-200">{{ $user?->email ?? '' }}</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-white/80 hover:bg-white/10 hover:text-white">
                            <x-icon name="logout" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
                <div x-show="!sidebarCollapsed" class="mt-2.5 flex items-center justify-between border-t border-white/10 pt-2.5 text-xs text-white/75">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-white underline underline-offset-2">
                        <x-icon name="home" class="h-3.5 w-3.5" />
                        <span>Lihat Website Pelanggan</span>
                    </a>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Column -->
        <div class="flex flex-1 flex-col min-w-0 lg:h-full lg:overflow-hidden">
            <!-- Topbar -->
            <header class="relative z-30 flex min-h-[72px] shrink-0 flex-wrap items-center justify-between gap-x-4 gap-y-3 border-b border-slate-200 bg-white px-4 py-3 sm:px-6">
                <div class="flex w-full min-w-0 items-start gap-3 lg:w-auto lg:items-center">
                    <button type="button"
                            @click="sidebarOpen = true"
                            aria-label="Buka menu sidebar"
                            aria-controls="internal-sidebar"
                            :aria-expanded="sidebarOpen.toString()"
                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-800 lg:hidden">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900 leading-snug">{{ $title }}</h1>
                        @if($subtitle)
                            <p class="mt-0.5 text-xs sm:text-sm font-medium text-slate-600 leading-relaxed">{{ $subtitle }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex w-full min-w-0 flex-col gap-2.5 lg:w-auto lg:flex-row lg:flex-wrap lg:items-center lg:justify-end">
                    @if(in_array($effectiveRole, ['karyawan', 'juru_masak'], true) && $user)
                        <div class="flex w-full min-w-0 items-center gap-2.5 rounded-xl border border-cream-200 bg-cream-50 px-3 py-2 lg:w-auto">
                            <span aria-hidden="true" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-soft-orange text-xs font-extrabold text-dark-brown">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            <div class="min-w-0 leading-tight">
                                <p class="truncate text-sm font-bold text-dark-brown lg:max-w-[14rem]">{{ $user->name }}</p>
                                <p class="truncate text-[11px] font-medium text-slate-600 lg:max-w-[14rem]">{{ $staffRoleLabel }}</p>
                            </div>
                        </div>
                    @endif
                    @isset($headerActions)
                        <div class="w-full min-w-0 lg:w-auto">
                            {{ $headerActions }}
                        </div>
                    @else
                        <span class="hidden sm:inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-cream-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                            <x-icon name="calendar" class="h-4 w-4 text-forest-800" />
                            <span>{{ \Carbon\Carbon::now('Asia/Jakarta')->translatedFormat('d M Y') }}</span>
                        </span>
                    @endisset
                </div>
            </header>

            <!-- Scrollable Content Wrapper -->
            <div class="dashboard-scroll min-w-0 lg:min-h-0 lg:flex-1 lg:overflow-y-auto overscroll-none">
                <!-- Alerts -->
                <div class="px-4 sm:px-6">
                    @if(session('success'))
                        <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-950" role="status">
                            <x-icon name="check-circle" class="h-5 w-5 text-emerald-700 shrink-0" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mt-4 rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-950" role="alert">
                            <div class="flex items-center gap-2 font-bold text-red-900">
                                <x-icon name="alert" class="h-5 w-5 text-red-700 shrink-0" />
                                <span>Terdapat kesalahan validasi:</span>
                            </div>
                            <ul class="mt-1 list-disc pl-6 space-y-0.5 font-medium">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>

                <!-- Page Body -->
                <main id="dashboard-main" class="p-4 pb-[calc(2.5rem+env(safe-area-inset-bottom))] sm:p-6 lg:pb-8">
                    {{ $slot }}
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
            <x-icon name="check-circle" class="h-5 w-5 shrink-0" x-show="type !== 'error'" />
            <x-icon name="alert" class="h-5 w-5 shrink-0 text-red-700" x-show="type === 'error'" />
            <span x-text="message"></span>
        </div>
    </div>
</body>
</html>
