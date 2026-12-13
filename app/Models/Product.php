<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'product_category_id',
        'code',
        'name',
        'slug',
        'price',
        'description',
        'contents_list',
        'photo_path',
        'is_active',
        'is_featured',
        'min_order',
        'unit',
        'capacity_people',
        'counts_toward_box_capacity',
        'uses_rice',
        'recipe_is_active',
        'packaging_cost',
        'additional_cost',
        'estimated_hpp',
        'estimated_profit',
        'custom_lead_time_days',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'contents_list' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'min_order' => 'integer',
        'capacity_people' => 'integer',
        'counts_toward_box_capacity' => 'boolean',
        'uses_rice' => 'boolean',
        'recipe_is_active' => 'boolean',
        'packaging_cost' => 'decimal:2',
        'additional_cost' => 'decimal:2',
        'estimated_hpp' => 'decimal:2',
        'estimated_profit' => 'decimal:2',
        'custom_lead_time_days' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    public function recipes(): HasMany
    {
        return $this->hasMany(ProductRecipe::class);
    }

    public function recipeVersions(): HasMany
    {
        return $this->hasMany(ProductRecipeVersion::class)->orderByDesc('version_number');
    }

    public function recipeProposals(): HasMany
    {
        return $this->hasMany(RecipeChangeProposal::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getMarginPercentageAttribute(): float
    {
        $price = (float) $this->price;
        if ($price <= 0) {
            return 0.0;
        }

        return round(((float) $this->estimated_profit / $price) * 100, 1);
    }
}
