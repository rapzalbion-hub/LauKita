<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePurchaseRequest;
use App\Models\AuditLog;
use App\Models\EmployeeTask;
use App\Models\Ingredient;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\TaskAttachment;
use App\Services\InventoryService;
use App\Services\OrderService;
use Carbon\Carbon;
use Illuminate\Http\Request;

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
        $rangeEnd = $today->copy()->addDays(7);
        $rangeEndDate = $rangeEnd->toDateString();
        $dateParam = $request->query('date');

        $isAllDates = ($dateParam === 'all');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isAllDates || $isRangeMode) {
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
        for ($i = 0; $i <= 7; $i++) {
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
                'pending_tasks' => $dayTasks->where('status', '!=', 'selesai')->count(),
            ];
        }

        $tasksQuery = clone $baseQuery;

        if ($isRangeMode) {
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
        $completedTasks = $tasks->where('status', 'selesai')->count();
        $pendingTasks = $totalTasks - $completedTasks;

        $suppliers = Supplier::where('is_active', true)->orderBy('name')->get();
        $ingredients = Ingredient::with('unit')->where('is_active', true)->orderBy('name')->get();

        $formattedSelectedDate = Carbon::parse($selectedDate, 'Asia/Jakarta')->translatedFormat('d M Y');
        $rangeFormatted = $today->translatedFormat('d M') . ' - ' . $rangeEnd->translatedFormat('d M Y');

        if ($isRangeMode) {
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
            'filterType' => $filterType ?: 'semua',
            'date' => $dateQueryVal,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'isRangeMode' => $isRangeMode,
            'isAllDates' => $isAllDates,
            'dateLabel' => $dateLabel,
            'pageTitle' => $pageTitle,
            'dailyTaskSummary' => $dailyTaskSummary,
            'suppliers' => $suppliers,
            'ingredients' => $ingredients,
        ]);
    }

    public function updateTaskStatus(Request $request, EmployeeTask $task)
    {
        $user = auth()->user();
        if ($task->assigned_to !== $user->id && ! $user->isOwner()) {
            abort(403, 'Tugas ini bukan milik Anda.');
        }

        $newStatus = $request->input('status');
        if (! $newStatus) {
            $newStatus = $task->status === 'selesai' ? 'pending' : 'selesai';
        }

        $task->update([
            'status' => $newStatus,
            'employee_notes' => $request->input('employee_notes', $task->employee_notes),
            'completed_at' => $newStatus === 'selesai' ? now() : null,
        ]);

        if ($request->hasFile('proof_file')) {
            $file = $request->file('proof_file');
            $path = $file->store('tasks', 'public');
            TaskAttachment::create([
                'employee_task_id' => $task->id,
                'uploaded_by' => $user->id,
                'file_path' => $path,
                'file_name' => $file->getClientOriginalName(),
                'caption' => $request->input('employee_notes'),
            ]);
        }

        if ($newStatus === 'selesai' && $task->order_id) {
            $order = Order::find($task->order_id);
            if ($order) {
                if ($task->task_type === 'packing_pesanan' && in_array($order->status, ['dikonfirmasi', 'dalam_produksi'], true)) {
                    $this->orderService->updateOrderStatus($order, 'packing', "Packing diselesaikan oleh {$user->name}.", $user->id);
                } elseif ($task->task_type === 'pengiriman' && in_array($order->status, ['packing', 'siap_dikirim', 'dalam_pengiriman'], true)) {
                    $this->orderService->updateOrderStatus($order, 'selesai', "Pengiriman diselesaikan oleh {$user->name}.", $user->id);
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
                'is_completed' => $task->status === 'selesai',
                'completed_at' => $task->completed_at?->timezone('Asia/Jakarta')->format('H:i'),
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    public function storePurchase(StorePurchaseRequest $request)
    {
        $data = $request->validated();

        $receiptPath = null;
        if ($request->hasFile('receipt_photo')) {
            $receiptPath = $request->file('receipt_photo')->store('purchases/receipts', 'public');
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
        ]);

        return back()->with('success', "Nota pembelian {$purchase->purchase_number} berhasil dicatat dan stok bahan bertambah.");
    }
}
