<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\DailyIngredientChecklist;
use App\Models\EmployeeTask;
use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\IngredientUnit;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductionTask;
use App\Models\Purchase;
use App\Models\RecipeChangeProposal;
use App\Models\UnitConversion;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use App\Services\HppCalculationService;
use App\Services\IngredientCalculationService;
use App\Services\InventoryService;
use App\Services\OrderService;
use App\Services\ProductionService;
use App\Services\RecipeManagementService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KitchenController extends Controller
{
    public function __construct(
        protected ProductionService $productionService,
        protected IngredientCalculationService $ingredientService,
        protected OrderService $orderService,
        protected InventoryService $inventoryService,
        protected HppCalculationService $hppService,
        protected RecipeManagementService $recipeManagement
    ) {}

    public function dashboard(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $rangeEndDate = $today->copy()->addDays(6)->toDateString();
        $dateParam = $request->query('date');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isRangeMode) {
            $selectedDate = $todayDate;
            $schedule = $this->productionService->getOrCreateSchedule($todayDate);
            $recap = $this->ingredientService->calculateForDateRange($todayDate, $rangeEndDate, true);
            $periodTitle = '7 Hari Kedepan';
            $periodLabel = $today->translatedFormat('d M').' - '.Carbon::parse($rangeEndDate, 'Asia/Jakarta')->translatedFormat('d M Y');
        } else {
            try {
                $parsed = Carbon::parse($dateParam, 'Asia/Jakarta')->startOfDay();
            } catch (\Throwable) {
                $parsed = $today->copy();
            }
            $selectedDate = $parsed->toDateString();
            $schedule = $this->productionService->getOrCreateSchedule($selectedDate);
            $recap = $this->ingredientService->calculateForDate($selectedDate, true);
            $periodTitle = $selectedDate === $todayDate ? 'Hari Ini' : $parsed->translatedFormat('d M Y');
            $periodLabel = $parsed->translatedFormat('d M Y');
        }

        // Ringkasan 7 hari kedepan untuk strip klik cepat tanggal
        $rangeRecapForStrip = $isRangeMode
            ? $recap
            : $this->ingredientService->calculateForDateRange($todayDate, $rangeEndDate, true);

        $ordersCollection = $recap['orders'] ?? collect();
        if ($ordersCollection instanceof \Illuminate\Database\Eloquent\Collection) {
            $ordersCollection->loadMissing(['statusHistories', 'qualityCheck']);
        }

        $qcReworkNotesByOrder = [];
        foreach ($ordersCollection as $ord) {
            if ($ord->status !== 'dalam_produksi') {
                continue;
            }
            $latestHistory = $ord->statusHistories->sortByDesc('id')->first();
            if ($latestHistory && str_contains(strtolower((string) $latestHistory->label), 'qc perlu perbaikan')) {
                $qcReworkNotesByOrder[$ord->id] = [
                    'notes' => $latestHistory->notes,
                    'created_at' => $latestHistory->created_at?->timezone('Asia/Jakarta')->translatedFormat('d M Y, H:i'),
                ];
            }
        }

        return view('kitchen.dashboard', [
            'date' => $isRangeMode ? '7days' : $selectedDate,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'isRangeMode' => $isRangeMode,
            'periodTitle' => $periodTitle,
            'periodLabel' => $periodLabel,
            'dailyBreakdown' => $rangeRecapForStrip['daily_breakdown'] ?? [],
            'schedule' => $schedule,
            'recap' => $recap,
            'pendingReceiptCount' => Purchase::where('status', 'awaiting_receipt')->count(),
            'qcReworkNotesByOrder' => $qcReworkNotesByOrder,
            'activeMenu' => 'dashboard',
        ]);
    }

    public function ingredients(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $preset = (int) $request->query('period', 7);
        $validPreset = in_array($preset, [7, 14, 30], true) ? $preset : 7;
        $legacyDate = $request->query('date');
        $startInput = $request->query('start_date');
        $endInput = $request->query('end_date');

        if ($legacyDate && $legacyDate !== '7days' && ! $startInput && ! $endInput) {
            $request->merge(['start_date' => $legacyDate, 'end_date' => $legacyDate]);
            $validated = $request->validate(['start_date' => ['required', 'date'], 'end_date' => ['required', 'date']]);
            $startDate = Carbon::parse($validated['start_date'], 'Asia/Jakarta')->toDateString();
            $endDate = $startDate;
        } elseif ($startInput || $endInput) {
            $validated = $request->validate([
                'start_date' => ['required', 'date'],
                'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            ]);
            $startDate = Carbon::parse($validated['start_date'], 'Asia/Jakarta')->toDateString();
            $endDate = Carbon::parse($validated['end_date'], 'Asia/Jakarta')->toDateString();
        } else {
            $startDate = $todayDate;
            $endDate = $today->copy()->addDays($validPreset - 1)->toDateString();
        }

        $isRangeMode = $startDate !== $endDate;
        $selectedDate = $startDate;
        $schedule = $this->productionService->getOrCreateSchedule($selectedDate);
        $recap = $isRangeMode
            ? $this->ingredientService->calculateForDateRange($startDate, $endDate, true)
            : $this->ingredientService->calculateForDate($startDate, true);
        $periodLabel = Carbon::parse($startDate, 'Asia/Jakarta')->translatedFormat('d F Y');
        if ($isRangeMode) {
            $periodLabel .= ' – '.Carbon::parse($endDate, 'Asia/Jakarta')->translatedFormat('d F Y');
        }

        if ($request->query('export') === 'pdf') {
            $fileSuffix = $isRangeMode ? "{$startDate}-sd-{$endDate}" : $selectedDate;
            $pdf = Pdf::loadView('pdf.ingredient-recap', ['recap' => $recap, 'schedule' => $schedule]);

            return $pdf->download("Rekap-Bahan-Dapur-{$fileSuffix}.pdf");
        }

        return view('kitchen.ingredients', [
            'date' => $isRangeMode ? '7days' : $selectedDate,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedPeriod' => $validPreset,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'isRangeMode' => $isRangeMode,
            'periodLabel' => $periodLabel,
            'schedule' => $schedule,
            'recap' => $recap,
            'procurementStaff' => User::where('role', 'karyawan')->where('employee_type', 'pengadaan')->where('is_active', true)->orderBy('name')->get(),
            'pendingPurchases' => Purchase::with(['items.ingredient.unit', 'items.unit', 'buyer'])->where('status', 'awaiting_receipt')->latest('purchase_date')->get(),
            'activeMenu' => 'ingredients',
        ]);
    }

    public function stock(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = (string) $request->query('status', 'semua');
        if (! in_array($status, ['semua', 'menipis', 'aman'], true)) {
            $status = 'semua';
        }
        $categoryId = $request->integer('category_id') ?: null;

        $baseActive = Ingredient::where('is_active', true);
        $counts = [
            'total' => (clone $baseActive)->count(),
            'empty' => (clone $baseActive)->where('current_stock', '<=', 0)->count(),
            'low' => (clone $baseActive)->where('current_stock', '>', 0)->whereColumn('current_stock', '<=', 'minimum_stock')->count(),
            'safe' => (clone $baseActive)->whereColumn('current_stock', '>', 'minimum_stock')->count(),
        ];

        $query = Ingredient::with(['category', 'unit'])->where('is_active', true);

        if ($search !== '') {
            $needle = '%' . mb_strtolower($search) . '%';
            $query->where(function ($q) use ($needle) {
                $q->whereRaw('LOWER(name) LIKE ?', [$needle])
                    ->orWhereRaw('LOWER(sku) LIKE ?', [$needle]);
            });
        }

        if ($categoryId) {
            $query->where('ingredient_category_id', $categoryId);
        }

        if ($status === 'menipis') {
            $query->whereColumn('current_stock', '<=', 'minimum_stock');
        } elseif ($status === 'aman') {
            $query->whereColumn('current_stock', '>', 'minimum_stock');
        }

        $ingredients = $query
            ->orderByRaw('CASE WHEN current_stock <= 0 THEN 0 WHEN current_stock <= minimum_stock THEN 1 ELSE 2 END')
            ->orderBy('name')
            ->get();

        return view('kitchen.stock', [
            'ingredients' => $ingredients,
            'categories' => IngredientCategory::orderBy('name')->get(),
            'search' => $search,
            'status' => $status,
            'categoryId' => $categoryId,
            'counts' => $counts,
            'activeMenu' => 'stock',
        ]);
    }

    public function toggleStage(Request $request, ProductionTask $task)
    {
        $completed = ! $task->is_completed;
        $updatedTask = $this->productionService->toggleStage($task, $completed, $request->input('notes'));
        $message = "Checklist '{$updatedTask->stage_name}' diperbarui.";

        if ($request->expectsJson()) {
            $scheduleStatus = $updatedTask->schedule?->status ?? 'scheduled';

            return response()->json([
                'ok' => true,
                'task_id' => $updatedTask->id,
                'is_completed' => (bool) $updatedTask->is_completed,
                'completed_at' => $updatedTask->completed_at?->timezone('Asia/Jakarta')->format('H:i'),
                'schedule_status' => $scheduleStatus,
                'schedule_status_label' => strtoupper(str_replace('_', ' ', $scheduleStatus)),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function toggleIngredient(Request $request, DailyIngredientChecklist $checklist)
    {
        $checklist->update([
            'is_checked' => ! $checklist->is_checked,
        ]);
        $message = 'Checklist persiapan bahan diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'checklist_id' => $checklist->id,
                'is_checked' => (bool) $checklist->is_checked,
                'shortage_quantity' => (float) $checklist->shortage_quantity,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function updateKitchenNotes(Request $request)
    {
        $validated = $request->validate([
            'production_date' => ['required', 'date'],
            'kitchen_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $schedule = $this->productionService->getOrCreateSchedule($validated['production_date']);
        $schedule->update(['kitchen_notes' => $validated['kitchen_notes']]);

        return back()->with('success', 'Catatan produksi dapur berhasil disimpan.');
    }

    public function approveIngredientRequest(Request $request, DailyIngredientChecklist $checklist)
    {
        $data = $request->validate([
            'assigned_buyer_id' => ['required', 'exists:users,id'],
            'approval_notes' => ['nullable', 'string', 'max:500'],
        ]);
        $buyer = User::whereKey($data['assigned_buyer_id'])->where('role', 'karyawan')->where('employee_type', 'pengadaan')->where('is_active', true)->firstOrFail();
        if ((float) $checklist->shortage_quantity <= 0) {
            abort(422, 'Tidak ada kekurangan stok yang perlu diajukan.');
        }
        $checklist->update([
            'assigned_buyer_id' => $buyer->id,
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $data['approval_notes'] ?? null,
            'shopping_status' => 'ditugaskan_belanja',
        ]);
        EmployeeTask::updateOrCreate(
            ['assigned_to' => $buyer->id, 'order_id' => null, 'task_type' => 'belanja_bahan', 'task_date' => $checklist->production_date->toDateString(), 'title' => 'Pengadaan: '.$checklist->ingredient?->name],
            ['assigned_by' => auth()->id(), 'deadline_at' => $checklist->production_date->copy()->subDay()->setTime(17, 0), 'priority' => 'tinggi', 'status' => 'pending', 'description' => "Beli {$checklist->shortage_quantity} {$checklist->ingredient?->unit?->symbol} untuk produksi tanggal {$checklist->production_date->format('d-m-Y')}."]
        );
        AuditLog::record('ingredient.request_approved', "Permintaan {$checklist->ingredient?->name} untuk {$checklist->production_date->format('d-m-Y')} disetujui dan ditugaskan ke {$buyer->name}", $checklist);
        $buyer->notify(new CateringDatabaseNotification('Permintaan bahan disetujui', "Beli {$checklist->shortage_quantity} {$checklist->ingredient?->unit?->symbol} {$checklist->ingredient?->name} untuk produksi {$checklist->production_date->format('d-m-Y')}.", 'pengadaan', '/employee/dashboard'));

        return back()->with('success', 'Permintaan bahan disetujui dan ditugaskan kepada Karyawan Pengadaan.');
    }

    public function receivePurchase(Request $request, Purchase $purchase)
    {
        abort_unless($purchase->status === 'awaiting_receipt', 422, 'Pembelian ini tidak menunggu konfirmasi penerimaan.');
        $this->inventoryService->receivePurchase($purchase, (int) $request->user()->id);

        return back()->with('success', "Penerimaan {$purchase->purchase_number} dikonfirmasi dan stok gudang diperbarui.");
    }

    public function recipes(Request $request)
    {
        if ($request->user()->isOwner()) {
            return redirect()->route('owner.recipes.index');
        }

        $products = Product::with(['category', 'recipes.ingredient.unit', 'recipeVersions.creator', 'recipeVersions.approver'])
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
        $selectedProduct = $products->firstWhere('id', (int) $request->query('product_id')) ?? $products->first();

        if ($selectedProduct) {
            $this->recipeManagement->ensureBaselineVersion($selectedProduct);
            $selectedProduct->load('recipeVersions.creator', 'recipeVersions.approver');
        }

        return view('owner.recipes.index', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'hppBreakdown' => $selectedProduct ? $this->hppService->getHppBreakdown($selectedProduct) : null,
            'ingredients' => Ingredient::with(['unit', 'category'])->orderBy('name')->get(),
            'units' => IngredientUnit::orderBy('name')->get(),
            'unitConversions' => UnitConversion::get(['from_unit_id', 'to_unit_id']),
            'recipeIndexRoute' => 'kitchen.recipes',
            'recipeProposalRoute' => 'kitchen.recipes.proposals.store',
            'isChefRecipeView' => true,
            'myProposals' => RecipeChangeProposal::with('product', 'baseVersion')
                ->where('submitted_by', $request->user()->id)->latest()->limit(30)->get(),
        ]);
    }

    public function submitRecipeProposal(Request $request, Product $product)
    {
        abort_unless($product->is_active, 404);
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array'],
            'items.*.ingredient_id' => ['required', 'exists:ingredients,id', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.ingredient_unit_id' => ['nullable', 'exists:ingredient_units,id'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->recipeManagement->submitProposal(
                $product,
                $validated['items'],
                (float) ($validated['additional_cost'] ?? $product->additional_cost),
                $validated['reason'],
                $request->user()
            );
        } catch (ValidationException $exception) {
            throw $exception;
        }

        return back()->with('success', "Usulan resep {$product->name} dikirim ke Owner untuk ditinjau.");
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:dalam_produksi,packing,siap_dikirim'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $kitchenUpdatableStatuses = ['dp_diverifikasi', 'dalam_produksi', 'packing'];
        if (! in_array($order->status, $kitchenUpdatableStatuses, true)) {
            throw ValidationException::withMessages([
                'status' => 'Status pesanan ini tidak dapat diubah dari halaman dapur pada tahap saat ini.',
            ]);
        }

        $this->orderService->updateOrderStatus($order, $validated['status'], $validated['notes'] ?? 'Diperbarui dari dapur.');

        return back()->with('success', "Status produksi pesanan {$order->order_number} diperbarui.");
    }
}
