<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeTask extends Model
{
    protected $fillable = [
        'title',
        'task_type',
        'assigned_to',
        'assigned_by',
        'order_id',
        'task_date',
        'deadline_at',
        'priority',
        'status',
        'description',
        'employee_notes',
        'completed_at',
    ];

    protected $casts = [
        'task_date' => 'date',
        'deadline_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public static function taskTypes(): array
    {
        return [
            'belanja_bahan' => 'Belanja bahan',
            'pencatatan_pembelian' => 'Pencatatan pembelian',
            'persiapan_bahan' => 'Persiapan bahan',
            'packing_pesanan' => 'Packing pesanan',
            'pengiriman' => 'Pengiriman',
            'dokumentasi' => 'Dokumentasi pesanan',
            'umum' => 'Tugas harian',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class);
    }
}
