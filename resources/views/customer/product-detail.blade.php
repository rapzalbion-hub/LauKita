<x-customer-layout :title="$product->name">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <a href="{{ route('menu.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-forest-800 hover:underline min-h-[44px]">
            <x-icon name="arrow-left" class="h-4 w-4" />
            <span>Kembali ke Daftar Menu</span>
        </a>

        <div class="mt-4 card-surface overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-6 bg-cream-50 flex items-center justify-center p-6">
                    <div class="w-full overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                        <x-food-illustration :code="$product->code" :name="$product->name" :photoPath="$product->photo_path" class="h-56 w-full sm:h-80" />
                    </div>
                </div>

                <div class="lg:col-span-6 p-6 sm:p-8 flex flex-col">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="rounded-full bg-forest-50 border border-forest-200 px-3 py-1 text-xs font-bold text-forest-800">
                            {{ $product->category?->name }}
                        </span>
                        <span class="text-xs font-semibold text-slate-600">Kode: {{ $product->code }}</span>
                    </div>

                    <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-slate-900">{{ $product->name }}</h1>
                    <p class="mt-2 text-2xl font-extrabold text-forest-800 tabular-nums">
                        Rp{{ number_format((float) $product->price, 0, ',', '.') }}
                        <span class="text-sm font-medium text-slate-600">/ {{ $product->unit }}</span>
                    </p>

                    <p class="mt-3 text-sm text-slate-700 leading-relaxed">{{ $product->description }}</p>

                    @if(!empty($product->contents_list))
                        <div class="mt-4">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-slate-600">Komposisi Isi Menu:</h2>
                            <ul class="mt-2 grid grid-cols-1 gap-2 text-sm font-medium text-slate-800 min-[360px]:grid-cols-2">
                                @foreach($product->contents_list as $item)
                                    <li class="flex items-center gap-2">
                                        <x-icon name="check-circle" class="h-4 w-4 text-forest-700 shrink-0" />
                                        <span>{{ $item }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(!$product->uses_rice)
                        <div class="mt-4 rounded-lg border border-amber-300 bg-amber-50 p-3 text-xs font-bold text-amber-900">
                            Catatan: {{ $product->name }} tidak menggunakan nasi (berisi 1 ekor ayam bakar utuh).
                        </div>
                    @endif

                    <form method="POST" action="{{ route('cart.add') }}" class="mt-6 space-y-4 border-t border-slate-200 pt-5">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quantity" class="block text-sm font-bold text-slate-800 mb-1">
                                    Jumlah ({{ $product->unit }})
                                </label>
                                <input type="number"
                                       id="quantity"
                                       name="quantity"
                                       min="{{ $product->counts_toward_box_capacity ? 1 : $product->min_order }}"
                                       value="{{ old('quantity', $product->min_order) }}"
                                       required
                                       class="input-catering tabular-nums">
                                <p class="mt-1 text-xs text-slate-600">
                                    @if($product->counts_toward_box_capacity)
                                        Minimum total pemesanan 20 box (boleh dicampur antar Paket A - C).
                                    @else
                                        Minimum pemesanan: {{ $product->min_order }} {{ $product->unit }}
                                    @endif
                                </p>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-bold text-slate-800 mb-1">Catatan Menu (Opsional)</label>
                                <input type="text" id="notes" name="notes" placeholder="Contoh: Sambal pisah" class="input-catering">
                            </div>
                        </div>

                        @guest
                            <p class="rounded-xl border border-amber-200 bg-amber-50/80 px-3.5 py-2.5 text-xs font-semibold text-amber-950">
                                Silakan <a href="{{ route('login') }}" class="underline font-bold">masuk</a> atau <a href="{{ route('register') }}" class="underline font-bold">daftar akun pelanggan</a> terlebih dahulu untuk melanjutkan pemesanan.
                            </p>
                        @endguest

                        <div class="flex flex-col gap-2 pt-2 sm:flex-row sm:items-center sm:gap-3">
                            <button type="submit" name="redirect_to" value="checkout" class="btn-forest min-h-11 w-full justify-center sm:flex-1">
                                <span>Pesan Sekarang</span>
                            </button>
                            <button type="submit" name="redirect_to" value="cart" class="btn-forest-outline min-h-11 w-full justify-center sm:w-auto">
                                <x-icon name="cart" class="h-4 w-4" />
                                <span>Tambah ke Keranjang</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
