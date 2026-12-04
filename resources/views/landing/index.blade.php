@extends('layouts.app')

@section('title', 'NOVUSNINE')
@section('description', 'Premium streetwear preorder platform. Limited drops, unlimited style.')

@push('styles')
<style>
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(40px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes reveal {
        from { clip-path: inset(0 100% 0 0); }
        to   { clip-path: inset(0 0% 0 0); }
    }
    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50%       { transform: translateY(-10px); }
    }
    @keyframes ticker {
        from { transform: translateX(0); }
        to   { transform: translateX(-50%); }
    }
    .animate-fadeUp   { animation: fadeUp 0.8s ease forwards; }
    .animate-float    { animation: float 6s ease-in-out infinite; }
    .animate-ticker   { animation: ticker 20s linear infinite; }
    .hero-grid {
        background-image:
            linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
        background-size: 60px 60px;
    }
    .red-glow {
        box-shadow: 0 0 80px rgba(220, 38, 38, 0.15);
    }
    .countdown-box {
        background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02));
        border: 1px solid rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
    }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════════════════ --}}
{{-- HERO SECTION --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden hero-grid pt-16">

    {{-- Background red accent --}}
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-red-600/5 rounded-full blur-3xl pointer-events-none"></div>

    {{-- Large background text --}}
    <div class="absolute inset-0 flex items-center justify-center overflow-hidden pointer-events-none select-none">
        <span class="font-bebas text-[20vw] text-white/[0.03] leading-none whitespace-nowrap">NOVUSNINE</span>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- Preorder badge --}}
        <div class="inline-flex items-center gap-2 bg-red-600/10 border border-red-600/30 rounded-full px-4 py-2 mb-8
                    opacity-0 animate-fadeUp" style="animation-delay: 0.1s; animation-fill-mode: forwards;">
            <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
            <span class="text-red-400 text-xs font-medium tracking-widest uppercase">Limited Preorder Open</span>
        </div>

        {{-- Main headline --}}
        <h1 class="font-bebas leading-none mb-6 opacity-0 animate-fadeUp" style="animation-delay: 0.2s; animation-fill-mode: forwards;">
            <span class="block text-[14vw] sm:text-[12vw] md:text-[10vw] text-white tracking-widest">NOVUS</span>
            <span class="block text-[14vw] sm:text-[12vw] md:text-[10vw] tracking-widest"
                  style="color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.3);">NINE</span>
        </h1>

        {{-- Tagline --}}
        <p class="text-white/50 text-lg sm:text-xl font-light tracking-wider mb-10 max-w-xl mx-auto
                  opacity-0 animate-fadeUp" style="animation-delay: 0.4s; animation-fill-mode: forwards;">
            Bukan sekadar pakaian. Ini adalah pernyataan.
        </p>

        {{-- CTA Buttons --}}
        <div class="flex flex-col sm:flex-row gap-4 justify-center
                    opacity-0 animate-fadeUp" style="animation-delay: 0.6s; animation-fill-mode: forwards;">
            <a href="{{ route('shop.index') }}"
               class="bg-red-600 hover:bg-red-700 text-white px-8 py-4 font-semibold tracking-wider uppercase text-sm
                      transition-all duration-300 hover:scale-105 red-glow rounded-none">
                Shop Now
            </a>
            <a href="#countdown"
               class="border border-white/30 hover:border-white text-white px-8 py-4 font-semibold tracking-wider uppercase text-sm
                      transition-all duration-300 hover:bg-white/5 rounded-none">
                Lihat Preorder
            </a>
        </div>

        {{-- Scroll indicator --}}
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 opacity-0 animate-fadeUp" style="animation-delay: 1s; animation-fill-mode: forwards;">
            <div class="flex flex-col items-center gap-2 animate-float">
                <span class="text-white/30 text-xs tracking-widest uppercase">Scroll</span>
                <div class="w-px h-12 bg-gradient-to-b from-white/30 to-transparent"></div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- TICKER TAPE --}}
{{-- ═══════════════════════════════════════════ --}}
<div class="bg-red-600 py-3 overflow-hidden">
    <div class="flex animate-ticker whitespace-nowrap">
        @for($i = 0; $i < 4; $i++)
            <span class="text-white font-bebas text-xl tracking-[0.3em] px-8">NOVUSNINE</span>
            <span class="text-white/50 font-bebas text-xl tracking-widest px-8">✦</span>
            <span class="text-white font-bebas text-xl tracking-[0.3em] px-8">PREMIUM STREETWEAR</span>
            <span class="text-white/50 font-bebas text-xl tracking-widest px-8">✦</span>
            <span class="text-white font-bebas text-xl tracking-[0.3em] px-8">LIMITED DROPS</span>
            <span class="text-white/50 font-bebas text-xl tracking-widest px-8">✦</span>
        @endfor
    </div>
</div>

{{-- ═══════════════════════════════════════════ --}}
{{-- FEATURED PRODUCTS --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto" id="featured">
    <div class="flex items-end justify-between mb-16">
        <div>
            <span class="text-red-500 text-xs font-medium tracking-widest uppercase mb-3 block">Latest Drop</span>
            <h2 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider leading-none">
                FEATURED<br>
                <span style="color: transparent; -webkit-text-stroke: 1px rgba(255,255,255,0.3);">PRODUCTS</span>
            </h2>
        </div>
        <a href="{{ route('shop.index') }}"
           class="hidden sm:flex items-center gap-2 text-white/60 hover:text-white text-sm transition border-b border-white/20 hover:border-white pb-1">
            View All
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($featuredProducts as $product)
            <a href="{{ route('shop.show', $product->slug) }}"
               class="group relative overflow-hidden bg-zinc-900 block">

                {{-- Product image --}}
                <div class="aspect-[3/4] overflow-hidden bg-zinc-800 relative">
                    @if($product->thumbnail)
                        <img src="{{ $product->thumbnail_url }}"
                             alt="{{ $product->title }}"
                             class="w-full h-full object-cover transition duration-700 group-hover:scale-110">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <span class="font-bebas text-6xl text-white/10 tracking-widest">N9</span>
                        </div>
                    @endif

                    {{-- Preorder badge --}}
                    @if($product->isPreorderActive())
                        <div class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold tracking-widest px-3 py-1 uppercase">
                            Preorder
                        </div>
                    @endif

                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent
                                opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                        <div class="absolute bottom-4 left-4 right-4">
                            <span class="block w-full bg-white text-black text-center text-sm font-bold tracking-widest py-3 uppercase">
                                Lihat Detail
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Product info --}}
                <div class="p-5">
                    <h3 class="font-semibold text-white text-base mb-1 group-hover:text-red-400 transition">
                        {{ $product->title }}
                    </h3>
                    <div class="flex items-center justify-between">
                        <span class="text-white font-bold">{{ $product->formatted_price }}</span>
                        @if($product->preorder_deadline)
                            <span class="text-white/40 text-xs">
                                Deadline: {{ $product->preorder_deadline->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-3 py-20 text-center text-white/30">
                <p class="font-bebas text-4xl tracking-widest mb-2">COMING SOON</p>
                <p class="text-sm">Produk akan segera tersedia.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-8 text-center sm:hidden">
        <a href="{{ route('shop.index') }}" class="inline-block border border-white/30 text-white px-8 py-3 text-sm tracking-wider uppercase hover:bg-white/5 transition">
            Lihat Semua Produk
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- PREORDER COUNTDOWN --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 bg-zinc-900 relative overflow-hidden" id="countdown">
    <div class="absolute inset-0 hero-grid opacity-50"></div>
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-red-600 to-transparent"></div>
    <div class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-red-600 to-transparent"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 text-center">
        <span class="text-red-500 text-xs font-medium tracking-widest uppercase mb-4 block">⚡ Active Preorder</span>
        <h2 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider mb-4">
            JANGAN SAMPAI<br>KEHABISAN
        </h2>
        <p class="text-white/50 mb-12 text-lg">
            Preorder ditutup dalam hitungan waktu. Secure your slot sekarang.
        </p>

        @if($latestProduct && $latestProduct->isPreorderActive())
            {{-- Countdown for latest product --}}
            <div class="mb-8">
                <p class="text-white/40 text-sm mb-6">Preorder untuk: <span class="text-white font-medium">{{ $latestProduct->title }}</span></p>
                <div class="grid grid-cols-4 gap-4 max-w-lg mx-auto" id="countdown-display"
                     data-deadline="{{ $latestProduct->preorder_deadline->toISOString() }}">
                    <div class="countdown-box rounded-lg p-4">
                        <div class="font-bebas text-5xl text-white" id="cd-days">00</div>
                        <div class="text-white/40 text-xs tracking-widest uppercase mt-1">Hari</div>
                    </div>
                    <div class="countdown-box rounded-lg p-4">
                        <div class="font-bebas text-5xl text-white" id="cd-hours">00</div>
                        <div class="text-white/40 text-xs tracking-widest uppercase mt-1">Jam</div>
                    </div>
                    <div class="countdown-box rounded-lg p-4">
                        <div class="font-bebas text-5xl text-white" id="cd-minutes">00</div>
                        <div class="text-white/40 text-xs tracking-widest uppercase mt-1">Menit</div>
                    </div>
                    <div class="countdown-box rounded-lg p-4">
                        <div class="font-bebas text-5xl text-red-500" id="cd-seconds">00</div>
                        <div class="text-white/40 text-xs tracking-widest uppercase mt-1">Detik</div>
                    </div>
                </div>
            </div>
            <a href="{{ route('shop.show', $latestProduct->slug) }}"
               class="inline-block bg-red-600 hover:bg-red-700 text-white px-10 py-4 font-bold tracking-wider uppercase transition-all duration-300 hover:scale-105">
                Preorder Sekarang — {{ $latestProduct->formatted_price }}
            </a>
        @else
            <p class="text-white/40 text-lg">Tidak ada preorder aktif saat ini. Stay tuned!</p>
        @endif
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- BRAND STORY --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto" id="brand">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        {{-- Text --}}
        <div>
            <span class="text-red-500 text-xs font-medium tracking-widest uppercase mb-4 block">Our Story</span>
            <h2 class="font-bebas text-5xl sm:text-6xl text-white tracking-wider leading-tight mb-8">
                BUKAN SEKEDAR<br>
                <span class="text-red-600">BRAND</span>.<br>
                SEBUAH GERAKAN.
            </h2>
            <div class="space-y-4 text-white/60 leading-relaxed">
                <p>
                    NOVUSNINE lahir dari keresahan para pecinta streetwear yang kelelahan dengan produk massal tanpa jiwa.
                    Kami percaya bahwa pakaian adalah ekspresi terdalam dari diri seseorang.
                </p>
                <p>
                    Setiap piece yang kami ciptakan melewati proses kurasi ketat — dari pemilihan material premium
                    hingga detail finishing yang tak kasat mata namun selalu terasa.
                </p>
                <p>
                    NOVUSNINE bukan tentang mengikuti tren. Ini tentang menciptakan identitas yang bertahan jauh
                    melampaui musim fashion.
                </p>
            </div>

            <div class="grid grid-cols-3 gap-6 mt-10 pt-10 border-t border-white/10">
                <div>
                    <div class="font-bebas text-4xl text-red-500">100%</div>
                    <div class="text-white/40 text-xs tracking-wider uppercase mt-1">Premium Material</div>
                </div>
                <div>
                    <div class="font-bebas text-4xl text-red-500">Limited</div>
                    <div class="text-white/40 text-xs tracking-wider uppercase mt-1">Every Drop</div>
                </div>
                <div>
                    <div class="font-bebas text-4xl text-red-500">Local</div>
                    <div class="text-white/40 text-xs tracking-wider uppercase mt-1">Made in ID</div>
                </div>
            </div>
        </div>

        {{-- Visual --}}
        <div class="relative">
            <div class="aspect-square bg-zinc-900 relative overflow-hidden">
                <div class="absolute inset-0 hero-grid"></div>
                <div class="absolute inset-0 flex items-center justify-center">
                    <div class="text-center">
                        <div class="font-bebas text-[20vw] lg:text-[10vw] text-white/5 leading-none">N9</div>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-32 h-32 border border-red-600/30 rounded-full animate-float">
                                <div class="w-full h-full border border-red-600/20 rounded-full m-2"></div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- Decorative corner accents --}}
                <div class="absolute top-0 left-0 w-16 h-16 border-t-2 border-l-2 border-red-600"></div>
                <div class="absolute top-0 right-0 w-16 h-16 border-t-2 border-r-2 border-red-600"></div>
                <div class="absolute bottom-0 left-0 w-16 h-16 border-b-2 border-l-2 border-red-600"></div>
                <div class="absolute bottom-0 right-0 w-16 h-16 border-b-2 border-r-2 border-red-600"></div>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- TESTIMONIALS --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 bg-zinc-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-red-500 text-xs font-medium tracking-widest uppercase mb-4 block">Kata Mereka</span>
            <h2 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider">NOVUSNINE<br>LOVERS</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @php
                $testimonials = [
                    ['name' => 'Rizky A.', 'location' => 'Jakarta', 'text' => 'Kualitasnya gila. Beli hoodie-nya dan langsung jadi favorit. Material tebal banget, detail bordir rapi. Worth every penny!', 'rating' => 5],
                    ['name' => 'Dita M.', 'location' => 'Surabaya', 'text' => 'Sudah 3x order dan selalu puas. Sistem preorder-nya gampang, admin fast respon, packaging rapih banget. Recommended!', 'rating' => 5],
                    ['name' => 'Kevin S.', 'location' => 'Bandung', 'text' => 'Beli cargo pants-nya dan langsung dapet banyak compliment. Designnya minimalis tapi berkarakter. NOVUSNINE nailed it!', 'rating' => 5],
                ];
            @endphp

            @foreach($testimonials as $t)
                <div class="bg-black/50 border border-white/10 p-6 rounded-none hover:border-red-600/30 transition-colors">
                    {{-- Rating --}}
                    <div class="flex gap-1 mb-4">
                        @for($i = 0; $i < $t['rating']; $i++)
                            <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <p class="text-white/70 text-sm leading-relaxed mb-6 italic">"{{ $t['text'] }}"</p>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-red-600 flex items-center justify-center">
                            <span class="font-bold text-xs text-white">{{ substr($t['name'], 0, 1) }}</span>
                        </div>
                        <div>
                            <p class="font-medium text-sm text-white">{{ $t['name'] }}</p>
                            <p class="text-white/30 text-xs">{{ $t['location'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- FAQ --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 px-4 sm:px-6 lg:px-8 max-w-3xl mx-auto" id="faq">
    <div class="text-center mb-16">
        <span class="text-red-500 text-xs font-medium tracking-widest uppercase mb-4 block">Help</span>
        <h2 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider">FAQ</h2>
    </div>

    @php
        $faqs = [
            [
                'q' => 'Apa itu sistem preorder NOVUSNINE?',
                'a' => 'Preorder adalah sistem pemesanan di muka sebelum produk diproduksi. Kamu memesan dan membayar sekarang, lalu produk akan diproduksi dan dikirimkan sesuai estimasi waktu yang tertera.',
            ],
            [
                'q' => 'Apakah saya bisa bayar DP (Down Payment)?',
                'a' => 'Ya! Kamu bisa memilih pembayaran DP 50% di awal, kemudian melunasi sisanya sebelum deadline yang ditetapkan. Jika pelunasan tidak dilakukan tepat waktu, pesanan bisa dibatalkan.',
            ],
            [
                'q' => 'Berapa lama proses verifikasi pembayaran?',
                'a' => 'Verifikasi pembayaran dilakukan secara manual oleh admin dalam waktu 1x24 jam di hari kerja (Senin-Jumat, 09.00-17.00 WIB).',
            ],
            [
                'q' => 'Bagaimana cara upload bukti pembayaran?',
                'a' => 'Setelah checkout, kamu akan diarahkan ke halaman upload bukti pembayaran. Kamu juga bisa mengakses halaman ini dari Dashboard → Pesanan → Upload Bukti Bayar.',
            ],
            [
                'q' => 'Apakah produk bisa dikembalikan atau ditukar?',
                'a' => 'Karena sistem preorder dan produksi terbatas, kami tidak menerima retur kecuali ada cacat produksi dari pihak kami. Pastikan kamu memilih ukuran yang tepat sebelum order.',
            ],
            [
                'q' => 'Berapa lama estimasi pengiriman?',
                'a' => 'Estimasi pengiriman 3-7 hari kerja setelah produk selesai diproduksi dan masuk ke tahap packing. Kamu akan mendapatkan notifikasi beserta nomor resi saat pesanan dikirim.',
            ],
        ];
    @endphp

    <div class="space-y-4">
        @foreach($faqs as $i => $faq)
            <div x-data="{ open: {{ $i === 0 ? 'true' : 'false' }} }"
                 class="border border-white/10 hover:border-white/20 transition-colors">
                <button @click="open = !open"
                        class="w-full flex items-center justify-between px-6 py-5 text-left">
                    <span class="font-medium text-white text-sm pr-4">{{ $faq['q'] }}</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-5 h-5 text-white/40 flex-shrink-0 transition-transform duration-300"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="open" x-collapse class="px-6 pb-5">
                    <p class="text-white/50 text-sm leading-relaxed">{{ $faq['a'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- ═══════════════════════════════════════════ --}}
{{-- CTA BANNER --}}
{{-- ═══════════════════════════════════════════ --}}
<section class="py-24 bg-red-600 relative overflow-hidden">
    <div class="absolute inset-0 hero-grid opacity-10"></div>
    <div class="relative max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-bebas text-5xl sm:text-7xl text-white tracking-wider mb-6">
            SIAP UNTUK<br>DROP BERIKUTNYA?
        </h2>
        <p class="text-white/70 mb-8 text-lg">
            Daftar sekarang dan jadi yang pertama tahu ketika drop baru dibuka.
        </p>
        <a href="{{ route('register') }}"
           class="inline-block bg-white text-red-600 px-10 py-4 font-bold tracking-wider uppercase text-sm
                  hover:bg-black hover:text-white transition-colors duration-300">
            Daftar Gratis →
        </a>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Countdown timer
const display = document.getElementById('countdown-display');
if (display) {
    const deadline = new Date(display.dataset.deadline).getTime();
    function updateCountdown() {
        const now = new Date().getTime();
        const diff = deadline - now;
        if (diff <= 0) {
            display.innerHTML = '<p class="col-span-4 text-white/40 text-center">Preorder telah ditutup</p>';
            return;
        }
        document.getElementById('cd-days').textContent    = String(Math.floor(diff / (1000*60*60*24))).padStart(2,'0');
        document.getElementById('cd-hours').textContent   = String(Math.floor((diff%(1000*60*60*24))/(1000*60*60))).padStart(2,'0');
        document.getElementById('cd-minutes').textContent = String(Math.floor((diff%(1000*60*60))/(1000*60))).padStart(2,'0');
        document.getElementById('cd-seconds').textContent = String(Math.floor((diff%60000)/1000)).padStart(2,'0');
    }
    updateCountdown();
    setInterval(updateCountdown, 1000);
}
</script>
@endpush
