<x-dashboard-layout :title="'Detail Pesanan ' . $order->order_number" subtitle="Verifikasi pembayaran, konfirmasi produksi, dan cetak nota.">
    <x-slot:headerActions>
        <div class="flex items-center gap-2">
            <a href="{{ route('owner.orders.index') }}" class="btn-neutral text-xs py-2 px-3">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Kembali</span>
            </a>
            <a href="{{ route('owner.orders.invoice', $order->id) }}" target="_blank" class="btn-forest-outline text-xs py-2 px-3">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak Nota</span>
            </a>
            <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $order->customer_whatsapp)) }}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn-forest text-xs py-2 px-3">
                <x-icon name="phone" class="h-4 w-4" />
                <span>WA Pelanggan</span>
            </a>
        </div>
    </x-slot:headerActions>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Kolom Utama sesuai Prototype Detail Pesanan -->
        <div class="lg:col-span-7 space-y-6">
            <div class="card-surface p-6">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl font-extrabold text-slate-900">{{ $order->order_number }}</h2>
                        <x-status-badge :status="$order->status" :label="$order->status_label" />
                    </div>
                    <x-status-badge :status="$order->payment_status" :label="$order->payment_status_label" />
                </div>

                <!-- Data Pelanggan -->
                <div class="mt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Data Pelanggan</h3>
                    <dl class="mt-2.5 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm">
                        <div>
                            <dt class="text-xs text-slate-500">Nama</dt>
                            <dd class="font-bold text-slate-900">{{ $order->customer_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">WhatsApp</dt>
                            <dd class="font-bold text-slate-900 tabular-nums">{{ $order->customer_whatsapp }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs text-slate-500">Alamat Pengiriman ({{ $order->delivery_area_name }})</dt>
                            <dd class="font-semibold text-slate-800">{{ $order->delivery_address }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-500">Jadwal Pengiriman</dt>
                            <dd class="font-extrabold text-forest-800">{{ $order->delivery_date->translatedFormat('d F Y') }}, {{ $order->delivery_time }} WIB</dd>
                        </div>
                        @if($order->notes)
                            <div>
                                <dt class="text-xs text-slate-500">Catatan Pelanggan</dt>
                                <dd class="font-medium text-slate-800">{{ $order->notes }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- Rincian Pesanan -->
                <div class="mt-6 border-t border-slate-200 pt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Rincian Pesanan</h3>
                    <div class="mt-3 overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="border-b border-slate-200 text-xs font-bold text-slate-600">
                                <tr>
                                    <th class="py-2 text-left">Produk</th>
                                    <th class="py-2 text-center">Jumlah</th>
                                    <th class="py-2 text-right">Harga Satuan</th>
                                    <th class="py-2 text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($order->items as $item)
                                    <tr>
                                        <td class="py-2.5 font-bold text-slate-900">{{ $item->product_name }}</td>
                                        <td class="py-2.5 text-center font-semibold tabular-nums">{{ $item->quantity }} {{ $item->unit }}</td>
                                        <td class="py-2.5 text-right tabular-nums">Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}</td>
                                        <td class="py-2.5 text-right font-bold tabular-nums">Rp{{ number_format((float) $item->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="border-t border-slate-200 text-sm">
                                <tr>
                                    <td colspan="3" class="pt-3 font-semibold text-slate-600">Subtotal Produk</td>
                                    <td class="pt-3 text-right font-bold tabular-nums">Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="3" class="py-1 font-semibold text-slate-600">Ongkir ({{ $order->delivery_area_name }})</td>
                                    <td class="py-1 text-right font-bold text-forest-800 tabular-nums">
                                        {{ $order->shipping_fee > 0 ? 'Rp' . number_format((float) $order->shipping_fee, 0, ',', '.') : 'Gratis' }}
                                    </td>
                                </tr>
                                <tr class="text-base">
                                    <td colspan="3" class="pt-2 font-extrabold text-slate-900">Total Pesanan</td>
                                    <td class="pt-2 text-right font-extrabold text-slate-900 tabular-nums">Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Ringkasan Pembayaran & Tombol Konfirmasi / Tolak / Cetak Nota sesuai Prototype Detail Pesanan -->
                <div class="mt-6 border-t border-slate-200 pt-5">
                    <h3 class="text-sm font-extrabold text-slate-900">Pembayaran</h3>
                    <div class="mt-2 grid grid-cols-3 gap-3 rounded-xl border border-slate-200 bg-cream-50 p-3.5 text-sm">
                        <div>
                            <span class="block text-xs text-slate-600">DP ({{ (int) $order->dp_percentage }}%)</span>
                            <span class="font-extrabold text-slate-900 tabular-nums">Rp{{ number_format((float) $order->dp_amount, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-600">Sudah Dibayar</span>
                            <span class="font-extrabold text-forest-800 tabular-nums">Rp{{ number_format((float) $order->paid_amount, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="block text-xs text-slate-600">Sisa Pelunasan</span>
                            <span class="font-extrabold text-red-700 tabular-nums">Rp{{ number_format((float) $order->remaining_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-3">
                        @if(!in_array($order->status, ['dikonfirmasi', 'dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman', 'selesai', 'dibatalkan'], true))
                            <form method="POST" action="{{ route('owner.orders.confirm', $order->id) }}">
                                @csrf
                                <button type="submit" class="btn-forest">
                                    <x-icon name="check-circle" class="h-4 w-4" />
                                    <span>Konfirmasi Pesanan</span>
                                </button>
                            </form>

                            <form method="POST" action="{{ route('owner.orders.reject', $order->id) }}">
                                @csrf
                                <button type="submit" class="btn-danger">
                                    <span>Tolak</span>
                                </button>
                            </form>
                        @endif

                        <a href="{{ route('owner.orders.invoice', ['order' => $order->id, 'download' => 'pdf']) }}" class="btn-neutral">
                            <x-icon name="download" class="h-4 w-4" />
                            <span>Unduh PDF Invoice</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Daftar Transaksi Pembayaran -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Riwayat Transaksi Pembayaran</h3>

                <div class="mt-4 space-y-3">
                    @forelse($order->payments as $pay)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 rounded-xl border border-slate-200 p-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-extrabold text-slate-900">{{ $pay->payment_number }}</span>
                                    <span class="rounded bg-slate-100 px-2 py-0.5 text-xs font-bold uppercase text-slate-800">{{ $pay->transaction_type }}</span>
                                    <x-status-badge :status="$pay->verification_status" />
                                </div>
                                <p class="mt-1 text-sm font-extrabold text-forest-800 tabular-nums">
                                    Rp{{ number_format((float) $pay->amount, 0, ',', '.') }}
                                    <span class="text-xs font-medium text-slate-600">via {{ strtoupper(str_replace('_', ' ', $pay->payment_method)) }}</span>
                                </p>
                                <p class="text-xs text-slate-600">{{ $pay->transaction_date->translatedFormat('d M Y H:i') }} {{ $pay->notes ? "- {$pay->notes}" : '' }}</p>
                                @if($pay->proof_path)
                                    <a href="{{ asset('storage/' . $pay->proof_path) }}" target="_blank" class="mt-1 inline-block text-xs font-bold text-forest-800 underline">
                                        Lihat File Bukti Transfer
                                    </a>
                                @endif
                            </div>

                            @if($pay->verification_status === 'pending')
                                <div class="flex items-center gap-2">
                                    <form method="POST" action="{{ route('owner.payments.verify', $pay->id) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="approve">
                                        <button type="submit" class="btn-forest px-3 py-1.5 text-xs">Verifikasi</button>
                                    </form>
                                    <form method="POST" action="{{ route('owner.payments.verify', $pay->id) }}">
                                        @csrf
                                        <input type="hidden" name="action" value="reject">
                                        <button type="submit" class="btn-danger px-3 py-1.5 text-xs">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-600">Belum ada transaksi pembayaran yang tercatat.</p>
                    @endforelse
                </div>

                <!-- Form Catat Pelunasan / Pembayaran Manual -->
                @if($order->remaining_amount > 0 && !in_array($order->status, ['dibatalkan', 'ditolak'], true))
                    <form method="POST" action="{{ route('owner.orders.payments.store', $order->id) }}" class="mt-5 border-t border-slate-200 pt-4 space-y-3">
                        @csrf
                        <h4 class="text-xs font-bold uppercase tracking-wider text-slate-600">Catat Pembayaran / Pelunasan Langsung</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="pay-type" class="block text-xs font-bold text-slate-700 mb-1">Jenis</label>
                                <select id="pay-type" name="transaction_type" class="input-catering">
                                    <option value="pelunasan">Pelunasan</option>
                                    <option value="dp">DP</option>
                                    <option value="tambahan">Pembayaran Tambahan</option>
                                </select>
                            </div>
                            <div>
                                <label for="pay-method" class="block text-xs font-bold text-slate-700 mb-1">Metode</label>
                                <select id="pay-method" name="payment_method" class="input-catering">
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="qris">QRIS</option>
                                    <option value="tunai">Tunai</option>
                                </select>
                            </div>
                            <div>
                                <label for="pay-amount" class="block text-xs font-bold text-slate-700 mb-1">Nominal (Rp)</label>
                                <input type="number" id="pay-amount" name="amount" value="{{ (int) $order->remaining_amount }}" required class="input-catering font-bold tabular-nums">
                            </div>
                        </div>
                        <button type="submit" class="btn-forest-outline text-xs py-2">Simpan &amp; Verifikasi Pembayaran</button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Kolom Kanan: Update Status, Refund/Pembatalan, & Riwayat Status -->
        <div class="lg:col-span-5 space-y-6">
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Ubah Status Pesanan &amp; Produksi</h3>
                <form method="POST" action="{{ route('owner.orders.status', $order->id) }}" class="mt-3 space-y-3">
                    @csrf
                    <div>
                        <label for="order-status-select" class="block text-xs font-bold text-slate-700 mb-1">Status</label>
                        <select id="order-status-select" name="status" class="input-catering font-semibold">
                            @foreach(\App\Models\Order::statusLabels() as $code => $label)
                                <option value="{{ $code }}" @selected($order->status === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="status-notes" class="block text-xs font-bold text-slate-700 mb-1">Catatan Owner / Dapur</label>
                        <input type="text" id="status-notes" name="notes" value="{{ $order->owner_notes }}" placeholder="Tambahkan catatan status..." class="input-catering">
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Status</button>
                </form>
            </div>

            <!-- Kebijakan Pembatalan & Refund -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Pembatalan &amp; Pengembalian Dana (Refund)</h3>
                @if($order->refund)
                    <div class="mt-3 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm space-y-1.5">
                        <p class="font-extrabold text-amber-950">No. Refund: {{ $order->refund->refund_number }}</p>
                        <p class="text-xs text-amber-900">Dibatalkan H-{{ $order->refund->days_before_delivery }} sebelum pengiriman</p>
                        <p class="font-bold text-slate-900 tabular-nums">
                            DP Dibayar: Rp{{ number_format((float) $order->refund->dp_paid_amount, 0, ',', '.') }} &rarr;
                            Hak Refund ({{ (int) $order->refund->refund_percentage }}%): Rp{{ number_format((float) $order->refund->refund_amount, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-slate-700">Status: <strong>{{ strtoupper($order->refund->status) }}</strong></p>

                        @if($order->refund->status === 'pending' && $order->refund->refund_amount > 0)
                            <form method="POST" action="{{ route('owner.refunds.process', $order->refund->id) }}" class="pt-2">
                                @csrf
                                <button type="submit" class="btn-forest text-xs py-2 w-full">Tandai Refund Telah Ditransfer</button>
                            </form>
                        @endif
                    </div>
                @elseif($order->status !== 'dibatalkan' && $order->status !== 'selesai')
                    <p class="mt-1 text-xs text-slate-600">
                        Aturan otomatis: Pembatalan &ge; H-2 mengembalikan 50% DP. Pembatalan H-1 DP tidak dapat dikembalikan.
                    </p>
                    <form method="POST" action="{{ route('owner.orders.cancel', $order->id) }}" class="mt-3 space-y-3">
                        @csrf
                        <div>
                            <label for="owner-cancel-reason" class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan</label>
                            <input type="text" id="owner-cancel-reason" name="reason" required placeholder="Masukkan alasan pembatalan..." class="input-catering">
                        </div>
                        <button type="submit" class="btn-danger w-full text-xs">Batalkan Pesanan &amp; Hitung Refund</button>
                    </form>
                @endif
            </div>

            <!-- Log Riwayat Status -->
            <div class="card-surface p-6">
                <h3 class="text-base font-extrabold text-slate-900">Riwayat Perubahan Status</h3>
                <ol class="mt-3 space-y-3 border-l-2 border-slate-200 pl-4 text-xs">
                    @foreach($order->statusHistories as $hist)
                        <li>
                            <p class="font-extrabold text-slate-900">{{ $hist->label }}</p>
                            <p class="text-slate-600">{{ $hist->notes }}</p>
                            <time class="text-[11px] text-slate-500 tabular-nums">{{ $hist->created_at->translatedFormat('d M Y H:i') }}</time>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </div>
</x-dashboard-layout>
