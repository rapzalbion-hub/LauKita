@extends('layouts.dashboard')
@section('title', 'Wishlist')
@section('page-title', 'Wishlist Saya')

@section('content')
@if($wishlists->isEmpty())
    <div class="bg-zinc-900 border border-white/10 rounded-lg py-16 text-center">
        <p class="text-white/30 text-sm mb-4">Belum ada produk di wishlist.</p>
        <a href="{{ route('shop.index') }}" class="text-red-400 hover:text-red-300 text-sm transition">Jelajahi Produk →</a>
    </div>
@else
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($wishlists as $w)
            <div class="group relative">
                <a href="{{ route('shop.show', $w->product->slug) }}" class="block">
                    <div class="aspect-[3/4] bg-zinc-900 overflow-hidden mb-3">
                        @if($w->product->thumbnail)
                            <img src="{{ $w->product->thumbnail_url }}" alt="{{ $w->product->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <span class="font-bebas text-4xl text-white/10">N9</span>
                            </div>
                        @endif
                    </div>
                    <p class="text-white text-sm font-medium line-clamp-1 group-hover:text-red-400 transition">{{ $w->product->title }}</p>
                    <p class="text-white/60 text-sm">{{ $w->product->formatted_price }}</p>
                </a>
                <form action="{{ route('user.wishlist.remove', $w) }}" method="POST" class="mt-2">
                    @csrf @method('DELETE')
                    <button type="submit" class="text-white/30 hover:text-red-400 text-xs transition">
                        × Hapus dari wishlist
                    </button>
                </form>
            </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $wishlists->links() }}</div>
@endif
@endsection
