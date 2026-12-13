<x-customer-layout title="Keranjang Pesanan">
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6">
        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-2xl font-extrabold text-slate-900">Keranjang Pesanan</h1>
                <p class="mt-1 text-sm text-slate-600">Periksa kembali jumlah box atau paket tumpeng sebelum melanjutkan ke pemilihan tanggal pengiriman.</p>
            </div>
            <a href="{{ route('menu.index') }}" class="btn-forest-outline min-h-11 justify-center text-xs">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Tambah Menu Lain</span>
            </a>
        </div>

        @if(empty($summary['items']))
            <div class="mt-6 card-surface p-10 text-center">
                <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-forest-50 text-forest-800">
                    <x-icon name="cart" class="h-6 w-6" />
                </span>
                <h2 class="mt-3 text-lg font-extrabold text-slate-900">Keranjang Pesanan Anda Masih Kosong</h2>
                <p class="mt-1 text-sm text-slate-600">Pilih Paket A, Paket B, Paket C, atau Tumpeng untuk memulai pemesanan.</p>
                <div class="mt-5">
                    <a href="{{ route('menu.index') }}" class="btn-forest">Lihat Katalog Menu</a>
                </div>
            </div>
        @else
            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <form method="POST" action="{{ route('cart.update') }}" class="card-surface overflow-hidden">
                        @csrf
                        @method('PUT')

                        <div class="divide-y divide-slate-200">
                            @foreach($summary['items'] as $idx => $item)
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 p-4 sm:p-5">
                                    <div class="flex min-w-0 items-center gap-4">
                                        <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200">
                                            <x-food-illustration :code="$item['product']->code" :name="$item['product_name']" class="h-16 w-20" />
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <h3 class="break-words text-base font-extrabold text-slate-900">{{ $item['product_name'] }}</h3>
                                            <p class="text-sm font-bold text-forest-800 tabular-nums">
                                                Rp{{ number_format((float) $item['unit_price'], 0, ',', '.') }} / {{ $item['unit'] }}
                                            </p>
                                            <p class="text-xs text-slate-600">
                                                @if($item['counts_toward_box_capacity'])
                                                    Min. total 20 box (bisa campur Paket A - C)
                                                @else
                                                    Min. order: {{ $item['min_order'] }} {{ $item['unit'] }}
                                                @endif
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between sm:justify-end gap-4">
                                        <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $item['product_id'] }}">
                                        <div>
                                            <label for="qty-{{ $idx }}" class="sr-only">Jumlah {{ $item['product_name'] }}</label>
                                            <input type="number"
                                                   id="qty-{{ $idx }}"
                                                   name="items[{{ $idx }}][quantity]"
                                                   value="{{ $item['quantity'] }}"
                                                   min="0"
                                                   class="input-catering w-24 text-center font-bold tabular-nums">
                                        </div>
                                        <div class="min-w-[110px] shrink-0 text-right">
                                            <span class="block text-xs text-slate-500">Subtotal</span>
                                            <span class="block text-sm font-extrabold text-slate-900 tabular-nums">
                                                Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex flex-col items-stretch gap-3 border-t border-slate-200 bg-slate-50 px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                            <span class="text-xs text-slate-600">Ubah angka jumlah lalu klik Perbarui Keranjang</span>
                            <button type="submit" class="btn-forest-outline min-h-11 justify-center py-2 text-xs">Perbarui Keranjang</button>
                        </div>
                    </form>
                </div>

                <div class="lg:col-span-4">
                    <div class="card-surface p-5 space-y-4">
                        <h2 class="text-base font-extrabold text-slate-900">Ringkasan Estimasi</h2>

                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Total Nasi Box</dt>
                                <dd class="shrink-0 font-bold text-slate-900 tabular-nums">{{ $summary['total_boxes'] }} box</dd>
                            </div>
                            @if($summary['total_tumpeng'] > 0)
                                <div class="flex justify-between gap-3">
                                    <dt class="min-w-0 text-slate-600">Total Tumpeng</dt>
                                    <dd class="shrink-0 font-bold text-slate-900 tabular-nums">{{ $summary['total_tumpeng'] }} paket</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Subtotal Menu</dt>
                                <dd class="shrink-0 text-right font-bold text-slate-900 tabular-nums">Rp{{ number_format((float) $summary['subtotal'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Estimasi Ongkir (Bojonegoro)</dt>
                                <dd class="shrink-0 text-right font-bold text-forest-800 tabular-nums">
                                    @if($summary['shipping_fee'] <= 0)
                                        Gratis (&ge; 50 box)
                                    @else
                                        Rp{{ number_format((float) $summary['shipping_fee'], 0, ',', '.') }}
                                    @endif
                                </dd>
                            </div>
                            <div class="flex justify-between gap-3 border-t border-slate-200 pt-2.5 text-base">
                                <dt class="font-extrabold text-slate-900">Total Pesanan</dt>
                                <dd class="font-extrabold text-slate-900 tabular-nums">Rp{{ number_format((float) $summary['total_amount'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3 rounded-lg border border-forest-200 bg-forest-50 p-3">
                                <dt class="font-bold text-forest-900">DP ({{ (int) $summary['dp_percentage'] }}%)</dt>
                                <dd class="font-extrabold text-forest-800 tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        @php
                            $minBoxOrder = (int) \App\Models\Setting::getValue('min_box_order', 20);
                            $maxDailyBoxes = (int) \App\Models\Setting::getValue('max_daily_box_capacity', 300);
                            $cartReadyForSchedule = ! empty($summary['items'])
                                && ($summary['total_boxes'] === 0 || ($summary['total_boxes'] >= $minBoxOrder && $summary['total_boxes'] <= $maxDailyBoxes));
                        @endphp

                        @if($summary['total_boxes'] > 0 && $summary['total_boxes'] < $minBoxOrder)
                            <div class="rounded-lg border border-amber-300 bg-amber-50 p-3 text-xs font-bold text-amber-950">
                                Total paket box saat ini {{ $summary['total_boxes'] }} box. Tambahkan {{ $minBoxOrder - $summary['total_boxes'] }} box lagi (boleh campur Paket A - C) sebelum memilih tanggal pengiriman.
                            </div>
                        @elseif($summary['total_boxes'] > $maxDailyBoxes)
                            <div class="rounded-lg border border-red-300 bg-red-50 p-3 text-xs font-bold text-red-900">
                                Total {{ $summary['total_boxes'] }} box melebihi kapasitas maksimal {{ number_format($maxDailyBoxes, 0, ',', '.') }} box per hari. Kurangi jumlah box terlebih dahulu.
                            </div>
                        @endif

                        @if($cartReadyForSchedule)
                            <div class="space-y-2.5">
                                <a href="{{ route('checkout.schedule') }}" class="btn-forest w-full justify-center">
                                    <span>Lanjut ke Tanggal &amp; Waktu</span>
                                    <x-icon name="arrow-right" class="h-4 w-4" />
                                </a>
                                <a href="{{ route('checkout.index') }}" class="btn-neutral w-full justify-center text-xs">
                                    <span>Ubah atau Tambah Menu</span>
                                </a>
                            </div>
                        @else
                            <a href="{{ route('checkout.index') }}" class="btn-forest w-full justify-center">
                                <span>Sesuaikan Menu Pesanan</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-customer-layout>
