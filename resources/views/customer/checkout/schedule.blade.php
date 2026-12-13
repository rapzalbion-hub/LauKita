@php
    $monthOptions = [];
    $baseMonth = \Carbon\Carbon::parse($todayDate, 'Asia/Jakarta')->startOfMonth();
@endphp

<x-customer-layout title="Tanggal dan Waktu Pengiriman">
    <div class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8"
         x-data="{
            calendar: {{ Js::from($calendar) }},
            selectedDate: @js($selectedDate ?? ''),
            selectedTime: @js($selectedTime ?? '10:00'),
            totalBoxes: {{ (int) $summary['total_boxes'] }},
            totalTumpeng: {{ (int) $summary['total_tumpeng'] }},
            requiredLeadDays: {{ (int) $requiredLeadDays }},
            todayMonth: @js($baseMonth->format('Y-m')),
            loadingMonth: false,
            monthError: '',
            selectedDayData: {{ Js::from($selectedDayInfo) }},

            init() {
                if (this.selectedDate) {
                    const match = this.findDayInCalendar(this.selectedDate);
                    if (match) {
                        if (!match.selectable) {
                            this.selectedDate = '';
                            this.selectedDayData = null;
                        } else {
                            this.selectedDayData = match;
                        }
                    }
                }
            },
            findDayInCalendar(dateStr) {
                return (this.calendar.days || []).find(d => d.date === dateStr) || null;
            },
            leadingEmptySlots() {
                return Array.from({ length: Number(this.calendar.first_weekday || 0) }, (_, i) => i);
            },
            canGoPrevMonth() {
                return this.calendar.month > this.todayMonth;
            },
            shiftMonth(offset) {
                const [y, m] = this.calendar.month.split('-').map(Number);
                const target = new Date(y, m - 1 + offset, 1);
                const nextYear = target.getFullYear();
                const nextMonth = String(target.getMonth() + 1).padStart(2, '0');
                const ym = `${nextYear}-${nextMonth}`;
                if (ym < this.todayMonth) return;
                this.fetchMonth(ym);
            },
            async fetchMonth(ym) {
                this.loadingMonth = true;
                this.monthError = '';
                try {
                    const url = `{{ route('checkout.calendar-availability') }}?month=${encodeURIComponent(ym)}&boxes=${this.totalBoxes}&tumpeng=${this.totalTumpeng}`;
                    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                    if (!res.ok) throw new Error('Gagal memuat jadwal');
                    this.calendar = await res.json();
                    if (this.selectedDate) {
                        const found = this.findDayInCalendar(this.selectedDate);
                        if (found) {
                            this.selectedDayData = found;
                        }
                    }
                } catch (e) {
                    this.monthError = 'Ketersediaan jadwal gagal dimuat. Periksa koneksi Anda lalu coba muat ulang.';
                }
                this.loadingMonth = false;
            },
            selectDay(day) {
                if (!day.selectable) return;
                this.selectedDate = day.date;
                this.selectedDayData = day;
            },
            formatIndonesianDate(dateStr) {
                if (!dateStr) return '';
                const [y, m, d] = dateStr.split('-').map(Number);
                const dt = new Date(y, m - 1, d);
                return dt.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            },
            usagePercent() {
                if (!this.selectedDayData || !this.selectedDayData.max_boxes) return 0;
                return Math.min(100, Math.round((this.selectedDayData.booked_boxes / this.selectedDayData.max_boxes) * 100));
            },
            projectedUsagePercent() {
                if (!this.selectedDayData || !this.selectedDayData.max_boxes) return 0;
                return Math.min(100, Math.round(((this.selectedDayData.booked_boxes + this.totalBoxes) / this.selectedDayData.max_boxes) * 100));
            },
            canContinue() {
                return Boolean(this.selectedDate) && Boolean(this.selectedTime);
            }
         }">

        <x-checkout-stepper :currentStep="$currentStep" :completedSteps="$completedSteps" />

        <div class="mb-6">
            <h1 class="text-2xl font-extrabold tracking-tight text-[#402719] sm:text-3xl">2. Tanggal dan Waktu Pengiriman</h1>
            <p class="mt-1 text-sm text-[#594533]">Pilih tanggal yang masih memiliki kapasitas produksi dan tentukan jam pengantaran ke lokasi acara.</p>
        </div>

        <form method="POST" action="{{ route('checkout.schedule.store') }}">
            @csrf
            <input type="hidden" name="delivery_date" x-model="selectedDate">

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">
                <div class="space-y-6 lg:col-span-8">
                    <!-- Aturan Lead Time & Kapasitas -->
                    <section aria-labelledby="schedule-rules-heading" class="rounded-2xl border border-[#EADCCB] border-l-4 border-l-[#D35400] bg-[#FFF7EC] p-4 sm:p-5">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 id="schedule-rules-heading" class="text-sm font-bold text-[#402719]">Ketentuan Jadwal untuk Pesanan Anda</h2>
                                <p class="mt-1 text-xs leading-relaxed text-[#594533]">
                                    Pesanan 1-100 box wajib minimal <strong>H-3</strong>. Pesanan 101-{{ number_format($maxDailyBoxes, 0, ',', '.') }} box wajib minimal <strong>H-7</strong>. Kapasitas dapur maksimal <strong>{{ number_format($maxDailyBoxes, 0, ',', '.') }} box per hari</strong>.
                                </p>
                            </div>
                            <div class="shrink-0 rounded-xl border border-[#D9BFA7] bg-white px-3.5 py-2.5 text-left sm:text-right">
                                <span class="block text-[11px] font-semibold text-[#705B49]">Pesanan Anda saat ini</span>
                                <span class="block text-sm font-extrabold text-[#8A5032] tabular-nums">
                                    {{ $summary['total_boxes'] }} box{{ $summary['total_tumpeng'] > 0 ? ' + ' . $summary['total_tumpeng'] . ' tumpeng' : '' }}
                                </span>
                                <span class="block text-xs font-bold text-[#402719]">Wajib minimal H-{{ $requiredLeadDays }}</span>
                            </div>
                        </div>
                    </section>

                    <!-- Kalender Interaktif -->
                    <section aria-labelledby="calendar-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                        <div class="flex items-center justify-between gap-3 border-b border-[#EADCCB] pb-4">
                            <div>
                                <h2 id="calendar-heading" class="text-base font-bold text-[#402719]">Pilih Tanggal Pengiriman</h2>
                                <p class="text-xs text-[#594533]">Tanggal yang penuh atau belum memenuhi H-{{ $requiredLeadDays }} dinonaktifkan otomatis.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button"
                                        @click="shiftMonth(-1)"
                                        :disabled="!canGoPrevMonth() || loadingMonth"
                                        aria-label="Bulan sebelumnya"
                                        class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#EADCCB] bg-white text-[#402719] transition-colors hover:bg-[#FFF7EC] disabled:opacity-40">
                                    <x-icon name="chevron-left" class="h-5 w-5" />
                                </button>
                                <span class="min-w-[132px] text-center text-sm font-bold text-[#402719]" x-text="calendar.month_label">{{ $calendar['month_label'] }}</span>
                                <button type="button"
                                        @click="shiftMonth(1)"
                                        :disabled="loadingMonth"
                                        aria-label="Bulan berikutnya"
                                        class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-[#EADCCB] bg-white text-[#402719] transition-colors hover:bg-[#FFF7EC] disabled:opacity-40">
                                    <x-icon name="chevron-right" class="h-5 w-5" />
                                </button>
                            </div>
                        </div>

                        <!-- Loading State (R-27) -->
                        <div x-show="loadingMonth" style="display: none;" role="status" class="mt-4 flex items-center gap-2 rounded-xl border border-[#EADCCB] bg-[#FFF7EC] px-4 py-3 text-xs font-semibold text-[#402719]">
                            <x-icon name="clock" class="h-4 w-4 text-[#8A5032]" />
                            <span>Memuat ketersediaan kapasitas produksi untuk bulan yang dipilih...</span>
                        </div>

                        <!-- Error State (R-27) -->
                        <div x-show="monthError !== ''" style="display: none;" role="alert" class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs font-semibold text-[#7F1D1D]">
                            <span x-text="monthError"></span>
                            <button type="button" @click="fetchMonth(calendar.month)" class="inline-flex min-h-9 items-center rounded-lg border border-[#B91C1C] bg-white px-3 font-bold text-[#7F1D1D] hover:bg-[#FEF2F2]">
                                Muat Ulang
                            </button>
                        </div>

                        <!-- Header Hari -->
                        <div class="mt-4 grid grid-cols-7 gap-1.5 text-center sm:gap-2" aria-hidden="true">
                            @foreach(['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'] as $dayLabel)
                                <div class="py-1.5 text-xs font-bold text-[#594533]">{{ $dayLabel }}</div>
                            @endforeach
                        </div>

                        <!-- Grid Tanggal -->
                        <div class="mt-1 grid grid-cols-7 gap-1.5 sm:gap-2" role="group" aria-label="Kalender tanggal pengiriman">
                            <template x-for="slot in leadingEmptySlots()" :key="'empty-' + slot">
                                <div class="min-h-[56px] sm:min-h-[68px]" aria-hidden="true"></div>
                            </template>

                            <template x-for="day in calendar.days" :key="day.date">
                                <button type="button"
                                        @click="selectDay(day)"
                                        :disabled="!day.selectable"
                                        :aria-pressed="(selectedDate === day.date).toString()"
                                        :aria-label="`${formatIndonesianDate(day.date)}, ${day.selectable ? 'tersisa ' + day.remaining_boxes + ' box' : (day.reason || 'tidak tersedia')}`"
                                        class="flex min-h-[56px] flex-col items-center justify-between rounded-xl border p-1.5 text-center transition-colors sm:min-h-[68px] sm:p-2"
                                        :class="{
                                            'border-[#D35400] bg-[#8A5032] text-white ring-2 ring-[#D35400] ring-offset-1': selectedDate === day.date,
                                            'border-[#EADCCB] bg-white text-[#402719] hover:border-[#8A5032] hover:bg-[#FFF7EC]': day.selectable && selectedDate !== day.date,
                                            'border-[#FECACA] bg-[#FEF2F2] text-[#7F1D1D] opacity-85': !day.selectable && day.meets_lead_time && day.is_full,
                                            'border-[#EADCCB]/70 bg-[#FFFBF6] text-[#705B49]/75': !day.selectable && !day.meets_lead_time
                                        }">
                                    <span class="text-sm font-bold leading-none tabular-nums" x-text="day.day"></span>

                                    <span class="mt-1 block w-full truncate text-[10px] font-semibold leading-tight tabular-nums"
                                          :class="{
                                              'text-white': selectedDate === day.date,
                                              'text-[#1B5E20]': day.selectable && selectedDate !== day.date && day.remaining_boxes > 100,
                                              'text-[#923800]': day.selectable && selectedDate !== day.date && day.remaining_boxes <= 100,
                                              'text-[#991B1B]': !day.selectable && day.meets_lead_time && day.is_full,
                                              'text-[#705B49]': !day.selectable && !day.meets_lead_time
                                          }">
                                        <span x-show="day.selectable" x-text="'Sisa ' + day.remaining_boxes"></span>
                                        <span x-show="!day.selectable && day.meets_lead_time && day.is_full" x-text="day.remaining_boxes === 0 ? 'Penuh' : 'Sisa ' + day.remaining_boxes"></span>
                                        <span x-show="!day.selectable && !day.meets_lead_time" x-text="day.date < calendar.today ? '-' : 'H-' + requiredLeadDays"></span>
                                    </span>
                                </button>
                            </template>
                        </div>

                        <!-- Legenda Status -->
                        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-[#EADCCB] pt-3.5 text-xs text-[#594533]">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-3 w-3 rounded border border-[#8A5032] bg-white" aria-hidden="true"></span>
                                Tersedia
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-3 w-3 rounded bg-[#8A5032] ring-1 ring-[#D35400]" aria-hidden="true"></span>
                                Tanggal dipilih
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-3 w-3 rounded border border-[#FECACA] bg-[#FEF2F2]" aria-hidden="true"></span>
                                Kapasitas penuh / kurang
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="h-3 w-3 rounded border border-[#EADCCB] bg-[#FFFBF6]" aria-hidden="true"></span>
                                Belum memenuhi H-{{ $requiredLeadDays }}
                            </span>
                        </div>

                        @error('delivery_date')
                            <p class="mt-3 text-xs font-bold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </section>

                    <!-- Detail Kapasitas Tanggal Terpilih -->
                    <section aria-labelledby="capacity-detail-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5" aria-live="polite">
                        <h2 id="capacity-detail-heading" class="text-sm font-bold text-[#402719]">Status Kapasitas Tanggal Terpilih</h2>

                        <div x-show="!selectedDate || !selectedDayData" class="mt-2 rounded-xl border border-dashed border-[#D9BFA7] bg-[#FFFBF6] px-4 py-4 text-sm text-[#594533]">
                            Pilih salah satu tanggal tersedia di kalender di atas untuk melihat rincian kapasitas terpakai dan sisa kapasitas produksi.
                        </div>

                        <div x-show="selectedDate && selectedDayData" style="display: none;" class="mt-3 space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <p class="text-base font-extrabold text-[#402719]" x-text="formatIndonesianDate(selectedDate)"></p>
                                <span class="rounded-full border border-[#A5D6A7] bg-[#E8F5E9] px-3 py-1 text-xs font-bold text-[#1B5E20]">
                                    Tersedia untuk pesanan Anda
                                </span>
                            </div>

                            <div class="grid grid-cols-3 gap-2.5 text-center sm:gap-3">
                                <div class="rounded-xl border border-[#EADCCB] bg-[#FFFBF6] p-3">
                                    <span class="block text-[11px] font-medium text-[#594533]">Kapasitas Maks.</span>
                                    <span class="mt-0.5 block text-base font-extrabold text-[#402719] tabular-nums" x-text="(selectedDayData?.max_boxes ?? 300) + ' box'"></span>
                                </div>
                                <div class="rounded-xl border border-[#EADCCB] bg-[#FFFBF6] p-3">
                                    <span class="block text-[11px] font-medium text-[#594533]">Sudah Terpakai</span>
                                    <span class="mt-0.5 block text-base font-extrabold text-[#923800] tabular-nums" x-text="(selectedDayData?.booked_boxes ?? 0) + ' box'"></span>
                                </div>
                                <div class="rounded-xl border border-[#A5D6A7] bg-[#E8F5E9] p-3">
                                    <span class="block text-[11px] font-medium text-[#1B5E20]">Sisa Tersedia</span>
                                    <span class="mt-0.5 block text-base font-extrabold text-[#1B5E20] tabular-nums" x-text="(selectedDayData?.remaining_boxes ?? 0) + ' box'"></span>
                                </div>
                            </div>

                            <div>
                                <div class="mb-1 flex justify-between text-xs text-[#594533]">
                                    <span>Keterisian dapur pada tanggal ini</span>
                                    <span class="font-semibold text-[#402719] tabular-nums" x-text="`${selectedDayData?.booked_boxes ?? 0} + ${totalBoxes} box pesanan Anda / ${selectedDayData?.max_boxes ?? 300} box`"></span>
                                </div>
                                <div class="h-2.5 w-full overflow-hidden rounded-full bg-[#EADCCB]">
                                    <div class="flex h-full">
                                        <div class="bg-[#8A5032] transition-all" :style="`width: ${usagePercent()}%`"></div>
                                        <div class="bg-[#FFA261] transition-all" :style="`width: ${Math.max(0, projectedUsagePercent() - usagePercent())}%`"></div>
                                    </div>
                                </div>
                            </div>

                            @if($summary['total_tumpeng'] > 0)
                                <p class="text-xs font-medium text-[#594533] tabular-nums">
                                    Kapasitas Tumpeng: terpakai <strong x-text="selectedDayData?.booked_tumpeng ?? 0"></strong>, tersisa <strong x-text="selectedDayData?.remaining_tumpeng ?? 0"></strong> dari <strong x-text="selectedDayData?.max_tumpeng ?? 10"></strong> paket.
                                </p>
                            @endif
                        </div>
                    </section>

                    <!-- Pilihan Jam Pengiriman -->
                    <section aria-labelledby="time-slot-heading" class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-6">
                        <h2 id="time-slot-heading" class="text-base font-bold text-[#402719]">Pilih Jam Pengiriman (WIB)</h2>
                        <p class="mt-1 text-xs text-[#594533]">Sesuai jam operasional pengantaran LauKita Catering (07:00 hingga 18:00 WIB).</p>

                        <div class="mt-4 space-y-4">
                            @foreach($timeSlotGroups as $groupLabel => $slots)
                                <div>
                                    <p class="mb-2 text-xs font-bold text-[#8A5032]">{{ $groupLabel }}</p>
                                    <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                                        @foreach($slots as $slot)
                                            <label class="flex min-h-11 items-center justify-center rounded-xl border px-3 py-2 text-sm font-bold tabular-nums transition-colors"
                                                   :class="selectedTime === '{{ $slot }}'
                                                       ? 'border-[#D35400] bg-[#8A5032] text-white ring-1 ring-[#D35400]'
                                                       : 'border-[#EADCCB] bg-[#FFFBF6] text-[#402719] hover:border-[#8A5032] hover:bg-[#FFF7EC]'">
                                                <input type="radio"
                                                       name="delivery_time"
                                                       value="{{ $slot }}"
                                                       x-model="selectedTime"
                                                       class="sr-only">
                                                <span>{{ $slot }} WIB</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('delivery_time')
                            <p class="mt-3 text-xs font-bold text-[#991B1B]" role="alert">{{ $message }}</p>
                        @enderror
                    </section>

                    <!-- Tombol Navigasi -->
                    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <a href="{{ route('checkout.index') }}" class="btn-neutral justify-center">
                            <x-icon name="arrow-left" class="h-4 w-4" />
                            <span>Kembali ke Pilih Menu</span>
                        </a>
                        <button type="submit"
                                :disabled="!canContinue()"
                                class="btn-forest justify-center px-6 py-3 text-sm font-bold disabled:opacity-50">
                            <span>Lanjut ke Alamat Pengiriman</span>
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </button>
                    </div>
                </div>

                <!-- Ringkasan Keranjang -->
                <div class="lg:col-span-4">
                    <x-checkout-summary :summary="$summary" :wizard="$wizard" />
                </div>
            </div>
        </form>
    </div>
</x-customer-layout>
