<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Ingredient;
use App\Models\IngredientUnit;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\RecipeChangeProposal;
use App\Models\UnitConversion;
use App\Services\HppCalculationService;
use App\Services\RecipeManagementService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OwnerCatalogController extends Controller
{
    public function __construct(
        protected HppCalculationService $hppService,
        protected RecipeManagementService $recipeManagement
    ) {}

    public function products()
    {
        $products = Product::with(['category', 'recipes.ingredient.unit'])->orderBy('id')->get();
        $categories = ProductCategory::orderBy('sort_order')->get();
        $ingredients = Ingredient::with('unit')->where('is_active', true)->orderBy('name')->get();

        return view('owner.products.index', [
            'products' => $products,
            'categories' => $categories,
            'ingredients' => $ingredients,
        ]);
    }

    public function storeProduct(StoreProductRequest $request)
    {
        $data = $request->validated();
        $contentsList = array_values(array_filter(array_map('trim', explode(',', (string) ($data['contents_text'] ?? '')))));

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = \App\Services\MediaStorage::store($request->file('photo'), 'products');
        }

        $product = Product::create([
            'product_category_id' => $data['product_category_id'],
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'slug' => Str::slug($data['name'].'-'.$data['code']),
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'contents_list' => $contentsList,
            'photo_path' => $photoPath,
            'min_order' => $data['min_order'],
            'unit' => $data['unit'],
            'capacity_people' => $data['capacity_people'] ?? null,
            'counts_toward_box_capacity' => $request->has('counts_toward_box_capacity')
                ? $request->boolean('counts_toward_box_capacity')
                : true,
            'uses_rice' => $request->has('uses_rice')
                ? $request->boolean('uses_rice')
                : true,
            'additional_cost' => $data['additional_cost'] ?? 0,
            'custom_lead_time_days' => $data['custom_lead_time_days'] ?? null,
            'is_active' => $request->has('is_active')
                ? $request->boolean('is_active')
                : true,
            'is_featured' => $request->boolean('is_featured'),
        ]);

        $this->hppService->recalculateProductHpp($product);

        return back()->with('success', "Produk {$product->name} berhasil ditambahkan.");
    }

    public function updateProduct(StoreProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $contentsList = ! empty($data['contents_text'])
            ? array_values(array_filter(array_map('trim', explode(',', (string) $data['contents_text']))))
            : $product->contents_list;

        $photoPath = $product->photo_path;
        if ($request->hasFile('photo')) {
            $photoPath = \App\Services\MediaStorage::store($request->file('photo'), 'products');
        }

        $product->update([
            'product_category_id' => $data['product_category_id'],
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'price' => $data['price'],
            'description' => $data['description'] ?? $product->description,
            'contents_list' => $contentsList,
            'photo_path' => $photoPath,
            'min_order' => $data['min_order'],
            'unit' => $data['unit'],
            'capacity_people' => array_key_exists('capacity_people', $data)
                ? $data['capacity_people']
                : $product->capacity_people,
            'counts_toward_box_capacity' => $request->has('counts_toward_box_capacity')
                ? $request->boolean('counts_toward_box_capacity')
                : $product->counts_toward_box_capacity,
            'uses_rice' => $request->has('uses_rice')
                ? $request->boolean('uses_rice')
                : $product->uses_rice,
            'additional_cost' => $data['additional_cost'] ?? $product->additional_cost,
            'custom_lead_time_days' => $data['custom_lead_time_days'] ?? $product->custom_lead_time_days,
            'is_active' => $request->has('is_active')
                ? $request->boolean('is_active')
                : $product->is_active,
            'is_featured' => $request->has('is_featured')
                ? $request->boolean('is_featured')
                : $product->is_featured,
        ]);

        $this->hppService->recalculateProductHpp($product);

        return back()->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function recipes(Request $request)
    {
        $products = Product::with(['category', 'recipes.ingredient.unit', 'recipeVersions.creator', 'recipeVersions.approver'])->orderBy('id')->get();
        $selectedProductId = $request->query('product_id', $products->first()?->id);
        $selectedProduct = $products->firstWhere('id', (int) $selectedProductId) ?? $products->first();

        if ($selectedProduct) {
            $this->recipeManagement->ensureBaselineVersion($selectedProduct);
            $selectedProduct->load('recipeVersions.creator', 'recipeVersions.approver');
        }

        $hppBreakdown = $selectedProduct ? $this->hppService->getHppBreakdown($selectedProduct) : null;
        $ingredients = Ingredient::with(['unit', 'category', 'supplier'])->orderBy('name')->get();
        $units = IngredientUnit::orderBy('name')->get();

        $pendingProposals = RecipeChangeProposal::with(['product', 'baseVersion', 'submitter'])
            ->where('status', 'pending')->latest()->get();
        $proposalHistory = RecipeChangeProposal::with(['product', 'submitter', 'reviewer'])
            ->whereIn('status', ['approved', 'rejected'])->latest('reviewed_at')->limit(30)->get();
        $proposalComparisons = $pendingProposals->mapWithKeys(fn (RecipeChangeProposal $proposal) => [
            $proposal->id => $this->recipeProposalComparison($proposal),
        ]);

        return view('owner.recipes.index', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'hppBreakdown' => $hppBreakdown,
            'ingredients' => $ingredients,
            'units' => $units,
            'unitConversions' => UnitConversion::get(['from_unit_id', 'to_unit_id']),
            'pendingProposals' => $pendingProposals,
            'proposalHistory' => $proposalHistory,
            'proposalComparisons' => $proposalComparisons,
        ]);
    }

    public function updateRecipe(Request $request, Product $product)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array'],
            'items.*.ingredient_id' => ['required', 'exists:ingredients,id', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.ingredient_unit_id' => ['nullable', 'exists:ingredient_units,id'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->recipeManagement->saveByOwner(
                $product,
                $validated['items'],
                (float) ($validated['additional_cost'] ?? $product->additional_cost),
                $validated['reason'],
                (int) $request->user()->id
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['recipe' => $e->getMessage()]);
        }

        return back()->with('success', "Resep {$product->name} berhasil disimpan sebagai versi baru.");
    }

    public function reviewRecipeProposal(Request $request, RecipeChangeProposal $proposal)
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approve,reject'],
            'review_notes' => ['required_if:decision,reject', 'nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->recipeManagement->reviewProposal(
                $proposal,
                $request->user(),
                $data['decision'] === 'approve',
                $data['review_notes'] ?? null
            );
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (\InvalidArgumentException $exception) {
            return back()->withErrors(['proposal' => $exception->getMessage()]);
        }

        return back()->with('success', $data['decision'] === 'approve' ? 'Usulan resep disetujui dan versi baru diaktifkan.' : 'Usulan resep ditolak; resep aktif tetap digunakan.');
    }

    public function toggleRecipe(Request $request, Product $product)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $active = ! $product->recipe_is_active;
        $this->recipeManagement->setRecipeActive($product, $active, (int) $request->user()->id, $data['reason'] ?? null);

        return back()->with('success', $active ? 'Resep diaktifkan.' : 'Resep dinonaktifkan.');
    }

    public function deleteRecipe(Request $request, Product $product)
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        $this->recipeManagement->deleteRecipe($product, (int) $request->user()->id, $data['reason']);

        return back()->with('success', 'Resep dinonaktifkan dan snapshot riwayatnya tetap tersimpan.');
    }

    private function recipeProposalComparison(RecipeChangeProposal $proposal): array
    {
        $oldItems = collect($proposal->baseVersion?->snapshot['items'] ?? [])->keyBy('ingredient_id');
        $newItems = collect($proposal->proposed_items ?? [])->keyBy('ingredient_id');
        $ids = $oldItems->keys()->merge($newItems->keys())->unique()->values();
        $ingredients = Ingredient::whereIn('id', $ids)->get()->keyBy('id');

        return $ids->map(fn ($id) => [
            'name' => $ingredients->get($id)?->name ?? 'Bahan dihapus',
            'unit' => $ingredients->get($id)?->unit?->symbol ?? '',
            'before' => $oldItems->get($id)['quantity'] ?? 0,
            'after' => $newItems->get($id)['quantity'] ?? 0,
            'before_unit' => IngredientUnit::find($oldItems->get($id)['ingredient_unit_id'] ?? null)?->symbol ?? $ingredients->get($id)?->unit?->symbol ?? '',
            'after_unit' => IngredientUnit::find($newItems->get($id)['ingredient_unit_id'] ?? null)?->symbol ?? $ingredients->get($id)?->unit?->symbol ?? '',
        ])->all();
    }
}
