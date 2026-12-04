<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $fillable = [
        'refund_number',
        'order_id',
        'cancelled_at',
        'reason',
        'cancelled_by',
        'days_before_delivery',
        'dp_paid_amount',
        'refund_percentage',
        'refund_amount',
        'status',
        'refund_method',
        'proof_path',
        'processed_by',
        'processed_at',
        'notes',
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
        'days_before_delivery' => 'integer',
        'dp_paid_amount' => 'decimal:2',
        'refund_percentage' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'processed_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function cancelledByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function processedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}
