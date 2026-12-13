<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Services\FinanceService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class OwnerDashboardController extends Controller
{
    public function __construct(
        protected FinanceService $financeService
    ) {}

    public function index(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $dateParam = $request->query('date');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isRangeMode) {
            $selectedDate = $todayDate;
            $periodStart = $today->copy();
            $periodEnd = $today->copy()->addDays(6);
            $periodTitle = '7 Hari Kedepan';
            $periodSubtitle = $periodStart->translatedFormat('d M') . ' - ' . $periodEnd->translatedFormat('d M Y');
        } else {
            try {
                $parsedDate = Carbon::parse($dateParam, 'Asia/Jakarta')->startOfDay();
            } catch (\Throwable) {
                $parsedDate = $today->copy();
            }
            $selectedDate = $parsedDate->toDateString();
            $periodStart = $parsedDate->copy();
            $periodEnd = $parsedDate->copy();
            $periodTitle = $selectedDate === $todayDate
                ? 'Hari Ini'
                : $parsedDate->translatedFormat('d M Y');
            $periodSubtitle = $parsedDate->translatedFormat('d M Y');
        }

        $monthStart = $periodStart->copy()->startOfMonth();
        $monthEnd = $periodStart->copy()->endOfMonth();

        // Statistik Periode Terpilih (Default: 7 Hari Kedepan, atau Tanggal Pilihan)
        $periodOrders = Order::with('items')
            ->whereDate('delivery_date', '>=', $periodStart->toDateString())
            ->whereDate('delivery_date', '<=', $periodEnd->toDateString())
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->orderBy('delivery_date')
            ->orderBy('delivery_time')
            ->get();

        $salesPeriod = (float) $periodOrders->sum('total_amount');
        $ordersPeriodCount = $periodOrders->count();
        $boxesPeriodCount = (int) $periodOrders->sum('total_boxes');
        $tumpengPeriodCount = (int) $periodOrders->sum('total_tumpeng');
        $maxDailyBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);

        $periodInProductionCount = $periodOrders->whereIn('status', ['dalam_produksi', 'packing'])->count();
        $periodCompletedCount = $periodOrders->where('status', 'selesai')->count();

        // Satu query rentang 14 hari (7 hari sebelumnya s/d 7 hari kedepan) untuk jadwal & grafik
        $summaryStart = $isRangeMode ? $today->copy() : $periodStart->copy();
        $windowStart = $summaryStart->copy()->subDays(7)->toDateString();
        $windowEnd = $summaryStart->copy()->addDays(6)->toDateString();

        $windowOrdersByDate = Order::whereDate('delivery_date', '>=', $windowStart)
            ->whereDate('delivery_date', '<=', $windowEnd)
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->get(['delivery_date', 'total_boxes', 'total_tumpeng', 'total_amount'])
            ->groupBy(fn (Order $order) => $order->delivery_date->toDateString());

        // Ringkasan Harian 7 Hari Kedepan (untuk navigasi cepat per tanggal)
        $dailyScheduleSummary = [];
        $chartLabels = [];
        $currentWeekData = [];
        $previousWeekData = [];

        for ($i = 0; $i < 7; $i++) {
            $dayCarbon = $summaryStart->copy()->addDays($i);
            $dayStr = $dayCarbon->toDateString();
            $prevDayStr = $dayCarbon->copy()->subDays(7)->toDateString();

            $dayOrders = $windowOrdersByDate->get($dayStr, collect());
            $prevDayOrders = $windowOrdersByDate->get($prevDayStr, collect());
            $dayTotalAmount = (float) $dayOrders->sum('total_amount');

            $dailyScheduleSummary[] = [
                'date' => $dayStr,
                'label' => $dayCarbon->translatedFormat('D, d M'),
                'orders_count' => $dayOrders->count(),
                'total_boxes' => (int) $dayOrders->sum('total_boxes'),
                'total_tumpeng' => (int) $dayOrders->sum('total_tumpeng'),
                'total_amount' => $dayTotalAmount,
            ];

            $chartLabels[] = $dayCarbon->translatedFormat('d M');
            $currentWeekData[] = $dayTotalAmount;
            $previousWeekData[] = (float) $prevDayOrders->sum('total_amount');
        }

        // Statistik Bulan Ini & Keseluruhan
        $monthSummary = $this->financeService->getFinancialSummary(
            $monthStart->toDateString(),
            $monthEnd->toDateString()
        );

        $unpaidOrdersCount = Order::whereIn('payment_status', ['belum_bayar', 'dp_menunggu_verifikasi'])
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->count();
        $inProductionCount = $periodInProductionCount;
        $completedOrdersCount = $periodCompletedCount;
        $totalUnpaidAmount = (float) Order::whereNotIn('status', ['dibatalkan', 'ditolak'])->sum('remaining_amount');

        // Grafik Produk Terlaris pada periode terpilih (fallback ke semua jika kosong)
        $topProducts = OrderItem::selectRaw('product_name, SUM(quantity) as total_qty')
            ->whereHas('order', function ($q) use ($periodStart, $periodEnd) {
                $q->whereNotIn('status', ['dibatalkan', 'ditolak'])
                    ->whereDate('delivery_date', '>=', $periodStart->toDateString())
                    ->whereDate('delivery_date', '<=', $periodEnd->toDateString());
            })
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        $packageProducts = Product::query()
            ->whereIn('code', ['PKT-A', 'PKT-B', 'PKT-C'])
            ->orderBy('code')
            ->get(['id', 'code', 'name']);
        $packageQuantities = OrderItem::query()
            ->selectRaw('product_id, SUM(quantity) as total_qty')
            ->whereIn('product_id', $packageProducts->pluck('id'))
            ->whereHas('order', function ($q) use ($periodStart, $periodEnd) {
                $q->whereNotIn('status', ['dibatalkan', 'ditolak'])
                    ->whereDate('delivery_date', '>=', $periodStart->toDateString())
                    ->whereDate('delivery_date', '<=', $periodEnd->toDateString());
            })
            ->groupBy('product_id')
            ->pluck('total_qty', 'product_id');
        $packageMixLabels = $packageProducts->pluck('name')->values();
        $packageMixData = $packageProducts
            ->map(fn (Product $product) => (int) ($packageQuantities[$product->id] ?? 0))
            ->values();

        // Daftar Pesanan sesuai periode/tanggal terpilih
        $latestOrders = $periodOrders->take(10);

        // Notifikasi & Alert Operasional
        $lowStockIngredients = Ingredient::with('unit')
            ->whereColumn('current_stock', '<=', 'minimum_stock')
            ->get();

        $pendingVerificationsCount = Payment::where('verification_status', 'pending')->count();
        $notifications = auth()->user()?->notifications()->latest()->limit(6)->get() ?? collect();

        return view('owner.dashboard', [
            'today' => $today,
            'todayDate' => $todayDate,
            'date' => $isRangeMode ? '7days' : $selectedDate,
            'selectedDate' => $selectedDate,
            'isRangeMode' => $isRangeMode,
            'periodTitle' => $periodTitle,
            'periodSubtitle' => $periodSubtitle,
            'dailyScheduleSummary' => $dailyScheduleSummary,
            'salesToday' => $salesPeriod,
            'ordersTodayCount' => $ordersPeriodCount,
            'boxesTodayCount' => $boxesPeriodCount,
            'tumpengPeriodCount' => $tumpengPeriodCount,
            'maxDailyBoxes' => $maxDailyBoxes,
            'unpaidOrdersCount' => $unpaidOrdersCount,
            'inProductionCount' => $inProductionCount,
            'completedOrdersCount' => $completedOrdersCount,
            'totalUnpaidAmount' => $totalUnpaidAmount,
            'monthSummary' => $monthSummary,
            'chartLabels' => $chartLabels,
            'currentWeekData' => $currentWeekData,
            'previousWeekData' => $previousWeekData,
            'topProducts' => $topProducts,
            'packageMixLabels' => $packageMixLabels,
            'packageMixData' => $packageMixData,
            'latestOrders' => $latestOrders,
            'lowStockIngredients' => $lowStockIngredients,
            'pendingVerificationsCount' => $pendingVerificationsCount,
            'notifications' => $notifications,
        ]);
    }
}
