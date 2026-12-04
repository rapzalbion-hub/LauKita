<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'product_name',
        'unit',
        'counts_toward_box_capacity',
        'quantity',
        'unit_price',
        'unit_hpp_snapshot',
        'subtotal',
        'total_hpp_snapshot',
        'recipe_snapshot',
        'item_notes',
    ];

    protected $casts = [
        'counts_toward_box_capacity' => 'boolean',
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'unit_hpp_snapshot' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'total_hpp_snapshot' => 'decimal:2',
        'recipe_snapshot' => 'array',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
