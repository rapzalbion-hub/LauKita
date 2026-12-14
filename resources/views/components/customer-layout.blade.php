@props(['title' => null])
@php
    $appName = \App\Models\Setting::getValue('business_name', 'LauKita Catering');
    $waNumber = \App\Models\Setting::getValue('business_whatsapp', '081234567801');
    $address = \App\Models\Setting::getValue('business_address', 'Jl. Panglima Sudirman No. 45, Bojonegoro');
    $cartCount = collect(session('catering_cart', []))->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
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
<body class="min-h-screen flex flex-col bg-cream-100 text-slate-900 pt-[calc(4.5rem+env(safe-area-inset-top))] xl:pt-[calc(5rem+env(safe-area-inset-top))] overscroll-none" x-data="{ mobileMenuOpen: false, accountMenuOpen: false, customerProfileOpen: false }">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-lg focus:bg-forest-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white">
        Langsung ke konten utama
    </a>

    <header class="fixed inset-x-0 top-0 z-40 border-b border-forest-200 bg-cream-100 shadow-sm">
        <div class="relative mx-auto flex h-[calc(4.5rem+env(safe-area-inset-top))] max-w-7xl items-center justify-between gap-4 px-4 pt-[env(safe-area-inset-top)] sm:px-6 xl:h-[calc(5rem+env(safe-area-inset-top))] xl:px-8">
            <a href="{{ route('home') }}" class="flex h-12 w-[120px] shrink-0 items-center rounded-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest-700" aria-label="LauKita Catering, beranda">
                <img src="{{ asset('images/logo.webp') }}" alt="LauKita Catering" width="380" height="254" class="max-h-12 w-full object-contain">
            </a>

            <nav aria-label="Navigasi utama" class="hidden items-center gap-5 whitespace-nowrap xl:flex 2xl:gap-7">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta {{ request()->routeIs('home') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown' }}">Home</a>
                <a href="{{ route('menu.index') }}" @if(request()->routeIs('menu.*') || request()->routeIs('checkout.*')) aria-current="page" @endif class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta {{ request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown' }}">Menu</a>
                <a href="{{ route('tracking.index') }}" @if(request()->routeIs('tracking.*')) aria-current="page" @endif class="relative inline-flex min-h-11 items-center text-sm font-semibold transition-colors hover:text-terracotta {{ request()->routeIs('tracking.*') ? 'text-terracotta after:absolute after:inset-x-0 after:bottom-0 after:h-0.5 after:bg-terracotta' : 'text-warm-brown' }}">Tracking Pesanan</a>
                <a href="{{ route('home') }}#tentang-kami" class="inline-flex min-h-11 items-center text-sm font-semibold text-warm-brown transition-colors hover:text-terracotta">Tentang</a>
                <a href="{{ route('home') }}#kontak-kami" class="inline-flex min-h-11 items-center text-sm font-semibold text-warm-brown transition-colors hover:text-terracotta">Kontak</a>
            </nav>

            <div class="hidden shrink-0 items-center gap-3 xl:flex">
                <a href="{{ route('cart.index') }}" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-forest-200 bg-white text-warm-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta" aria-label="Keranjang, {{ $cartCount }} produk" title="Keranjang ({{ $cartCount }})">
                    <x-icon name="cart" class="h-5 w-5" />
                    @if($cartCount > 0)
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-terracotta px-1 text-[11px] font-bold text-white tabular-nums">{{ $cartCount }}</span>
                    @endif
                </a>

                @auth
                    @if(auth()->user()->isPelanggan())
                        <a href="{{ route('customer.orders.index') }}" @if(request()->routeIs('customer.orders.index')) aria-current="page" @endif class="inline-flex min-h-11 items-center whitespace-nowrap rounded-lg border border-forest-200 bg-white px-3 text-sm font-semibold transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta {{ request()->routeIs('customer.orders.index') ? 'border-terracotta bg-orange-50 text-terracotta' : 'text-warm-brown' }}">Riwayat Pesanan</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center whitespace-nowrap px-1 text-sm font-semibold text-warm-brown hover:text-terracotta">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-warm-brown bg-white px-4 py-2 text-sm font-bold text-dark-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta">
                        <x-icon name="login" class="h-4 w-4 text-warm-brown" />
                        <span>Masuk</span>
                    </a>
                @endauth

                <a href="{{ route('checkout.index') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-lg bg-terracotta px-4 py-2 text-sm font-bold text-white shadow-sm transition-colors hover:bg-orange-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-terracotta">Pesan Sekarang</a>
                @auth
                    @if(auth()->user()->isPelanggan())
                        <x-customer-account-menu />
                    @endif
                @endauth
            </div>

            <div class="absolute right-4 top-1/2 flex -translate-y-1/2 shrink-0 items-center gap-2 sm:right-6 xl:hidden">
                @guest
                    <a href="{{ route('login') }}"
                       class="inline-flex min-h-11 items-center justify-center gap-1.5 whitespace-nowrap rounded-lg border border-warm-brown bg-white px-3 text-xs font-bold text-dark-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                        <x-icon name="login" class="h-4 w-4 text-warm-brown" />
                        <span>Masuk</span>
                    </a>
                @endguest
                <a href="{{ route('cart.index') }}" class="relative inline-flex h-11 w-11 items-center justify-center rounded-lg border border-forest-200 bg-white text-warm-brown shadow-sm hover:border-terracotta hover:bg-orange-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta" aria-label="Keranjang, {{ $cartCount }} produk">
                    <x-icon name="cart" class="h-5 w-5" />
                    @if($cartCount > 0)
                        <span class="absolute -right-1 -top-1 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-terracotta px-1 text-[11px] font-bold text-white tabular-nums">{{ $cartCount }}</span>
                    @endif
                </a>
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" :aria-expanded="mobileMenuOpen.toString()" aria-controls="mobile-nav-drawer" :aria-label="mobileMenuOpen ? 'Tutup menu' : 'Buka menu'" class="inline-flex h-11 w-11 items-center justify-center rounded-lg text-warm-brown hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                    <span x-show="!mobileMenuOpen"><x-icon name="menu" class="h-5 w-5" /></span>
                    <span x-show="mobileMenuOpen"><x-icon name="x" class="h-5 w-5" /></span>
                </button>
            </div>
        </div>

        <div x-show="mobileMenuOpen" x-transition.opacity @click="mobileMenuOpen = false" style="display:none" class="fixed inset-x-0 top-[calc(4.5rem+env(safe-area-inset-top))] bottom-0 z-40 bg-dark-brown/25 xl:hidden" aria-hidden="true"></div>
        <div id="mobile-nav-drawer" x-show="mobileMenuOpen" x-transition.origin.top @keydown.escape.window="mobileMenuOpen = false" style="display:none" class="fixed inset-x-0 top-[calc(4.5rem+env(safe-area-inset-top))] z-50 max-h-[calc(100dvh-4.5rem-env(safe-area-inset-top))] overflow-y-auto border-t border-forest-200 bg-cream-100 px-4 py-3 shadow-xl xl:hidden" role="region" aria-label="Menu navigasi">
            <nav aria-label="Navigasi pelanggan" class="mx-auto flex max-w-xl flex-col gap-1">
                <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('home') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100' }}"><x-icon name="home" class="h-4 w-4" />Home</a>
                <a href="{{ route('menu.index') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('menu.*') || request()->routeIs('checkout.*') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100' }}"><x-icon name="utensils" class="h-4 w-4" />Menu</a>
                <a href="{{ route('tracking.index') }}" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold {{ request()->routeIs('tracking.*') ? 'bg-cream-100 text-terracotta' : 'text-warm-brown hover:bg-cream-100' }}"><x-icon name="truck" class="h-4 w-4" />Tracking Pesanan</a>
                <a href="{{ route('home') }}#tentang-kami" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-warm-brown hover:bg-cream-100"><svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="11"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>Tentang LauKita</a>
                <a href="{{ route('home') }}#kontak-kami" class="flex min-h-11 items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-semibold text-warm-brown hover:bg-cream-100"><x-icon name="phone" class="h-4 w-4" />Kontak</a>
                <a href="{{ route('checkout.index') }}" class="mt-2 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-bold text-white hover:bg-orange-700"><x-icon name="arrow-right" class="h-4 w-4" />Pesan Sekarang</a>
                @auth
                    @if(auth()->user()->isPelanggan())
                        <div class="mt-3 rounded-xl border border-forest-200 bg-white p-2 shadow-sm">
                            <button type="button" @click="customerProfileOpen = !customerProfileOpen" :aria-expanded="customerProfileOpen.toString()" aria-controls="mobile-customer-account" class="flex min-h-12 w-full items-center gap-3 rounded-lg px-3 py-2 text-left hover:bg-cream-100 focus-visible:outline focus-visible:outline-2 focus-visible:outline-terracotta">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-full border border-forest-200 bg-white text-sm font-bold text-dark-brown">
                                    @if(auth()->user()->avatar_path)
                                        <img src="{{ \App\Services\MediaStorage::url(auth()->user()->avatar_path) }}" alt="" class="h-full w-full object-cover">
                                    @else
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()->name, 0, 1)) }}
                                    @endif
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-bold text-dark-brown">{{ auth()->user()->name }}</span>
                                    <span class="block text-xs text-slate-600">Akun pelanggan</span>
                                </span>
                                <svg class="h-4 w-4 shrink-0 text-warm-brown transition-transform" :class="customerProfileOpen ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                            </button>
                            <div id="mobile-customer-account" x-show="customerProfileOpen" x-collapse class="mt-1 pl-12">
                                <a href="{{ route('customer.profile.edit') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><x-icon name="users" class="h-4 w-4" />Profil Saya</a>
                                <a href="{{ route('customer.addresses.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><x-icon name="map-pin" class="h-4 w-4" />Alamat Saya</a>
                                <a href="{{ route('customer.addresses.index') }}#tambah-alamat" class="mb-1 ml-9 inline-flex min-h-9 items-center gap-1 rounded-md border border-forest-300 bg-cream-50 px-3 text-xs font-semibold text-warm-brown hover:border-terracotta hover:bg-cream-100"><x-icon name="plus" class="h-3.5 w-3.5" />Tambah Alamat</a>
                                <a href="{{ route('customer.orders.index') }}" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><x-icon name="orders" class="h-4 w-4" />Pesanan Saya</a>
                                <a href="{{ route('customer.profile.edit') }}#password-heading" class="flex min-h-11 items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-warm-brown hover:bg-cream-100"><x-icon name="settings" class="h-4 w-4" />Pengaturan Akun</a>
                                <form method="POST" action="{{ route('logout') }}" class="mt-2 border-t border-forest-200 pt-2">
                                    @csrf
                                    <button type="submit" class="flex min-h-11 w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm font-semibold text-red-700 hover:bg-red-50"><x-icon name="logout" class="h-4 w-4" />Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('dashboard') }}" class="mt-3 min-h-11 rounded-lg bg-cream-100 px-3 py-2.5 text-sm font-bold text-warm-brown">Buka Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}"
                       class="mt-2 inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-warm-brown bg-white px-4 py-2.5 text-sm font-bold text-dark-brown shadow-sm transition-colors hover:border-terracotta hover:bg-orange-50 hover:text-terracotta">
                        <x-icon name="login" class="h-4 w-4 text-warm-brown" />
                        <span>Masuk Akun</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Feedback Banners -->
    @if(session('info'))
        <div class="mx-auto mt-4 w-full max-w-6xl px-4 sm:px-6" role="status">
            <div class="flex items-center justify-between gap-3 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-950">
                <div class="flex items-center gap-2.5">
                    <x-icon name="alert" class="h-5 w-5 text-amber-700 shrink-0" />
                    <span>{{ session('info') }}</span>
                </div>
            </div>
        </div>
    @endif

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
                        <li>Pemesanan 1-100 box: Minimal H-3 sebelum pengiriman</li>
                        <li>Pemesanan 101-300 box: Minimal H-7 sebelum pengiriman</li>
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

</body>
</html>
