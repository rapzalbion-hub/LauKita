<x-customer-layout title="Alamat Saya">
    <div class="mx-auto w-full max-w-4xl px-4 py-8 sm:px-6 sm:py-10"
         x-data="{ editingId: null }"
         @keydown.escape.window="editingId = null">

        <div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wide text-[#8A5032]">Akun Pelanggan</p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#402719] sm:text-3xl">Alamat Saya</h1>
                <p class="mt-1 text-sm text-[#594533]">Simpan, ubah, atau ganti alamat utama pengiriman Anda agar lebih cepat saat checkout.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('customer.profile.edit') }}" class="btn-neutral text-xs">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    <span>Kembali ke Profil</span>
                </a>
                <a href="#tambah-alamat" class="btn-forest text-xs">
                    <x-icon name="plus" class="h-4 w-4" />
                    <span>Tambah Alamat</span>
                </a>
            </div>
        </div>

        <!-- Daftar Alamat Tersimpan -->
        <section aria-labelledby="saved-book-heading" class="space-y-4">
            <div class="flex items-center justify-between gap-2">
                <h2 id="saved-book-heading" class="text-base font-bold text-[#402719]">
                    Daftar Alamat Tersimpan (<span class="tabular-nums">{{ $addresses->count() }}</span>)
                </h2>
            </div>

            @forelse($addresses as $addr)
                <article class="rounded-2xl border bg-white p-5 shadow-sm transition-colors {{ $addr->is_default ? 'border-[#D35400] ring-1 ring-[#D35400]/25' : 'border-[#EADCCB]' }}">
                    <div x-show="editingId !== {{ $addr->id }}">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1 space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-sm font-extrabold text-[#402719]">
                                        <x-icon name="map-pin" class="h-4 w-4 text-[#8A5032]" />
                                        {{ $addr->label }}
                                    </span>
                                    @if($addr->is_default)
                                        <span class="rounded-full border border-[#A5D6A7] bg-[#E8F5E9] px-2.5 py-0.5 text-xs font-bold text-[#1B5E20]">
                                            Alamat Utama
                                        </span>
                                    @endif
                                </div>

                                <p class="text-sm font-bold text-[#402719]">
                                    {{ $addr->recipient_name }}
                                    <span class="font-medium text-[#594533] tabular-nums">({{ $addr->phone }})</span>
                                </p>
                                <p class="text-xs font-semibold text-[#8A5032]">Kec. {{ $addr->area_name }}, Kab. Bojonegoro</p>
                                <p class="break-words text-sm text-[#402719]">{{ $addr->address }}</p>
                                @if($addr->notes)
                                    <p class="text-xs text-[#594533]">Catatan lokasi: {{ $addr->notes }}</p>
                                @endif
                            </div>

                            <div class="flex flex-wrap items-center gap-2 sm:shrink-0 sm:justify-end">
                                @if(! $addr->is_default)
                                    <form method="POST" action="{{ route('customer.addresses.default', $addr) }}">
                                        @csrf
                                        <button type="submit" class="btn-forest-outline px-3 py-2 text-xs">
                                            Jadikan Utama
                                        </button>
                                    </form>
                                @endif

                                <button type="button"
                                        @click="editingId = {{ $addr->id }}"
                                        class="btn-neutral px-3.5 py-2 text-xs">
                                    Ubah Alamat
                                </button>

                                <form method="POST"
                                      action="{{ route('customer.addresses.destroy', $addr) }}"
                                      onsubmit="return confirm('Hapus alamat ini dari Buku Alamat Anda?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger px-3 py-2 text-xs">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Form Edit Inline -->
                    <form x-show="editingId === {{ $addr->id }}"
                          style="display: none;"
                          method="POST"
                          action="{{ route('customer.addresses.update', $addr) }}"
                          class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="flex items-center justify-between border-b border-[#EADCCB] pb-3">
                            <h3 class="text-sm font-extrabold text-[#402719]">Ubah Alamat: {{ $addr->label }}</h3>
                            <button type="button" @click="editingId = null" class="inline-flex min-h-9 items-center rounded-lg px-2.5 text-xs font-semibold text-[#594533] hover:bg-[#FFF7EC]">
                                Batal
                            </button>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label for="edit_label_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Label Alamat</label>
                                <input type="text" id="edit_label_{{ $addr->id }}" name="label" value="{{ $addr->label }}" required class="input-catering">
                            </div>
                            <div>
                                <label for="edit_district_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Kecamatan (Kab. Bojonegoro)</label>
                                <select id="edit_district_{{ $addr->id }}" name="district" required class="input-catering">
                                    @foreach($districts as $district)
                                        <option value="{{ $district }}" @selected($addr->area_name === $district)>Kec. {{ $district }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label for="edit_recipient_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Nama Penerima</label>
                                <input type="text" id="edit_recipient_{{ $addr->id }}" name="recipient_name" value="{{ $addr->recipient_name }}" required class="input-catering">
                            </div>
                            <div>
                                <label for="edit_whatsapp_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Nomor WhatsApp</label>
                                <input type="tel" id="edit_whatsapp_{{ $addr->id }}" name="whatsapp" value="{{ $addr->phone }}" required class="input-catering tabular-nums">
                            </div>
                            <div class="sm:col-span-2">
                                <label for="edit_address_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Alamat Lengkap</label>
                                <textarea id="edit_address_{{ $addr->id }}" name="full_address" rows="2" required minlength="10" class="input-catering">{{ $addr->address }}</textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label for="edit_notes_{{ $addr->id }}" class="field-label font-semibold text-[#402719]">Catatan Lokasi (Opsional)</label>
                                <input type="text" id="edit_notes_{{ $addr->id }}" name="location_notes" value="{{ $addr->notes }}" placeholder="Patokan lokasi, gerbang, atau penerima di tempat" class="input-catering">
                            </div>
                        </div>

                        <label class="inline-flex min-h-11 items-center gap-2.5 text-sm font-medium text-[#402719]">
                            <input type="checkbox" name="is_default" value="1" @checked($addr->is_default) class="h-4 w-4 rounded border-[#D9BFA7] text-[#8A5032] focus:ring-[#D35400]">
                            <span>Jadikan sebagai alamat utama</span>
                        </label>

                        <div class="flex flex-wrap items-center gap-2 pt-1">
                            <button type="submit" class="btn-forest px-5 text-xs font-bold">Simpan Perubahan</button>
                            <button type="button" @click="editingId = null" class="btn-neutral px-4 text-xs">Batal</button>
                        </div>
                    </form>
                </article>
            @empty
                <div class="rounded-2xl border border-dashed border-[#D9BFA7] bg-white p-8 text-center">
                    <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#FFF7EC] text-[#8A5032]">
                        <x-icon name="map-pin" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-3 text-base font-bold text-[#402719]">Belum Ada Alamat Tersimpan</h3>
                    <p class="mt-1 text-sm text-[#594533]">Tambahkan alamat pengiriman pertama Anda di bawah ini agar otomatis terisi saat checkout.</p>
                </div>
            @endforelse
        </section>

        <!-- Form Tambah Alamat Baru -->
        <section id="tambah-alamat" aria-labelledby="add-address-heading" class="mt-8 scroll-mt-24 rounded-2xl border border-[#EADCCB] bg-white p-5 shadow-sm sm:p-7">
            <h2 id="add-address-heading" class="text-lg font-extrabold text-[#402719]">Tambah Alamat Baru</h2>
            <p class="mt-1 text-sm text-[#594533]">Anda bisa menyimpan lebih dari satu alamat (misalnya Rumah, Kantor, atau lokasi acara) dan mengubahnya kapan saja.</p>

            <form method="POST" action="{{ route('customer.addresses.store') }}" class="mt-5 space-y-4">
                @csrf

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="new_label" class="field-label font-semibold text-[#402719]">Label Alamat</label>
                        <input type="text"
                               id="new_label"
                               name="label"
                               value="{{ old('label') }}"
                               required
                               placeholder="Contoh: Rumah, Kantor, Gedung Acara"
                               class="input-catering">
                        @error('label')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_district" class="field-label font-semibold text-[#402719]">Kecamatan (Kab. Bojonegoro)</label>
                        <select id="new_district" name="district" required class="input-catering">
                            @foreach($districts as $district)
                                <option value="{{ $district }}" @selected(old('district', 'Bojonegoro') === $district)>Kec. {{ $district }}</option>
                            @endforeach
                        </select>
                        @error('district')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_recipient_name" class="field-label font-semibold text-[#402719]">Nama Penerima</label>
                        <input type="text"
                               id="new_recipient_name"
                               name="recipient_name"
                               value="{{ old('recipient_name', $user->name) }}"
                               required
                               placeholder="Masukkan nama penerima"
                               class="input-catering">
                        @error('recipient_name')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_whatsapp" class="field-label font-semibold text-[#402719]">Nomor WhatsApp Aktif</label>
                        <input type="tel"
                               id="new_whatsapp"
                               name="whatsapp"
                               value="{{ old('whatsapp', $user->phone) }}"
                               required
                               placeholder="08xxxxxxxxxx"
                               class="input-catering tabular-nums">
                        @error('whatsapp')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="new_full_address" class="field-label font-semibold text-[#402719]">Alamat Lengkap Pengiriman</label>
                        <textarea id="new_full_address"
                                  name="full_address"
                                  rows="3"
                                  required
                                  minlength="10"
                                  placeholder="Nama jalan, nomor rumah/gedung, RT/RW, desa/kelurahan"
                                  class="input-catering">{{ old('full_address') }}</textarea>
                        @error('full_address')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="new_location_notes" class="field-label font-semibold text-[#402719]">Catatan Lokasi (Opsional)</label>
                        <input type="text"
                               id="new_location_notes"
                               name="location_notes"
                               value="{{ old('location_notes') }}"
                               placeholder="Patokan lokasi, gerbang masuk, atau kontak penerima di lokasi"
                               class="input-catering">
                        @error('location_notes')
                            <p class="mt-1 text-xs font-semibold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <label class="inline-flex min-h-11 items-center gap-2.5 text-sm font-medium text-[#402719]">
                    <input type="checkbox"
                           name="is_default"
                           value="1"
                           @checked(old('is_default', $addresses->isEmpty()))
                           class="h-4 w-4 rounded border-[#D9BFA7] text-[#8A5032] focus:ring-[#D35400]">
                    <span>Jadikan sebagai alamat utama pengiriman</span>
                </label>

                <div class="pt-1">
                    <button type="submit" class="btn-forest px-6 py-3 text-sm font-bold">
                        <x-icon name="plus" class="h-4 w-4" />
                        <span>Simpan Alamat Baru</span>
                    </button>
                </div>
            </form>
        </section>
    </div>
</x-customer-layout>
