<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\AuditLog;
use App\Models\DailyIngredientChecklist;
use App\Models\EmployeeTask;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\OrderQualityCheck;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\TaskAttachment;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use App\Services\InventoryService;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class EmployeeController extends Controller
{
    public function __construct(
        protected InventoryService $inventoryService,
        protected OrderService $orderService
    ) {}

    public function dashboard(Request $request)
    {
        $user = auth()->user();
        $filterType = $request->query('type', 'semua');
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $rangeEnd = $today->copy()->addDays(6);
        $rangeEndDate = $rangeEnd->toDateString();
        $dateParam = $request->query('date');

        $isAllDates = ($dateParam === 'all');
        $isOverdueMode = ($dateParam === 'overdue');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isAllDates || $isOverdueMode || $isRangeMode) {
            $selectedDate = $todayDate;
        } else {
            try {
                $selectedDate = Carbon::parse($dateParam, 'Asia/Jakarta')->toDateString();
            } catch (\Throwable) {
                $selectedDate = $todayDate;
            }
        }

        $baseQuery = EmployeeTask::with(['order.items', 'attachments', 'assignee']);
        if (! $user->isOwner()) {
            $baseQuery->where('assigned_to', $user->id);
        }

        // Ringkasan tugas 7 hari kedepan untuk strip klik cepat tanggal
        $dailyTaskSummary = [];
        for ($i = 0; $i < 7; $i++) {
            $dayCarbon = $today->copy()->addDays($i);
            $dayStr = $dayCarbon->toDateString();
            $dayQuery = (clone $baseQuery)->whereDate('task_date', $dayStr);
            if ($filterType && $filterType !== 'semua') {
                $dayQuery->where('task_type', $filterType);
            }
            $dayTasks = $dayQuery->get(['id', 'status']);
            $dailyTaskSummary[] = [
                'date' => $dayStr,
                'label' => $dayCarbon->translatedFormat('D, d M'),
                'total_tasks' => $dayTasks->count(),
                'pending_tasks' => $dayTasks->whereNotIn('status', ['selesai', 'terkirim', 'siap_dikirim'])->count(),
            ];
        }

        $todayTasksQuery = (clone $baseQuery)->whereDate('task_date', $todayDate);
        $overdueTasksQuery = (clone $baseQuery)
            ->whereNotNull('deadline_at')
            ->where('deadline_at', '<', Carbon::now('Asia/Jakarta'))
            ->whereNotIn('status', ['selesai', 'terkirim', 'siap_dikirim']);
        if ($filterType && $filterType !== 'semua') {
            $todayTasksQuery->where('task_type', $filterType);
            $overdueTasksQuery->where('task_type', $filterType);
        }
        $todayTaskCount = $todayTasksQuery->count();
        $overdueTaskCount = $overdueTasksQuery->count();

        $tasksQuery = clone $baseQuery;

        if ($isOverdueMode) {
            $tasksQuery->whereNotNull('deadline_at')
                ->where('deadline_at', '<', Carbon::now('Asia/Jakarta'))
                ->whereNotIn('status', ['selesai', 'terkirim', 'siap_dikirim']);
        } elseif ($isRangeMode) {
            $tasksQuery->whereDate('task_date', '>=', $todayDate)
                ->whereDate('task_date', '<=', $rangeEndDate);
        } elseif (! $isAllDates) {
            $tasksQuery->whereDate('task_date', $selectedDate);
        }

        if ($filterType && $filterType !== 'semua') {
            $tasksQuery->where('task_type', $filterType);
        }

        $tasks = $tasksQuery->orderByRaw("CASE WHEN status = 'selesai' THEN 1 ELSE 0 END")
            ->orderBy('task_date')
            ->orderBy('deadline_at')
            ->get();

        $totalTasks = $tasks->count();
        $completedTasks = $tasks->whereIn('status', ['selesai', 'terkirim', 'siap_dikirim'])->count();
        $pendingTasks = $totalTasks - $completedTasks;

        $suppliers = $user->isEmployeeType('pengadaan') || $user->isOwner()
            ? Supplier::where('is_active', true)->orderBy('name')->get()
            : collect();
        $recentPurchases = ($user->isEmployeeType('pengadaan') || $user->isOwner())
            ? Purchase::with(['items.ingredient.unit', 'supplier', 'receiver'])
                ->when(! $user->isOwner(), fn ($q) => $q->where('purchased_by', $user->id))
                ->latest('purchase_date')
                ->latest('id')
                ->limit(15)
                ->get()
            : collect();
        $todaySpentTotal = ($user->isEmployeeType('pengadaan') || $user->isOwner())
            ? (float) Purchase::when(! $user->isOwner(), fn ($q) => $q->where('purchased_by', $user->id))
                ->whereDate('purchase_date', $todayDate)
                ->sum('total_amount')
            : 0.0;
        $assignedChecklists = collect();
        $ingredientsQuery = Ingredient::with('unit')->where('is_active', true);
        if ($user->isEmployeeType('pengadaan')) {
            $assignedChecklists = DailyIngredientChecklist::with('ingredient.unit')
                ->where('assigned_buyer_id', $user->id)
                ->where('approval_status', 'approved')
                ->where('shopping_status', 'ditugaskan_belanja')
                ->orderBy('production_date')
                ->get();
            $ingredientsQuery->whereIn('id', $assignedChecklists->pluck('ingredient_id'));
        }
        $ingredients = $ingredientsQuery->orderBy('name')->get();

        $visibleTaskTypes = $user->isOwner()
            ? [
                'semua' => 'Semua Tugas',
                'belanja_bahan' => 'Belanja Bahan',
                'pencatatan_pembelian' => 'Input Nota',
                'persiapan_bahan' => 'Persiapan Bahan',
                'packing_pesanan' => 'Packing',
                'pengiriman' => 'Pengiriman',
                'umum' => 'Tugas Umum',
                'dokumentasi' => 'Dokumentasi',
            ]
            : match ($user->employee_type) {
                'admin_pesanan' => [
                    'semua' => 'Semua Tugas',
                    'umum' => 'Tugas Umum',
                    'dokumentasi' => 'Dokumentasi',
                ],
                'pengadaan' => [
                    'semua' => 'Semua Tugas',
                    'belanja_bahan' => 'Belanja Bahan',
                    'pencatatan_pembelian' => 'Input Nota',
                    'persiapan_bahan' => 'Persiapan Bahan',
                    'umum' => 'Tugas Umum',
                    'dokumentasi' => 'Dokumentasi',
                ],
                'packing_qc' => [
                    'semua' => 'Semua Tugas',
                    'packing_pesanan' => 'Packing',
                    'umum' => 'Tugas Umum',
                    'dokumentasi' => 'Dokumentasi',
                ],
                'pengiriman' => [
                    'semua' => 'Semua Tugas',
                    'pengiriman' => 'Pengiriman',
                    'umum' => 'Tugas Umum',
                    'dokumentasi' => 'Dokumentasi',
                ],
                default => [
                    'semua' => 'Semua Tugas',
                    'belanja_bahan' => 'Belanja Bahan',
                    'pencatatan_pembelian' => 'Input Nota',
                    'persiapan_bahan' => 'Persiapan Bahan',
                    'packing_pesanan' => 'Packing',
                    'pengiriman' => 'Pengiriman',
                    'umum' => 'Tugas Umum',
                    'dokumentasi' => 'Dokumentasi',
                ],
            };

        $formattedSelectedDate = Carbon::parse($selectedDate, 'Asia/Jakarta')->translatedFormat('d M Y');
        $rangeFormatted = $today->translatedFormat('d M').' - '.$rangeEnd->translatedFormat('d M Y');

        if ($isOverdueMode) {
            $pageTitle = 'Tugas Lewat Tenggat';
            $dateLabel = 'Belum selesai dan melewati deadline';
            $dateQueryVal = 'overdue';
        } elseif ($isRangeMode) {
            $pageTitle = 'Tugas 7 Hari Kedepan';
            $dateLabel = "7 Hari Kedepan ({$rangeFormatted})";
            $dateQueryVal = '7days';
        } elseif ($isAllDates) {
            $pageTitle = 'Semua Tugas Karyawan';
            $dateLabel = 'Semua Tanggal';
            $dateQueryVal = 'all';
        } else {
            $pageTitle = $selectedDate === $todayDate ? 'Tugas Hari Ini' : "Tugas Tanggal {$formattedSelectedDate}";
            $dateLabel = $selectedDate === $todayDate ? "Hari Ini ({$formattedSelectedDate})" : $formattedSelectedDate;
            $dateQueryVal = $selectedDate;
        }

        return view('employee.dashboard', [
            'tasks' => $tasks,
            'totalTasks' => $totalTasks,
            'completedTasks' => $completedTasks,
            'pendingTasks' => $pendingTasks,
            'todayTaskCount' => $todayTaskCount,
            'overdueTaskCount' => $overdueTaskCount,
            'filterType' => $filterType ?: 'semua',
            'date' => $dateQueryVal,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'isRangeMode' => $isRangeMode,
            'isAllDates' => $isAllDates,
            'isOverdueMode' => $isOverdueMode,
            'dateLabel' => $dateLabel,
            'pageTitle' => $pageTitle,
            'dailyTaskSummary' => $dailyTaskSummary,
            'suppliers' => $suppliers,
            'ingredients' => $ingredients,
            'assignedChecklists' => $assignedChecklists,
            'visibleTaskTypes' => $visibleTaskTypes,
            'recentPurchases' => $recentPurchases,
            'todaySpentTotal' => $todaySpentTotal,
        ]);
    }

    public function updateTaskStatus(Request $request, EmployeeTask $task)
    {
        $user = auth()->user();
        if ($task->assigned_to !== $user->id && ! $user->isOwner()) {
            abort(403, 'Tugas ini bukan milik Anda.');
        }
        $allowedTypes = [
            'admin_pesanan' => ['umum', 'dokumentasi'],
            'pengadaan' => ['umum', 'dokumentasi', 'belanja_bahan', 'pencatatan_pembelian', 'persiapan_bahan'],
            'pengiriman' => ['umum', 'dokumentasi', 'pengiriman'],
            'packing_qc' => ['umum', 'dokumentasi', 'packing_pesanan'],
        ];
        if (! $user->isOwner() && ! in_array($task->task_type, $allowedTypes[$user->employee_type] ?? [], true)) {
            abort(403, 'Tugas ini berada di luar tanggung jawab Anda.');
        }
        if ($user->isEmployeeType('packing_qc') && $task->task_type === 'packing_pesanan' && $request->input('status') === 'selesai') {
            throw ValidationException::withMessages(['status' => 'Selesaikan checklist QC melalui menu Packing & QC.']);
        }
        if ($user->isEmployeeType('pengadaan') && $task->task_type === 'belanja_bahan' && $request->input('status') === 'selesai') {
            throw ValidationException::withMessages(['status' => 'Tugas belanja bahan diselesaikan otomatis setelah Anda mengunggah foto nota pada form Input Nota Belanja Bahan.']);
        }
        $proofRequired = $user->isEmployeeType('pengiriman') && $task->task_type === 'pengiriman' && $request->input('status') === 'terkirim';
        $problemReported = $user->isEmployeeType('pengiriman') && $task->task_type === 'pengiriman' && $request->input('status') === 'bermasalah';
        $validated = $request->validate([
            'status' => ['required', 'in:pending,dalam_proses,selesai,siap_dikirim,dalam_perjalanan,terkirim,bermasalah'],
            'employee_notes' => [$problemReported ? 'required' : 'nullable', 'string', $problemReported ? 'min:4' : 'max:1000', 'max:1000'],
            'proof_file' => [$proofRequired ? 'required' : 'nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);
        $newStatus = $validated['status'];

        $task->update([
            'status' => $newStatus,
            'employee_notes' => $validated['employee_notes'] ?? $task->employee_notes,
            'completed_at' => in_array($newStatus, ['selesai', 'terkirim', 'siap_dikirim'], true) ? now() : null,
        ]);

        if ($request->hasFile('proof_file')) {
            $file = $request->file('proof_file');
            $path = \App\Services\MediaStorage::store($file, 'tasks');
            TaskAttachment::create([
                'employee_task_id' => $task->id,
                'uploaded_by' => $user->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'caption' => $request->input('employee_notes'),
            ]);
        }

        if (in_array($newStatus, ['siap_dikirim', 'dalam_perjalanan', 'terkirim', 'bermasalah', 'selesai'], true) && $task->order_id) {
            $order = Order::find($task->order_id);
            if ($order) {
                if ($task->task_type === 'packing_pesanan' && $newStatus === 'siap_dikirim') {
                    $this->orderService->updateOrderStatus($order, 'siap_dikirim', "QC dan packing selesai oleh {$user->name}.", $user->id);
                } elseif ($task->task_type === 'pengiriman' && $newStatus === 'dalam_perjalanan' && in_array($order->status, ['siap_dikirim', 'pengiriman_bermasalah'], true)) {
                    $this->orderService->updateOrderStatus($order, 'dalam_pengiriman', "Pesanan dibawa oleh {$user->name}.", $user->id);
                } elseif ($task->task_type === 'pengiriman' && $newStatus === 'terkirim' && $order->status === 'dalam_pengiriman') {
                    $this->orderService->updateOrderStatus($order, 'terkirim', "Bukti serah terima diunggah oleh {$user->name}.", $user->id);
                    if ((float) $order->remaining_amount <= 0) {
                        $this->orderService->updateOrderStatus($order->fresh(), 'selesai', 'Pesanan terkirim dan seluruh pembayaran telah lunas.', $user->id);
                    } else {
                        $remainingFormatted = 'Rp' . number_format((float) $order->remaining_amount, 0, ',', '.');
                        $orderAdmins = User::where('role', 'karyawan')->where('employee_type', 'admin_pesanan')->where('is_active', true)->get();
                        if ($orderAdmins->isNotEmpty()) {
                            Notification::send($orderAdmins, new CateringDatabaseNotification(
                                'Pesanan Terkirim & Menunggu Pelunasan',
                                "Pesanan {$order->order_number} telah diserahkan oleh {$user->name}. Sisa tagihan: {$remainingFormatted}.",
                                'terkirim_belum_lunas',
                                "/employee/admin/orders/{$order->id}"
                            ));
                        }
                        $owners = User::where('role', 'owner')->where('is_active', true)->get();
                        if ($owners->isNotEmpty()) {
                            Notification::send($owners, new CateringDatabaseNotification(
                                'Pesanan Terkirim & Menunggu Pelunasan',
                                "Pesanan {$order->order_number} telah diserahkan oleh {$user->name}. Sisa tagihan: {$remainingFormatted}.",
                                'terkirim_belum_lunas',
                                "/owner/orders/{$order->id}"
                            ));
                        }
                    }
                } elseif ($task->task_type === 'pengiriman' && $newStatus === 'bermasalah') {
                    $problemNote = $validated['employee_notes'] ?? 'Ada kendala saat pengiriman.';
                    $this->orderService->updateOrderStatus($order, 'pengiriman_bermasalah', $problemNote, $user->id);

                    $orderAdmins = User::where('role', 'karyawan')->where('employee_type', 'admin_pesanan')->where('is_active', true)->get();
                    if ($orderAdmins->isNotEmpty()) {
                        Notification::send($orderAdmins, new CateringDatabaseNotification(
                            'Kendala Pengiriman Dilaporkan',
                            "{$order->order_number} ({$user->name}): {$problemNote}",
                            'pengiriman_bermasalah',
                            "/employee/admin/orders/{$order->id}"
                        ));
                    }
                    $owners = User::where('role', 'owner')->where('is_active', true)->get();
                    if ($owners->isNotEmpty()) {
                        Notification::send($owners, new CateringDatabaseNotification(
                            'Kendala Pengiriman Dilaporkan',
                            "{$order->order_number} ({$user->name}): {$problemNote}",
                            'pengiriman_bermasalah',
                            "/owner/orders/{$order->id}"
                        ));
                    }
                }
            }
        }

        AuditLog::record(
            'employee.task_updated',
            "Karyawan {$user->name} mengubah status tugas '{$task->title}' menjadi {$newStatus}",
            $task
        );

        $message = "Status tugas '{$task->title}' berhasil diperbarui.";

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'task_id' => $task->id,
                'status' => $task->status,
                'is_completed' => in_array($task->status, ['selesai', 'terkirim', 'siap_dikirim'], true),
                'completed_at' => $task->completed_at?->timezone('Asia/Jakarta')->format('H:i'),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function storePurchase(StorePurchaseRequest $request)
    {
        $data = $request->validated();

        $checklists = DailyIngredientChecklist::where('assigned_buyer_id', auth()->id())
            ->where('approval_status', 'approved')
            ->where('shopping_status', 'ditugaskan_belanja')
            ->whereIn('ingredient_id', collect($data['items'])->pluck('ingredient_id'))
            ->orderBy('production_date')
            ->get()
            ->groupBy('ingredient_id');
        foreach ($data['items'] as $index => $item) {
            $checklist = $checklists->get($item['ingredient_id'])?->shift();
            if (! $checklist) {
                throw ValidationException::withMessages([
                    "items.{$index}.ingredient_id" => 'Bahan ini tidak memiliki tugas belanja aktif.',
                ]);
            }
            $data['items'][$index]['daily_ingredient_checklist_id'] = $checklist->id;
        }

        $receiptPath = null;
        if ($request->hasFile('receipt_photo')) {
            $receiptPath = \App\Services\MediaStorage::store($request->file('receipt_photo'), 'purchases/receipts');
        }

        $purchase = $this->inventoryService->recordPurchase([
            'purchase_date' => $data['purchase_date'],
            'supplier_id' => $data['supplier_id'] ?? null,
            'purchased_by' => auth()->id(),
            'payment_method' => $data['payment_method'],
            'receipt_photo_path' => $receiptPath,
            'notes' => $data['notes'] ?? 'Dicatat melalui dashboard karyawan.',
            'items' => $data['items'],
            'record_as_expense' => true,
            'defer_stock_until_received' => true,
        ]);
        foreach ($purchase->items()->with('ingredient')->get() as $purchaseItem) {
            $checklist = DailyIngredientChecklist::whereKey($purchaseItem->daily_ingredient_checklist_id)
                ->where('assigned_buyer_id', auth()->id())
                ->where('approval_status', 'approved')
                ->where('shopping_status', 'ditugaskan_belanja')
                ->first();
            if (! $checklist) {
                continue;
            }
            $checklist->update(['shopping_status' => 'menunggu_penerimaan']);
            EmployeeTask::where('assigned_to', auth()->id())->where('task_type', 'belanja_bahan')
                ->whereDate('task_date', $checklist->production_date)->where('title', 'Pengadaan: '.$checklist->ingredient?->name)
                ->update(['status' => 'selesai', 'completed_at' => now()]);
        }

        $chefs = User::where('role', 'juru_masak')->where('is_active', true)->get();
        if ($chefs->isNotEmpty()) {
            $itemSummary = $purchase->items->map(fn ($pi) => $pi->ingredient?->name)->filter()->implode(', ');
            Notification::send($chefs, new CateringDatabaseNotification(
                'Belanja Bahan Siap Diterima',
                auth()->user()->name . " mengunggah nota {$purchase->purchase_number}" . ($itemSummary !== '' ? " ({$itemSummary})" : '') . '. Konfirmasi penerimaan di Rekap Bahan.',
                'penerimaan_bahan',
                '/kitchen/ingredients'
            ));
        }

        return back()->with('success', "Nota pembelian {$purchase->purchase_number} berhasil dicatat. Stok akan diperbarui setelah penerimaan dikonfirmasi Juru Masak.");
    }

    public function qualityControl(Request $request)
    {
        $queue = fn ($query) => $query->where('status', 'packing')
            ->orWhereHas('qualityCheck', fn ($qc) => $qc->where('result', 'needs_rework'));

        $activeStatus = (string) $request->query('status', '');
        $selectedDate = trim((string) $request->query('date', ''));
        if ($selectedDate !== '' && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate)) {
            $selectedDate = '';
        }

        $ordersQuery = Order::with(['items.product', 'qualityCheck.checkedBy'])
            ->where(fn ($query) => $query->where('status', 'packing')
                ->orWhereHas('qualityCheck', fn ($qc) => $qc->whereIn('result', ['pending', 'needs_rework', 'passed'])));

        if ($activeStatus === 'waiting') {
            $ordersQuery->where('status', 'packing')->where(fn ($query) => $query
                ->whereDoesntHave('qualityCheck')->orWhereHas('qualityCheck', fn ($qc) => $qc->where('result', 'pending')));
        } elseif ($activeStatus === 'rework') {
            $ordersQuery->whereHas('qualityCheck', fn ($qc) => $qc->where('result', 'needs_rework'));
        } elseif ($activeStatus === 'passed') {
            $ordersQuery->whereHas('qualityCheck', fn ($qc) => $qc->where('result', 'passed'));
        }

        if ($selectedDate !== '') {
            $ordersQuery->whereDate('delivery_date', $selectedDate);
        }

        $orders = $ordersQuery
            ->orderByRaw("CASE WHEN status = 'packing' OR id IN (SELECT order_id FROM order_quality_checks WHERE result = 'needs_rework') THEN 0 ELSE 1 END")
            ->orderBy('delivery_date')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'total' => Order::where($queue)->count(),
            'waiting' => Order::where('status', 'packing')->where(fn ($query) => $query
                ->whereDoesntHave('qualityCheck')->orWhereHas('qualityCheck', fn ($qc) => $qc->where('result', 'pending')))->count(),
            'passed' => OrderQualityCheck::where('result', 'passed')->count(),
            'rework' => OrderQualityCheck::where('result', 'needs_rework')->count(),
        ];

        $todayDate = now('Asia/Jakarta')->toDateString();

        return view('employee.quality-control', compact('orders', 'stats', 'todayDate', 'activeStatus', 'selectedDate'));
    }

    public function storeQualityControl(Request $request, Order $order)
    {
        $this->authorize('review', $order);
        $decision = $request->input('decision');
        if ($decision === 'pass' && $order->status !== 'packing') {
            throw ValidationException::withMessages([
                'decision' => 'Pesanan masih diperbaiki di dapur. Tunggu Juru Masak mengubah status kembali ke Packing sebelum meloloskan QC.',
            ]);
        }
        $rules = [
            'decision' => ['required', 'in:save,pass,rework'],
            'notes' => [$decision === 'rework' ? 'required' : 'nullable', 'string', $decision === 'rework' ? 'min:4' : 'max:1000', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
        foreach (OrderQualityCheck::CHECKS as $field) {
            $rules[$field] = $decision === 'pass'
                ? ['required', 'accepted']
                : ['sometimes', 'boolean'];
        }
        $validated = $request->validate($rules, [
            'notes.required' => 'Catatan masalah wajib diisi jika QC memilih Perlu Perbaikan.',
            'photo.image' => 'Foto QC harus berupa file gambar.',
            'photo.max' => 'Ukuran foto QC maksimal 5 MB.',
        ]);

        $existing = $order->qualityCheck;
        $photoPath = $request->hasFile('photo')
            ? \App\Services\MediaStorage::store($request->file('photo'), 'quality-control')
            : $existing?->photo_path;
        $values = [];
        foreach (OrderQualityCheck::CHECKS as $field) {
            $values[$field] = filter_var($validated[$field] ?? false, FILTER_VALIDATE_BOOLEAN);
        }
        $result = match ($validated['decision']) {
            'pass' => 'passed',
            'rework' => 'needs_rework',
            default => 'pending',
        };

        DB::transaction(function () use ($order, $validated, $values, $result, $photoPath) {
            $check = OrderQualityCheck::updateOrCreate(['order_id' => $order->id], array_merge($values, [
                'checked_by' => auth()->id(),
                'checked_at' => now(),
                'notes' => $validated['notes'] ?? null,
                'result' => $result,
                'photo_path' => $photoPath,
            ]));

            if ($result === 'passed') {
                $this->orderService->updateOrderStatus($order, 'siap_dikirim', 'Checklist QC selesai dan dinyatakan lolos.', auth()->id());
                EmployeeTask::where('order_id', $order->id)
                    ->where('task_type', 'packing_pesanan')
                    ->update(['status' => 'siap_dikirim', 'completed_at' => now()]);
                $couriers = User::where('role', 'karyawan')->where('employee_type', 'pengiriman')->where('is_active', true)->get();
                if ($couriers->isNotEmpty()) {
                    $deliveryTask = EmployeeTask::where('order_id', $order->id)->where('task_type', 'pengiriman')->first();
                    $courier = $deliveryTask?->assignee;
                    if (! $courier || ! $courier->is_active || ! $courier->isEmployeeType('pengiriman')) {
                        $courier = $couriers->first();
                        if ($deliveryTask) {
                            $deliveryTask->update(['assigned_to' => $courier->id]);
                        } else {
                            $deliveryTask = EmployeeTask::create([
                                'title' => 'Pengiriman '.$order->order_number,
                                'task_type' => 'pengiriman',
                                'assigned_to' => $courier->id,
                                'assigned_by' => auth()->id(),
                                'order_id' => $order->id,
                                'task_date' => $order->delivery_date->toDateString(),
                                'deadline_at' => Carbon::parse($order->delivery_date->toDateString().' '.$order->delivery_time, 'Asia/Jakarta'),
                                'priority' => 'tinggi',
                                'status' => 'pending',
                                'description' => "Antar ke {$order->delivery_address}. Hubungi {$order->customer_name} ({$order->customer_whatsapp}).",
                            ]);
                        }
                    }
                    $courier->notify(new CateringDatabaseNotification(
                        'Pesanan siap diambil untuk pengiriman',
                        "Pesanan {$order->order_number} telah lolos QC dan siap dikirim.",
                        'pesanan_siap_dikirim',
                        '/employee/deliveries?date='.$order->delivery_date->toDateString()
                    ));
                } else {
                    $owners = User::where('role', 'owner')->get();
                    Notification::send($owners, new CateringDatabaseNotification(
                        'Pesanan siap dikirim tanpa kurir aktif',
                        "Pesanan {$order->order_number} lolos QC, tetapi belum ada Karyawan Pengiriman aktif yang dapat ditugaskan.",
                        'pesanan_siap_dikirim',
                        '/owner/orders/'.$order->id
                    ));
                }
                AuditLog::record('order.qc_passed', "QC pesanan {$order->order_number} dinyatakan lolos", $check);
            } elseif ($result === 'needs_rework') {
                $this->orderService->returnOrderForQualityRework($order, $validated['notes'], auth()->id());
                AuditLog::record('order.qc_rework_saved', "Catatan perbaikan QC pesanan {$order->order_number} disimpan", $check);
            } else {
                AuditLog::record('order.qc_saved', "Draft pemeriksaan QC pesanan {$order->order_number} disimpan", $check);
            }
        });

        $message = match ($result) {
            'passed' => "QC pesanan {$order->order_number} lolos; pesanan siap dikirim.",
            'needs_rework' => "Pesanan {$order->order_number} dikembalikan ke dapur untuk perbaikan.",
            default => "Pemeriksaan QC pesanan {$order->order_number} tersimpan.",
        };

        return back()->with('success', $message);
    }
}
