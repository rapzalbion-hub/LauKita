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
        $totalRevenue = Payment::where('verification_status', 'verified')->sum('amount');
        $totalOrders  = Order::count();
        $pending = Payment::where('verification_status', 'pending')->count();
        $activeProducts = Product::where('is_active', true)->count();

        return [
            Stat::make('Total Pesanan', $totalOrders)
                ->description('Semua waktu')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),

            Stat::make('Pembayaran Terverifikasi', 'Rp ' . number_format($totalRevenue, 0, ',', '.'))
                ->description('Total pembayaran yang sudah diverifikasi')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),

            Stat::make('Menunggu Verifikasi', $pending)
                ->description('Perlu ditinjau')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('Produk Aktif', $activeProducts)
                ->description('Menu yang tersedia untuk dipesan')
                ->descriptionIcon('heroicon-m-cake'),
        ];
    }
}
