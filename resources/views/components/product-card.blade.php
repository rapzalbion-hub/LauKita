{{--
    Komponen: product-card
    Kegunaan: Kartu produk yang digunakan di halaman shop dan landing page
    Penggunaan: <x-product-card :product="$product" />
--}}
@props(['product', 'size' => 'normal'])

<a href="{{ route('shop.show', $product->slug) }}"
   class="group block {{ $size === 'large' ? '' : '' }}">

    {{-- Image --}}
    <div class="aspect-[3/4] bg-zinc-900 overflow-hidden relative mb-3">
        @if($product->thumbnail)
            <img src="{{ $product->thumbnail_url }}"
                 alt="{{ $product->title }}"
                 class="w-full h-full object-cover transition duration-500 group-hover:scale-105"
                 loading="lazy">
        @else
            <div class="w-full h-full flex items-center justify-center">
                <span class="font-bebas text-5xl text-white/10 tracking-widest">N9</span>
            </div>
        @endif

        {{-- Badges --}}
        <div class="absolute top-3 left-3 flex flex-col gap-1">
            @if($product->isPreorderActive())
                <span class="bg-red-600 text-white text-[10px] font-bold tracking-wider px-2 py-0.5 uppercase">
                    Preorder
                </span>
            @endif
            @if($product->is_featured)
                <span class="bg-white text-black text-[10px] font-bold tracking-wider px-2 py-0.5 uppercase">
                    Featured
                </span>
            @endif
        </div>

        {{-- Hover overlay --}}
        <div class="absolute inset-0 bg-black/60 flex items-end p-3
                    opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            <span class="w-full bg-white text-black text-center text-xs font-bold tracking-widest py-2.5 uppercase">
                Lihat Detail
            </span>
        </div>
    </div>

    {{-- Info --}}
    <div class="px-1">
        <h3 class="text-white font-medium text-sm line-clamp-1 group-hover:text-red-400 transition mb-0.5">
            {{ $product->title }}
        </h3>
        <div class="flex items-center justify-between">
            <span class="text-white font-bold text-sm">{{ $product->formatted_price }}</span>
            @if($product->preorder_deadline && now()->lt($product->preorder_deadline))
                <span class="text-white/30 text-xs">
                    {{ $product->preorder_deadline->format('d M') }}
                </span>
            @endif
        </div>
        {{-- Colors preview --}}
        @if($product->relationLoaded('variants') && $product->variants->isNotEmpty())
            <div class="flex gap-1 mt-1.5">
                @foreach($product->availableColors() as $color)
                    <span class="text-white/30 text-xs">{{ $color }}</span>
                    @if(!$loop->last)<span class="text-white/20 text-xs">/</span>@endif
                @endforeach
            </div>
        @endif
    </div>
</a>
