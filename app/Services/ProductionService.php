<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Order;
use App\Models\ProductionSchedule;
use App\Models\ProductionTask;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    public function __construct(
        protected OrderService $orderService,
        protected IngredientCalculationService $ingredientService
    ) {}

    public function getOrCreateSchedule(string $dateStr): ProductionSchedule
    {
        $date = Carbon::parse($dateStr)->toDateString();
        $schedule = $this->orderService->syncScheduleBookedCount($date);

        return $schedule->fresh('tasks.completedByUser');
    }

    public function toggleStage(ProductionTask $task, bool $completed, ?string $notes = null, ?int $userId = null): ProductionTask
    {
        return DB::transaction(function () use ($task, $completed, $notes, $userId) {
            $task->update([
                'is_completed' => $completed,
                'completed_by' => $completed ? ($userId ?? auth()->id()) : null,
                'completed_at' => $completed ? now() : null,
                'notes' => $notes ?? $task->notes,
            ]);

            $schedule = $task->schedule()->with('tasks')->first();
            if ($schedule) {
                $allCompleted = $schedule->tasks->every(fn ($t) => $t->is_completed);
                $anyCompleted = $schedule->tasks->contains(fn ($t) => $t->is_completed);

                $schedule->update([
                    'status' => $allCompleted ? 'selesai' : ($anyCompleted ? 'dalam_produksi' : 'scheduled'),
                ]);

                if ($task->stage_code === 'memasak' && $completed) {
                    Order::whereDate('delivery_date', $schedule->production_date)
                        ->whereIn('status', ['dp_diverifikasi', 'dikonfirmasi'])
                        ->update(['status' => 'dalam_produksi']);
                } elseif ($task->stage_code === 'packing' && $completed) {
                    Order::whereDate('delivery_date', $schedule->production_date)
                        ->whereIn('status', ['dalam_produksi'])
                        ->update(['status' => 'packing']);
                } elseif ($task->stage_code === 'pemeriksaan_akhir' && $completed) {
                    Order::whereDate('delivery_date', $schedule->production_date)
                        ->whereIn('status', ['dalam_produksi', 'packing'])
                        ->update(['status' => 'siap_dikirim']);
                }
            }

            AuditLog::record(
                'production.stage_updated',
                "Tahap produksi '{$task->stage_name}' ditandai " . ($completed ? 'selesai' : 'belum selesai'),
                $task
            );

            return $task->fresh(['schedule', 'completedByUser']);
        });
    }

    public function getCalendarData(string $viewMode, Carbon $anchorDate): array
    {
        $maxBoxes = (int) Setting::getValue('max_daily_box_capacity', 300);

        if ($viewMode === 'daily') {
            $start = $anchorDate->copy()->startOfDay();
            $end = $anchorDate->copy()->endOfDay();
        } elseif ($viewMode === 'weekly') {
            $start = $anchorDate->copy()->startOfWeek();
            $end = $anchorDate->copy()->endOfWeek();
        } else {
            $start = $anchorDate->copy()->startOfMonth();
            $end = $anchorDate->copy()->endOfMonth();
        }

        $orders = Order::with('items')
            ->whereBetween('delivery_date', [$start->toDateString(), $end->toDateString()])
            ->whereNotIn('status', ['dibatalkan', 'ditolak'])
            ->orderBy('delivery_date')
            ->get()
            ->groupBy(fn ($o) => $o->delivery_date->toDateString());

        $days = [];
        $cursor = $start->copy();
        while ($cursor->lte($end)) {
            $dateStr = $cursor->toDateString();
            $dayOrders = $orders->get($dateStr, collect());
            $totalBoxes = (int) $dayOrders->sum('total_boxes');
            $totalTumpeng = (int) $dayOrders->sum('total_tumpeng');
            $pct = $maxBoxes > 0 ? round(($totalBoxes / $maxBoxes) * 100, 1) : 0.0;

            $indicator = 'hijau';
            $statusLabel = 'Aman';
            if ($totalBoxes >= $maxBoxes) {
                $indicator = 'merah';
                $statusLabel = 'Penuh';
            } elseif ($pct >= 75) {
                $indicator = 'kuning';
                $statusLabel = 'Hampir penuh';
            }

            $days[$dateStr] = [
                'date' => $dateStr,
                'carbon' => $cursor->copy(),
                'orders_count' => $dayOrders->count(),
                'total_boxes' => $totalBoxes,
                'total_tumpeng' => $totalTumpeng,
                'max_boxes' => $maxBoxes,
                'percentage' => $pct,
                'indicator' => $indicator,
                'status_label' => $statusLabel,
                'orders' => $dayOrders,
            ];

            $cursor->addDay();
        }

        return [
            'view_mode' => $viewMode,
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'days' => $days,
        ];
    }
}
