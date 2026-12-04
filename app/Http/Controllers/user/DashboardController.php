<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'active'               => Order::where('user_id', $user->id)->whereNotIn('status', ['completed','cancelled'])->count(),
            'waiting_verification' => Order::where('user_id', $user->id)->where('status', 'waiting_verification')->count(),
            'waiting_lunas'        => Order::where('user_id', $user->id)->where('status', 'waiting_lunas')->count(),
            'completed'            => Order::where('user_id', $user->id)->where('status', 'completed')->count(),
        ];

        $recentOrders = Order::with(['items.product', 'latestPayment'])
            ->where('user_id', $user->id)
            ->latest()
            ->limit(5)
            ->get();

        $notifications = $user->notifications()->limit(5)->get();

        return view('user.dashboard', compact('stats', 'recentOrders', 'notifications'));
    }
}
