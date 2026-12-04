<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms\Form;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Section::make('Detail Pesanan')->schema([
                TextEntry::make('order_number')->label('Nomor Pesanan')->copyable(),
                TextEntry::make('customer_name')->label('Pelanggan'),
                TextEntry::make('customer_whatsapp')->label('WhatsApp'),
                TextEntry::make('delivery_date')->label('Tanggal Kirim')->date('d M Y'),
                TextEntry::make('delivery_time')->label('Waktu Kirim'),
                TextEntry::make('delivery_address')->label('Alamat')->columnSpanFull(),
                TextEntry::make('status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Order::statusLabels()[$state] ?? $state),
                TextEntry::make('payment_status')
                    ->label('Status Pembayaran')
                    ->badge()
                    ->formatStateUsing(fn ($state) => Order::paymentStatusLabels()[$state] ?? $state),
                TextEntry::make('total_boxes')->label('Jumlah Box'),
                TextEntry::make('total_tumpeng')->label('Jumlah Tumpeng'),
                TextEntry::make('total_amount')->label('Total')->money('IDR'),
                TextEntry::make('paid_amount')->label('Sudah Dibayar')->money('IDR'),
                TextEntry::make('remaining_amount')->label('Sisa Pembayaran')->money('IDR'),
                TextEntry::make('notes')->label('Catatan Pelanggan')->columnSpanFull(),
                TextEntry::make('owner_notes')->label('Catatan Owner')->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Nomor Pesanan')
                    ->searchable()
                    ->copyable(),
                Tables\Columns\TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('delivery_date')
                    ->label('Tanggal Kirim')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status Pesanan')
                    ->formatStateUsing(fn ($state) => Order::statusLabels()[$state] ?? $state)
                    ->colors([
                        'success' => 'selesai',
                        'danger' => fn ($state) => in_array($state, ['dibatalkan', 'ditolak'], true),
                        'warning' => 'menunggu_dp',
                        'info' => fn ($state) => in_array($state, ['dalam_produksi', 'packing', 'siap_dikirim', 'dalam_pengiriman'], true),
                    ]),
                Tables\Columns\TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->formatStateUsing(fn ($state) => Order::paymentStatusLabels()[$state] ?? $state)
                    ->wrap(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(Order::statusLabels()),
            ])
            ->actions([Tables\Actions\ViewAction::make()])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Order::where('payment_status', 'dp_menunggu_verifikasi')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }
}
