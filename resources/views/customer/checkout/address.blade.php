@php
    $formattedScheduleDate = ! empty($wizard['delivery_date'])
        ? \Carbon\Carbon::parse($wizard['delivery_date'], 'Asia/Jakarta')->translatedFormat('l, d F Y')
        : '';
    $isFreeShipping = (float) ($summary['shipping_fee'] ?? 0) <= 0;
@endphp

<x-customer-layout title="Alamat Pengiriman">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8"
         x-data="{
            customerName: @js($defaults['customer_name']),
            customerWhatsapp: @js($defaults['customer_whatsapp']),
            customerEmail: @js($defaults['customer_email']),
            deliveryDistrict: @js($defaults['delivery_district']),
            deliveryAddress: @js($defaults['delivery_address']),
            locationNotes: @js($defaults['location_notes']),
            savedAddresses: {{ Js::from($savedAddresses) }},
            selectedSavedIndex: null,
            saveToAddressBook: {{ old('save_to_address_book') ? 'true' : 'false' }},

            applySavedAddress(index) {
                const addr = this.savedAddresses[index];
                if (!addr) return;
                this.selectedSavedIndex = index;
                this.customerName = addr.customer_name || this.customerName;
                this.customerWhatsapp = addr.customer_whatsapp || this.customerWhatsapp;
                this.customerEmail = addr.customer_email || this.customerEmail;
                this.deliveryDistrict = addr.delivery_district || 'Bojonegoro';
                this.deliveryAddress = addr.delivery_address || '';
                this.locationNotes = addr.location_notes || '';
            }
         }">

        <x-checkout-stepper :currentStep="$currentStep" :completedSteps="$completedSteps" />

        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-[#402719] sm:text-3xl">3. Alamat Pengiriman</h1>
            <p class="mt-1 text-sm text-[#594533]">Lengkapi data penerima dan alamat tujuan di wilayah Kabupaten Bojonegoro.</p>
        </div>

        <form method="POST" action="{{ route('checkout.address.store') }}">
            @csrf
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
                <div class="space-y-6 lg:col-span-8">
                    <!-- Ringkasan Tanggal & Jam Pengiriman -->
                    <section aria-labelledby="selected-schedule-heading" class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-[#EADCCB] bg-[#FFF7EC] px-4 py-4 sm:px-5">
                        <div class="flex items-start gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#8A5032] text-white">
                                <x-icon name="calendar" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 id="selected-schedule-heading" class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Jadwal Pengiriman Terpilih</h2>
                                <p class="mt-0.5 text-sm font-extrabold text-[#402719]">
                                    {{ $formattedScheduleDate }}, pukul {{ $wizard['delivery_time'] ?? '10:00' }} WIB
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('checkout.schedule') }}" class="btn-forest-outline px-3.5 py-2 text-xs">
                            Ubah Jadwal
                        </a>
                    </section>

                    <!-- Alamat Tersimpan (hanya muncul bila ada data nyata di database) -->
                    @if(! empty($savedAddresses))
                        <section aria-labelledby="saved-addresses-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h2 id="saved-addresses-heading" class="text-base font-bold text-[#402719]">Pilih Alamat Tersimpan</h2>
                                    <p class="mt-0.5 text-xs text-[#594533]">Klik salah satu alamat untuk mengisi formulir, atau ubah langsung di bawah.</p>
                                </div>
                                @auth
                                    @if(auth()->user()->isPelanggan())
                                        <a href="{{ route('customer.addresses.index') }}" class="inline-flex min-h-9 items-center rounded-lg px-2 text-xs font-bold text-[#8A5032] underline-offset-2 hover:underline">
                                            Kelola Buku Alamat
                                        </a>
                                    @endif
                                @endauth
                            </div>

                            <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                @foreach($savedAddresses as $idx => $addr)
                                    <button type="button"
                                            @click="applySavedAddress({{ $idx }})"
                                            :aria-pressed="(selectedSavedIndex === {{ $idx }}).toString()"
                                            class="flex flex-col items-start rounded-xl border p-3.5 text-left transition-colors"
                                            :class="selectedSavedIndex === {{ $idx }}
                                                ? 'border-[#D35400] bg-[#FFF7EC] ring-1 ring-[#D35400]'
                                                : 'border-[#EADCCB] bg-[#FFFBF6] hover:border-[#8A5032]'">
                                        <span class="flex w-full items-center justify-between gap-2">
                                            <span class="text-xs font-bold text-[#8A5032]">{{ $addr['label'] }}</span>
                                            @if(! empty($addr['is_default']))
                                                <span class="rounded-full bg-[#E8F5E9] px-2 py-0.5 text-[10px] font-bold text-[#1B5E20]">Utama</span>
                                            @endif
                                        </span>
                                        <span class="mt-1 text-sm font-bold text-[#402719]">{{ $addr['customer_name'] }}</span>
                                        <span class="text-xs text-[#594533] tabular-nums">{{ $addr['customer_whatsapp'] }}</span>
                                        <span class="mt-1 text-xs text-[#594533]">Kec. {{ $addr['delivery_district'] }}, Bojonegoro</span>
                                        <span class="mt-0.5 line-clamp-2 text-xs text-[#402719]">{{ $addr['delivery_address'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                        </section>
                    @endif

                    <!-- Formulir Data Penerima & Alamat -->
                    <section aria-labelledby="address-form-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                        <h2 id="address-form-heading" class="text-base font-bold text-[#402719]">Detail Penerima dan Lokasi</h2>

                        <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="customer_name" class="field-label font-semibold text-[#402719]">Nama Penerima / Instansi</label>
                                <input type="text"
                                       id="customer_name"
                                       name="customer_name"
                                       x-model="customerName"
                                       required
                                       autocomplete="name"
                                       placeholder="Masukkan nama penerima"
                                       class="input-catering">
                                @error('customer_name')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="customer_whatsapp" class="field-label font-semibold text-[#402719]">Nomor WhatsApp Aktif</label>
                                <input type="tel"
                                       id="customer_whatsapp"
                                       name="customer_whatsapp"
                                       x-model="customerWhatsapp"
                                       required
                                       autocomplete="tel"
                                       inputmode="tel"
                                       placeholder="08xxxxxxxxxx"
                                       class="input-catering tabular-nums">
                                @error('customer_whatsapp')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="delivery_district" class="field-label font-semibold text-[#402719]">Kecamatan (Kab. Bojonegoro)</label>
                                <select id="delivery_district"
                                        name="delivery_district"
                                        x-model="deliveryDistrict"
                                        required
                                        class="input-catering">
                                    @foreach($districts as $district)
                                        <option value="{{ $district }}">Kec. {{ $district }}</option>
                                    @endforeach
                                </select>
                                @error('delivery_district')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="customer_email" class="field-label font-semibold text-[#402719]">Email (Opsional)</label>
                                <input type="email"
                                       id="customer_email"
                                       name="customer_email"
                                       x-model="customerEmail"
                                       autocomplete="email"
                                       placeholder="email@contoh.com"
                                       class="input-catering">
                                @error('customer_email')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="delivery_address" class="field-label font-semibold text-[#402719]">Alamat Lengkap Pengiriman</label>
                                <textarea id="delivery_address"
                                          name="delivery_address"
                                          x-model="deliveryAddress"
                                          rows="3"
                                          required
                                          minlength="10"
                                          placeholder="Nama jalan, nomor rumah/gedung, RT/RW, desa/kelurahan"
                                          class="input-catering"></textarea>
                                @error('delivery_address')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="location_notes" class="field-label font-semibold text-[#402719]">Catatan Lokasi (Opsional)</label>
                                <textarea id="location_notes"
                                          name="location_notes"
                                          x-model="locationNotes"
                                          rows="2"
                                          placeholder="Patokan lokasi, gerbang masuk, atau nama kontak penerima di tempat"
                                          class="input-catering"></textarea>
                                @error('location_notes')
                                    <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            @auth
                                @if(auth()->user()->isPelanggan())
                                    <div class="sm:col-span-2 rounded-xl border border-[#EADCCB] bg-[#FFFBF6] p-3.5">
                                        <label class="inline-flex min-h-11 items-center gap-2.5 text-sm font-semibold text-[#402719]">
                                            <input type="checkbox"
                                                   name="save_to_address_book"
                                                   value="1"
                                                   x-model="saveToAddressBook"
                                                   class="h-4 w-4 rounded border-[#D9BFA7] text-[#8A5032] focus:ring-[#D35400]">
                                            <span>Simpan alamat ini ke Buku Alamat saya</span>
                                        </label>
                                        <div x-show="saveToAddressBook" style="display: none;" class="mt-2.5">
                                            <label for="address_label" class="field-label text-xs font-semibold text-[#402719]">Label Alamat (mis. Rumah, Kantor, Gedung Acara)</label>
                                            <input type="text"
                                                   id="address_label"
                                                   name="address_label"
                                                   value="{{ old('address_label', 'Alamat Pengiriman') }}"
                                                   placeholder="Contoh: Kantor Cabang Bojonegoro"
                                                   class="input-catering">
                                        </div>
                                    </div>
                                @endif
                            @endauth
                        </div>

                        <!-- Info Ongkos Kirim Bojonegoro -->
                        <div class="mt-5 flex items-start gap-3 rounded-xl border px-4 py-3.5 text-sm {{ $isFreeShipping ? 'border-[#A5D6A7] bg-[#E8F5E9] text-[#1B5E20]' : 'border-[#EADCCB] bg-[#FFF7EC] text-[#402719]' }}">
                            <x-icon name="truck" class="mt-0.5 h-5 w-5 shrink-0" />
                            <div>
                                <p class="font-bold">
                                    @if($isFreeShipping)
                                        Ongkos Kirim Gratis untuk Wilayah Bojonegoro
                                    @else
                                        Ongkos Kirim Bojonegoro: Rp{{ number_format($shippingFeeBase, 0, ',', '.') }}
                                    @endif
                                </p>
                                <p class="mt-0.5 text-xs leading-relaxed">
                                    Ketentuan pengantaran dalam Bojonegoro: pesanan di bawah {{ $freeShippingMin }} box dikenakan ongkir Rp{{ number_format($shippingFeeBase, 0, ',', '.') }}, pesanan minimal {{ $freeShippingMin }} box gratis ongkir.
                                </p>
                            </div>
                        </div>
                    </section>

                    <!-- Tombol Navigasi -->
                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('checkout.schedule') }}" class="btn-neutral justify-center">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span>Kembali ke Tanggal &amp; Waktu</span>
                        </a>
                        <button type="submit" class="btn-forest justify-center px-6 py-3 text-sm font-bold">
                            <span>Lanjut ke Pembayaran</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Keranjang -->
                <div class="lg:col-span-4">
                    <x-checkout-summary :summary="$summary" :wizard="$wizard" :showSchedule="true" />
                </div>
            </div>
        </form>
    </div>
</x-customer-layout>
