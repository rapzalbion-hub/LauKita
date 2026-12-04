@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-10">
            <h1 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider">KERANJANG</h1>
        </div>

        @if($cart->items->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                {{-- Cart Items --}}
                <div class="lg:col-span-2 space-y-4" id="cart-items">
                    @foreach($cart->items as $item)
                        <div class="flex gap-4 bg-zinc-900 p-4 border border-white/10 hover:border-white/20 transition"
                             id="cart-item-{{ $item->id }}">

                            {{-- Image --}}
                            <div class="w-24 h-32 bg-zinc-800 flex-shrink-0 overflow-hidden">
                                @if($item->product->thumbnail)
                                    <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="font-bebas text-2xl text-white/20">N9</span>
                                    </div>
                                @endif
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <h3 class="text-white font-semibold text-sm mb-1">{{ $item->product->title }}</h3>
                                <p class="text-white/40 text-xs mb-3">
                                    {{ $item->variant->color }} / {{ $item->variant->size }}
                                </p>

                                <div class="flex items-center justify-between gap-4">
                                    {{-- Quantity control --}}
                                    <div class="flex items-center gap-0">
                                        <button onclick="updateCart({{ $item->id }}, {{ max(1, $item->quantity - 1) }})"
                                                class="w-8 h-8 border border-white/20 text-white hover:bg-white/5 transition flex items-center justify-center text-sm">−</button>
                                        <span id="qty-{{ $item->id }}" class="w-10 h-8 flex items-center justify-center text-white text-sm border-t border-b border-white/20">
                                            {{ $item->quantity }}
                                        </span>
                                        <button onclick="updateCart({{ $item->id }}, {{ min(10, $item->quantity + 1) }})"
                                                class="w-8 h-8 border border-white/20 text-white hover:bg-white/5 transition flex items-center justify-center text-sm">+</button>
                                    </div>

                                    {{-- Subtotal --}}
                                    <span id="subtotal-{{ $item->id }}" class="text-white font-bold text-sm">
                                        {{ $item->formatted_subtotal }}
                                    </span>

                                    {{-- Remove --}}
                                    <button onclick="removeItem({{ $item->id }})"
                                            class="text-white/30 hover:text-red-500 transition p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Order Summary --}}
                <div class="lg:col-span-1">
                    <div class="bg-zinc-900 border border-white/10 p-6 sticky top-24">
                        <h2 class="font-bebas text-2xl text-white tracking-wider mb-6">RINGKASAN</h2>

                        <div class="space-y-3 mb-6 pb-6 border-b border-white/10">
                            <div class="flex justify-between text-sm">
                                <span class="text-white/60">Subtotal</span>
                                <span class="text-white" id="cart-total">{{ $cart->formatted_total }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-white/60">Ongkos Kirim</span>
                                <span class="text-white/40 text-xs">Dihitung saat checkout</span>
                            </div>
                        </div>

                        <div class="flex justify-between text-sm font-bold mb-6">
                            <span class="text-white">Total</span>
                            <span class="text-white text-lg" id="cart-total-2">{{ $cart->formatted_total }}</span>
                        </div>

                        <a href="{{ route('checkout.index') }}"
                           class="block w-full bg-red-600 hover:bg-red-700 text-white text-center py-4 font-bold tracking-wider uppercase text-sm transition-colors">
                            Checkout →
                        </a>

                        <a href="{{ route('shop.index') }}"
                           class="block w-full text-center text-white/40 hover:text-white text-xs py-3 transition">
                            ← Lanjut Belanja
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="py-24 text-center">
                <div class="font-bebas text-8xl text-white/5 tracking-widest mb-6">EMPTY</div>
                <p class="text-white/40 mb-8">Keranjang kamu masih kosong.</p>
                <a href="{{ route('shop.index') }}"
                   class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-4 font-bold tracking-wider uppercase text-sm transition-colors">
                    Mulai Belanja →
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function updateCart(itemId, qty) {
    fetch(`/cart/${itemId}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': window.CSRF_TOKEN, 'Accept': 'application/json' },
        body: JSON.stringify({ quantity: qty })
    })
    .then(r => r.json())
    .then(d => {
        if (d.error) { alert(d.error); return; }
        document.getElementById(`qty-${itemId}`).textContent   = qty;
        document.getElementById(`subtotal-${itemId}`).textContent = d.item_subtotal;
        document.getElementById('cart-total').textContent  = d.cart_total;
        document.getElementById('cart-total-2').textContent = d.cart_total;
    });
}

function removeItem(itemId) {
    if (!confirm('Hapus item dari keranjang?')) return;
    fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': window.CSRF_TOKEN, 'Accept': 'application/json' }
    })
    .then(r => r.json())
    .then(d => {
        document.getElementById(`cart-item-${itemId}`)?.remove();
        document.getElementById('cart-total').textContent  = d.cart_total;
        document.getElementById('cart-total-2').textContent = d.cart_total;
        if (d.cart_count === 0) location.reload();
    });
}
</script>
@endpush
