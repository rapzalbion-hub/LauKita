<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ingredient extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'sku',
        'name',
        'ingredient_category_id',
        'ingredient_unit_id',
        'supplier_id',
        'unit_price',
        'average_price',
        'current_stock',
        'minimum_stock',
        'is_packaging',
        'is_active',
        'last_purchased_at',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'average_price' => 'decimal:2',
        'current_stock' => 'decimal:3',
        'minimum_stock' => 'decimal:3',
        'is_packaging' => 'boolean',
        'is_active' => 'boolean',
        'last_purchased_at' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(IngredientCategory::class, 'ingredient_category_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(IngredientUnit::class, 'ingredient_unit_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function inventory(): HasOne
    {
        return $this->hasOne(Inventory::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->current_stock <= (float) $this->minimum_stock;
    }

    public function getEffectivePrice(): float
    {
        $avg = (float) $this->average_price;
        return $avg > 0 ? $avg : (float) $this->unit_price;
    }
}
