<x-dashboard-layout title="Keuangan - Laporan Laba Rugi & Cashflow" subtitle="Perhitungan akuntansi Accrual (Laba Kotor & Laba Bersih) serta Cashflow tanpa double counting.">
    <x-slot:headerActions>
        <form method="GET" action="{{ route('owner.finance.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="fin-start" class="sr-only">Dari Tanggal</label>
            <input type="date" id="fin-start" name="start_date" value="{{ $startDate }}" class="input-catering py-1.5 text-xs">
            <span class="text-xs font-bold text-slate-600">s/d</span>
            <label for="fin-end" class="sr-only">Sampai Tanggal</label>
            <input type="date" id="fin-end" name="end_date" value="{{ $endDate }}" class="input-catering py-1.5 text-xs">
            <button type="submit" class="btn-forest py-1.5 px-3.5 text-xs">Filter Periode</button>
        </form>
    </x-slot:headerActions>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Card Laporan Laba Rugi sesuai Prototype Keuangan - Laporan Laba Rugi -->
        <div class="lg:col-span-6 space-y-6">
            <div class="card-surface p-6 sm:p-7">
                <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Laporan Laba Rugi (Accrual)</span>
                        <h2 class="text-xl font-extrabold text-slate-900">Laporan Laba Rugi</h2>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-3 py-1 text-xs font-bold text-slate-800">
                        {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                    </span>
                </div>

                <dl class="mt-5 space-y-3.5 text-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">Penjualan Produk ({{ $summary['total_boxes_sold'] }} box)</dt>
                        <dd class="text-base font-extrabold text-slate-900 tabular-nums">
                            Rp{{ number_format($summary['product_sales_revenue'], 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">HPP Produk Terjual (Snapshot Resep)</dt>
                        <dd class="text-base font-bold text-slate-800 tabular-nums">
                            Rp{{ number_format($summary['total_hpp_sold'], 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                        <dt class="font-extrabold text-slate-900">Laba Kotor (Penjualan &minus; HPP)</dt>
                        <dd class="text-lg font-extrabold text-slate-900 tabular-nums">
                            Rp{{ number_format($summary['gross_profit'], 0, ',', '.') }}
                        </dd>
                    </div>

                    <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                        <dt class="font-semibold text-slate-700">Biaya Operasional (Gas, Transport, Gaji, dll)</dt>
                        <dd class="text-base font-bold text-slate-800 tabular-nums">
                            Rp{{ number_format($summary['operational_expenses'], 0, ',', '.') }}
                        </dd>
                    </div>

                    <!-- Highlight Hijau Laba Bersih sesuai Prototype -->
                    <div class="flex items-center justify-between rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3.5">
                        <dt class="text-base font-extrabold text-forest-950">Laba Bersih</dt>
                        <dd class="text-xl font-extrabold text-forest-800 tabular-nums">
                            Rp{{ number_format($summary['net_operating_profit'], 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                <!-- Grafik Batang Laba/Penjualan Harian sesuai Prototype -->
                <div class="mt-6 h-52 relative">
                    <canvas id="financeProfitBarChart" aria-label="Grafik Laba Rugi Mingguan" role="img"></canvas>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Pemisahan Nilai Pesanan vs Cashflow Diterima (DP, Pelunasan, Refund, Piutang) -->
        <div class="lg:col-span-6 space-y-6">
            <div class="card-surface p-6">
                <span class="text-xs font-bold uppercase tracking-wider text-forest-800">Arus Kas Aktual (Cashflow)</span>
                <h2 class="text-lg font-extrabold text-slate-900">Rincian Kas Masuk, Piutang &amp; Refund</h2>
                <p class="text-xs text-slate-600">DP dan Pelunasan dicatat terpisah dan tidak dihitung ganda sebagai penjualan.</p>

                <dl class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl border border-slate-200 bg-cream-50 p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Total Nilai Pesanan ( + Ongkir)</dt>
                        <dd class="mt-1 text-lg font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($summary['total_order_value'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-emerald-300 bg-emerald-50/70 p-3.5">
                        <dt class="text-xs font-bold text-emerald-950">Pembayaran Diterima (Verified)</dt>
                        <dd class="mt-1 text-lg font-extrabold text-forest-800 tabular-nums">Rp{{ number_format($summary['total_cash_received'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Penerimaan DP 50%</dt>
                        <dd class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($summary['dp_received'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-white p-3.5">
                        <dt class="text-xs font-bold text-slate-600">Penerimaan Pelunasan</dt>
                        <dd class="mt-1 text-base font-extrabold text-slate-900 tabular-nums">Rp{{ number_format($summary['pelunasan_received'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-amber-300 bg-amber-50/60 p-3.5">
                        <dt class="text-xs font-bold text-amber-950">Sisa Piutang Pelanggan</dt>
                        <dd class="mt-1 text-base font-extrabold text-amber-900 tabular-nums">Rp{{ number_format($summary['customer_receivables'], 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-xl border border-red-200 bg-red-50/60 p-3.5">
                        <dt class="text-xs font-bold text-red-900">Total Refund Pembatalan</dt>
                        <dd class="mt-1 text-base font-extrabold text-red-800 tabular-nums">Rp{{ number_format($summary['total_refunds'], 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-4 border-t border-slate-200 pt-4 flex items-center justify-between text-sm">
                    <span class="font-bold text-slate-700">Penerimaan per Metode:</span>
                    <span class="text-xs font-semibold text-slate-700 tabular-nums">
                        Transfer: Rp{{ number_format($summary['cash_by_method']['transfer_bank'], 0, ',', '.') }} |
                        QRIS: Rp{{ number_format($summary['cash_by_method']['qris'], 0, ',', '.') }} |
                        Tunai: Rp{{ number_format($summary['cash_by_method']['tunai'], 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Riwayat Pembayaran Masuk Terbaru -->
            <div class="card-surface p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-extrabold text-slate-900">Transaksi Pembayaran Terbaru</h3>
                    <a href="{{ route('owner.reports.index', ['type' => 'pembayaran']) }}" class="text-xs font-bold text-forest-800 underline">Laporan Lengkap</a>
                </div>
                <div class="mt-3 divide-y divide-slate-200 text-xs">
                    @forelse($recentPayments as $pay)
                        <div class="flex items-center justify-between py-2.5">
                            <div>
                                <span class="font-bold text-slate-900">{{ $pay->payment_number }}</span>
                                <span class="text-slate-600">&bull; {{ $pay->order?->order_number }} ({{ strtoupper($pay->transaction_type) }})</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-forest-800 tabular-nums">Rp{{ number_format((float) $pay->amount, 0, ',', '.') }}</span>
                                <x-status-badge :status="$pay->verification_status" />
                            </div>
                        </div>
                    @empty
                        <p class="py-4 text-slate-600">Belum ada pembayaran.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('financeProfitBarChart');
            if (!canvas || typeof window.Chart === 'undefined') return;

            const bars = @json($dailyBars);
            new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: bars.map(b => b.label),
                    datasets: [
                        {
                            label: 'Penjualan',
                            data: bars.map(b => b.revenue),
                            backgroundColor: '#15803D',
                            borderRadius: 6
                        },
                        {
                            label: 'Laba Kotor',
                            data: bars.map(b => b.gross_profit),
                            backgroundColor: '#86EFAC',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom' } },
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
