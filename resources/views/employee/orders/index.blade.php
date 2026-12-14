<x-dashboard-layout title="Administrasi Pesanan dan Pembayaran" role="karyawan" subtitle="Konfirmasi pesanan masuk, verifikasi bukti transfer, dan unduh invoice pelanggan.">
    <div class="space-y-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A5032]">Admin Pesanan dan Pembayaran</p>
                <h1 class="mt-1 text-2xl font-extrabold text-[#402719]">Pesanan &amp; Pembayaran</h1>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('employee.admin.capacity.index') }}" class="btn-neutral min-h-11 px-3.5 text-xs font-bold">
                    <x-icon name="calendar" class="h-4 w-4" />
                    <span>Cek Kapasitas</span>
                </a>
                <a href="{{ route('employee.admin.orders.create') }}" class="btn-forest min-h-11 px-4 text-xs font-bold">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Input Pesanan Manual</span>
                </a>
            </div>
        </header>

        <section aria-label="Ringkasan antrean admin" class="grid grid-cols-2 gap-3 xl:grid-cols-4">
            <article class="rounded-2xl border {{ ($counts['pending_payments'] ?? 0) > 0 ? 'border-amber-300 bg-amber-50/70' : 'border-[#EADCCB] bg-white' }} p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wide text-[#70472F]">Bukti Bayar Pending</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#402719]">{{ number_format($counts['pending_payments'] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#70472F]">Perlu diperiksa sekarang</p>
            </article>
            <a href="{{ route('employee.admin.orders.index', ['status' => 'menunggu_konfirmasi']) }}"
               class="rounded-2xl border {{ ($counts['awaiting_confirm'] ?? 0) > 0 ? 'border-sky-300 bg-sky-50/70' : 'border-[#EADCCB] bg-white' }} p-4 shadow-sm transition hover:border-[#8A5032]">
                <p class="text-xs font-bold uppercase tracking-wide text-[#70472F]">Menunggu Konfirmasi</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#402719]">{{ number_format($counts['awaiting_confirm'] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs font-semibold text-[#8A5032]">Klik untuk filter antrean</p>
            </a>
            <a href="{{ route('employee.admin.orders.index', ['status' => 'terkirim_belum_lunas']) }}"
               class="rounded-2xl border {{ ($counts['delivered_unpaid'] ?? 0) > 0 ? 'border-red-300 bg-red-50/70' : 'border-[#EADCCB] bg-white' }} p-4 shadow-sm transition hover:border-[#8A5032]">
                <p class="text-xs font-bold uppercase tracking-wide text-[#70472F]">Terkirim Belum Lunas</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums {{ ($counts['delivered_unpaid'] ?? 0) > 0 ? 'text-red-700' : 'text-[#402719]' }}">{{ number_format($counts['delivered_unpaid'] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs font-semibold text-[#8A5032]">Tindak lanjut pelunasan</p>
            </a>
            <article class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-wide text-[#70472F]">Pesanan Aktif</p>
                <p class="mt-2 text-2xl font-extrabold tabular-nums text-[#402719]">{{ number_format($counts['active_orders'] ?? 0, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#70472F]">Dari {{ number_format($counts['total_orders'] ?? 0, 0, ',', '.') }} total pesanan</p>
            </article>
        </section>

        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#F0E5D9] pb-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#402719]">Bukti Pembayaran Menunggu Verifikasi</h2>
                    <p class="text-xs text-[#70472F]">Periksa nominal dan bukti transfer sebelum menyetujui atau menolak.</p>
                </div>
                <span class="rounded-full bg-[#FFF7EC] px-3 py-1 text-xs font-bold text-[#8A5032] tabular-nums">{{ $pendingPayments->count() }} menunggu</span>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($pendingPayments as $payment)
                    <article class="rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-4 space-y-3" x-data="{ rejectOpen: false }">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <a class="text-sm font-extrabold text-[#8A5032] hover:underline" href="{{ route('employee.admin.orders.show', $payment->order) }}">
                                        {{ $payment->order->order_number }}
                                    </a>
                                    <span class="rounded bg-white px-2 py-0.5 text-xs font-bold uppercase text-[#402719] border border-[#EADCCB]">{{ $payment->transaction_type }}</span>
                                    <span class="text-xs font-semibold text-[#70472F] tabular-nums">{{ $payment->transaction_date->translatedFormat('d M Y, H:i') }} WIB</span>
                                </div>
                                <p class="mt-1 text-sm font-bold text-[#402719]">
                                    {{ $payment->order->customer_name }} &middot;
                                    <span class="text-[#8A5032] tabular-nums">Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}</span>
                                    <span class="text-xs font-normal text-[#70472F]">({{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }})</span>
                                </p>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                @if($payment->proof_path)
                                    <a class="btn-neutral min-h-11 px-3.5 py-2 text-xs font-bold"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       href="{{ \App\Services\MediaStorage::url($payment->proof_path) }}">
                                        <x-icon name="receipt" class="h-4 w-4" />
                                        <span>Lihat Bukti</span>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('employee.admin.payments.verify', $payment) }}">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="btn-forest min-h-11 px-4 py-2 text-xs">
                                        {{ $payment->transaction_type === 'dp' && ! $payment->order?->confirmed_at ? 'Verifikasi DP & Kirim ke Dapur' : 'Verifikasi Pembayaran' }}
                                    </button>
                                </form>
                                <button type="button"
                                        @click="rejectOpen = !rejectOpen"
                                        :aria-expanded="rejectOpen.toString()"
                                        class="btn-danger min-h-11 px-3.5 py-2 text-xs">
                                    Tolak Bukti
                                </button>
                            </div>
                        </div>

                        <form x-show="rejectOpen"
                              style="display: none;"
                              method="POST"
                              action="{{ route('employee.admin.payments.verify', $payment) }}"
                              class="rounded-xl border border-red-200 bg-red-50/70 p-3.5 space-y-2.5">
                            @csrf
                            <input type="hidden" name="action" value="reject">
                            <div>
                                <label for="admin-reject-pay-{{ $payment->id }}" class="mb-1 block text-xs font-bold text-red-900">Alasan Penolakan Bukti (Wajib)</label>
                                <input id="admin-reject-pay-{{ $payment->id }}"
                                       name="notes"
                                       required
                                       minlength="5"
                                       maxlength="500"
                                       class="input-catering min-h-11 w-full"
                                       placeholder="Contoh: Nominal tidak sesuai DP 50% atau gambar bukti buram">
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="submit" class="btn-danger min-h-11 px-4 py-2 text-xs font-bold">Kirim Penolakan</button>
                                <button type="button" @click="rejectOpen = false" class="btn-neutral min-h-11 px-3 py-2 text-xs">Batal</button>
                            </div>
                        </form>
                    </article>
                @empty
                    <p class="py-4 text-center text-sm text-[#70472F]">Tidak ada bukti pembayaran yang menunggu verifikasi.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="border-b border-[#F0E5D9] pb-4">
                <h2 class="text-base font-extrabold text-[#402719]">Daftar Pesanan</h2>
                <form method="GET" action="{{ route('employee.admin.orders.index') }}" class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
                    <div class="sm:col-span-4 lg:col-span-3">
                        <label for="admin-order-search" class="mb-1.5 block text-xs font-semibold text-[#402719]">Cari Pesanan</label>
                        <input id="admin-order-search" name="q" value="{{ request('q') }}" class="input-catering min-h-11 w-full" placeholder="Nomor, nama, WhatsApp">
                    </div>
                    <div class="sm:col-span-4 lg:col-span-3">
                        <label for="admin-order-status" class="mb-1.5 block text-xs font-semibold text-[#402719]">Status Pesanan</label>
                        <select id="admin-order-status" name="status" class="input-catering min-h-11 w-full">
                            <option value="">Semua status</option>
                            <option value="menunggu_konfirmasi" @selected(request('status') === 'menunggu_konfirmasi')>Menunggu Konfirmasi Admin</option>
                            <option value="terkirim_belum_lunas" @selected(request('status') === 'terkirim_belum_lunas')>Terkirim (Belum Lunas)</option>
                            @foreach($statusLabels as $key => $label)
                                <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-4 lg:col-span-2">
                        <label for="admin-payment-status" class="mb-1.5 block text-xs font-semibold text-[#402719]">Status Bayar</label>
                        <select id="admin-payment-status" name="payment_status" class="input-catering min-h-11 w-full">
                            <option value="">Semua</option>
                            @foreach($paymentStatusLabels as $pKey => $pLabel)
                                <option value="{{ $pKey }}" @selected(request('payment_status') === $pKey)>{{ $pLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="sm:col-span-6 lg:col-span-2">
                        <label for="admin-delivery-date" class="mb-1.5 block text-xs font-semibold text-[#402719]">Tanggal Kirim</label>
                        <input id="admin-delivery-date" type="date" name="delivery_date" value="{{ $deliveryDate ?? '' }}" class="input-catering min-h-11 w-full tabular-nums">
                    </div>
                    <div class="flex gap-2 sm:col-span-6 lg:col-span-2">
                        <button type="submit" class="btn-forest min-h-11 flex-1 justify-center px-3 text-xs">Filter</button>
                        @if(request()->filled('q') || request()->filled('status') || request()->filled('payment_status') || !empty($deliveryDate))
                            <a href="{{ route('employee.admin.orders.index') }}" class="btn-neutral min-h-11 justify-center px-3 text-xs">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="mt-4 space-y-3 md:hidden">
                @forelse($orders as $order)
                    <article class="rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-3.5 space-y-2.5">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div class="min-w-0">
                                <p class="font-extrabold text-sm text-[#402719]">{{ $order->order_number }}</p>
                                <p class="text-xs font-semibold text-[#402719]">{{ $order->customer_name }}</p>
                                <p class="text-xs tabular-nums text-[#70472F]">{{ $order->customer_whatsapp }}</p>
                            </div>
                            @if(! $order->confirmed_at && in_array($order->status, ['pesanan_dibuat', 'menunggu_dp'], true))
                                <span class="inline-flex rounded-full bg-sky-100 px-2.5 py-0.5 text-[11px] font-bold text-sky-900">Perlu konfirmasi</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-status-badge :status="$order->status" :label="$order->status_label" />
                            <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-[#F0E5D9] pt-2.5 text-xs">
                            <div class="tabular-nums text-[#70472F]">
                                <p class="font-bold text-[#402719]">{{ $order->delivery_date->translatedFormat('d M Y') }} &middot; {{ $order->total_boxes }} box @if($order->total_tumpeng > 0)+ {{ $order->total_tumpeng }} tumpeng @endif</p>
                                <p>Total Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }} &middot; Sisa Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</p>
                            </div>
                            <a class="btn-forest-outline inline-flex min-h-10 items-center px-3.5 py-1.5 text-xs font-bold" href="{{ route('employee.admin.orders.show', $order) }}">
                                Detail
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="py-8 text-center text-sm text-[#70472F]">Tidak ada pesanan yang cocok dengan filter saat ini.</p>
                @endforelse
            </div>

            <div class="mt-4 hidden overflow-x-auto md:block">
                <table class="w-full min-w-[780px] text-left text-sm">
                    <thead class="bg-[#FFF7EC] text-xs uppercase tracking-wide text-[#70472F]">
                        <tr>
                            <th class="px-4 py-3">Pesanan</th>
                            <th class="px-4 py-3">Pelanggan</th>
                            <th class="px-4 py-3">Pengiriman</th>
                            <th class="px-4 py-3 text-right">Total &amp; Sisa</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0E5D9]">
                        @forelse($orders as $order)
                            <tr class="hover:bg-[#FFFCF7]">
                                <td class="px-4 py-3.5">
                                    <p class="font-extrabold text-[#402719]">{{ $order->order_number }}</p>
                                    @if(! $order->confirmed_at && in_array($order->status, ['pesanan_dibuat', 'menunggu_dp'], true))
                                        <span class="mt-1 inline-flex rounded-full bg-sky-100 px-2 py-0.5 text-[11px] font-bold text-sky-900">Perlu konfirmasi</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-[#402719]">{{ $order->customer_name }}</p>
                                    <p class="text-xs tabular-nums text-[#70472F]">{{ $order->customer_whatsapp }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-[#402719]">{{ $order->delivery_date->translatedFormat('d M Y') }}</p>
                                    <p class="text-xs text-[#70472F] tabular-nums">{{ $order->total_boxes }} box @if($order->total_tumpeng > 0) + {{ $order->total_tumpeng }} tumpeng @endif</p>
                                </td>
                                <td class="px-4 py-3.5 text-right tabular-nums">
                                    <p class="font-bold text-[#402719]">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</p>
                                    <p class="text-xs text-[#70472F]">Sisa Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex flex-col items-start gap-1">
                                        <x-status-badge :status="$order->status" :label="$order->status_label" />
                                        <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-right">
                                    <a class="btn-forest-outline inline-flex min-h-10 items-center px-3.5 py-1.5 text-xs font-bold" href="{{ route('employee.admin.orders.show', $order) }}">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-10 text-center text-sm text-[#70472F]">
                                    Tidak ada pesanan yang cocok dengan filter saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $orders->links() }}</div>
        </section>
    </div>
</x-dashboard-layout>
