<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\DailyIngredientChecklist;
use App\Models\EmployeeTask;
use App\Models\Ingredient;
use App\Models\IngredientUnit;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductRecipe;
use App\Models\UnitConversion;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class IngredientCalculationService
{
    public function calculateForDate(string $productionDateStr, bool $onlyConfirmed = true): array
    {
        $date = Carbon::parse($productionDateStr)->toDateString();

        $ordersQuery = Order::with(['items.product.recipes.ingredient.unit', 'items.product.recipes.unit'])
            ->whereDate('delivery_date', $date);

        if ($onlyConfirmed) {
            $ordersQuery->whereIn('status', self::CONFIRMED_STATUSES)->whereNotNull('confirmed_at');
        } else {
            $ordersQuery->whereNotIn('status', ['dibatalkan', 'ditolak']);
        }

        $orders = $ordersQuery->get();

        $totalBoxes = (int) $orders->sum('total_boxes');
        $totalTumpeng = (int) $orders->sum('total_tumpeng');
        $totalOrders = $orders->count();

        $productSummary = [];
        $ingredientTotals = [];
        $recipeBreakdown = [];
        $ingredientCache = [];

        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }

                $pKey = $product->id;
                if (! isset($productSummary[$pKey])) {
                    $productSummary[$pKey] = [
                        'product_id' => $product->id,
                        'code' => $product->code,
                        'name' => $product->name,
                        'unit' => $product->unit,
                        'counts_toward_box_capacity' => (bool) $product->counts_toward_box_capacity,
                        'quantity' => 0,
                    ];
                }
                $productSummary[$pKey]['quantity'] += (int) $item->quantity;

                foreach ($this->recipeInputs($order, $item, $ingredientCache) as $recipe) {
                    $ingredient = $recipe['ingredient'];
                    if (! $ingredient) {
                        continue;
                    }

                    $convertedPerUnit = UnitConversion::convert(
                        (float) $recipe['quantity'],
                        $recipe['ingredient_unit_id'] ?: $ingredient->ingredient_unit_id,
                        $ingredient->ingredient_unit_id
                    );

                    $needed = round($convertedPerUnit * (int) $item->quantity, 3);
                    $ingId = $ingredient->id;

                    if (! isset($ingredientTotals[$ingId])) {
                        $ingredientTotals[$ingId] = [
                            'ingredient_id' => $ingredient->id,
                            'sku' => $ingredient->sku,
                            'name' => $ingredient->name,
                            'unit' => $ingredient->unit?->symbol ?? 'unit',
                            'unit_name' => $ingredient->unit?->name ?? 'Unit',
                            'is_decimal' => (bool) ($ingredient->unit?->is_decimal ?? true),
                            'required_quantity' => 0.0,
                            'available_stock' => round((float) $ingredient->current_stock, 3),
                            'unit_price' => $ingredient->getEffectivePrice(),
                        ];
                    }

                    $ingredientTotals[$ingId]['required_quantity'] = round(
                        $ingredientTotals[$ingId]['required_quantity'] + $needed,
                        3
                    );
                    $recipeBreakdown[$ingId][$pKey] ??= [
                        'product_id' => $product->id,
                        'product_name' => $item->product_name ?: $product->name,
                        'product_unit' => $product->unit,
                        'quantity' => 0,
                        'recipe_per_unit' => $convertedPerUnit,
                        'recipe_unit' => $ingredient->unit?->symbol ?? 'unit',
                        'required_quantity' => 0.0,
                        'order_ids' => [],
                    ];
                    $recipeBreakdown[$ingId][$pKey]['quantity'] += (int) $item->quantity;
                    $recipeBreakdown[$ingId][$pKey]['required_quantity'] = round($recipeBreakdown[$ingId][$pKey]['required_quantity'] + $needed, 3);
                    $recipeBreakdown[$ingId][$pKey]['order_ids'][$order->id] = true;
                }
            }
        }

        $existingChecklists = DailyIngredientChecklist::with('assignedBuyer')
            ->whereDate('production_date', $date)
            ->get()
            ->keyBy('ingredient_id');

        $requirements = [];
        foreach ($ingredientTotals as $ingId => $row) {
            $required = (float) $row['required_quantity'];
            $available = (float) $row['available_stock'];
            $shortage = max(0.0, round($required - $available, 3));
            $status = $shortage > 0 ? 'perlu_dibeli' : 'tersedia';

            $checklist = $existingChecklists->get($ingId);
            if (! $checklist) {
                $checklist = DailyIngredientChecklist::updateOrCreate(
                    [
                        'production_date' => $date,
                        'ingredient_id' => $ingId,
                    ],
                    [
                        'required_quantity' => $required,
                        'available_stock' => $available,
                        'shortage_quantity' => $shortage,
                        'shopping_status' => $status,
                    ]
                );
            } else {
                $checklist->update([
                    'required_quantity' => $required,
                    'available_stock' => $available,
                    'shortage_quantity' => $shortage,
                    'shopping_status' => $checklist->shopping_status === 'sudah_dibeli' && $shortage <= 0
                        ? 'tersedia'
                        : ($shortage > 0 && $checklist->shopping_status === 'tersedia' ? 'perlu_dibeli' : $checklist->shopping_status),
                ]);
            }

            $requirements[] = [
                'checklist_id' => $checklist->id,
                'ingredient_id' => $ingId,
                'sku' => $row['sku'],
                'name' => $row['name'],
                'unit' => $row['unit'],
                'is_decimal' => $row['is_decimal'],
                'required_quantity' => $required,
                'available_stock' => $available,
                'shortage_quantity' => $shortage,
                'status' => $shortage > 0 ? 'perlu_dibeli' : 'tersedia',
                'status_label' => $shortage > 0 ? 'Perlu dibeli' : 'Tersedia',
                'shopping_status' => $checklist->shopping_status,
                'approval_status' => $checklist->approval_status,
                'is_checked' => (bool) $checklist->is_checked,
                'assigned_buyer_id' => $checklist->assigned_buyer_id,
                'assigned_buyer_name' => $checklist->assignedBuyer?->name,
                'estimated_purchase_cost' => round($shortage * $row['unit_price'], 2),
                'recipe_breakdown' => array_map(function ($use) {
                    $use['orders_count'] = count($use['order_ids']);
                    unset($use['order_ids']);

                    return $use;
                }, array_values($recipeBreakdown[$ingId] ?? [])),
            ];
        }

        return [
            'production_date' => $date,
            'total_orders' => $totalOrders,
            'total_boxes' => $totalBoxes,
            'total_tumpeng' => $totalTumpeng,
            'orders' => $orders,
            'product_summary' => array_values($productSummary),
            'ingredients' => array_values($requirements),
        ];
    }

    private const CONFIRMED_STATUSES = [
        'dp_diverifikasi', 'dikonfirmasi', 'dalam_produksi', 'packing',
        'siap_dikirim', 'dalam_pengiriman', 'terkirim', 'selesai',
    ];

    public function calculateForDateRange(string $startDateStr, string $endDateStr, bool $onlyConfirmed = true): array
    {
        $startDate = Carbon::parse($startDateStr, 'Asia/Jakarta')->toDateString();
        $endDate = Carbon::parse($endDateStr, 'Asia/Jakarta')->toDateString();

        $ordersQuery = Order::with(['items.product.recipes.ingredient.unit', 'items.product.recipes.unit'])
            ->whereDate('delivery_date', '>=', $startDate)
            ->whereDate('delivery_date', '<=', $endDate);

        if ($onlyConfirmed) {
            $ordersQuery->whereIn('status', self::CONFIRMED_STATUSES)->whereNotNull('confirmed_at');
        } else {
            $ordersQuery->whereNotIn('status', ['dibatalkan', 'ditolak']);
        }

        $orders = $ordersQuery->orderBy('delivery_date')->orderBy('delivery_time')->get();

        $totalBoxes = (int) $orders->sum('total_boxes');
        $totalTumpeng = (int) $orders->sum('total_tumpeng');
        $totalOrders = $orders->count();

        $productSummary = [];
        $ingredientTotals = [];
        $recipeBreakdown = [];
        $dailyBreakdown = [];
        $ingredientCache = [];

        $cursor = Carbon::parse($startDate, 'Asia/Jakarta');
        $endCursor = Carbon::parse($endDate, 'Asia/Jakarta');
        while ($cursor->lte($endCursor)) {
            $dKey = $cursor->toDateString();
            $dailyBreakdown[$dKey] = [
                'date' => $dKey,
                'label' => $cursor->translatedFormat('D, d M'),
                'orders_count' => 0,
                'total_boxes' => 0,
                'total_tumpeng' => 0,
                'ingredients' => [],
            ];
            $cursor->addDay();
        }

        foreach ($orders as $order) {
            $dKey = $order->delivery_date->toDateString();
            if (isset($dailyBreakdown[$dKey])) {
                $dailyBreakdown[$dKey]['orders_count']++;
                $dailyBreakdown[$dKey]['total_boxes'] += (int) $order->total_boxes;
                $dailyBreakdown[$dKey]['total_tumpeng'] += (int) $order->total_tumpeng;
            }

            foreach ($order->items as $item) {
                $product = $item->product;
                if (! $product) {
                    continue;
                }

                $pKey = $product->id;
                if (! isset($productSummary[$pKey])) {
                    $productSummary[$pKey] = [
                        'product_id' => $product->id,
                        'code' => $product->code,
                        'name' => $product->name,
                        'unit' => $product->unit,
                        'counts_toward_box_capacity' => (bool) $product->counts_toward_box_capacity,
                        'quantity' => 0,
                    ];
                }
                $productSummary[$pKey]['quantity'] += (int) $item->quantity;

                foreach ($this->recipeInputs($order, $item, $ingredientCache) as $recipe) {
                    $ingredient = $recipe['ingredient'];
                    if (! $ingredient) {
                        continue;
                    }

                    $convertedPerUnit = UnitConversion::convert(
                        (float) $recipe['quantity'],
                        $recipe['ingredient_unit_id'] ?: $ingredient->ingredient_unit_id,
                        $ingredient->ingredient_unit_id
                    );

                    $needed = round($convertedPerUnit * (int) $item->quantity, 3);
                    $ingId = $ingredient->id;

                    if (! isset($ingredientTotals[$ingId])) {
                        $ingredientTotals[$ingId] = [
                            'ingredient_id' => $ingredient->id,
                            'sku' => $ingredient->sku,
                            'name' => $ingredient->name,
                            'unit' => $ingredient->unit?->symbol ?? 'unit',
                            'unit_name' => $ingredient->unit?->name ?? 'Unit',
                            'is_decimal' => (bool) ($ingredient->unit?->is_decimal ?? true),
                            'required_quantity' => 0.0,
                            'available_stock' => round((float) $ingredient->current_stock, 3),
                            'unit_price' => $ingredient->getEffectivePrice(),
                        ];
                    }

                    $ingredientTotals[$ingId]['required_quantity'] = round(
                        $ingredientTotals[$ingId]['required_quantity'] + $needed,
                        3
                    );
                    $recipeBreakdown[$ingId][$pKey] ??= [
                        'product_id' => $product->id,
                        'product_name' => $item->product_name ?: $product->name,
                        'product_unit' => $product->unit,
                        'quantity' => 0,
                        'recipe_per_unit' => $convertedPerUnit,
                        'recipe_unit' => $ingredient->unit?->symbol ?? 'unit',
                        'required_quantity' => 0.0,
                        'order_ids' => [],
                    ];
                    $recipeBreakdown[$ingId][$pKey]['quantity'] += (int) $item->quantity;
                    $recipeBreakdown[$ingId][$pKey]['required_quantity'] = round($recipeBreakdown[$ingId][$pKey]['required_quantity'] + $needed, 3);
                    $recipeBreakdown[$ingId][$pKey]['order_ids'][$order->id] = true;
                    if (isset($dailyBreakdown[$dKey])) {
                        $dailyBreakdown[$dKey]['ingredients'][$ingId] ??= [
                            'ingredient_id' => $ingId,
                            'name' => $ingredient->name,
                            'unit' => $ingredient->unit?->symbol ?? 'unit',
                            'required_quantity' => 0.0,
                        ];
                        $dailyBreakdown[$dKey]['ingredients'][$ingId]['required_quantity'] = round($dailyBreakdown[$dKey]['ingredients'][$ingId]['required_quantity'] + $needed, 3);
                    }
                }
            }
        }

        $requirements = [];
        foreach ($ingredientTotals as $ingId => $row) {
            $required = (float) $row['required_quantity'];
            $available = (float) $row['available_stock'];
            $shortage = max(0.0, round($required - $available, 3));
            $status = $shortage > 0 ? 'perlu_dibeli' : 'tersedia';

            $requirements[] = [
                'checklist_id' => null,
                'ingredient_id' => $ingId,
                'sku' => $row['sku'],
                'name' => $row['name'],
                'unit' => $row['unit'],
                'is_decimal' => $row['is_decimal'],
                'required_quantity' => $required,
                'available_stock' => $available,
                'shortage_quantity' => $shortage,
                'status' => $status,
                'status_label' => $shortage > 0 ? 'Perlu dibeli' : 'Tersedia',
                'shopping_status' => $status,
                'is_checked' => false,
                'assigned_buyer_id' => null,
                'assigned_buyer_name' => null,
                'estimated_purchase_cost' => round($shortage * $row['unit_price'], 2),
                'recipe_breakdown' => array_map(function ($use) {
                    $use['orders_count'] = count($use['order_ids']);
                    unset($use['order_ids']);

                    return $use;
                }, array_values($recipeBreakdown[$ingId] ?? [])),
            ];
        }

        return [
            'production_date' => "{$startDate} s/d {$endDate}",
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_orders' => $totalOrders,
            'total_boxes' => $totalBoxes,
            'total_tumpeng' => $totalTumpeng,
            'orders' => $orders,
            'product_summary' => array_values($productSummary),
            'ingredients' => array_values($requirements),
            'daily_breakdown' => array_map(function ($day) {
                $day['ingredients'] = array_values($day['ingredients']);

                return $day;
            }, array_values($dailyBreakdown)),
        ];
    }

    public function assignShoppingTask(string $productionDateStr, int $employeeId, ?string $notes = null): EmployeeTask
    {
        $recap = $this->calculateForDate($productionDateStr, false);
        $shortages = collect($recap['ingredients'])->where('shortage_quantity', '>', 0);

        return DB::transaction(function () use ($productionDateStr, $employeeId, $notes, $shortages) {
            $date = Carbon::parse($productionDateStr)->toDateString();

            DailyIngredientChecklist::whereDate('production_date', $date)
                ->where('shortage_quantity', '>', 0)
                ->update([
                    'assigned_buyer_id' => $employeeId,
                    'shopping_status' => 'ditugaskan_belanja',
                ]);

            $listText = $shortages->map(fn ($i) => "{$i['name']}: {$i['shortage_quantity']} {$i['unit']}")->implode(', ');

            $task = EmployeeTask::create([
                'title' => "Belanja bahan produksi tanggal {$date}",
                'task_type' => 'belanja_bahan',
                'assigned_to' => $employeeId,
                'assigned_by' => auth()->id(),
                'task_date' => $date,
                'deadline_at' => Carbon::parse($date)->subDay()->setTime(16, 0),
                'priority' => 'tinggi',
                'status' => 'pending',
                'description' => $notes ?: ($listText ? "Daftar kekurangan bahan: {$listText}" : "Belanja kebutuhan dapur untuk produksi {$date}."),
            ]);

            AuditLog::record(
                'production.shopping_assigned',
                "Menugaskan belanja bahan tanggal {$date} kepada karyawan ID {$employeeId}",
                $task
            );

            return $task;
        });
    }

    private function recipeInputs(Order $order, OrderItem $item, array &$ingredientCache): array
    {
        $isPastProduction = $order->delivery_date->toDateString() < Carbon::now('Asia/Jakarta')->toDateString();
        $snapshot = $item->recipe_snapshot;

        if ($isPastProduction && is_array($snapshot) && $snapshot !== []) {
            $rows = [];
            foreach ($snapshot as $snapshotItem) {
                $ingredientId = (int) ($snapshotItem['ingredient_id'] ?? 0);
                if ($ingredientId <= 0) {
                    continue;
                }

                if (! array_key_exists($ingredientId, $ingredientCache)) {
                    $ingredientCache[$ingredientId] = Ingredient::with('unit')->find($ingredientId);
                }
                $ingredient = $ingredientCache[$ingredientId];
                if (! $ingredient) {
                    continue;
                }

                $unitId = $snapshotItem['ingredient_unit_id'] ?? null;
                if (! $unitId && ! empty($snapshotItem['unit'])) {
                    $unitId = IngredientUnit::where('symbol', $snapshotItem['unit'])->value('id');
                }

                $rows[] = [
                    'ingredient' => $ingredient,
                    'quantity' => (float) ($snapshotItem['quantity'] ?? 0),
                    'ingredient_unit_id' => $unitId ? (int) $unitId : null,
                ];
            }

            return $rows;
        }

        return $item->product?->recipes?->map(fn (ProductRecipe $recipe) => [
            'ingredient' => $recipe->ingredient,
            'quantity' => (float) $recipe->quantity,
            'ingredient_unit_id' => $recipe->ingredient_unit_id,
        ])->filter(fn ($recipe) => $recipe['ingredient'] !== null)->values()->all() ?? [];
    }
}
