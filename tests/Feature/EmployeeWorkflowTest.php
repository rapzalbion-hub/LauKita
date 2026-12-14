<?php

namespace Tests\Feature;

use App\Models\DailyIngredientChecklist;
use App\Models\EmployeeTask;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderQualityCheck;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductRecipeVersion;
use App\Models\Purchase;
use App\Models\RecipeChangeProposal;
use App\Models\Refund;
use App\Models\User;
use App\Services\IngredientCalculationService;
use App\Services\OrderService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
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
            'title' => 'Pengiriman '.$order->order_number,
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
            'payment_number' => 'PAY-'.Str::upper(Str::random(12)),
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
        $ingredient = Ingredient::firstOrFail();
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
            'title' => 'Pengadaan: '.$ingredient->name,
        ]);
    }

    public function test_procurement_can_record_only_approved_purchase_and_must_upload_receipt(): void
    {
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $ingredient = Ingredient::firstOrFail();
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

        $stockBefore = (float) $ingredient->fresh()->current_stock;
        $this->post(route('employee.purchases.store'), $payload + ['receipt_photo' => UploadedFile::fake()->image('nota.png')])
            ->assertRedirect();

        $this->assertSame('menunggu_penerimaan', $checklist->fresh()->shopping_status);
        $this->assertSame($stockBefore, (float) $ingredient->fresh()->current_stock);
        $purchase = Purchase::latest('id')->firstOrFail();
        $this->assertSame('awaiting_receipt', $purchase->status);

        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $this->actingAs($chef)->post(route('kitchen.purchases.receive', $purchase))->assertRedirect();

        $this->assertSame('sudah_dibeli', $checklist->fresh()->shopping_status);
        $this->assertSame('received', $purchase->fresh()->status);
        $this->assertGreaterThan($stockBefore, (float) $ingredient->fresh()->current_stock);
    }

    public function test_confirmed_ingredient_recap_uses_saved_recipes_for_packages_and_separate_tumpeng(): void
    {
        $deliveryDate = now()->addDays(5)->toDateString();
        $order = $this->makeOrder('dp_diverifikasi', [
            'delivery_date' => $deliveryDate,
            'confirmed_at' => now(),
            'total_boxes' => 60,
            'total_tumpeng' => 2,
        ]);
        $products = Product::whereIn('code', ['PKT-A', 'PKT-B', 'PKT-C', 'TMP-MINI', 'TMP-BESAR'])->get()->keyBy('code');
        $quantities = ['PKT-A' => 20, 'PKT-B' => 20, 'PKT-C' => 20, 'TMP-MINI' => 1, 'TMP-BESAR' => 1];

        foreach ($quantities as $code => $quantity) {
            $product = $products->get($code);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit' => $product->unit,
                'counts_toward_box_capacity' => $product->counts_toward_box_capacity,
                'quantity' => $quantity,
                'unit_price' => $product->price,
                'subtotal' => $quantity * (float) $product->price,
                'recipe_snapshot' => [],
            ]);
        }

        $recap = app(IngredientCalculationService::class)->calculateForDateRange($deliveryDate, $deliveryDate);
        $this->assertSame(1, $recap['total_orders']);
        $this->assertSame(60, $recap['total_boxes']);
        $this->assertSame(2, $recap['total_tumpeng']);
        $this->assertSame(5, count($recap['product_summary']));
        $this->assertNotEmpty($recap['daily_breakdown'][0]['ingredients']);

        foreach ($products as $code => $product) {
            foreach ($product->recipes as $recipe) {
                $ingredientRow = collect($recap['ingredients'])->firstWhere('ingredient_id', $recipe->ingredient_id);
                $this->assertNotNull($ingredientRow, "Resep {$code} tidak masuk rekap.");
                $this->assertTrue(collect($ingredientRow['recipe_breakdown'])->contains('product_id', $product->id));
            }
        }

        $rice = Ingredient::where('sku', 'BHN-001')->firstOrFail();
        $riceRow = collect($recap['ingredients'])->firstWhere('ingredient_id', $rice->id);
        $this->assertFalse(collect($riceRow['recipe_breakdown'])->contains('product_id', $products['PKT-C']->id));
    }

    public function test_chef_can_open_recipe_management_and_ingredient_period_filters(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();

        $this->actingAs($chef)->get(route('kitchen.recipes'))
            ->assertOk()
            ->assertSee('Komposisi Bahan Resep')
            ->assertSee(route('kitchen.recipes.proposals.store', Product::where('code', 'PKT-A')->firstOrFail()));

        $this->get(route('kitchen.ingredients', ['period' => 14]))
            ->assertOk()
            ->assertSee('14 hari')
            ->assertSee('Tanggal mulai');

        $this->get(route('kitchen.ingredients', [
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
        ]))->assertSessionHasErrors('end_date');
    }

    public function test_chef_recipe_proposal_stays_pending_until_owner_approves_and_preserves_history(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $product = Product::where('code', 'PKT-A')->firstOrFail()->load('recipes');
        $recipe = $product->recipes->first();
        $beforeQuantity = (float) $recipe->quantity;
        $proposedQuantity = $beforeQuantity + 0.125;
        $items = $product->recipes->map(fn ($row) => [
            'ingredient_id' => $row->ingredient_id,
            'ingredient_unit_id' => $row->ingredient_unit_id,
            'quantity' => (float) $row->quantity,
        ])->values()->all();
        $items[0]['quantity'] = $proposedQuantity;

        $historicalOrder = $this->makeOrder('selesai', [
            'delivery_date' => now()->subDay()->toDateString(),
            'confirmed_at' => now()->subDays(2),
        ]);
        OrderItem::create([
            'order_id' => $historicalOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit' => $product->unit,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
            'recipe_snapshot' => [[
                'ingredient_id' => $recipe->ingredient_id,
                'ingredient_name' => $recipe->ingredient->name,
                'ingredient_unit_id' => $recipe->ingredient_unit_id,
                'quantity' => $beforeQuantity,
                'unit' => $recipe->ingredient->unit->symbol,
            ]],
        ]);

        $this->actingAs($chef)->post(route('kitchen.recipes.proposals.store', $product), [
            'reason' => 'Penyesuaian takaran untuk konsistensi produksi.',
            'additional_cost' => $product->additional_cost,
            'items' => $items,
        ])->assertRedirect();

        $proposal = RecipeChangeProposal::where('product_id', $product->id)->firstOrFail();
        $this->assertSame('pending', $proposal->status);
        $this->assertSame($beforeQuantity, (float) $product->recipes()->where('ingredient_id', $recipe->ingredient_id)->value('quantity'));
        $this->assertTrue($owner->notifications()->get()->contains(fn ($notification) => ($notification->data['category'] ?? null) === 'usulan_resep'));

        $this->actingAs($owner)->get(route('owner.recipes.index', ['product_id' => $product->id]))
            ->assertOk()->assertSee('Usulan resep menunggu keputusan')->assertSee('Penyesuaian takaran');
        $this->post(route('owner.recipes.proposals.review', $proposal), [
            'decision' => 'approve',
            'review_notes' => 'Disetujui untuk produksi berikutnya.',
        ])->assertRedirect();

        $this->assertSame('approved', $proposal->fresh()->status);
        $this->assertSame($proposedQuantity, (float) $product->recipes()->where('ingredient_id', $recipe->ingredient_id)->value('quantity'));
        $v1SnapshotItem = collect(
            ProductRecipeVersion::where('product_id', $product->id)->where('version_number', 1)->firstOrFail()->snapshot['items']
        )->firstWhere('ingredient_id', $recipe->ingredient_id);
        $this->assertSame($beforeQuantity, (float) ($v1SnapshotItem['quantity'] ?? 0));
        $this->assertSame($beforeQuantity, (float) $historicalOrder->items()->firstOrFail()->recipe_snapshot[0]['quantity']);

        $pastRecap = app(IngredientCalculationService::class)->calculateForDateRange($historicalOrder->delivery_date->toDateString(), $historicalOrder->delivery_date->toDateString());
        $pastIngredient = collect($pastRecap['ingredients'])->firstWhere('ingredient_id', $recipe->ingredient_id);
        $this->assertSame($beforeQuantity, (float) $pastIngredient['required_quantity']);

        $futureOrder = $this->makeOrder('dikonfirmasi', [
            'delivery_date' => now()->addDays(4)->toDateString(),
            'confirmed_at' => now(),
        ]);
        OrderItem::create([
            'order_id' => $futureOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'unit' => $product->unit,
            'quantity' => 1,
            'unit_price' => $product->price,
            'subtotal' => $product->price,
            'recipe_snapshot' => [],
        ]);
        $futureRecap = app(IngredientCalculationService::class)->calculateForDateRange($futureOrder->delivery_date->toDateString(), $futureOrder->delivery_date->toDateString());
        $futureIngredient = collect($futureRecap['ingredients'])->firstWhere('ingredient_id', $recipe->ingredient_id);
        $this->assertSame($proposedQuantity, (float) $futureIngredient['required_quantity']);
    }

    public function test_chef_cannot_write_active_recipe_or_review_proposals_directly(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $product = Product::where('code', 'PKT-A')->firstOrFail();

        $this->actingAs($chef)->put(route('owner.recipes.update', $product), [
            'reason' => 'Bypass approval',
            'items' => [],
        ])->assertForbidden();
    }

    public function test_owner_can_deactivate_and_reactivate_recipe_as_audited_versions(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $product = Product::where('code', 'PKT-A')->firstOrFail();
        $versionCount = $product->recipeVersions()->count();

        $this->actingAs($owner)->post(route('owner.recipes.toggle', $product), [
            'reason' => 'Peninjauan mutu bahan sementara.',
        ])->assertRedirect();
        $product->refresh();
        $this->assertFalse($product->recipe_is_active);
        $this->assertSame('inactive', $product->recipeVersions()->firstOrFail()->status);
        $this->assertSame('Peninjauan mutu bahan sementara.', $product->recipeVersions()->firstOrFail()->change_reason);

        $summary = app(OrderService::class)->calculateCartSummary([['product_id' => $product->id, 'quantity' => 20]], 'Bojonegoro');
        try {
            app(OrderService::class)->validateBusinessRules($summary, now()->addDays(5)->toDateString());
            $this->fail('Pesanan baru seharusnya tidak bisa memakai resep nonaktif.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('nonaktif', $exception->errors()['items'][0]);
        }

        $this->post(route('owner.recipes.toggle', $product), ['reason' => 'Bahan sudah lolos pemeriksaan.'])->assertRedirect();
        $product->refresh();
        $this->assertTrue($product->recipe_is_active);
        $this->assertSame($versionCount + 3, $product->recipeVersions()->count());
        $this->assertSame('active', $product->recipeVersions()->firstOrFail()->status);
        $this->assertNotEmpty($product->recipes);
    }

    public function test_owner_rejection_keeps_active_recipe_unchanged(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $product = Product::where('code', 'PKT-B')->firstOrFail()->load('recipes');
        $recipe = $product->recipes->first();
        $before = (float) $recipe->quantity;
        $items = $product->recipes->map(fn ($row) => [
            'ingredient_id' => $row->ingredient_id,
            'ingredient_unit_id' => $row->ingredient_unit_id,
            'quantity' => (float) $row->quantity,
        ])->values()->all();
        $items[0]['quantity'] = $before + 0.25;

        $this->actingAs($chef)->post(route('kitchen.recipes.proposals.store', $product), [
            'reason' => 'Usulan uji penolakan.',
            'additional_cost' => $product->additional_cost,
            'items' => $items,
        ])->assertRedirect();
        $proposal = RecipeChangeProposal::where('product_id', $product->id)->firstOrFail();

        $this->actingAs($owner)->post(route('owner.recipes.proposals.review', $proposal), [
            'decision' => 'reject',
            'review_notes' => 'Takaran belum sesuai standar dapur.',
        ])->assertRedirect();

        $this->assertSame('rejected', $proposal->fresh()->status);
        $this->assertSame($before, (float) $product->recipes()->where('ingredient_id', $recipe->ingredient_id)->value('quantity'));
    }

    public function test_owner_direct_recipe_edit_creates_an_attributed_version(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();
        $product = Product::where('code', 'PKT-B')->firstOrFail()->load('recipes');
        $items = $product->recipes->map(fn ($row) => [
            'ingredient_id' => $row->ingredient_id,
            'ingredient_unit_id' => $row->ingredient_unit_id,
            'quantity' => (float) $row->quantity,
        ])->values()->all();
        $items[0]['quantity'] += 0.2;

        $this->actingAs($owner)->put(route('owner.recipes.update', $product), [
            'reason' => 'Penyesuaian langsung setelah pengecekan dapur.',
            'additional_cost' => $product->additional_cost,
            'items' => $items,
        ])->assertRedirect();

        $version = $product->recipeVersions()->firstOrFail();
        $this->assertSame(2, $version->version_number);
        $this->assertSame('active', $version->status);
        $this->assertSame('Penyesuaian langsung setelah pengecekan dapur.', $version->change_reason);
        $this->assertSame($owner->id, $version->created_by);
        $this->assertSame($owner->id, $version->approved_by);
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
            'payment_number' => 'PAY-'.Str::upper(Str::random(12)),
            'order_id' => $order->id,
            'amount' => 50000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $checks = array_merge(['decision' => 'pass'], array_fill_keys(OrderQualityCheck::CHECKS, '1'));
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
            'payment_number' => 'PAY-'.Str::upper(Str::random(12)),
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
        $product = Product::where('code', 'PKT-C')->firstOrFail();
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
        $savedCheck = OrderQualityCheck::where('order_id', $order->id)->firstOrFail();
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

        $check = OrderQualityCheck::where('order_id', $order->id)->firstOrFail();
        $this->assertSame('needs_rework', $check->result);
        $this->assertSame($qcEmployee->id, $check->checked_by);
        $this->assertSame('dalam_produksi', $order->fresh()->status);
        Storage::disk('public')->assertExists($check->photo_path);
        $this->assertTrue($chef->notifications()->exists());
    }

    public function test_chef_recipe_form_method_status_guards_qc_callout_and_ingredients_ux(): void
    {
        Storage::fake('public');
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        // 1. Chef recipe proposal form MUST use POST (no spoofed PUT method) while Owner keeps PUT
        $chefRecipeResponse = $this->actingAs($chef)->get(route('kitchen.recipes'));
        $chefRecipeResponse->assertOk()
            ->assertSee(route('kitchen.recipes.proposals.store', $paketA))
            ->assertDontSee('<input type="hidden" name="_method" value="PUT">', false);

        $this->actingAs($owner)->get(route('owner.recipes.index'))
            ->assertOk()
            ->assertSee('<input type="hidden" name="_method" value="PUT">', false);

        // 2. Chef cannot change status of orders already delivered or awaiting DP
        $deliveredOrder = $this->makeOrder('terkirim', [
            'confirmed_at' => now(),
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
        ]);
        $this->actingAs($chef)
            ->post(route('kitchen.orders.status', $deliveredOrder), ['status' => 'dalam_produksi'])
            ->assertSessionHasErrors('status');
        $this->assertSame('terkirim', $deliveredOrder->fresh()->status);

        // 3. QC rework note and pending purchase receipt banner + sidebar badge show on Kitchen Dashboard
        $deliveryDate = now()->addDays(2)->toDateString();
        $reworkOrder = $this->makeOrder('packing', [
            'delivery_date' => $deliveryDate,
            'confirmed_at' => now(),
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
            'total_boxes' => 20,
        ]);
        OrderItem::create([
            'order_id' => $reworkOrder->id,
            'product_id' => $paketA->id,
            'product_name' => $paketA->name,
            'unit' => 'box',
            'counts_toward_box_capacity' => true,
            'quantity' => 20,
            'unit_price' => $paketA->price,
            'subtotal' => 20 * (float) $paketA->price,
            'recipe_snapshot' => [],
        ]);

        $this->actingAs($qcEmployee)->post(route('employee.quality-control.store', $reworkOrder), [
            'decision' => 'rework',
            'notes' => 'Sambal kurang 2 cup pada dus terakhir.',
            'quantity_matches' => '1',
            'package_matches' => '1',
            'food_complete' => '0',
            'packaging_clean' => '1',
            'no_damaged_or_missing_food' => '0',
        ])->assertRedirect();

        $pendingPurchase = Purchase::create([
            'purchase_number' => 'PUR-CHEF-001',
            'purchase_date' => now()->toDateString(),
            'purchased_by' => $buyer->id,
            'total_amount' => 45000,
            'payment_method' => 'tunai',
            'receipt_photo_path' => 'receipts/nota-dapur.png',
            'status' => 'awaiting_receipt',
        ]);

        $this->actingAs($chef)
            ->get(route('kitchen.dashboard', ['date' => $deliveryDate]))
            ->assertOk()
            ->assertSee('belanja menunggu penerimaan')
            ->assertSee('pembelian bahan menunggu konfirmasi penerimaan')
            ->assertSee('Perlu Perbaikan QC')
            ->assertSee('Sambal kurang 2 cup pada dus terakhir.');

        // 4. Ingredients page shows receipt preview, daily checklist toggle for sufficient stock, and range guidance for shortages
        $beras = Ingredient::where('sku', 'BHN-001')->firstOrFail();
        $beras->update(['current_stock' => 0]);

        $this->actingAs($chef)
            ->get(route('kitchen.ingredients', ['period' => 7]))
            ->assertOk()
            ->assertSee($pendingPurchase->purchase_number)
            ->assertSee('Lihat Foto Nota')
            ->assertSee('Pilih tanggal spesifik di');

        $this->actingAs($chef)
            ->get(route('kitchen.ingredients', ['date' => $deliveryDate]))
            ->assertOk()
            ->assertSee('Tandai Siap')
            ->assertSee('Tugaskan Belanja');

        // 5. Chef read-only warehouse stock page shows all ingredients, filters low/empty stock, and blocks non-kitchen roles
        $this->actingAs($chef)
            ->get(route('kitchen.stock'))
            ->assertOk()
            ->assertSee('Stok Gudang Dapur')
            ->assertSee('Mode Lihat Saja')
            ->assertSee($beras->name)
            ->assertSee('Habis');

        $this->actingAs($chef)
            ->get(route('kitchen.stock', ['status' => 'menipis', 'q' => $beras->sku]))
            ->assertOk()
            ->assertSee($beras->name);

        $this->actingAs($buyer)
            ->get(route('kitchen.stock'))
            ->assertForbidden();
    }

    public function test_employee_portal_polish_across_all_four_specializations(): void
    {
        Storage::fake('public');

        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();
        $courier = User::where('employee_type', 'pengiriman')->firstOrFail();

        // 1. Admin Pesanan: case-insensitive search, detail page payment verification, and hiding reject after confirm
        $unconfirmedOrder = $this->makeOrder('menunggu_dp', [
            'customer_name' => 'Siti Rahmawati',
            'confirmed_at' => null,
        ]);
        $pendingPay = Payment::create([
            'payment_number' => 'PAY-ADM-01',
            'order_id' => $unconfirmedOrder->id,
            'amount' => 50000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'pending',
            'proof_path' => 'payments/dp-siti.png',
        ]);

        $this->actingAs($admin)
            ->get(route('employee.admin.orders.index', ['q' => 'siti', 'status' => 'menunggu_konfirmasi']))
            ->assertOk()
            ->assertSee('Siti Rahmawati')
            ->assertSee('perlu ditindaklanjuti');

        $this->actingAs($admin)
            ->get(route('employee.admin.orders.show', $unconfirmedOrder))
            ->assertOk()
            ->assertSee('Verifikasi Pembayaran')
            ->assertSee('Tolak Bukti')
            ->assertSee('Tolak Pesanan')
            ->assertSee('WA Pelanggan');

        $this->actingAs($admin)
            ->post(route('employee.admin.orders.confirm', $unconfirmedOrder))
            ->assertRedirect();

        $this->actingAs($admin)
            ->get(route('employee.admin.orders.show', $unconfirmedOrder->fresh()))
            ->assertOk()
            ->assertDontSee('Konfirmasi Tolak Pesanan');

        $this->actingAs($admin)
            ->post(route('employee.admin.payments.verify', $pendingPay), ['action' => 'approve'])
            ->assertRedirect();
        $this->assertSame('verified', $pendingPay->fresh()->verification_status);

        // 2. Packing & QC: no mojibake, sidebar badge, full-width dashboard & direct QC link
        $packingOrder = $this->makeOrder('packing', [
            'confirmed_at' => now(),
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
        ]);
        EmployeeTask::create([
            'title' => 'Packing ' . $packingOrder->order_number,
            'task_type' => 'packing_pesanan',
            'assigned_to' => $qcEmployee->id,
            'order_id' => $packingOrder->id,
            'task_date' => now()->toDateString(),
            'status' => 'pending',
            'priority' => 'tinggi',
        ]);

        $qcResponse = $this->actingAs($qcEmployee)->get(route('employee.quality-control.index'));
        $qcResponse->assertOk()
            ->assertSee('pesanan menunggu QC')
            ->assertDontSee('Â·')
            ->assertDontSee('âŒ„')
            ->assertDontSee('âœ“');

        $this->actingAs($qcEmployee)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('lg:col-span-12')
            ->assertSee('Buka Packing')
            ->assertDontSee('Belanja Bahan');

        // 3. Pengadaan: empty state when no checklists, then multi-item purchase when 2 checklists assigned
        $this->actingAs($buyer)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada bahan yang ditugaskan');

        $beras = Ingredient::where('sku', 'BHN-001')->firstOrFail();
        $telur = Ingredient::where('sku', 'BHN-005')->firstOrFail();
        $chk1 = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(2)->toDateString(),
            'ingredient_id' => $beras->id,
            'required_quantity' => 5,
            'available_stock' => 0,
            'shortage_quantity' => 5,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);
        $chk2 = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(2)->toDateString(),
            'ingredient_id' => $telur->id,
            'required_quantity' => 20,
            'available_stock' => 0,
            'shortage_quantity' => 20,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);

        $this->actingAs($buyer)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('bahan ditugaskan belanja')
            ->assertSee('Tambah Baris')
            ->assertSee('Daftar target belanja aktif');

        $this->actingAs($buyer)
            ->post(route('employee.purchases.store'), [
                'purchase_date' => now()->toDateString(),
                'payment_method' => 'tunai',
                'receipt_photo' => UploadedFile::fake()->image('nota-multi.png'),
                'items' => [
                    ['ingredient_id' => $beras->id, 'quantity' => 5, 'unit_price' => 14000],
                    ['ingredient_id' => $telur->id, 'quantity' => 20, 'unit_price' => 2000],
                ],
            ])
            ->assertRedirect();

        $this->assertSame('menunggu_penerimaan', $chk1->fresh()->shopping_status);
        $this->assertSame('menunggu_penerimaan', $chk2->fresh()->shopping_status);

        // 4. Pengiriman: customer location notes visible & active delivery sidebar badge
        $deliveryOrder = $this->makeOrder('siap_dikirim', [
            'confirmed_at' => now(),
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
            'notes' => 'Masuk gang masjid belok kiri pagar hijau',
        ]);
        EmployeeTask::create([
            'title' => 'Pengiriman ' . $deliveryOrder->order_number,
            'task_type' => 'pengiriman',
            'assigned_to' => $courier->id,
            'order_id' => $deliveryOrder->id,
            'task_date' => now()->toDateString(),
            'status' => 'pending',
            'priority' => 'tinggi',
        ]);

        $this->actingAs($courier)
            ->get(route('employee.deliveries.index'))
            ->assertOk()
            ->assertSee('pengiriman aktif')
            ->assertSee('Catatan lokasi:')
            ->assertSee('Masuk gang masjid belok kiri pagar hijau');
    }

    public function test_admin_pesanan_direct_payment_filters_refund_info_capacity_and_manual_order(): void
    {
        Storage::fake('public');

        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $paketA = Product::where('code', 'PKT-A')->firstOrFail();

        // 1. Delivered unpaid filter + direct COD cash settlement transitions order from terkirim -> selesai
        $codDate = now()->addDays(5)->toDateString();
        $codOrder = $this->makeOrder('terkirim', [
            'customer_name' => 'Kantor Kecamatan Kapas',
            'delivery_date' => $codDate,
            'confirmed_at' => now(),
            'total_amount' => 100000,
            'dp_amount' => 50000,
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
            'payment_status' => 'dp_terverifikasi',
        ]);
        Payment::create([
            'payment_number' => 'PAY-DP-COD-01',
            'order_id' => $codOrder->id,
            'amount' => 50000,
            'transaction_type' => 'dp',
            'payment_method' => 'transfer_bank',
            'verification_status' => 'verified',
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->get(route('employee.admin.orders.index', [
                'status' => 'terkirim_belum_lunas',
                'payment_status' => 'dp_terverifikasi',
                'delivery_date' => $codDate,
            ]))
            ->assertOk()
            ->assertSee('Kantor Kecamatan Kapas')
            ->assertSee('Terkirim Belum Lunas');

        $this->actingAs($buyer)
            ->post(route('employee.admin.orders.payments.store', $codOrder), [
                'transaction_type' => 'pelunasan',
                'payment_method' => 'tunai',
                'amount' => 50000,
            ])
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('employee.admin.orders.payments.store', $codOrder), [
                'transaction_type' => 'pelunasan',
                'payment_method' => 'tunai',
                'amount' => 50000,
                'proof_file' => UploadedFile::fake()->image('kwitansi-cod.png'),
                'notes' => 'Dibayar tunai ke kurir saat serah terima',
            ])
            ->assertRedirect();

        $codOrder->refresh();
        $this->assertEquals(0.0, (float) $codOrder->remaining_amount);
        $this->assertSame('lunas', $codOrder->payment_status);
        $this->assertSame('selesai', $codOrder->status);

        // 2. Cancelled order shows read-only refund info & proof link on Admin Pesanan detail page
        $cancelledOrder = $this->makeOrder('dibatalkan', [
            'cancellation_reason' => 'Acara diundur oleh instansi',
            'paid_amount' => 50000,
            'refunded_amount' => 25000,
            'payment_status' => 'refund_sebagian',
        ]);
        Refund::create([
            'refund_number' => 'REF-ADM-001',
            'order_id' => $cancelledOrder->id,
            'cancelled_at' => now(),
            'reason' => 'Acara diundur oleh instansi',
            'days_before_delivery' => 4,
            'dp_paid_amount' => 50000,
            'refund_percentage' => 50,
            'refund_amount' => 25000,
            'status' => 'completed',
            'proof_path' => 'refunds/bukti-refund-adm.png',
            'notes' => 'Rekening tujuan refund: BCA 99887766 a.n. Budi.',
        ]);

        $this->actingAs($admin)
            ->get(route('employee.admin.orders.show', $cancelledOrder))
            ->assertOk()
            ->assertSee('Info Pembatalan')
            ->assertSee('REF-ADM-001')
            ->assertSee('BCA 99887766 a.n. Budi')
            ->assertSee('Lihat Bukti Transfer Refund');

        // 3. Read-only capacity checker shows H-7 rule for 120 boxes and blocks non-admin
        $this->actingAs($admin)
            ->get(route('employee.admin.capacity.index', ['boxes' => 120]))
            ->assertOk()
            ->assertSee('Kalender Kapasitas (Read-Only)')
            ->assertSee('minimal H-7');

        $this->actingAs($buyer)
            ->get(route('employee.admin.capacity.index'))
            ->assertForbidden();

        // 4. Manual order entry enforces min 20 boxes and succeeds with auto-confirm + initial DP
        $manualDate = now()->addDays(5)->toDateString();
        $this->actingAs($admin)
            ->get(route('employee.admin.orders.create', ['delivery_date' => $manualDate]))
            ->assertOk()
            ->assertSee('Input Pesanan Manual');

        $this->actingAs($admin)
            ->post(route('employee.admin.orders.store'), [
                'customer_name' => 'Pesanan WA Kurang Min',
                'customer_whatsapp' => '081277778888',
                'district' => 'Bojonegoro',
                'delivery_address' => 'Jl. Veteran No. 10, Bojonegoro',
                'delivery_date' => $manualDate,
                'delivery_time' => '10:00',
                'items' => [
                    $paketA->id => ['product_id' => $paketA->id, 'quantity' => 19],
                ],
            ])
            ->assertSessionHasErrors();

        $this->actingAs($admin)
            ->post(route('employee.admin.orders.store'), [
                'customer_name' => 'Bu Ratna WA Order',
                'customer_whatsapp' => '081277779999',
                'district' => 'Bojonegoro',
                'delivery_address' => 'Jl. Diponegoro No. 25, Bojonegoro',
                'delivery_date' => $manualDate,
                'delivery_time' => '10:00',
                'notes' => 'Pesan lewat WA pagi',
                'auto_confirm' => '1',
                'initial_payment_type' => 'dp',
                'initial_payment_method' => 'transfer_bank',
                'initial_payment_amount' => 450000,
                'initial_proof_file' => UploadedFile::fake()->image('wa-dp.png'),
                'items' => [
                    $paketA->id => ['product_id' => $paketA->id, 'quantity' => 50],
                ],
            ])
            ->assertRedirect();

        $manualOrder = Order::where('customer_name', 'Bu Ratna WA Order')->firstOrFail();
        $this->assertSame(50, (int) $manualOrder->total_boxes);
        $this->assertEquals(0.0, (float) $manualOrder->shipping_fee);
        $this->assertEquals(900000.0, (float) $manualOrder->total_amount);
        $this->assertEquals(450000.0, (float) $manualOrder->paid_amount);
        $this->assertNotNull($manualOrder->confirmed_at);
        $this->assertSame('dp_diverifikasi', $manualOrder->status);
    }

    public function test_procurement_history_two_way_notifications_duplicate_ingredient_shift_and_supplier_contacts(): void
    {
        Storage::fake('public');

        $buyer = User::where('employee_type', 'pengadaan')->firstOrFail();
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $beras = Ingredient::where('sku', 'BHN-001')->firstOrFail();

        $chkDay1 = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(2)->toDateString(),
            'ingredient_id' => $beras->id,
            'required_quantity' => 4,
            'available_stock' => 0,
            'shortage_quantity' => 4,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);
        $chkDay2 = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(3)->toDateString(),
            'ingredient_id' => $beras->id,
            'required_quantity' => 6,
            'available_stock' => 0,
            'shortage_quantity' => 6,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);

        $this->actingAs($buyer)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Muat Semua Target (2)')
            ->assertSee('Catatan Belanja (Opsional)')
            ->assertSee('Riwayat Nota Belanja Saya')
            ->assertSee('Chat WA Supplier');

        $this->actingAs($buyer)
            ->post(route('employee.purchases.store'), [
                'purchase_date' => now()->toDateString(),
                'payment_method' => 'tunai',
                'notes' => 'Beli beras dua jadwal sekaligus di Pasar Kota',
                'receipt_photo' => UploadedFile::fake()->image('nota-dua-hari.png'),
                'items' => [
                    ['ingredient_id' => $beras->id, 'quantity' => 4, 'unit_price' => 14000],
                    ['ingredient_id' => $beras->id, 'quantity' => 6, 'unit_price' => 14000],
                ],
            ])
            ->assertRedirect();

        $this->assertSame('menunggu_penerimaan', $chkDay1->fresh()->shopping_status);
        $this->assertSame('menunggu_penerimaan', $chkDay2->fresh()->shopping_status);

        $purchase = Purchase::latest('id')->firstOrFail();
        $this->assertEquals(140000.0, (float) $purchase->total_amount);
        $this->assertTrue(
            $chef->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'penerimaan_bahan'),
            'Chef should be notified when procurement uploads a purchase receipt.'
        );

        $this->actingAs($buyer)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee($purchase->purchase_number)
            ->assertSee('Menunggu Diterima Dapur')
            ->assertSee('Lihat Foto Nota')
            ->assertSee('Beli beras dua jadwal sekaligus di Pasar Kota')
            ->assertSee('Rp140.000');

        $this->actingAs($chef)
            ->post(route('kitchen.purchases.receive', $purchase))
            ->assertRedirect();

        $this->assertSame('sudah_dibeli', $chkDay1->fresh()->shopping_status);
        $this->assertSame('sudah_dibeli', $chkDay2->fresh()->shopping_status);
        $this->assertTrue(
            $buyer->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'penerimaan_dikonfirmasi'),
            'Procurement employee should be notified when Chef confirms receipt.'
        );

        $this->actingAs($buyer)
            ->get(route('employee.dashboard'))
            ->assertOk()
            ->assertSee('Sudah Diterima Dapur');

        // Verify sidebar active highlight exclusivity for procurement (only 1 menu active at a time)
        $defaultHtml = $this->actingAs($buyer)->get(route('employee.dashboard'))->assertOk()->getContent();
        $this->assertSame(1, substr_count($defaultHtml, 'aria-current="page"'));

        $shoppingHtml = $this->actingAs($buyer)
            ->get(route('employee.dashboard', ['type' => 'belanja_bahan']))
            ->assertOk()
            ->getContent();
        $this->assertSame(1, substr_count($shoppingHtml, 'aria-current="page"'));

        $otherTaskHtml = $this->actingAs($buyer)
            ->get(route('employee.dashboard', ['type' => 'umum']))
            ->assertOk()
            ->assertSee('Tugas Lain')
            ->assertSee('Tugas Umum')
            ->assertSee('Dokumentasi')
            ->getContent();
        $this->assertSame(1, substr_count($otherTaskHtml, 'aria-current="page"'));

        // Verify belanja_bahan task cannot be manually completed without receipt upload
        $shopTask = EmployeeTask::create([
            'title' => 'Pengadaan: Beras',
            'task_type' => 'belanja_bahan',
            'assigned_to' => $buyer->id,
            'task_date' => now()->addDays(2)->toDateString(),
            'status' => 'pending',
            'priority' => 'tinggi',
        ]);
        $this->actingAs($buyer)
            ->post(route('employee.tasks.status', $shopTask), ['status' => 'selesai'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $shopTask->fresh()->status);

        // Verify receipt upload accepts files up to 5 MB (e.g. 3 MB camera photo)
        $chkLarge = DailyIngredientChecklist::create([
            'production_date' => now()->addDays(4)->toDateString(),
            'ingredient_id' => $beras->id,
            'required_quantity' => 2,
            'available_stock' => 0,
            'shortage_quantity' => 2,
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_at' => now(),
            'shopping_status' => 'ditugaskan_belanja',
        ]);
        $this->actingAs($buyer)
            ->post(route('employee.purchases.store'), [
                'purchase_date' => now()->toDateString(),
                'payment_method' => 'tunai',
                'receipt_photo' => UploadedFile::fake()->create('nota-hp-3mb.jpg', 3072, 'image/jpeg'),
                'items' => [
                    ['ingredient_id' => $beras->id, 'quantity' => 2, 'unit_price' => 14000],
                ],
            ])
            ->assertRedirect();
        $this->assertSame('menunggu_penerimaan', $chkLarge->fresh()->shopping_status);
    }

    public function test_delivery_notifications_handover_note_display_status_filters_and_sidebar_active(): void
    {
        Storage::fake('public');

        $courier = User::where('employee_type', 'pengiriman')->firstOrFail();
        $admin = User::where('employee_type', 'admin_pesanan')->firstOrFail();
        $owner = User::where('role', 'owner')->firstOrFail();

        $order = $this->makeOrder('siap_dikirim', [
            'confirmed_at' => now(),
            'total_amount' => 100000,
            'dp_amount' => 50000,
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
            'payment_status' => 'dp_terverifikasi',
        ]);
        $task = EmployeeTask::create([
            'title' => 'Pengiriman ' . $order->order_number,
            'task_type' => 'pengiriman',
            'assigned_to' => $courier->id,
            'order_id' => $order->id,
            'task_date' => now()->toDateString(),
            'status' => 'pending',
            'priority' => 'tinggi',
        ]);

        // 1. Start delivery -> report problem -> notifies Owner & Admin Pesanan, shows red "Catatan kendala"
        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), ['status' => 'dalam_perjalanan'])
            ->assertRedirect();

        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), [
                'status' => 'bermasalah',
                'employee_notes' => 'Jalan ditutup acara kampung, cari jalur alternatif.',
            ])
            ->assertRedirect();

        $this->assertTrue($admin->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'pengiriman_bermasalah'));
        $this->assertTrue($owner->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'pengiriman_bermasalah'));

        $this->actingAs($courier)
            ->get(route('employee.deliveries.index'))
            ->assertOk()
            ->assertSee('Catatan kendala:')
            ->assertSee('Telepon')
            ->assertSee('Hari Ini');

        // 2. Resume & mark delivered with remaining balance -> notifies Owner & Admin Pesanan, shows green "Catatan serah terima"
        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), ['status' => 'dalam_perjalanan'])
            ->assertRedirect();

        $this->actingAs($courier)
            ->post(route('employee.tasks.status', $task), [
                'status' => 'terkirim',
                'proof_file' => UploadedFile::fake()->image('serah-terima-rt.png'),
                'employee_notes' => 'Diterima oleh Pak RT di pos satpam.',
            ])
            ->assertRedirect();

        $this->assertTrue($admin->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'terkirim_belum_lunas'));
        $this->assertTrue($owner->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'terkirim_belum_lunas'));

        $this->actingAs($courier)
            ->get(route('employee.deliveries.index', ['status' => 'terkirim']))
            ->assertOk()
            ->assertSee('Catatan serah terima:')
            ->assertSee('Diterima oleh Pak RT di pos satpam.')
            ->assertDontSee('Catatan kendala:')
            ->assertSee('Sisa Bayar:');

        // 3. Active "dalam_perjalanan" delivery always sorts above older "terkirim" deliveries
        $olderDeliveredOrder = $this->makeOrder('terkirim', ['confirmed_at' => now(), 'paid_amount' => 100000, 'remaining_amount' => 0]);
        EmployeeTask::create([
            'title' => 'Pengiriman ' . $olderDeliveredOrder->order_number,
            'task_type' => 'pengiriman',
            'assigned_to' => $courier->id,
            'order_id' => $olderDeliveredOrder->id,
            'task_date' => now()->subDays(3)->toDateString(),
            'status' => 'terkirim',
            'priority' => 'normal',
        ]);
        $activeOrder = $this->makeOrder('dalam_pengiriman', ['confirmed_at' => now(), 'paid_amount' => 50000, 'remaining_amount' => 50000]);
        EmployeeTask::create([
            'title' => 'Pengiriman ' . $activeOrder->order_number,
            'task_type' => 'pengiriman',
            'assigned_to' => $courier->id,
            'order_id' => $activeOrder->id,
            'task_date' => now()->addDay()->toDateString(),
            'status' => 'dalam_perjalanan',
            'priority' => 'tinggi',
        ]);

        $this->actingAs($courier)
            ->get(route('employee.deliveries.index'))
            ->assertOk()
            ->assertSeeInOrder([$activeOrder->order_number, $olderDeliveredOrder->order_number]);

        // 4. Courier sidebar "Tugas Lain" stays highlighted when viewing today filter on dashboard
        $dashboardHtml = $this->actingAs($courier)
            ->get(route('employee.dashboard', ['date' => now('Asia/Jakarta')->toDateString()]))
            ->assertOk()
            ->getContent();
        $this->assertSame(1, substr_count($dashboardHtml, 'aria-current="page"'));
    }

    public function test_qc_auto_closes_packing_task_notifies_on_packing_filters_notes_and_sidebar_active(): void
    {
        $chef = User::where('role', 'juru_masak')->firstOrFail();
        $qcEmployee = User::where('employee_type', 'packing_qc')->firstOrFail();

        $deliveryDate = now()->addDays(2)->toDateString();
        $order = $this->makeOrder('dalam_produksi', [
            'delivery_date' => $deliveryDate,
            'confirmed_at' => now(),
            'total_amount' => 100000,
            'dp_amount' => 50000,
            'paid_amount' => 50000,
            'remaining_amount' => 50000,
            'notes' => 'Tanpa sambal 5 box, sertakan sendok plastik',
        ]);
        $packingTask = EmployeeTask::create([
            'title' => 'Packing ' . $order->order_number,
            'task_type' => 'packing_pesanan',
            'assigned_to' => $qcEmployee->id,
            'order_id' => $order->id,
            'task_date' => $deliveryDate,
            'status' => 'pending',
            'priority' => 'tinggi',
        ]);

        // 1. Chef moves order to packing -> notifies packing_qc staff
        $this->actingAs($chef)
            ->post(route('kitchen.orders.status', $order), ['status' => 'packing'])
            ->assertRedirect();

        $this->assertTrue(
            $qcEmployee->notifications()->get()->contains(fn ($n) => ($n->data['category'] ?? null) === 'siap_qc'),
            'Packing & QC employee should be notified when order enters packing stage.'
        );

        // 2. QC queue shows customer notes, status/date filter works
        $this->actingAs($qcEmployee)
            ->get(route('employee.quality-control.index', ['status' => 'waiting', 'date' => $deliveryDate]))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Catatan khusus pelanggan:')
            ->assertSee('Tanpa sambal 5 box, sertakan sendok plastik');

        // 3. Cannot pass QC while order is still in kitchen rework (dalam_produksi); succeeds once Chef returns it to packing
        $this->actingAs($qcEmployee)
            ->post(route('employee.quality-control.store', $order), [
                'decision' => 'rework',
                'notes' => 'Sendok plastik belum dimasukkan.',
            ])
            ->assertRedirect();
        $this->assertSame('dalam_produksi', $order->fresh()->status);

        $checks = array_merge(['decision' => 'pass'], array_fill_keys(OrderQualityCheck::CHECKS, '1'));
        $this->actingAs($qcEmployee)
            ->post(route('employee.quality-control.store', $order), $checks)
            ->assertSessionHasErrors('decision');
        $this->assertSame('dalam_produksi', $order->fresh()->status);

        $this->actingAs($chef)
            ->post(route('kitchen.orders.status', $order), ['status' => 'packing'])
            ->assertRedirect();

        $this->actingAs($qcEmployee)
            ->post(route('employee.quality-control.store', $order), $checks)
            ->assertRedirect();

        $packingTask->refresh();
        $this->assertSame('siap_dikirim', $packingTask->status);
        $this->assertNotNull($packingTask->completed_at);

        // 4. Passed filter shows the passed order
        $this->actingAs($qcEmployee)
            ->get(route('employee.quality-control.index', ['status' => 'passed']))
            ->assertOk()
            ->assertSee($order->order_number);

        // 5. Packing & QC sidebar highlight exclusivity on Tugas Lain vs Tugas Packing
        $otherHtml = $this->actingAs($qcEmployee)
            ->get(route('employee.dashboard', ['date' => now('Asia/Jakarta')->toDateString()]))
            ->assertOk()
            ->getContent();
        $this->assertSame(1, substr_count($otherHtml, 'aria-current="page"'));

        $packingHtml = $this->actingAs($qcEmployee)
            ->get(route('employee.dashboard', ['type' => 'packing_pesanan']))
            ->assertOk()
            ->getContent();
        $this->assertSame(1, substr_count($packingHtml, 'aria-current="page"'));
    }

    private function makeOrder(string $status, array $overrides = []): Order
    {
        return Order::create(array_merge([
            'order_number' => 'TEST-'.Str::upper(Str::random(12)),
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
