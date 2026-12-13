@php
    $initialQuantities = [];
    $oldItems = old('items');
    if (is_array($oldItems)) {
        foreach ($allProducts as $prod) {
            $initialQuantities[$prod->id] = 0;
        }
        foreach ($oldItems as $row) {
            if (!empty($row['product_id'])) {
                $initialQuantities[(int) $row['product_id']] = (int) ($row['quantity'] ?? 0);
            }
        }
    } else {
        foreach ($allProducts as $prod) {
            $inCartQty = $cart[(string) $prod->id]['quantity'] ?? 0;
            $initialQuantities[$prod->id] = (int) $inCartQty;
        }
        if (array_sum($initialQuantities) === 0 && $allProducts->isNotEmpty()) {
            $firstA = $allProducts->firstWhere('code', 'PKT-A') ?? $allProducts->first();
            $firstB = $allProducts->firstWhere('code', 'PKT-B');
            if ($firstA) {
                $initialQuantities[$firstA->id] = 50;
            }
            if ($firstB) {
                $initialQuantities[$firstB->id] = 20;
            }
        }
    }

    $productsJs = $allProducts->map(fn($p) => [
        'id' => $p->id,
        'code' => $p->code,
        'name' => $p->name,
        'price' => (float) $p->price,
        'min_order' => (int) $p->min_order,
        'unit' => $p->unit,
        'counts_box' => (bool) $p->counts_toward_box_capacity,
    ])->values();

    $leadTimeThreshold = 101;
    $maxDailyBoxes = (int) \App\Models\Setting::getValue('max_daily_box_capacity', 300);
    $smallOrderLeadDays = 3;
    $largeOrderLeadDays = 7;
@endphp

<x-customer-layout title="Form Pemesanan (Checkout)">
    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6"
         x-data="{
            products: {{ Js::from($productsJs) }},
            quantities: {{ Js::from($initialQuantities) }},
            deliveryDate: @js(old('delivery_date', $selectedDate)),
            deliveryTime: @js(old('delivery_time', '10:00')),
            todayDate: @js(\Carbon\Carbon::now('Asia/Jakarta')->toDateString()),
            customerName: @js(old('customer_name', auth()->user()?->name ?? '')),
            customerWhatsapp: @js(old('customer_whatsapp', auth()->user()?->phone ?? '')),
            deliveryArea: @js(old('delivery_area_name', $deliveryAreas->first()?->name ?? 'Bojonegoro')),
            deliveryAddress: @js(old('delivery_address', '')),
            remainingBoxes: {{ (int) $capacityInfo['remaining_boxes'] }},
            maxBoxes: {{ (int) $capacityInfo['max_boxes'] }},
            minTotalBoxes: {{ (int) \App\Models\Setting::getValue('min_box_order', 20) }},
            loadingCapacity: false,
            shippingFeeBase: {{ (float) \App\Models\Setting::getValue('default_shipping_fee', 20000) }},
            freeShippingMin: {{ (int) \App\Models\Setting::getValue('free_shipping_min_boxes', 50) }},
            dpPercentage: {{ (float) \App\Models\Setting::getValue('dp_percentage', 50) }},

            adjustQty(id, delta) {
                let current = parseInt(this.quantities[id] || 0);
                this.quantities[id] = Math.max(0, current + delta);
            },
            totalBoxes() {
                return this.products.reduce((sum, p) => {
                    return sum + (p.counts_box ? parseInt(this.quantities[p.id] || 0) : 0);
                }, 0);
            },
            hasAnyProduct() {
                return this.products.some(p => parseInt(this.quantities[p.id] || 0) > 0);
            },
            isBoxMinimumValid() {
                const boxes = this.totalBoxes();
                return boxes === 0 || boxes >= this.minTotalBoxes;
            },
            invalidNonBoxProducts() {
                return this.products.filter(p => {
                    if (p.counts_box) return false;
                    const q = parseInt(this.quantities[p.id] || 0);
                    return q > 0 && q < p.min_order;
                });
            },
            subtotal() {
                return this.products.reduce((sum, p) => {
                    return sum + (parseInt(this.quantities[p.id] || 0) * p.price);
                }, 0);
            },
            shippingFee() {
                let boxes = this.totalBoxes();
                if (!this.hasAnyProduct()) return 0;
                return boxes >= this.freeShippingMin ? 0 : this.shippingFeeBase;
            },
            totalAmount() {
                return this.subtotal() + this.shippingFee();
            },
            dpAmount() {
                return Math.round((this.dpPercentage / 100) * this.totalAmount());
            },
            remainingPayment() {
                return this.totalAmount() - this.dpAmount();
            },
            requiredLeadDays() {
                return this.totalBoxes() >= 101 ? 7 : 3;
            },
            leadDaysDiff() {
                if (!this.deliveryDate || !this.todayDate) return -1;
                const d1 = new Date(this.todayDate + 'T00:00:00');
                const d2 = new Date(this.deliveryDate + 'T00:00:00');
                return Math.round((d2 - d1) / 86400000);
            },
            isLeadTimeValid() {
                return this.leadDaysDiff() >= this.requiredLeadDays();
            },
            isCapacityValid() {
                return this.totalBoxes() <= this.remainingBoxes;
            },
            isStep1Valid() {
                return this.hasAnyProduct() && this.isBoxMinimumValid() && this.invalidNonBoxProducts().length === 0;
            },
            isStep2Valid() {
                return Boolean(this.deliveryDate) && Boolean(this.deliveryTime) && this.isLeadTimeValid() && this.isCapacityValid();
            },
            isStep3Valid() {
                const digits = (this.customerWhatsapp || '').replace(/[^0-9]/g, '');
                return (this.customerName || '').trim().length >= 2
                    && digits.length >= 9
                    && (this.deliveryArea || '').trim().length > 0
                    && (this.deliveryAddress || '').trim().length >= 5;
            },
            isStep4Valid() {
                return this.isStep1Valid() && this.isStep2Valid() && this.isStep3Valid();
            },
            currentActiveStep() {
                if (!this.isStep1Valid()) return 1;
                if (!this.isStep2Valid()) return 2;
                if (!this.isStep3Valid()) return 3;
                return 4;
            },
            missingStepsText() {
                const missing = [];
                if (!this.isStep1Valid()) missing.push('Pilih Menu');
                if (!this.isStep2Valid()) missing.push('Tanggal & Kapasitas');
                if (!this.isStep3Valid()) missing.push('Data Pelanggan & Alamat');
                return missing.join(', ');
            },
            scrollToSection(id) {
                const el = document.getElementById(id);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            },
            async fetchCapacity() {
                if (!this.deliveryDate) return;
                this.loadingCapacity = true;
                try {
                    const res = await fetch(`{{ route('checkout.capacity') }}?date=${encodeURIComponent(this.deliveryDate)}`);
                    if (res.ok) {
                        const data = await res.json();
                        this.remainingBoxes = data.remaining_boxes;
                        this.maxBoxes = data.max_boxes;
                    }
                } catch (e) {}
                this.loadingCapacity = false;
            },
            formatRupiah(val) {
                return 'Rp' + Number(val || 0).toLocaleString('id-ID');
            }
         }">

        <!-- Stepper Progres Otomatis (Otomatis Hijau & Centang jika langkah sudah valid; klik untuk scroll ke bagian terkait) -->
        <div class="card-surface p-5 sm:p-7">
            <div class="sticky top-[calc(4.5rem+env(safe-area-inset-top))] z-20 -mx-5 -mt-5 mb-6 rounded-t-xl border-b border-slate-200 bg-white px-3 py-3 sm:-mx-7 sm:-mt-7 sm:px-7 sm:py-4">
                <div class="flex items-start justify-between gap-1 sm:items-center sm:gap-0" role="list" aria-label="Progres pengisian pesanan">
                    <!-- Step 1 -->
                    <button type="button"
                            @click="scrollToSection('step-1-heading')"
                            class="flex min-h-11 min-w-0 flex-1 flex-col items-center justify-center gap-1 px-0.5 text-center text-[10px] font-bold leading-tight sm:flex-row sm:gap-2 sm:px-1.5 sm:text-sm sm:text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold transition-colors"
                              :class="isStep1Valid() ? 'bg-forest-700 text-white' : (currentActiveStep() === 1 ? 'border-2 border-forest-700 bg-forest-50 text-forest-900' : 'bg-slate-200 text-slate-700')">
                            <span x-show="isStep1Valid()"><x-icon name="check-circle" class="h-4 w-4" /></span>
                            <span x-show="!isStep1Valid()">1</span>
                        </span>
                        <span class="max-w-full break-words" :class="isStep1Valid() || currentActiveStep() === 1 ? 'text-forest-900 font-extrabold' : 'text-slate-600'">Pilih Menu</span>
                    </button>
                    <div class="hidden sm:block h-0.5 flex-1 mx-2 transition-colors" :class="isStep1Valid() ? 'bg-forest-600' : 'bg-slate-200'"></div>

                    <!-- Step 2 -->
                    <button type="button"
                            @click="scrollToSection('step-2-heading')"
                            class="flex min-h-11 min-w-0 flex-1 flex-col items-center justify-center gap-1 px-0.5 text-center text-[10px] font-bold leading-tight sm:flex-row sm:gap-2 sm:px-1.5 sm:text-sm sm:text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold transition-colors"
                              :class="isStep2Valid() ? 'bg-forest-700 text-white' : (currentActiveStep() === 2 ? 'border-2 border-forest-700 bg-forest-50 text-forest-900' : 'bg-slate-200 text-slate-700')">
                            <span x-show="isStep2Valid()"><x-icon name="check-circle" class="h-4 w-4" /></span>
                            <span x-show="!isStep2Valid()">2</span>
                        </span>
                        <span class="max-w-full break-words" :class="isStep2Valid() || currentActiveStep() === 2 ? 'text-forest-900 font-extrabold' : 'text-slate-600'">Tanggal</span>
                    </button>
                    <div class="hidden sm:block h-0.5 flex-1 mx-2 transition-colors" :class="isStep1Valid() && isStep2Valid() ? 'bg-forest-600' : 'bg-slate-200'"></div>

                    <!-- Step 3 -->
                    <button type="button"
                            @click="scrollToSection('step-3-heading')"
                            class="flex min-h-11 min-w-0 flex-1 flex-col items-center justify-center gap-1 px-0.5 text-center text-[10px] font-bold leading-tight sm:flex-row sm:gap-2 sm:px-1.5 sm:text-sm sm:text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold transition-colors"
                              :class="isStep3Valid() ? 'bg-forest-700 text-white' : (currentActiveStep() === 3 ? 'border-2 border-forest-700 bg-forest-50 text-forest-900' : 'bg-slate-200 text-slate-700')">
                            <span x-show="isStep3Valid()"><x-icon name="check-circle" class="h-4 w-4" /></span>
                            <span x-show="!isStep3Valid()">3</span>
                        </span>
                        <span class="max-w-full break-words" :class="isStep3Valid() || currentActiveStep() === 3 ? 'text-forest-900 font-extrabold' : 'text-slate-600'">Data Pelanggan</span>
                    </button>
                    <div class="hidden sm:block h-0.5 flex-1 mx-2 transition-colors" :class="isStep4Valid() ? 'bg-forest-600' : 'bg-slate-200'"></div>

                    <!-- Step 4 -->
                    <button type="button"
                            @click="scrollToSection('step-4-heading')"
                            class="flex min-h-11 min-w-0 flex-1 flex-col items-center justify-center gap-1 px-0.5 text-center text-[10px] font-bold leading-tight sm:flex-row sm:gap-2 sm:px-1.5 sm:text-sm sm:text-left focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-xs font-extrabold transition-colors"
                              :class="isStep4Valid() ? 'bg-forest-700 text-white' : 'bg-slate-200 text-slate-700'">
                            <span x-show="isStep4Valid()"><x-icon name="check-circle" class="h-4 w-4" /></span>
                            <span x-show="!isStep4Valid()">4</span>
                        </span>
                        <span class="max-w-full break-words" :class="isStep4Valid() ? 'text-forest-900 font-extrabold' : 'text-slate-600'">Checkout &amp; DP</span>
                    </button>
                </div>
            </div>

            <aside aria-labelledby="order-terms-heading" class="mb-6 overflow-hidden rounded-xl border border-[#EADCCB] border-l-4 border-l-[#D35400] bg-[#FFF5E8] px-4 py-4 text-[#402719] shadow-sm sm:px-5 sm:py-5">
                <div class="grid gap-4 sm:grid-cols-[1fr_auto_1.2fr] sm:items-center sm:gap-5">
                    <div>
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#D35400] text-base font-bold leading-none text-white shadow-sm" aria-hidden="true">i</span>
                            <h2 id="order-terms-heading" class="text-base font-extrabold tracking-tight sm:text-lg">Ketentuan Pemesanan</h2>
                        </div>
                        <div class="mt-3 space-y-2 pl-9 text-sm font-semibold">
                            <p class="flex items-center gap-2">
                                <span class="min-w-[112px] rounded-md border border-[#C7DDBB] bg-[#E5F0DD] px-3 py-1.5 text-center text-xs font-bold text-[#31552A]">
                                    1-{{ number_format(max(0, $leadTimeThreshold - 1), 0, ',', '.') }} box
                                </span>
                                <span>: Minimal H-{{ $smallOrderLeadDays }}</span>
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="min-w-[112px] rounded-md border border-[#C7DDF2] bg-[#E4F0FC] px-3 py-1.5 text-center text-xs font-bold text-[#24496C]">
                                    {{ number_format($leadTimeThreshold, 0, ',', '.') }}-{{ number_format($maxDailyBoxes, 0, ',', '.') }} box
                                </span>
                                <span>: Minimal H-{{ $largeOrderLeadDays }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="hidden h-16 border-l border-[#E6B98F] sm:block" aria-hidden="true"></div>

                    <div class="flex items-start gap-3 rounded-lg border border-[#F0DDC8] bg-white/75 p-3.5 sm:p-4">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-[#FCE2C5] text-[#C6530B]">
                            <x-icon name="package" class="h-7 w-7" />
                        </span>
                        <div>
                            <p class="text-sm font-extrabold sm:text-base">Kapasitas maksimal {{ number_format($maxDailyBoxes, 0, ',', '.') }} box per hari.</p>
                            <p class="mt-1 text-sm leading-relaxed text-[#604333]">Pesanan mengikuti ketersediaan kapasitas produksi pada tanggal pengiriman yang dipilih.</p>
                        </div>
                    </div>
                </div>
            </aside>

            <form method="POST" action="{{ route('checkout.store') }}" class="space-y-7">
                @csrf

                <!-- Step 1: Pilih Produk -->
                <section aria-labelledby="step-1-heading">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h1 id="step-1-heading" class="scroll-mt-40 text-lg font-extrabold text-slate-900">1. Pilih Produk</h1>
                        <span class="text-xs font-semibold text-forest-800">Min. total 20 box untuk Paket A - C (boleh dicampur)</span>
                    </div>

                    <div class="mt-3 space-y-3">
                        @foreach($allProducts as $idx => $prod)
                            @php
                                $qtyStep = $prod->counts_toward_box_capacity ? 5 : 1;
                            @endphp
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-slate-200 bg-white p-3.5 hover:border-forest-600 transition-colors">
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <div class="h-16 w-20 shrink-0 overflow-hidden rounded-lg border border-slate-200">
                                        <x-food-illustration :code="$prod->code" :name="$prod->name" :photoPath="$prod->photo_path" class="h-16 w-20" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h2 class="break-words text-base font-extrabold text-slate-900">{{ $prod->name }}</h2>
                                        <p class="text-sm font-extrabold text-forest-800 tabular-nums">
                                            Rp{{ number_format((float) $prod->price, 0, ',', '.') }}
                                            <span class="text-xs font-normal text-slate-600">/ {{ $prod->unit }}</span>
                                        </p>
                                        <p class="text-xs text-slate-600">
                                            @if($prod->counts_toward_box_capacity)
                                                Bisa campur (total min. 20 box) {{ !$prod->uses_rice ? '| Tanpa Nasi (1 Ekor Ayam Bakar Utuh)' : '' }}
                                            @else
                                                Paket Tumpeng ({{ $prod->capacity_people }} orang)
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between sm:justify-end gap-3">
                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $prod->id }}">

                                    <div class="inline-flex items-center rounded-lg border border-slate-300 bg-slate-50 p-1">
                                        <button type="button"
                                                @click="adjustQty({{ $prod->id }}, -{{ $qtyStep }})"
                                                aria-label="Kurangi jumlah {{ $prod->name }}"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-white text-slate-800 shadow-sm hover:bg-slate-100 font-bold focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                                            -
                                        </button>
                                        <label for="checkout-qty-{{ $prod->id }}" class="sr-only">Jumlah {{ $prod->name }}</label>
                                        <input type="number"
                                               id="checkout-qty-{{ $prod->id }}"
                                               name="items[{{ $idx }}][quantity]"
                                               x-model.number="quantities[{{ $prod->id }}]"
                                               min="0"
                                               class="w-16 border-0 bg-transparent text-center text-sm font-extrabold text-slate-900 focus:ring-0 tabular-nums">
                                        <button type="button"
                                                @click="adjustQty({{ $prod->id }}, {{ $qtyStep }})"
                                                aria-label="Tambah jumlah {{ $prod->name }}"
                                                class="inline-flex h-11 w-11 items-center justify-center rounded-md bg-white text-forest-800 shadow-sm hover:bg-forest-50 font-bold focus-visible:outline focus-visible:outline-2 focus-visible:outline-forest-700">
                                            +
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Indikator Total Paket Box (Boleh Dicampur) -->
                    <div x-show="totalBoxes() > 0 && !isBoxMinimumValid()"
                         style="display: none;"
                         class="mt-3 flex items-center gap-2 rounded-xl border border-amber-300 bg-amber-50 px-4 py-3 text-xs font-bold text-amber-950">
                        <x-icon name="alert" class="h-4 w-4 text-amber-700 shrink-0" />
                        <span>
                            Total paket box saat ini <strong class="tabular-nums" x-text="totalBoxes()"></strong> box.
                            Tambahkan <strong class="tabular-nums" x-text="minTotalBoxes - totalBoxes()"></strong> box lagi (boleh campur Paket A, B, atau C) agar mencapai minimal <span x-text="minTotalBoxes">20</span> box.
                        </span>
                    </div>
                </section>

                <!-- Step 2: Tanggal Pengiriman & Kapasitas -->
                <section aria-labelledby="step-2-heading" class="border-t border-slate-200 pt-6">
                    <h2 id="step-2-heading" class="scroll-mt-40 text-lg font-extrabold text-slate-900">2. Tanggal Pengiriman</h2>
                    <p class="mt-1 text-xs text-slate-600">
                        Aturan batas waktu: Pesanan 1-100 box wajib minimal <strong>H-3</strong>. Pesanan 101-{{ number_format($maxDailyBoxes, 0, ',', '.') }} box wajib minimal <strong>H-7</strong>.
                    </p>

                    <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="delivery_date" class="block text-sm font-bold text-slate-800 mb-1">Tanggal Pengiriman</label>
                            <input type="date"
                                   id="delivery_date"
                                   name="delivery_date"
                                   x-model="deliveryDate"
                                   @change="fetchCapacity()"
                                   required
                                   class="input-catering font-semibold">
                        </div>

                        <div>
                            <label for="delivery_time" class="block text-sm font-bold text-slate-800 mb-1">Jam Pengiriman (WIB)</label>
                            <input type="time"
                                   id="delivery_time"
                                   name="delivery_time"
                                   x-model="deliveryTime"
                                   class="input-catering font-semibold">
                        </div>
                    </div>

                    <!-- Indikator Kapasitas Tersedia & Validasi Batas H-3 / H-7 -->
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-xl border px-4 py-3 text-sm transition-colors"
                         :class="(isLeadTimeValid() && isCapacityValid()) ? 'border-emerald-300 bg-emerald-50 text-emerald-950' : 'border-red-300 bg-red-50 text-red-950'">
                        <div class="flex items-center gap-2 font-bold">
                            <span x-show="isLeadTimeValid() && isCapacityValid()"><x-icon name="check-circle" class="h-5 w-5 text-emerald-700 shrink-0" /></span>
                            <span x-show="!isLeadTimeValid() || !isCapacityValid()"><x-icon name="alert" class="h-5 w-5 text-red-700 shrink-0" /></span>
                            <span>Kapasitas tersedia: <strong class="tabular-nums" x-text="`${remainingBoxes} / ${maxBoxes}`">{{ $capacityInfo['remaining_boxes'] }} / {{ $capacityInfo['max_boxes'] }}</strong> box</span>
                            <span x-show="loadingCapacity" class="text-xs font-normal">(Memeriksa...)</span>
                        </div>
                        <span class="text-xs font-semibold">
                            Batas pemesanan Anda: Minimal H-<span x-text="requiredLeadDays()">3</span>
                        </span>
                    </div>
                    <p x-show="deliveryDate && !isLeadTimeValid()" style="display: none;" class="mt-1.5 text-xs font-bold text-red-700">
                        Tanggal pengiriman belum memenuhi minimal H-<span x-text="requiredLeadDays()">3</span> untuk jumlah pesanan Anda. Silakan pilih tanggal yang lebih jauh.
                    </p>
                    <p x-show="totalBoxes() > remainingBoxes" style="display: none;" class="mt-1.5 text-xs font-bold text-red-700">
                        Total <span x-text="totalBoxes()"></span> box melebihi sisa kapasitas tanggal ini (<span x-text="remainingBoxes"></span> box). Silakan pilih tanggal lain atau sesuaikan jumlah.
                    </p>
                </section>

                <!-- Step 3, 4, 5: Data Pelanggan, Alamat, dan Catatan -->
                <section aria-labelledby="step-3-heading" class="border-t border-slate-200 pt-6">
                    <h2 id="step-3-heading" class="scroll-mt-40 text-lg font-extrabold text-slate-900">3. Data Pelanggan &amp; Alamat Pengiriman</h2>

                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="customer_name" class="block text-sm font-bold text-slate-800 mb-1">Nama Pemesan / Instansi</label>
                            <input type="text"
                                   id="customer_name"
                                   name="customer_name"
                                   x-model="customerName"
                                   required
                                   placeholder="Contoh: Andi Wijaya"
                                   class="input-catering">
                        </div>

                        <div>
                            <label for="customer_whatsapp" class="block text-sm font-bold text-slate-800 mb-1">Nomor WhatsApp Aktif</label>
                            <input type="text"
                                   id="customer_whatsapp"
                                   name="customer_whatsapp"
                                   x-model="customerWhatsapp"
                                   required
                                   placeholder="0812xxxxxxxx"
                                   class="input-catering tabular-nums">
                        </div>

                        <div>
                            <label for="delivery_area_name" class="block text-sm font-bold text-slate-800 mb-1">Area Pengiriman</label>
                            <select id="delivery_area_name" name="delivery_area_name" x-model="deliveryArea" class="input-catering">
                                @foreach($deliveryAreas as $area)
                                    <option value="{{ $area->name }}">{{ $area->name }} (Ongkir Rp{{ number_format((float) $area->shipping_fee, 0, ',', '.') }}, Gratis &ge; {{ $area->free_shipping_min_boxes }} box)</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="customer_email" class="block text-sm font-bold text-slate-800 mb-1">Email (Opsional)</label>
                            <input type="email"
                                   id="customer_email"
                                   name="customer_email"
                                   value="{{ old('customer_email', auth()->user()?->email) }}"
                                   placeholder="email@contoh.com"
                                   class="input-catering">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="delivery_address" class="block text-sm font-bold text-slate-800 mb-1">Alamat Lengkap Pengiriman</label>
                            <textarea id="delivery_address"
                                      name="delivery_address"
                                      x-model="deliveryAddress"
                                      rows="2"
                                      required
                                      placeholder="Jl. Melati No. 123, Kec. Bojonegoro, Kab. Bojonegoro"
                                      class="input-catering"></textarea>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="order_notes" class="block text-sm font-bold text-slate-800 mb-1">Catatan Pesanan (Opsional)</label>
                            <textarea id="order_notes"
                                      name="notes"
                                      rows="2"
                                      placeholder="Contoh: Sambal dipisah, dikirim sebelum pukul 10.00 WIB"
                                      class="input-catering">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </section>

                <!-- Step 6 & 7: Ringkasan Pesanan & Perhitungan DP 50% -->
                <section aria-labelledby="step-4-heading" class="border-t border-slate-200 pt-6">
                    <h2 id="step-4-heading" class="scroll-mt-40 text-lg font-extrabold text-slate-900">4. Ringkasan Pesanan &amp; DP 50%</h2>

                    <div class="mt-3 rounded-xl border border-slate-200 bg-cream-50 p-4 sm:p-5">
                        <dl class="space-y-2.5 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Total Jumlah Box</dt>
                                <dd class="shrink-0 font-bold text-slate-900 tabular-nums"><span x-text="totalBoxes()">0</span> box</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Subtotal Produk</dt>
                                <dd class="font-bold text-slate-900 tabular-nums" x-text="formatRupiah(subtotal())">Rp0</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="min-w-0 text-slate-600">Ongkos Kirim (Bojonegoro)</dt>
                                <dd class="font-bold text-forest-800 tabular-nums" x-text="shippingFee() === 0 ? 'Gratis' : formatRupiah(shippingFee())">Gratis</dd>
                            </div>
                            <div class="flex justify-between gap-3 border-t border-slate-200 pt-3 text-base">
                                <dt class="font-extrabold text-slate-900">Total Pesanan</dt>
                                <dd class="font-extrabold text-slate-900 tabular-nums" x-text="formatRupiah(totalAmount())">Rp0</dd>
                            </div>
                            <div class="flex justify-between gap-3 rounded-lg border border-emerald-300 bg-emerald-100/80 px-3.5 py-2.5">
                                <dt class="font-extrabold text-forest-900">Wajib Bayar DP (<span x-text="dpPercentage">50</span>%)</dt>
                                <dd class="text-base font-extrabold text-forest-800 tabular-nums" x-text="formatRupiah(dpAmount())">Rp0</dd>
                            </div>
                            <div class="flex justify-between gap-3 pt-1 text-xs text-slate-600">
                                <dt>Sisa Pelunasan</dt>
                                <dd class="font-bold tabular-nums" x-text="formatRupiah(remainingPayment())">Rp0</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-5 space-y-2.5">
                        <p x-show="!isStep4Valid()" style="display: none;" class="rounded-lg border border-amber-300 bg-amber-50 px-3.5 py-2 text-xs font-bold text-amber-900">
                            Lengkapi bagian berikut agar pesanan siap diproses: <span x-text="missingStepsText()"></span>
                        </p>
                        <button type="submit" class="btn-forest w-full py-3.5 text-base">
                            <span>Buat Pesanan &amp; Lanjut ke Pembayaran DP</span>
                            <x-icon name="arrow-right" class="h-5 w-5" />
                        </button>
                    </div>
                </section>
            </form>
        </div>
    </div>
</x-customer-layout>
