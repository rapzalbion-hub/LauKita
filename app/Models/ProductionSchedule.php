<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProductionSchedule extends Model
{
    protected $fillable = [
        'production_date',
        'max_box_capacity',
        'booked_boxes',
        'max_tumpeng_capacity',
        'booked_tumpeng',
        'status',
        'kitchen_notes',
    ];

    protected $casts = [
        'production_date' => 'date',
        'max_box_capacity' => 'integer',
        'booked_boxes' => 'integer',
        'max_tumpeng_capacity' => 'integer',
        'booked_tumpeng' => 'integer',
    ];

    public function tasks(): HasMany
    {
        return $this->hasMany(ProductionTask::class)->orderBy('sort_order');
    }

    public function getRemainingBoxesAttribute(): int
    {
        return max(0, (int) $this->max_box_capacity - (int) $this->booked_boxes);
    }

    public function getCapacityPercentageAttribute(): float
    {
        if ((int) $this->max_box_capacity <= 0) {
            return 0.0;
        }
        return round(((int) $this->booked_boxes / (int) $this->max_box_capacity) * 100, 1);
    }

    public function getCapacityIndicatorAttribute(): string
    {
        $pct = $this->capacity_percentage;
        if ($pct >= 100 || $this->booked_boxes >= $this->max_box_capacity) {
            return 'merah';
        }
        if ($pct >= 75) {
            return 'kuning';
        }
        return 'hijau';
    }
}
