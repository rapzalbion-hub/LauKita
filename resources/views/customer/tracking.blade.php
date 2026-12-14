<x-customer-layout title="Tracking Status Pesanan">
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <!-- Form Pencarian Nomor Pesanan & WhatsApp -->
        <div class="card-surface p-5 sm:p-6">
            <h1 class="text-xl font-extrabold text-slate-900">Lacak Status Pesanan</h1>
            <p class="mt-1 text-sm text-slate-600">Masukkan nomor pesanan dan nomor WhatsApp untuk melihat progres produksi dapur.</p>

            <form method="GET" action="{{ route('tracking.index') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-12">
                <div class="sm:col-span-5">
                    <label for="order_number" class="block text-xs font-bold text-slate-700 mb-1">Nomor Pesanan</label>
                    <input type="text" id="order_number" name="order_number" value="{{ $orderNumber }}" placeholder="ORD-20261130-0001" required class="input-catering font-bold">
                </div>
                <div class="sm:col-span-5">
                    <label for="whatsapp" class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" id="whatsapp" name="whatsapp" value="{{ $whatsapp }}" placeholder="0812xxxxxxxx" class="input-catering tabular-nums">
                </div>
                <div class="sm:col-span-2 flex items-end">
                    <button type="submit" class="btn-forest min-h-11 w-full justify-center">Lacak</button>
                </div>
            </form>
        </div>

        @if($lookupError)
            <div class="mt-6 card-surface border-red-300 bg-red-50 p-6 text-center" role="alert">
                <p class="text-base font-bold text-red-900">{{ $lookupError }}</p>
                <p class="mt-1 text-xs text-red-800">Pastikan nomor pesanan (contoh: ORD-20261130-0001) dan nomor WhatsApp sudah benar.</p>
            </div>
        @endif

        @if($order)
            @php
                $timelineStages = [
                    'pesanan_dibuat' => 'Pesanan dibuat',
                    'menunggu_dp' => 'Menunggu DP',
                    'dp_diverifikasi' => 'DP diterima & diverifikasi',
                    'dikonfirmasi' => 'Pesanan dikonfirmasi',
                    'dalam_produksi' => 'Dalam produksi',
                    'packing' => 'Packing',
                    'siap_dikirim' => 'Siap dikirim',
                    'dalam_pengiriman' => 'Dalam pengiriman',
                    'selesai' => 'Selesai',
                ];

                $stageKeys = array_keys($timelineStages);
                $currentIndex = array_search($order->status, $stageKeys, true);
                if ($currentIndex === false) {
                    $currentIndex = -1;
                }
                $historiesByStatus = $order->statusHistories->keyBy('status');
            @endphp

            <!-- Card Status Pesanan sesuai Prototype Tracking Pesanan -->
            <div class="mt-6 card-surface p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-5">
                    <div class="min-w-0">
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Status Pesanan</span>
                        <h2 class="break-all text-xl font-extrabold text-slate-900">No. Pesanan: {{ $order->order_number }}</h2>
                        <p class="text-xs text-slate-600">
                            Pemesan: <strong>{{ $order->customer_name }}</strong> | Jadwal Kirim: <strong>{{ $order->delivery_date->translatedFormat('d M Y') }}, {{ $order->delivery_time }} WIB</strong>
                        </p>
                    </div>
                    <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-center">
                        <x-status-badge :status="$order->status" :label="$order->status_label" />
                        <a href="{{ route('customer.orders.invoice', ['orderNumber' => $order->order_number, 'whatsapp' => $order->customer_whatsapp]) }}" class="btn-neutral min-h-11 justify-center px-3.5 py-2 text-xs">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Invoice PDF</span>
                        </a>
                        @if($order->remaining_amount > 0 && !in_array($order->status, ['dibatalkan', 'ditolak'], true))
                            <a href="{{ route('payment.show', $order->order_number) }}" class="btn-forest min-h-11 justify-center px-3.5 py-2 text-xs">
                                Bayar / Upload Bukti
                            </a>
                        @endif
                    </div>
                </div>

                @php
                    $latestOrderPayment = $order->payments->sortByDesc('id')->first();
                    $latestRejectedPayment = $latestOrderPayment && $latestOrderPayment->verification_status === 'rejected'
                        ? $latestOrderPayment
                        : null;
                @endphp

                @if($latestRejectedPayment && !in_array($order->status, ['dibatalkan', 'ditolak', 'selesai'], true))
                    <div class="mt-5 rounded-xl border border-[#FECACA] bg-[#FEF2F2] p-4 text-sm text-[#7F1D1D]" role="alert">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex items-start gap-2.5">
                                <x-icon name="alert" class="mt-0.5 h-5 w-5 shrink-0 text-[#B91C1C]" />
                                <div class="min-w-0">
                                    <p class="font-extrabold">Bukti Pembayaran Ditolak</p>
                                    <p class="mt-1 text-xs font-semibold">
                                        Alasan: {{ $latestRejectedPayment->notes ?: 'Bukti pembayaran tidak valid, silakan unggah ulang bukti yang jelas.' }}
                                    </p>
                                    @if($latestRejectedPayment->verified_at)
                                        <p class="mt-1 text-[11px] text-[#991B1B] tabular-nums">
                                            Diperiksa pada {{ $latestRejectedPayment->verified_at->translatedFormat('d M Y, H:i') }} WIB ({{ $latestRejectedPayment->payment_number }})
                                        </p>
                                    @endif
                                </div>
                            </div>
                            @if($order->remaining_amount > 0)
                                <a href="{{ route('payment.show', $order->order_number) }}" class="btn-forest shrink-0 justify-center px-4 py-2 text-xs font-bold">
                                    Unggah Ulang Bukti
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

                @if($order->status === 'dibatalkan')
                    <div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-950 space-y-2">
                        <p class="font-extrabold">Pesanan Dibatalkan</p>
                        <p>Alasan: {{ $order->cancellation_reason }}</p>
                        @if($order->refund)
                            @php
                                $refundStatusLabel = $order->refund->status === 'completed'
                                    ? 'Telah Dikembalikan'
                                    : ($order->refund->refund_amount > 0
                                        ? 'Sedang Diproses Owner'
                                        : ((float) $order->refund->dp_paid_amount > 0
                                            ? 'Non-Refundable sesuai aturan H-1'
                                            : 'Tidak ada dana yang perlu dikembalikan'));
                            @endphp
                            <p class="font-semibold tabular-nums">
                                Status Refund: Rp{{ number_format((float) $order->refund->refund_amount, 0, ',', '.') }}
                                ({{ $refundStatusLabel }})
                            </p>
                            @if($order->refund->refund_method)
                                <p class="text-xs text-red-900">
                                    Metode Pengembalian: <strong>{{ strtoupper(str_replace('_', ' ', $order->refund->refund_method)) }}</strong>
                                </p>
                            @endif
                            @if($order->refund->notes)
                                <p class="rounded-lg border border-red-200 bg-white/80 px-3 py-2 text-xs text-slate-800">
                                    {{ $order->refund->notes }}
                                </p>
                            @endif
                            @if($order->refund->proof_path)
                                <div class="pt-1">
                                    <a href="{{ \App\Services\MediaStorage::url($order->refund->proof_path) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn-forest-outline inline-flex min-h-11 items-center gap-1.5 px-3.5 py-2 text-xs font-bold">
                                        <x-icon name="receipt" class="h-4 w-4" />
                                        <span>Lihat Bukti Transfer Refund</span>
                                    </a>
                                </div>
                            @endif
                        @endif
                    </div>
                @endif

                <!-- Vertical Timeline sesuai Prototype -->
                <div class="mt-6 relative pl-4">
                    <ol class="relative border-l-2 border-slate-200 space-y-6">
                        @foreach($timelineStages as $stageCode => $stageLabel)
                            @php
                                $idx = array_search($stageCode, $stageKeys, true);
                                $isDone = $currentIndex > $idx || ($order->status === 'selesai' && $currentIndex === $idx);
                                $isCurrent = $currentIndex === $idx && $order->status !== 'selesai';
                                $historyEntry = $historiesByStatus->get($stageCode);
                            @endphp
                            <li class="ml-6">
                                <span class="absolute -left-3.5 flex h-7 w-7 items-center justify-center rounded-full ring-4 ring-white {{ $isDone ? 'bg-forest-700 text-white' : ($isCurrent ? 'bg-amber-500 text-white' : 'bg-slate-200 text-slate-600') }}">
                                    @if($isDone)
                                        <x-icon name="check-circle" class="h-4 w-4" />
                                    @elseif($isCurrent)
                                        <x-icon name="clock" class="h-4 w-4" />
                                    @else
                                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                                    @endif
                                </span>

                                <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                                    <h3 class="text-sm font-extrabold {{ $isCurrent ? 'text-amber-800' : ($isDone ? 'text-slate-900' : 'text-slate-500') }}">
                                        {{ $stageLabel }}
                                    </h3>
                                    @if($historyEntry)
                                        <time class="text-xs font-medium text-slate-600 tabular-nums">
                                            {{ $historyEntry->created_at->translatedFormat('d M Y, H:i') }}
                                        </time>
                                    @endif
                                </div>
                                @if($historyEntry && $historyEntry->notes)
                                    <p class="mt-0.5 text-xs text-slate-600">{{ $historyEntry->notes }}</p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </div>

                <!-- Highlight Box Dapur sesuai Prototype -->
                <div class="mt-7 flex items-start gap-3.5 rounded-xl border border-emerald-300 bg-emerald-50 p-4">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-forest-800 text-white">
                        <x-icon name="chef" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0 text-sm">
                        <p class="font-extrabold text-forest-950">
                            @if($order->status === 'selesai')
                                Pesanan Anda telah selesai dikirim. Terima kasih telah memesan di {{ \App\Models\Setting::getValue('business_name', 'LauKita Catering') }}.
                            @elseif(in_array($order->status, ['dalam_produksi', 'packing'], true))
                                Pesanan Anda sedang diproses di dapur kami.
                            @else
                                Jadwal pengiriman pesanan Anda tercatat untuk {{ $order->delivery_date->translatedFormat('l, d F Y') }}.
                            @endif
                        </p>
                        <p class="text-xs text-emerald-900">
                            Total: {{ $order->total_boxes }} box {{ $order->total_tumpeng > 0 ? "+ {$order->total_tumpeng} paket tumpeng" : '' }} | Nilai Pesanan: Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <!-- Opsi Pembatalan Sesuai Kebijakan (H-2 Refund 50% DP, H-1 Non-Refundable) -->
                @php
                    $selfCancellableStatuses = ['pesanan_dibuat', 'menunggu_dp', 'dp_diverifikasi', 'dikonfirmasi'];
                    $inProductionOrDeliveryStatuses = ['dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'terkirim', 'pengiriman_bermasalah', 'qc_perlu_perbaikan'];
                    $hasCancelFormErrors = $errors->has('reason') || $errors->has('customer_whatsapp') || $errors->has('refund_account') || $errors->has('cancellation');
                    $ownerWaRaw = preg_replace('/[^0-9]/', '', (string) \App\Models\Setting::getValue('business_whatsapp', '081234567801'));
                    $ownerWaLink = str_starts_with($ownerWaRaw, '0') ? '62' . substr($ownerWaRaw, 1) : $ownerWaRaw;
                @endphp

                @if(in_array($order->status, $selfCancellableStatuses, true))
                    <div class="mt-6 border-t border-slate-200 pt-5" x-data="{ showCancelForm: {{ $hasCancelFormErrors ? 'true' : 'false' }} }">
                        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <p class="min-w-0 text-xs text-slate-600">
                                Kebijakan pembatalan: Pembatalan &ge; H-2 mendapatkan refund 50% dari DP. Pembatalan H-1 DP tidak dapat dikembalikan.
                            </p>
                            <button type="button" @click="showCancelForm = !showCancelForm" class="btn-danger min-h-11 shrink-0 justify-center px-3.5 py-2 text-xs">
                                Ajukan Pembatalan
                            </button>
                        </div>

                        <form x-show="showCancelForm"
                              @if(!$hasCancelFormErrors) style="display: none;" @endif
                              method="POST"
                              action="{{ route('customer.orders.cancel', $order->id) }}"
                              class="mt-3 rounded-xl border border-red-200 bg-red-50/60 p-4 space-y-3">
                            @csrf
                            @error('cancellation')
                                <div class="rounded-lg border border-red-300 bg-white px-3 py-2 text-xs font-semibold text-red-900" role="alert">
                                    {{ $message }}
                                </div>
                            @enderror

                            @guest
                                <div>
                                    <label for="cancel_whatsapp" class="block text-xs font-bold text-red-900 mb-1">Nomor WhatsApp Pemesan (Verifikasi)</label>
                                    <input type="text"
                                           id="cancel_whatsapp"
                                           name="customer_whatsapp"
                                           value="{{ old('customer_whatsapp', $whatsapp) }}"
                                           required
                                           placeholder="0812xxxxxxxx"
                                           class="input-catering tabular-nums">
                                    @error('customer_whatsapp')
                                        <p class="mt-1 text-xs font-semibold text-red-800">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endguest

                            <div>
                                <label for="cancel_reason" class="block text-xs font-bold text-red-900 mb-1">Alasan Pembatalan Pesanan</label>
                                <input type="text"
                                       id="cancel_reason"
                                       name="reason"
                                       value="{{ old('reason') }}"
                                       required
                                       minlength="5"
                                       placeholder="Contoh: Acara ditunda ke bulan depan"
                                       class="input-catering">
                                @error('reason')
                                    <p class="mt-1 text-xs font-semibold text-red-800">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="cancel_refund_account" class="block text-xs font-bold text-red-900 mb-1">
                                    Rekening / E-Wallet Tujuan Refund
                                    @if((float) $order->paid_amount > 0)
                                        <span class="text-red-700">*</span>
                                    @else
                                        <span class="font-normal text-slate-600">(Opsional)</span>
                                    @endif
                                </label>
                                <input type="text"
                                       id="cancel_refund_account"
                                       name="refund_account"
                                       value="{{ old('refund_account') }}"
                                       @if((float) $order->paid_amount > 0) required @endif
                                       placeholder="Contoh: BCA 1234567890 a.n. Nama Pemilik Rekening"
                                       class="input-catering">
                                @if((float) $order->paid_amount > 0)
                                    <p class="mt-1 text-[11px] text-slate-700">Wajib diisi agar Owner dapat mentransfer pengembalian dana sesuai kebijakan H-2.</p>
                                @endif
                                @error('refund_account')
                                    <p class="mt-1 text-xs font-semibold text-red-800">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit" class="btn-danger min-h-11 w-full justify-center text-xs">Konfirmasi Batalkan Pesanan</button>
                        </form>
                    </div>
                @elseif(in_array($order->status, $inProductionOrDeliveryStatuses, true))
                    <div class="mt-6 border-t border-slate-200 pt-5">
                        <div class="flex flex-col gap-3 rounded-xl border border-amber-300 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                            <p class="min-w-0 text-xs text-amber-950">
                                Pesanan sudah masuk tahap produksi atau pengiriman sehingga pembatalan mandiri tidak tersedia. Hubungi Owner melalui WhatsApp jika terdapat kendala mendesak.
                            </p>
                            <a href="https://wa.me/{{ $ownerWaLink }}?text={{ rawurlencode('Halo LauKita Catering, saya ingin menanyakan kendala untuk pesanan ' . $order->order_number) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-forest-outline inline-flex min-h-11 shrink-0 items-center justify-center px-3.5 py-2 text-xs font-bold">
                                Hubungi Owner via WhatsApp
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-customer-layout>
