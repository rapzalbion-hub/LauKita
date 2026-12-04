<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?int $sort = 2;
    protected int|string|array $columnSpan = 'full';
    protected static ?string $heading = 'Pesanan Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::latest()->limit(8))
            ->columns([
                Tables\Columns\TextColumn::make('order_number')->label('Nomor Pesanan')->copyable(),
                Tables\Columns\TextColumn::make('customer_name')->label('Pelanggan'),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->money('IDR'),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => Order::statusLabels()[$state] ?? $state)
                    ->colors([
                        'success' => 'selesai',
                        'danger' => fn ($state) => in_array($state, ['dibatalkan', 'ditolak'], true),
                        'warning' => fn ($state) => in_array($state, ['menunggu_dp', 'dp_menunggu_verifikasi'], true),
                        'info' => fn ($state) => in_array($state, ['dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman'], true),
                    ]),
                Tables\Columns\TextColumn::make('created_at')->label('Tanggal')->dateTime('d M Y H:i'),
            ])
            ->defaultSort('created_at', 'desc');
    }
}
