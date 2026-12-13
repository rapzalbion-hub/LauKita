<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeChangeProposal extends Model
{
    protected $fillable = [
        'product_id',
        'based_on_version_id',
        'proposed_items',
        'proposed_additional_cost',
        'reason',
        'status',
        'review_notes',
        'submitted_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'proposed_items' => 'array',
        'proposed_additional_cost' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function baseVersion(): BelongsTo
    {
        return $this->belongsTo(ProductRecipeVersion::class, 'based_on_version_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
