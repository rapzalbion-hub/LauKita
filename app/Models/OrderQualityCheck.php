<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderQualityCheck extends Model
{
    protected $fillable = ['order_id', 'checked_by', 'quantity_matches', 'package_matches', 'food_complete', 'packaging_clean', 'no_damaged_or_missing_food', 'notes', 'checked_at', 'result', 'photo_path'];
    protected $casts = ['quantity_matches' => 'boolean', 'package_matches' => 'boolean', 'food_complete' => 'boolean', 'packaging_clean' => 'boolean', 'no_damaged_or_missing_food' => 'boolean', 'checked_at' => 'datetime'];
    public const CHECKS = ['quantity_matches', 'package_matches', 'food_complete', 'packaging_clean', 'no_damaged_or_missing_food'];
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
    public function checkedBy(): BelongsTo { return $this->belongsTo(User::class, 'checked_by'); }
}
