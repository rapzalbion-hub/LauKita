<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'expense_number',
        'expense_date',
        'category',
        'title',
        'amount',
        'payment_method',
        'purchase_id',
        'recorded_by',
        'proof_path',
        'notes',
    ];

    protected $casts = [
        'expense_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public static function categories(): array
    {
        return [
            'pembelian_bahan' => 'Pembelian bahan',
            'packaging' => 'Packaging',
            'transportasi' => 'Transportasi',
            'gas' => 'Gas',
            'listrik' => 'Listrik',
            'gaji' => 'Gaji',
            'operasional' => 'Operasional',
            'lainnya' => 'Lainnya',
        ];
    }

    public function purchase(): BelongsTo
    {
        return $this->belongsTo(Purchase::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
