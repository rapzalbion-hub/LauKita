@extends('layouts.app')
@section('title', 'Shop')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Page header --}}
        <div class="mb-12">
            <h1 class="font-bebas text-6xl sm:text-8xl text-white tracking-wider leading-none">SHOP</h1>
            <p class="text-white/40 mt-2">{{ $products->total() }} produk tersedia</p>
        </div>

        {{-- Filter bar --}}
        <form method="GET" action="{{ route('shop.index') }}" class="flex flex-col sm:flex-row gap-4 mb-10 pb-8 border-b border-white/10">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari produk..."
                       class="w-full bg-white/5 border border-white/10 text-white placeholder-white/30 px-4 py-3 text-sm
                              focus:outline-none focus:border-red-500 transition">
            </div>
            <select name="sort"
                    class="bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition"
                    onchange="this.form.submit()">
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Terbaru</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
            </select>
            <button type="submit"
                    class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 text-sm font-medium tracking-wider uppercase transition">
                Cari
            </button>
        </form>

        {{-- Product grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse($products as $product)
                <a href="{{ route('shop.show', $product->slug) }}" class="group block">
                    {{-- Image --}}
                    <div class="aspect-[3/4] bg-zinc-900 overflow-hidden relative mb-3">
                        @if($product->thumbnail)
                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->title }}"
                                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="font-bebas text-5xl text-white/10">N9</span>
                            </div>
                        @endif

                        @if($product->isPreorderActive())
                            <div class="absolute top-3 left-3 bg-red-600 text-white text-[10px] font-bold tracking-widest px-2 py-1 uppercase">
                                Preorder
                            </div>
                        @endif

                        {{-- Quick add hover overlay --}}
                        <div class="absolute inset-0 bg-black/60 flex items-end p-3 opacity-0 group-hover:opacity-100 transition-opacity">
                            <span class="w-full bg-white text-black text-center text-xs font-bold tracking-widest py-2.5 uppercase">
                                Lihat Detail
                            </span>
                        </div>
                    </div>

                    {{-- Info --}}
                    <div>
                        <h3 class="text-white text-sm font-medium mb-1 line-clamp-1 group-hover:text-red-400 transition">
                            {{ $product->title }}
                        </h3>
                        <p class="text-white font-bold text-sm">{{ $product->formatted_price }}</p>
                        @if($product->preorder_deadline)
                            <p class="text-white/30 text-xs mt-0.5">
                                Deadline {{ $product->preorder_deadline->format('d M') }}
                            </p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="col-span-4 py-24 text-center">
                    <p class="font-bebas text-5xl text-white/20 tracking-widest mb-3">PRODUK TIDAK DITEMUKAN</p>
                    <p class="text-white/40 text-sm">Coba ubah filter pencarian kamu.</p>
                    <a href="{{ route('shop.index') }}" class="inline-block mt-6 border border-white/30 text-white/60 hover:text-white px-6 py-2 text-sm transition">
                        Reset Filter
                    </a>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($products->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
