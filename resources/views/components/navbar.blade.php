<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="main-navbar">
    <div class="border-b border-white/0 transition-all duration-300" id="navbar-inner">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                {{-- Logo --}}
                <a href="{{ route('home') }}" class="font-bebas text-2xl tracking-widest text-white hover:text-red-500 transition">
                    NOVUSNINE
                </a>

                {{-- Desktop Nav --}}
                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm text-white/70 hover:text-white transition {{ request()->routeIs('home') ? 'text-white' : '' }}">Home</a>
                    <a href="{{ route('shop.index') }}" class="text-sm text-white/70 hover:text-white transition {{ request()->routeIs('shop.*') ? 'text-white' : '' }}">Shop</a>
                    <a href="{{ route('home') }}#brand" class="text-sm text-white/70 hover:text-white transition">About</a>
                    <a href="{{ route('home') }}#faq" class="text-sm text-white/70 hover:text-white transition">FAQ</a>
                </nav>

                {{-- Right Actions --}}
                <div class="flex items-center gap-4">
                    {{-- Cart --}}
                    @auth
                        <a href="{{ route('cart.index') }}" class="relative text-white/70 hover:text-white transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            @php $cartCount = auth()->user()->cart?->total_items ?? 0; @endphp
                            @if($cartCount > 0)
                                <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-medium">
                                    {{ $cartCount > 9 ? '9+' : $cartCount }}
                                </span>
                            @endif
                        </a>
                    @endauth

                    {{-- Auth buttons / User menu --}}
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center gap-2 text-sm text-white/70 hover:text-white transition">
                                <img src="{{ auth()->user()->avatar_url }}"
                                     alt="{{ auth()->user()->name }}"
                                     class="w-8 h-8 rounded-full object-cover border border-white/20">
                                <span class="hidden sm:block">{{ Str::words(auth()->user()->name, 1, '') }}</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                 class="absolute right-0 mt-2 w-48 bg-zinc-900 border border-white/10 rounded-xl overflow-hidden shadow-2xl">
                                @if(auth()->user()->isAdmin())
                                    <a href="/admin" class="flex items-center gap-2 px-4 py-3 text-sm text-red-400 hover:bg-white/5 transition border-b border-white/10">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        Admin Panel
                                    </a>
                                @endif
                                <a href="{{ route('user.dashboard') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-white/70 hover:text-white hover:bg-white/5 transition">
                                    Dashboard
                                </a>
                                <a href="{{ route('user.orders.index') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-white/70 hover:text-white hover:bg-white/5 transition">
                                    Pesanan
                                </a>
                                <a href="{{ route('user.profile') }}" class="flex items-center gap-2 px-4 py-3 text-sm text-white/70 hover:text-white hover:bg-white/5 transition">
                                    Profil
                                </a>
                                <form action="{{ route('logout') }}" method="POST" class="border-t border-white/10">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-3 text-sm text-white/70 hover:text-white hover:bg-white/5 transition">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-white/70 hover:text-white transition hidden sm:block">Masuk</a>
                        <a href="{{ route('register') }}" class="text-sm bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition font-medium">
                            Daftar
                        </a>
                    @endauth

                    {{-- Mobile menu toggle --}}
                    <button id="mobile-menu-toggle" class="md:hidden text-white/70 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobile-menu" class="hidden md:hidden bg-black border-t border-white/10">
            <nav class="px-4 py-4 space-y-2">
                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white rounded-lg hover:bg-white/5 transition">Home</a>
                <a href="{{ route('shop.index') }}" class="block px-4 py-2 text-sm text-white/70 hover:text-white rounded-lg hover:bg-white/5 transition">Shop</a>
                <a href="{{ route('home') }}#brand" class="block px-4 py-2 text-sm text-white/70 hover:text-white rounded-lg hover:bg-white/5 transition">About</a>
                <a href="{{ route('home') }}#faq" class="block px-4 py-2 text-sm text-white/70 hover:text-white rounded-lg hover:bg-white/5 transition">FAQ</a>
            </nav>
        </div>
    </div>
</header>

<script>
    // Scroll effect
    const navbar = document.getElementById('main-navbar');
    const navbarInner = document.getElementById('navbar-inner');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('bg-black/95', 'backdrop-blur-md');
            navbarInner.classList.add('border-white/10');
        } else {
            navbar.classList.remove('bg-black/95', 'backdrop-blur-md');
            navbarInner.classList.remove('border-white/10');
        }
    });

    // Mobile menu toggle
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });
</script>
