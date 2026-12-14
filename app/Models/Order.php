<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_id',
        'delivery_area_id',
        'customer_name',
        'customer_whatsapp',
        'customer_email',
        'delivery_address',
        'delivery_area_name',
        'delivery_date',
        'delivery_time',
        'total_boxes',
        'total_tumpeng',
        'subtotal',
        'shipping_fee',
        'total_amount',
        'dp_percentage',
        'dp_amount',
        'paid_amount',
        'refunded_amount',
        'remaining_amount',
        'total_hpp_snapshot',
        'status',
        'payment_status',
        'notes',
        'owner_notes',
        'confirmed_at',
        'cancelled_at',
        'cancelled_by',
        'cancellation_reason',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'total_boxes' => 'integer',
        'total_tumpeng' => 'integer',
        'subtotal' => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'dp_percentage' => 'decimal:2',
        'dp_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'total_hpp_snapshot' => 'decimal:2',
        'confirmed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public static function statusLabels(): array
    {
        return [
            'pesanan_dibuat' => 'Pesanan dibuat',
            'menunggu_dp' => 'Menunggu DP',
            'dp_diverifikasi' => 'Dikonfirmasi (Siap Masak)',
            'dikonfirmasi' => 'Pesanan dikonfirmasi',
            'dalam_produksi' => 'Dalam produksi',
            'packing' => 'Packing',
            'siap_dikirim' => 'Siap dikirim',
            'dalam_pengiriman' => 'Dalam pengiriman',
            'terkirim' => 'Terkirim, menunggu pelunasan',
            'pengiriman_bermasalah' => 'Pengiriman bermasalah',
            'qc_perlu_perbaikan' => 'Dikembalikan untuk perbaikan QC',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            'ditolak' => 'Ditolak',
        ];
    }

    public static function paymentStatusLabels(): array
    {
        return [
            'belum_bayar' => 'Belum bayar',
            'dp_menunggu_verifikasi' => 'DP menunggu verifikasi',
            'menunggu_pelunasan' => 'Menunggu pelunasan',
            'dp_terverifikasi' => 'DP terverifikasi',
            'sebagian_dibayar' => 'Sebagian dibayar',
            'lunas' => 'Lunas',
            'refund_sebagian' => 'Refund sebagian',
            'refund_penuh' => 'Refund penuh',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return static::statusLabels()[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function getPaymentStatusLabelAttribute(): string
    {
        return static::paymentStatusLabels()[$this->payment_status] ?? ucfirst(str_replace('_', ' ', $this->payment_status));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function deliveryArea(): BelongsTo
    {
        return $this->belongsTo(DeliveryArea::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('created_at');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('transaction_date');
    }

    public function refund(): HasOne
    {
        return $this->hasOne(Refund::class);
    }

    public function qualityCheck(): HasOne
    {
        return $this->hasOne(OrderQualityCheck::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function isCountedInProduction(): bool
    {
        return ! in_array($this->status, ['dibatalkan', 'ditolak'], true);
    }

    public function isConfirmedForIngredients(): bool
    {
        return in_array($this->status, [
            'dp_diverifikasi',
            'dikonfirmasi',
            'dalam_produksi',
            'packing',
            'siap_dikirim',
            'dalam_pengiriman',
            'selesai',
        ], true);
    }
}
