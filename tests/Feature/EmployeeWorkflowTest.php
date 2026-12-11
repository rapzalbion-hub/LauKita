<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\User;
use App\Models\DailyIngredientChecklist;
use App\Models\EmployeeTask;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployeeWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_only_order_admin_and_owner_can_open_order_admin_queue(): void
    {
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $procurement = User::where('employee_type', 'pengadaan')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();

        $this->actingAs($admin)->get(route('employee.admin.orders.index'))->assertOk();
        $this->actingAs($procurement)->get(route('employee.admin.orders.index'))->assertForbidden();
        $this->actingAs($owner)->get(route('employee.admin.orders.index'))->assertOk();
    }

    public function test_delivery_dashboard_shows_only_assigned_delivery_tasks(): void
    {
        $courier = User::where('employee_type', 'pengiriman')->firstOrFail();
        $otherCourier = User::where('employee_type', 'pengiriman')->whereKeyNot($courier->id)->first();
        $procurement = User::where('employee_type', 'pengadaan')->firstOrFail();
        $order = $this->makeOrder('siap_dikirim', [
            'customer_name' => 'Pelanggan Pengiriman',
            'delivery_address' => 'Jl. Tujuan No. 10, Bojonegoro',
            'total_boxes' => 24,
        ]);
        $task = EmployeeTask::create([
            'title' => 'Pengiriman ' . $order->order_number,
            'task_type' => 'pengiriman',
            'assigned_to' => $courier->id,
            'assigned_by' => $courier->id,
            'order_id' => $order->id,
            'task_date' => $order->delivery_date,
            'status' => 'pending',
        ]);

        $this->actingAs($courier)->get(route('employee.deliveries.index'))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Pelanggan Pengiriman')
            ->assertSee('Jl. Tujuan No. 10, Bojonegoro')
            ->assertSee('24');
        $this->actingAs($procurement)->get(route('employee.deliveries.index'))->assertForbidden();

        if ($otherCourier) {
            $this->actingAs($otherCourier)->get(route('employee.deliveries.index'))->assertDontSee($order->order_number);
        }
    }

    public function test_order_admin_rejection_requires_reason_and_preserves_payment_amount(): void
    {
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $order = $this->makeOrder('menunggu_dp');
        $payment = Payment::create([
            'payment_number' => 'PAY-' . Str::upper(Str::random(12)),
            'order_id' => $order->id,
            'amount' => 50000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'pending',
            'proof_path' => 'payments/test.png',
        ]);
        $amount = (float) $payment->amount;

        $this->actingAs($admin)
            ->post(route('employee.admin.payments.verify', $payment), ['action' => 'reject'])
            ->assertSessionHasErrors('notes');

        $this->actingAs($admin)
            ->post(route('employee.admin.payments.verify', $payment), [
                'action' => 'reject',
                'notes' => 'Nominal pada bukti tidak terbaca.',
            ])
            ->assertRedirect();

        $this->assertSame($amount, (float) $payment->fresh()->amount);
        $this->assertSame('rejected', $payment->fresh()->verification_status);
        $this->assertSame('Nominal pada bukti tidak terbaca.', $payment->fresh()->notes);
    }

    public function test_order_admin_can_confirm_an_order_without_advancing_it_to_production(): void
    {
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $order = $this->makeOrder('menunggu_dp');

        $this->actingAs($admin)
            ->post(route('employee.admin.orders.confirm', $order), ['notes' => 'Detail pesanan sudah diperiksa.'])
            ->assertRedirect();

        $order->refresh();
        $this->assertSame('dikonfirmasi', $order->status);
        $this->assertNotNull($order->confirmed_at);
    }

    public function test_order_cannot_be_marked_ready_to_ship_without_completed_quality_checks(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $order = $this->makeOrder('dalam_produksi', [
            'confirmed_at' => now(), 'paid_amount' => 50000, 'remaining_amount' => 50000,
        ]);

        $this->actingAs($owner)
            ->post(route('owner.orders.status', $order), ['status' => 'siap_dikirim'])
            ->assertSessionHasErrors('qc');

        $this->assertSame('dalam_produksi', $order->fresh()->status);
    }

    public function test_chef_approves_shortage_and_assigns_it_to_procurement_employee(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $ingredient = \App\Models\Ingredient::firstOrFail();
        $checklist = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(5)->toDateString(),
            'ingredient_id' => $ingredient->id,
            'required_quantity' => 10,
            'available_stock' => 4,
            'shortage_quantity' => 6,
            'shopping_status' => 'perlu_dibeli',
        ]);

        $this->actingAs($chef)->post(route('kitchen.checklists.approve', $checklist), [
            'assigned_buyer_id' => $buyer->id,
            'approval_notes' => 'Beli sesuai jumlah kekurangan.',
        ])->assertRedirect();

        $this->assertDatabaseHas('daily_ingredient_checklists', [
            'id' => $checklist->id,
            'approval_status' => 'approved',
            'assigned_buyer_id' => $buyer->id,
        ]);
        $this->assertDatabaseHas('employee_tasks', [
            'assigned_to' => $buyer->id,
            'task_type' => 'belanja_bahan',
            'title' => 'Pengadaan: ' . $ingredient->name,
        ]);
    }

    public function test_procurement_can_record_only_approved_purchase_and_must_upload_receipt(): void
    {
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $ingredient = \App\Models\Ingredient::firstOrFail();
        $payload = [
            'purchase_date' => now()->toDateString(),
            'payment_method' => 'tunai',
            'items' => [['ingredient_id' => $ingredient->id, 'quantity' => 3, 'unit_price' => 12000]],
        ];

        $this->actingAs($buyer)->from(route('employee.dashboard'))
            ->post(route('employee.purchases.store'), $payload + ['receipt_photo' => UploadedFile::fake()->image('nota.png')])
            ->assertSessionHasErrors('items.0.ingredient_id');

        $checklist = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(2)->toDateString(),
            'ingredient_id' => $ingredient->id,
            'required_quantity' => 3,
            'available_stock' => 0,
            'shortage_quantity' => 3,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);

        $this->post(route('employee.purchases.store'), $payload + ['receipt_photo' => UploadedFile::fake()->image('nota.png')])
            ->assertRedirect();

        $this->assertSame('sudah_dibeli', $checklist->fresh()->shopping_status);
    }

    public function test_qc_delivery_proof_and_final_payment_are_required_to_finish_order(): void
    {
        $customer = User::where('role', 'pelanggan')->firstOrFail();
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $courier = User::where('employee_type', 'pengiriman')->firstOrFail();
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $order = $this->makeOrder('packing', [
            'user_id' => $customer->id,
            'confirmed_at' => now(),
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
        ]);
        Payment::create([
            'payment_number' => 'PAY-' . Str::upper(Str::random(12)),
            'order_id' => $order->id,
            'amount' => 50000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $checks = array_merge(['decision' => 'pass'], array_fill_keys(\App\Models\OrderQualityCheck::CHECKS, '1'));
        $incompleteChecks = $checks;
        unset($incompleteChecks['food_complete']);
        $this->actingAs($qcEmployee)
            ->post(route('employee.quality-control.store', $order), $incompleteChecks)
            ->assertSessionHasErrors('food_complete');
        $this->assertSame('packing', $order->fresh()->status);

        $this->actingAs($qcEmployee)
            ->post(route('employee.quality-control.store', $order), $checks)
            ->assertRedirect();
        $this->assertSame('siap_dikirim', $order->fresh()->status);
        $this->assertTrue($courier->notifications()->exists());

        $task = EmployeeTask::where('order_id', $order->id)->where('task_type', 'pengiriman')->firstOrFail();
        $this->assertSame($courier->id, $task->assigned_to);
        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), ['status' => 'dalam_perjalanan'])
            ->assertRedirect();
        $this->assertSame('dalam_pengiriman', $order->fresh()->status);

        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), [
                'status' => 'terkirim',
                'proof_file' => UploadedFile::fake()->image('serah-terima.png'),
                'employee_notes' => 'Pesanan diterima pelanggan.',
            ])->assertRedirect();
        $this->assertSame('terkirim', $order->fresh()->status);
        $this->assertDatabaseHas('task_attachments', ['employee_task_id' => $task->id]);

        $settlement = Payment::create([
            'payment_number' => 'PAY-' . Str::upper(Str::random(12)),
            'order_id' => $order->id,
            'amount' => 50000,
            'transaction_type' => 'pelunasan',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'pending',
            'proof_path' => 'payments/settlement.png',
        ]);
        $this->actingAs($admin)->post(route('employee.admin.payments.verify', $settlement), [
            'action' => 'approve',
        ])->assertRedirect();

        $this->assertSame('selesai', $order->fresh()->status);
        $this->assertSame(0.0, (float) $order->fresh()->remaining_amount);
        $notification = $customer->notifications()->get()->first(fn ($item) => ($item->data['title'] ?? null) === 'Pesanan selesai');
        $this->assertNotNull($notification);
        $this->actingAs($customer)->get(route('user.notifications'))
            ->assertOk()->assertSee('Pesanan selesai');
        $this->post(route('user.notifications.read', $notification->id))->assertRedirect();
        $this->assertNotNull($customer->notifications()->whereKey($notification->id)->firstOrFail()->read_at);
    }

    public function test_qc_card_displays_menu_composition_from_product_data(): void
    {
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $product = \App\Models\Product::where('code', 'PKT-C')->firstOrFail();
        $order = $this->makeOrder('packing');
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit' => 'box',
            'quantity' => 20,
            'unit_price' => $product->price,
            'subtotal' => 20 * (float) $product->price,
            'recipe_snapshot' => [],
        ]);

        $this->actingAs($qcEmployee)->get(route('employee.quality-control.index'))
            ->assertOk()
            ->assertSee('Paket C')
            ->assertSee('1 ekor ayam bakar utuh')
            ->assertSee('Puding');
    }

    public function test_qc_rework_requires_a_note_and_returns_order_to_the_chef(): void
    {
        Storage::fake('public');
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $order = $this->makeOrder('packing', [
            'confirmed_at' => now(), 'paid_amount' => 50000, 'remaining_amount' => 50000,
        ]);

        $this->actingAs($qcEmployee)->post(route('employee.quality-control.store', $order), [
            'decision' => 'save',
            'quantity_matches' => '1',
            'notes' => 'Jumlah sudah diperiksa, pengecekan lain dilanjutkan.',
        ])->assertRedirect();
        $savedCheck = \App\Models\OrderQualityCheck::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $savedCheck->result);
        $this->assertTrue($savedCheck->quantity_matches);
        $this->assertSame($qcEmployee->id, $savedCheck->checked_by);
        $this->assertNotNull($savedCheck->checked_at);

        $this->actingAs($qcEmployee)->from(route('employee.quality-control.index'))
            ->post(route('employee.quality-control.store', $order), ['decision' => 'rework'])
            ->assertSessionHasErrors('notes');

        $this->post(route('employee.quality-control.store', $order), [
            'decision' => 'rework',
            'notes' => 'Kemasan bocor, mohon ganti sebelum dikirim.',
            'quantity_matches' => '1',
            'package_matches' => '1',
            'food_complete' => '1',
            'packaging_clean' => '0',
            'no_damaged_or_missing_food' => '1',
            'photo' => UploadedFile::fake()->image('packing.png'),
        ])->assertRedirect();

        $check = \App\Models\OrderQualityCheck::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('needs_rework', $check->result);
        $this->assertSame($qcEmployee->id, $check->checked_by);
        $this->assertSame('dalam_produksi', $order->fresh()->status);
        Storage::disk('public')->assertExists($check->photo_path);
        $this->assertTrue($chef->notifications()->exists());
    }

    private function makeOrder(string $status, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'TEST-' . Str::upper(Str::random(12)),
            'customer_name' => 'Pelanggan Test',
            'customer_whatsapp' => '081234567890',
            'delivery_address' => 'Jl. Test No. 1',
            'delivery_area_name' => 'Bojonegoro',
            'delivery_date' => now()->addDays(5)->toDateString(),
            'total_amount' => 100000,
            'dp_amount' => 50000,
            'paid_amount' => 0,
            'remaining_amount' => 100000,
            'status' => $status,
            'payment_status' => 'belum_bayar',
        ], $overrides));
    }
}
