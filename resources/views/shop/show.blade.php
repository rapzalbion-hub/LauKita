@extends('layouts.app')
@section('title', $product->title)

@push('styles')
<style>
    .thumb-active { border-color: #dc2626; }
    .size-btn.selected, .color-btn.selected {
        background: #dc2626; border-color: #dc2626; color: white;
    }
</style>
@endpush

@section('content')
<div class="pt-24 pb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-white/40 text-xs mb-8">
            <a href="{{ route('home') }}" class="hover:text-white transition">Home</a>
            <span>/</span>
            <a href="{{ route('shop.index') }}" class="hover:text-white transition">Shop</a>
            <span>/</span>
            <span class="text-white/70">{{ $product->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 xl:gap-16">

            {{-- ── LEFT: Image Gallery ── --}}
            <div class="space-y-4">
                {{-- Main image --}}
                <div class="aspect-[3/4] bg-zinc-900 overflow-hidden relative" id="main-image-wrapper">
                    <img id="main-image"
                         src="{{ $product->thumbnail_url }}"
                         alt="{{ $product->title }}"
                         class="w-full h-full object-cover">

                    @if($product->isPreorderActive())
                        <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold tracking-widest px-3 py-1.5 uppercase">
                            Preorder Active
                        </div>
                    @endif

                    {{-- Wishlist button --}}
                    @auth
                    <button id="wishlist-btn"
                            data-product-id="{{ $product->id }}"
                            data-wishlisted="{{ $wishlisted ? 'true' : 'false' }}"
                            class="absolute top-4 right-4 w-10 h-10 bg-black/50 backdrop-blur rounded-full flex items-center justify-center
                                   hover:bg-red-600 transition-colors group">
                        <svg id="wishlist-icon" class="w-5 h-5 transition-colors {{ $wishlisted ? 'text-red-500 fill-red-500' : 'text-white fill-transparent' }}"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </button>
                    @endauth
                </div>

                {{-- Thumbnails --}}
                @if($product->images->isNotEmpty())
                    <div class="grid grid-cols-4 gap-2">
                        <button onclick="changeImage('{{ $product->thumbnail_url }}')"
                                class="aspect-square bg-zinc-900 overflow-hidden border-2 border-red-600 thumb-btn">
                            <img src="{{ $product->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                        </button>
                        @foreach($product->images as $img)
                            <button onclick="changeImage('{{ $img->url }}')"
                                    class="aspect-square bg-zinc-900 overflow-hidden border-2 border-transparent hover:border-white/30 transition thumb-btn">
                                <img src="{{ $img->url }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- ── RIGHT: Product Info ── --}}
            <div class="lg:sticky lg:top-24 space-y-6">
                <div>
                    <h1 class="font-bebas text-4xl sm:text-5xl text-white tracking-wider leading-tight mb-2">
                        {{ $product->title }}
                    </h1>
                    <div class="flex items-center gap-4">
                        <span class="font-bold text-2xl text-white">{{ $product->formatted_price }}</span>
                        @if($product->isPreorderActive())
                            <span class="bg-red-600/20 text-red-400 text-xs font-medium px-3 py-1 border border-red-600/30">
                                Preorder
                            </span>
                        @endif
                    </div>
                </div>

                {{-- Countdown --}}
                @if($product->isPreorderActive())
                    <div class="bg-zinc-900 border border-white/10 p-4">
                        <p class="text-white/50 text-xs tracking-widest uppercase mb-3">Preorder ditutup dalam:</p>
                        <div class="flex gap-3" id="product-countdown" data-deadline="{{ $product->preorder_deadline->toISOString() }}">
                            <div class="text-center">
                                <div class="font-bebas text-3xl text-white" id="pc-days">00</div>
                                <div class="text-white/30 text-xs">Hari</div>
                            </div>
                            <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                            <div class="text-center">
                                <div class="font-bebas text-3xl text-white" id="pc-hours">00</div>
                                <div class="text-white/30 text-xs">Jam</div>
                            </div>
                            <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                            <div class="text-center">
                                <div class="font-bebas text-3xl text-white" id="pc-minutes">00</div>
                                <div class="text-white/30 text-xs">Menit</div>
                            </div>
                            <div class="font-bebas text-3xl text-white/30 self-start mt-0.5">:</div>
                            <div class="text-center">
                                <div class="font-bebas text-3xl text-red-500" id="pc-seconds">00</div>
                                <div class="text-white/30 text-xs">Detik</div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Add to cart form --}}
                @auth
                    <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="product_variant_id" id="selected-variant-id" value="">

                        {{-- Color Selector --}}
                        <div class="space-y-2 mb-4">
                            <label class="text-white/60 text-xs tracking-widest uppercase">
                                Warna: <span id="selected-color-label" class="text-white font-medium">Pilih warna</span>
                            </label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($colors as $color)
                                    <button type="button"
                                            onclick="selectColor('{{ $color }}')"
                                            class="color-btn px-4 py-2 border border-white/20 text-white/70 text-sm hover:border-white transition"
                                            data-color="{{ $color }}">
                                        {{ $color }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        {{-- Size Selector --}}
                        <div class="space-y-2 mb-4">
                            <label class="text-white/60 text-xs tracking-widest uppercase">
                                Ukuran: <span id="selected-size-label" class="text-white font-medium">Pilih ukuran</span>
                            </label>
                            <div class="flex flex-wrap gap-2">
                                @foreach($sizes as $size)
                                    <button type="button"
                                            onclick="selectSize('{{ $size }}')"
                                            class="size-btn w-12 h-12 border border-white/20 text-white/70 text-sm font-medium hover:border-white transition"
                                            data-size="{{ $size }}">
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                            <p id="stock-info" class="text-white/40 text-xs"></p>
                        </div>

                        {{-- Quantity --}}
                        <div class="space-y-2 mb-6">
                            <label class="text-white/60 text-xs tracking-widest uppercase">Jumlah</label>
                            <div class="flex items-center gap-0">
                                <button type="button" onclick="changeQty(-1)"
                                        class="w-10 h-10 border border-white/20 text-white hover:bg-white/5 transition flex items-center justify-center">
                                    <span class="text-lg leading-none">−</span>
                                </button>
                                <input type="number" name="quantity" id="quantity-input" value="1" min="1" max="10"
                                       class="w-14 h-10 bg-transparent border-t border-b border-white/20 text-white text-center text-sm
                                              focus:outline-none [appearance:textfield]">
                                <button type="button" onclick="changeQty(1)"
                                        class="w-10 h-10 border border-white/20 text-white hover:bg-white/5 transition flex items-center justify-center">
                                    <span class="text-lg leading-none">+</span>
                                </button>
                            </div>
                        </div>

                        {{-- Add to cart button --}}
                        <button type="submit" id="add-cart-btn"
                                class="w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-wider uppercase text-sm
                                       transition-colors duration-300 disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                            Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="block w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-wider uppercase text-sm
                              text-center transition-colors">
                        Masuk untuk Membeli
                    </a>
                @endauth

                {{-- Success/Error toast --}}
                <div id="cart-toast" class="hidden text-sm py-2 px-4 rounded text-center"></div>

                {{-- Description --}}
                @if($product->description)
                    <div class="pt-6 border-t border-white/10">
                        <h3 class="text-white font-semibold text-sm tracking-wider uppercase mb-3">Deskripsi Produk</h3>
                        <div class="text-white/60 text-sm leading-relaxed prose prose-invert prose-sm max-w-none">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                @endif

                {{-- Shipping info --}}
                <div class="pt-6 border-t border-white/10 space-y-3">
                    @foreach([
                        ['icon' => '🔒', 'text' => 'Pembayaran 100% aman dan terverifikasi'],
                        ['icon' => '📦', 'text' => 'Estimasi pengiriman 3-7 hari kerja setelah produksi'],
                        ['icon' => '✅', 'text' => 'Setiap produk melalui quality control ketat'],
                    ] as $info)
                        <div class="flex items-center gap-3 text-white/40 text-xs">
                            <span>{{ $info['icon'] }}</span>
                            <span>{{ $info['text'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($related->isNotEmpty())
            <div class="mt-24 pt-12 border-t border-white/10">
                <h2 class="font-bebas text-4xl text-white tracking-wider mb-8">PRODUK LAINNYA</h2>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    @foreach($related as $rel)
                        <a href="{{ route('shop.show', $rel->slug) }}" class="group">
                            <div class="aspect-[3/4] bg-zinc-900 overflow-hidden mb-3">
                                @if($rel->thumbnail)
                                    <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->title }}"
                                         class="w-full h-full object-cover transition duration-500 group-hover:scale-105">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="font-bebas text-4xl text-white/10">N9</span>
                                    </div>
                                @endif
                            </div>
                            <h4 class="text-white text-sm font-medium group-hover:text-red-400 transition line-clamp-1">{{ $rel->title }}</h4>
                            <p class="text-white/60 text-sm mt-0.5">{{ $rel->formatted_price }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
let selectedColor = null;
let selectedSize  = null;

function selectColor(color) {
    selectedColor = color;
    document.getElementById('selected-color-label').textContent = color;
    document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('selected'));
    document.querySelector(`.color-btn[data-color="${color}"]`)?.classList.add('selected');
    checkVariant();
}

function selectSize(size) {
    selectedSize = size;
    document.getElementById('selected-size-label').textContent = size;
    document.querySelectorAll('.size-btn').forEach(b => b.classList.remove('selected'));
    document.querySelector(`.size-btn[data-size="${size}"]`)?.classList.add('selected');
    checkVariant();
}

function checkVariant() {
    if (!selectedColor || !selectedSize) return;
    fetch(`/shop/{{ $product->id }}/variant?color=${encodeURIComponent(selectedColor)}&size=${encodeURIComponent(selectedSize)}`)
        .then(r => r.json())
        .then(data => {
            const btn  = document.getElementById('add-cart-btn');
            const info = document.getElementById('stock-info');
            document.getElementById('selected-variant-id').value = data.variant_id ?? '';
            if (data.available) {
                btn.disabled = false;
                info.textContent = `Stok: ${data.stock} pcs`;
                info.className = 'text-green-400 text-xs';
            } else {
                btn.disabled = true;
                info.textContent = 'Stok habis untuk kombinasi ini';
                info.className = 'text-red-400 text-xs';
            }
        });
}

function changeQty(delta) {
    const input = document.getElementById('quantity-input');
    const newVal = Math.max(1, Math.min(10, parseInt(input.value) + delta));
    input.value = newVal;
}

function changeImage(src) {
    document.getElementById('main-image').src = src;
}

// Add to cart AJAX
document.getElementById('add-to-cart-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    if (!document.getElementById('selected-variant-id').value) {
        showToast('Pilih warna dan ukuran terlebih dahulu.', 'error');
        return;
    }
    const data = new FormData(this);
    fetch(this.action, { method: 'POST', body: data, headers: { 'X-CSRF-TOKEN': window.CSRF_TOKEN, 'Accept': 'application/json' } })
        .then(r => r.json())
        .then(d => { showToast(d.message, 'success'); })
        .catch(() => showToast('Terjadi kesalahan.', 'error'));
});

function showToast(msg, type) {
    const t = document.getElementById('cart-toast');
    t.textContent = msg;
    t.className = `text-sm py-2 px-4 rounded text-center ${type === 'success' ? 'bg-green-500/20 text-green-400 border border-green-500/30' : 'bg-red-500/20 text-red-400 border border-red-500/30'}`;
    t.classList.remove('hidden');
    setTimeout(() => t.classList.add('hidden'), 3000);
}

// Wishlist toggle
document.getElementById('wishlist-btn')?.addEventListener('click', function() {
    const productId = this.dataset.productId;
    fetch(`/shop/wishlist/${productId}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': window.CSRF_TOKEN, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(d => {
        if (d.redirect) { window.location.href = d.redirect; return; }
        const icon = document.getElementById('wishlist-icon');
        this.dataset.wishlisted = d.wishlisted ? 'true' : 'false';
        icon.className = `w-5 h-5 transition-colors ${d.wishlisted ? 'text-red-500 fill-red-500' : 'text-white fill-transparent'}`;
    });
});

// Product countdown
const pc = document.getElementById('product-countdown');
if (pc) {
    const deadline = new Date(pc.dataset.deadline).getTime();
    const tick = () => {
        const diff = deadline - Date.now();
        if (diff <= 0) { pc.innerHTML = '<span class="text-white/40 text-sm">Preorder telah ditutup</span>'; return; }
        document.getElementById('pc-days').textContent    = String(Math.floor(diff/86400000)).padStart(2,'0');
        document.getElementById('pc-hours').textContent   = String(Math.floor((diff%86400000)/3600000)).padStart(2,'0');
        document.getElementById('pc-minutes').textContent = String(Math.floor((diff%3600000)/60000)).padStart(2,'0');
        document.getElementById('pc-seconds').textContent = String(Math.floor((diff%60000)/1000)).padStart(2,'0');
    };
    tick(); setInterval(tick, 1000);
}
</script>
@endpush
