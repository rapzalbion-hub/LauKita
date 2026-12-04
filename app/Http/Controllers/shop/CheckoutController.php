<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Notification;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function __construct(private ImageUploadService $imageService) {}

    // ─── Step 1: Address + Payment Type ──────────────────────────

    public function index()
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load(['items.product', 'items.variant']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu kosong.');
        }

        return view('shop.checkout', compact('cart'));
    }

    // ─── Step 2: Process checkout → Create order ─────────────────

    public function store(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'address'      => 'required|string',
            'city'         => 'required|string|max:100',
            'province'     => 'required|string|max:100',
            'postal_code'  => 'required|string|max:10',
            'payment_type' => 'required|in:full,dp',
        ]);

        $user = auth()->user();
        $cart = $user->getOrCreateCart();
        $cart->load(['items.product', 'items.variant']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang kamu kosong.');
        }

        // Validate stock for all items
        foreach ($cart->items as $item) {
            if ($item->variant->stock < $item->quantity) {
                return back()->with('error', "Stok {$item->product->title} ({$item->variant->size}/{$item->variant->color}) tidak mencukupi.");
            }
        }

        DB::beginTransaction();
        try {
            $subtotal = $cart->total;
            $shipping = 0; // Admin will set later or use flat rate
            $total    = $subtotal + $shipping;

            // DP calculation
            $dpAmount         = null;
            $remainingPayment = null;
            $deadlinePayment  = null;

            if ($request->payment_type === 'dp') {
                $dpAmount         = round($total * 0.5);
                $remainingPayment = $total - $dpAmount;
                $deadlinePayment  = now()->addDays(14);
            }

            // Create order
            $order = Order::create([
                'user_id'          => $user->id,
                'invoice'          => 'INV-' . strtoupper(Str::random(8)) . '-' . date('Ymd'),
                'payment_type'     => $request->payment_type,
                'subtotal'         => $subtotal,
                'shipping'         => $shipping,
                'total'            => $total,
                'dp_amount'        => $dpAmount,
                'remaining_payment'=> $remainingPayment,
                'deadline_payment' => $deadlinePayment,
                'shipping_address' => [
                    'name'        => $request->name,
                    'phone'       => $request->phone,
                    'address'     => $request->address,
                    'city'        => $request->city,
                    'province'    => $request->province,
                    'postal_code' => $request->postal_code,
                ],
                'status' => 'waiting_payment',
            ]);

            // Create order items + reduce stock
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id'           => $order->id,
                    'product_id'         => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name'       => $item->product->title,
                    'variant_size'       => $item->variant->size,
                    'variant_color'      => $item->variant->color,
                    'quantity'           => $item->quantity,
                    'price'              => $item->price,
                    'subtotal'           => $item->subtotal,
                ]);

                // Decrement stock
                $item->variant->decrement('stock', $item->quantity);
            }

            // Clear cart
            $cart->items()->delete();

            DB::commit();

            return redirect()
                ->route('checkout.payment', $order)
                ->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // ─── Step 3: Upload Payment Page ─────────────────────────────

    public function payment(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('shop.checkout-payment', compact('order'));
    }

    // ─── Step 4: Upload Payment Proof ────────────────────────────

    public function uploadPayment(Request $request, Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'proof'  => 'required|image|mimes:jpeg,jpg,png|max:5120',
            'amount' => 'required|numeric|min:1',
        ]);

        $proofPath = $this->imageService->uploadPaymentProof($request->file('proof'));

        // Determine payment type label
        $paymentTypeLabel = match ($order->status) {
            'waiting_payment' => $order->payment_type === 'dp' ? 'dp' : 'full',
            'waiting_lunas'   => 'lunas',
            default           => 'full',
        };

        Payment::create([
            'order_id'     => $order->id,
            'payment_type' => $paymentTypeLabel,
            'amount'       => $request->amount,
            'proof'        => $proofPath,
            'status'       => 'pending',
        ]);

        // Update order status
        $order->update(['status' => 'waiting_verification']);

        return redirect()
            ->route('user.orders.show', $order)
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }
}
