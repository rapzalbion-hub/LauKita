<x-customer-layout title="Menu Katering">
    <div data-home-animations class="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <!-- Header Banner Katalog Menu dengan Foto menu-katering.webp sesuai Prototype Website Pelanggan - Menu -->
        <div data-gsap-hero-box class="relative card-surface overflow-hidden mb-6 bg-white">
            <img src="{{ asset('images/menu-katering.webp') }}"
                 alt="Banner Menu Katering AyamQu"
                 width="1200"
                 height="320"
                 fetchpriority="high"
                 class="absolute inset-0 h-full w-full object-cover object-right">
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/95 to-transparent sm:via-white/85" aria-hidden="true"></div>

            <div class="relative z-10 p-6 sm:p-8 max-w-xl">
                <h1 data-gsap-hero class="text-2xl sm:text-3xl font-extrabold text-slate-900">Menu Katering</h1>
                <p data-gsap-hero class="mt-1 text-sm font-medium text-slate-700">Pilihan terbaik untuk acara Anda</p>

                <!-- Category Tabs (Semua | Nasi Box | Tumpeng) sesuai Prototype -->
                <div data-gsap-hero class="mt-5 flex flex-wrap items-center gap-2.5" role="tablist" aria-label="Filter Kategori Menu">
                    <a href="{{ route('menu.index', ['category' => 'semua']) }}"
                       class="inline-flex items-center rounded-full px-5 py-2 text-sm font-bold transition-colors min-h-[44px] {{ $activeCategory === 'semua' ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-800 border border-slate-300 hover:bg-forest-50' }}">
                        Semua
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('menu.index', ['category' => $cat->slug]) }}"
                           class="inline-flex items-center rounded-full px-5 py-2 text-sm font-bold transition-colors min-h-[44px] {{ $activeCategory === $cat->slug ? 'bg-forest-700 text-white shadow-sm' : 'bg-white text-slate-800 border border-slate-300 hover:bg-forest-50' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Form Pencarian -->
        <div data-gsap-reveal class="flex justify-end mb-5">
            <form method="GET" action="{{ route('menu.index') }}" class="flex w-full sm:w-auto items-center gap-2">
                <input type="hidden" name="category" value="{{ $activeCategory }}">
                <label for="menu-search" class="sr-only">Cari menu</label>
                <input type="search" id="menu-search" name="q" value="{{ $search }}" placeholder="Cari paket atau menu..." class="input-catering sm:w-72">
                <button type="submit" class="btn-forest px-4">
                    <x-icon name="search" class="h-4 w-4" />
                    <span>Cari</span>
                </button>
            </form>
        </div>

        <!-- Product Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($products as $product)
                <article data-gsap-batch-item class="group card-surface flex flex-col overflow-hidden hover:shadow-md transition-shadow">
                    <a href="{{ route('menu.show', $product->slug) }}" class="block overflow-hidden">
                        <x-food-illustration :code="$product->code" :name="$product->name" :photoPath="$product->photo_path" class="h-52 w-full" />
                    </a>

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-forest-800">{{ $product->category?->name }}</span>
                                <h2 class="text-lg font-extrabold text-slate-900">
                                    <a href="{{ route('menu.show', $product->slug) }}" class="hover:text-forest-800">{{ $product->name }}</a>
                                </h2>
                            </div>
                            <span class="text-lg font-extrabold text-forest-800 tabular-nums">
                                Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-slate-600">
                            @if(!empty($product->contents_list))
                                {{ implode(', ', $product->contents_list) }}
                            @else
                                {{ $product->description }}
                            @endif
                        </p>

                        @if(!$product->uses_rice)
                            <div class="mt-2 rounded-lg bg-amber-50 border border-amber-200 px-3 py-1.5 text-xs font-bold text-amber-900">
                                Paket ini tidak menggunakan nasi (1 ekor ayam bakar utuh).
                            </div>
                        @endif

                        <div class="mt-auto pt-5 flex items-center justify-between gap-3 border-t border-slate-100">
                            <span class="text-xs font-semibold text-slate-600">
                                @if($product->counts_toward_box_capacity)
                                    Min. total 20 box (bisa campur)
                                @else
                                    Untuk {{ $product->capacity_people ?? 10 }} orang ({{ $product->unit }})
                                @endif
                            </span>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('menu.show', $product->slug) }}" class="btn-neutral px-3 py-2 text-xs">
                                    Detail
                                </a>
                                <form method="POST" action="{{ route('cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="{{ $product->min_order }}">
                                    <input type="hidden" name="redirect_to" value="checkout">
                                    <button type="submit" class="btn-forest px-4 py-2 text-xs">
                                        Pilih
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full card-surface p-10 text-center">
                    <p class="text-base font-bold text-slate-900">Tidak ada menu yang cocok dengan filter pencarian.</p>
                    <p class="mt-1 text-sm text-slate-600">Silakan pilih kategori Semua atau ubah kata kunci pencarian Anda.</p>
                    <a href="{{ route('menu.index') }}" class="mt-4 btn-forest-outline">Tampilkan Semua Menu</a>
                </div>
            @endforelse
        </div>
    </div>
</x-customer-layout>
