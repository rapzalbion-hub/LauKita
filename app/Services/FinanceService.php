<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Purchase;
use App\Models\Refund;
use Carbon\Carbon;

class FinanceService
{
    public function getFinancialSummary(?string $startDate = null, ?string $endDate = null): array
    {
        $start = $startDate ? Carbon::parse($startDate)->startOfDay() : Carbon::now('Asia/Jakarta')->startOfMonth();
        $end = $endDate ? Carbon::parse($endDate)->endOfDay() : Carbon::now('Asia/Jakarta')->endOfMonth();

        // Accrual Orders: Confirmed/Active/Completed orders within period (by delivery_date or created_at)
        $validOrders = Order::with('items')
            ->whereBetween('delivery_date', [$start->toDateString(), $end->toDateString()])
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->get();

        // Nilai pesanan produk (subtotal produk tanpa ongkir) & Total nilai pesanan (dengan ongkir)
        $productSalesRevenue = round((float) $validOrders->sum('subtotal'), 2);
        $shippingRevenue = round((float) $validOrders->sum('shipping_fee'), 2);
        $totalOrderValue = round((float) $validOrders->sum('total_amount'), 2);

        // HPP produk yang terjual (menggunakan snapshot HPP saat pesanan dibuat)
        $totalHppSold = round((float) $validOrders->sum('total_hpp_snapshot'), 2);

        // Laba Kotor = Penjualan Produk - HPP Produk yang Terjual
        $grossProfit = round($productSalesRevenue - $totalHppSold, 2);

        // Pembayaran yang benar-benar diterima (Cashflow In): tidak boleh double counting DP + Pelunasan
        $verifiedPayments = Payment::where('verification_status', 'verified')
            ->whereBetween('transaction_date', [$start, $end])
            ->get();

        $dpReceived = round((float) $verifiedPayments->where('transaction_type', 'dp')->sum('amount'), 2);
        $pelunasanReceived = round((float) $verifiedPayments->whereIn('transaction_type', ['pelunasan', 'tambahan'])->sum('amount'), 2);
        $totalCashReceived = round((float) $verifiedPayments->sum('amount'), 2);

        $cashByMethod = [
            'tunai' => round((float) $verifiedPayments->where('payment_method', 'tunai')->sum('amount'), 2),
            'transfer_bank' => round((float) $verifiedPayments->where('payment_method', 'transfer_bank')->sum('amount'), 2),
            'qris' => round((float) $verifiedPayments->where('payment_method', 'qris')->sum('amount'), 2),
        ];

        // Piutang / Sisa Pembayaran Pelanggan dari pesanan aktif
        $customerReceivables = round((float) $validOrders->sum('remaining_amount'), 2);

        // Refund pada periode tersebut
        $refunds = Refund::whereBetween('cancelled_at', [$start, $end])
            ->whereIn('status', ['pending', 'completed'])
            ->get();

        $totalRefunds = round((float) $refunds->sum('refund_amount'), 2);
        $completedRefundsCashOut = round((float) $refunds->where('status', 'completed')->sum('refund_amount'), 2);

        // Pengeluaran (Expenses) pada periode tersebut
        $expenses = Expense::whereBetween('expense_date', [$start->toDateString(), $end->toDateString()])->get();

        // Pisahkan pengeluaran operasional non-bahan dari pembelian bahan agar tidak double counting dengan HPP
        $operationalExpenses = round((float) $expenses->where('category', '!=', 'pembelian_bahan')->sum('amount'), 2);
        $ingredientPurchaseExpenses = round((float) $expenses->where('category', 'pembelian_bahan')->sum('amount'), 2);
        $totalAllExpenses = round((float) $expenses->sum('amount'), 2);

        $expensesByCategory = [];
        foreach (Expense::categories() as $code => $label) {
            $expensesByCategory[$code] = [
                'label' => $label,
                'amount' => round((float) $expenses->where('category', $code)->sum('amount'), 2),
            ];
        }

        // Laba Bersih Operasional = Laba Kotor - Biaya Operasional
        $netOperatingProfit = round($grossProfit - $operationalExpenses, 2);

        // Cashflow Bersih = Pembayaran Diterima - Refund Dibayarkan - Seluruh Pengeluaran Kas
        $netCashflow = round($totalCashReceived - $completedRefundsCashOut - $totalAllExpenses, 2);

        return [
            'period_start' => $start->toDateString(),
            'period_end' => $end->toDateString(),
            'orders_count' => $validOrders->count(),
            'total_boxes_sold' => (int) $validOrders->sum('total_boxes'),
            'product_sales_revenue' => $productSalesRevenue,
            'shipping_revenue' => $shippingRevenue,
            'total_order_value' => $totalOrderValue,
            'total_hpp_sold' => $totalHppSold,
            'gross_profit' => $grossProfit,
            'operational_expenses' => $operationalExpenses,
            'ingredient_purchase_expenses' => $ingredientPurchaseExpenses,
            'total_expenses' => $totalAllExpenses,
            'expenses_by_category' => $expensesByCategory,
            'net_operating_profit' => $netOperatingProfit,
            'dp_received' => $dpReceived,
            'pelunasan_received' => $pelunasanReceived,
            'total_cash_received' => $totalCashReceived,
            'cash_by_method' => $cashByMethod,
            'customer_receivables' => $customerReceivables,
            'total_refunds' => $totalRefunds,
            'completed_refunds_cash_out' => $completedRefundsCashOut,
            'net_cashflow' => $netCashflow,
        ];
    }
}
