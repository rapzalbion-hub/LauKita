<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\DailyIngredientChecklist;
use App\Models\Expense;
use App\Models\Ingredient;
use App\Models\Inventory;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\StockMovement;
use App\Models\UnitConversion;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function recordMovement(
        Ingredient $ingredient,
        string $movementType,
        float $quantity,
        ?float $unitCost = null,
        ?string $notes = null,
        ?string $referenceType = null,
        ?int $referenceId = null,
        ?int $actorId = null
    ): StockMovement {
        return DB::transaction(function () use (
            $ingredient,
            $movementType,
            $quantity,
            $unitCost,
            $notes,
            $referenceType,
            $referenceId,
            $actorId
        ) {
            $lockedIngredient = Ingredient::lockForUpdate()->findOrFail($ingredient->id);
            $stockBefore = (float) $lockedIngredient->current_stock;
            $effectiveCost = $unitCost !== null ? $unitCost : $lockedIngredient->getEffectivePrice();

            if ($movementType === 'in') {
                $delta = abs($quantity);
                $stockAfter = round($stockBefore + $delta, 3);
            } elseif ($movementType === 'out') {
                $delta = abs($quantity);
                if ($stockBefore < $delta) {
                    throw ValidationException::withMessages([
                        'quantity' => "Stok {$lockedIngredient->name} tidak mencukupi (Tersedia: {$stockBefore}, Diminta: {$delta}).",
                    ]);
                }
                $stockAfter = round($stockBefore - $delta, 3);
            } elseif ($movementType === 'opname') {
                $stockAfter = round(max(0.0, $quantity), 3);
                $delta = round($stockAfter - $stockBefore, 3);
            } else {
                // adjustment (+ or -)
                $delta = $quantity;
                $stockAfter = round(max(0.0, $stockBefore + $delta), 3);
            }

            $newAvgPrice = (float) $lockedIngredient->average_price;
            $newUnitPrice = (float) $lockedIngredient->unit_price;
            if ($movementType === 'in' && $unitCost !== null && $unitCost > 0) {
                $newUnitPrice = $unitCost;
                if ($stockBefore > 0 && $newAvgPrice > 0) {
                    $newAvgPrice = round((($stockBefore * $newAvgPrice) + (abs($quantity) * $unitCost)) / max(0.001, $stockAfter), 2);
                } else {
                    $newAvgPrice = round($unitCost, 2);
                }
            }

            $lockedIngredient->update([
                'current_stock' => $stockAfter,
                'unit_price' => $newUnitPrice,
                'average_price' => $newAvgPrice > 0 ? $newAvgPrice : $newUnitPrice,
                'last_purchased_at' => $movementType === 'in' ? now()->toDateString() : $lockedIngredient->last_purchased_at,
            ]);

            Inventory::updateOrCreate(
                ['ingredient_id' => $lockedIngredient->id],
                [
                    'current_stock' => $stockAfter,
                    'minimum_stock' => $lockedIngredient->minimum_stock,
                    'average_price' => $newAvgPrice > 0 ? $newAvgPrice : $newUnitPrice,
                    'last_purchased_at' => $lockedIngredient->last_purchased_at,
                    'last_opname_at' => $movementType === 'opname' ? now() : null,
                ]
            );

            $movement = StockMovement::create([
                'ingredient_id' => $lockedIngredient->id,
                'movement_type' => $movementType,
                'quantity' => $delta,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'unit_cost' => $effectiveCost,
                'reference_type' => $referenceType,
                'reference_id' => $referenceId,
                'created_by' => $actorId ?? auth()->id(),
                'notes' => $notes,
            ]);

            if ($stockAfter <= (float) $lockedIngredient->minimum_stock) {
                $owners = User::where('role', 'owner')->get();
                if ($owners->isNotEmpty()) {
                    Notification::send($owners, new CateringDatabaseNotification(
                        'Stok Bahan Menipis',
                        "Stok {$lockedIngredient->name} tersisa {$stockAfter} (minimum {$lockedIngredient->minimum_stock}).",
                        'stok_menipis',
                        '/owner/inventory'
                    ));
                }
            }

            AuditLog::record(
                "inventory.{$movementType}",
                "Pergerakan stok ({$movementType}) bahan {$lockedIngredient->name}: {$stockBefore} -> {$stockAfter}",
                $movement
            );

            return $movement->fresh('ingredient');
        });
    }

    public function recordPurchase(array $payload): Purchase
    {
        return DB::transaction(function () use ($payload) {
            $purchaseDate = $payload['purchase_date'] ?? now()->toDateString();
            $purchaseNumber = 'PUR-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4));

            $purchase = Purchase::create([
                'purchase_number' => $purchaseNumber,
                'purchase_date' => $purchaseDate,
                'supplier_id' => $payload['supplier_id'] ?? null,
                'purchased_by' => $payload['purchased_by'] ?? auth()->id(),
                'total_amount' => 0,
                'payment_method' => $payload['payment_method'] ?? 'tunai',
                'receipt_photo_path' => $payload['receipt_photo_path'] ?? null,
                'payment_proof_path' => $payload['payment_proof_path'] ?? null,
                'status' => ($payload['defer_stock_until_received'] ?? false) ? 'awaiting_receipt' : 'completed',
                'notes' => $payload['notes'] ?? null,
            ]);

            $totalAmount = 0.0;

            foreach ($payload['items'] as $itemData) {
                $ingredient = Ingredient::findOrFail($itemData['ingredient_id']);
                $qty = (float) $itemData['quantity'];
                $unitPrice = (float) $itemData['unit_price'];
                $unitId = $itemData['ingredient_unit_id'] ?? $ingredient->ingredient_unit_id;
                $subtotal = round($qty * $unitPrice, 2);

                $checklistId = $itemData['daily_ingredient_checklist_id'] ?? null;
                PurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'ingredient_id' => $ingredient->id,
                    'daily_ingredient_checklist_id' => $checklistId,
                    'ingredient_unit_id' => $unitId,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'subtotal' => $subtotal,
                ]);

                if (! ($payload['defer_stock_until_received'] ?? false)) {
                    $convertedQty = UnitConversion::convert($qty, (int) $unitId, (int) $ingredient->ingredient_unit_id);
                    $baseUnitCost = $convertedQty > 0 ? round($subtotal / $convertedQty, 2) : $unitPrice;
                    $this->recordMovement($ingredient, 'in', $convertedQty, $baseUnitCost, "Pembelian {$purchase->purchase_number}", Purchase::class, $purchase->id, $purchase->purchased_by);
                }

                $totalAmount += $subtotal;
            }

            $purchase->update(['total_amount' => round($totalAmount, 2)]);

            if ((bool) ($payload['record_as_expense'] ?? true)) {
                Expense::create([
                    'expense_number' => 'EXP-'.now()->format('YmdHis').'-'.strtoupper(Str::random(4)),
                    'expense_date' => $purchaseDate,
                    'category' => 'pembelian_bahan',
                    'title' => "Pembelian bahan {$purchase->purchase_number}",
                    'amount' => round($totalAmount, 2),
                    'payment_method' => $purchase->payment_method,
                    'purchase_id' => $purchase->id,
                    'recorded_by' => $purchase->purchased_by,
                    'proof_path' => $purchase->receipt_photo_path ?: $purchase->payment_proof_path,
                    'notes' => $purchase->notes,
                ]);
            }

            AuditLog::record(
                'purchase.created',
                "Mencatat pembelian bahan {$purchase->purchase_number} senilai Rp".number_format($totalAmount, 0, ',', '.'),
                $purchase
            );

            return $purchase->fresh(['items.ingredient.unit', 'supplier', 'buyer']);
        });
    }

    public function receivePurchase(Purchase $purchase, int $receivedBy): Purchase
    {
        return DB::transaction(function () use ($purchase, $receivedBy) {
            $locked = Purchase::with('items.ingredient')->lockForUpdate()->findOrFail($purchase->id);
            if ($locked->status !== 'awaiting_receipt') {
                throw ValidationException::withMessages(['purchase' => 'Pembelian sudah diproses atau tidak menunggu penerimaan.']);
            }

            foreach ($locked->items as $item) {
                $ingredient = $item->ingredient;
                $unitId = (int) ($item->ingredient_unit_id ?: $ingredient->ingredient_unit_id);
                $convertedQty = UnitConversion::convert((float) $item->quantity, $unitId, (int) $ingredient->ingredient_unit_id);
                $baseUnitCost = $convertedQty > 0 ? round((float) $item->subtotal / $convertedQty, 2) : (float) $item->unit_price;
                $this->recordMovement($ingredient, 'in', $convertedQty, $baseUnitCost, "Penerimaan pembelian {$locked->purchase_number}", Purchase::class, $locked->id, $receivedBy);

                if ($item->daily_ingredient_checklist_id) {
                    DailyIngredientChecklist::whereKey($item->daily_ingredient_checklist_id)
                        ->where('shopping_status', 'menunggu_penerimaan')
                        ->update(['shopping_status' => 'sudah_dibeli']);
                }
            }

            $locked->update(['status' => 'received', 'received_at' => now(), 'received_by' => $receivedBy]);
            AuditLog::record('purchase.received', "Penerimaan pembelian {$locked->purchase_number} dikonfirmasi.", $locked);

            $freshPurchase = $locked->fresh(['items.ingredient.unit', 'buyer']);
            if ($freshPurchase->buyer && (int) $freshPurchase->purchased_by !== $receivedBy) {
                $freshPurchase->buyer->notify(new CateringDatabaseNotification(
                    'Penerimaan Belanja Dikonfirmasi',
                    "Nota {$freshPurchase->purchase_number} senilai Rp" . number_format((float) $freshPurchase->total_amount, 0, ',', '.') . ' telah dikonfirmasi diterima oleh dapur.',
                    'penerimaan_dikonfirmasi',
                    '/employee/dashboard'
                ));
            }

            return $freshPurchase;
        });
    }
}
