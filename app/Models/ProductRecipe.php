<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductRecipe extends Model
{
    protected $fillable = [
        'product_id',
        'ingredient_id',
        'ingredient_unit_id',
        'quantity',
        'snapshot_unit_price',
        'subtotal_cost',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'snapshot_unit_price' => 'decimal:2',
        'subtotal_cost' => 'decimal:2',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(IngredientUnit::class, 'ingredient_unit_id');
    }
}
