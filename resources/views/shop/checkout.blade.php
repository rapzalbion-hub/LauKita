@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
<div class="pt-24 pb-16 min-h-screen">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-10">
            <h1 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider">CHECKOUT</h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Checkout Form --}}
            <div class="lg:col-span-2">
                <form action="{{ route('checkout.store') }}" method="POST" class="space-y-8">
                    @csrf

                    {{-- Shipping Address --}}
                    <div class="bg-zinc-900 border border-white/10 p-6">
                        <h2 class="font-bebas text-2xl text-white tracking-wider mb-6">ALAMAT PENGIRIMAN</h2>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Nama Penerima *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('name') border-red-500 @enderror"
                                       placeholder="Nama lengkap">
                                @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">No. HP *</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required
                                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('phone') border-red-500 @enderror"
                                       placeholder="08xxxxxxxxxx">
                                @error('phone') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Alamat Lengkap *</label>
                                <textarea name="address" rows="3" required
                                          class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition @error('address') border-red-500 @enderror"
                                          placeholder="Jl. contoh No. 123, RT/RW, Kelurahan, Kecamatan">{{ old('address') }}</textarea>
                                @error('address') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Kota *</label>
                                <input type="text" name="city" value="{{ old('city') }}" required
                                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition"
                                       placeholder="Surabaya">
                                @error('city') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Provinsi *</label>
                                <input type="text" name="province" value="{{ old('province') }}" required
                                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition"
                                       placeholder="Jawa Timur">
                                @error('province') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-white/60 text-xs tracking-widest uppercase mb-2">Kode Pos *</label>
                                <input type="text" name="postal_code" value="{{ old('postal_code') }}" required
                                       class="w-full bg-white/5 border border-white/10 text-white px-4 py-3 text-sm focus:outline-none focus:border-red-500 transition"
                                       placeholder="60000">
                                @error('postal_code') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Payment Type --}}
                    <div class="bg-zinc-900 border border-white/10 p-6">
                        <h2 class="font-bebas text-2xl text-white tracking-wider mb-6">METODE PEMBAYARAN</h2>

                        @php $total = $cart->total; @endphp

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Full Payment --}}
                            <label class="payment-option cursor-pointer border-2 border-white/10 hover:border-white/30 p-4 transition has-[:checked]:border-red-600 has-[:checked]:bg-red-600/5">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="payment_type" value="full"
                                           class="mt-1 accent-red-600" {{ old('payment_type', 'full') === 'full' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-white font-semibold text-sm">Bayar Penuh</p>
                                        <p class="text-red-400 font-bold mt-1">Rp {{ number_format($total, 0, ',', '.') }}</p>
                                        <p class="text-white/40 text-xs mt-1">Bayar langsung 100%</p>
                                    </div>
                                </div>
                            </label>

                            {{-- DP Payment --}}
                            <label class="payment-option cursor-pointer border-2 border-white/10 hover:border-white/30 p-4 transition has-[:checked]:border-red-600 has-[:checked]:bg-red-600/5">
                                <div class="flex items-start gap-3">
                                    <input type="radio" name="payment_type" value="dp"
                                           class="mt-1 accent-red-600" {{ old('payment_type') === 'dp' ? 'checked' : '' }}>
                                    <div>
                                        <p class="text-white font-semibold text-sm">Down Payment (DP)</p>
                                        <p class="text-red-400 font-bold mt-1">Rp {{ number_format(round($total * 0.5), 0, ',', '.') }}</p>
                                        <p class="text-white/40 text-xs mt-1">50% sekarang + 50% sebelum deadline</p>
                                        <div class="mt-2 p-2 bg-black/30 text-xs text-white/40">
                                            <div>DP: Rp {{ number_format(round($total * 0.5), 0, ',', '.') }}</div>
                                            <div>Sisa: Rp {{ number_format($total - round($total * 0.5), 0, ',', '.') }}</div>
                                            <div>Deadline pelunasan: 14 hari</div>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        @error('payment_type') <p class="text-red-400 text-xs mt-2">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full bg-red-600 hover:bg-red-700 text-white py-4 font-bold tracking-wider uppercase text-sm transition-colors">
                        Buat Pesanan →
                    </button>
                </form>
            </div>

            {{-- Order Summary --}}
            <div class="lg:col-span-1">
                <div class="bg-zinc-900 border border-white/10 p-6 sticky top-24">
                    <h2 class="font-bebas text-2xl text-white tracking-wider mb-6">PESANAN KAMU</h2>

                    <div class="space-y-4 mb-6">
                        @foreach($cart->items as $item)
                            <div class="flex gap-3">
                                <div class="w-14 h-18 bg-zinc-800 flex-shrink-0 overflow-hidden">
                                    @if($item->product->thumbnail)
                                        <img src="{{ $item->product->thumbnail_url }}" alt="" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-white text-xs font-medium line-clamp-1">{{ $item->product->title }}</p>
                                    <p class="text-white/40 text-xs">{{ $item->variant->color }} / {{ $item->variant->size }}</p>
                                    <p class="text-white/60 text-xs mt-0.5">× {{ $item->quantity }}</p>
                                </div>
                                <span class="text-white text-xs font-semibold">{{ $item->formatted_subtotal }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-white/10 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-white/60">Subtotal</span>
                            <span class="text-white">{{ $cart->formatted_total }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-white/60">Ongkir</span>
                            <span class="text-white/40 text-xs">TBD</span>
                        </div>
                        <div class="flex justify-between font-bold pt-2 border-t border-white/10">
                            <span class="text-white">Total</span>
                            <span class="text-white">{{ $cart->formatted_total }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
