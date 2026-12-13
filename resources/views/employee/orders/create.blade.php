<x-dashboard-layout title="Input Pesanan Manual" role="karyawan" subtitle="Catat pesanan yang masuk via WhatsApp atau telepon dengan validasi aturan bisnis otomatis.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('employee.admin.orders.index') }}" class="btn-neutral min-h-11 px-3.5 text-xs">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Pesanan &amp; Pembayaran</span>
            </a>
            <a href="{{ route('employee.admin.capacity.index') }}" class="btn-forest-outline min-h-11 px-3.5 text-xs">
                <x-icon name="calendar" class="h-4 w-4" />
                <span>Cek Kapasitas</span>
            </a>
        </div>
    </x-slot:headerActions>

    @php
        $productPayload = $products->map(fn ($p) => [
            'id' => $p->id,
            'name' => $p->name,
            'price' => (float) $p->price,
            'unit' => $p->unit,
            'counts_box' => (bool) $p->counts_toward_box_capacity,
            'qty' => (int) old("items.{$p->id}.quantity", 0),
        ])->values();
    @endphp

    <form method="POST"
          action="{{ route('employee.admin.orders.store') }}"
          enctype="multipart/form-data"
          x-data="{
              products: @js($productPayload),
              get totalBoxes() {
                  return this.products.reduce((s, p) => s + (p.counts_box ? (parseInt(p.qty) || 0) : 0), 0);
              },
              get subtotal() {
                  return this.products.reduce((s, p) => s + ((parseInt(p.qty) || 0) * p.price), 0);
              },
              get shippingFee() {
                  if (this.subtotal <= 0) return 0;
                  return this.totalBoxes > 0 && this.totalBoxes < 50 ? 20000 : (this.totalBoxes === 0 ? 20000 : 0);
              },
              get grandTotal() {
                  return this.subtotal + this.shippingFee;
              },
              get dpAmount() {
                  return Math.round(this.grandTotal * 0.5);
              },
              fmt(n) {
                  return 'Rp' + Math.round(n).toLocaleString('id-ID');
              }
          }"
          class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        @csrf

        <div class="space-y-6 lg:col-span-7">
            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm space-y-4">
                <div>
                    <h2 class="text-base font-extrabold text-[#402719]">1. Pilih Menu &amp; Jumlah</h2>
                    <p class="text-xs text-[#70472F]">Minimal total 20 box untuk Paket A, B, atau C. Tumpeng minimal 1 paket.</p>
                </div>

                @error('items')
                    <div class="rounded-xl border border-red-300 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-900" role="alert">{{ $message }}</div>
                @enderror

                <div class="divide-y divide-[#F0E5D9]">
                    @foreach($products as $idx => $product)
                        <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">
                            <div class="min-w-0">
                                <p class="font-bold text-[#402719]">{{ $product->name }}</p>
                                <p class="text-xs text-[#70472F] tabular-nums">
                                    Rp{{ number_format((float) $product->price, 0, ',', '.') }} / {{ $product->unit }}
                                    @if($product->counts_toward_box_capacity)
                                        &middot; Dihitung kuota box
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <input type="hidden" name="items[{{ $product->id }}][product_id]" value="{{ $product->id }}">
                                <label for="manual-qty-{{ $product->id }}" class="sr-only">Jumlah {{ $product->name }}</label>
                                <input id="manual-qty-{{ $product->id }}"
                                       type="number"
                                       min="0"
                                       max="300"
                                       name="items[{{ $product->id }}][quantity]"
                                       x-model.number="products[{{ $idx }}].qty"
                                       class="input-catering min-h-11 w-28 text-center font-bold tabular-nums">
                                <span class="w-12 text-xs font-semibold text-[#70472F]">{{ $product->unit }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm space-y-4">
                <h2 class="text-base font-extrabold text-[#402719]">2. Data Pelanggan &amp; Jadwal Kirim</h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label for="m-name" class="mb-1.5 block text-xs font-bold text-[#402719]">Nama Pelanggan *</label>
                        <input id="m-name" type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Nama penerima / instansi" class="input-catering min-h-11 w-full">
                    </div>
                    <div>
                        <label for="m-wa" class="mb-1.5 block text-xs font-bold text-[#402719]">Nomor WhatsApp *</label>
                        <input id="m-wa" type="text" name="customer_whatsapp" value="{{ old('customer_whatsapp') }}" required placeholder="0812xxxxxxxx" class="input-catering min-h-11 w-full tabular-nums">
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div>
                        <label for="m-date" class="mb-1.5 block text-xs font-bold text-[#402719]">Tanggal Pengiriman *</label>
                        <input id="m-date" type="date" name="delivery_date" value="{{ old('delivery_date', $defaultDate) }}" required class="input-catering min-h-11 w-full tabular-nums">
                    </div>
                    <div>
                        <label for="m-time" class="mb-1.5 block text-xs font-bold text-[#402719]">Jam Kirim (WIB) *</label>
                        <select id="m-time" name="delivery_time" required class="input-catering min-h-11 w-full">
                            @foreach($timeSlotGroups as $groupLabel => $slots)
                                <optgroup label="{{ $groupLabel }}">
                                    @foreach($slots as $slot)
                                        <option value="{{ $slot }}" @selected(old('delivery_time', '10:00') === $slot)>{{ $slot }} WIB</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="m-district" class="mb-1.5 block text-xs font-bold text-[#402719]">Kecamatan *</label>
                        <select id="m-district" name="district" required class="input-catering min-h-11 w-full">
                            @foreach($districts as $dist)
                                <option value="{{ $dist }}" @selected(old('district', 'Bojonegoro') === $dist)>Kec. {{ $dist }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="m-address" class="mb-1.5 block text-xs font-bold text-[#402719]">Alamat Lengkap Pengiriman *</label>
                    <textarea id="m-address" name="delivery_address" rows="2" required placeholder="Jalan, nomor rumah/gedung, RT/RW, desa/kelurahan" class="input-catering w-full">{{ old('delivery_address') }}</textarea>
                </div>

                <div>
                    <label for="m-notes" class="mb-1.5 block text-xs font-bold text-[#402719]">Catatan Lokasi / Pesanan (Opsional)</label>
                    <input id="m-notes" type="text" name="notes" value="{{ old('notes') }}" placeholder="Contoh: Masuk gang masjid pagar hijau, tanpa sambal" class="input-catering min-h-11 w-full">
                </div>
            </section>
        </div>

        <div class="space-y-6 lg:col-span-5">
            <section class="rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm space-y-4">
                <h2 class="text-base font-extrabold text-[#402719]">3. Ringkasan &amp; Pembayaran Awal</h2>

                <dl class="space-y-2 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] p-4 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-[#70472F]">Total Kuota Box</dt>
                        <dd class="font-bold tabular-nums text-[#402719]"><span x-text="totalBoxes">0</span> box</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#70472F]">Subtotal Menu</dt>
                        <dd class="font-bold tabular-nums text-[#402719]" x-text="fmt(subtotal)">Rp0</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-[#70472F]">Estimasi Ongkir</dt>
                        <dd class="font-bold tabular-nums text-[#402719]" x-text="shippingFee === 0 && subtotal > 0 ? 'Gratis' : fmt(shippingFee)">Rp0</dd>
                    </div>
                    <div class="flex justify-between border-t border-[#EADCCB] pt-2 text-base">
                        <dt class="font-extrabold text-[#402719]">Total Pesanan</dt>
                        <dd class="font-extrabold tabular-nums text-[#402719]" x-text="fmt(grandTotal)">Rp0</dd>
                    </div>
                    <div class="flex justify-between text-xs font-bold text-[#8A5032]">
                        <dt>DP 50%</dt>
                        <dd class="tabular-nums" x-text="fmt(dpAmount)">Rp0</dd>
                    </div>
                </dl>

                <label class="flex min-h-11 items-center gap-2.5 rounded-xl border border-[#EADCCB] bg-[#FFFCF7] px-3.5 py-2.5 text-xs font-semibold text-[#402719]">
                    <input type="checkbox" name="auto_confirm" value="1" @checked(old('auto_confirm', true)) class="h-4 w-4 rounded border-slate-300 text-[#8A5032]">
                    <span>Langsung konfirmasi pesanan setelah disimpan</span>
                </label>

                <div class="space-y-3 border-t border-[#F0E5D9] pt-3">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#8A5032]">Catat Pembayaran Awal (Opsional)</p>
                    <p class="text-xs text-[#70472F]">Isi jika pelanggan sudah menyerahkan DP tunai atau mengirim bukti transfer saat memesan via WA.</p>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="m-pay-type" class="mb-1 block text-xs font-bold text-[#402719]">Jenis</label>
                            <select id="m-pay-type" name="initial_payment_type" class="input-catering min-h-11 text-xs">
                                <option value="dp">DP</option>
                                <option value="pelunasan">Lunas Langsung</option>
                                <option value="tambahan">Tambahan</option>
                            </select>
                        </div>
                        <div>
                            <label for="m-pay-method" class="mb-1 block text-xs font-bold text-[#402719]">Metode</label>
                            <select id="m-pay-method" name="initial_payment_method" class="input-catering min-h-11 text-xs">
                                @foreach($paymentMethods as $pmKey => $pmLabel)
                                    <option value="{{ $pmKey }}">{{ $pmLabel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="m-pay-amount" class="mb-1 block text-xs font-bold text-[#402719]">Nominal Diterima (Rp, kosongkan jika belum bayar)</label>
                        <input id="m-pay-amount" type="number" min="0" name="initial_payment_amount" value="{{ old('initial_payment_amount') }}" placeholder="Contoh: 450000" class="input-catering min-h-11 w-full font-bold tabular-nums">
                    </div>

                    <div>
                        <label for="m-pay-proof" class="mb-1 block text-xs font-bold text-[#402719]">Bukti Transfer (Opsional)</label>
                        <input id="m-pay-proof" type="file" name="initial_proof_file" accept=".jpg,.jpeg,.png,.pdf" class="block w-full rounded-xl border border-[#EADCCB] bg-white p-2 text-xs text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-[#FFF0E3] file:px-3 file:py-1.5 file:text-xs file:font-bold file:text-[#402719]">
                    </div>
                </div>

                <button type="submit" class="btn-forest min-h-11 w-full justify-center">Simpan Pesanan Manual</button>
            </section>
        </div>
    </form>
</x-dashboard-layout>
