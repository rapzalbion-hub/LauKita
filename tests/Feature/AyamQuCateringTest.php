<?php

namespace Tests\Feature;

use App\Models\EmployeeTask;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\CancellationService;
use App\Services\FinanceService;
use App\Services\HppCalculationService;
use App\Services\IngredientCalculationService;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ProductionService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AyamQuCateringTest extends TestCase
{
    use RefreshDatabase;

    protected OrderService $orderService;

    protected PaymentService $paymentService;

    protected CancellationService $cancellationService;

    protected IngredientCalculationService $ingredientService;

    protected InventoryService $inventoryService;

    protected FinanceService $financeService;

    protected HppCalculationService $hppService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->orderService = app(OrderService::class);
        $this->paymentService = app(PaymentService::class);
        $this->cancellationService = app(CancellationService::class);
        $this->ingredientService = app(IngredientCalculationService::class);
        $this->inventoryService = app(InventoryService::class);
        $this->financeService = app(FinanceService::class);
        $this->hppService = app(HppCalculationService::class);
    }

    protected function makeOrderPayload(array $items, string $deliveryDate): array
    {
        return [
            'customer_name' => 'Andi Wijaya',
            'customer_whatsapp' => '081298765432',
            'customer_email' => 'andi@example.com',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Melati No. 123, Kec. Bojonegoro, Kab. Bojonegoro',
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'notes' => 'Sambal dipisah',
            'items' => $items,
        ];
    }

    // 1. ORDER & CAPACITY TESTS
    public function test_minimum_order_20_box_rejects_19_box_and_accepts_20_box(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');
        $validDate = $now->copy()->addDays(4)->toDateString();

        // 19 box rejected
        try {
            $this->orderService->createOrder(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 19]], $validDate),
                $now
            );
            $this->fail('Expected ValidationException for 19 boxes.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('quantity', $e->errors());
        }

        // 20 box accepted
        $order = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 20]], $validDate),
            $now
        );

        $this->assertInstanceOf(Order::class, $order);
        $this->assertEquals(20, $order->total_boxes);
        $this->assertStringStartsWith('ORD-', $order->order_number);
    }

    public function test_capacity_limit_300_boxes_per_day_and_concurrent_checkouts(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::where('code', 'PKT-B')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');
        $targetDate = $now->copy()->addDays(10)->toDateString();

        // Order 1: 100 boxes
        $o1 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 100]], $targetDate),
            $now
        );
        $this->assertEquals(100, $o1->total_boxes);

        // Order 2: 150 boxes -> Total 250 boxes (Accepted)
        $o2 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketB->id, 'quantity' => 150]], $targetDate),
            $now
        );
        $this->assertEquals(150, $o2->total_boxes);

        // Order 3: 60 boxes -> Total 310 boxes (Rejected because > 300)
        try {
            $this->orderService->createOrder(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 60]], $targetDate),
                $now
            );
            $this->fail('Expected ValidationException when exceeding 300 daily box capacity.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('capacity', $e->errors());
        }

        // Order 4: 50 boxes -> Total 300 boxes (Accepted)
        $o4 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 50]], $targetDate),
            $now
        );
        $this->assertEquals(50, $o4->total_boxes);

        // Order 5: 20 boxes when already at 300 boxes (Rejected)
        $this->expectException(ValidationException::class);
        $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 20]], $targetDate),
            $now
        );
    }

    // 2. LEAD TIME TESTS
    public function test_lead_time_h3_for_100_boxes_and_h7_for_101_boxes(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');

        // 100 boxes at H-2 -> Rejected
        try {
            $this->orderService->createOrder(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 100]], $now->copy()->addDays(2)->toDateString()),
                $now
            );
            $this->fail('Expected ValidationException for 100 boxes at H-2.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('delivery_date', $e->errors());
        }

        // 100 boxes at H-3 -> Accepted
        $o100 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 100]], $now->copy()->addDays(3)->toDateString()),
            $now
        );
        $this->assertEquals(100, $o100->total_boxes);

        // 101 boxes at H-6 -> Rejected with exact message rule
        try {
            $this->orderService->createOrder(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 101]], $now->copy()->addDays(6)->toDateString()),
                $now
            );
            $this->fail('Expected ValidationException for 101 boxes at H-6.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('delivery_date', $e->errors());
            $this->assertStringContainsString('101 box atau lebih wajib dilakukan minimal H-7', $e->errors()['delivery_date'][0]);
        }

        // 101 boxes at H-7 -> Accepted
        $o101 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 101]], $now->copy()->addDays(7)->toDateString()),
            $now
        );
        $this->assertEquals(101, $o101->total_boxes);
    }

    // 3. PAKET & RESEP TESTS
    public function test_packages_recipes_and_paket_c_has_no_rice_and_has_whole_chicken(): void
    {
        $paketA = Product::with('recipes.ingredient')->where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::with('recipes.ingredient')->where('code', 'PKT-B')->firstOrFail();
        $paketC = Product::with('recipes.ingredient')->where('code', 'PKT-C')->firstOrFail();
        $tumpengMini = Product::with('recipes.ingredient')->where('code', 'TMP-MINI')->firstOrFail();

        $aNames = $paketA->recipes->map(fn ($r) => strtolower($r->ingredient->name))->all();
        $this->assertContains('beras', $aNames);

        $bNames = $paketB->recipes->map(fn ($r) => strtolower($r->ingredient->name))->all();
        $this->assertContains('beras', $bNames);
        $this->assertContains('telur ayam', $bNames);

        // Paket C TIDAK memiliki nasi/beras dan memiliki 1 ekor ayam bakar utuh
        $this->assertFalse($paketC->uses_rice);
        $cNames = $paketC->recipes->map(fn ($r) => strtolower($r->ingredient->name))->all();
        $this->assertNotContains('beras', $cNames);
        $this->assertContains('ayam bakar utuh', $cNames);

        $ayamUtuhRecipe = $paketC->recipes->first(fn ($r) => strtolower($r->ingredient->name) === 'ayam bakar utuh');
        $this->assertNotNull($ayamUtuhRecipe);
        $this->assertEquals(1.0, (float) $ayamUtuhRecipe->quantity);

        // Tumpeng menggunakan sistem paket dan tidak dihitung sebagai kapasitas box
        $this->assertEquals('paket', $tumpengMini->unit);
        $this->assertFalse($tumpengMini->counts_toward_box_capacity);
        $this->assertEquals(1, $tumpengMini->min_order);
    }

    // 4. DELIVERY & SHIPPING FEE TESTS
    public function test_delivery_shipping_fee_under_50_boxes_and_free_for_50_boxes_or_more(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');

        // 40 boxes (< 50) -> Rp20.000 shipping fee
        $orderUnder50 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 40]], $now->copy()->addDays(4)->toDateString()),
            $now
        );
        $this->assertEquals(20000.00, (float) $orderUnder50->shipping_fee);

        // 50 boxes (>= 50) -> Free shipping (Rp0)
        $order50 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 50]], $now->copy()->addDays(5)->toDateString()),
            $now
        );
        $this->assertEquals(0.00, (float) $order50->shipping_fee);
    }

    // 5. PAYMENT & CANCELLATION TESTS
    public function test_payment_dp_50_percent_pelunasan_and_cancellation_refund_rules(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');
        $deliveryDate = $now->copy()->addDays(5)->toDateString();

        // 50 Paket A @ Rp18.000 = Rp900.000 (Ongkir Gratis) -> DP 50% = Rp450.000
        $order = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 50]], $deliveryDate),
            $now
        );

        $this->assertEquals(900000.00, (float) $order->total_amount);
        $this->assertEquals(450000.00, (float) $order->dp_amount);
        $this->assertEquals('belum_bayar', $order->payment_status);

        $order = $this->orderService->confirmOrder($order, 'Pelanggan dan detail pesanan sudah diperiksa.', $owner->id);

        // Pelanggan upload bukti DP
        $dpPayment = $this->paymentService->submitPayment($order, [
            'transaction_type' => 'dp',
            'amount' => 450000,
            'payment_method' => 'transfer_bank',
            'auto_verify' => false,
            'proof_path' => 'payments/dp-test.png',
        ]);
        $this->assertEquals('dp_menunggu_verifikasi', $order->fresh()->payment_status);

        // Owner verifikasi DP
        $this->paymentService->verifyPayment($dpPayment, true, 'DP Valid', $owner->id);
        $order->refresh();
        $this->assertEquals('dp_terverifikasi', $order->payment_status);
        $this->assertEquals(450000.00, (float) $order->paid_amount);
        $this->assertEquals(450000.00, (float) $order->remaining_amount);

        // Uji Pembatalan H-2: Refund 50% dari DP (50% x Rp450.000 = Rp225.000)
        $cancelAtH2 = Carbon::parse($deliveryDate, 'Asia/Jakarta')->subDays(2);
        $refundH2 = $this->cancellationService->cancelOrder($order, 'Acara ditunda', $owner->id, $cancelAtH2);
        $this->assertEquals(2, $refundH2->days_before_delivery);
        $this->assertEquals(225000.00, (float) $refundH2->refund_amount);
        $this->assertEquals('dibatalkan', $order->fresh()->status);

        // Uji Pembatalan H-1 pada pesanan kedua: DP tidak dapat dikembalikan (Rp0)
        $order2 = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 50]], $deliveryDate),
            $now
        );
        $this->paymentService->submitPayment($order2, [
            'transaction_type' => 'dp',
            'amount' => 450000,
            'payment_method' => 'qris',
            'auto_verify' => true,
            'verified_by' => $owner->id,
        ]);

        $cancelAtH1 = Carbon::parse($deliveryDate, 'Asia/Jakarta')->subDay();
        $refundH1 = $this->cancellationService->cancelOrder($order2->fresh(), 'Batal mendadak H-1', $owner->id, $cancelAtH1);
        $this->assertEquals(1, $refundH1->days_before_delivery);
        $this->assertEquals(0.00, (float) $refundH1->refund_amount);
        $this->assertEquals('non_refundable', $refundH1->status);
    }

    // 6. INVENTORY & AUTOMATIC INGREDIENT RECAP TESTS
    public function test_inventory_stock_movement_and_daily_ingredient_calculation(): void
    {
        $beras = Ingredient::where('sku', 'BHN-001')->firstOrFail();
        $initialStock = (float) $beras->current_stock;

        // Stok masuk +15 kg
        $movIn = $this->inventoryService->recordMovement($beras, 'in', 15, 14000, 'Belanja beras');
        $this->assertEquals($initialStock + 15, (float) $movIn->stock_after);
        $this->assertEquals($initialStock + 15, (float) $beras->fresh()->current_stock);

        // Buat pesanan terkonfirmasi untuk tanggal tertentu: 50 Paket A + 30 Paket B + 20 Paket C
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::where('code', 'PKT-B')->firstOrFail();
        $paketC = Product::where('code', 'PKT-C')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');
        $prodDate = '2026-12-15';

        $order = $this->orderService->createOrder(
            $this->makeOrderPayload([
                ['product_id' => $paketA->id, 'quantity' => 50],
                ['product_id' => $paketB->id, 'quantity' => 30],
                ['product_id' => $paketC->id, 'quantity' => 20],
            ], $prodDate),
            $now
        );
        $this->paymentService->submitPayment($order, [
            'transaction_type' => 'dp', 'amount' => $order->dp_amount, 'payment_method' => 'transfer_bank',
            'auto_verify' => true, 'verified_by' => User::where('role', 'owner')->value('id'),
        ]);
        $this->orderService->confirmOrder($order->fresh(), 'DP sudah terverifikasi.');

        $recap = $this->ingredientService->calculateForDate($prodDate, true);
        $this->assertEquals(100, $recap['total_boxes']);

        // Beras hanya dipakai oleh Paket A (50 x 0.10 = 5 kg) dan Paket B (30 x 0.10 = 3 kg) -> Total 8 kg (Paket C tidak pakai beras)
        $berasRecap = collect($recap['ingredients'])->firstWhere('sku', 'BHN-001');
        $this->assertNotNull($berasRecap);
        $this->assertEquals(8.0, (float) $berasRecap['required_quantity']);

        // Ayam Bakar Utuh dipakai oleh Paket C (20 x 1 ekor = 20 ekor)
        $ayamUtuhRecap = collect($recap['ingredients'])->firstWhere('sku', 'BHN-003');
        $this->assertNotNull($ayamUtuhRecap);
        $this->assertEquals(20.0, (float) $ayamUtuhRecap['required_quantity']);
    }

    // 7. FINANCE & NO DOUBLE COUNTING TESTS
    public function test_finance_gross_profit_net_profit_and_no_double_counting_on_dp_and_pelunasan(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $now = Carbon::parse('2026-11-30', 'Asia/Jakarta');
        $deliveryDate = '2026-12-10';

        // 50 Paket A @ Rp18.000 = Rp900.000
        $order = $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 50]], $deliveryDate),
            $now
        );

        // Bayar DP 50% (Rp450.000) lalu Pelunasan 50% (Rp450.000)
        $this->paymentService->submitPayment($order, [
            'transaction_type' => 'dp',
            'amount' => 450000,
            'payment_method' => 'transfer_bank',
            'transaction_date' => Carbon::parse('2026-12-10 09:00:00'),
            'auto_verify' => true,
            'verified_by' => $owner->id,
        ]);

        $this->paymentService->submitPayment($order->fresh(), [
            'transaction_type' => 'pelunasan',
            'amount' => 450000,
            'payment_method' => 'transfer_bank',
            'transaction_date' => Carbon::parse('2026-12-10 12:00:00'),
            'auto_verify' => true,
            'verified_by' => $owner->id,
        ]);

        Expense::create([
            'expense_number' => 'EXP-TEST-01',
            'expense_date' => '2026-12-10',
            'category' => 'gas',
            'title' => 'Gas LPG Operasional',
            'amount' => 100000,
            'payment_method' => 'tunai',
            'recorded_by' => $owner->id,
        ]);

        $summary = $this->financeService->getFinancialSummary('2026-12-01', '2026-12-31');

        // Penjualan Produk tetap Rp900.000 (DP tidak dihitung sebagai penjualan tambahan saat pelunasan)
        $this->assertEquals(900000.00, $summary['product_sales_revenue']);
        $this->assertEquals(450000.00, $summary['dp_received']);
        $this->assertEquals(450000.00, $summary['pelunasan_received']);
        $this->assertEquals(900000.00, $summary['total_cash_received']);
        $this->assertEquals(0.00, $summary['customer_receivables']);

        $expectedHpp = (float) $order->total_hpp_snapshot;
        $expectedGross = round(900000.00 - $expectedHpp, 2);
        $expectedNet = round($expectedGross - 100000.00, 2);

        $this->assertEquals($expectedGross, $summary['gross_profit']);
        $this->assertEquals($expectedNet, $summary['net_operating_profit']);
    }

    // 8. AUTHORIZATION & ROLE ACCESS TESTS
    public function test_role_authorization_owner_juru_masak_karyawan_and_pelanggan(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $employee = User::where('role', 'karyawan')->firstOrFail();
        $customer = User::where('role', 'pelanggan')->firstOrFail();

        // Owner memiliki akses penuh
        $this->actingAs($owner)->get(route('owner.dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('owner.finance.index'))->assertOk();
        $this->actingAs($owner)->get(route('kitchen.dashboard'))->assertOk();
        $this->actingAs($owner)->get(route('employee.dashboard'))->assertOk();

        // Juru Masak dapat membuka dashboard dapur, tetapi TIDAK dapat membuka laporan keuangan owner
        $this->actingAs($chef)->get(route('kitchen.dashboard'))->assertOk();
        $this->actingAs($chef)->get(route('kitchen.ingredients'))->assertOk();
        $this->actingAs($chef)->get(route('owner.finance.index'))->assertForbidden();
        $this->actingAs($chef)->get(route('owner.dashboard'))->assertForbidden();

        // Karyawan dapat membuka dashboard tugas karyawan, tetapi TIDAK dapat membuka dashboard owner
        $this->actingAs($employee)->get(route('employee.dashboard'))->assertOk();
        $this->actingAs($employee)->get(route('owner.dashboard'))->assertForbidden();
        $this->actingAs($employee)->get(route('owner.finance.index'))->assertForbidden();

        // Pelanggan dapat membuka website publik & riwayat pesanan, tetapi TIDAK dapat membuka dashboard internal
        $this->get(route('home'))->assertOk();
        $this->get(route('menu.index'))->assertOk();
        $this->get(route('checkout.index'))->assertOk();
        $this->actingAs($customer)->get(route('customer.orders.index'))->assertOk();
        $this->actingAs($customer)->get(route('owner.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('kitchen.dashboard'))->assertForbidden();
        $this->actingAs($customer)->get(route('employee.dashboard'))->assertForbidden();
    }

    // 9. END-TO-END HTTP UI WORKFLOW & CLICK-THROUGH VERIFICATION (R-35)
    public function test_full_http_ui_workflow_across_all_pages_and_roles(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $employee = User::where('role', 'karyawan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::where('code', 'PKT-B')->firstOrFail();

        // 1. Public Storefront Pages
        $this->get(route('home'))->assertOk()->assertSee('Hidangan Lezat');
        $this->get(route('menu.index'))->assertOk()->assertSee('Menu Katering');
        $this->get(route('menu.show', $paketA->slug))->assertOk()->assertSee($paketA->name);
        $this->get(route('login'))->assertOk()->assertSee('Masuk ke');
        $this->get(route('register'))->assertOk()->assertSee('Buat Akun Pelanggan');

        // 2. Cart & Checkout Flow
        $this->post(route('cart.add'), [
            'product_id' => $paketA->id,
            'quantity' => 50,
            'notes' => 'Sambal dipisah',
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))->assertOk()->assertSee('Paket A');
        $this->get(route('checkout.index'))->assertOk()->assertSee('1. Pilih Menu Katering');

        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();
        $this->getJson(route('checkout.capacity', ['date' => $deliveryDate]))
            ->assertOk()
            ->assertJsonStructure(['remaining_boxes', 'max_boxes']);

        $checkoutRes = $this->post(route('checkout.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'customer_name' => 'Andi Wijaya',
            'customer_whatsapp' => '081298765432',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Melati No. 123, Kec. Bojonegoro',
            'notes' => 'Kirim tepat waktu',
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 50],
                ['product_id' => $paketB->id, 'quantity' => 20],
            ],
        ]);

        $order = Order::latest('id')->firstOrFail();
        $checkoutRes->assertRedirect(route('payment.show', $order->order_number));

        // 3. Payment & Tracking Flow
        $this->get(route('payment.show', $order->order_number))
            ->assertOk()
            ->assertSee('Pembayaran Pesanan')
            ->assertSee($order->order_number);

        $this->actingAs($owner)->post(route('owner.orders.confirm', $order->id))->assertRedirect();

        $this->post(route('payment.submit', $order->order_number), [
            'payment_method' => 'transfer_bank',
            'amount' => $order->dp_amount,
            'transaction_date' => now()->toDateString(),
            'notes' => 'Transfer BCA DP 50%',
            'proof_file' => UploadedFile::fake()->image('bukti-dp.png'),
        ])->assertRedirect();

        $this->get(route('tracking.index', [
            'order_number' => $order->order_number,
            'whatsapp' => $order->customer_whatsapp,
        ]))->assertOk()->assertSee($order->order_number);

        // 4. Owner Portal All Screens & Actions
        $this->actingAs($owner)->get(route('owner.orders.index'))->assertOk()->assertSee('Manajemen Pesanan');
        $this->actingAs($owner)->get(route('owner.orders.show', $order->id))->assertOk()->assertSee($order->order_number);
        $this->actingAs($owner)->post(route('owner.orders.confirm', $order->id))->assertRedirect();
        $this->actingAs($owner)->get(route('owner.orders.invoice', $order->id))->assertOk()->assertSee('INVOICE');

        $this->actingAs($owner)->get(route('owner.calendar.index'))->assertOk()->assertSee('Kalender Produksi');
        $this->actingAs($owner)->get(route('owner.products.index'))->assertOk()->assertSee('Manajemen Produk');
        $this->actingAs($owner)->get(route('owner.recipes.index'))->assertOk()->assertSee('Resep Produk');
        $this->actingAs($owner)->get(route('owner.production.index', ['date' => $deliveryDate]))->assertOk()->assertSee('Total Produksi');
        $this->actingAs($owner)->get(route('owner.inventory.index'))->assertOk()->assertSee('Inventory & Persediaan');
        $this->actingAs($owner)->get(route('owner.purchases.index'))->assertOk()->assertSee('Pembelian Bahan');
        $this->actingAs($owner)->get(route('owner.expenses.index'))->assertOk()->assertSee('Manajemen Pengeluaran');
        $this->actingAs($owner)->get(route('owner.finance.index'))->assertOk()->assertSee('Laporan Laba Rugi');
        $this->actingAs($owner)->get(route('owner.reports.index'))->assertOk()->assertSee('Pusat Laporan');
        $this->actingAs($owner)->get(route('owner.employees.index'))->assertOk()->assertSee('Manajemen Karyawan');
        $this->actingAs($owner)->get(route('owner.customers.index'))->assertOk()->assertSee('Manajemen Pelanggan');
        $this->actingAs($owner)->get(route('owner.settings.index'))->assertOk()->assertSee('Pengaturan Aplikasi');

        // 5. Kitchen & Employee Actions
        $this->actingAs($chef)->get(route('kitchen.dashboard', ['date' => $deliveryDate]))->assertOk()->assertSee('Dashboard Dapur');
        $this->actingAs($chef)->get(route('kitchen.ingredients', ['date' => $deliveryDate]))->assertOk()->assertSee('Rekap Kebutuhan Bahan');
        $this->actingAs($employee)->get(route('employee.admin.orders.index'))->assertOk()->assertSee('Pesanan & Pembayaran');
    }

    public function test_checkout_form_submission_with_zero_quantity_unselected_products_succeeds(): void
    {
        $allProducts = Product::where('is_active', true)->orderBy('id')->get();
        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();

        // Simulate real browser DOM payload from checkout.blade.php where all 5 products are submitted,
        // 1 selected (50 box) and the other 4 unselected (quantity = 0).
        $itemsPayload = $allProducts->values()->map(function ($prod, $idx) {
            return [
                'product_id' => $prod->id,
                'quantity' => $idx === 0 ? 50 : 0,
            ];
        })->all();

        $response = $this->from(route('checkout.index'))->post(route('checkout.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'customer_name' => 'Pelanggan Browser',
            'customer_whatsapp' => '081234567890',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 10, Bojonegoro',
            'notes' => 'Tes dari form checkout penuh',
            'items' => $itemsPayload,
        ]);

        $response->assertSessionHasNoErrors();
        $order = Order::latest('id')->firstOrFail();
        $response->assertRedirect(route('payment.show', $order->order_number));
        $this->assertEquals(50, $order->total_boxes);

        // Also verify that if all items are 0, Indonesian error message is shown (never raw 'validation.min.numeric')
        $allZeroItems = $allProducts->values()->map(fn ($prod) => [
            'product_id' => $prod->id,
            'quantity' => 0,
        ])->all();

        $emptyRes = $this->from(route('checkout.index'))->post(route('checkout.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'customer_name' => 'Pelanggan Kosong',
            'customer_whatsapp' => '081234567890',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 10, Bojonegoro',
            'items' => $allZeroItems,
        ]);

        $emptyRes->assertSessionHasErrors('items');
        $errorMsg = session('errors')->first('items');
        $this->assertStringNotContainsString('validation.', $errorMsg);
        $this->assertStringContainsString('Silakan pilih minimal 1 menu pesanan', $errorMsg);
    }

    public function test_employee_can_filter_tasks_by_date_and_layouts_prevent_top_overscroll(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $employee = User::where('role', 'karyawan')->firstOrFail();

        $dateA = '2026-12-05';
        $dateB = '2026-12-06';

        EmployeeTask::create([
            'title' => 'Belanja Ayam Segar Tanggal 5',
            'task_type' => 'belanja_bahan',
            'assigned_to' => $employee->id,
            'assigned_by' => $owner->id,
            'task_date' => $dateA,
            'priority' => 'tinggi',
            'status' => 'pending',
            'description' => 'Belanja pasar pagi untuk jadwal 5 Desember.',
        ]);

        EmployeeTask::create([
            'title' => 'Packing Nasi Box Tanggal 6',
            'task_type' => 'packing_pesanan',
            'assigned_to' => $employee->id,
            'assigned_by' => $owner->id,
            'task_date' => $dateB,
            'priority' => 'sedang',
            'status' => 'pending',
            'description' => 'Packing pesanan jadwal 6 Desember.',
        ]);

        // Filter by specific date A: sees only date A task
        $this->actingAs($employee)
            ->get(route('employee.dashboard', ['date' => $dateA]))
            ->assertOk()
            ->assertSee('Belanja Ayam Segar Tanggal 5')
            ->assertDontSee('Packing Nasi Box Tanggal 6')
            ->assertSee('name="date"', false);

        // Filter by specific date B: sees only date B task
        $this->actingAs($employee)
            ->get(route('employee.dashboard', ['date' => $dateB]))
            ->assertOk()
            ->assertSee('Packing Nasi Box Tanggal 6')
            ->assertDontSee('Belanja Ayam Segar Tanggal 5');

        // Filter by all dates: sees both tasks
        $this->actingAs($employee)
            ->get(route('employee.dashboard', ['date' => 'all']))
            ->assertOk()
            ->assertSee('Belanja Ayam Segar Tanggal 5')
            ->assertSee('Packing Nasi Box Tanggal 6');

        // Invalid date falls back cleanly without 500 error
        $this->actingAs($employee)
            ->get(route('employee.dashboard', ['date' => 'bukan-tanggal']))
            ->assertOk();

        // Customer storefront & dashboard layouts include fixed/overscroll-locked navbar markup
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('overscroll-none', false)
            ->assertSee('fixed inset-x-0 top-0', false);

        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('overscroll-none', false)
            ->assertSee('overflow-hidden', false);
    }

    public function test_all_three_dashboards_default_to_next_7_days_and_support_date_picker(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $employee = User::where('role', 'karyawan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $inRangeDate = $today->copy()->addDays(4)->toDateString();
        $inRangeDay7 = $today->copy()->addDays(7)->toDateString();
        $outOfRangeDate = $today->copy()->addDays(12)->toDateString();

        // Create orders: 1 within 7 days (+4d), 1 at +7d, 1 outside 7 days (+12d)
        $orderInRange = $this->orderService->createOrder(
            array_merge(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 30]], $inRangeDate),
                ['customer_name' => 'Pelanggan Dalam 7 Hari']
            ),
            $today
        );
        $orderDay7 = $this->orderService->createOrder(
            array_merge(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 25]], $inRangeDay7),
                ['customer_name' => 'Pelanggan Hari Ketujuh']
            ),
            $today
        );
        $orderOutOfRange = $this->orderService->createOrder(
            array_merge(
                $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 20]], $outOfRangeDate),
                ['customer_name' => 'Pelanggan Diluar 7 Hari']
            ),
            $today
        );
        foreach ([$orderInRange, $orderDay7, $orderOutOfRange] as $order) {
            $this->paymentService->submitPayment($order, [
                'transaction_type' => 'dp', 'amount' => $order->dp_amount, 'payment_method' => 'transfer_bank',
                'auto_verify' => true, 'verified_by' => $owner->id,
            ]);
            $this->orderService->confirmOrder($order->fresh(), 'DP terverifikasi.', $owner->id);
        }

        // Create tasks for employee: within 7 days vs outside 7 days
        EmployeeTask::create([
            'title' => 'Tugas Dalam 7 Hari',
            'task_type' => 'packing_pesanan',
            'assigned_to' => $employee->id,
            'assigned_by' => $owner->id,
            'task_date' => $inRangeDate,
            'priority' => 'tinggi',
            'status' => 'pending',
        ]);
        EmployeeTask::create([
            'title' => 'Tugas Diluar 7 Hari',
            'task_type' => 'pengiriman',
            'assigned_to' => $employee->id,
            'assigned_by' => $owner->id,
            'task_date' => $outOfRangeDate,
            'priority' => 'sedang',
            'status' => 'pending',
        ]);

        // 1. OWNER DASHBOARD: the seven-day period is today through +6 days.
        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('7 Hari Kedepan')
            ->assertSee($orderInRange->order_number)
            ->assertViewHas('ordersTodayCount', 1)
            ->assertViewHas('boxesTodayCount', 30)
            ->assertViewHas('latestOrders', fn ($orders) => $orders->contains('id', $orderInRange->id)
                && ! $orders->contains('id', $orderDay7->id)
                && ! $orders->contains('id', $orderOutOfRange->id))
            ->assertSee('name="date"', false);

        $this->actingAs($owner)
            ->get(route('owner.dashboard', ['date' => $outOfRangeDate]))
            ->assertOk()
            ->assertSee($orderOutOfRange->order_number)
            ->assertViewHas('ordersTodayCount', 1)
            ->assertViewHas('boxesTodayCount', 20)
            ->assertViewHas('latestOrders', fn ($orders) => $orders->contains('id', $orderOutOfRange->id)
                && ! $orders->contains('id', $orderInRange->id));

        // 2. KITCHEN DASHBOARD & INGREDIENTS: default shows 7 days ahead, date picker filters to chosen date
        $this->actingAs($chef)
            ->get(route('kitchen.dashboard'))
            ->assertOk()
            ->assertSee('7 Hari Kedepan')
            ->assertSee($orderInRange->order_number)
            ->assertDontSee($orderDay7->order_number)
            ->assertDontSee($orderOutOfRange->order_number)
            ->assertSee('name="date"', false);

        $this->actingAs($chef)
            ->get(route('kitchen.dashboard', ['date' => $outOfRangeDate]))
            ->assertOk()
            ->assertSee($orderOutOfRange->order_number)
            ->assertDontSee($orderInRange->order_number);

        $this->actingAs($chef)
            ->get(route('kitchen.ingredients'))
            ->assertOk()
            ->assertSee('7 Hari Kedepan')
            ->assertViewHas('recap', fn ($recap) => $recap['total_orders'] === 1
                && $recap['total_boxes'] === 30
                && ! $recap['orders']->contains('id', $orderDay7->id));

        // 3. EMPLOYEE DASHBOARD: default shows 7 days ahead, date picker filters to chosen date
        $this->actingAs($employee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('7 Hari Kedepan')
            ->assertSee('Tugas Dalam 7 Hari')
            ->assertDontSee('Tugas Diluar 7 Hari')
            ->assertSee('name="date"', false);

        $this->actingAs($employee)
            ->get(route('employee.dashboard', ['date' => $outOfRangeDate]))
            ->assertOk()
            ->assertSee('Tugas Diluar 7 Hari')
            ->assertDontSee('Tugas Dalam 7 Hari');
    }

    public function test_all_checklist_toggles_support_realtime_json_without_page_reload(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $employee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $targetDate = $today->copy()->addDays(4)->toDateString();

        $this->orderService->createOrder(
            $this->makeOrderPayload([['product_id' => $paketA->id, 'quantity' => 30]], $targetDate),
            $today
        );

        // 1. Employee task toggle via JSON
        $empTask = EmployeeTask::create([
            'title' => 'Cek Tugas Realtime',
            'task_type' => 'umum',
            'assigned_to' => $employee->id,
            'assigned_by' => $owner->id,
            'task_date' => $targetDate,
            'priority' => 'tinggi',
            'status' => 'pending',
        ]);

        $this->actingAs($employee)
            ->postJson(route('employee.tasks.status', $empTask->id), ['status' => 'selesai'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'task_id' => $empTask->id,
                'status' => 'selesai',
                'is_completed' => true,
            ]);
        $this->assertEquals('selesai', $empTask->fresh()->status);

        // Toggle back to pending via JSON
        $this->actingAs($employee)
            ->postJson(route('employee.tasks.status', $empTask->id), ['status' => 'pending'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'status' => 'pending',
                'is_completed' => false,
            ]);

        // 2. Kitchen stage toggle via JSON
        $schedule = app(ProductionService::class)->getOrCreateSchedule($targetDate);
        $stageTask = $schedule->tasks->firstOrFail();

        $this->actingAs($chef)
            ->postJson(route('kitchen.tasks.toggle', $stageTask->id))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'task_id' => $stageTask->id,
                'is_completed' => true,
            ]);
        $this->assertTrue((bool) $stageTask->fresh()->is_completed);

        // 3. Owner production stage toggle via JSON (toggles back to false)
        $this->actingAs($owner)
            ->postJson(route('owner.production.tasks.toggle', $stageTask->id))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'task_id' => $stageTask->id,
                'is_completed' => false,
            ]);
        $this->assertFalse((bool) $stageTask->fresh()->is_completed);

        // 4. Kitchen & Owner ingredient checklist toggles via JSON
        $recap = $this->ingredientService->calculateForDate($targetDate, false);
        $checklistId = $recap['ingredients'][0]['checklist_id'];

        $this->actingAs($chef)
            ->postJson(route('kitchen.checklists.toggle', $checklistId))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'checklist_id' => $checklistId,
                'is_checked' => true,
            ]);

        $this->actingAs($owner)
            ->postJson(route('owner.production.checklists.toggle', $checklistId))
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'checklist_id' => $checklistId,
                'is_checked' => false,
            ]);
    }

    public function test_mixed_packages_a_b_c_accepted_when_total_is_20_boxes_and_rejected_at_19(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::where('code', 'PKT-B')->firstOrFail();
        $paketC = Product::where('code', 'PKT-C')->firstOrFail();

        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();

        // 1. Mixed 10 + 5 + 4 = 19 boxes -> Rejected
        $rejectRes = $this->from(route('checkout.index'))->post(route('checkout.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'customer_name' => 'Pelanggan Campur Kurang',
            'customer_whatsapp' => '081234567890',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 10, Bojonegoro',
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 10],
                ['product_id' => $paketB->id, 'quantity' => 5],
                ['product_id' => $paketC->id, 'quantity' => 4],
            ],
        ]);

        $rejectRes->assertSessionHasErrors('quantity');

        // 2. Mixed 10 + 5 + 5 = 20 boxes -> Accepted!
        $okRes = $this->from(route('checkout.index'))->post(route('checkout.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
            'customer_name' => 'Pelanggan Campur Pas 20',
            'customer_whatsapp' => '081234567891',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 12, Bojonegoro',
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 10],
                ['product_id' => $paketB->id, 'quantity' => 5],
                ['product_id' => $paketC->id, 'quantity' => 5],
            ],
        ]);

        $okRes->assertSessionHasNoErrors();
        $order = Order::with('items')->latest('id')->firstOrFail();
        $okRes->assertRedirect(route('payment.show', $order->order_number));
        $this->assertEquals(20, $order->total_boxes);
        $this->assertCount(3, $order->items);

        // 3. Adding 10 Paket A to cart keeps exact quantity 10 (allowing customer to add Paket B/C next)
        $this->post(route('cart.add'), [
            'product_id' => $paketA->id,
            'quantity' => 10,
            'redirect_to' => 'cart',
        ])->assertRedirect(route('cart.index'));

        $cart = session('catering_cart', []);
        $this->assertEquals(10, $cart[(string) $paketA->id]['quantity']);
    }
}
