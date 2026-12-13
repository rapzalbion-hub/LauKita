<x-dashboard-layout title="Pengaturan Aplikasi" subtitle="Konfigurasi nama katering, rekening pembayaran, gambar QRIS, ongkir Bojonegoro, kapasitas 300 box, batas pemesanan H-3/H-7, dan kebijakan pembatalan.">
    @php
        $qrisImagePath = \App\Models\Setting::getValue('qris_image_path');
        $qrisImageUrl = $qrisImagePath && \Illuminate\Support\Facades\Storage::disk('public')->exists($qrisImagePath)
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($qrisImagePath)
            : null;
    @endphp
    <form method="POST" action="{{ route('owner.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Identitas & Kontak Katering -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">1. Identitas &amp; Kontak Katering</h2>

                <div>
                    <label for="business_name" class="block text-xs font-bold text-slate-700 mb-1">Nama Katering</label>
                    <input type="text" id="business_name" name="business_name" value="{{ \App\Models\Setting::getValue('business_name', 'LauKita Catering') }}" required class="input-catering font-bold">
                </div>

                <div>
                    <label for="business_tagline" class="block text-xs font-bold text-slate-700 mb-1">Tagline</label>
                    <input type="text" id="business_tagline" name="business_tagline" value="{{ \App\Models\Setting::getValue('business_tagline', 'Hidangan Lezat, Acara Lebih Berkesan') }}" class="input-catering">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="business_whatsapp" class="block text-xs font-bold text-slate-700 mb-1">Nomor WhatsApp</label>
                        <input type="text" id="business_whatsapp" name="business_whatsapp" value="{{ \App\Models\Setting::getValue('business_whatsapp', '081234567801') }}" class="input-catering tabular-nums">
                    </div>
                    <div>
                        <label for="business_email" class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                        <input type="email" id="business_email" name="business_email" value="{{ \App\Models\Setting::getValue('business_email', 'halo@laukitacatering.id') }}" class="input-catering">
                    </div>
                </div>

                <div>
                    <label for="business_address" class="block text-xs font-bold text-slate-700 mb-1">Alamat Dapur Utama</label>
                    <input type="text" id="business_address" name="business_address" value="{{ \App\Models\Setting::getValue('business_address') }}" class="input-catering">
                </div>

                <div>
                    <label for="operating_hours" class="block text-xs font-bold text-slate-700 mb-1">Jam Operasional</label>
                    <input type="text" id="operating_hours" name="operating_hours" value="{{ \App\Models\Setting::getValue('operating_hours') }}" class="input-catering">
                </div>
            </div>

            <!-- Pembayaran DP, Rekening & Ongkir -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">2. Pembayaran DP, Rekening &amp; Ongkir</h2>

                <div>
                    <label for="bank_accounts" class="block text-xs font-bold text-slate-700 mb-1">Informasi Rekening Bank</label>
                    <input type="text" id="bank_accounts" name="bank_accounts" value="{{ \App\Models\Setting::getValue('bank_accounts') }}" class="input-catering">
                </div>

                <div>
                    <label for="qris_merchant_name" class="block text-xs font-bold text-slate-700 mb-1">Informasi Merchant QRIS</label>
                    <input type="text" id="qris_merchant_name" name="qris_merchant_name" value="{{ \App\Models\Setting::getValue('qris_merchant_name') }}" class="input-catering">
                </div>

                <div class="rounded-xl border border-slate-200 bg-cream-50 p-4 space-y-3">
                    <div>
                        <label for="qris_image" class="block text-xs font-bold text-slate-800 mb-1">Gambar Kode QRIS Resmi (Opsional)</label>
                        <p class="text-[11px] text-slate-600 mb-2">Ditampilkan ke pelanggan saat memilih metode QRIS pada halaman pembayaran (JPG, PNG, WEBP maks. 2 MB).</p>
                        <input type="file"
                               id="qris_image"
                               name="qris_image"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="block w-full text-xs text-slate-800 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-forest-700 file:px-3.5 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-forest-800">
                        @error('qris_image')
                            <p class="mt-1 text-xs font-semibold text-red-700">{{ $message }}</p>
                        @enderror
                    </div>

                    @if($qrisImageUrl)
                        <div class="flex flex-wrap items-center gap-4 border-t border-slate-200 pt-3">
                            <img src="{{ $qrisImageUrl }}" alt="Kode QRIS Resmi LauKita Catering" width="120" height="120" class="h-28 w-28 rounded-lg border border-slate-200 bg-white object-contain p-1">
                            <div class="space-y-2">
                                <p class="text-xs font-semibold text-emerald-800">Gambar QRIS aktif dan tampil di halaman pembayaran.</p>
                                <label class="inline-flex min-h-9 items-center gap-2 text-xs font-semibold text-red-800">
                                    <input type="checkbox" name="remove_qris_image" value="1" class="h-4 w-4 rounded border-slate-300 text-red-700 focus:ring-red-700">
                                    <span>Hapus gambar QRIS saat simpan</span>
                                </label>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="dp_percentage" class="block text-xs font-bold text-slate-700 mb-1">Persentase DP Wajib (%)</label>
                        <input type="number" id="dp_percentage" name="dp_percentage" value="{{ \App\Models\Setting::getValue('dp_percentage', 50) }}" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="default_delivery_area" class="block text-xs font-bold text-slate-700 mb-1">Area Pengiriman Utama</label>
                        <input type="text" id="default_delivery_area" name="default_delivery_area" value="{{ \App\Models\Setting::getValue('default_delivery_area', 'Bojonegoro') }}" class="input-catering">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="default_shipping_fee" class="block text-xs font-bold text-slate-700 mb-1">Ongkir Standar (Rp)</label>
                        <input type="number" id="default_shipping_fee" name="default_shipping_fee" value="{{ (int) \App\Models\Setting::getValue('default_shipping_fee', 20000) }}" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="free_shipping_min_boxes" class="block text-xs font-bold text-slate-700 mb-1">Min. Box Gratis Ongkir</label>
                        <input type="number" id="free_shipping_min_boxes" name="free_shipping_min_boxes" value="{{ \App\Models\Setting::getValue('free_shipping_min_boxes', 50) }}" class="input-catering font-bold tabular-nums">
                    </div>
                </div>
            </div>

            <!-- Kapasitas Produksi & Batas Waktu Pemesanan (Lead Time) -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">3. Kapasitas Produksi &amp; Batas Waktu (H-3 / H-7)</h2>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label for="max_daily_box_capacity" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Box / Hari</label>
                        <input type="number" id="max_daily_box_capacity" name="max_daily_box_capacity" value="{{ \App\Models\Setting::getValue('max_daily_box_capacity', 300) }}" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="max_daily_tumpeng_capacity" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Tumpeng / Hari</label>
                        <input type="number" id="max_daily_tumpeng_capacity" name="max_daily_tumpeng_capacity" value="{{ \App\Models\Setting::getValue('max_daily_tumpeng_capacity', 10) }}" class="input-catering font-bold tabular-nums">
                    </div>
                    <div>
                        <label for="min_box_order" class="block text-xs font-bold text-slate-700 mb-1">Min. Order Nasi Box</label>
                        <input type="number" id="min_box_order" name="min_box_order" value="{{ \App\Models\Setting::getValue('min_box_order', 20) }}" class="input-catering font-bold tabular-nums">
                    </div>
                </div>

                <div class="rounded-lg border border-orange-200 bg-orange-50 px-4 py-3 text-sm text-slate-800">
                    <p class="font-bold">Batas waktu pemesanan tetap</p>
                    <p class="mt-1">1-100 box: minimal H-3. 101-300 box: minimal H-7.</p>
                </div>
            </div>

            <!-- Kebijakan Pembatalan & Pengembalian Dana -->
            <div class="card-surface p-6 space-y-4">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-200 pb-2.5">4. Kebijakan Pembatalan &amp; Refund DP</h2>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cancellation_refundable_min_days" class="block text-xs font-bold text-slate-700 mb-1">Minimal Hari Refund DP (H-)</label>
                        <input type="number" id="cancellation_refundable_min_days" name="cancellation_refundable_min_days" value="{{ \App\Models\Setting::getValue('cancellation_refundable_min_days', 2) }}" class="input-catering font-bold tabular-nums">
                        <p class="mt-1 text-[11px] text-slate-600">Di bawah H-2 (mis. H-1), DP tidak dapat dikembalikan (0%).</p>
                    </div>
                    <div>
                        <label for="cancellation_h2_refund_percentage" class="block text-xs font-bold text-slate-700 mb-1">Persentase Refund DP pada H-2 (%)</label>
                        <input type="number" id="cancellation_h2_refund_percentage" name="cancellation_h2_refund_percentage" value="{{ \App\Models\Setting::getValue('cancellation_h2_refund_percentage', 50) }}" class="input-catering font-bold tabular-nums">
                        <p class="mt-1 text-[11px] text-slate-600">Default: 50% dari DP yang telah dibayarkan.</p>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="btn-forest w-full py-3">
                        <span>Simpan Seluruh Pengaturan Aplikasi</span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</x-dashboard-layout>
