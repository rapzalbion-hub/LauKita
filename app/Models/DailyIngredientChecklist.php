<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyIngredientChecklist extends Model
{
    protected $fillable = [
        'production_date',
        'ingredient_id',
        'required_quantity',
        'available_stock',
        'shortage_quantity',
        'is_checked',
        'shopping_status',
        'assigned_buyer_id',
    ];

    protected $casts = [
        'production_date' => 'date',
        'required_quantity' => 'decimal:3',
        'available_stock' => 'decimal:3',
        'shortage_quantity' => 'decimal:3',
        'is_checked' => 'boolean',
    ];

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function assignedBuyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_buyer_id');
    }
}
