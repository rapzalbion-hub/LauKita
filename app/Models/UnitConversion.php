<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UnitConversion extends Model
{
    protected $fillable = [
        'from_unit_id',
        'to_unit_id',
        'multiplier',
    ];

    protected $casts = [
        'multiplier' => 'decimal:6',
    ];

    public function fromUnit(): BelongsTo
    {
        return $this->belongsTo(IngredientUnit::class, 'from_unit_id');
    }

    public function toUnit(): BelongsTo
    {
        return $this->belongsTo(IngredientUnit::class, 'to_unit_id');
    }

    public static function convert(float $quantity, ?int $fromUnitId, ?int $toUnitId): float
    {
        if (! $fromUnitId || ! $toUnitId || $fromUnitId === $toUnitId) {
            return $quantity;
        }

        $direct = static::where('from_unit_id', $fromUnitId)->where('to_unit_id', $toUnitId)->first();
        if ($direct) {
            return round($quantity * (float) $direct->multiplier, 4);
        }

        $reverse = static::where('from_unit_id', $toUnitId)->where('to_unit_id', $fromUnitId)->first();
        if ($reverse && (float) $reverse->multiplier > 0) {
            return round($quantity / (float) $reverse->multiplier, 4);
        }

        return $quantity;
    }
}
