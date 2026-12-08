@props(['title' => null])
@php
    $appName = \App\Models\Setting::getValue('business_name', 'LauKita Catering');
    $waNumber = \App\Models\Setting::getValue('business_whatsapp', '081234567801');
    $address = \App\Models\Setting::getValue('business_address', 'Jl. Panglima Sudirman No. 45, Bojonegoro');
    $cartCount = count(session('catering_cart', []));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? "{$title} - {$appName}" : "{$appName} - Katering Nasi Box & Tumpeng Bojonegoro" }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-cream-100 text-slate-900 pt-[calc(4.5rem+env(safe-area-inset-top))] pb-[calc(4rem+env(safe-area-inset-bottom))] lg:pb-0 overscroll-none" x-data="{ mobileMenuOpen: false, accountMenuOpen: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <!-- Header / Navbar Pelanggan sesuai Prototype (Fixed di atas tanpa space) -->
    <header class="fixed top-0 left-0 right-0 z-40 border-b border-slate-200 bg-cream-50">
        <div class="relative mx-auto flex h-[calc(4.5rem+env(safe-area-inset-top))] max-w-6xl items-center justify-between px-4 pt-[env(safe-area-inset-top)] sm:px-6">
            <a href="{{ route('home') }}" class="flex min-h-11 min-w-0 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
                <img src="{{ asset('images/logo.webp') }}" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-14 w-auto max-w-[110px] object-contain">
            </a>

            <!-- Desktop Navigation -->
            <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-7">
                <a href="{{ route('home') }}" class="text-sm font-semibold transition-colors py-2 {{ request()->routeIs('home') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800' }}">
                    Home
                </a>
                <a href="{{ route('menu.index') }}" class="text-sm font-semibold transition-colors py-2 {{ request()->routeIs('menu.*') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800' }}">
                    Menu
                </a>
                <a href="{{ route('tracking.index') }}" class="text-sm font-semibold transition-colors py-2 {{ request()->routeIs('tracking.*') ? 'text-forest-800 border-b-2 border-forest-700' : 'text-slate-700 hover:text-forest-800' }}">
                    Tracking Pesanan
                </a>
                <a href="{{ route('home') }}#tentang-kami" class="text-sm font-semibold text-slate-700 hover:text-forest-800 py-2">
                    Tentang
                </a>
                <a href="{{ route('home') }}#kontak-kami" class="text-sm font-semibold text-slate-700 hover:text-forest-800 py-2">
                    Kontak
                </a>
            </nav>

            <!-- Action Buttons -->
            <div class="hidden lg:flex items-center gap-3">
                <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-50 min-h-[44px]" aria-label="Keranjang Pesanan">
                    <x-icon name="cart" class="h-4 w-4 text-forest-800" />
                    <span>Keranjang</span>
                    @if($cartCount > 0)
                        <span class="ml-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-forest-700 px-1.5 text-xs font-bold text-white tabular-nums">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isPelanggan())
                        <a href="{{ route('customer.orders.index') }}" class="btn-forest-outline">
                            <span>Riwayat Pesanan</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn-forest-outline">
                            <span>Dashboard ({{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }})</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-forest-800 px-3 py-2 min-h-[44px] inline-flex items-center">
                        Masuk
                    </a>
                @endauth

                <a href="{{ route('checkout.index') }}" class="btn-forest">
                    <span>Pesan Sekarang</span>
                </a>
                @auth
                    @if(auth()->user()->isPelanggan())
                        <x-customer-account-menu />
                    @endif
                @endauth
            </div>

            <!-- Mobile Hamburger Trigger -->
            <div class="flex items-center gap-2 lg:hidden">
                <a href="{{ route('cart.index') }}" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-slate-300 bg-white text-slate-800" aria-label="Keranjang Pesanan">
                    <x-icon name="cart" class="h-5 w-5 text-forest-800" />
                    @if($cartCount > 0)
                        <span class="absolute -top-1 -right-1 inline-flex h-5 min-w-[20px] items-center justify-center rounded-full bg-forest-700 px-1 text-[11px] font-bold text-white">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                <button type="button"
                        @click="mobileMenuOpen = !mobileMenuOpen"
                        :aria-expanded="mobileMenuOpen.toString()"
                        aria-controls="mobile-nav-drawer"
                        :aria-label="mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                        class="inline-flex h-11 items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 text-sm font-semibold text-slate-800 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700">
                    <x-icon name="menu" class="h-5 w-5" />
                    <span>Menu</span>
                </button>
                @auth
                    @if(auth()->user()->isPelanggan())
                        <x-customer-account-menu />
                    @endif
                @endauth
            </div>
        </div>

        <!-- Mobile Slide Menu -->
        <div id="mobile-nav-drawer"
             x-show="mobileMenuOpen"
             @keydown.escape.window="mobileMenuOpen = false"
             style="display: none;"
             class="border-t border-slate-200 bg-white px-4 py-4 lg:hidden">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Home</a>
                <a href="{{ route('menu.index') }}" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Menu Katering</a>
                <a href="{{ route('checkout.index') }}" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Form Pemesanan</a>
                <a href="{{ route('tracking.index') }}" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-800 hover:bg-forest-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">Tracking Pesanan</a>
                @auth
                    @if(auth()->user()->isPelanggan())
                        <a href="{{ route('customer.orders.index') }}" class="min-h-11 rounded-lg bg-forest-50 px-3 py-2.5 text-sm font-bold text-forest-900">Riwayat Pesanan Saya</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="min-h-11 rounded-lg bg-forest-50 px-3 py-2.5 text-sm font-bold text-forest-900">Buka Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="min-h-11 rounded-lg px-3 py-2.5 text-sm font-semibold text-forest-800 hover:bg-forest-50">Masuk Akun / Staff</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Feedback Banners -->
    @if(session('success'))
        <div class="mx-auto mt-4 w-full max-w-6xl px-4 sm:px-6" role="status">
            <div class="flex items-center justify-between gap-3 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-950">
                <div class="flex items-center gap-2.5">
                    <x-icon name="check-circle" class="h-5 w-5 text-emerald-700 shrink-0" />
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mx-auto mt-4 w-full max-w-6xl px-4 sm:px-6" role="alert">
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-950">
                <div class="flex items-center gap-2 font-bold text-red-900">
                    <x-icon name="alert" class="h-5 w-5 text-red-700 shrink-0" />
                    <span>Mohon periksa kembali data yang Anda masukkan:</span>
                </div>
                <ul class="mt-1.5 list-disc pl-6 space-y-0.5 font-medium">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer id="kontak-kami" class="mt-16 border-t border-slate-200 bg-forest-900 text-white">
        <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                <div>
                    <a href="{{ route('home') }}" class="inline-flex items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white" aria-label="LauKita Catering, beranda">
                        <img src="{{ asset('images/logo.webp') }}" alt="LauKita Catering Lezat, Untuk Kita" width="380" height="254" class="h-20 w-auto max-w-[152px] rounded-lg bg-white object-contain p-1">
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
                        <li>Alamat: {{ $address }}</li>
                        <li>WhatsApp: {{ $waNumber }}</li>
                        <li>Jam Operasional: {{ \App\Models\Setting::getValue('operating_hours', '07:00 - 20:00 WIB') }}</li>
                    </ul>
                    <div class="mt-4">
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $waNumber)) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-500 min-h-[44px]">
                            <x-icon name="phone" class="h-4 w-4" />
                            <span>Hubungi WhatsApp Katering</span>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-8 border-t border-forest-800 pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-emerald-200 gap-2">
                <p>&copy; {{ date('Y') }} {{ $appName }}. Seluruh perhitungan harga, kapasitas, dan stok terhubung secara real-time.</p>
                <div class="flex items-center gap-4">
                    <a href="{{ route('menu.index') }}" class="hover:text-white underline">Katalog Menu</a>
                    <a href="{{ route('tracking.index') }}" class="hover:text-white underline">Lacak Pesanan</a>
                    <a href="{{ route('login') }}" class="hover:text-white underline">Portal Internal</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar sesuai Prototype (Home, Menu, Tracking, Kontak) -->
    <nav aria-label="Navigasi Bawah Mobile" class="fixed inset-x-0 bottom-0 z-40 flex min-h-16 items-center justify-around border-t border-slate-200 bg-white pb-[calc(0.375rem+env(safe-area-inset-bottom))] pt-1.5 shadow-lg lg:hidden">
        <a href="{{ route('home') }}" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 {{ request()->routeIs('home') ? 'text-forest-800' : 'text-slate-600' }}">
            <x-icon name="home" class="h-5 w-5" />
            <span class="mt-0.5">Home</span>
        </a>
        <a href="{{ route('menu.index') }}" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 {{ request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'text-forest-800' : 'text-slate-600' }}">
            <x-icon name="utensils" class="h-5 w-5" />
            <span class="mt-0.5">Menu</span>
        </a>
        <a href="{{ route('tracking.index') }}" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700 {{ request()->routeIs('tracking.*') ? 'text-forest-800' : 'text-slate-600' }}">
            <x-icon name="truck" class="h-5 w-5" />
            <span class="mt-0.5">Tracking</span>
        </a>
        <a href="#kontak-kami" class="flex min-h-11 min-w-[64px] flex-col items-center justify-center rounded-lg px-2 py-1 text-xs font-semibold text-slate-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-forest-700">
            <x-icon name="phone" class="h-5 w-5" />
            <span class="mt-0.5">Kontak</span>
        </a>
    </nav>
</body>
</html>
