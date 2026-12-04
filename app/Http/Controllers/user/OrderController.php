<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Services\ImageUploadService;
use App\Services\InvoicePdfService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private ImageUploadService $imageService,
        private InvoicePdfService  $pdfService
    ) {}

    public function index(Request $request)
    {
        $query = Order::with(['items', 'latestPayment'])
            ->where('user_id', auth()->id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('user.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items.product', 'items.variant', 'payments']);
        $timeline = $order->timeline;

        return view('user.orders.show', compact('order', 'timeline'));
    }

    public function uploadLunas(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);

        if ($order->status !== 'waiting_lunas') {
            return back()->with('error', 'Pesanan ini tidak memerlukan pelunasan saat ini.');
        }

        $request->validate([
            'proof'  => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'amount' => 'required|numeric|min:1',
        ]);

        $proofPath = $this->imageService->uploadPaymentProof($request->file('proof'));

        Payment::create([
            'order_id'     => $order->id,
            'payment_type' => 'lunas',
            'amount'       => $request->amount,
            'proof'        => $proofPath,
            'status'       => 'pending',
        ]);

        $order->update(['status' => 'waiting_verification']);

        return back()->with('success', 'Bukti pelunasan berhasil diupload. Menunggu verifikasi.');
    }

    public function downloadInvoice(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);
        return $this->pdfService->download($order);
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) abort(403);

        if (!in_array($order->status, ['waiting_payment'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan pada status ini.');
        }

        // Restore stock
        foreach ($order->items as $item) {
            $item->variant?->increment('stock', $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
