<?php

namespace App\Http\Controllers\Kitchen;

use App\Http\Controllers\Controller;
use App\Models\DailyIngredientChecklist;
use App\Models\Order;
use App\Models\ProductionTask;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\EmployeeTask;
use App\Notifications\CateringDatabaseNotification;
use App\Services\IngredientCalculationService;
use App\Services\OrderService;
use App\Services\ProductionService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function __construct(
        protected ProductionService $productionService,
        protected IngredientCalculationService $ingredientService,
        protected OrderService $orderService
    ) {}

    public function dashboard(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $rangeEndDate = $today->copy()->addDays(7)->toDateString();
        $dateParam = $request->query('date');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isRangeMode) {
            $selectedDate = $todayDate;
            $schedule = $this->productionService->getOrCreateSchedule($todayDate);
            $recap = $this->ingredientService->calculateForDateRange($todayDate, $rangeEndDate, true);
            $periodTitle = '7 Hari Kedepan';
            $periodLabel = $today->translatedFormat('d M') . ' - ' . Carbon::parse($rangeEndDate, 'Asia/Jakarta')->translatedFormat('d M Y');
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
            'activeMenu' => 'dashboard',
        ]);
    }

    public function ingredients(Request $request)
    {
        $today = Carbon::now('Asia/Jakarta')->startOfDay();
        $todayDate = $today->toDateString();
        $rangeEndDate = $today->copy()->addDays(7)->toDateString();
        $dateParam = $request->query('date');
        $isRangeMode = empty($dateParam) || $dateParam === '7days';

        if ($isRangeMode) {
            $selectedDate = $todayDate;
            $schedule = $this->productionService->getOrCreateSchedule($todayDate);
            $recap = $this->ingredientService->calculateForDateRange($todayDate, $rangeEndDate, true);
            $periodLabel = '7 Hari Kedepan (' . $today->translatedFormat('d M') . ' - ' . Carbon::parse($rangeEndDate, 'Asia/Jakarta')->translatedFormat('d M Y') . ')';
        } else {
            try {
                $parsed = Carbon::parse($dateParam, 'Asia/Jakarta')->startOfDay();
            } catch (\Throwable) {
                $parsed = $today->copy();
            }
            $selectedDate = $parsed->toDateString();
            $schedule = $this->productionService->getOrCreateSchedule($selectedDate);
            $recap = $this->ingredientService->calculateForDate($selectedDate, true);
            $periodLabel = $parsed->translatedFormat('d M Y');
        }

        if ($request->query('export') === 'pdf') {
            $fileSuffix = $isRangeMode ? "{$todayDate}-sd-{$rangeEndDate}" : $selectedDate;
            $pdf = Pdf::loadView('pdf.ingredient-recap', ['recap' => $recap, 'schedule' => $schedule]);
            return $pdf->download("Rekap-Bahan-Dapur-{$fileSuffix}.pdf");
        }

        return view('kitchen.ingredients', [
            'date' => $isRangeMode ? '7days' : $selectedDate,
            'selectedDate' => $selectedDate,
            'todayDate' => $todayDate,
            'isRangeMode' => $isRangeMode,
            'periodLabel' => $periodLabel,
            'schedule' => $schedule,
            'recap' => $recap,
            'procurementStaff' => User::where('role', 'karyawan')->where('employee_type', 'pengadaan')->where('is_active', true)->orderBy('name')->get(),
            'activeMenu' => 'ingredients',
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
            ['assigned_to' => $buyer->id, 'order_id' => null, 'task_type' => 'belanja_bahan', 'task_date' => $checklist->production_date->toDateString(), 'title' => 'Pengadaan: ' . $checklist->ingredient?->name],
            ['assigned_by' => auth()->id(), 'deadline_at' => $checklist->production_date->copy()->subDay()->setTime(17, 0), 'priority' => 'tinggi', 'status' => 'pending', 'description' => "Beli {$checklist->shortage_quantity} {$checklist->ingredient?->unit?->symbol} untuk produksi tanggal {$checklist->production_date->format('d-m-Y')}."]
        );
        AuditLog::record('ingredient.request_approved', "Permintaan {$checklist->ingredient?->name} untuk {$checklist->production_date->format('d-m-Y')} disetujui dan ditugaskan ke {$buyer->name}", $checklist);
        $buyer->notify(new CateringDatabaseNotification('Permintaan bahan disetujui', "Beli {$checklist->shortage_quantity} {$checklist->ingredient?->unit?->symbol} {$checklist->ingredient?->name} untuk produksi {$checklist->production_date->format('d-m-Y')}.", 'pengadaan', '/employee/dashboard'));
        return back()->with('success', 'Permintaan bahan disetujui dan ditugaskan kepada Karyawan Pengadaan.');
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:dalam_produksi,packing,siap_dikirim'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $this->orderService->updateOrderStatus($order, $validated['status'], $validated['notes'] ?? 'Diperbarui dari dapur.');

        return back()->with('success', "Status produksi pesanan {$order->order_number} diperbarui.");
    }
}
