<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\AuditLog;
use App\Models\Customer;
use App\Models\DailyIngredientChecklist;
use App\Models\DeliveryArea;
use App\Models\EmployeeTask;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\IngredientUnit;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductionTask;
use App\Models\Purchase;
use App\Models\Refund;
use App\Models\Setting;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Models\User;
use App\Services\FinanceService;
use App\Services\IngredientCalculationService;
use App\Services\InventoryService;
use App\Services\ProductionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OwnerOperationsController extends Controller
{
    public function __construct(
        protected ProductionService $productionService,
        protected IngredientCalculationService $ingredientService,
        protected InventoryService $inventoryService,
        protected FinanceService $financeService
    ) {}

    public function calendar(Request $request)
    {
        $viewMode = $request->query('mode', 'monthly');
        $dateParam = $request->query('date', Carbon::now('Asia/Jakarta')->toDateString());
        $anchorDate = Carbon::parse($dateParam, 'Asia/Jakarta');

        $calendar = $this->productionService->getCalendarData($viewMode, $anchorDate);
        $selectedDate = $request->query('selected_date', $anchorDate->toDateString());
        $selectedDayData = $calendar['days'][$selectedDate] ?? null;

        return view('owner.calendar.index', [
            'viewMode' => $viewMode,
            'anchorDate' => $anchorDate,
            'calendar' => $calendar,
            'selectedDate' => $selectedDate,
            'selectedDayData' => $selectedDayData,
        ]);
    }

    public function production(Request $request)
    {
        $date = $request->query('date', Carbon::now('Asia/Jakarta')->toDateString());
        $onlyConfirmed = $request->boolean('confirmed_only', false);

        $schedule = $this->productionService->getOrCreateSchedule($date);
        $recap = $this->ingredientService->calculateForDate($date, $onlyConfirmed);
        $employees = User::where('role', 'karyawan')->where('is_active', true)->orderBy('name')->get();

        if ($request->query('export') === 'pdf') {
            $pdf = Pdf::loadView('pdf.ingredient-recap', ['recap' => $recap, 'schedule' => $schedule]);
            return $pdf->download("Rekap-Bahan-{$date}.pdf");
        }

        if ($request->query('export') === 'csv' || $request->query('export') === 'excel') {
            return $this->exportIngredientRecapCsv($recap);
        }

        return view('owner.production.index', [
            'date' => $date,
            'schedule' => $schedule,
            'recap' => $recap,
            'employees' => $employees,
            'onlyConfirmed' => $onlyConfirmed,
        ]);
    }

    public function toggleProductionTask(Request $request, ProductionTask $task)
    {
        $completed = ! $task->is_completed;
        $updatedTask = $this->productionService->toggleStage($task, $completed, $request->input('notes'));
        $message = "Tahap produksi '{$updatedTask->stage_name}' diperbarui.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'task_id' => $updatedTask->id,
                'is_completed' => (bool) $updatedTask->is_completed,
                'completed_at' => $updatedTask->completed_at?->timezone('Asia/Jakarta')->format('H:i'),
                'completed_by_name' => $updatedTask->completedByUser?->name,
                'schedule_status' => $updatedTask->schedule?->status ?? 'scheduled',
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function toggleIngredientChecklist(Request $request, DailyIngredientChecklist $checklist)
    {
        $nextChecked = ! $checklist->is_checked;
        $checklist->update([
            'is_checked' => $nextChecked,
            'shopping_status' => $nextChecked ? 'sudah_dibeli' : ($checklist->shortage_quantity > 0 ? 'perlu_dibeli' : 'tersedia'),
        ]);

        $message = 'Status checklist bahan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'checklist_id' => $checklist->id,
                'is_checked' => (bool) $checklist->is_checked,
                'shopping_status' => $checklist->shopping_status,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function assignShopping(Request $request)
    {
        $validated = $request->validate([
            'production_date' => ['required', 'date'],
            'employee_id' => ['required', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->ingredientService->assignShoppingTask(
            $validated['production_date'],
            (int) $validated['employee_id'],
            $validated['notes'] ?? null
        );

        return back()->with('success', 'Tugas belanja bahan kekurangan berhasil ditugaskan kepada karyawan.');
    }

    public function inventory()
    {
        $ingredients = Ingredient::with(['unit', 'category', 'supplier'])->orderBy('name')->get();
        $categories = IngredientCategory::orderBy('name')->get();
        $units = IngredientUnit::orderBy('name')->get();
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $movements = StockMovement::with(['ingredient.unit', 'creator'])->latest('id')->limit(20)->get();

        return view('owner.inventory.index', [
            'ingredients' => $ingredients,
            'categories' => $categories,
            'units' => $units,
            'suppliers' => $suppliers,
            'movements' => $movements,
        ]);
    }

    public function storeIngredient(Request $request)
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:ingredients,sku'],
            'name' => ['required', 'string', 'max:150'],
            'ingredient_category_id' => ['nullable', 'exists:ingredient_categories,id'],
            'ingredient_unit_id' => ['required', 'exists:ingredient_units,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'current_stock' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'is_packaging' => ['nullable', 'boolean'],
        ]);

        $ing = Ingredient::create([
            'sku' => strtoupper($validated['sku']),
            'name' => $validated['name'],
            'ingredient_category_id' => $validated['ingredient_category_id'] ?? null,
            'ingredient_unit_id' => $validated['ingredient_unit_id'],
            'supplier_id' => $validated['supplier_id'] ?? null,
            'unit_price' => $validated['unit_price'],
            'average_price' => $validated['unit_price'],
            'current_stock' => 0,
            'minimum_stock' => $validated['minimum_stock'],
            'is_packaging' => $request->boolean('is_packaging', false),
            'is_active' => true,
        ]);

        if ((float) $validated['current_stock'] > 0) {
            $this->inventoryService->recordMovement(
                $ing,
                'in',
                (float) $validated['current_stock'],
                (float) $validated['unit_price'],
                'Stok awal bahan baru'
            );
        }

        return back()->with('success', "Bahan {$ing->name} berhasil ditambahkan ke persediaan.");
    }

    public function recordStockMovement(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'movement_type' => ['required', 'in:in,out,adjustment,opname'],
            'quantity' => ['required', 'numeric'],
            'unit_cost' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $ingredient = Ingredient::findOrFail($validated['ingredient_id']);
        $this->inventoryService->recordMovement(
            $ingredient,
            $validated['movement_type'],
            (float) $validated['quantity'],
            isset($validated['unit_cost']) ? (float) $validated['unit_cost'] : null,
            $validated['notes'] ?? null
        );

        return back()->with('success', "Transaksi stok {$ingredient->name} berhasil dicatat.");
    }

    public function purchases()
    {
        $purchases = Purchase::with(['supplier', 'buyer', 'items.ingredient.unit'])->latest('id')->paginate(12);
        $suppliers = Supplier::orderBy('name')->get();
        $ingredients = Ingredient::with('unit')->where('is_active', true)->orderBy('name')->get();
        $employees = User::whereIn('role', ['owner', 'karyawan'])->where('is_active', true)->orderBy('name')->get();

        return view('owner.purchases.index', [
            'purchases' => $purchases,
            'suppliers' => $suppliers,
            'ingredients' => $ingredients,
            'employees' => $employees,
        ]);
    }

    public function storePurchase(StorePurchaseRequest $request)
    {
        $data = $request->validated();

        $receiptPath = null;
        if ($request->hasFile('receipt_photo')) {
            $receiptPath = $request->file('receipt_photo')->store('purchases/receipts', 'public');
        }

        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('purchases/proofs', 'public');
        }

        $purchase = $this->inventoryService->recordPurchase([
            'purchase_date' => $data['purchase_date'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'purchased_by' => $request->input('purchased_by', auth()->id()),
            'payment_method' => $data['payment_method'],
            'receipt_photo_path' => $receiptPath,
            'payment_proof_path' => $proofPath,
            'notes' => $data['notes'] ?? null,
            'items' => $data['items'],
            'record_as_expense' => true,
        ]);

        return back()->with('success', "Pembelian bahan {$purchase->purchase_number} berhasil disimpan dan stok otomatis bertambah.");
    }

    public function storeSupplier(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'contact_person' => ['nullable', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        Supplier::create($validated + ['is_active' => true]);

        return back()->with('success', 'Supplier baru berhasil ditambahkan.');
    }

    public function expenses(Request $request)
    {
        $category = trim((string) $request->query('category', ''));
        $startDate = trim((string) $request->query('start_date', ''));
        $endDate = trim((string) $request->query('end_date', ''));
        $search = trim((string) $request->query('q', ''));

        $query = Expense::with(['recorder', 'purchase'])
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($startDate !== '', fn ($q) => $q->whereDate('expense_date', '>=', $startDate))
            ->when($endDate !== '', fn ($q) => $q->whereDate('expense_date', '<=', $endDate))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('expense_number', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%");
                });
            });

        $filteredTotal = (float) (clone $query)->sum('amount');
        $filteredCount = (clone $query)->count();
        $expenses = $query->latest('expense_date')->latest('id')->paginate(15)->withQueryString();
        $categories = Expense::categories();

        return view('owner.expenses.index', [
            'expenses' => $expenses,
            'categories' => $categories,
            'filteredTotal' => $filteredTotal,
            'filteredCount' => $filteredCount,
            'activeCategory' => $category,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'search' => $search,
        ]);
    }

    public function storeExpense(Request $request)
    {
        $validated = $request->validate([
            'expense_date' => ['required', 'date'],
            'category' => ['required', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:150'],
            'amount' => ['required', 'numeric', 'min:100'],
            'payment_method' => ['required', 'in:tunai,transfer_bank,qris'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $exp = Expense::create([
            'expense_number' => 'EXP-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
            'expense_date' => $validated['expense_date'],
            'category' => $validated['category'],
            'title' => $validated['title'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'recorded_by' => auth()->id(),
            'notes' => $validated['notes'] ?? null,
        ]);

        AuditLog::record('expense.created', "Mencatat pengeluaran {$exp->title} sebesar Rp" . number_format((float) $exp->amount, 0, ',', '.'), $exp);

        return back()->with('success', 'Pengeluaran operasional berhasil dicatat.');
    }

    public function finance(Request $request)
    {
        $startDate = $request->query('start_date', Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now('Asia/Jakarta')->endOfMonth()->toDateString());

        $summary = $this->financeService->getFinancialSummary($startDate, $endDate);
        $recentPayments = Payment::with('order')->latest('transaction_date')->limit(12)->get();
        $refunds = Refund::with('order')->latest('cancelled_at')->limit(10)->get();

        // Grafik Laba / Penjualan Mingguan
        $dailyBars = [];
        $weekStart = Carbon::now('Asia/Jakarta')->startOfWeek();
        $dayLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        for ($i = 0; $i < 7; $i++) {
            $d = $weekStart->copy()->addDays($i)->toDateString();
            $daySummary = $this->financeService->getFinancialSummary($d, $d);
            $dailyBars[] = [
                'label' => $dayLabels[$i],
                'revenue' => $daySummary['product_sales_revenue'],
                'gross_profit' => $daySummary['gross_profit'],
                'net_profit' => $daySummary['net_operating_profit'],
            ];
        }

        return view('owner.finance.index', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'summary' => $summary,
            'recentPayments' => $recentPayments,
            'refunds' => $refunds,
            'dailyBars' => $dailyBars,
        ]);
    }

    public function reports(Request $request)
    {
        $reportType = $request->query('type', 'laba_rugi');
        $startDate = $request->query('start_date', Carbon::now('Asia/Jakarta')->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::now('Asia/Jakarta')->endOfMonth()->toDateString());
        $statusFilter = $request->query('status');
        $productId = $request->query('product_id');
        $employeeId = $request->query('employee_id');

        $financeSummary = $this->financeService->getFinancialSummary($startDate, $endDate);

        $ordersQuery = Order::with('items')->whereBetween('delivery_date', [$startDate, $endDate]);
        if ($statusFilter) {
            $ordersQuery->where('status', $statusFilter);
        }
        if ($productId) {
            $ordersQuery->whereHas('items', fn ($q) => $q->where('product_id', $productId));
        }
        $orders = $ordersQuery->latest('delivery_date')->get();

        $purchases = Purchase::with(['supplier', 'buyer', 'items.ingredient'])->whereBetween('purchase_date', [$startDate, $endDate])->get();
        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])->get();
        $payments = Payment::with('order')->whereBetween('transaction_date', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])->get();
        $refunds = Refund::with('order')->whereBetween('cancelled_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()])->get();
        $ingredients = Ingredient::with(['unit', 'category', 'supplier'])->orderBy('name')->get();

        $tasksQuery = EmployeeTask::with('assignee')->whereBetween('task_date', [$startDate, $endDate]);
        if ($employeeId) {
            $tasksQuery->where('assigned_to', $employeeId);
        }
        $employeeTasks = $tasksQuery->get();

        $products = Product::orderBy('name')->get();
        $employees = User::whereIn('role', ['juru_masak', 'karyawan'])->orderBy('name')->get();

        if ($request->query('export') === 'pdf') {
            $pdf = Pdf::loadView('pdf.report', [
                'reportType' => $reportType,
                'startDate' => $startDate,
                'endDate' => $endDate,
                'financeSummary' => $financeSummary,
                'orders' => $orders,
                'purchases' => $purchases,
                'expenses' => $expenses,
                'payments' => $payments,
                'refunds' => $refunds,
                'ingredients' => $ingredients,
                'employeeTasks' => $employeeTasks,
            ]);
            return $pdf->download("Laporan-{$reportType}-{$startDate}-sd-{$endDate}.pdf");
        }

        if (in_array($request->query('export'), ['csv', 'excel'], true)) {
            return $this->exportReportCsv($reportType, $financeSummary, $orders, $purchases, $expenses, $payments, $refunds, $ingredients, $employeeTasks, $request->query('export'));
        }

        return view('owner.reports.index', [
            'reportType' => $reportType,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'statusFilter' => $statusFilter,
            'productId' => $productId,
            'employeeId' => $employeeId,
            'financeSummary' => $financeSummary,
            'orders' => $orders,
            'purchases' => $purchases,
            'expenses' => $expenses,
            'payments' => $payments,
            'refunds' => $refunds,
            'ingredients' => $ingredients,
            'employeeTasks' => $employeeTasks,
            'products' => $products,
            'employees' => $employees,
        ]);
    }

    public function employees()
    {
        $staff = User::whereIn('role', ['owner', 'juru_masak', 'karyawan'])
            ->withCount('assignedTasks')
            ->orderBy('id')
            ->get();

        $tasks = EmployeeTask::with(['assignee', 'order'])
            ->latest('task_date')
            ->paginate(15);

        $orders = Order::whereNotIn('status', ['dibatalkan', 'ditolak'])->latest('id')->limit(20)->get();
        $auditLogs = AuditLog::with('user')->latest('id')->limit(25)->get();

        return view('owner.employees.index', [
            'staff' => $staff,
            'tasks' => $tasks,
            'orders' => $orders,
            'auditLogs' => $auditLogs,
        ]);
    }

    public function storeEmployee(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:owner,juru_masak,karyawan'],
            'employee_type' => ['required_if:role,karyawan', 'nullable', 'in:admin_pesanan,pengadaan,pengiriman,packing_qc'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $employeeType = $validated['role'] === 'karyawan' ? $validated['employee_type'] : null;

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'employee_type' => $employeeType,
            'job_title' => $employeeType
                ? User::EMPLOYEE_TYPES[$employeeType]
                : ($validated['job_title'] ?? ucfirst($validated['role'])),
            'is_active' => true,
            'password' => Hash::make($validated['password']),
        ]);
        $user->assignRole($validated['role']);

        AuditLog::record('employee.created', "Membuat akun {$user->name} ({$user->job_title})", $user);

        return back()->with('success', "Akun {$user->name} berhasil dibuat.");
    }

    public function updateEmployeeSpecialization(Request $request, User $user)
    {
        abort_unless($user->isKaryawan(), 404);

        $validated = $request->validate([
            'employee_type' => ['required', 'in:admin_pesanan,pengadaan,pengiriman,packing_qc'],
        ]);

        $oldType = $user->employee_type;
        $employeeType = $validated['employee_type'];
        $user->update([
            'employee_type' => $employeeType,
            'job_title' => User::EMPLOYEE_TYPES[$employeeType],
        ]);

        AuditLog::record(
            'employee.specialization_updated',
            "Mengubah spesialisasi {$user->name} dari " . (User::EMPLOYEE_TYPES[$oldType] ?? 'Belum ditetapkan') . ' menjadi ' . User::EMPLOYEE_TYPES[$employeeType],
            $user,
            ['employee_type' => $oldType],
            ['employee_type' => $employeeType]
        );

        return back()->with('success', "Tanggung jawab {$user->name} berhasil diperbarui.");
    }

    public function toggleEmployeeStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['employee' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        $user->update(['is_active' => ! $user->is_active]);
        AuditLog::record('employee.status_toggled', "Mengubah status aktif {$user->name} menjadi " . ($user->is_active ? 'Aktif' : 'Nonaktif'), $user);

        return back()->with('success', "Status akun {$user->name} diperbarui.");
    }

    public function resetEmployeePassword(Request $request, User $user)
    {
        $validated = $request->validate([
            'new_password' => ['required', 'string', 'min:6'],
        ]);

        $user->update(['password' => Hash::make($validated['new_password'])]);
        AuditLog::record('employee.password_reset', "Reset password akun {$user->name}", $user);

        return back()->with('success', "Password akun {$user->name} berhasil direset.");
    }

    public function storeTask(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'task_type' => ['required', 'string', 'max:50'],
            'assigned_to' => ['required', 'exists:users,id'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'task_date' => ['required', 'date'],
            'priority' => ['required', 'in:rendah,normal,tinggi'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $task = EmployeeTask::create([
            'title' => $validated['title'],
            'task_type' => $validated['task_type'],
            'assigned_to' => $validated['assigned_to'],
            'assigned_by' => auth()->id(),
            'order_id' => $validated['order_id'] ?? null,
            'task_date' => $validated['task_date'],
            'deadline_at' => Carbon::parse($validated['task_date'])->setTime(10, 0),
            'priority' => $validated['priority'],
            'status' => 'pending',
            'description' => $validated['description'] ?? null,
        ]);

        AuditLog::record('task.assigned', "Menetapkan tugas '{$task->title}' kepada karyawan ID {$task->assigned_to}", $task);

        return back()->with('success', 'Tugas baru berhasil diberikan kepada karyawan.');
    }

    public function customers(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $customers = Customer::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('whatsapp', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('address', 'like', "%{$search}%")
                        ->orWhere('area_name', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('orders_count')
            ->paginate(15)
            ->withQueryString();

        return view('owner.customers.index', [
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function settings()
    {
        $settings = Setting::all()->keyBy('key');
        $deliveryAreas = DeliveryArea::orderBy('name')->get();
        $units = IngredientUnit::orderBy('name')->get();
        $productCategories = ProductCategory::orderBy('sort_order')->get();
        $suppliers = Supplier::orderBy('name')->get();

        return view('owner.settings.index', [
            'settings' => $settings,
            'deliveryAreas' => $deliveryAreas,
            'units' => $units,
            'productCategories' => $productCategories,
            'suppliers' => $suppliers,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'qris_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_qris_image' => ['nullable', 'boolean'],
        ], [
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.mimes' => 'Gambar QRIS harus berformat JPG, PNG, atau WEBP.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 2 MB.',
        ]);

        $fields = [
            'business_name' => ['group' => 'general', 'type' => 'string'],
            'business_tagline' => ['group' => 'general', 'type' => 'string'],
            'business_address' => ['group' => 'general', 'type' => 'string'],
            'business_whatsapp' => ['group' => 'general', 'type' => 'string'],
            'business_email' => ['group' => 'general', 'type' => 'string'],
            'operating_hours' => ['group' => 'general', 'type' => 'string'],
            'bank_accounts' => ['group' => 'payment', 'type' => 'string'],
            'qris_merchant_name' => ['group' => 'payment', 'type' => 'string'],
            'dp_percentage' => ['group' => 'payment', 'type' => 'integer'],
            'default_delivery_area' => ['group' => 'delivery', 'type' => 'string'],
            'default_shipping_fee' => ['group' => 'delivery', 'type' => 'decimal'],
            'free_shipping_min_boxes' => ['group' => 'delivery', 'type' => 'integer'],
            'max_daily_box_capacity' => ['group' => 'production', 'type' => 'integer'],
            'max_daily_tumpeng_capacity' => ['group' => 'production', 'type' => 'integer'],
            'min_box_order' => ['group' => 'order', 'type' => 'integer'],
            'cancellation_refundable_min_days' => ['group' => 'cancellation', 'type' => 'integer'],
            'cancellation_h2_refund_percentage' => ['group' => 'cancellation', 'type' => 'integer'],
        ];

        foreach ($fields as $key => $meta) {
            if ($request->has($key)) {
                Setting::setValue($key, $request->input($key), $meta['group'], $meta['type']);
            }
        }

        $previousQrisPath = Setting::getValue('qris_image_path');
        if ($request->hasFile('qris_image')) {
            $newQrisPath = $request->file('qris_image')->store('settings/qris', 'public');
            Setting::setValue('qris_image_path', $newQrisPath, 'payment', 'string', 'Gambar QRIS Resmi');
            if ($previousQrisPath && Storage::disk('public')->exists($previousQrisPath)) {
                Storage::disk('public')->delete($previousQrisPath);
            }
        } elseif ($request->boolean('remove_qris_image') && $previousQrisPath) {
            if (Storage::disk('public')->exists($previousQrisPath)) {
                Storage::disk('public')->delete($previousQrisPath);
            }
            Setting::setValue('qris_image_path', null, 'payment', 'string', 'Gambar QRIS Resmi');
        }

        if ($request->filled('default_delivery_area')) {
            DeliveryArea::updateOrCreate(
                ['name' => $request->input('default_delivery_area')],
                [
                    'shipping_fee' => (float) $request->input('default_shipping_fee', 20000),
                    'free_shipping_min_boxes' => (int) $request->input('free_shipping_min_boxes', 50),
                    'is_active' => true,
                ]
            );
        }

        AuditLog::record('settings.updated', 'Owner memperbarui pengaturan aplikasi LauKita Catering.');

        return back()->with('success', 'Pengaturan aplikasi berhasil disimpan.');
    }

    protected function exportIngredientRecapCsv(array $recap)
    {
        $filename = "rekap-bahan-{$recap['production_date']}.csv";
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($recap) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Tanggal Produksi', 'SKU', 'Nama Bahan', 'Total Kebutuhan', 'Stok Tersedia', 'Kekurangan', 'Satuan', 'Status']);
            foreach ($recap['ingredients'] as $row) {
                fputcsv($out, [
                    $recap['production_date'],
                    $row['sku'],
                    $row['name'],
                    $row['required_quantity'],
                    $row['available_stock'],
                    $row['shortage_quantity'],
                    $row['unit'],
                    $row['status_label'],
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    protected function exportReportCsv(
        string $reportType,
        array $financeSummary,
        $orders,
        $purchases,
        $expenses,
        $payments,
        $refunds,
        $ingredients,
        $employeeTasks,
        string $format = 'csv'
    ) {
        $ext = $format === 'excel' ? 'xls' : 'csv';
        $filename = "laporan-{$reportType}-" . now()->format('Ymd-His') . ".{$ext}";
        $headers = [
            'Content-Type' => $format === 'excel' ? 'application/vnd.ms-excel; charset=UTF-8' : 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($reportType, $financeSummary, $orders, $purchases, $expenses, $payments, $refunds, $ingredients, $employeeTasks) {
            $out = fopen('php://output', 'w');
            if ($reportType === 'laba_rugi') {
                fputcsv($out, ['Komponen Laporan Laba Rugi', 'Nominal (IDR)']);
                fputcsv($out, ['Penjualan Produk (Accrual)', $financeSummary['product_sales_revenue']]);
                fputcsv($out, ['HPP Produk Terjual', $financeSummary['total_hpp_sold']]);
                fputcsv($out, ['Laba Kotor', $financeSummary['gross_profit']]);
                fputcsv($out, ['Biaya Operasional Non-Bahan', $financeSummary['operational_expenses']]);
                fputcsv($out, ['Laba Bersih Operasional', $financeSummary['net_operating_profit']]);
                fputcsv($out, ['Kas Masuk Diterima (DP + Pelunasan)', $financeSummary['total_cash_received']]);
                fputcsv($out, ['Refund Dibayarkan', $financeSummary['completed_refunds_cash_out']]);
                fputcsv($out, ['Cashflow Bersih', $financeSummary['net_cashflow']]);
            } elseif (in_array($reportType, ['pesanan', 'penjualan', 'produksi'], true)) {
                fputcsv($out, ['No. Pesanan', 'Pelanggan', 'Tanggal Pengiriman', 'Total Box', 'Subtotal', 'Ongkir', 'Total', 'Status']);
                foreach ($orders as $o) {
                    fputcsv($out, [$o->order_number, $o->customer_name, $o->delivery_date->format('Y-m-d'), $o->total_boxes, $o->subtotal, $o->shipping_fee, $o->total_amount, $o->status_label]);
                }
            } elseif (in_array($reportType, ['bahan', 'inventory'], true)) {
                fputcsv($out, ['SKU', 'Nama Bahan', 'Stok Saat Ini', 'Stok Minimum', 'Satuan', 'Harga Satuan']);
                foreach ($ingredients as $ing) {
                    fputcsv($out, [$ing->sku, $ing->name, $ing->current_stock, $ing->minimum_stock, $ing->unit?->symbol, $ing->unit_price]);
                }
            } elseif ($reportType === 'pembelian') {
                fputcsv($out, ['No. Pembelian', 'Tanggal', 'Supplier', 'Pembeli', 'Total']);
                foreach ($purchases as $p) {
                    fputcsv($out, [$p->purchase_number, $p->purchase_date->format('Y-m-d'), $p->supplier?->name, $p->buyer?->name, $p->total_amount]);
                }
            } elseif ($reportType === 'pengeluaran') {
                fputcsv($out, ['No. Pengeluaran', 'Tanggal', 'Kategori', 'Judul', 'Nominal']);
                foreach ($expenses as $e) {
                    fputcsv($out, [$e->expense_number, $e->expense_date->format('Y-m-d'), $e->category, $e->title, $e->amount]);
                }
            } elseif ($reportType === 'pembayaran') {
                fputcsv($out, ['No. Pembayaran', 'No. Pesanan', 'Tanggal', 'Jenis', 'Metode', 'Nominal', 'Status']);
                foreach ($payments as $pay) {
                    fputcsv($out, [$pay->payment_number, $pay->order?->order_number, $pay->transaction_date->format('Y-m-d H:i'), $pay->transaction_type, $pay->payment_method, $pay->amount, $pay->verification_status]);
                }
            } elseif ($reportType === 'refund') {
                fputcsv($out, ['No. Refund', 'No. Pesanan', 'Tanggal Batal', 'H-', 'DP Dibayar', 'Nominal Refund', 'Status']);
                foreach ($refunds as $ref) {
                    fputcsv($out, [$ref->refund_number, $ref->order?->order_number, $ref->cancelled_at->format('Y-m-d'), $ref->days_before_delivery, $ref->dp_paid_amount, $ref->refund_amount, $ref->status]);
                }
            } else {
                fputcsv($out, ['Tanggal', 'Judul Tugas', 'Karyawan', 'Jenis', 'Prioritas', 'Status']);
                foreach ($employeeTasks as $t) {
                    fputcsv($out, [$t->task_date->format('Y-m-d'), $t->title, $t->assignee?->name, $t->task_type, $t->priority, $t->status]);
                }
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
