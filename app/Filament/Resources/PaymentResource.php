<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification as FilamentNotification;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';
    protected static ?string $navigationLabel = 'Verifikasi Bayar';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order.invoice')
                ->label('Invoice')
                ->searchable()
                ->copyable(),
            Tables\Columns\TextColumn::make('order.user.name')
                ->label('Pelanggan')
                ->searchable(),
            Tables\Columns\TextColumn::make('order.user.phone')
                ->label('No. HP'),
            Tables\Columns\TextColumn::make('payment_type')
                ->label('Tipe')
                ->formatStateUsing(fn ($state) => match($state) {
                    'dp'    => 'Down Payment',
                    'lunas' => 'Pelunasan',
                    'full'  => 'Bayar Penuh',
                    default => $state,
                }),
            Tables\Columns\TextColumn::make('amount')
                ->label('Jumlah')
                ->money('IDR')
                ->sortable(),
            Tables\Columns\ImageColumn::make('proof')
                ->label('Bukti')
                ->disk('public')
                ->height(50)
                ->width(50)
                ->defaultImageUrl(asset('images/no-payment.png')),
            Tables\Columns\BadgeColumn::make('status')
                ->label('Status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'approved',
                    'danger'  => 'rejected',
                ])
                ->formatStateUsing(fn ($state) => match($state) {
                    'pending'  => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                    default    => $state,
                }),
            Tables\Columns\TextColumn::make('created_at')
                ->label('Dikirim')
                ->dateTime('d M Y H:i')
                ->sortable(),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending'  => 'Menunggu',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak',
                ]),
        ])
        ->actions([
            // View proof image
            Tables\Actions\Action::make('view_proof')
                ->label('Lihat Bukti')
                ->icon('heroicon-o-photo')
                ->color('gray')
                ->url(fn (Payment $record) => $record->proof_url)
                ->openUrlInNewTab()
                ->visible(fn (Payment $record) => $record->proof !== null),

            // ─── APPROVE ─────────────────────────────────────────
            Tables\Actions\Action::make('approve')
                ->label('Setujui')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Setujui Pembayaran')
                ->modalDescription('Yakin ingin menyetujui pembayaran ini?')
                ->action(function (Payment $record) {
                    $record->update([
                        'status'      => 'approved',
                        'verified_by' => auth()->id(),
                        'verified_at' => now(),
                    ]);

                    $order = $record->order;

                    // Update order status
                    $newStatus = match (true) {
                        $record->payment_type === 'dp'    => 'waiting_lunas',
                        $record->payment_type === 'lunas' => 'production',
                        $record->payment_type === 'full'  => 'production',
                        default                           => 'production',
                    };
                    $order->update(['status' => $newStatus]);

                    // Notify user
                    Notification::send(
                        $order->user_id,
                        'Pembayaran Disetujui! ✅',
                        "Pembayaran untuk pesanan {$order->invoice} telah diverifikasi.",
                        route('user.orders.show', $order),
                        'check-circle'
                    );

                    FilamentNotification::make()
                        ->title('Pembayaran disetujui')
                        ->success()
                        ->send();
                })
                ->visible(fn (Payment $record) => $record->status === 'pending'),

            // ─── REJECT ──────────────────────────────────────────
            Tables\Actions\Action::make('reject')
                ->label('Tolak')
                ->icon('heroicon-o-x-circle')
                ->color('danger')
                ->form([
                    Forms\Components\Select::make('rejection_reason')
                        ->label('Alasan Penolakan')
                        ->options([
                            'Bukti pembayaran buram/tidak jelas'           => 'Bukti pembayaran buram/tidak jelas',
                            'Nominal transfer tidak sesuai'                 => 'Nominal transfer tidak sesuai',
                            'Pembayaran tidak ditemukan di rekening'        => 'Pembayaran tidak ditemukan di rekening',
                            'Bukti pembayaran sudah expired/kadaluarsa'     => 'Bukti pembayaran sudah expired/kadaluarsa',
                            'Transfer ke rekening yang salah'               => 'Transfer ke rekening yang salah',
                            'Lainnya'                                       => 'Lainnya',
                        ])
                        ->required(),
                    Forms\Components\Textarea::make('custom_reason')
                        ->label('Keterangan Tambahan')
                        ->placeholder('Tambahkan detail jika diperlukan...')
                        ->nullable(),
                ])
                ->action(function (Payment $record, array $data) {
                    $reason = $data['rejection_reason'];
                    if (!empty($data['custom_reason'])) {
                        $reason .= ' — ' . $data['custom_reason'];
                    }

                    $record->update([
                        'status'           => 'rejected',
                        'rejection_reason' => $reason,
                        'verified_by'      => auth()->id(),
                        'verified_at'      => now(),
                    ]);

                    $order = $record->order;
                    $order->update(['status' => 'waiting_payment']);

                    // Notify user
                    Notification::send(
                        $order->user_id,
                        'Pembayaran Ditolak ❌',
                        "Pembayaran untuk {$order->invoice} ditolak. Alasan: {$reason}",
                        route('user.orders.show', $order),
                        'x-circle'
                    );

                    FilamentNotification::make()
                        ->title('Pembayaran ditolak')
                        ->danger()
                        ->send();
                })
                ->visible(fn (Payment $record) => $record->status === 'pending'),

            // ─── WA REJECTION LINK ────────────────────────────────
            Tables\Actions\Action::make('wa_reject_notif')
                ->label('WA Penolakan')
                ->icon('heroicon-o-chat-bubble-left-ellipsis')
                ->color('danger')
                ->url(fn (Payment $record) =>
                    $record->order->getWhatsappRejectionUrl($record->rejection_reason ?? 'Bukti pembayaran tidak valid')
                )
                ->openUrlInNewTab()
                ->visible(fn (Payment $record) => $record->status === 'rejected'),
        ])
        ->defaultSort('created_at', 'desc')
        ->poll('30s'); // auto refresh every 30s
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Payment::where('status', 'pending')->count();
        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }
}
