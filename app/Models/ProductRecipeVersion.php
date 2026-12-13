<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRecipeVersion extends Model
{
    protected $fillable = [
        'product_id',
        'version_number',
        'snapshot',
        'status',
        'change_reason',
        'created_by',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'approved_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
