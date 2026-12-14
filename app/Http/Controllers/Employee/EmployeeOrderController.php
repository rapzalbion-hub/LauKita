<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\PaymentService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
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
            $needle = '%' . mb_strtolower($search) . '%';
            $query->where(function ($builder) use ($needle) {
                $builder->whereRaw('LOWER(order_number) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(customer_name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(customer_whatsapp) LIKE ?', [$needle]);
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'menunggu_konfirmasi') {
                $query->whereNull('confirmed_at')->whereIn('status', ['pesanan_dibuat', 'menunggu_dp']);
            } elseif ($status === 'terkirim_belum_lunas') {
                $query->where('status', 'terkirim')->where('remaining_amount', '>', 0);
            } else {
                $query->where('status', $status);
            }
        }

        if ($paymentStatus = $request->query('payment_status')) {
            $query->where('payment_status', $paymentStatus);
        }

        $deliveryDate = trim((string) $request->query('delivery_date', ''));
        if ($deliveryDate !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $deliveryDate)) {
            $query->whereDate('delivery_date', $deliveryDate);
        } else {
            $deliveryDate = '';
        }

        $orders = $query->latest('id')->paginate(15)->withQueryString();
        $pendingPayments = Payment::with('order')
            ->where('verification_status', 'pending')
            ->latest('transaction_date')
            ->limit(12)
            ->get();

        $counts = [
            'pending_payments' => Payment::where('verification_status', 'pending')->count(),
            'awaiting_confirm' => Order::whereNull('confirmed_at')->whereIn('status', ['pesanan_dibuat', 'menunggu_dp'])->count(),
            'delivered_unpaid' => Order::where('status', 'terkirim')->where('remaining_amount', '>', 0)->count(),
            'active_orders' => Order::whereNotIn('status', ['selesai', 'dibatalkan', 'ditolak'])->count(),
            'total_orders' => Order::count(),
        ];

        return view('employee.orders.index', [
            'orders' => $orders,
            'pendingPayments' => $pendingPayments,
            'counts' => $counts,
            'deliveryDate' => $deliveryDate,
            'statusLabels' => Order::statusLabels(),
            'paymentStatusLabels' => Order::paymentStatusLabels(),
        ]);
    }

    public function create(Request $request): View
    {
        $products = Product::where('is_active', true)->orderBy('id')->get();
        $defaultDate = (string) $request->query('delivery_date', Carbon::now('Asia/Jakarta')->addDays(4)->toDateString());
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $defaultDate)) {
            $defaultDate = Carbon::now('Asia/Jakarta')->addDays(4)->toDateString();
        }

        return view('employee.orders.create', [
            'products' => $products,
            'districts' => OrderService::BOJONEGORO_DISTRICTS,
            'timeSlotGroups' => OrderService::DELIVERY_TIME_SLOTS,
            'paymentMethods' => OrderService::SUPPORTED_PAYMENT_METHODS,
            'defaultDate' => $defaultDate,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'customer_whatsapp' => ['required', 'string', 'min:9', 'max:30'],
            'district' => ['required', 'string', Rule::in(OrderService::BOJONEGORO_DISTRICTS)],
            'delivery_address' => ['required', 'string', 'min:10', 'max:500'],
            'delivery_date' => ['required', 'date'],
            'delivery_time' => ['required', 'string', Rule::in($this->orderService->getAllDeliveryTimeSlotValues())],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['nullable', 'integer', 'min:0', 'max:300'],
            'auto_confirm' => ['nullable', 'boolean'],
            'initial_payment_amount' => ['nullable', 'numeric', 'min:0'],
            'initial_payment_type' => ['nullable', 'in:dp,pelunasan,tambahan'],
            'initial_payment_method' => ['nullable', 'in:transfer_bank,qris,tunai'],
            'initial_proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], [
            'customer_name.required' => 'Nama pelanggan wajib diisi.',
            'customer_whatsapp.required' => 'Nomor WhatsApp pelanggan wajib diisi.',
            'district.required' => 'Kecamatan tujuan wajib dipilih.',
            'delivery_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'delivery_date.required' => 'Tanggal pengiriman wajib dipilih.',
            'delivery_time.required' => 'Jam pengiriman wajib dipilih.',
        ]);

        $selectedItems = collect($validated['items'])
            ->filter(fn ($row) => (int) ($row['quantity'] ?? 0) > 0)
            ->map(fn ($row) => [
                'product_id' => (int) $row['product_id'],
                'quantity' => (int) $row['quantity'],
            ])
            ->values()
            ->all();

        if (empty($selectedItems)) {
            throw ValidationException::withMessages([
                'items' => 'Pilih minimal satu produk dengan jumlah lebih dari 0.',
            ]);
        }

        $order = $this->orderService->createOrder([
            'customer_name' => trim($validated['customer_name']),
            'customer_whatsapp' => trim($validated['customer_whatsapp']),
            'delivery_area_name' => "Kec. {$validated['district']}, Bojonegoro",
            'delivery_address' => trim($validated['delivery_address']),
            'delivery_date' => $validated['delivery_date'],
            'delivery_time' => $validated['delivery_time'],
            'notes' => filled($validated['notes'] ?? null) ? trim($validated['notes']) : null,
            'items' => $selectedItems,
        ]);

        if ($request->boolean('auto_confirm', true)) {
            $order = $this->orderService->confirmOrder(
                $order,
                'Pesanan manual (WA/Telepon) dicatat dan dikonfirmasi oleh Admin Pesanan.',
                auth()->id()
            );
        }

        $initialAmount = (float) ($validated['initial_payment_amount'] ?? 0);
        if ($initialAmount >= 1000) {
            $proofPath = $request->hasFile('initial_proof_file')
                ? \App\Services\MediaStorage::store($request->file('initial_proof_file'), 'payments')
                : null;

            $this->paymentService->submitPayment($order, [
                'transaction_type' => $validated['initial_payment_type'] ?? 'dp',
                'amount' => $initialAmount,
                'payment_method' => $validated['initial_payment_method'] ?? 'transfer_bank',
                'proof_path' => $proofPath,
                'notes' => 'Pembayaran awal dicatat langsung oleh Admin Pesanan.',
                'auto_verify' => true,
                'verified_by' => auth()->id(),
            ]);
        }

        return redirect()
            ->route('employee.admin.orders.show', $order)
            ->with('success', "Pesanan manual {$order->order_number} berhasil dibuat.");
    }

    public function capacity(Request $request): View
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $monthParam = (string) $request->query('month', $today->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            $monthParam = $today->format('Y-m');
        }

        $requestedBoxes = max(0, min(300, $request->integer('boxes', 0)));
        $calendar = $this->orderService->getCalendarAvailabilityForMonth($monthParam, $requestedBoxes, 0);

        $currentMonth = Carbon::createFromFormat('Y-m', $calendar['month'], 'Asia/Jakarta')->startOfMonth();

        return view('employee.orders.capacity', [
            'calendar' => $calendar,
            'requestedBoxes' => $requestedBoxes,
            'prevMonth' => $currentMonth->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $currentMonth->copy()->addMonth()->format('Y-m'),
            'todayDate' => $today->toDateString(),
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

    public function recordPayment(Request $request, Order $order)
    {
        if (in_array($order->status, ['dibatalkan', 'ditolak'], true)) {
            throw ValidationException::withMessages([
                'payment' => 'Tidak dapat mencatat pembayaran untuk pesanan yang dibatalkan atau ditolak.',
            ]);
        }

        if ((float) $order->remaining_amount <= 0) {
            throw ValidationException::withMessages([
                'payment' => 'Pesanan ini sudah lunas dan tidak memiliki sisa tagihan.',
            ]);
        }

        $validated = $request->validate([
            'transaction_type' => ['required', 'in:dp,tambahan,pelunasan'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'payment_method' => ['required', 'in:transfer_bank,qris,tunai'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [
            'amount.min' => 'Nominal pembayaran minimal Rp1.000.',
            'proof_file.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
        ]);

        $proofPath = $request->hasFile('proof_file')
            ? \App\Services\MediaStorage::store($request->file('proof_file'), 'payments')
            : null;

        $this->paymentService->submitPayment($order, [
            'transaction_type' => $validated['transaction_type'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'proof_path' => $proofPath,
            'notes' => filled($validated['notes'] ?? null)
                ? trim($validated['notes'])
                : 'Pembayaran dicatat langsung oleh Admin Pesanan.',
            'auto_verify' => true,
            'verified_by' => auth()->id(),
        ]);

        return back()->with('success', 'Pembayaran berhasil dicatat dan diverifikasi.');
    }

    public function verifyPayment(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'notes' => ['required_if:action,reject', 'nullable', 'string', 'min:5', 'max:500'],
        ]);

        $wasUnconfirmed = ! $payment->order?->confirmed_at;
        $verifiedPayment = $this->paymentService->verifyPayment(
            $payment,
            $validated['action'] === 'approve',
            $validated['notes'] ?? null,
            auth()->id()
        );

        $approvedMessage = $wasUnconfirmed && $verifiedPayment->order?->confirmed_at
            ? "Pembayaran {$payment->payment_number} diverifikasi dan pesanan langsung diteruskan ke dapur."
            : "Pembayaran {$payment->payment_number} berhasil diverifikasi.";

        return back()->with('success', $validated['action'] === 'approve'
            ? $approvedMessage
            : "Pembayaran {$payment->payment_number} ditolak; pelanggan diberi alasan penolakan.");
    }

    public function invoice(Order $order)
    {
        $order->load(['items', 'payments', 'refund']);
        $pdf = Pdf::loadView('pdf.invoice', ['order' => $order]);

        return $pdf->download("Invoice-{$order->order_number}.pdf");
    }
}
