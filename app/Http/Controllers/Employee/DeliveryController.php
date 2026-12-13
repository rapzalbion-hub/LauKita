<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\EmployeeTask;
use Illuminate\Http\Request;

class DeliveryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = EmployeeTask::with([
            'order.items.product',
            'order.statusHistories.changedByUser',
            'attachments.uploader',
            'assignee',
        ])->where('task_type', 'pengiriman');

        if (! $user->isOwner()) {
            $query->where('assigned_to', $user->id);
        }

        $statsQuery = clone $query;

        $statusFilter = $request->query('status');
        if ($statusFilter === 'pending') {
            $query->whereIn('status', ['pending', 'dalam_proses']);
        } elseif ($statusFilter === 'terkirim') {
            $query->whereIn('status', ['terkirim', 'selesai']);
        } elseif (in_array($statusFilter, ['dalam_perjalanan', 'bermasalah'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($date = $request->query('date')) {
            $validatedDate = validator(['date' => $date], ['date' => ['required', 'date_format:Y-m-d']])->validated()['date'];
            $query->whereDate('task_date', $validatedDate);
        }

        $stats = [
            'total' => (clone $statsQuery)->count(),
            'waiting' => (clone $statsQuery)->whereIn('status', ['pending', 'dalam_proses'])->count(),
            'in_transit' => (clone $statsQuery)->where('status', 'dalam_perjalanan')->count(),
            'delivered' => (clone $statsQuery)->whereIn('status', ['terkirim', 'selesai'])->count(),
            'problems' => (clone $statsQuery)->where('status', 'bermasalah')->count(),
        ];

        $tasks = $query
            ->orderByRaw("CASE WHEN status = 'dalam_perjalanan' THEN 0 WHEN status IN ('pending', 'dalam_proses', 'bermasalah') THEN 1 ELSE 2 END")
            ->orderBy('task_date')
            ->orderBy('deadline_at')
            ->paginate(12)
            ->withQueryString();

        $todayDate = now('Asia/Jakarta')->toDateString();

        return view('employee.deliveries.index', compact('tasks', 'stats', 'todayDate'));
    }
}
