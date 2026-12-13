<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Ingredient;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductRecipe;
use App\Models\ProductRecipeVersion;
use App\Models\RecipeChangeProposal;
use App\Models\UnitConversion;
use App\Models\User;
use App\Notifications\CateringDatabaseNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;

class RecipeManagementService
{
    public function __construct(private HppCalculationService $hppService) {}

    public function ensureBaselineVersion(Product $product): ?ProductRecipeVersion
    {
        return DB::transaction(function () use ($product) {
            $lockedProduct = Product::with('recipes')->lockForUpdate()->findOrFail($product->id);

            return $this->ensureBaseline($lockedProduct);
        });
    }

    public function saveByOwner(Product $product, array $items, float $additionalCost, string $reason, int $ownerId): ProductRecipeVersion
    {
        return DB::transaction(function () use ($product, $items, $additionalCost, $reason, $ownerId) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            $this->assertNoPendingProposals($lockedProduct);
            $this->assertRecipeItems($lockedProduct, $items);
            $this->ensureBaseline($lockedProduct);
            $this->hppService->syncRecipe($lockedProduct, $items, $additionalCost);
            $lockedProduct->update(['recipe_is_active' => true]);

            $version = $this->createVersion($lockedProduct, $reason, $ownerId, $ownerId, 'active');
            AuditLog::record('recipe.owner_version_created', "Owner menerbitkan resep {$lockedProduct->name} versi {$version->version_number}.", $version);

            return $version;
        });
    }

    public function submitProposal(Product $product, array $items, float $additionalCost, string $reason, User $chef): RecipeChangeProposal
    {
        return DB::transaction(function () use ($product, $items, $additionalCost, $reason, $chef) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            $this->assertRecipeItems($lockedProduct, $items);
            if (RecipeChangeProposal::where('product_id', $lockedProduct->id)->where('status', 'pending')->exists()) {
                throw ValidationException::withMessages(['recipe' => 'Masih ada usulan resep yang menunggu keputusan Owner untuk produk ini.']);
            }

            $baseVersion = $this->ensureBaseline($lockedProduct);
            $normalizedItems = collect($items)
                ->filter(fn ($item) => (float) ($item['quantity'] ?? 0) > 0)
                ->map(fn ($item) => [
                    'ingredient_id' => (int) $item['ingredient_id'],
                    'ingredient_unit_id' => isset($item['ingredient_unit_id']) ? (int) $item['ingredient_unit_id'] : null,
                    'quantity' => (float) $item['quantity'],
                    'notes' => $item['notes'] ?? null,
                ])->values()->all();

            if ($normalizedItems === []) {
                throw ValidationException::withMessages(['items' => 'Usulan resep harus memiliki minimal satu bahan dengan takaran di atas nol.']);
            }

            $proposal = RecipeChangeProposal::create([
                'product_id' => $lockedProduct->id,
                'based_on_version_id' => $baseVersion?->id,
                'proposed_items' => $normalizedItems,
                'proposed_additional_cost' => $additionalCost,
                'reason' => $reason,
                'status' => 'pending',
                'submitted_by' => $chef->id,
            ]);

            $owners = User::where('role', 'owner')->where('is_active', true)->get();
            Notification::send($owners, new CateringDatabaseNotification(
                'Usulan perubahan resep',
                "{$chef->name} mengusulkan resep {$lockedProduct->name}.",
                'usulan_resep',
                '/owner/recipes?product_id='.$lockedProduct->id
            ));
            AuditLog::record('recipe.proposal_submitted', "{$chef->name} mengusulkan perubahan resep {$lockedProduct->name}.", $proposal);

            return $proposal;
        });
    }

    public function reviewProposal(RecipeChangeProposal $proposal, User $owner, bool $approve, ?string $reviewNotes = null): RecipeChangeProposal
    {
        return DB::transaction(function () use ($proposal, $owner, $approve, $reviewNotes) {
            $lockedProposal = RecipeChangeProposal::query()->lockForUpdate()->findOrFail($proposal->id);
            if ($lockedProposal->status !== 'pending') {
                throw ValidationException::withMessages(['proposal' => 'Usulan ini sudah pernah ditinjau.']);
            }

            $product = Product::query()->lockForUpdate()->findOrFail($lockedProposal->product_id);
            if ($approve) {
                $this->assertRecipeItems($product, $lockedProposal->proposed_items);
                $latest = ProductRecipeVersion::where('product_id', $product->id)->orderByDesc('version_number')->first();
                if ($latest?->id !== $lockedProposal->based_on_version_id) {
                    throw ValidationException::withMessages(['proposal' => 'Resep aktif berubah setelah usulan dibuat. Minta Juru Masak mengirim usulan terbaru.']);
                }

                $this->hppService->syncRecipe($product, $lockedProposal->proposed_items, (float) $lockedProposal->proposed_additional_cost);
                $product->update(['recipe_is_active' => true]);
                $version = $this->createVersion($product, $lockedProposal->reason, $lockedProposal->submitted_by, $owner->id, 'active');
                $lockedProposal->update([
                    'status' => 'approved',
                    'review_notes' => $reviewNotes,
                    'reviewed_by' => $owner->id,
                    'reviewed_at' => now(),
                ]);
                AuditLog::record('recipe.proposal_approved', "Owner menyetujui usulan resep {$product->name} versi {$version->version_number}.", $lockedProposal);
                $message = "Usulan resep {$product->name} disetujui dan menjadi versi {$version->version_number}.";
                $title = 'Usulan resep disetujui';
            } else {
                $lockedProposal->update([
                    'status' => 'rejected',
                    'review_notes' => $reviewNotes,
                    'reviewed_by' => $owner->id,
                    'reviewed_at' => now(),
                ]);
                AuditLog::record('recipe.proposal_rejected', "Owner menolak usulan resep {$product->name}.", $lockedProposal);
                $message = "Usulan resep {$product->name} ditolak. Resep aktif tetap digunakan.";
                $title = 'Usulan resep ditolak';
            }

            $lockedProposal->submitter?->notify(new CateringDatabaseNotification($title, $message, 'status_usulan_resep', '/kitchen/recipes?product_id='.$product->id));

            return $lockedProposal->fresh(['product', 'submitter', 'reviewer']);
        });
    }

    public function setRecipeActive(Product $product, bool $active, int $ownerId, ?string $reason = null): ProductRecipeVersion
    {
        return DB::transaction(function () use ($product, $active, $ownerId, $reason) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            if ($lockedProduct->recipe_is_active === $active) {
                throw ValidationException::withMessages(['recipe' => 'Status resep sudah sesuai.']);
            }
            $this->assertNoPendingProposals($lockedProduct);

            if (! $active) {
                $this->assertNoFutureOrders($lockedProduct);
                $this->ensureBaseline($lockedProduct);
                $version = $this->createVersion($lockedProduct, $reason ?: 'Resep dinonaktifkan oleh Owner.', $ownerId, $ownerId, 'inactive');
                $lockedProduct->update(['recipe_is_active' => false]);
                AuditLog::record('recipe.deactivated', "Owner menonaktifkan resep {$lockedProduct->name}.", $version);

                return $version->fresh();
            }

            $latest = ProductRecipeVersion::where('product_id', $lockedProduct->id)->orderByDesc('version_number')->first();
            if (! $latest || empty($latest->snapshot['items'])) {
                throw ValidationException::withMessages(['recipe' => 'Resep belum memiliki versi yang bisa diaktifkan.']);
            }
            $this->assertRecipeItems($lockedProduct, $latest->snapshot['items']);
            $this->hppService->syncRecipe($lockedProduct, $latest->snapshot['items'], (float) ($latest->snapshot['additional_cost'] ?? 0));
            $lockedProduct->update(['recipe_is_active' => true]);
            $newVersion = $this->createVersion($lockedProduct, $reason ?: "Mengaktifkan kembali resep versi {$latest->version_number}.", $ownerId, $ownerId, 'active');
            AuditLog::record('recipe.activated', "Owner mengaktifkan resep {$lockedProduct->name} versi {$newVersion->version_number}.", $newVersion);

            return $newVersion;
        });
    }

    public function deleteRecipe(Product $product, int $ownerId, string $reason): ProductRecipeVersion
    {
        return DB::transaction(function () use ($product, $ownerId, $reason) {
            $lockedProduct = Product::query()->lockForUpdate()->findOrFail($product->id);
            if (! $lockedProduct->recipe_is_active || ! $lockedProduct->recipes()->exists()) {
                throw ValidationException::withMessages(['recipe' => 'Hanya resep aktif yang dapat dihapus.']);
            }
            $this->assertNoFutureOrders($lockedProduct);
            $this->assertNoPendingProposals($lockedProduct);
            $this->ensureBaseline($lockedProduct);
            ProductRecipeVersion::where('product_id', $lockedProduct->id)->where('status', 'active')->update(['status' => 'archived']);
            $version = $this->createVersion($lockedProduct, $reason, $ownerId, $ownerId, 'deleted');
            ProductRecipe::where('product_id', $lockedProduct->id)->delete();
            $lockedProduct->update(['recipe_is_active' => false]);
            $this->hppService->recalculateProductHpp($lockedProduct);
            AuditLog::record('recipe.deleted', "Owner menghapus resep aktif {$lockedProduct->name}; snapshot versi disimpan.", $version);

            return $version;
        });
    }

    public function assertNoFutureOrders(Product $product): void
    {
        $hasFutureOrders = OrderItem::where('product_id', $product->id)
            ->whereHas('order', fn ($query) => $query
                ->whereDate('delivery_date', '>=', now('Asia/Jakarta')->toDateString())
                ->whereNotIn('status', ['dibatalkan', 'ditolak']))
            ->exists();

        if ($hasFutureOrders) {
            throw ValidationException::withMessages(['recipe' => 'Resep tidak dapat dinonaktifkan atau dihapus karena ada pesanan aktif yang akan diproduksi.']);
        }
    }

    private function ensureBaseline(Product $product): ?ProductRecipeVersion
    {
        $latest = ProductRecipeVersion::where('product_id', $product->id)->orderByDesc('version_number')->first();
        if ($latest) {
            return $latest;
        }

        if (! $product->recipes()->exists()) {
            return null;
        }

        return $this->createVersion($product, 'Snapshot awal resep sebelum versioning.', null, null, 'active');
    }

    private function createVersion(Product $product, string $reason, ?int $createdBy, ?int $approvedBy, string $status): ProductRecipeVersion
    {
        ProductRecipeVersion::where('product_id', $product->id)->where('status', 'active')->update(['status' => 'archived']);
        $product->load('recipes');
        $items = $product->recipes->sortBy('ingredient_id')->map(fn (ProductRecipe $recipe) => [
            'ingredient_id' => (int) $recipe->ingredient_id,
            'ingredient_unit_id' => $recipe->ingredient_unit_id ? (int) $recipe->ingredient_unit_id : null,
            'quantity' => (float) $recipe->quantity,
            'snapshot_unit_price' => (float) $recipe->snapshot_unit_price,
            'subtotal_cost' => (float) $recipe->subtotal_cost,
            'notes' => $recipe->notes,
        ])->values()->all();

        return ProductRecipeVersion::create([
            'product_id' => $product->id,
            'version_number' => ((int) ProductRecipeVersion::where('product_id', $product->id)->max('version_number')) + 1,
            'snapshot' => ['additional_cost' => (float) $product->additional_cost, 'items' => $items],
            'status' => $status,
            'change_reason' => $reason,
            'created_by' => $createdBy,
            'approved_by' => $approvedBy,
            'approved_at' => $approvedBy ? now() : null,
        ]);
    }

    private function assertRecipeItems(Product $product, array $items): void
    {
        if (! collect($items)->contains(fn ($item) => (float) ($item['quantity'] ?? 0) > 0)) {
            throw ValidationException::withMessages(['items' => 'Resep harus memiliki minimal satu bahan dengan takaran di atas nol.']);
        }

        if (! $product->uses_rice) {
            foreach ($items as $item) {
                $ingredient = Ingredient::find($item['ingredient_id'] ?? null);
                if ($ingredient && str_contains(strtolower($ingredient->name), 'beras') && (float) ($item['quantity'] ?? 0) > 0) {
                    throw ValidationException::withMessages(['items' => "{$product->name} dikonfigurasi tanpa nasi/beras."]);
                }
            }
        }

        foreach ($items as $item) {
            if ((float) ($item['quantity'] ?? 0) <= 0) {
                continue;
            }
            $ingredient = Ingredient::find($item['ingredient_id'] ?? null);
            $unitId = (int) ($item['ingredient_unit_id'] ?? $ingredient?->ingredient_unit_id);
            $baseUnitId = (int) ($ingredient?->ingredient_unit_id ?? 0);
            if (! $ingredient || $unitId === 0 || $baseUnitId === 0 || $unitId === $baseUnitId) {
                continue;
            }
            $hasConversion = UnitConversion::where(fn ($query) => $query
                ->where('from_unit_id', $unitId)->where('to_unit_id', $baseUnitId))
                ->orWhere(fn ($query) => $query->where('from_unit_id', $baseUnitId)->where('to_unit_id', $unitId))
                ->exists();
            if (! $hasConversion) {
                throw ValidationException::withMessages(['items' => "Satuan resep untuk {$ingredient->name} tidak memiliki konversi ke satuan stok."]);
            }
        }
    }

    private function assertNoPendingProposals(Product $product): void
    {
        if (RecipeChangeProposal::where('product_id', $product->id)->where('status', 'pending')->exists()) {
            throw ValidationException::withMessages(['recipe' => 'Tinjau atau tolak usulan resep yang masih menunggu sebelum mengubah resep aktif.']);
        }
    }
}
