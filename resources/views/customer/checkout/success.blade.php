@php
    $latestPayment = $order->payments->last();
    $methodLabel = $latestPayment
        ? ($paymentMethods[$latestPayment->payment_method] ?? ucfirst(str_replace('_', ' ', $latestPayment->payment_method)))
        : 'Belum ada transaksi pembayaran';
@endphp

<x-customer-layout :title="'Pesanan Berhasil - ' . $order->order_number">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 sm:py-10"
         x-data="{
            copiedOrder: false,
            async copyOrderNumber(num) {
                try {
                    await navigator.clipboard.writeText(num);
                    this.copiedOrder = true;
                    setTimeout(() => { this.copiedOrder = false; }, 2500);
                } catch (e) {}
            }
         }">

        <div class="overflow-hidden rounded-2xl border border-[#EADCCB] bg-white shadow-sm">
            <!-- Header Konfirmasi -->
            <div class="border-b border-[#EADCCB] bg-[#FFF7EC] px-5 py-7 text-center sm:px-8">
                <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#2E7D32] text-white">
                    <x-icon name="check" class="h-7 w-7" />
                </span>
                <h1 class="mt-4 text-2xl font-extrabold tracking-tight text-[#402719] sm:text-3xl">Pesanan Berhasil Dibuat</h1>
                <p class="mt-1.5 text-sm text-[#594533]">
                    Terima kasih, {{ $order->customer_name }}. Pesanan katering Anda sudah tersimpan dalam sistem LauKita Catering.
                </p>

                <div class="mt-5 inline-flex flex-wrap items-center justify-center gap-2 rounded-xl border border-[#D9BFA7] bg-white px-4 py-2.5">
                    <span class="text-xs font-semibold text-[#594533]">Nomor Pesanan:</span>
                    <strong class="break-all text-base font-extrabold text-[#402719] tabular-nums">{{ $order->order_number }}</strong>
                    <button type="button"
                            @click="copyOrderNumber(@js($order->order_number))"
                            class="inline-flex min-h-9 items-center gap-1 rounded-lg border border-[#EADCCB] bg-[#FFF7EC] px-2.5 text-xs font-bold text-[#8A5032] hover:border-[#8A5032]">
                        <x-icon name="copy" class="h-3.5 w-3.5" />
                        <span x-text="copiedOrder ? 'Tersalin' : 'Salin'">Salin</span>
                    </button>
                </div>
            </div>

            <div class="space-y-6 p-5 sm:p-8">
                <!-- Status Pembayaran -->
                <section aria-labelledby="success-payment-status-heading" class="rounded-xl border border-[#EADCCB] bg-[#FFFBF6] p-4 sm:p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 id="success-payment-status-heading" class="text-sm font-bold text-[#402719]">Status Pembayaran</h2>
                        <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                    </div>

                    @if($order->payment_status === 'dp_menunggu_verifikasi')
                        <p class="mt-2.5 text-sm leading-relaxed text-[#402719]">
                            Bukti pembayaran DP sebesar <strong class="tabular-nums">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</strong> ({{ $methodLabel }}) telah diterima dan sedang menunggu verifikasi Admin Pesanan atau Owner.
                        </p>
                    @else
                        <p class="mt-2.5 text-sm leading-relaxed text-[#402719]">
                            Pesanan Anda menunggu pembayaran DP {{ (int) $order->dp_percentage }}% sebesar <strong class="tabular-nums">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</strong>.
                        </p>
                        <p class="mt-1.5 text-xs text-[#594533]">
                            Rekening resmi: {{ $bankAccounts }}. Dapur: {{ $businessAddress }}.
                        </p>
                    @endif
                </section>

                <!-- Jadwal & Alamat Pengiriman -->
                <section aria-labelledby="success-schedule-heading" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-xl border border-[#EADCCB] bg-white p-4">
                        <h2 id="success-schedule-heading" class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Jadwal Pengiriman</h2>
                        <p class="mt-2 text-sm font-extrabold text-[#402719]">
                            {{ $order->delivery_date->translatedFormat('l, d F Y') }}
                        </p>
                        <p class="mt-0.5 text-sm font-semibold text-[#594533] tabular-nums">
                            Pukul {{ $order->delivery_time }} WIB
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#EADCCB] bg-white p-4">
                        <h2 class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Tujuan Pengiriman</h2>
                        <p class="mt-2 text-sm font-bold text-[#402719]">{{ $order->customer_name }}</p>
                        <p class="text-xs text-[#594533] tabular-nums">{{ $order->customer_whatsapp }}</p>
                        <p class="mt-1 text-xs font-medium text-[#594533]">{{ $order->delivery_area_name }}</p>
                        <p class="mt-0.5 break-words text-xs text-[#402719]">{{ $order->delivery_address }}</p>
                        @if($order->notes)
                            <p class="mt-1 text-xs text-[#705B49]">{{ $order->notes }}</p>
                        @endif
                    </div>
                </section>

                <!-- Ringkasan Pesanan -->
                <section aria-labelledby="success-summary-heading" class="rounded-xl border border-[#EADCCB] bg-white p-4 sm:p-5">
                    <h2 id="success-summary-heading" class="border-b border-[#EADCCB] pb-3 text-sm font-bold text-[#402719]">Ringkasan Pesanan</h2>

                    <ul class="divide-y divide-[#EADCCB]">
                        @foreach($order->items as $item)
                            <li class="flex items-center justify-between gap-3 py-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-semibold text-[#402719]">{{ $item->product_name }}</p>
                                    <p class="text-xs text-[#594533] tabular-nums">
                                        {{ $item->quantity }} {{ $item->unit }} x Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <span class="shrink-0 font-bold text-[#402719] tabular-nums">
                                    Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <dl class="mt-3 space-y-2 border-t border-[#EADCCB] pt-3.5 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-[#594533]">Subtotal Produk</dt>
                            <dd class="font-semibold text-[#402719] tabular-nums">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-[#594533]">Ongkos Kirim</dt>
                            <dd class="font-semibold tabular-nums {{ (float) $order->shipping_fee <= 0 ? 'text-[#1B5E20]' : 'text-[#402719]' }}">
                                {{ (float) $order->shipping_fee <= 0 ? 'Gratis' : 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') }}
                            </dd>
                        </div>
                        <div class="flex justify-between gap-3 border-t border-[#EADCCB] pt-2.5 text-base">
                            <dt class="font-bold text-[#402719]">Total Pembayaran</dt>
                            <dd class="font-extrabold text-[#402719] tabular-nums">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3 rounded-lg bg-[#FFF7EC] px-3 py-2">
                            <dt class="font-bold text-[#402719]">DP {{ (int) $order->dp_percentage }}%</dt>
                            <dd class="font-extrabold text-[#8A5032] tabular-nums">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3 text-xs text-[#594533]">
                            <dt>Sisa Pelunasan</dt>
                            <dd class="font-bold text-[#402719] tabular-nums">Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</dd>
                        </div>
                    </dl>
                </section>

                <!-- Tombol Aksi -->
                <div class="flex flex-col gap-3 pt-2 sm:flex-row">
                    <a href="{{ route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $order->customer_whatsapp]) }}"
                       class="btn-forest flex-1 justify-center py-3 text-sm font-bold">
                        <span>Lihat Detail Pesanan</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="{{ route('customer.orders.invoice', ['orderNumber' => $order->order_number, 'whatsapp' => $order->customer_whatsapp]) }}"
                       class="btn-forest-outline flex-1 justify-center py-3 text-sm font-bold">
                        <x-icon name="download" class="h-4 w-4" />
                        <span>Unduh Invoice PDF</span>
                    </a>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-4 pt-1">
                    <a href="{{ route('home') }}"
                       class="inline-flex min-h-11 items-center gap-1.5 text-sm font-semibold text-[#402719] underline-offset-2 hover:text-[#8A5032] hover:underline">
                        <x-icon name="home" class="h-4 w-4" />
                        <span>Kembali ke Beranda</span>
                    </a>
                    @auth
                        @if(auth()->user()->isPelanggan())
                            <a href="{{ route('customer.orders.index') }}" class="inline-flex min-h-11 items-center text-sm font-semibold text-[#8A5032] underline-offset-2 hover:underline">
                                Buka Riwayat Pesanan Saya
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-customer-layout>
