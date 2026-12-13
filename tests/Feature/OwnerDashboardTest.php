<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Purchase;
use App\Models\User;
use App\Services\OrderService;
use App\Services\PaymentService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OwnerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-05 09:00:00', 'Asia/Jakarta'));
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_owner_dashboard_shows_seven_days_and_keeps_navigation_and_charts(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $response = $this->actingAs($owner)->get(route('owner.dashboard', ['date' => '7days']));

        $response->assertOk();
        $response->assertViewHas('dailyScheduleSummary', function (array $days): bool {
            return count($days) === 7
                && $days[0]['date'] === '2026-12-05'
                && $days[6]['date'] === '2026-12-11';
        });
        $response->assertViewHas('chartLabels', fn (array $labels): bool => count($labels) === 7);
        $response->assertViewHas('packageMixLabels', fn ($labels) => count($labels) === 3);
        $response->assertViewHas('packageMixData', fn ($data) => count($data) === 3);
        $response->assertSee(route('owner.orders.index'));
        $response->assertSee(route('owner.inventory.index'));
        $response->assertSee('ownerSalesChart');
        $response->assertSee('ownerOperationsChart');
    }

    public function test_owner_date_filter_keeps_the_selected_day_and_seven_day_calendar(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $response = $this->actingAs($owner)->get(route('owner.dashboard', ['date' => '2026-12-12']));

        $response->assertOk();
        $response->assertViewHas('isRangeMode', false);
        $response->assertViewHas('selectedDate', '2026-12-12');
        $response->assertViewHas('dailyScheduleSummary', function (array $days): bool {
            return count($days) === 7
                && $days[0]['date'] === '2026-12-12'
                && $days[6]['date'] === '2026-12-18';
        });
    }

    public function test_owner_can_reject_payment_with_reason_filter_pending_payments_and_hide_actions_after_order_rejection(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        $order = app(OrderService::class)->createOrder([
            'customer_name' => 'Pelanggan Verifikasi Owner',
            'customer_whatsapp' => '081211112222',
            'delivery_area_name' => 'Kec. Bojonegoro, Bojonegoro',
            'delivery_address' => 'Jl. Diponegoro No. 50, Bojonegoro',
            'delivery_date' => '2026-12-10',
            'delivery_time' => '10:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 30]],
            'initial_payment' => [
                'payment_method' => 'transfer_bank',
                'proof_path' => 'payments/owner-reject-test.png',
            ],
        ]);

        $payment = $order->payments()->firstOrFail();

        // Pending payment filter tab shows the order
        $this->actingAs($owner)
            ->get(route('owner.orders.index', ['status' => 'pending_payment']))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Bukti Bayar Pending');

        // Rejecting payment without reason fails validation
        $this->actingAs($owner)
            ->from(route('owner.orders.show', $order))
            ->post(route('owner.payments.verify', $payment), ['action' => 'reject'])
            ->assertSessionHasErrors('notes');

        // Rejecting payment with reason succeeds
        $this->actingAs($owner)
            ->post(route('owner.payments.verify', $payment), [
                'action' => 'reject',
                'notes' => 'Bukti transfer kurang jelas, mohon unggah ulang.',
            ])
            ->assertRedirect();

        $this->assertSame('rejected', $payment->fresh()->verification_status);
        $this->assertSame('Bukti transfer kurang jelas, mohon unggah ulang.', $payment->fresh()->notes);

        // Rejecting order hides Konfirmasi & Tolak Pesanan buttons on detail page
        $this->actingAs($owner)
            ->post(route('owner.orders.reject', $order), [
                'notes' => 'Alamat di luar area operasional.',
            ])
            ->assertRedirect();

        $this->assertSame('ditolak', $order->fresh()->status);

        $this->actingAs($owner)
            ->get(route('owner.orders.show', $order))
            ->assertOk()
            ->assertDontSee('Konfirmasi Pesanan')
            ->assertDontSee('Tolak Pesanan');
    }

    public function test_owner_product_flags_tumpeng_capacity_employee_password_reset_and_customer_search(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $employee = User::where('role', 'karyawan')->firstOrFail();
        $tumpengMini = Product::where('code', 'TMP-MINI')->firstOrFail();
        $catTumpeng = ProductCategory::where('slug', 'tumpeng')->firstOrFail();

        // 1. Editing Tumpeng Mini preserves capacity_people and genuinely deactivates when is_active=0
        $this->actingAs($owner)
            ->put(route('owner.products.update', $tumpengMini), [
                'product_category_id' => $tumpengMini->product_category_id,
                'code' => $tumpengMini->code,
                'name' => $tumpengMini->name,
                'price' => 160000,
                'min_order' => 1,
                'unit' => 'paket',
                'is_active' => '0',
            ])
            ->assertRedirect();

        $tumpengMini->refresh();
        $this->assertSame(10, $tumpengMini->capacity_people);
        $this->assertFalse($tumpengMini->is_active);

        // 2. Creating a non-rice, non-box product persists false booleans properly
        $this->actingAs($owner)
            ->post(route('owner.products.store'), [
                'product_category_id' => $catTumpeng->id,
                'code' => 'TMP-SPESIAL',
                'name' => 'Hantaran Ayam Utuh Spesial',
                'price' => 180000,
                'min_order' => 1,
                'unit' => 'paket',
                'capacity_people' => 8,
                'counts_toward_box_capacity' => '0',
                'uses_rice' => '0',
            ])
            ->assertRedirect();

        $created = Product::where('code', 'TMP-SPESIAL')->firstOrFail();
        $this->assertFalse($created->counts_toward_box_capacity);
        $this->assertFalse($created->uses_rice);
        $this->assertSame(8, $created->capacity_people);

        // 3. Employee password reset button works
        $this->actingAs($owner)
            ->get(route('owner.employees.index'))
            ->assertOk()
            ->assertSee('Reset Password');

        $this->actingAs($owner)
            ->post(route('owner.employees.reset-password', $employee), [
                'new_password' => 'baru12345',
            ])
            ->assertRedirect();

        $this->assertTrue(Hash::check('baru12345', $employee->fresh()->password));

        // 4. Customer management search filters by name/WhatsApp
        Customer::create([
            'name' => 'Kantor Dinas Pendidikan',
            'whatsapp' => '081399887766',
            'address' => 'Jl. Pattimura No. 1, Bojonegoro',
            'area_name' => 'Bojonegoro',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.customers.index', ['q' => '081399887766']))
            ->assertOk()
            ->assertSee('Kantor Dinas Pendidikan')
            ->assertSee('Lihat Pesanan');
    }

    public function test_owner_multi_item_purchase_expense_filter_sidebar_badges_and_report_links(): void
    {
        Storage::fake('public');

        $owner = User::where('role', 'owner')->firstOrFail();
        $beras = Ingredient::where('sku', 'BHN-001')->firstOrFail();
        $telur = Ingredient::where('sku', 'BHN-005')->firstOrFail();
        $berasBefore = (float) $beras->current_stock;
        $telurBefore = (float) $telur->current_stock;

        // 1. Multi-item purchase with receipt photo
        $this->actingAs($owner)
            ->post(route('owner.purchases.store'), [
                'purchase_date' => '2026-12-05',
                'payment_method' => 'tunai',
                'receipt_photo' => UploadedFile::fake()->image('nota-belanja.png'),
                'notes' => 'Belanja dua bahan sekaligus',
                'items' => [
                    ['ingredient_id' => $beras->id, 'quantity' => 5, 'unit_price' => 14000],
                    ['ingredient_id' => $telur->id, 'quantity' => 20, 'unit_price' => 2000],
                ],
            ])
            ->assertRedirect();

        $purchase = Purchase::with('items')->latest('id')->firstOrFail();
        $this->assertCount(2, $purchase->items);
        $this->assertEquals(110000.00, (float) $purchase->total_amount);
        $this->assertEquals($berasBefore + 5, (float) $beras->fresh()->current_stock);
        $this->assertEquals($telurBefore + 20, (float) $telur->fresh()->current_stock);

        $this->actingAs($owner)
            ->get(route('owner.purchases.index'))
            ->assertOk()
            ->assertSee($purchase->purchase_number)
            ->assertSee('Lihat Foto Nota')
            ->assertSee('Tambah Baris');

        // 2. Expense filtering by category & total summary
        Expense::create([
            'expense_number' => 'EXP-FLT-01',
            'expense_date' => '2026-12-05',
            'category' => 'gas',
            'title' => 'Isi Ulang Gas Dapur',
            'amount' => 175000,
            'payment_method' => 'tunai',
            'recorded_by' => $owner->id,
        ]);

        $this->actingAs($owner)
            ->get(route('owner.expenses.index', ['category' => 'gas', 'q' => 'Isi Ulang Gas']))
            ->assertOk()
            ->assertSee('Isi Ulang Gas Dapur')
            ->assertSee('Rp175.000');

        // 3. Report links & readable expense category label
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $order = app(OrderService::class)->createOrder([
            'customer_name' => 'Pelanggan Laporan Owner',
            'customer_whatsapp' => '081233334444',
            'delivery_area_name' => 'Kec. Bojonegoro, Bojonegoro',
            'delivery_address' => 'Jl. Basuki Rahmat No. 12, Bojonegoro',
            'delivery_date' => '2026-12-10',
            'delivery_time' => '10:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 25]],
        ]);
        $this->actingAs($owner)
            ->get(route('owner.reports.index', [
                'type' => 'pesanan',
                'start_date' => $order->delivery_date->copy()->subDay()->toDateString(),
                'end_date' => $order->delivery_date->copy()->addDay()->toDateString(),
            ]))
            ->assertOk()
            ->assertSee(route('owner.orders.show', $order->id));

        $this->actingAs($owner)
            ->get(route('owner.reports.index', [
                'type' => 'pengeluaran',
                'start_date' => '2026-12-01',
                'end_date' => '2026-12-31',
            ]))
            ->assertOk()
            ->assertSee(Expense::categories()['gas']);

        // 4. Sidebar shows pending payment badge on Pesanan menu
        Payment::create([
            'payment_number' => 'PAY-SIDEBAR-01',
            'order_id' => $order->id,
            'amount' => 100000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'pending',
            'proof_path' => 'payments/sidebar-badge.png',
        ]);

        $this->actingAs($owner)
            ->get(route('owner.dashboard'))
            ->assertOk()
            ->assertSee('bukti bayar pending')
            ->assertSee(route('employee.quality-control.index'))
            ->assertSee(route('employee.deliveries.index'));

        $this->actingAs($owner)
            ->get(route('employee.quality-control.index'))
            ->assertOk()
            ->assertSee('Packing &amp; Quality Control', false);

        $this->actingAs($owner)
            ->get(route('employee.deliveries.index'))
            ->assertOk()
            ->assertSee('Tugas Pengiriman');
    }

    public function test_cancellation_authorization_production_guard_notifications_and_refund_proof_workflow(): void
    {
        Storage::fake('public');

        $owner = User::where('role', 'owner')->firstOrFail();
        $adminPesanan = User::where('role', 'karyawan')->where('employee_type', 'admin_pesanan')->firstOrFail();
        $customer = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti.refund@example.com',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'phone' => '081255556666',
            'is_active' => true,
        ]);

        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $order = app(OrderService::class)->createOrder([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_whatsapp' => $customer->phone,
            'delivery_area_name' => 'Kec. Bojonegoro, Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 45, Bojonegoro',
            'delivery_date' => '2026-12-10',
            'delivery_time' => '10:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 40]],
        ]);

        $order->update(['confirmed_at' => now(), 'status' => 'dikonfirmasi']);

        app(PaymentService::class)->submitPayment($order, [
            'transaction_type' => 'dp',
            'amount' => (float) $order->dp_amount,
            'payment_method' => 'transfer_bank',
            'auto_verify' => true,
            'verified_by' => $owner->id,
        ]);
        $order->refresh();

        $bookedBefore = (int) app(OrderService::class)->getAvailableCapacityForDate('2026-12-10')['booked_boxes'];
        $this->assertGreaterThanOrEqual(40, $bookedBefore);

        // 1. Unauthorized guest with mismatched WhatsApp cannot cancel
        $this->post(route('customer.orders.cancel', $order->id), [
            'reason' => 'Coba batalkan pesanan orang lain',
            'customer_whatsapp' => '089999999999',
            'refund_account' => 'BRI 00001111',
        ])->assertSessionHasErrors('customer_whatsapp');

        $this->assertSame('dp_diverifikasi', $order->fresh()->status);

        // 2. Customer cannot self-cancel once order enters production
        $order->update(['status' => 'dalam_produksi']);

        $this->actingAs($customer)
            ->get(route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $customer->phone]))
            ->assertOk()
            ->assertDontSee('Ajukan Pembatalan')
            ->assertSee('Hubungi Owner via WhatsApp');

        $this->actingAs($customer)
            ->post(route('customer.orders.cancel', $order->id), [
                'reason' => 'Ingin membatalkan saat sudah dimasak',
                'refund_account' => 'BCA 1234567890 a.n. Siti Aminah',
            ])->assertSessionHasErrors('cancellation');

        $this->assertSame('dalam_produksi', $order->fresh()->status);

        // 3. Customer self-cancellation before production requires refund_account when paid_amount > 0
        $order->update(['status' => 'dp_diverifikasi']);

        $this->actingAs($customer)
            ->post(route('customer.orders.cancel', $order->id), [
                'reason' => 'Acara keluarga diundur ke bulan depan',
            ])->assertSessionHasErrors('refund_account');

        // 4. Valid cancellation creates 50% DP refund, records account, frees capacity, notifies Owner & Admin
        $this->actingAs($customer)
            ->post(route('customer.orders.cancel', $order->id), [
                'reason' => 'Acara keluarga diundur ke bulan depan',
                'refund_account' => 'BCA 1234567890 a.n. Siti Aminah',
            ])->assertRedirect();

        $order->refresh();
        $refund = $order->refund()->firstOrFail();

        $this->assertSame('dibatalkan', $order->status);
        $this->assertSame('pending', $refund->status);
        $this->assertEquals(50.0, (float) $refund->refund_percentage);
        $this->assertEquals(round((float) $order->dp_amount * 0.5, 2), (float) $refund->refund_amount);
        $this->assertStringContainsString('BCA 1234567890 a.n. Siti Aminah', (string) $refund->notes);

        $bookedAfter = (int) app(OrderService::class)->getAvailableCapacityForDate('2026-12-10')['booked_boxes'];
        $this->assertSame($bookedBefore - 40, $bookedAfter);

        $this->assertTrue(
            $owner->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'pembatalan_pesanan'),
            'Owner should be notified when an order is cancelled.'
        );
        $this->assertTrue(
            $adminPesanan->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'pembatalan_pesanan'),
            'Admin pesanan should be notified when an order is cancelled.'
        );

        // 5. Owner processes refund with proof upload & notes, preserving customer account info and notifying customer
        $this->actingAs($owner)
            ->post(route('owner.refunds.process', $refund->id), [
                'refund_method' => 'transfer_bank',
                'proof_file' => UploadedFile::fake()->image('bukti-refund.png'),
                'notes' => 'Transfer m-Banking BCA selesai',
            ])->assertRedirect();

        $refund->refresh();
        $order->refresh();

        $this->assertSame('completed', $refund->status);
        $this->assertSame('transfer_bank', $refund->refund_method);
        $this->assertNotNull($refund->proof_path);
        Storage::disk('public')->assertExists($refund->proof_path);
        $this->assertStringContainsString('BCA 1234567890 a.n. Siti Aminah', (string) $refund->notes);
        $this->assertStringContainsString('Transfer m-Banking BCA selesai', (string) $refund->notes);
        $this->assertEquals((float) $refund->refund_amount, (float) $order->refunded_amount);

        $this->assertTrue(
            $customer->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'refund_selesai'),
            'Customer should be notified when Owner completes the refund transfer.'
        );

        $this->actingAs($owner)
            ->get(route('owner.orders.show', $order->id))
            ->assertOk()
            ->assertSee('Lihat Bukti Transfer Refund')
            ->assertSee('BCA 1234567890 a.n. Siti Aminah')
            ->assertSee('Transfer m-Banking BCA selesai');

        $this->actingAs($customer)
            ->get(route('tracking.index', ['order_number' => $order->order_number, 'whatsapp' => $customer->phone]))
            ->assertOk()
            ->assertSee('Lihat Bukti Transfer Refund')
            ->assertSee('Telah Dikembalikan');
    }
}
