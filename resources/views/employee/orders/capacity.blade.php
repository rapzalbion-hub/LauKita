<x-dashboard-layout title="Cek Kapasitas Produksi" role="karyawan" subtitle="Pantau kuota 300 box/hari secara read-only sebelum menerima pesanan dari pelanggan.">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('employee.admin.orders.index') }}" class="btn-neutral min-h-11 px-3.5 text-xs">
                <x-icon name="arrow-left" class="h-4 w-4" />
                <span>Pesanan &amp; Pembayaran</span>
            </a>
            <a href="{{ route('employee.admin.orders.create') }}" class="btn-forest min-h-11 px-4 text-xs">
                <x-icon name="plus" class="h-4 w-4" />
                <span>Input Pesanan Manual</span>
            </a>
        </div>
    </x-slot:headerActions>

    <div class="space-y-5">
        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="flex flex-col gap-4 border-b border-[#F0E5D9] pb-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.14em] text-[#8A5032]">Kalender Kapasitas (Read-Only)</p>
                    <h2 class="mt-1 text-xl font-extrabold text-[#402719]">{{ $calendar['month_label'] }}</h2>
                    <p class="mt-0.5 text-xs text-[#70472F]">
                        Kapasitas maksimal {{ number_format($calendar['max_daily_boxes'], 0, ',', '.') }} box/hari.
                        Lead time aktif: <strong>minimal H-{{ $calendar['required_lead_days'] }}</strong>
                        ({{ $requestedBoxes >= 101 ? 'pesanan 101-300 box' : 'pesanan 1-100 box' }}).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('employee.admin.capacity.index', ['month' => $prevMonth, 'boxes' => $requestedBoxes]) }}"
                       class="btn-neutral min-h-11 px-3 text-xs font-bold">
                        <x-icon name="chevron-left" class="h-4 w-4" />
                        <span>Bulan Lalu</span>
                    </a>
                    <a href="{{ route('employee.admin.capacity.index', ['month' => $nextMonth, 'boxes' => $requestedBoxes]) }}"
                       class="btn-neutral min-h-11 px-3 text-xs font-bold">
                        <span>Bulan Depan</span>
                        <x-icon name="chevron-right" class="h-4 w-4" />
                    </a>
                </div>
            </div>

            <form method="GET" action="{{ route('employee.admin.capacity.index') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-12 sm:items-end">
                <input type="hidden" name="month" value="{{ $calendar['month'] }}">
                <div class="sm:col-span-6 lg:col-span-4">
                    <label for="sim-boxes" class="mb-1.5 block text-xs font-semibold text-[#402719]">Simulasi Jumlah Box Pelanggan (Opsional)</label>
                    <input id="sim-boxes"
                           type="number"
                           name="boxes"
                           min="0"
                           max="300"
                           value="{{ $requestedBoxes }}"
                           placeholder="Contoh: 120"
                           class="input-catering min-h-11 w-full font-bold tabular-nums">
                </div>
                <div class="flex gap-2 sm:col-span-6 lg:col-span-4">
                    <button type="submit" class="btn-forest min-h-11 px-5 text-xs">Cek Ketersediaan</button>
                    @if($requestedBoxes > 0)
                        <a href="{{ route('employee.admin.capacity.index', ['month' => $calendar['month']]) }}" class="btn-neutral min-h-11 px-3.5 text-xs">Reset</a>
                    @endif
                </div>
                <div class="sm:col-span-12 lg:col-span-4 flex flex-wrap items-center gap-3 text-xs text-[#70472F] lg:justify-end">
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-emerald-500"></span> Tersedia</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-amber-400"></span> Lead time / Terbatas</span>
                    <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded-full bg-red-400"></span> Penuh</span>
                </div>
            </form>
        </section>

        <section class="rounded-2xl border border-[#EADCCB] bg-white p-4 shadow-sm sm:p-5">
            <div class="grid grid-cols-7 gap-2 text-center text-xs font-bold uppercase text-[#70472F] mb-2">
                <div>Min</div>
                <div>Sen</div>
                <div>Sel</div>
                <div>Rab</div>
                <div>Kam</div>
                <div>Jum</div>
                <div>Sab</div>
            </div>

            <div class="grid grid-cols-2 gap-2 sm:grid-cols-7">
                @for($pad = 0; $pad < $calendar['first_weekday']; $pad++)
                    <div class="hidden sm:block rounded-xl bg-[#FFFCF7]/50"></div>
                @endfor

                @foreach($calendar['days'] as $day)
                    @php
                        $isPast = $day['date'] < $todayDate;
                        $cardTone = $isPast
                            ? 'border-slate-200 bg-slate-50 text-slate-500'
                            : ($day['selectable']
                                ? 'border-emerald-200 bg-emerald-50/50 text-[#402719]'
                                : ($day['is_full']
                                    ? 'border-red-200 bg-red-50/70 text-red-950'
                                    : 'border-amber-200 bg-amber-50/60 text-amber-950'));
                    @endphp
                    <div class="flex min-h-[112px] flex-col justify-between rounded-xl border p-2.5 text-xs {{ $cardTone }}">
                        <div class="flex items-center justify-between gap-1">
                            <span class="text-sm font-extrabold tabular-nums">{{ $day['day'] }}</span>
                            @if($day['date'] === $todayDate)
                                <span class="rounded bg-[#8A5032] px-1.5 py-0.5 text-[10px] font-bold text-white">Hari ini</span>
                            @endif
                        </div>

                        <div class="my-1 space-y-0.5 tabular-nums">
                            <p class="font-bold">Terpakai: {{ $day['booked_boxes'] }}/{{ $day['max_boxes'] }}</p>
                            <p class="text-[11px]">Sisa: <strong>{{ $day['remaining_boxes'] }} box</strong></p>
                            @if($day['booked_tumpeng'] > 0)
                                <p class="text-[11px]">Tumpeng: {{ $day['booked_tumpeng'] }}/{{ $day['max_tumpeng'] }}</p>
                            @endif
                        </div>

                        <div>
                            @if($day['selectable'])
                                <a href="{{ route('employee.admin.orders.create', ['delivery_date' => $day['date']]) }}"
                                   class="inline-flex w-full items-center justify-center rounded-lg bg-[#8A5032] px-2 py-1.5 text-[11px] font-bold text-white hover:bg-[#704026]">
                                    Buat Order
                                </a>
                            @elseif($day['reason'])
                                <span class="block text-[10px] font-semibold leading-tight">{{ $day['reason'] }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>
</x-dashboard-layout>
