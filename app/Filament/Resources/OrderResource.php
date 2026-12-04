<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\Notification;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification as FilamentNotification;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Pesanan';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Update Status')->schema([
                Forms\Components\Select::make('status')
                    ->label('Status Pesanan')
                    ->options(Order::STATUS_LABELS)
                    ->required(),
                Forms\Components\TextInput::make('tracking_number')
                    ->label('Nomor Resi'),
                Forms\Components\TextInput::make('courier')
                    ->label('Kurir (JNE, JET, SiCepat, dll)'),
            ])->columns(3),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make('Detail Pesanan')->schema([
                Infolists\Components\TextEntry::make('invoice')->label('Invoice'),
                Infolists\Components\TextEntry::make('user.name')->label('Pelanggan'),
                Infolists\Components\TextEntry::make('user.phone')->label('No. HP'),
                Infolists\Components\TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($record) => match($record->status) {
                        'completed'            => 'success',
                        'cancelled'            => 'danger',
                        'waiting_payment'      => 'warning',
                        'waiting_verification' => 'info',
                        default                => 'gray',
                    }),
                Infolists\Components\TextEntry::make('payment_type')->label('Tipe Bayar'),
                Infolists\Components\TextEntry::make('total')
                    ->label('Total')
                    ->money('IDR'),
                Infolists\Components\TextEntry::make('dp_amount')
                    ->label('DP')
                    ->money('IDR'),
                Infolists\Components\TextEntry::make('remaining_payment')
                    ->label('Sisa Bayar')
                    ->money('IDR'),
                Infolists\Components\TextEntry::make('deadline_payment')
                    ->label('Deadline Pelunasan')
                    ->dateTime('d M Y'),
                Infolists\Components\TextEntry::make('tracking_number')->label('No. Resi'),
                Infolists\Components\TextEntry::make('courier')->label('Kurir'),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('invoice')
                ->label('Invoice')
                ->searchable()
                ->copyable(),
            Tables\Columns\TextColumn::make('user.name')
                ->label('Pelanggan')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('total')
                ->label('Total')
                ->money('IDR')
                ->sortable(),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->formatStateUsing(fn ($state) => Order::STATUS_LABELS[$state] ?? $state)
                ->colors([
                    'success' => 'completed',
                    'danger'  => 'cancelled',
                    'warning' => fn ($state) => in_array($state, ['waiting_payment', 'waiting_lunas']),
                    'info'    => 'waiting_verification',
                    'primary' => fn ($state) => in_array($state, ['production', 'packing']),
                ]),
            Tables\Columns\TextColumn::make('payment_type')
                ->label('Tipe')
                ->formatStateUsing(fn ($state) => strtoupper($state)),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Tanggal')
                ->dateTime('d M Y')
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->label('Status')
                ->options(Order::STATUS_LABELS),
            Tables\Filters\SelectFilter::make('payment_type')
                ->label('Tipe Bayar')
                ->options(['full' => 'Full', 'dp' => 'DP']),
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make()
                ->after(function (Order $record) {
                    // Notify user on ship
                    if ($record->status === 'shipped') {
                        Notification::send(
                            $record->user_id,
                            'Pesananmu Dikirim!',
                            "Pesanan {$record->invoice} sedang dalam perjalanan. No. Resi: {$record->tracking_number}",
                            route('user.orders.show', $record)
                        );
                    }
                    if ($record->status === 'completed') {
                        Notification::send(
                            $record->user_id,
                            'Pesanan Selesai',
                            "Pesanan {$record->invoice} telah selesai. Terima kasih!",
                        );
                    }
                }),

            // ─── WA Reminder Button ───────────────────────────────
            Tables\Actions\Action::make('wa_reminder')
                ->label('Kirim Reminder WA')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('success')
                ->url(fn (Order $record): string => $record->getWhatsappReminderUrl())
                ->openUrlInNewTab()
                ->visible(fn (Order $record) => $record->status === 'waiting_lunas'),

            // ─── WA Rejection Button ──────────────────────────────
            Tables\Actions\Action::make('wa_rejection')
                ->label('Kirim WA Penolakan')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('danger')
                ->form([
                    Forms\Components\Textarea::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->required()
                        ->placeholder('Contoh: Bukti pembayaran tidak jelas / nominal tidak sesuai'),
                ])
                ->action(function (Order $record, array $data) {
                    $url = $record->getWhatsappRejectionUrl($data['rejection_reason']);
                    FilamentNotification::make()
                        ->title('Link WA siap!')
                        ->body('Buka tab baru untuk mengirim pesan.')
                        ->success()
                        ->send();
                    // Redirect will be handled by returning URL
                })
                ->url(function (Order $record) {
                    $lastPayment = $record->payments()->where('status', 'rejected')->latest()->first();
                    return $lastPayment
                        ? $record->getWhatsappRejectionUrl($lastPayment->rejection_reason ?? 'Bukti pembayaran tidak valid')
                        : null;
                })
                ->openUrlInNewTab()
                ->visible(fn (Order $record) => $record->payments()->where('status', 'rejected')->exists()),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
            ]),
        ])
        ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrders::route('/'),
            'view'   => Pages\ViewOrder::route('/{record}'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) Order::where('status', 'waiting_verification')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }
}
