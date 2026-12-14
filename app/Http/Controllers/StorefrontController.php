<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutOrderRequest;
use App\Http\Requests\UploadPaymentProofRequest;
use App\Models\DeliveryArea;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Services\CancellationService;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class StorefrontController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected PaymentService $paymentService,
        protected CancellationService $cancellationService
    ) {}

    public function home()
    {
        $featuredProducts = Product::with('category')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $categories = ProductCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('customer.home', [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function menu(Request $request)
    {
        $categorySlug = $request->query('category');
        $search = $request->query('q');

        $categories = ProductCategory::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $productsQuery = Product::with(['category', 'recipes.ingredient.unit'])
            ->where('is_active', true);

        if ($categorySlug && $categorySlug !== 'semua') {
            $productsQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if ($search) {
            $productsQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $products = $productsQuery->orderBy('id')->get();

        return view('customer.menu', [
            'categories' => $categories,
            'products' => $products,
            'activeCategory' => $categorySlug ?: 'semua',
            'search' => $search,
            'cartCount' => $this->getCartCount(),
            'cart' => session('catering_cart', []),
        ]);
    }

    public function showProduct(string $slug)
    {
        $product = Product::with(['category', 'recipes.ingredient.unit'])
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $relatedProducts = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->limit(3)
            ->get();

        return view('customer.product-detail', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function cart()
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSessionCartSummary($cart);

        return view('customer.cart', [
            'cart' => $cart,
            'summary' => $summary,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:255'],
            'redirect_to' => ['nullable', 'string'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $minOrder = $product->counts_toward_box_capacity
            ? 1
            : max(1, (int) $product->min_order);

        $qty = max($minOrder, (int) $validated['quantity']);

        $cart = session('catering_cart', []);
        $pId = (string) $product->id;

        if (isset($cart[$pId])) {
            $cart[$pId]['quantity'] += $qty;
            if (! empty($validated['notes'])) {
                $cart[$pId]['notes'] = $validated['notes'];
            }
        } else {
            $cart[$pId] = [
                'product_id' => $product->id,
                'quantity' => $qty,
                'notes' => $validated['notes'] ?? null,
            ];
        }

        session(['catering_cart' => $cart]);

        if (($validated['redirect_to'] ?? '') === 'checkout') {
            return redirect()->route('checkout.index')->with('success', "{$product->name} ({$qty} {$product->unit}) ditambahkan ke form pemesanan.");
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} ({$qty} {$product->unit}) berhasil ditambahkan ke keranjang.");
    }

    public function updateCart(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $cart = [];
        foreach ($validated['items'] as $row) {
            $qty = (int) $row['quantity'];
            if ($qty <= 0) {
                continue;
            }
            $product = Product::find($row['product_id']);
            if (! $product) {
                continue;
            }

            $minOrder = $product->counts_toward_box_capacity
                ? 1
                : max(1, (int) $product->min_order);

            if ($qty < $minOrder) {
                return back()->withErrors([
                    'quantity' => "Minimum order untuk {$product->name} adalah {$minOrder} {$product->unit}.",
                ])->withInput();
            }

            $cart[(string) $product->id] = [
                'product_id' => $product->id,
                'quantity' => $qty,
                'notes' => $row['notes'] ?? null,
            ];
        }

        session(['catering_cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Keranjang pesanan berhasil diperbarui.');
    }

    public function removeFromCart(int $productId)
    {
        $cart = session('catering_cart', []);
        unset($cart[(string) $productId]);
        session(['catering_cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $cart = session('catering_cart', []);
        $allProducts = Product::with('category')->where('is_active', true)->orderBy('id')->get();

        // Allow direct quick checkout if cart is empty by pre-filling Paket A (50 box) or user selection
        if (empty($cart) && $request->filled('product_id')) {
            $prod = Product::find($request->integer('product_id'));
            if ($prod) {
                $min = $prod->counts_toward_box_capacity ? max(20, (int) $prod->min_order) : 1;
                $cart[(string) $prod->id] = [
                    'product_id' => $prod->id,
                    'quantity' => $min,
                    'notes' => null,
                ];
                session(['catering_cart' => $cart]);
            }
        }

        $summary = $this->buildSessionCartSummary($cart);
        $totalBoxes = (int) ($summary['total_boxes'] ?? 0);
        $defaultLeadDays = $totalBoxes >= 101 ? 7 : 3;
        $selectedDate = $request->query('date', Carbon::now('Asia/Jakarta')->addDays($defaultLeadDays + 1)->toDateString());
        $capacityInfo = $this->orderService->getAvailableCapacityForDate($selectedDate);
        $deliveryAreas = DeliveryArea::where('is_active', true)->orderBy('name')->get();

        return view('customer.checkout', [
            'cart' => $cart,
            'allProducts' => $allProducts,
            'summary' => $summary,
            'selectedDate' => $selectedDate,
            'capacityInfo' => $capacityInfo,
            'deliveryAreas' => $deliveryAreas,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function checkCapacity(Request $request)
    {
        $date = $request->query('date', Carbon::now('Asia/Jakarta')->addDays(4)->toDateString());
        $info = $this->orderService->getAvailableCapacityForDate($date);

        return response()->json($info);
    }

    public function storeCheckout(CheckoutOrderRequest $request)
    {
        $itemsPayload = [];

        if ($request->filled('items')) {
            foreach ($request->input('items', []) as $row) {
                if ((int) ($row['quantity'] ?? 0) > 0) {
                    $itemsPayload[] = [
                        'product_id' => (int) $row['product_id'],
                        'quantity' => (int) $row['quantity'],
                        'notes' => $row['notes'] ?? null,
                    ];
                }
            }
        } else {
            $cart = session('catering_cart', []);
            foreach ($cart as $row) {
                if ((int) ($row['quantity'] ?? 0) > 0) {
                    $itemsPayload[] = $row;
                }
            }
        }

        $order = $this->orderService->createOrder([
            'user_id' => auth()->id(),
            'customer_name' => $request->input('customer_name'),
            'customer_whatsapp' => $request->input('customer_whatsapp'),
            'customer_email' => $request->input('customer_email'),
            'delivery_area_name' => $request->input('delivery_area_name', 'Bojonegoro'),
            'delivery_address' => $request->input('delivery_address'),
            'delivery_date' => $request->input('delivery_date'),
            'delivery_time' => $request->input('delivery_time', '10:00'),
            'notes' => $request->input('notes'),
            'items' => $itemsPayload,
        ]);

        session()->forget('catering_cart');

        return redirect()
            ->route('payment.show', $order->order_number)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat. Silakan lakukan pembayaran DP 50%.");
    }

    public function showPayment(string $orderNumber)
    {
        $order = Order::with(['items.product', 'payments', 'statusHistories'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();
        abort_if(auth()->check() && $order->user_id && $order->user_id !== auth()->id(), 403);

        return view('customer.payment', [
            'order' => $order,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function submitPayment(UploadPaymentProofRequest $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        abort_if(auth()->check() && $order->user_id && $order->user_id !== auth()->id(), 403);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = \App\Services\MediaStorage::store($request->file('proof_file'), 'payments');
        }

        $this->paymentService->submitPayment($order, [
            'transaction_type' => $request->input('transaction_type', $order->paid_amount > 0 ? 'pelunasan' : 'dp'),
            'payment_method' => $request->input('payment_method'),
            'sender_bank' => $request->input('sender_bank'),
            'amount' => $request->input('amount'),
            'transaction_date' => $request->input('transaction_date') ? Carbon::parse($request->input('transaction_date')) : now(),
            'proof_path' => $proofPath,
            'notes' => $request->input('notes'),
            'auto_verify' => false,
        ]);

        return redirect()
            ->route('tracking.index', [
                'order_number' => $order->order_number,
                'whatsapp' => $order->customer_whatsapp,
            ])
            ->with('success', 'Bukti pembayaran berhasil dikirim dan sedang menunggu verifikasi Owner.');
    }

    public function tracking(Request $request)
    {
        $orderNumber = trim((string) $request->query('order_number', ''));
        $whatsapp = trim((string) $request->query('whatsapp', ''));
        $order = null;
        $lookupError = null;

        if ($orderNumber !== '') {
            $query = Order::with(['items.product', 'payments', 'statusHistories', 'refund'])
                ->where('order_number', $orderNumber);

            if ($whatsapp !== '') {
                $cleanWa = preg_replace('/[^0-9]/', '', $whatsapp);
                $candidate = $query->first();
                if ($candidate) {
                    $dbWa = preg_replace('/[^0-9]/', '', $candidate->customer_whatsapp);
                    if (str_ends_with($dbWa, substr($cleanWa, -8)) || $candidate->customer_whatsapp === $whatsapp) {
                        $order = $candidate;
                    } else {
                        $lookupError = 'Nomor WhatsApp tidak cocok dengan nomor pesanan tersebut.';
                    }
                } else {
                    $lookupError = "Pesanan dengan nomor {$orderNumber} tidak ditemukan.";
                }
            } else {
                $order = $query->first();
                if (! $order) {
                    $lookupError = "Pesanan dengan nomor {$orderNumber} tidak ditemukan.";
                }
            }
        } else {
            // Tampilkan contoh pesanan terbaru jika user membuka halaman tracking dari menu navigasi untuk kemudahan eksplorasi
            $order = Order::with(['items.product', 'payments', 'statusHistories', 'refund'])
                ->latest('id')
                ->first();
        }

        return view('customer.tracking', [
            'order' => $order,
            'orderNumber' => $orderNumber ?: ($order?->order_number ?? ''),
            'whatsapp' => $whatsapp ?: ($order?->customer_whatsapp ?? ''),
            'lookupError' => $lookupError,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function customerOrders()
    {
        $user = auth()->user();
        $orders = Order::with(['items', 'payments', 'refund'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id);
                if ($user->phone) {
                    $q->orWhere('customer_whatsapp', $user->phone);
                }
            })
            ->latest('id')
            ->paginate(10);

        return view('customer.my-orders', [
            'orders' => $orders,
            'cartCount' => $this->getCartCount(),
        ]);
    }

    public function downloadInvoice(Request $request, string $orderNumber)
    {
        $order = Order::with(['items', 'payments', 'refund'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $user = auth()->user();
        $dbWa = preg_replace('/[^0-9]/', '', (string) $order->customer_whatsapp);
        $queryWa = preg_replace('/[^0-9]/', '', (string) $request->query('whatsapp', ''));

        $isOwnerByAccount = $user && (
            ($order->user_id && $order->user_id === $user->id)
            || ($user->phone && preg_replace('/[^0-9]/', '', (string) $user->phone) === $dbWa && $dbWa !== '')
            || $user->isOwner()
            || $user->isEmployeeType('admin_pesanan')
        );
        $isSessionOwner = ! $order->user_id && session('last_checkout_order_number') === $order->order_number;
        $isMatchedByWhatsapp = strlen($queryWa) >= 8 && $dbWa !== '' && str_ends_with($dbWa, substr($queryWa, -8));

        abort_unless($isOwnerByAccount || $isSessionOwner || $isMatchedByWhatsapp, 403);

        $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);

        return $pdf->download("Invoice-{$order->order_number}.pdf");
    }

    public function cancelCustomerOrder(Request $request, Order $order)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
            'customer_whatsapp' => ['nullable', 'string', 'max:30'],
            'refund_account' => [(float) $order->paid_amount > 0 ? 'required' : 'nullable', 'string', 'max:200'],
        ], [
            'reason.required' => 'Alasan pembatalan wajib diisi.',
            'reason.min' => 'Alasan pembatalan minimal 5 karakter.',
            'refund_account.required' => 'Masukkan bank/e-wallet dan nomor rekening tujuan pengembalian dana.',
        ]);

        $user = auth()->user();
        $dbWa = preg_replace('/[^0-9]/', '', (string) $order->customer_whatsapp);
        $inputWa = preg_replace('/[^0-9]/', '', (string) ($validated['customer_whatsapp'] ?? ''));

        $isOwnerAccount = $user && (
            ($order->user_id && $order->user_id === $user->id)
            || ($user->phone && preg_replace('/[^0-9]/', '', (string) $user->phone) === $dbWa && $dbWa !== '')
            || $user->isOwner()
        );
        $isGuestSessionOwner = ! $user && ! $order->user_id && session('last_checkout_order_number') === $order->order_number;
        $isMatchedByWhatsapp = ! $user && strlen($inputWa) >= 8 && $dbWa !== '' && str_ends_with($dbWa, substr($inputWa, -8));

        if (! $isOwnerAccount && ! $isGuestSessionOwner && ! $isMatchedByWhatsapp) {
            if (! $user) {
                throw ValidationException::withMessages([
                    'customer_whatsapp' => 'Nomor WhatsApp harus sesuai dengan data pesanan untuk membatalkan pesanan ini.',
                ]);
            }
            abort(403, 'Anda tidak berhak membatalkan pesanan ini.');
        }

        $selfCancellableStatuses = ['pesanan_dibuat', 'menunggu_dp', 'dp_diverifikasi', 'dikonfirmasi'];
        if ((! $user || ! $user->isOwner()) && ! in_array($order->status, $selfCancellableStatuses, true)) {
            throw ValidationException::withMessages([
                'cancellation' => 'Pesanan yang sudah masuk tahap produksi atau pengiriman tidak dapat dibatalkan secara mandiri. Silakan hubungi Owner melalui WhatsApp.',
            ]);
        }

        $refund = $this->cancellationService->cancelOrder(
            $order,
            $validated['reason'],
            auth()->id(),
            null,
            $validated['refund_account'] ?? null
        );

        $refundSummary = $refund->refund_amount > 0
            ? 'Estimasi pengembalian dana (Refund): Rp' . number_format((float) $refund->refund_amount, 0, ',', '.')
            : ((float) $refund->dp_paid_amount > 0
                ? 'Sesuai kebijakan H-1, DP tidak dapat dikembalikan.'
                : 'Belum ada pembayaran masuk sehingga tidak ada pengembalian dana.');

        return back()->with(
            'success',
            "Pesanan {$order->order_number} berhasil dibatalkan. {$refundSummary}"
        );
    }

    protected function buildSessionCartSummary(array $cart): array
    {
        if (empty($cart)) {
            return [
                'items' => [],
                'total_boxes' => 0,
                'total_tumpeng' => 0,
                'subtotal' => 0,
                'shipping_fee' => 0,
                'total_amount' => 0,
                'dp_percentage' => (float) Setting::getValue('dp_percentage', 50),
                'dp_amount' => 0,
                'remaining_amount' => 0,
                'total_hpp_snapshot' => 0,
            ];
        }

        return $this->orderService->calculateCartSummary(array_values($cart), 'Bojonegoro');
    }

    protected function getCartCount(): int
    {
        $cart = session('catering_cart', []);
        return count($cart);
    }
}
