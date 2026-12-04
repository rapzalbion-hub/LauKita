<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;
    protected function getStats(): array
    {
        $totalRevenue = Payment::where('status', 'approved')->sum('amount');
        $totalOrders  = Order::count();
        $pending      = Payment::where('status', 'pending')->count();
        $activePreorder = Product::active()->whereNotNull('preorder_deadline')
            ->where('preorder_deadline', '>', now())->count();

        return [
            Stat::make('Total Pesanan', $totalOrders)
                ->description('Semua waktu')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),

            Stat::make('Total Revenue', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Pembayaran approved')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Menunggu Verifikasi', $pending)
                ->description('Perlu ditinjau')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Preorder Aktif', $activePreorder)
                ->description('Produk preorder berjalan')
                ->descriptionIcon('heroicon-m-fire')
                ->color('danger'),
        ];
    }
}
