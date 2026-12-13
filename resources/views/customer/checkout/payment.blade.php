@php
    $formattedDate = ! empty($wizard['delivery_date'])
        ? \Carbon\Carbon::parse($wizard['delivery_date'], 'Asia/Jakarta')->translatedFormat('l, d F Y')
        : '';
    $dpPercentage = (int) ($summary['dp_percentage'] ?? 50);
@endphp

<x-customer-layout title="Pembayaran Pesanan">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8"
         x-data="{
            paymentMethod: @js($selectedPaymentMethod),
            fileName: '',
            previewUrl: '',
            copiedAccount: false,
            submitting: false,

            onFileChange(event) {
                const file = event.target.files && event.target.files[0];
                if (!file) {
                    this.fileName = '';
                    this.previewUrl = '';
                    return;
                }
                this.fileName = file.name;
                if (file.type && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.previewUrl = e.target.result; };
                    reader.readAsDataURL(file);
                } else {
                    this.previewUrl = '';
                }
            },
            clearFile() {
                const input = document.getElementById('proof_file');
                if (input) input.value = '';
                this.fileName = '';
                this.previewUrl = '';
            },
            async copyBankAccount(text) {
                try {
                    await navigator.clipboard.writeText(text);
                    this.copiedAccount = true;
                    setTimeout(() => { this.copiedAccount = false; }, 2500);
                } catch (e) {}
            },
            needsProofUpload() {
                return this.paymentMethod === 'transfer_bank' || this.paymentMethod === 'qris';
            }
         }">

        <x-checkout-stepper :currentStep="$currentStep" :completedSteps="$completedSteps" />

        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-[#402719] sm:text-3xl">4. Pembayaran dan Konfirmasi</h1>
            <p class="mt-1 text-sm text-[#594533]">Periksa rincian pesanan Anda, pilih metode pembayaran DP {{ $dpPercentage }}%, lalu konfirmasi pesanan.</p>
        </div>

        <form method="POST"
              action="{{ route('checkout.confirm') }}"
              enctype="multipart/form-data"
              @submit="submitting = true">
            @csrf

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
                <div class="space-y-6 lg:col-span-8">
                    <!-- Ringkasan Produk & Jumlah -->
                    <section aria-labelledby="review-items-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                        <div class="flex items-center justify-between gap-2 border-b border-[#EADCCB] pb-3.5">
                            <h2 id="review-items-heading" class="text-base font-bold text-[#402719]">Daftar Menu Pesanan</h2>
                            <a href="{{ route('checkout.index') }}" class="inline-flex min-h-9 items-center rounded-md px-2 text-xs font-semibold text-[#8A5032] hover:underline">
                                Ubah Menu
                            </a>
                        </div>

                        <ul class="divide-y divide-[#EADCCB]">
                            @foreach($summary['items'] as $item)
                                <li class="flex items-center justify-between gap-4 py-3.5">
                                    <div class="flex min-w-0 items-center gap-3.5">
                                        <div class="h-14 w-16 shrink-0 overflow-hidden rounded-lg border border-[#EADCCB]">
                                            <x-food-illustration :code="$item['product']->code" :name="$item['product_name']" :photoPath="$item['product']->photo_path" class="h-full w-full" />
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-bold text-[#402719]">{{ $item['product_name'] }}</p>
                                            <p class="text-xs text-[#594533] tabular-nums">
                                                {{ $item['quantity'] }} {{ $item['unit'] }} x Rp{{ number_format((float) $item['unit_price'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="shrink-0 text-sm font-extrabold text-[#402719] tabular-nums">
                                        Rp{{ number_format((float) $item['subtotal'], 0, ',', '.') }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    <!-- Ringkasan Jadwal & Alamat -->
                    <section aria-labelledby="review-delivery-heading" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <h2 id="review-delivery-heading" class="sr-only">Ringkasan Jadwal dan Alamat Pengiriman</h2>

                        <div class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Jadwal Pengiriman</span>
                                <a href="{{ route('checkout.schedule') }}" class="text-xs font-semibold text-[#8A5032] hover:underline">Ubah</a>
                            </div>
                            <p class="mt-2 text-sm font-bold text-[#402719]">{{ $formattedDate }}</p>
                            <p class="text-xs font-semibold text-[#594533] tabular-nums">Pukul {{ $wizard['delivery_time'] ?? '10:00' }} WIB</p>
                            <p class="mt-2 text-xs text-[#1B5E20] tabular-nums">
                                Sisa kapasitas tanggal ini: {{ $capacityInfo['remaining_boxes'] }} / {{ $capacityInfo['max_boxes'] }} box
                            </p>
                        </div>

                        <div class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Alamat Pengiriman</span>
                                <a href="{{ route('checkout.address') }}" class="text-xs font-semibold text-[#8A5032] hover:underline">Ubah</a>
                            </div>
                            <p class="mt-2 text-sm font-bold text-[#402719]">{{ $wizard['customer_name'] ?? '' }}</p>
                            <p class="text-xs text-[#594533] tabular-nums">{{ $wizard['customer_whatsapp'] ?? '' }}</p>
                            <p class="mt-1 text-xs font-medium text-[#594533]">Kec. {{ $wizard['delivery_district'] ?? 'Bojonegoro' }}, Bojonegoro</p>
                            <p class="mt-0.5 break-words text-xs text-[#402719]">{{ $wizard['delivery_address'] ?? '' }}</p>
                            @if(! empty($wizard['location_notes']))
                                <p class="mt-1 text-xs text-[#705B49]">Catatan: {{ $wizard['location_notes'] }}</p>
                            @endif
                        </div>
                    </section>

                    <!-- Metode Pembayaran -->
                    <section aria-labelledby="payment-method-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                        <h2 id="payment-method-heading" class="text-base font-bold text-[#402719]">Metode Pembayaran DP {{ $dpPercentage }}%</h2>
                        <p class="mt-1 text-xs text-[#594533]">Pilih salah satu metode pembayaran resmi yang didukung LauKita Catering.</p>

                        <fieldset class="mt-4 space-y-3">
                            <legend class="sr-only">Pilih metode pembayaran</legend>

                            <!-- Transfer Bank Manual -->
                            <label class="flex items-start gap-3 rounded-xl border p-4 transition-colors"
                                   :class="paymentMethod === 'transfer_bank' ? 'border-[#D35400] bg-[#FFF7EC] ring-1 ring-[#D35400]' : 'border-[#EADCCB] bg-white hover:border-[#8A5032]'">
                                <input type="radio"
                                       name="payment_method"
                                       value="transfer_bank"
                                       x-model="paymentMethod"
                                       class="mt-1 h-4 w-4 text-[#8A5032] focus:ring-[#D35400]">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-[#402719]">Transfer Bank Manual</span>
                                    <span class="mt-0.5 block text-xs text-[#594533]">Transfer DP 50% ke rekening resmi LauKita lalu unggah bukti transfer di bawah ini.</span>
                                </div>
                            </label>

                            <!-- QRIS -->
                            <label class="flex items-start gap-3 rounded-xl border p-4 transition-colors"
                                   :class="paymentMethod === 'qris' ? 'border-[#D35400] bg-[#FFF7EC] ring-1 ring-[#D35400]' : 'border-[#EADCCB] bg-white hover:border-[#8A5032]'">
                                <input type="radio"
                                       name="payment_method"
                                       value="qris"
                                       x-model="paymentMethod"
                                       class="mt-1 h-4 w-4 text-[#8A5032] focus:ring-[#D35400]">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-[#402719]">QRIS</span>
                                    <span class="mt-0.5 block text-xs text-[#594533]">Pembayaran melalui QRIS merchant resmi LauKita Catering Bojonegoro.</span>
                                </div>
                            </label>

                            <!-- Tunai di Dapur -->
                            <label class="flex items-start gap-3 rounded-xl border p-4 transition-colors"
                                   :class="paymentMethod === 'tunai' ? 'border-[#D35400] bg-[#FFF7EC] ring-1 ring-[#D35400]' : 'border-[#EADCCB] bg-white hover:border-[#8A5032]'">
                                <input type="radio"
                                       name="payment_method"
                                       value="tunai"
                                       x-model="paymentMethod"
                                       class="mt-1 h-4 w-4 text-[#8A5032] focus:ring-[#D35400]">
                                <div class="min-w-0 flex-1">
                                    <span class="block text-sm font-bold text-[#402719]">Tunai di Dapur Katering</span>
                                    <span class="mt-0.5 block text-xs text-[#594533]">Bayar DP 50% langsung di lokasi dapur LauKita Bojonegoro sebelum produksi dimulai.</span>
                                </div>
                            </label>
                        </fieldset>
                        @error('payment_method')
                            <p class="mt-2 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror

                        <!-- Instruksi Pembayaran Dinamis -->
                        <div class="mt-5 rounded-xl border border-[#D9BFA7] bg-[#FFF7EC] p-4">
                            <div x-show="paymentMethod === 'transfer_bank'">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div>
                                        <h3 class="text-sm font-bold text-[#402719]">Instruksi Transfer Bank</h3>
                                        <p class="mt-1 break-words text-sm font-semibold text-[#8A5032]">{{ $bankAccounts }}</p>
                                    </div>
                                    <button type="button"
                                            @click="copyBankAccount(@js($bankAccounts))"
                                            class="inline-flex min-h-11 items-center gap-1.5 rounded-lg border border-[#8A5032] bg-white px-3 text-xs font-bold text-[#8A5032] hover:bg-[#FFFBF6]">
                                        <x-icon name="copy" class="h-3.5 w-3.5" />
                                        <span x-text="copiedAccount ? 'Tersalin' : 'Salin Rekening'">Salin Rekening</span>
                                    </button>
                                </div>
                                <ol class="mt-3 list-decimal space-y-1 pl-5 text-xs leading-relaxed text-[#594533]">
                                    <li>Transfer tepat sebesar nominal DP {{ $dpPercentage }}%: <strong class="text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</strong>.</li>
                                    <li>Simpan tangkapan layar atau foto struk transfer Anda.</li>
                                    <li>Unggah bukti transfer pada kolom di bawah ini, lalu tekan tombol Konfirmasi Pesanan.</li>
                                </ol>
                            </div>

                            <div x-show="paymentMethod === 'qris'" style="display: none;">
                                <h3 class="text-sm font-bold text-[#402719]">Instruksi Pembayaran QRIS</h3>
                                <p class="mt-1 text-sm font-semibold text-[#8A5032]">Merchant: {{ $qrisMerchantName }}</p>
                                @if(! empty($qrisImageUrl))
                                    <div class="mt-3 flex flex-col items-start gap-3 sm:flex-row sm:items-center">
                                        <div class="shrink-0 rounded-xl border border-[#EADCCB] bg-white p-2.5">
                                            <img src="{{ $qrisImageUrl }}"
                                                 alt="Kode QRIS resmi {{ $qrisMerchantName }}"
                                                 width="200"
                                                 height="200"
                                                 class="h-44 w-44 object-contain sm:h-48 sm:w-48">
                                        </div>
                                        <div class="space-y-1.5 text-xs leading-relaxed text-[#594533]">
                                            <p class="font-semibold text-[#402719]">Pindai kode QRIS di samping menggunakan aplikasi perbankan atau dompet digital Anda.</p>
                                            <p>Pastikan nominal transfer DP {{ $dpPercentage }}% sebesar <strong class="text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</strong>.</p>
                                            <a href="{{ $qrisImageUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-9 items-center font-bold text-[#8A5032] underline underline-offset-2">
                                                Buka gambar QRIS ukuran penuh
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <p class="mt-2 text-xs leading-relaxed text-[#594533]">
                                        Lakukan pembayaran DP sebesar <strong class="text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</strong> ke merchant QRIS resmi di atas. Anda dapat langsung mengunggah bukti transaksi QRIS di bawah ini atau menyusul dari halaman detail pesanan.
                                    </p>
                                @endif
                            </div>

                            <div x-show="paymentMethod === 'tunai'" style="display: none;">
                                <h3 class="text-sm font-bold text-[#402719]">Instruksi Pembayaran Tunai di Dapur</h3>
                                <p class="mt-1 text-sm font-semibold text-[#8A5032]">{{ $businessAddress }}</p>
                                <p class="mt-0.5 text-xs text-[#594533]">Jam Operasional: {{ $operatingHours }}</p>
                                <p class="mt-2 text-xs leading-relaxed text-[#594533]">
                                    Setelah konfirmasi, tunjukkan nomor pesanan Anda saat membayar DP {{ $dpPercentage }}% (<strong class="text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</strong>) di dapur LauKita agar pesanan segera dijadwalkan produksi.
                                </p>
                            </div>
                        </div>

                        <!-- Upload Bukti Transfer (untuk Transfer Manual / QRIS) -->
                        <div x-show="needsProofUpload()" class="mt-5 space-y-4">
                            <div>
                                <label for="sender_bank" class="field-label font-semibold text-[#402719]">Bank / Nama Pengirim (Opsional)</label>
                                <input type="text"
                                       id="sender_bank"
                                       name="sender_bank"
                                       value="{{ $senderBank }}"
                                       placeholder="Contoh: BCA a.n. nama pengirim"
                                       class="input-catering">
                                @error('sender_bank')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="proof_file" class="field-label font-semibold text-[#402719]">
                                    Unggah Bukti Pembayaran DP
                                    <span x-show="paymentMethod === 'transfer_bank'" class="font-bold text-[#991B1B]">(Wajib untuk transfer manual)</span>
                                    <span x-show="paymentMethod === 'qris'" style="display: none;" class="font-normal text-[#594533]">(Opsional saat checkout)</span>
                                </label>

                                <div class="rounded-xl border-2 border-dashed border-[#D9BFA7] bg-[#FFFBF6] p-5 text-center transition-colors hover:border-[#8A5032]">
                                    <x-icon name="upload" class="mx-auto h-7 w-7 text-[#8A5032]" />
                                    <p class="mt-2 text-sm font-bold text-[#402719]">Pilih file bukti transfer (JPG, PNG, atau PDF)</p>
                                    <p class="mt-0.5 text-xs text-[#594533]">Ukuran maksimal 2 MB</p>

                                    <input type="file"
                                           id="proof_file"
                                           name="proof_file"
                                           accept=".jpg,.jpeg,.png,.pdf"
                                           :required="paymentMethod === 'transfer_bank'"
                                           @change="onFileChange($event)"
                                           class="mt-3 block w-full text-xs text-[#402719] file:mr-3 file:min-h-11 file:rounded-lg file:border-0 file:bg-[#8A5032] file:px-4 file:py-2 file:text-xs file:font-bold file:text-white hover:file:bg-[#6A3D26]">

                                    <div x-show="fileName !== ''" style="display: none;" class="mt-3 flex flex-col items-center gap-2 border-t border-[#EADCCB] pt-3">
                                        <template x-if="previewUrl !== ''">
                                            <img :src="previewUrl" alt="Pratinjau bukti pembayaran" width="240" height="180" class="max-h-44 rounded-lg border border-[#EADCCB] object-contain">
                                        </template>
                                        <div class="flex items-center gap-2 text-xs font-semibold text-[#1B5E20]">
                                            <x-icon name="check-circle" class="h-4 w-4" />
                                            <span x-text="fileName"></span>
                                            <button type="button" @click="clearFile()" class="ml-1 font-bold text-[#991B1B] underline">Hapus</button>
                                        </div>
                                    </div>
                                </div>

                                @error('proof_file')
                                    <p class="mt-1.5 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="payment_notes" class="field-label font-semibold text-[#402719]">Catatan Tambahan (Opsional)</label>
                            <input type="text"
                                   id="payment_notes"
                                   name="payment_notes"
                                   value="{{ $paymentNotes }}"
                                   placeholder="Contoh: Sambal dipisah, atau catatan transfer"
                                   class="input-catering">
                        </div>

                        <!-- Status Verifikasi -->
                        <div class="mt-5 flex items-start gap-3 rounded-xl border border-[#93C5FD] bg-[#EFF6FF] p-4 text-xs text-[#1E3A8A]">
                            <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0" />
                            <div>
                                <p class="font-bold">Status Verifikasi Pembayaran</p>
                                <p class="mt-0.5 leading-relaxed" x-show="paymentMethod === 'transfer_bank'">
                                    Bukti transfer DP 50% akan tercatat dengan status <strong>DP Menunggu Verifikasi</strong> dan diperiksa oleh Admin Pesanan atau Owner sebelum pesanan masuk tahap produksi.
                                </p>
                                <p class="mt-0.5 leading-relaxed" x-show="paymentMethod === 'qris'" style="display: none;">
                                    Jika bukti QRIS diunggah sekarang, status menjadi <strong>DP Menunggu Verifikasi</strong>. Jika belum diunggah, status tetap <strong>Menunggu DP</strong> dan Anda dapat mengunggah bukti setelah pesanan dikonfirmasi.
                                </p>
                                <p class="mt-0.5 leading-relaxed" x-show="paymentMethod === 'tunai'" style="display: none;">
                                    Pesanan tercatat dengan status <strong>Menunggu DP</strong> hingga pembayaran tunai sebesar DP 50% diterima dan dicatat oleh Owner di dapur LauKita.
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Tombol Navigasi & Konfirmasi -->
                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('checkout.address') }}" class="btn-neutral justify-center">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span>Kembali ke Alamat Pengiriman</span>
                        </a>
                        <button type="submit"
                                :disabled="submitting"
                                class="btn-forest justify-center px-7 py-3 text-sm font-bold disabled:opacity-60">
                            <span x-show="!submitting">Konfirmasi Pesanan</span>
                            <span x-show="submitting" style="display: none;">Memproses Pesanan...</span>
                            <x-icon name="check-circle" class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Rincian Pembayaran Sticky -->
                <div class="lg:col-span-4">
                    <aside aria-label="Rincian biaya pembayaran" class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm lg:sticky lg:top-24">
                        <h2 class="border-b border-[#EADCCB] pb-3 text-base font-bold text-[#402719]">Rincian Pembayaran</h2>

                        <dl class="mt-4 space-y-2.5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-[#594533]">Total Jumlah Box</dt>
                                <dd class="font-semibold text-[#402719] tabular-nums">{{ $summary['total_boxes'] }} box</dd>
                            </div>
                            @if($summary['total_tumpeng'] > 0)
                                <div class="flex justify-between gap-3">
                                    <dt class="text-[#594533]">Total Tumpeng</dt>
                                    <dd class="font-semibold text-[#402719] tabular-nums">{{ $summary['total_tumpeng'] }} paket</dd>
                                </div>
                            @endif
                            <div class="flex justify-between gap-3">
                                <dt class="text-[#594533]">Total Harga Produk</dt>
                                <dd class="font-semibold text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['subtotal'], 0, ',', '.') }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-[#594533]">Ongkos Kirim</dt>
                                <dd class="font-semibold tabular-nums {{ $summary['shipping_fee'] <= 0 ? 'text-[#1B5E20]' : 'text-[#402719]' }}">
                                    {{ $summary['shipping_fee'] <= 0 ? 'Gratis' : 'Rp' . number_format((float) $summary['shipping_fee'], 0, ',', '.') }}
                                </dd>
                            </div>
                            <div class="flex justify-between gap-3 border-t border-[#EADCCB] pt-3 text-base">
                                <dt class="font-bold text-[#402719]">Total Pembayaran</dt>
                                <dd class="font-extrabold text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['total_amount'], 0, ',', '.') }}</dd>
                            </div>
                        </dl>

                        <div class="mt-4 rounded-xl border border-[#D35400] bg-[#FFF7EC] p-4">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-sm font-bold text-[#402719]">Wajib Bayar DP {{ $dpPercentage }}%</span>
                                <span class="text-lg font-extrabold text-[#8A5032] tabular-nums">Rp{{ number_format((float) $summary['dp_amount'], 0, ',', '.') }}</span>
                            </div>
                            <div class="mt-2 flex items-center justify-between gap-2 border-t border-[#EADCCB] pt-2 text-xs text-[#594533]">
                                <span>Sisa Pelunasan {{ 100 - $dpPercentage }}%</span>
                                <span class="font-bold text-[#402719] tabular-nums">Rp{{ number_format((float) $summary['remaining_amount'], 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <p class="mt-3 text-xs leading-relaxed text-[#594533]">
                            Seluruh nominal dan kapasitas produksi dihitung ulang secara otomatis oleh sistem saat Anda menekan Konfirmasi Pesanan.
                        </p>
                    </aside>
                </div>
            </div>
        </form>
    </div>
</x-customer-layout>
