<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\UnitConversion;
use Illuminate\Support\Facades\DB;

class HppCalculationService
{
    public function recalculateProductHpp(Product $product, bool $refreshSnapshots = false): Product
    {
        return DB::transaction(function () use ($product, $refreshSnapshots) {
            $product->load('recipes.ingredient');

            $ingredientCost = 0.0;
            $packagingRecipeCost = 0.0;

            foreach ($product->recipes as $recipe) {
                $ingredient = $recipe->ingredient;
                if (! $ingredient) {
                    continue;
                }

                $basePrice = $refreshSnapshots || (float) $recipe->snapshot_unit_price <= 0
                    ? $ingredient->getEffectivePrice()
                    : (float) $recipe->snapshot_unit_price;

                $convertedQty = UnitConversion::convert(
                    (float) $recipe->quantity,
                    $recipe->ingredient_unit_id ?: $ingredient->ingredient_unit_id,
                    $ingredient->ingredient_unit_id
                );

                $subtotal = round($convertedQty * $basePrice, 2);

                $recipe->update([
                    'snapshot_unit_price' => $basePrice,
                    'subtotal_cost' => $subtotal,
                ]);

                if ($ingredient->is_packaging) {
                    $packagingRecipeCost += $subtotal;
                } else {
                    $ingredientCost += $subtotal;
                }
            }

            $packagingCost = $packagingRecipeCost > 0
                ? $packagingRecipeCost
                : (float) $product->packaging_cost;

            $additionalCost = (float) $product->additional_cost;
            $totalHpp = round($ingredientCost + $packagingCost + $additionalCost, 2);
            $profit = round((float) $product->price - $totalHpp, 2);

            $product->update([
                'packaging_cost' => $packagingCost,
                'estimated_hpp' => $totalHpp,
                'estimated_profit' => $profit,
            ]);

            return $product->fresh(['recipes.ingredient.unit', 'category']);
        });
    }

    public function syncRecipe(Product $product, array $items, float $additionalCost = 0): Product
    {
        return DB::transaction(function () use ($product, $items, $additionalCost) {
            if (! $product->uses_rice) {
                foreach ($items as $item) {
                    $ing = Ingredient::find($item['ingredient_id'] ?? null);
                    if ($ing && str_contains(strtolower($ing->name), 'beras')) {
                        throw new \InvalidArgumentException("Produk {$product->name} dikonfigurasi tanpa komponen nasi/beras.");
                    }
                }
            }

            $keepIngredientIds = [];

            foreach ($items as $item) {
                $ingredient = Ingredient::findOrFail($item['ingredient_id']);
                $qty = (float) ($item['quantity'] ?? 0);
                if ($qty <= 0) {
                    continue;
                }

                $unitId = $item['ingredient_unit_id'] ?? $ingredient->ingredient_unit_id;
                $unitPrice = isset($item['snapshot_unit_price']) && (float) $item['snapshot_unit_price'] > 0
                    ? (float) $item['snapshot_unit_price']
                    : $ingredient->getEffectivePrice();

                $convertedQty = UnitConversion::convert($qty, (int) $unitId, (int) $ingredient->ingredient_unit_id);
                $subtotal = round($convertedQty * $unitPrice, 2);

                ProductRecipe::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'ingredient_id' => $ingredient->id,
                    ],
                    [
                        'ingredient_unit_id' => $unitId,
                        'quantity' => $qty,
                        'snapshot_unit_price' => $unitPrice,
                        'subtotal_cost' => $subtotal,
                        'notes' => $item['notes'] ?? null,
                    ]
                );

                $keepIngredientIds[] = $ingredient->id;
            }

            ProductRecipe::where('product_id', $product->id)
                ->whereNotIn('ingredient_id', $keepIngredientIds)
                ->delete();

            $product->update(['additional_cost' => $additionalCost, 'recipe_is_active' => true]);

            $updated = $this->recalculateProductHpp($product, false);

            AuditLog::record(
                'recipe.updated',
                "Memperbarui resep dan HPP produk {$product->name}",
                $product
            );

            return $updated;
        });
    }

    public function getHppBreakdown(Product $product): array
    {
        $product->loadMissing('recipes.ingredient.unit');

        $bahanCost = 0.0;
        $packagingCost = 0.0;

        foreach ($product->recipes as $recipe) {
            if ($recipe->ingredient && $recipe->ingredient->is_packaging) {
                $packagingCost += (float) $recipe->subtotal_cost;
            } else {
                $bahanCost += (float) $recipe->subtotal_cost;
            }
        }

        if ($packagingCost <= 0) {
            $packagingCost = (float) $product->packaging_cost;
        }

        $additionalCost = (float) $product->additional_cost;
        $totalHpp = round($bahanCost + $packagingCost + $additionalCost, 2);
        $sellingPrice = (float) $product->price;
        $grossProfit = round($sellingPrice - $totalHpp, 2);
        $margin = $sellingPrice > 0 ? round(($grossProfit / $sellingPrice) * 100, 2) : 0.0;

        return [
            'hpp_bahan' => round($bahanCost, 2),
            'hpp_packaging' => round($packagingCost, 2),
            'hpp_tambahan' => round($additionalCost, 2),
            'hpp_total' => $totalHpp,
            'harga_jual' => $sellingPrice,
            'laba_kotor_per_unit' => $grossProfit,
            'margin_persen' => $margin,
        ];
    }
}
