<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IngredientUnit extends Model
{
    protected $fillable = [
        'name',
        'symbol',
        'is_decimal',
    ];

    protected $casts = [
        'is_decimal' => 'boolean',
    ];

    public function ingredients(): HasMany
    {
        return $this->hasMany(Ingredient::class);
    }
}
