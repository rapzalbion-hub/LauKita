<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductionTask extends Model
{
    protected $fillable = [
        'production_schedule_id',
        'stage_code',
        'stage_name',
        'sort_order',
        'is_completed',
        'completed_by',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
    ];

    public static function defaultStages(): array
    {
        return [
            ['code' => 'persiapan_bahan', 'name' => 'Persiapan bahan', 'order' => 1],
            ['code' => 'persiapan_alat', 'name' => 'Persiapan alat', 'order' => 2],
            ['code' => 'memasak', 'name' => 'Memasak', 'order' => 3],
            ['code' => 'penyusunan_box', 'name' => 'Penyusunan box', 'order' => 4],
            ['code' => 'packing', 'name' => 'Packing', 'order' => 5],
            ['code' => 'pemeriksaan_akhir', 'name' => 'Pemeriksaan akhir', 'order' => 6],
        ];
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ProductionSchedule::class, 'production_schedule_id');
    }

    public function completedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }
}
