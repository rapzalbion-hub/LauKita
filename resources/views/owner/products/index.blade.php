<x-dashboard-layout title="Manajemen Produk & Harga" subtitle="Atur daftar paket katering, harga jual, minimum order, dan estimasi HPP.">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Daftar Produk -->
        <div class="lg:col-span-8 space-y-4">
            @foreach($products as $product)
                <div class="card-surface p-5" x-data="{ editing: false }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="h-20 w-24 shrink-0 overflow-hidden rounded-xl border border-slate-200">
                                <x-food-illustration :code="$product->code" :name="$product->name" :photoPath="$product->photo_path" class="h-20 w-24" />
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="rounded bg-forest-50 px-2 py-0.5 text-xs font-bold text-forest-800 border border-forest-200">
                                        {{ $product->code }} &bull; {{ $product->category?->name }}
                                    </span>
                                    <x-status-badge :status="$product->is_active ? 'tersedia' : 'dibatalkan'" :label="$product->is_active ? 'Aktif' : 'Nonaktif'" />
                                    @if(!$product->uses_rice)
                                        <span class="badge-amber">Tanpa Nasi</span>
                                    @endif
                                </div>
                                <h2 class="mt-1 text-lg font-extrabold text-slate-900">{{ $product->name }}</h2>
                                <p class="text-xs text-slate-600">
                                    Isi: {{ !empty($product->contents_list) ? implode(', ', $product->contents_list) : $product->description }}
                                </p>
                                <div class="mt-2 flex flex-wrap items-center gap-4 text-xs font-semibold text-slate-700 tabular-nums">
                                    <span>Harga Jual: <strong class="text-forest-800">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</strong> / {{ $product->unit }}</span>
                                    <span>HPP: <strong>Rp{{ number_format((float) $product->estimated_hpp, 0, ',', '.') }}</strong></span>
                                    <span>Laba/unit: <strong class="text-emerald-800">Rp{{ number_format((float) $product->estimated_profit, 0, ',', '.') }} ({{ $product->margin_percentage }}%)</strong></span>
                                    <span>Min. Order: <strong>{{ $product->min_order }} {{ $product->unit }}</strong></span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <a href="{{ route('owner.recipes.index', ['product_id' => $product->id]) }}" class="btn-forest-outline px-3 py-1.5 text-xs">
                                Atur Resep &amp; HPP
                            </a>
                            <button type="button" @click="editing = !editing" class="btn-neutral px-3 py-1.5 text-xs">
                                Edit Harga
                            </button>
                        </div>
                    </div>

                    <!-- Form Edit Produk -->
                    <form x-show="editing"
                          style="display: none;"
                          method="POST"
                          action="{{ route('owner.products.update', $product->id) }}"
                          enctype="multipart/form-data"
                          class="mt-4 border-t border-slate-200 pt-4 grid grid-cols-1 sm:grid-cols-3 gap-3">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="product_category_id" value="{{ $product->product_category_id }}">
                        <input type="hidden" name="code" value="{{ $product->code }}">

                        <div>
                            <label for="edit-name-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
                            <input type="text" id="edit-name-{{ $product->id }}" name="name" value="{{ $product->name }}" required class="input-catering">
                        </div>
                        <div>
                            <label for="edit-price-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input type="number" id="edit-price-{{ $product->id }}" name="price" value="{{ (int) $product->price }}" required class="input-catering font-bold tabular-nums">
                        </div>
                        <div>
                            <label for="edit-min-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Minimum Order ({{ $product->unit }})</label>
                            <input type="number" id="edit-min-{{ $product->id }}" name="min_order" value="{{ $product->min_order }}" required class="input-catering tabular-nums">
                            <input type="hidden" name="unit" value="{{ $product->unit }}">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit-contents-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Isi Menu (Pisahkan koma)</label>
                            <input type="text" id="edit-contents-{{ $product->id }}" name="contents_text" value="{{ implode(', ', $product->contents_list ?? []) }}" class="input-catering">
                        </div>
                        <div>
                            <label for="edit-cap-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Orang (Opsional)</label>
                            <input type="number" id="edit-cap-{{ $product->id }}" name="capacity_people" value="{{ $product->capacity_people }}" min="1" placeholder="Khusus tumpeng, mis. 10" class="input-catering tabular-nums">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="edit-photo-{{ $product->id }}" class="block text-xs font-bold text-slate-700 mb-1">Ganti Foto Produk (Opsional, JPG/PNG/WEBP maks. 2 MB)</label>
                            <input type="file" id="edit-photo-{{ $product->id }}" name="photo" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-slate-700 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-2 file:font-semibold file:text-slate-800 hover:file:bg-cream-200">
                        </div>
                        <div class="flex items-end justify-between gap-3">
                            <input type="hidden" name="is_active" value="0">
                            <label class="inline-flex min-h-11 items-center gap-2 text-xs font-bold text-slate-800">
                                <input type="checkbox" name="is_active" value="1" @checked($product->is_active) class="h-4 w-4 rounded border-slate-300 text-forest-700">
                                <span>Aktif</span>
                            </label>
                            <button type="submit" class="btn-forest text-xs py-2 px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>

        <!-- Form Tambah Produk Baru -->
        <div class="lg:col-span-4">
            <div class="card-surface p-6">
                <h2 class="text-base font-extrabold text-slate-900">Tambah Produk Baru</h2>
                <form method="POST" action="{{ route('owner.products.store') }}" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                    @csrf
                    <div>
                        <label for="new-cat" class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select id="new-cat" name="product_category_id" class="input-catering">
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-code" class="block text-xs font-bold text-slate-700 mb-1">Kode Produk</label>
                            <input type="text" id="new-code" name="code" placeholder="PKT-D" required class="input-catering">
                        </div>
                        <div>
                            <label for="new-unit" class="block text-xs font-bold text-slate-700 mb-1">Satuan</label>
                            <input type="text" id="new-unit" name="unit" value="box" required class="input-catering">
                        </div>
                    </div>
                    <div>
                        <label for="new-name" class="block text-xs font-bold text-slate-700 mb-1">Nama Produk</label>
                        <input type="text" id="new-name" name="name" placeholder="Paket Spesial D" required class="input-catering">
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="new-price" class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input type="number" id="new-price" name="price" value="28000" required class="input-catering tabular-nums">
                        </div>
                        <div>
                            <label for="new-min" class="block text-xs font-bold text-slate-700 mb-1">Minimum Order</label>
                            <input type="number" id="new-min" name="min_order" value="20" required class="input-catering tabular-nums">
                        </div>
                    </div>
                    <div>
                        <label for="new-contents" class="block text-xs font-bold text-slate-700 mb-1">Isi Paket (Pisahkan dengan koma)</label>
                        <input type="text" id="new-contents" name="contents_text" placeholder="Nasi, Ayam, Sayur, Kerupuk" class="input-catering">
                    </div>
                    <div>
                        <label for="new-desc" class="block text-xs font-bold text-slate-700 mb-1">Deskripsi</label>
                        <textarea id="new-desc" name="description" rows="2" placeholder="Deskripsi lengkap menu..." class="input-catering"></textarea>
                    </div>
                    <div>
                        <label for="new-cap" class="block text-xs font-bold text-slate-700 mb-1">Kapasitas Orang (Opsional, khusus tumpeng)</label>
                        <input type="number" id="new-cap" name="capacity_people" min="1" placeholder="Contoh: 10 atau 40" class="input-catering tabular-nums">
                    </div>
                    <div>
                        <label for="new-photo" class="block text-xs font-bold text-slate-700 mb-1">Foto Produk (Opsional, JPG/PNG/WEBP maks. 2 MB)</label>
                        <input type="file" id="new-photo" name="photo" accept=".jpg,.jpeg,.png,.webp" class="block w-full text-xs text-slate-700 file:mr-3 file:min-h-10 file:rounded-lg file:border-0 file:bg-cream-100 file:px-3 file:py-2 file:font-semibold file:text-slate-800 hover:file:bg-cream-200">
                    </div>
                    <div class="space-y-2 pt-1">
                        <input type="hidden" name="counts_toward_box_capacity" value="0">
                        <label class="flex min-h-9 items-center gap-2 text-xs font-bold text-slate-800">
                            <input type="checkbox" name="counts_toward_box_capacity" value="1" checked class="h-4 w-4 rounded border-slate-300 text-forest-700">
                            <span>Termasuk kuota kapasitas 300 box harian</span>
                        </label>
                        <input type="hidden" name="uses_rice" value="0">
                        <label class="flex min-h-9 items-center gap-2 text-xs font-bold text-slate-800">
                            <input type="checkbox" name="uses_rice" value="1" checked class="h-4 w-4 rounded border-slate-300 text-forest-700">
                            <span>Menggunakan komponen Nasi/Beras</span>
                        </label>
                    </div>
                    <button type="submit" class="btn-forest w-full">Simpan Produk Baru</button>
                </form>
            </div>
        </div>
    </div>
</x-dashboard-layout>
