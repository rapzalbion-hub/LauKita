@props([
    'summary',
    'wizard' => [],
    'showSchedule' => false,
    'showAddress' => false,
    'editable' => true,
])

@php
    $items = $summary['items'] ?? [];
    $totalBoxes = (int) ($summary['total_boxes'] ?? 0);
    $totalTumpeng = (int) ($summary['total_tumpeng'] ?? 0);
    $subtotal = (float) ($summary['subtotal'] ?? 0);
    $shippingFee = (float) ($summary['shipping_fee'] ?? 0);
    $totalAmount = (float) ($summary['total_amount'] ?? 0);
    $dpPercentage = (int) ($summary['dp_percentage'] ?? 50);
    $dpAmount = (float) ($summary['dp_amount'] ?? 0);
    $remainingAmount = (float) ($summary['remaining_amount'] ?? 0);

    $formattedDate = null;
    if (! empty($wizard['delivery_date'])) {
        try {
            $formattedDate = \Carbon\Carbon::parse($wizard['delivery_date'], 'Asia/Jakarta')->translatedFormat('l, d F Y');
        } catch (\Throwable) {
            $formattedDate = $wizard['delivery_date'];
        }
    }
@endphp

<aside aria-label="Ringkasan keranjang pesanan" class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm lg:sticky lg:top-24">
    <div class="flex items-center justify-between gap-2 border-b border-[#EADCCB] pb-3.5">
        <div class="flex items-center gap-2">
            <x-icon name="cart" class="h-5 w-5 text-[#8A5032]" />
            <h2 class="text-base font-bold text-[#402719]">Ringkasan Pesanan</h2>
        </div>
        @if($editable && ! empty($items))
            <a href="{{ route('checkout.index') }}" class="inline-flex min-h-9 items-center rounded-md px-2 text-xs font-semibold text-[#8A5032] underline-offset-2 hover:underline">
                Ubah Menu
            </a>
        @endif
    </div>

    @if(empty($items))
        <div class="py-6 text-center">
            <p class="text-sm font-semibold text-[#402719]">Keranjang masih kosong</p>
            <p class="mt-1 text-xs leading-relaxed text-[#594533]">Pilih paket menu di samping untuk melihat rincian harga dan DP 50%.</p>
        </div>
    @else
        <ul class="divide-y divide-[#EADCCB] py-2">
            @foreach($items as $item)
                <li class="flex items-start justify-between gap-3 py-2.5 text-sm">
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-[#402719]">{{ $item['product_name'] }}</p>
                        <p class="text-xs text-[#594533] tabular-nums">
                            {{ $item['quantity'] }} {{ $item['unit'] }} x Rp{{ number_format((float) $item['unit_price'], 0, ',', '.') }}
                        </p>
                    </div>
                    <span class="shrink-0 font-bold text-[#402719] tabular-nums">
                        Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                    </span>
                </li>
            @endforeach
        </ul>

        @if($showSchedule && $formattedDate)
            <div class="mt-2 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] px-3.5 py-3 text-xs text-[#402719]">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-[#8A5032]">Jadwal Pengiriman</span>
                    @if($editable)
                        <a href="{{ route('checkout.schedule') }}" class="font-semibold text-[#8A5032] underline-offset-2 hover:underline">Ubah</a>
                    @endif
                </div>
                <p class="mt-1 font-semibold">{{ $formattedDate }}</p>
                @if(! empty($wizard['delivery_time']))
                    <p class="text-[#594533] tabular-nums">Pukul {{ $wizard['delivery_time'] }} WIB</p>
                @endif
            </div>
        @endif

        @if($showAddress && ! empty($wizard['delivery_address']))
            <div class="mt-2.5 rounded-xl border border-[#EADCCB] bg-[#FFFBF6] px-3.5 py-3 text-xs text-[#402719]">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-bold text-[#8A5032]">Tujuan Pengiriman</span>
                    @if($editable)
                        <a href="{{ route('checkout.address') }}" class="font-semibold text-[#8A5032] underline-offset-2 hover:underline">Ubah</a>
                    @endif
                </div>
                <p class="mt-1 font-semibold">{{ $wizard['customer_name'] ?? '' }}</p>
                <p class="text-[#594533] tabular-nums">{{ $wizard['customer_whatsapp'] ?? '' }}</p>
                <p class="mt-0.5 text-[#594533]">Kec. {{ $wizard['delivery_district'] ?? 'Bojonegoro' }}, Bojonegoro</p>
                <p class="mt-0.5 break-words text-[#594533]">{{ $wizard['delivery_address'] }}</p>
            </div>
        @endif

        <dl class="mt-4 space-y-2 border-t border-[#EADCCB] pt-3.5 text-sm">
            <div class="flex justify-between gap-3">
                <dt class="text-[#594533]">Total Box</dt>
                <dd class="font-semibold text-[#402719] tabular-nums">{{ $totalBoxes }} box</dd>
            </div>
            @if($totalTumpeng > 0)
                <div class="flex justify-between gap-3">
                    <dt class="text-[#594533]">Total Tumpeng</dt>
                    <dd class="font-semibold text-[#402719] tabular-nums">{{ $totalTumpeng }} paket</dd>
                </div>
            @endif
            <div class="flex justify-between gap-3">
                <dt class="text-[#594533]">Subtotal Produk</dt>
                <dd class="font-semibold text-[#402719] tabular-nums">Rp{{ number_format($subtotal, 0, ',', '.') }}</dd>
            </div>
            <div class="flex justify-between gap-3">
                <dt class="text-[#594533]">Ongkos Kirim (Bojonegoro)</dt>
                <dd class="font-semibold tabular-nums {{ $shippingFee <= 0 ? 'text-[#1B5E20]' : 'text-[#402719]' }}">
                    {{ $shippingFee <= 0 ? 'Gratis' : 'Rp' . number_format($shippingFee, 0, ',', '.') }}
                </dd>
            </div>
            <div class="flex justify-between gap-3 border-t border-[#EADCCB] pt-2.5 text-base">
                <dt class="font-bold text-[#402719]">Total Pembayaran</dt>
                <dd class="font-extrabold text-[#402719] tabular-nums">Rp{{ number_format($totalAmount, 0, ',', '.') }}</dd>
            </div>
        </dl>

        <div class="mt-3.5 rounded-xl border border-[#D9BFA7] bg-[#FFF7EC] p-3.5">
            <div class="flex items-center justify-between gap-2 text-sm">
                <span class="font-bold text-[#402719]">DP {{ $dpPercentage }}%</span>
                <span class="text-base font-extrabold text-[#8A5032] tabular-nums">Rp{{ number_format($dpAmount, 0, ',', '.') }}</span>
            </div>
            <div class="mt-1.5 flex items-center justify-between gap-2 text-xs text-[#594533]">
                <span>Sisa Pelunasan {{ 100 - $dpPercentage }}%</span>
                <span class="font-semibold text-[#402719] tabular-nums">Rp{{ number_format($remainingAmount, 0, ',', '.') }}</span>
            </div>
        </div>
    @endif
</aside>
