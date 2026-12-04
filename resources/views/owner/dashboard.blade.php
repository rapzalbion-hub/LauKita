<x-dashboard-layout title="Dashboard" subtitle="Ringkasan operasional LauKita Catering ({{ $periodTitle }}: {{ $periodSubtitle }}).">
    <x-slot:headerActions>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="{{ route('owner.dashboard') }}" class="flex items-center gap-2">
                <label for="owner-dashboard-date" class="sr-only">Pilih Tanggal Dashboard Owner</label>
                <input type="date"
                       id="owner-dashboard-date"
                       name="date"
                       value="{{ $selectedDate }}"
                       onchange="this.form.submit()"
                       class="input-catering w-auto py-1.5 text-xs font-bold">
                <button type="submit" class="btn-forest py-2 px-3.5 text-xs whitespace-nowrap">
                    Pilih Tanggal
                </button>
            </form>

            <a href="{{ route('owner.dashboard', ['date' => '7days']) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ $isRangeMode ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                7 Hari Kedepan
            </a>

            <a href="{{ route('owner.dashboard', ['date' => $todayDate]) }}"
               class="inline-flex items-center justify-center rounded-lg px-3 py-2 text-xs font-bold min-h-[44px] whitespace-nowrap {{ ! $isRangeMode && $selectedDate === $todayDate ? 'bg-forest-100 text-forest-900 border border-forest-300' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50' }}">
                Hari Ini
            </a>

            @if($pendingVerificationsCount > 0)
                <a href="{{ route('owner.orders.index', ['status' => 'menunggu']) }}" class="badge-amber py-1.5 px-3 min-h-[44px]">
                    <x-icon name="bell" class="h-4 w-4" />
                    <span>{{ $pendingVerificationsCount }} DP Pending</span>
                </a>
            @endif
        </div>
    </x-slot:headerActions>

    <!-- 4 Kartu Metrik Utama sesuai Periode Terpilih -->
    <section aria-label="Statistik Utama {{ $periodTitle }}" class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="card-surface p-5">
            <span class="block text-xs font-bold text-slate-600">Omzet ({{ $periodTitle }})</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp{{ number_format((float) $salesToday, 0, ',', '.') }}
            </span>
            <p class="mt-2 text-xs font-semibold text-forest-800">
                Bulan ini: Rp{{ number_format((float) $monthSummary['total_order_value'], 0, ',', '.') }}
            </p>
        </div>

        <div class="card-surface border-sky-200 bg-sky-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Pesanan ({{ $periodTitle }})</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                {{ $ordersTodayCount }} Pesanan
            </span>
            <p class="mt-2 text-xs font-semibold text-sky-900">
                {{ $inProductionCount }} dalam produksi | {{ $completedOrdersCount }} selesai
            </p>
        </div>

        <div class="card-surface border-emerald-200 bg-emerald-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Produksi ({{ $periodTitle }})</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                {{ $boxesTodayCount }} Kotak
            </span>
            <p class="mt-2 text-xs font-semibold text-emerald-900">
                @if($isRangeMode)
                    Batas harian: {{ $maxDailyBoxes }} box/hari @if($tumpengPeriodCount > 0) | +{{ $tumpengPeriodCount }} tumpeng @endif
                @else
                    Kapasitas harian: {{ $boxesTodayCount }} / {{ $maxDailyBoxes }} box @if($tumpengPeriodCount > 0) | +{{ $tumpengPeriodCount }} tumpeng @endif
                @endif
            </p>
        </div>

        <div class="card-surface border-red-200 bg-red-50/40 p-5">
            <span class="block text-xs font-bold text-slate-600">Belum Lunas (Piutang)</span>
            <span class="mt-1.5 block text-2xl font-extrabold text-slate-900 tabular-nums">
                Rp{{ number_format((float) $totalUnpaidAmount, 0, ',', '.') }}
            </span>
            <p class="mt-2 text-xs font-semibold text-red-900">
                {{ $unpaidOrdersCount }} pesanan menunggu DP/verifikasi
            </p>
        </div>
    </section>

    <!-- Strip Ringkasan Jadwal 7 Hari Kedepan (Klik Tanggal untuk Detail) -->
    <section aria-label="Jadwal Ringkas 7 Hari Kedepan" class="mt-4 card-surface p-4">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-700">
                Ringkasan Jadwal 7 Hari Kedepan (Klik Tanggal untuk Filter)
            </h2>
            <span class="text-xs font-semibold text-slate-600">Periode aktif: <strong>{{ $periodSubtitle }}</strong></span>
        </div>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4 lg:grid-cols-8">
            @foreach($dailyScheduleSummary as $dayRow)
                @php
                    $isDayActive = ! $isRangeMode && $selectedDate === $dayRow['date'];
                @endphp
                <a href="{{ route('owner.dashboard', ['date' => $dayRow['date']]) }}"
                   class="rounded-xl border px-3 py-2.5 text-left transition-colors min-h-[44px] {{ $isDayActive ? 'border-forest-700 bg-forest-700 text-white shadow-sm' : ($dayRow['orders_count'] > 0 ? 'border-emerald-300 bg-emerald-50/70 text-slate-900 hover:border-forest-700' : 'border-slate-200 bg-cream-50 text-slate-700 hover:border-slate-400') }}">
                    <span class="block text-[11px] font-bold {{ $isDayActive ? 'text-emerald-100' : 'text-slate-600' }}">{{ $dayRow['label'] }}</span>
                    <span class="mt-0.5 block text-sm font-extrabold tabular-nums">{{ $dayRow['total_boxes'] }} Box</span>
                    <span class="block text-[11px] font-semibold {{ $isDayActive ? 'text-emerald-100' : 'text-forest-800' }}">{{ $dayRow['orders_count'] }} order</span>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Baris Ringkasan Keuangan Bulan Ini (Laba Kotor, Pengeluaran, Estimasi Laba Bersih) -->
    <section aria-label="Ringkasan Keuangan Bulan Ini" class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="card-surface p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-600">Penjualan Produk Bulan Ini (Accrual)</span>
                <p class="text-lg font-extrabold text-slate-900 tabular-nums">Rp{{ number_format((float) $monthSummary['product_sales_revenue'], 0, ',', '.') }}</p>
            </div>
            <span class="text-xs font-bold text-forest-800">HPP: Rp{{ number_format((float) $monthSummary['total_hpp_sold'], 0, ',', '.') }}</span>
        </div>

        <div class="card-surface p-4 flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-slate-600">Total Pengeluaran Bulan Ini</span>
                <p class="text-lg font-extrabold text-slate-900 tabular-nums">Rp{{ number_format((float) $monthSummary['total_expenses'], 0, ',', '.') }}</p>
            </div>
            <span class="text-xs font-bold text-slate-600">Operasional: Rp{{ number_format((float) $monthSummary['operational_expenses'], 0, ',', '.') }}</span>
        </div>

        <div class="card-surface p-4 flex items-center justify-between bg-forest-50/70 border-forest-200">
            <div>
                <span class="text-xs font-bold text-forest-900">Estimasi Laba Bersih Operasional</span>
                <p class="text-lg font-extrabold text-forest-800 tabular-nums">Rp{{ number_format((float) $monthSummary['net_operating_profit'], 0, ',', '.') }}</p>
            </div>
            <a href="{{ route('owner.finance.index') }}" class="text-xs font-bold text-forest-800 underline">Detail Laba</a>
        </div>
    </section>

    <!-- Grafik Penjualan & Pesanan Terbaru sesuai Prototype Dashboard Owner -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Grafik Penjualan 7 Hari Kedepan (Chart.js) -->
        <div class="lg:col-span-7 card-surface p-5 flex flex-col">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-extrabold text-slate-900">Grafik Penjualan 7 Hari Kedepan (IDR)</h2>
                    <p class="text-xs text-slate-600">Perbandingan nilai pesanan periode ini dengan 7 hari sebelumnya</p>
                </div>
                <div class="flex items-center gap-3 text-xs font-bold">
                    <span class="inline-flex items-center gap-1.5 text-sky-800">
                        <span class="h-2.5 w-2.5 rounded-full bg-sky-600"></span> 7 Hari Lalu
                    </span>
                    <span class="inline-flex items-center gap-1.5 text-forest-800">
                        <span class="h-2.5 w-2.5 rounded-full bg-forest-700"></span> Periode Ini
                    </span>
                </div>
            </div>

            <div class="mt-4 flex-1 min-h-[250px] relative">
                <canvas id="ownerSalesChart" aria-label="Grafik Penjualan 7 Hari Kedepan" role="img"></canvas>
            </div>

            <!-- Produk Terlaris -->
            <div class="mt-5 border-t border-slate-200 pt-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-600">Produk Terlaris ({{ $periodTitle }})</h3>
                <div class="mt-2.5 grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                    @forelse($topProducts as $tp)
                        <div class="rounded-lg border border-slate-200 bg-cream-50 px-3 py-2">
                            <span class="block text-xs font-bold text-slate-900 truncate">{{ $tp->product_name }}</span>
                            <span class="block text-sm font-extrabold text-forest-800 tabular-nums">{{ (int) $tp->total_qty }} terjual</span>
                        </div>
                    @empty
                        <p class="col-span-full text-xs text-slate-600">Belum ada data penjualan produk pada periode ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Daftar Pesanan Periode Terpilih -->
        <div class="lg:col-span-5 card-surface p-5 flex flex-col">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Pesanan ({{ $periodTitle }})</h2>
                <a href="{{ route('owner.orders.index') }}" class="text-xs font-bold text-forest-800 hover:underline">Lihat Semua</a>
            </div>

            <div class="mt-4 divide-y divide-slate-200 flex-1">
                @forelse($latestOrders as $ord)
                    <a href="{{ route('owner.orders.show', $ord->id) }}" class="flex items-center justify-between gap-3 py-3 hover:bg-slate-50 px-2 rounded-lg transition-colors">
                        <div class="min-w-0">
                            <p class="text-sm font-extrabold text-slate-900 truncate">
                                {{ $ord->order_number }} <span class="font-semibold text-slate-700">{{ $ord->customer_name }}</span>
                            </p>
                            <p class="text-xs text-slate-600 truncate">
                                {{ $ord->items->map(fn($i) => "{$i->product_name} ({$i->quantity})")->implode(', ') }}
                                &bull; {{ $ord->delivery_date->translatedFormat('d M Y') }}
                            </p>
                            <p class="text-xs font-bold text-forest-800 tabular-nums mt-0.5">
                                Total: Rp{{ number_format((float) $ord->total_amount, 0, ',', '.') }} (DP: Rp{{ number_format((float) $ord->dp_amount, 0, ',', '.') }})
                            </p>
                        </div>
                        <x-status-badge :status="$ord->status" :label="$ord->status_label" />
                    </a>
                @empty
                    <div class="py-8 text-center">
                        <p class="text-sm font-bold text-slate-800">Belum ada pesanan untuk {{ $periodTitle }}.</p>
                        @if(! $isRangeMode)
                            <div class="mt-3">
                                <a href="{{ route('owner.dashboard', ['date' => '7days']) }}" class="btn-forest-outline text-xs">
                                    Lihat 7 Hari Kedepan
                                </a>
                            </div>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Peringatan Stok Bahan Menipis & Notifikasi Operasional -->
    <section class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Stok Bahan Menipis</h2>
                <a href="{{ route('owner.inventory.index') }}" class="text-xs font-bold text-forest-800 hover:underline">Kelola Persediaan</a>
            </div>

            <div class="mt-3 space-y-2.5">
                @forelse($lowStockIngredients as $ing)
                    <div class="flex items-center justify-between rounded-xl border border-amber-300 bg-amber-50 px-4 py-2.5 text-sm">
                        <div>
                            <span class="font-extrabold text-amber-950">{{ $ing->name }}</span>
                            <span class="block text-xs text-amber-900">Minimum stok: {{ (float) $ing->minimum_stock }} {{ $ing->unit?->symbol }}</span>
                        </div>
                        <span class="badge-red">Sisa: {{ (float) $ing->current_stock }} {{ $ing->unit?->symbol }}</span>
                    </div>
                @empty
                    <div class="rounded-xl border border-emerald-200 bg-emerald-50/60 p-4 text-sm font-semibold text-emerald-950">
                        Seluruh stok bahan baku berada di atas batas minimum aman.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="card-surface p-5">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">Notifikasi Sistem Terbaru</h2>
                <a href="{{ route('owner.production.index') }}" class="text-xs font-bold text-forest-800 hover:underline">Lihat Rekap Dapur</a>
            </div>

            <div class="mt-3 space-y-2.5">
                @forelse($notifications as $notif)
                    <div class="rounded-xl border border-slate-200 bg-cream-50 px-4 py-2.5 text-sm">
                        <p class="font-bold text-slate-900">{{ $notif->data['title'] ?? 'Notifikasi' }}</p>
                        <p class="text-xs text-slate-600">{{ $notif->data['message'] ?? '' }}</p>
                    </div>
                @empty
                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-4 text-sm text-slate-600">
                        Tidak ada notifikasi tertunda saat ini.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('ownerSalesChart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            new window.Chart(canvas, {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Minggu Ini',
                            data: @json($currentWeekData),
                            borderColor: '#8A5032',
                            backgroundColor: 'rgba(21, 128, 61, 0.12)',
                            borderWidth: 2.5,
                            tension: 0.3,
                            fill: true
                        },
                        {
                            label: 'Minggu Lalu',
                            data: @json($previousWeekData),
                            borderColor: '#3B82F6',
                            backgroundColor: 'transparent',
                            borderWidth: 2,
                            borderDash: [4, 4],
                            tension: 0.3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(val) {
                                    return 'Rp' + Number(val).toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
</x-dashboard-layout>
