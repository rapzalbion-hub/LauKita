<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutWizardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_full_four_step_checkout_flow_with_manual_transfer_proof_and_success_page(): void
    {
        Storage::fake('public');

        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $paketB = Product::where('code', 'PKT-B')->firstOrFail();
        $paketC = Product::where('code', 'PKT-C')->firstOrFail();
        $tumpengMini = Product::where('code', 'TMP-MINI')->firstOrFail();
        $tumpengBesar = Product::where('code', 'TMP-BESAR')->firstOrFail();

        // Halaman 1: Pilih Menu displays all 5 products and prices
        $this->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('1. Pilih Menu Katering')
            ->assertSee($paketA->name)
            ->assertSee('Rp18.000')
            ->assertSee($paketB->name)
            ->assertSee('Rp25.000')
            ->assertSee($paketC->name)
            ->assertSee('Rp35.000')
            ->assertSee('Tanpa nasi, 1 ekor ayam bakar utuh')
            ->assertSee($tumpengMini->name)
            ->assertSee('Rp150.000')
            ->assertSee('Untuk 10 orang')
            ->assertSee($tumpengBesar->name)
            ->assertSee('Rp450.000')
            ->assertSee('Untuk 40 orang');

        // Submit Step 1: 30 Paket A + 20 Paket B = 50 box (free shipping) + 1 Tumpeng Mini
        $this->post(route('checkout.menu.store'), [
            'items' => [
                ['product_id' => $paketA->id, 'quantity' => 30],
                ['product_id' => $paketB->id, 'quantity' => 20],
                ['product_id' => $paketC->id, 'quantity' => 0],
                ['product_id' => $tumpengMini->id, 'quantity' => 1],
            ],
        ])->assertRedirect(route('checkout.schedule'));

        // Halaman 2: Tanggal & Waktu
        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(4)->toDateString();
        $this->get(route('checkout.schedule'))
            ->assertOk()
            ->assertSee('2. Tanggal dan Waktu Pengiriman')
            ->assertSee('50 box')
            ->assertSee('Wajib minimal H-3');

        // Calendar JSON endpoint returns daily capacity & selectability
        $month = Carbon::parse($deliveryDate)->format('Y-m');
        $this->getJson(route('checkout.calendar-availability', ['month' => $month]))
            ->assertOk()
            ->assertJsonPath('required_lead_days', 3)
            ->assertJsonPath('requested_boxes', 50)
            ->assertJsonStructure([
                'month',
                'month_label',
                'days' => [
                    ['date', 'booked_boxes', 'remaining_boxes', 'max_boxes', 'meets_lead_time', 'selectable'],
                ],
            ]);

        $this->post(route('checkout.schedule.store'), [
            'delivery_date' => $deliveryDate,
            'delivery_time' => '10:00',
        ])->assertRedirect(route('checkout.address'));

        // Halaman 3: Alamat Pengiriman
        $this->get(route('checkout.address'))
            ->assertOk()
            ->assertSee('3. Alamat Pengiriman')
            ->assertSee('Pukul 10:00 WIB')
            ->assertSee('Ongkos Kirim Gratis');

        $this->post(route('checkout.address.store'), [
            'customer_name' => 'Budi Santoso',
            'customer_whatsapp' => '081234567890',
            'customer_email' => 'budi@example.test',
            'delivery_district' => 'Kapas',
            'delivery_address' => 'Jl. Raya Kapas No. 45 RT 02 RW 01, Bojonegoro',
            'location_notes' => 'Dekat Balai Desa Kapas',
        ])->assertRedirect(route('checkout.payment'));

        // Navigate back to Step 3 and verify entered data is preserved
        $this->get(route('checkout.address'))
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('081234567890')
            ->assertSee('Jl. Raya Kapas No. 45 RT 02 RW 01, Bojonegoro')
            ->assertSee('Dekat Balai Desa Kapas');

        // Halaman 4: Pembayaran
        // Subtotal = 30*18000 (540000) + 20*25000 (500000) + 1*150000 (150000) = 1.190.000
        // Ongkir = Gratis (>= 50 box) -> Total = 1.190.000, DP 50% = 595.000
        $this->get(route('checkout.payment'))
            ->assertOk()
            ->assertSee('4. Pembayaran dan Konfirmasi')
            ->assertSee('Rp1.190.000')
            ->assertSee('Rp595.000')
            ->assertSee('Transfer Bank Manual')
            ->assertSee('QRIS')
            ->assertSee('Tunai di Dapur Katering');

        // Transfer manual without proof is rejected
        $this->from(route('checkout.payment'))
            ->post(route('checkout.confirm'), [
                'payment_method' => 'transfer_bank',
                'sender_bank' => 'BCA a.n. Budi Santoso',
            ])
            ->assertSessionHasErrors('proof_file');

        // Submit confirmation with transfer proof in one atomic transaction
        $confirmResponse = $this->post(route('checkout.confirm'), [
            'payment_method' => 'transfer_bank',
            'sender_bank' => 'BCA a.n. Budi Santoso',
            'proof_file' => UploadedFile::fake()->image('bukti-transfer-dp.png'),
            'payment_notes' => 'Transfer DP 50% via m-BCA',
        ]);

        $order = Order::with(['items', 'payments'])->latest('id')->firstOrFail();
        $confirmResponse->assertRedirect(route('checkout.success', $order->order_number));

        $this->assertEquals(50, $order->total_boxes);
        $this->assertEquals(1, $order->total_tumpeng);
        $this->assertEquals(1190000.00, (float) $order->subtotal);
        $this->assertEquals(0.00, (float) $order->shipping_fee);
        $this->assertEquals(1190000.00, (float) $order->total_amount);
        $this->assertEquals(595000.00, (float) $order->dp_amount);
        $this->assertSame('dp_menunggu_verifikasi', $order->payment_status);
        $this->assertSame('Kec. Kapas, Bojonegoro', $order->delivery_area_name);
        $this->assertCount(1, $order->payments);

        /** @var Payment $payment */
        $payment = $order->payments->first();
        $this->assertSame('dp', $payment->transaction_type);
        $this->assertSame('transfer_bank', $payment->payment_method);
        $this->assertSame('pending', $payment->verification_status);
        $this->assertEquals(595000.00, (float) $payment->amount);
        Storage::disk('public')->assertExists($payment->proof_path);

        // Halaman 5: Pesanan Berhasil
        $this->get(route('checkout.success', $order->order_number))
            ->assertOk()
            ->assertSee('Pesanan Berhasil Dibuat')
            ->assertSee($order->order_number)
            ->assertSee('DP menunggu verifikasi')
            ->assertSee('Lihat Detail Pesanan')
            ->assertSee('Kembali ke Beranda');
    }

    public function test_wizard_enforces_min_20_boxes_lead_time_h3_h7_shipping_fee_and_300_box_capacity(): void
    {
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        // 19 box rejected at Step 1
        $this->from(route('checkout.index'))
            ->post(route('checkout.menu.store'), [
                'items' => [['product_id' => $paketA->id, 'quantity' => 19]],
            ])
            ->assertSessionHasErrors('quantity');

        // 301 box rejected at Step 1
        $this->from(route('checkout.index'))
            ->post(route('checkout.menu.store'), [
                'items' => [['product_id' => $paketA->id, 'quantity' => 301]],
            ])
            ->assertSessionHasErrors('quantity');

        // 40 box (< 50) gets Rp20.000 shipping fee and requires H-3
        $this->post(route('checkout.menu.store'), [
            'items' => [['product_id' => $paketA->id, 'quantity' => 40]],
        ])->assertRedirect(route('checkout.schedule'));

        $tooSoonH2 = Carbon::now('Asia/Jakarta')->addDays(2)->toDateString();
        $this->from(route('checkout.schedule'))
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => $tooSoonH2,
                'delivery_time' => '09:00',
            ])
            ->assertSessionHasErrors('delivery_date');

        $validH3 = Carbon::now('Asia/Jakarta')->addDays(3)->toDateString();
        $this->post(route('checkout.schedule.store'), [
            'delivery_date' => $validH3,
            'delivery_time' => '09:00',
        ])->assertRedirect(route('checkout.address'));

        $this->post(route('checkout.address.store'), [
            'customer_name' => 'Sari Wulandari',
            'customer_whatsapp' => '081345678901',
            'delivery_district' => 'Dander',
            'delivery_address' => 'Jl. Raya Dander No. 12, Bojonegoro',
        ])->assertRedirect(route('checkout.payment'));

        // Confirm with tunai (no proof required)
        $this->post(route('checkout.confirm'), [
            'payment_method' => 'tunai',
        ])->assertRedirect();

        $order40 = Order::latest('id')->firstOrFail();
        $this->assertEquals(40, $order40->total_boxes);
        $this->assertEquals(720000.00, (float) $order40->subtotal);
        $this->assertEquals(20000.00, (float) $order40->shipping_fee);
        $this->assertEquals(740000.00, (float) $order40->total_amount);
        $this->assertEquals(370000.00, (float) $order40->dp_amount);
        $this->assertSame('belum_bayar', $order40->payment_status);

        // 101 box requires H-7 and respects existing booked capacity (300 max/day)
        $targetDate = Carbon::now('Asia/Jakarta')->addDays(8)->toDateString();
        app(OrderService::class)->createOrder([
            'customer_name' => 'Pemesan Awal',
            'customer_whatsapp' => '081200000011',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Panglima Sudirman No. 5, Bojonegoro',
            'delivery_date' => $targetDate,
            'delivery_time' => '08:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 220]],
        ]);

        // 101 box at H-6 rejected
        $this->post(route('checkout.menu.store'), [
            'items' => [['product_id' => $paketA->id, 'quantity' => 101]],
        ])->assertRedirect(route('checkout.schedule'));

        $this->from(route('checkout.schedule'))
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => Carbon::now('Asia/Jakarta')->addDays(6)->toDateString(),
                'delivery_time' => '10:00',
            ])
            ->assertSessionHasErrors('delivery_date');

        // 101 box on targetDate (220 booked -> remaining 80) rejected because 220 + 101 > 300
        $this->from(route('checkout.schedule'))
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => $targetDate,
                'delivery_time' => '10:00',
            ])
            ->assertSessionHasErrors('delivery_date');
    }

    public function test_authenticated_customer_sees_saved_addresses_from_real_orders_and_success_page_is_protected(): void
    {
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $date = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();

        $existingOrder = app(OrderService::class)->createOrder([
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_whatsapp' => $customer->phone,
            'delivery_area_name' => 'Kec. Baureno, Bojonegoro',
            'delivery_address' => 'Jl. Raya Baureno No. 88, Bojonegoro',
            'delivery_date' => $date,
            'delivery_time' => '11:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 20]],
        ]);

        // Unauthorized guest cannot view another customer's success page
        $this->get(route('checkout.success', $existingOrder->order_number))
            ->assertForbidden();

        // Authenticated owner of order can view success page
        $this->actingAs($customer)
            ->get(route('checkout.success', $existingOrder->order_number))
            ->assertOk()
            ->assertSee($existingOrder->order_number);

        // Saved address from real customer/order appears on Step 3
        $this->actingAs($customer)
            ->post(route('checkout.menu.store'), [
                'items' => [['product_id' => $paketA->id, 'quantity' => 25]],
            ])->assertRedirect(route('checkout.schedule'));

        $this->actingAs($customer)
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => $date,
                'delivery_time' => '10:00',
            ])->assertRedirect(route('checkout.address'));

        $this->actingAs($customer)
            ->get(route('checkout.address'))
            ->assertOk()
            ->assertSee('Pilih Alamat Tersimpan')
            ->assertSee('Jl. Raya Baureno No. 88, Bojonegoro');
    }

    public function test_wizard_preserves_data_when_navigating_back_and_prevents_overbooking_on_confirm(): void
    {
        Storage::fake('public');

        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $targetDate = Carbon::now('Asia/Jakarta')->addDays(8)->toDateString();

        // Fill Steps 1, 2, 3
        $this->post(route('checkout.menu.store'), [
            'items' => [['product_id' => $paketA->id, 'quantity' => 60]],
        ])->assertRedirect(route('checkout.schedule'));

        $this->post(route('checkout.schedule.store'), [
            'delivery_date' => $targetDate,
            'delivery_time' => '13:00',
        ])->assertRedirect(route('checkout.address'));

        $this->post(route('checkout.address.store'), [
            'customer_name' => 'Rina Kusuma',
            'customer_whatsapp' => '081255556666',
            'delivery_district' => 'Sumberrejo',
            'delivery_address' => 'Jl. Raya Sumberrejo No. 99, Bojonegoro',
            'location_notes' => 'Samping Puskesmas',
        ])->assertRedirect(route('checkout.payment'));

        // Navigate back across Steps 3, 2, 1 and ensure all data stays intact
        $this->get(route('checkout.address'))->assertOk()->assertSee('Rina Kusuma')->assertSee('Samping Puskesmas');
        $this->get(route('checkout.schedule'))->assertOk()->assertSee($targetDate)->assertSee('13:00');
        $this->get(route('checkout.index'))->assertOk()->assertSee('60');

        // Simulate concurrent order taking 260 boxes on the same date before customer confirms
        app(OrderService::class)->createOrder([
            'customer_name' => 'Pesanan Bersamaan',
            'customer_whatsapp' => '081299990000',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_address' => 'Jl. Diponegoro No. 10, Bojonegoro',
            'delivery_date' => $targetDate,
            'delivery_time' => '09:00',
            'items' => [['product_id' => $paketA->id, 'quantity' => 260]],
        ]);

        // Confirming 60 boxes now exceeds 300 (260 + 60 = 320) -> redirects to schedule cleanly without saving proof or order
        $this->from(route('checkout.payment'))
            ->post(route('checkout.confirm'), [
                'payment_method' => 'transfer_bank',
                'proof_file' => UploadedFile::fake()->image('orphan-check.png'),
            ])
            ->assertRedirect(route('checkout.schedule'))
            ->assertSessionHasErrors('delivery_date');

        $this->assertSame([], Storage::disk('public')->files('payments'));
        $this->assertDatabaseMissing('orders', ['customer_name' => 'Rina Kusuma']);
    }

    public function test_owner_qris_image_cart_shortcut_and_rejected_payment_reupload_flow(): void
    {
        Storage::fake('public');

        $owner = User::where('role', 'owner')->firstOrFail();
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        // 1. Owner uploads official QRIS image
        $this->actingAs($owner)
            ->put(route('owner.settings.update'), [
                'business_name' => 'LauKita Catering',
                'qris_merchant_name' => 'LAUKITA CATERING BOJONEGORO',
                'qris_image' => UploadedFile::fake()->image('qris-laukita.png'),
            ])
            ->assertRedirect();

        $qrisPath = \App\Models\Setting::getValue('qris_image_path');
        $this->assertNotNull($qrisPath);
        Storage::disk('public')->assertExists($qrisPath);

        // 2. Cart with < 20 boxes routes to checkout.index; cart with >= 20 boxes routes straight to checkout.schedule
        $this->actingAs($customer)
            ->post(route('cart.add'), ['product_id' => $paketA->id, 'quantity' => 10])
            ->assertRedirect(route('cart.index'));
        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Sesuaikan Menu Pesanan')
            ->assertDontSee(route('checkout.schedule'));

        $this->actingAs($customer)
            ->post(route('cart.add'), ['product_id' => $paketA->id, 'quantity' => 20])
            ->assertRedirect(route('cart.index'));
        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee(route('checkout.schedule'))
            ->assertSee('Lanjut ke Tanggal &amp; Waktu', false);

        // 3. Complete checkout and verify QRIS image appears on Step 4
        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();
        $this->actingAs($customer)
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => $deliveryDate,
                'delivery_time' => '10:00',
            ])->assertRedirect(route('checkout.address'));

        $this->actingAs($customer)
            ->post(route('checkout.address.store'), [
                'customer_name' => 'Dina Puspita',
                'customer_whatsapp' => '081277778888',
                'delivery_district' => 'Bojonegoro',
                'delivery_address' => 'Jl. Veteran No. 15, Bojonegoro',
            ])->assertRedirect(route('checkout.payment'));

        $this->actingAs($customer)
            ->get(route('checkout.payment'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($qrisPath))
            ->assertSee('Pindai kode QRIS');

        $this->actingAs($customer)
            ->post(route('checkout.confirm'), [
                'payment_method' => 'transfer_bank',
                'proof_file' => UploadedFile::fake()->image('bukti-buram.png'),
            ])->assertRedirect();

        $order = Order::with('payments')->latest('id')->firstOrFail();
        $payment = $order->payments->firstOrFail();

        // 4. Admin rejects payment proof with clear reason
        $this->actingAs($admin)
            ->post(route('employee.admin.payments.verify', $payment), [
                'action' => 'reject',
                'notes' => 'Foto struk buram, nominal transfer tidak terbaca.',
            ])
            ->assertRedirect();

        // 5. Tracking & Payment pages display the exact rejection reason and allow re-uploading proof
        $this->actingAs($customer)
            ->get(route('tracking.index', [
                'order_number' => $order->order_number,
                'whatsapp' => $order->customer_whatsapp,
            ]))
            ->assertOk()
            ->assertSee('Bukti Pembayaran Ditolak')
            ->assertSee('Foto struk buram, nominal transfer tidak terbaca.')
            ->assertSee('Unggah Ulang Bukti');

        $this->actingAs($customer)
            ->get(route('payment.show', $order->order_number))
            ->assertOk()
            ->assertSee('Bukti Pembayaran Sebelumnya Ditolak')
            ->assertSee('Foto struk buram, nominal transfer tidak terbaca.')
            ->assertSee(Storage::disk('public')->url($qrisPath));

        $this->actingAs($customer)
            ->post(route('payment.submit', $order->order_number), [
                'payment_method' => 'qris',
                'transaction_date' => now()->toDateString(),
                'proof_file' => UploadedFile::fake()->image('bukti-jelas.png'),
            ])->assertRedirect();

        $this->assertSame('dp_menunggu_verifikasi', $order->fresh()->payment_status);
        $this->assertEquals(2, $order->payments()->count());
    }

    public function test_customer_address_book_crud_checkout_integration_and_invoice_pdf_download(): void
    {
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $otherCustomer = User::create([
            'name' => 'Pelanggan Lain',
            'email' => 'pelanggan.lain@example.test',
            'phone' => '081200009999',
            'role' => 'pelanggan',
            'is_active' => true,
            'password' => bcrypt('password123'),
        ]);
        $otherCustomer->assignRole('pelanggan');

        // 1. Add first address -> automatically default
        $this->actingAs($customer)
            ->post(route('customer.addresses.store'), [
                'label' => 'Rumah',
                'recipient_name' => 'Andi Wijaya',
                'whatsapp' => '081298765432',
                'district' => 'Bojonegoro',
                'full_address' => 'Jl. Panglima Sudirman No. 10, Bojonegoro',
                'location_notes' => 'Pagar cokelat',
            ])
            ->assertRedirect(route('customer.addresses.index'));

        $homeAddr = $customer->addresses()->firstOrFail();
        $this->assertTrue($homeAddr->is_default);

        // 2. Add second address & switch default
        $this->actingAs($customer)
            ->post(route('customer.addresses.store'), [
                'label' => 'Kantor',
                'recipient_name' => 'Andi Wijaya (Kantor)',
                'whatsapp' => '081298765432',
                'district' => 'Kapas',
                'full_address' => 'Jl. Raya Kapas Km 5, Gedung Pertemuan',
                'location_notes' => 'Resepsionis lantai 1',
                'is_default' => '1',
            ])
            ->assertRedirect(route('customer.addresses.index'));

        $officeAddr = $customer->addresses()->where('label', 'Kantor')->firstOrFail();
        $this->assertTrue($officeAddr->is_default);
        $this->assertFalse($homeAddr->fresh()->is_default);

        // 3. Edit existing address
        $this->actingAs($customer)
            ->put(route('customer.addresses.update', $homeAddr), [
                'label' => 'Rumah Utama',
                'recipient_name' => 'Andi Wijaya',
                'whatsapp' => '081298765432',
                'district' => 'Dander',
                'full_address' => 'Jl. Raya Dander No. 77, Bojonegoro',
                'location_notes' => 'Dekat masjid',
            ])
            ->assertRedirect(route('customer.addresses.index'));

        $this->assertSame('Rumah Utama', $homeAddr->fresh()->label);
        $this->assertSame('Dander', $homeAddr->fresh()->area_name);

        // 4. Switch default back to Rumah Utama & verify ownership isolation
        $this->actingAs($customer)
            ->post(route('customer.addresses.default', $homeAddr))
            ->assertRedirect(route('customer.addresses.index'));
        $this->assertTrue($homeAddr->fresh()->is_default);

        $this->actingAs($otherCustomer)
            ->delete(route('customer.addresses.destroy', $homeAddr))
            ->assertForbidden();

        // 5. Checkout Step 3 auto-prefills default address & can save a new address to book
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();
        $deliveryDate = Carbon::now('Asia/Jakarta')->addDays(5)->toDateString();

        $this->actingAs($customer)
            ->post(route('checkout.menu.store'), [
                'items' => [['product_id' => $paketA->id, 'quantity' => 30]],
            ])->assertRedirect(route('checkout.schedule'));

        $this->actingAs($customer)
            ->post(route('checkout.schedule.store'), [
                'delivery_date' => $deliveryDate,
                'delivery_time' => '11:00',
            ])->assertRedirect(route('checkout.address'));

        $this->actingAs($customer)
            ->get(route('checkout.address'))
            ->assertOk()
            ->assertSee('Jl. Raya Dander No. 77, Bojonegoro')
            ->assertSee('Kelola Buku Alamat')
            ->assertSee('Simpan alamat ini ke Buku Alamat saya');

        $this->actingAs($customer)
            ->post(route('checkout.address.store'), [
                'customer_name' => 'Andi Acara',
                'customer_whatsapp' => '081298765432',
                'delivery_district' => 'Kalitidu',
                'delivery_address' => 'Gedung Serbaguna Kalitidu No. 2, Bojonegoro',
                'location_notes' => 'Pintu selatan',
                'save_to_address_book' => '1',
                'address_label' => 'Gedung Acara',
            ])->assertRedirect(route('checkout.payment'));

        $this->assertDatabaseHas('customer_addresses', [
            'user_id' => $customer->id,
            'label' => 'Gedung Acara',
            'area_name' => 'Kalitidu',
        ]);

        // 6. Delete default address -> remaining address automatically becomes default
        $this->actingAs($customer)
            ->delete(route('customer.addresses.destroy', $homeAddr))
            ->assertRedirect(route('customer.addresses.index'));
        $this->assertTrue($customer->addresses()->where('is_default', true)->exists());

        // 7. Complete order & test Customer Invoice PDF download authorization
        $this->actingAs($customer)
            ->post(route('checkout.confirm'), [
                'payment_method' => 'tunai',
            ])->assertRedirect();

        $order = Order::latest('id')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('checkout.success', $order->order_number))
            ->assertOk()
            ->assertSee('Unduh Invoice PDF');

        $pdfResponse = $this->actingAs($customer)
            ->get(route('customer.orders.invoice', ['orderNumber' => $order->order_number]));
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        // Guest with matching WhatsApp can download; unrelated customer without matching WhatsApp gets 403
        $this->actingAs($otherCustomer)
            ->get(route('customer.orders.invoice', ['orderNumber' => $order->order_number]))
            ->assertForbidden();

        $this->actingAs($otherCustomer)
            ->get(route('customer.orders.invoice', [
                'orderNumber' => $order->order_number,
                'whatsapp' => $order->customer_whatsapp,
            ]))
            ->assertOk();
    }

    public function test_customer_login_redirects_to_home_while_staff_roles_keep_dashboards(): void
    {
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();

        $this->post(route('login.submit'), [
            'email' => $customer->email,
            'password' => 'password123',
        ])->assertRedirect(route('home'));

        $this->post(route('logout'));

        $this->post(route('login.submit'), [
            'email' => $owner->email,
            'password' => 'password123',
        ])->assertRedirect(route('owner.dashboard'));
    }
}
