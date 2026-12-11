<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EmployeeOrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentService $paymentService
    ) {}

    public function index(Request $request): View
    {
        $query = Order::with(['items', 'payments']);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($builder) use ($search) {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_whatsapp', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $orders = $query->latest('id')->paginate(15)->withQueryString();
        $pendingPayments = Payment::with('order')
            ->where('verification_status', 'pending')
            ->latest('transaction_date')
            ->limit(12)
            ->get();

        return view('employee.orders.index', [
            'orders' => $orders,
            'pendingPayments' => $pendingPayments,
            'statusLabels' => Order::statusLabels(),
            'paymentStatusLabels' => Order::paymentStatusLabels(),
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['items', 'payments.verifier', 'statusHistories.changedByUser', 'refund']);

        return view('employee.orders.show', ['order' => $order]);
    }

    public function confirm(Request $request, Order $order)
    {
        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->orderService->confirmOrder(
            $order,
            $validated['notes'] ?? 'Detail pesanan diperiksa oleh Admin Pesanan.',
            auth()->id()
        );

        return back()->with('success', "Pesanan {$order->order_number} berhasil dikonfirmasi.");
    }

    public function reject(Request $request, Order $order)
    {
        if ($order->confirmed_at || ! in_array($order->status, ['menunggu_dp', 'dikonfirmasi'], true)) {
            throw ValidationException::withMessages(['order' => 'Pesanan yang sudah dikonfirmasi atau diproses tidak dapat ditolak dari antrean admin.']);
        }
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $this->orderService->updateOrderStatus($order, 'ditolak', $validated['reason'], auth()->id());

        return back()->with('success', "Pesanan {$order->order_number} ditolak dan pelanggan telah diberi notifikasi jika menggunakan akun.");
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'notes' => ['required_if:action,reject', 'nullable', 'string', 'min:5', 'max:500'],
        ]);

        $this->paymentService->verifyPayment(
            $payment,
            $validated['action'] === 'approve',
            $validated['notes'] ?? null,
            auth()->id()
        );

        return back()->with('success', $validated['action'] === 'approve'
            ? "Pembayaran {$payment->payment_number} berhasil diverifikasi."
            : "Pembayaran {$payment->payment_number} ditolak; pelanggan diberi alasan penolakan.");
    }

    public function invoice(Order $order)
    {
        $order->load(['items', 'payments', 'refund']);
        $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);

        return $pdf->download("Invoice-{$order->order_number}.pdf");
    }
}
