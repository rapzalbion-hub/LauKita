<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    private const WIZARD_SESSION_KEY = 'checkout_wizard';

    public function __construct(
        protected OrderService $orderService
    ) {}

    public function stepMenu(Request $request): View
    {
        $cart = session('catering_cart', []);
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        // Allow direct entry from menu card with ?product_id=... when cart is empty.
        if (empty($cart) && $request->filled('product_id')) {
            $selectedProduct = $products->firstWhere('id', $request->integer('product_id'));
            if ($selectedProduct) {
                $initialQty = $selectedProduct->counts_toward_box_capacity
                    ? max((int) Setting::getValue('min_box_order', 20), (int) $selectedProduct->min_order)
                    : max(1, (int) $selectedProduct->min_order);

                $cart[(string) $selectedProduct->id] = [
                    'product_id' => $selectedProduct->id,
                    'quantity' => $initialQty,
                    'notes' => null,
                ];
                session(['catering_cart' => $cart]);
            }
        }

        $summary = $this->buildSummary($cart);
        $wizard = $this->getWizardState();

        return view('customer.checkout.menu', [
            'currentStep' => 1,
            'completedSteps' => $this->resolveCompletedSteps($summary, $wizard),
            'products' => $products,
            'cart' => $cart,
            'summary' => $summary,
            'wizard' => $wizard,
            'minBoxOrder' => (int) Setting::getValue('min_box_order', 20),
            'maxDailyBoxes' => (int) Setting::getValue('max_daily_box_capacity', 300),
            'shippingFeeBase' => (float) Setting::getValue('default_shipping_fee', 20000),
            'freeShippingMin' => (int) Setting::getValue('free_shipping_min_boxes', 50),
            'dpPercentage' => (float) Setting::getValue('dp_percentage', 50),
        ]);
    }

    public function storeMenu(Request $request): RedirectResponse
    {
        $rawItems = $request->input('items', []);
        if (! is_array($rawItems)) {
            throw ValidationException::withMessages([
                'items' => 'Silakan pilih minimal 1 menu pesanan.',
            ]);
        }

        $normalized = [];
        foreach ($rawItems as $row) {
            $qty = isset($row['quantity']) && $row['quantity'] !== '' ? (int) $row['quantity'] : 0;
            if ($qty < 0) {
                throw ValidationException::withMessages([
                    'items' => 'Jumlah pesanan tidak boleh kurang dari 0.',
                ]);
            }
            if ($qty === 0) {
                continue;
            }
            $productId = (int) ($row['product_id'] ?? 0);
            if ($productId > 0) {
                $normalized[$productId] = [
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'notes' => isset($row['notes']) ? trim((string) $row['notes']) : null,
                ];
            }
        }

        if (empty($normalized)) {
            throw ValidationException::withMessages([
                'items' => 'Silakan pilih minimal 1 menu pesanan dengan jumlah di atas 0.',
            ]);
        }

        $activeProducts = Product::with(['recipes.ingredient.unit', 'category'])
            ->whereIn('id', array_keys($normalized))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        if ($activeProducts->count() !== count($normalized)) {
            throw ValidationException::withMessages([
                'items' => 'Salah satu produk yang dipilih sudah tidak tersedia.',
            ]);
        }

        $cart = [];
        foreach ($normalized as $productId => $row) {
            $product = $activeProducts->get($productId);
            if (! $product->recipe_is_active || $product->recipes->isEmpty()) {
                throw ValidationException::withMessages([
                    'items' => "Resep {$product->name} sedang nonaktif, sehingga belum dapat dipesan.",
                ]);
            }
            if (! $product->counts_toward_box_capacity && $row['quantity'] < max(1, (int) $product->min_order)) {
                throw ValidationException::withMessages([
                    'quantity' => "Minimum pemesanan untuk {$product->name} adalah {$product->min_order} {$product->unit}.",
                ]);
            }
            $cart[(string) $productId] = $row;
        }

        $summary = $this->buildSummary($cart);
        $minBoxOrder = (int) Setting::getValue('min_box_order', 20);
        $maxDailyBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);

        if ($summary['total_boxes'] > 0 && $summary['total_boxes'] < $minBoxOrder) {
            throw ValidationException::withMessages([
                'quantity' => "Minimum total pemesanan paket box (Paket A - C) adalah {$minBoxOrder} box (boleh dicampur). Total saat ini baru {$summary['total_boxes']} box.",
            ]);
        }

        if ($summary['total_boxes'] > $maxDailyBoxes) {
            throw ValidationException::withMessages([
                'quantity' => "Jumlah pesanan ({$summary['total_boxes']} box) melebihi kapasitas produksi maksimum {$maxDailyBoxes} box per hari.",
            ]);
        }

        session(['catering_cart' => $cart]);

        return redirect()->route('checkout.schedule');
    }

    public function stepSchedule(Request $request): View|RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()
                ->route('checkout.index')
                ->withErrors(['items' => 'Silakan pilih menu pesanan terlebih dahulu (minimal 20 box untuk Paket A - C atau minimal 1 paket Tumpeng).']);
        }

        $wizard = $this->getWizardState();
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $requiredLeadDays = $this->orderService->getRequiredLeadDays((int) $summary['total_boxes']);
        $earliestDate = $today->copy()->addDays($requiredLeadDays);

        $selectedDate = old('delivery_date', $wizard['delivery_date'] ?? null);
        $selectedTime = old('delivery_time', $wizard['delivery_time'] ?? '10:00');

        $initialMonth = $earliestDate->format('Y-m');
        if ($selectedDate) {
            try {
                $parsed = Carbon::parse($selectedDate, 'Asia/Jakarta')->startOfDay();
                if ($parsed->gte($today->copy()->startOfMonth())) {
                    $initialMonth = $parsed->format('Y-m');
                }
            } catch (\Throwable) {
                $selectedDate = null;
            }
        }

        $calendar = $this->orderService->getCalendarAvailabilityForMonth(
            $initialMonth,
            (int) $summary['total_boxes'],
            (int) $summary['total_tumpeng'],
            $today
        );

        $selectedDayInfo = null;
        if ($selectedDate) {
            $selectedDayInfo = $this->orderService->getAvailableCapacityForDate($selectedDate);
        }

        return view('customer.checkout.schedule', [
            'currentStep' => 2,
            'completedSteps' => $this->resolveCompletedSteps($summary, $wizard),
            'summary' => $summary,
            'wizard' => $wizard,
            'calendar' => $calendar,
            'selectedDate' => $selectedDate,
            'selectedTime' => $selectedTime,
            'selectedDayInfo' => $selectedDayInfo,
            'requiredLeadDays' => $requiredLeadDays,
            'earliestDate' => $earliestDate->toDateString(),
            'maxDailyBoxes' => (int) Setting::getValue('max_daily_box_capacity', 300),
            'timeSlotGroups' => OrderService::DELIVERY_TIME_SLOTS,
            'todayDate' => $today->toDateString(),
        ]);
    }

    public function calendarAvailability(Request $request): JsonResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        $requestedBoxes = $request->has('boxes')
            ? max(0, $request->integer('boxes'))
            : (int) $summary['total_boxes'];
        $requestedTumpeng = $request->has('tumpeng')
            ? max(0, $request->integer('tumpeng'))
            : (int) $summary['total_tumpeng'];

        $month = (string) $request->query('month', Carbon::now('Asia/Jakarta')->format('Y-m'));
        if (! preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = Carbon::now('Asia/Jakarta')->format('Y-m');
        }

        $calendar = $this->orderService->getCalendarAvailabilityForMonth(
            $month,
            $requestedBoxes,
            $requestedTumpeng
        );

        return response()->json($calendar);
    }

    public function storeSchedule(Request $request): RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()
                ->route('checkout.index')
                ->withErrors(['items' => 'Keranjang pesanan belum memenuhi ketentuan pemesanan.']);
        }

        $validTimeSlots = $this->orderService->getAllDeliveryTimeSlotValues();

        $validated = $request->validate([
            'delivery_date' => ['required', 'date_format:Y-m-d'],
            'delivery_time' => ['required', 'string', Rule::in($validTimeSlots)],
        ], [
            'delivery_date.required' => 'Tanggal pengiriman wajib dipilih dari kalender.',
            'delivery_date.date_format' => 'Format tanggal pengiriman tidak valid.',
            'delivery_time.required' => 'Jam pengiriman wajib dipilih.',
            'delivery_time.in' => 'Pilih jam pengiriman yang tersedia (07:00 hingga 18:00 WIB).',
        ]);

        $this->orderService->validateBusinessRules($summary, $validated['delivery_date']);

        $capacity = $this->orderService->getAvailableCapacityForDate($validated['delivery_date']);
        if ($summary['total_boxes'] > $capacity['remaining_boxes']) {
            throw ValidationException::withMessages([
                'delivery_date' => "Kapasitas produksi box pada tanggal {$validated['delivery_date']} tidak mencukupi. Tersisa {$capacity['remaining_boxes']} box dari {$capacity['max_boxes']} box.",
            ]);
        }

        if ($summary['total_tumpeng'] > 0 && $summary['total_tumpeng'] > $capacity['remaining_tumpeng']) {
            throw ValidationException::withMessages([
                'delivery_date' => "Kapasitas produksi tumpeng pada tanggal {$validated['delivery_date']} tidak mencukupi. Tersisa {$capacity['remaining_tumpeng']} paket.",
            ]);
        }

        $wizard = $this->getWizardState();
        $wizard['delivery_date'] = $validated['delivery_date'];
        $wizard['delivery_time'] = $validated['delivery_time'];
        session([self::WIZARD_SESSION_KEY => $wizard]);

        return redirect()->route('checkout.address');
    }

    public function stepAddress(): View|RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()->route('checkout.index');
        }

        $wizard = $this->getWizardState();
        if (! $this->isScheduleStepValid($summary, $wizard)) {
            return redirect()
                ->route('checkout.schedule')
                ->withErrors(['delivery_date' => 'Silakan pilih tanggal dan jam pengiriman yang tersedia terlebih dahulu.']);
        }

        $savedAddresses = $this->loadSavedAddresses();
        $user = auth()->user();
        $defaultBookAddress = $user ? $user->addresses()->first() : null;

        $defaults = [
            'customer_name' => old('customer_name', $wizard['customer_name'] ?? $defaultBookAddress?->recipient_name ?? $user?->name ?? ''),
            'customer_whatsapp' => old('customer_whatsapp', $wizard['customer_whatsapp'] ?? $defaultBookAddress?->phone ?? $user?->phone ?? ''),
            'customer_email' => old('customer_email', $wizard['customer_email'] ?? $user?->email ?? ''),
            'delivery_district' => old('delivery_district', $wizard['delivery_district'] ?? ($defaultBookAddress ? $this->extractDistrict($defaultBookAddress->area_name, $defaultBookAddress->address) : 'Bojonegoro')),
            'delivery_address' => old('delivery_address', $wizard['delivery_address'] ?? $defaultBookAddress?->address ?? ''),
            'location_notes' => old('location_notes', $wizard['location_notes'] ?? $defaultBookAddress?->notes ?? ''),
        ];

        return view('customer.checkout.address', [
            'currentStep' => 3,
            'completedSteps' => $this->resolveCompletedSteps($summary, $wizard),
            'summary' => $summary,
            'wizard' => $wizard,
            'defaults' => $defaults,
            'districts' => OrderService::BOJONEGORO_DISTRICTS,
            'savedAddresses' => $savedAddresses,
            'shippingFeeBase' => (float) Setting::getValue('default_shipping_fee', 20000),
            'freeShippingMin' => (int) Setting::getValue('free_shipping_min_boxes', 50),
        ]);
    }

    public function storeAddress(Request $request): RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()->route('checkout.index');
        }

        $wizard = $this->getWizardState();
        if (! $this->isScheduleStepValid($summary, $wizard)) {
            return redirect()->route('checkout.schedule');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:150'],
            'customer_whatsapp' => ['required', 'string', 'max:30', 'regex:/^[0-9+\-\s()]{8,25}$/'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'delivery_district' => ['required', 'string', Rule::in(OrderService::BOJONEGORO_DISTRICTS)],
            'delivery_address' => ['required', 'string', 'min:10', 'max:1000'],
            'location_notes' => ['nullable', 'string', 'max:500'],
            'save_to_address_book' => ['nullable', 'boolean'],
            'address_label' => ['nullable', 'string', 'max:60'],
        ], [
            'customer_name.required' => 'Nama penerima wajib diisi.',
            'customer_name.min' => 'Nama penerima minimal 2 karakter.',
            'customer_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_whatsapp.regex' => 'Format nomor WhatsApp tidak valid (gunakan 8-25 digit angka).',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'delivery_district.required' => 'Kecamatan pengiriman di Bojonegoro wajib dipilih.',
            'delivery_district.in' => 'Pilih kecamatan yang tersedia di Kabupaten Bojonegoro.',
            'delivery_address.required' => 'Alamat lengkap pengiriman wajib diisi.',
            'delivery_address.min' => 'Alamat lengkap minimal 10 karakter agar kurir mudah menemukan lokasi.',
        ]);

        $wizard['customer_name'] = trim($validated['customer_name']);
        $wizard['customer_whatsapp'] = trim($validated['customer_whatsapp']);
        $wizard['customer_email'] = filled($validated['customer_email'] ?? null) ? trim($validated['customer_email']) : null;
        $wizard['delivery_district'] = $validated['delivery_district'];
        $wizard['delivery_address'] = trim($validated['delivery_address']);
        $wizard['location_notes'] = filled($validated['location_notes'] ?? null) ? trim($validated['location_notes']) : null;

        session([self::WIZARD_SESSION_KEY => $wizard]);

        if (auth()->check() && auth()->user()->isPelanggan() && $request->boolean('save_to_address_book')) {
            $user = auth()->user();
            $label = trim((string) ($validated['address_label'] ?? ''));
            $label = $label !== '' ? $label : 'Alamat Pengiriman';
            $hasExisting = $user->addresses()->exists();

            $user->addresses()->create([
                'label' => $label,
                'recipient_name' => $wizard['customer_name'],
                'phone' => $wizard['customer_whatsapp'],
                'area_name' => $wizard['delivery_district'],
                'address' => $wizard['delivery_address'],
                'notes' => $wizard['location_notes'],
                'is_default' => ! $hasExisting,
            ]);
        }

        return redirect()->route('checkout.payment');
    }

    public function stepPayment(): View|RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()->route('checkout.index');
        }

        $wizard = $this->getWizardState();
        if (! $this->isScheduleStepValid($summary, $wizard)) {
            return redirect()
                ->route('checkout.schedule')
                ->withErrors(['delivery_date' => 'Jadwal pengiriman perlu dipilih ulang sesuai jumlah pesanan terbaru.']);
        }

        if (! $this->isAddressStepValid($wizard)) {
            return redirect()
                ->route('checkout.address')
                ->withErrors(['delivery_address' => 'Lengkapi alamat pengiriman sebelum masuk ke tahap pembayaran.']);
        }

        $capacityInfo = $this->orderService->getAvailableCapacityForDate($wizard['delivery_date']);

        return view('customer.checkout.payment', [
            'currentStep' => 4,
            'completedSteps' => $this->resolveCompletedSteps($summary, $wizard),
            'summary' => $summary,
            'wizard' => $wizard,
            'capacityInfo' => $capacityInfo,
            'paymentMethods' => OrderService::SUPPORTED_PAYMENT_METHODS,
            'bankAccounts' => Setting::getValue('bank_accounts', 'BCA 4120987654 a.n. LauKita Catering'),
            'qrisMerchantName' => Setting::getValue('qris_merchant_name', 'LAUKITA CATERING BOJONEGORO'),
            'qrisImageUrl' => $this->resolveQrisImageUrl(),
            'businessAddress' => Setting::getValue('business_address', 'Jl. Panglima Sudirman No. 45, Bojonegoro'),
            'operatingHours' => Setting::getValue('operating_hours', 'Senin - Minggu, 07:00 - 20:00 WIB'),
            'selectedPaymentPlan' => old('payment_plan', $wizard['payment_plan'] ?? 'dp'),
            'selectedPaymentMethod' => old('payment_method', $wizard['payment_method'] ?? 'transfer_bank'),
            'senderBank' => old('sender_bank', $wizard['sender_bank'] ?? ''),
            'paymentNotes' => old('payment_notes', $wizard['payment_notes'] ?? ''),
        ]);
    }

    public function confirmOrder(Request $request): RedirectResponse
    {
        $cart = session('catering_cart', []);
        $summary = $this->buildSummary($cart);

        if (! $this->isMenuStepValid($summary)) {
            return redirect()
                ->route('checkout.index')
                ->withErrors(['items' => 'Keranjang pesanan kosong atau belum memenuhi batas minimal pemesanan.']);
        }

        $wizard = $this->getWizardState();
        if (! $this->isScheduleStepValid($summary, $wizard)) {
            return redirect()
                ->route('checkout.schedule')
                ->withErrors(['delivery_date' => 'Tanggal atau jam pengiriman belum valid. Silakan pilih ulang pada kalender.']);
        }

        if (! $this->isAddressStepValid($wizard)) {
            return redirect()
                ->route('checkout.address')
                ->withErrors(['delivery_address' => 'Data penerima dan alamat pengiriman belum lengkap.']);
        }

        $validated = $request->validate([
            'payment_plan' => ['nullable', Rule::in(['dp', 'full'])],
            'payment_method' => ['required', Rule::in(array_keys(OrderService::SUPPORTED_PAYMENT_METHODS))],
            'sender_bank' => ['nullable', 'string', 'max:80'],
            'proof_file' => [
                'nullable',
                'required_if:payment_method,transfer_bank',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
            'payment_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran yang dipilih tidak didukung.',
            'proof_file.required_if' => 'Bukti transfer wajib diunggah untuk pembayaran melalui Transfer Bank Manual.',
            'proof_file.mimes' => 'Bukti pembayaran harus berformat JPG, PNG, atau PDF.',
            'proof_file.max' => 'Ukuran file bukti pembayaran maksimal 2MB.',
        ]);

        // Keep payment preference in wizard state in case order validation redirects back.
        $paymentPlan = $validated['payment_plan'] ?? 'dp';
        $wizard['payment_plan'] = $paymentPlan;
        $wizard['payment_method'] = $validated['payment_method'];
        $wizard['sender_bank'] = filled($validated['sender_bank'] ?? null) ? trim($validated['sender_bank']) : null;
        $wizard['payment_notes'] = filled($validated['payment_notes'] ?? null) ? trim($validated['payment_notes']) : null;
        session([self::WIZARD_SESSION_KEY => $wizard]);

        $proofPath = null;
        if ($validated['payment_method'] !== 'tunai' && $request->hasFile('proof_file')) {
            $proofPath = \App\Services\MediaStorage::store($request->file('proof_file'), 'payments');
        }

        $itemsPayload = collect($cart)
            ->filter(fn ($row) => (int) ($row['quantity'] ?? 0) > 0)
            ->map(fn ($row) => [
                'product_id' => (int) $row['product_id'],
                'quantity' => (int) $row['quantity'],
                'notes' => $row['notes'] ?? null,
            ])
            ->values()
            ->all();

        $district = $wizard['delivery_district'] ?? 'Bojonegoro';
        $areaLabel = "Kec. {$district}, Bojonegoro";

        $orderNotesParts = [];
        if (filled($wizard['location_notes'] ?? null)) {
            $orderNotesParts[] = 'Catatan lokasi: '.$wizard['location_notes'];
        }
        if (filled($wizard['payment_notes'] ?? null) && ! $proofPath) {
            $orderNotesParts[] = 'Catatan pembayaran: '.$wizard['payment_notes'];
        }

        try {
            $order = $this->orderService->createOrder([
                'user_id' => auth()->id(),
                'customer_name' => $wizard['customer_name'],
                'customer_whatsapp' => $wizard['customer_whatsapp'],
                'customer_email' => $wizard['customer_email'] ?? null,
                'delivery_area_name' => $areaLabel,
                'delivery_address' => $wizard['delivery_address'],
                'delivery_date' => $wizard['delivery_date'],
                'delivery_time' => $wizard['delivery_time'],
                'notes' => ! empty($orderNotesParts) ? implode(' | ', $orderNotesParts) : null,
                'items' => $itemsPayload,
                'payment_plan' => $paymentPlan,
                'initial_payment' => $proofPath ? [
                    'payment_plan' => $paymentPlan,
                    'payment_method' => $validated['payment_method'],
                    'sender_bank' => $wizard['sender_bank'],
                    'proof_path' => $proofPath,
                    'notes' => $wizard['payment_notes'],
                ] : null,
            ]);
        } catch (\Throwable $e) {
            if ($proofPath) {
                \App\Services\MediaStorage::delete($proofPath);
            }
            throw $e;
        }

        session()->forget(['catering_cart', self::WIZARD_SESSION_KEY]);
        session(['last_checkout_order_number' => $order->order_number]);

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat.");
    }

    public function success(string $orderNumber): View
    {
        $order = Order::with(['items.product', 'payments', 'statusHistories'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $isSessionOwner = ! $order->user_id && session('last_checkout_order_number') === $order->order_number;
        $isAuthenticatedOwner = auth()->check() && (
            ($order->user_id && $order->user_id === auth()->id())
            || auth()->user()->isOwner()
            || auth()->user()->isEmployeeType('admin_pesanan')
        );

        abort_unless($isSessionOwner || $isAuthenticatedOwner, 403);

        return view('customer.checkout.success', [
            'order' => $order,
            'paymentMethods' => OrderService::SUPPORTED_PAYMENT_METHODS,
            'bankAccounts' => Setting::getValue('bank_accounts', 'BCA 4120987654 a.n. LauKita Catering'),
            'qrisMerchantName' => Setting::getValue('qris_merchant_name', 'LAUKITA CATERING BOJONEGORO'),
            'qrisImageUrl' => $this->resolveQrisImageUrl(),
            'businessAddress' => Setting::getValue('business_address', 'Jl. Panglima Sudirman No. 45, Bojonegoro'),
        ]);
    }

    protected function buildSummary(array $cart): array
    {
        if (empty($cart)) {
            return [
                'items' => [],
                'total_boxes' => 0,
                'total_tumpeng' => 0,
                'subtotal' => 0.0,
                'shipping_fee' => 0.0,
                'total_amount' => 0.0,
                'dp_percentage' => (float) Setting::getValue('dp_percentage', 50),
                'dp_amount' => 0.0,
                'remaining_amount' => 0.0,
                'total_hpp_snapshot' => 0.0,
            ];
        }

        $validCart = [];
        $activeIds = Product::where('is_active', true)->pluck('id')->all();
        foreach ($cart as $row) {
            if (in_array((int) ($row['product_id'] ?? 0), $activeIds, true) && (int) ($row['quantity'] ?? 0) > 0) {
                $validCart[] = $row;
            }
        }

        if (empty($validCart)) {
            return [
                'items' => [],
                'total_boxes' => 0,
                'total_tumpeng' => 0,
                'subtotal' => 0.0,
                'shipping_fee' => 0.0,
                'total_amount' => 0.0,
                'dp_percentage' => (float) Setting::getValue('dp_percentage', 50),
                'dp_amount' => 0.0,
                'remaining_amount' => 0.0,
                'total_hpp_snapshot' => 0.0,
            ];
        }

        return $this->orderService->calculateCartSummary($validCart, 'Bojonegoro');
    }

    protected function getWizardState(): array
    {
        $state = session(self::WIZARD_SESSION_KEY, []);
        return is_array($state) ? $state : [];
    }

    protected function isMenuStepValid(array $summary): bool
    {
        if (empty($summary['items'])) {
            return false;
        }

        $minBoxOrder = (int) Setting::getValue('min_box_order', 20);
        $maxDailyBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);

        if ($summary['total_boxes'] > 0 && $summary['total_boxes'] < $minBoxOrder) {
            return false;
        }

        if ($summary['total_boxes'] > $maxDailyBoxes) {
            return false;
        }

        return true;
    }

    protected function isScheduleStepValid(array $summary, array $wizard): bool
    {
        $date = $wizard['delivery_date'] ?? null;
        $time = $wizard['delivery_time'] ?? null;

        if (! $date || ! $time || ! in_array($time, $this->orderService->getAllDeliveryTimeSlotValues(), true)) {
            return false;
        }

        try {
            $this->orderService->validateBusinessRules($summary, $date);
        } catch (ValidationException) {
            return false;
        }

        $capacity = $this->orderService->getAvailableCapacityForDate($date);
        if ($summary['total_boxes'] > $capacity['remaining_boxes']) {
            return false;
        }
        if ($summary['total_tumpeng'] > 0 && $summary['total_tumpeng'] > $capacity['remaining_tumpeng']) {
            return false;
        }

        return true;
    }

    protected function isAddressStepValid(array $wizard): bool
    {
        return filled($wizard['customer_name'] ?? null)
            && filled($wizard['customer_whatsapp'] ?? null)
            && filled($wizard['delivery_district'] ?? null)
            && in_array($wizard['delivery_district'], OrderService::BOJONEGORO_DISTRICTS, true)
            && mb_strlen(trim((string) ($wizard['delivery_address'] ?? ''))) >= 10;
    }

    protected function resolveCompletedSteps(array $summary, array $wizard): array
    {
        $completed = [];
        if ($this->isMenuStepValid($summary)) {
            $completed[] = 1;
            if ($this->isScheduleStepValid($summary, $wizard)) {
                $completed[] = 2;
                if ($this->isAddressStepValid($wizard)) {
                    $completed[] = 3;
                }
            }
        }

        return $completed;
    }

    protected function loadSavedAddresses(): array
    {
        if (! auth()->check()) {
            return [];
        }

        $user = auth()->user();
        $candidates = [];

        foreach ($user->addresses()->limit(6)->get() as $saved) {
            $candidates[] = [
                'label' => $saved->label,
                'is_default' => (bool) $saved->is_default,
                'customer_name' => $saved->recipient_name,
                'customer_whatsapp' => $saved->phone,
                'customer_email' => $user->email ?? '',
                'delivery_district' => $this->extractDistrict($saved->area_name, $saved->address),
                'delivery_address' => $saved->address,
                'location_notes' => $saved->notes ?? '',
            ];
        }

        $customers = Customer::where(function ($q) use ($user) {
            $q->where('user_id', $user->id);
            if ($user->phone) {
                $q->orWhere('whatsapp', $user->phone);
            }
        })->latest('updated_at')->limit(5)->get();

        foreach ($customers as $customer) {
            if (blank($customer->address)) {
                continue;
            }
            $candidates[] = [
                'label' => 'Alamat Tersimpan',
                'is_default' => false,
                'customer_name' => $customer->name,
                'customer_whatsapp' => $customer->whatsapp,
                'customer_email' => $customer->email ?? $user->email ?? '',
                'delivery_district' => $this->extractDistrict($customer->area_name, $customer->address),
                'delivery_address' => $customer->address,
                'location_notes' => $customer->notes ?? '',
            ];
        }

        $recentOrders = Order::where('user_id', $user->id)
            ->latest('id')
            ->limit(6)
            ->get(['customer_name', 'customer_whatsapp', 'customer_email', 'delivery_area_name', 'delivery_address', 'notes']);

        foreach ($recentOrders as $order) {
            if (blank($order->delivery_address)) {
                continue;
            }
            $candidates[] = [
                'label' => 'Alamat Pesanan Sebelumnya',
                'is_default' => false,
                'customer_name' => $order->customer_name,
                'customer_whatsapp' => $order->customer_whatsapp,
                'customer_email' => $order->customer_email ?? $user->email ?? '',
                'delivery_district' => $this->extractDistrict($order->delivery_area_name, $order->delivery_address),
                'delivery_address' => $order->delivery_address,
                'location_notes' => '',
            ];
        }

        $unique = [];
        $seen = [];
        foreach ($candidates as $item) {
            $fingerprint = mb_strtolower(trim($item['delivery_address']).'|'.preg_replace('/[^0-9]/', '', $item['customer_whatsapp']));
            if (isset($seen[$fingerprint])) {
                continue;
            }
            $seen[$fingerprint] = true;
            $unique[] = $item;
            if (count($unique) >= 6) {
                break;
            }
        }

        return $unique;
    }

    protected function resolveQrisImageUrl(): ?string
    {
        $path = Setting::getValue('qris_image_path');
        if ($path && \App\Services\MediaStorage::exists($path)) {
            return \App\Services\MediaStorage::url($path);
        }

        return null;
    }

    protected function extractDistrict(?string $areaName, ?string $address): string
    {
        $haystack = trim((string) $areaName.' '.(string) $address);
        foreach (OrderService::BOJONEGORO_DISTRICTS as $district) {
            if (stripos($haystack, $district) !== false) {
                return $district;
            }
        }

        return 'Bojonegoro';
    }
}
