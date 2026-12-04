<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryArea extends Model
{
    protected $fillable = [
        'name',
        'shipping_fee',
        'free_shipping_min_boxes',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'shipping_fee' => 'decimal:2',
        'free_shipping_min_boxes' => 'integer',
        'is_active' => 'boolean',
    ];
}
