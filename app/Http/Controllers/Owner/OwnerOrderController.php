<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Refund;
use App\Services\CancellationService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OwnerOrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentService $paymentService,
        protected CancellationService $cancellationService
    ) {}

    public function index(Request $request)
    {
        $query = Order::with(['items', 'payments']);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_whatsapp', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'menunggu') {
                $query->whereIn('status', ['pesanan_dibuat', 'menunggu_dp']);
            } elseif ($status === 'produksi') {
                $query->whereIn('status', ['dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman']);
            } elseif ($status !== 'semua') {
                $query->where('status', $status);
            }
        }

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($date = $request->query('delivery_date')) {
            $query->whereDate('delivery_date', $date);
        }

        if ($productId = $request->query('product_id')) {
            $query->whereHas('items', fn ($q) => $q->where('product_id', $productId));
        }

        if ($request->query('export') === 'csv') {
            return $this->exportCsv($query->latest('id')->get());
        }

        $orders = $query->latest('id')->paginate(12)->withQueryString();

        $counts = [
            'total' => Order::count(),
            'menunggu_dp' => Order::whereIn('status', ['pesanan_dibuat', 'menunggu_dp'])->count(),
            'produksi' => Order::whereIn('status', ['dalam_produksi', 'packing', 'siap_dikirim'])->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
        ];

        $products = Product::orderBy('name')->get();

        return view('owner.orders.index', [
            'orders' => $orders,
            'counts' => $counts,
            'products' => $products,
            'activeTab' => $request->query('status', 'semua'),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'payments.verifier', 'statusHistories.changedByUser', 'refund']);

        return view('owner.orders.show', [
            'order' => $order,
        ]);
    }

    public function confirm(Request $request, Order $order)
    {
        // Verifikasi juga payment pending jika ada
        $pendingPayment = $order->payments()->where('verification_status', 'pending')->first();
        if ($pendingPayment) {
            $this->paymentService->verifyPayment($pendingPayment, true, $request->input('notes', 'Diverifikasi bersamaan dengan konfirmasi pesanan.'));
        }

        $this->orderService->updateOrderStatus(
            $order,
            'dikonfirmasi',
            $request->input('notes', 'Pesanan telah dikonfirmasi oleh Owner dan masuk jadwal produksi.')
        );

        return back()->with('success', "Pesanan {$order->order_number} berhasil dikonfirmasi dan masuk ke jadwal produksi.");
    }

    public function reject(Request $request, Order $order)
    {
        $this->orderService->updateOrderStatus(
            $order,
            'ditolak',
            $request->input('notes', 'Pesanan ditolak oleh Owner.')
        );

        return back()->with('success', "Pesanan {$order->order_number} telah ditolak.");
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'string'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->orderService->updateOrderStatus($order, $validated['status'], $validated['notes'] ?? null);

        return back()->with('success', "Status pesanan {$order->order_number} diperbarui menjadi {$order->fresh()->status_label}.");
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        $approved = $request->input('action', 'approve') === 'approve';
        $this->paymentService->verifyPayment($payment, $approved, $request->input('notes'));

        return back()->with('success', $approved
            ? "Pembayaran {$payment->payment_number} berhasil diverifikasi."
            : "Pembayaran {$payment->payment_number} telah ditolak.");
    }

    public function recordPayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'transaction_type' => ['required', 'in:dp,tambahan,pelunasan'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'payment_method' => ['required', 'in:transfer_bank,qris,tunai'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->paymentService->submitPayment($order, [
            'transaction_type' => $validated['transaction_type'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? 'Dicatat langsung oleh Owner.',
            'auto_verify' => true,
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat dan diverifikasi.');
    }

    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:4', 'max:500'],
        ]);

        $refund = $this->cancellationService->cancelOrder($order, $validated['reason'], auth()->id());

        return back()->with('success', "Pesanan {$order->order_number} dibatalkan. Nominal refund: Rp" . number_format((float) $refund->refund_amount, 0, ',', '.'));
    }

    public function processRefund(Request $request, Refund $refund)
    {
        $this->cancellationService->markRefundCompleted($refund, [
            'refund_method' => $request->input('refund_method', 'transfer_bank'),
            'notes' => $request->input('notes', 'Refund telah ditransfer ke rekening pelanggan.'),
            'processed_by' => auth()->id(),
        ]);

        return back()->with('success', "Pengembalian dana {$refund->refund_number} berhasil ditandai selesai.");
    }

    public function invoice(Request $request, Order $order)
    {
        $order->load(['items', 'payments', 'refund']);

        if ($request->query('download') === 'pdf') {
            $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);
            return $pdf->download("Invoice-{$order->order_number}.pdf");
        }

        return view('pdf.invoice', ['order' => $order]);
    }

    protected function exportCsv($orders)
    {
        $filename = 'pesanan-ayamqu-' . now()->format('Ymd-His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($orders) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['No. Pesanan', 'Pelanggan', 'WhatsApp', 'Tanggal Kirim', 'Total Box', 'Subtotal', 'Ongkir', 'Total', 'DP', 'Dibayar', 'Sisa', 'Status', 'Status Pembayaran']);
            foreach ($orders as $o) {
                fputcsv($out, [
                    $o->order_number,
                    $o->customer_name,
                    $o->customer_whatsapp,
                    $o->delivery_date->format('Y-m-d'),
                    $o->total_boxes,
                    $o->subtotal,
                    $o->shipping_fee,
                    $o->total_amount,
                    $o->dp_amount,
                    $o->paid_amount,
                    $o->remaining_amount,
                    $o->status_label,
                    $o->payment_status_label,
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
