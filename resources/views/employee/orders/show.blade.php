<x-dashboard-layout :title="'Detail Pesanan ' . $order->order_number" role="karyawan" subtitle="Pemeriksaan detail pesanan, konfirmasi, dan verifikasi pembayaran.">
    @php
        $waPhone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', (string) $order->customer_whatsapp));
        $canConfirm = ! $order->confirmed_at && in_array($order->status, ['menunggu_dp', 'dp_diverifikasi', 'dikonfirmasi'], true);
        $canReject = ! $order->confirmed_at && in_array($order->status, ['menunggu_dp', 'dikonfirmasi'], true);
    @endphp

    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a class="btn-neutral min-h-11 px-3.5 text-xs" href="{{ route('employee.admin.orders.index') }}">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Pesanan &amp; Pembayaran</span>
            </a>
            <a class="btn-forest-outline min-h-11 px-3.5 text-xs" href="{{ route('employee.admin.orders.invoice', $order) }}">
                <x-icon name="download" class="h-4 w-4" />
                <span>Unduh Invoice</span>
            </a>
            <a href="https://wa.me/{{ $waPhone }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-forest min-h-11 px-3.5 text-xs">
                <x-icon name="phone" class="h-4 w-4" />
                <span>WA Pelanggan</span>
            </a>
        </div>
    </x-slot:headerActions>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3 border-b border-[#F0E5D9] pb-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-[#8A5032]">{{ $order->order_number }}</p>
                        <h1 class="mt-0.5 text-xl font-extrabold text-[#402719]">{{ $order->customer_name }}</h1>
                        <p class="mt-1 text-xs font-semibold text-[#70472F] tabular-nums">
                            {{ $order->customer_whatsapp }} &middot; {{ $order->delivery_date->translatedFormat('d M Y') }}, {{ $order->delivery_time }} WIB
                        </p>
                        <p class="mt-2 text-sm text-[#402719]">{{ $order->delivery_address }}</p>
                        @if($order->notes)
                            <p class="mt-1.5 text-xs font-medium text-amber-900">Catatan pelanggan: {{ $order->notes }}</p>
                        @endif
                    </div>
                    <div class="flex flex-col items-start gap-1.5 sm:items-end">
                        <x-status-badge :status="$order->status" :label="$order->status_label" />
                        <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                    </div>
                </div>

                @if($canConfirm || $canReject)
                    <div class="mt-4 space-y-3" x-data="{ rejectOpen: false }">
                        @if($canConfirm)
                            <form method="POST" action="{{ route('employee.admin.orders.confirm', $order) }}" class="space-y-2.5">
                                @csrf
                                <div>
                                    <label for="admin-confirm-notes" class="mb-1 block text-xs font-bold text-[#402719]">Catatan Pemeriksaan (Opsional)</label>
                                    <textarea id="admin-confirm-notes" name="notes" class="input-catering w-full" rows="2" placeholder="Catatan pemeriksaan detail pesanan..."></textarea>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" class="btn-forest min-h-11 px-4 text-xs">
                                        <x-icon name="check-circle" class="h-4 w-4" />
                                        <span>Konfirmasi Pesanan</span>
                                    </button>
                                    @if($canReject)
                                        <button type="button"
                                                @click="rejectOpen = !rejectOpen"
                                                :aria-expanded="rejectOpen.toString()"
                                                class="btn-danger min-h-11 px-4 text-xs">
                                            Tolak Pesanan
                                        </button>
                                    @endif
                                </div>
                            </form>
                        @endif

                        @if($canReject)
                            <form x-show="rejectOpen"
                                  style="display: none;"
                                  method="POST"
                                  action="{{ route('employee.admin.orders.reject', $order) }}"
                                  class="rounded-xl border border-red-200 bg-red-50/70 p-4 space-y-2.5">
                                @csrf
                                <div>
                                    <label for="admin-reject-order-reason" class="mb-1 block text-xs font-bold text-red-900">Alasan Penolakan Pesanan (Wajib)</label>
                                    <input id="admin-reject-order-reason"
                                           name="reason"
                                           minlength="5"
                                           maxlength="500"
                                           required
                                           class="input-catering min-h-11 w-full"
                                           placeholder="Contoh: Jadwal pengiriman sudah penuh atau lokasi di luar jangkauan">
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="submit" class="btn-danger min-h-11 px-4 text-xs font-bold">Konfirmasi Tolak Pesanan</button>
                                    <button type="button" @click="rejectOpen = false" class="btn-neutral min-h-11 px-3 text-xs">Batal</button>
                                </div>
                            </form>
                        @endif
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm">
                <h2 class="text-base font-extrabold text-[#402719]">Rincian Produk</h2>
                <div class="mt-3 divide-y divide-[#F0E5D9] text-sm">
                    @foreach($order->items as $item)
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <span class="font-semibold text-[#402719]">{{ $item->product_name }} &times; {{ $item->quantity }} {{ $item->unit }}</span>
                            <span class="font-bold tabular-nums text-[#402719]">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <dl class="mt-4 space-y-1.5 border-t border-[#F0E5D9] pt-3 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[#70472F]">Subtotal</dt>
                        <dd class="font-semibold tabular-nums text-[#402719]">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#70472F]">Ongkos Kirim</dt>
                        <dd class="font-semibold tabular-nums text-[#402719]">{{ (float) $order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis' }}</dd>
                    </div>
                    <div class="flex justify-between text-base">
                        <dt class="font-extrabold text-[#402719]">Total Pesanan</dt>
                        <dd class="font-extrabold tabular-nums text-[#402719]">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-4 grid grid-cols-3 gap-3 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] p-3.5 text-sm">
                    <div>
                        <span class="block text-xs text-[#70472F]">DP ({{ (int) $order->dp_percentage }}%)</span>
                        <span class="font-extrabold tabular-nums text-[#402719]">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-[#70472F]">Dibayar</span>
                        <span class="font-extrabold tabular-nums text-emerald-800">Rp{{ number_format((float) $order->paid_amount, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-[#70472F]">Sisa</span>
                        <span class="font-extrabold tabular-nums text-red-700">Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </section>
        </div>

        <div class="space-y-6 lg:col-span-5">
            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm">
                <h2 class="text-base font-extrabold text-[#402719]">Riwayat &amp; Verifikasi Pembayaran</h2>
                <div class="mt-4 space-y-3">
                    @forelse($order->payments as $payment)
                        <article class="rounded-xl border border-[#EADCCB] bg-[#FFFCF7] p-4 space-y-3" x-data="{ rejectPayOpen: false }">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="text-sm font-extrabold text-[#402719]">{{ $payment->payment_number }}</span>
                                        <span class="rounded bg-white px-2 py-0.5 text-xs font-bold uppercase text-[#402719] border border-[#EADCCB]">{{ $payment->transaction_type }}</span>
                                        <x-status-badge :status="$payment->verification_status" />
                                    </div>
                                    <p class="mt-1 text-sm font-extrabold tabular-nums text-[#8A5032]">
                                        Rp{{ number_format((float) $payment->amount, 0, ',', '.') }}
                                        <span class="text-xs font-medium text-[#70472F]">via {{ strtoupper(str_replace('_', ' ', $payment->payment_method)) }}</span>
                                    </p>
                                    <p class="text-xs text-[#70472F] tabular-nums">{{ $payment->transaction_date->translatedFormat('d M Y, H:i') }} WIB</p>
                                    @if($payment->notes)
                                        <p class="mt-1 text-xs font-medium {{ $payment->verification_status === 'rejected' ? 'text-red-800' : 'text-[#402719]' }}">
                                            Catatan: {{ $payment->notes }}
                                        </p>
                                    @endif
                                </div>
                                @if($payment->proof_path)
                                    <a target="_blank"
                                       rel="noopener noreferrer"
                                       href="{{ \App\Services\MediaStorage::url($payment->proof_path) }}"
                                       class="btn-neutral min-h-10 px-3 py-1.5 text-xs font-bold">
                                        <x-icon name="receipt" class="h-4 w-4" />
                                        <span>Buka Bukti</span>
                                    </a>
                                @endif
                            </div>

                            @if($payment->verification_status === 'pending')
                                <div class="flex flex-wrap items-center gap-2 border-t border-[#EADCCB] pt-3">
                                    <form method="POST" action="{{ route('employee.admin.payments.verify', $payment) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn-forest min-h-11 px-4 text-xs">
                                            {{ $payment->transaction_type === 'dp' && ! $order->confirmed_at ? 'Verifikasi DP & Kirim ke Dapur' : 'Verifikasi Pembayaran' }}
                                        </button>
                                    </form>
                                    <button type="button"
                                            @click="rejectPayOpen = !rejectPayOpen"
                                            :aria-expanded="rejectPayOpen.toString()"
                                            class="btn-danger min-h-11 px-3.5 text-xs">
                                        Tolak Bukti
                                    </button>
                                </div>

                                <form x-show="rejectPayOpen"
                                      style="display: none;"
                                      method="POST"
                                      action="{{ route('employee.admin.payments.verify', $payment) }}"
                                      class="rounded-xl border border-red-200 bg-red-50/70 p-3 space-y-2.5">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <div>
                                        <label for="detail-reject-pay-{{ $payment->id }}" class="mb-1 block text-xs font-bold text-red-900">Alasan Penolakan Bukti (Wajib)</label>
                                        <input id="detail-reject-pay-{{ $payment->id }}"
                                               name="notes"
                                               required
                                               minlength="5"
                                               maxlength="500"
                                               class="input-catering min-h-11 w-full"
                                               placeholder="Contoh: Nominal transfer tidak sesuai atau foto buram">
                                    </div>
                                    <div class="flex flex-wrap gap-2">
                                        <button type="submit" class="btn-danger min-h-11 px-4 text-xs font-bold">Kirim Penolakan</button>
                                        <button type="button" @click="rejectPayOpen = false" class="btn-neutral min-h-11 px-3 text-xs">Batal</button>
                                    </div>
                                </form>
                            @endif
                        </article>
                    @empty
                        <p class="text-sm text-[#70472F]">Belum ada transaksi pembayaran.</p>
                    @endforelse
                </div>

                @if((float) $order->remaining_amount > 0 && ! in_array($order->status, ['dibatalkan', 'ditolak'], true))
                    <form method="POST"
                          action="{{ route('employee.admin.orders.payments.store', $order) }}"
                          enctype="multipart/form-data"
                          class="mt-5 space-y-3 border-t border-[#EADCCB] pt-4">
                        @csrf
                        <div>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#8A5032]">Catat Pembayaran / Pelunasan Langsung</h3>
                            <p class="mt-0.5 text-xs text-[#70472F]">Gunakan saat pelanggan membayar tunai (COD) atau mengirim bukti transfer lewat WhatsApp.</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div>
                                <label for="admin-rec-type" class="mb-1 block text-xs font-bold text-[#402719]">Jenis Pembayaran</label>
                                <select id="admin-rec-type" name="transaction_type" class="input-catering min-h-11 text-xs">
                                    <option value="pelunasan" @selected((float) $order->paid_amount >= (float) $order->dp_amount)>Pelunasan</option>
                                    <option value="dp" @selected((float) $order->paid_amount < (float) $order->dp_amount)>DP</option>
                                    <option value="tambahan">Pembayaran Tambahan</option>
                                </select>
                            </div>
                            <div>
                                <label for="admin-rec-method" class="mb-1 block text-xs font-bold text-[#402719]">Metode</label>
                                <select id="admin-rec-method" name="payment_method" class="input-catering min-h-11 text-xs">
                                    <option value="tunai">Tunai / COD</option>
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                </select>
                            </div>
                        </div>
                        <div>
                            <label for="admin-rec-amount" class="mb-1 block text-xs font-bold text-[#402719]">Nominal (Rp)</label>
                            <input type="number"
                                   id="admin-rec-amount"
                                   name="amount"
                                   min="1000"
                                   value="{{ old('amount', (int) ((float) $order->paid_amount < (float) $order->dp_amount ? $order->dp_amount : $order->remaining_amount)) }}"
                                   required
                                   class="input-catering min-h-11 font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="admin-rec-proof" class="mb-1 block text-xs font-bold text-[#402719]">Bukti Transfer / Nota (Opsional, JPG/PNG/PDF maks 2 MB)</label>
                            <input type="file"
                                   id="admin-rec-proof"
                                   name="proof_file"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="block w-full rounded-xl border border-[#EADCCB] bg-white p-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FFF0E3] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#402719]">
                        </div>
                        <div>
                            <label for="admin-rec-notes" class="mb-1 block text-xs font-bold text-[#402719]">Catatan (Opsional)</label>
                            <input type="text"
                                   id="admin-rec-notes"
                                   name="notes"
                                   value="{{ old('notes') }}"
                                   placeholder="Contoh: Diterima tunai via kurir atau bukti WA"
                                   class="input-catering min-h-11 text-xs">
                        </div>
                        <button type="submit" class="btn-forest min-h-11 w-full justify-center text-xs">Simpan &amp; Verifikasi Pembayaran</button>
                    </form>
                @endif
            </section>

            @if($order->status === 'dibatalkan' || $order->refund)
                <section class="rounded-2xl border border-amber-300 bg-amber-50 p-5 shadow-sm space-y-2">
                    <h2 class="text-base font-extrabold text-amber-950">Info Pembatalan &amp; Refund (Read-Only)</h2>
                    @if($order->cancellation_reason)
                        <p class="text-xs text-amber-950"><strong>Alasan pembatalan:</strong> {{ $order->cancellation_reason }}</p>
                    @endif
                    @if($order->refund)
                        @php
                            $refundLabel = match ($order->refund->status) {
                                'completed' => 'Selesai Ditransfer Owner',
                                'pending' => 'Menunggu Transfer Refund oleh Owner',
                                'non_refundable' => 'Non-Refundable (Aturan H-1 / Belum Ada DP)',
                                default => strtoupper($order->refund->status),
                            };
                        @endphp
                        <p class="text-xs font-bold text-slate-900 tabular-nums">
                            No. Refund: {{ $order->refund->refund_number }} (H-{{ $order->refund->days_before_delivery }})
                        </p>
                        <p class="text-sm font-extrabold text-slate-900 tabular-nums">
                            Hak Refund ({{ (int) $order->refund->refund_percentage }}%): Rp{{ number_format((float) $order->refund->refund_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-800">Status: <strong>{{ $refundLabel }}</strong></p>
                        @if($order->refund->notes)
                            <p class="rounded-lg border border-amber-200 bg-white/90 px-3 py-2 text-xs text-slate-800">{{ $order->refund->notes }}</p>
                        @endif
                        @if($order->refund->proof_path)
                            <div class="pt-1">
                                <a href="{{ \App\Services\MediaStorage::url($order->refund->proof_path) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="btn-forest-outline inline-flex min-h-10 items-center gap-1.5 px-3 py-1.5 text-xs font-bold">
                                    <x-icon name="receipt" class="h-4 w-4" />
                                    <span>Lihat Bukti Transfer Refund</span>
                                </a>
                            </div>
                        @endif
                    @endif
                </section>
            @endif

            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm">
                <h2 class="text-base font-extrabold text-[#402719]">Timeline Status</h2>
                <ol class="mt-3 space-y-3 border-l-2 border-[#EADCCB] pl-4 text-xs">
                    @foreach($order->statusHistories as $history)
                        <li>
                            <p class="font-extrabold text-[#402719]">{{ $history->label }}</p>
                            @if($history->notes)
                                <p class="text-[#70472F]">{{ $history->notes }}</p>
                            @endif
                            <time class="text-[11px] tabular-nums text-[#8B8178]">{{ $history->created_at->translatedFormat('d M Y, H:i') }} WIB</time>
                        </li>
                    @endforeach
                </ol>
            </section>
        </div>
    </div>
</x-dashboard-layout>
