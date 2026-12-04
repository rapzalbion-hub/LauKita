<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Models\Ingredient;
use App\Models\IngredientCategory;
use App\Models\IngredientUnit;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use App\Services\HppCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OwnerCatalogController extends Controller
{
    public function __construct(
        protected HppCalculationService $hppService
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
            $photoPath = $request->file('photo')->store('products', 'public');
        }

        $product = Product::create([
            'product_category_id' => $data['product_category_id'],
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'slug' => Str::slug($data['name'] . '-' . $data['code']),
            'price' => $data['price'],
            'description' => $data['description'] ?? null,
            'contents_list' => $contentsList,
            'photo_path' => $photoPath,
            'min_order' => $data['min_order'],
            'unit' => $data['unit'],
            'capacity_people' => $data['capacity_people'] ?? null,
            'counts_toward_box_capacity' => (bool) ($data['counts_toward_box_capacity'] ?? true),
            'uses_rice' => (bool) ($data['uses_rice'] ?? true),
            'additional_cost' => $data['additional_cost'] ?? 0,
            'custom_lead_time_days' => $data['custom_lead_time_days'] ?? null,
            'is_active' => (bool) ($data['is_active'] ?? true),
            'is_featured' => (bool) ($data['is_featured'] ?? false),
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
            $photoPath = $request->file('photo')->store('products', 'public');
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
            'capacity_people' => $data['capacity_people'] ?? null,
            'counts_toward_box_capacity' => $request->boolean('counts_toward_box_capacity', $product->counts_toward_box_capacity),
            'uses_rice' => $request->boolean('uses_rice', $product->uses_rice),
            'additional_cost' => $data['additional_cost'] ?? $product->additional_cost,
            'custom_lead_time_days' => $data['custom_lead_time_days'] ?? $product->custom_lead_time_days,
            'is_active' => $request->boolean('is_active', true),
            'is_featured' => $request->boolean('is_featured', $product->is_featured),
        ]);

        $this->hppService->recalculateProductHpp($product);

        return back()->with('success', "Produk {$product->name} berhasil diperbarui.");
    }

    public function recipes(Request $request)
    {
        $products = Product::with(['category', 'recipes.ingredient.unit'])->orderBy('id')->get();
        $selectedProductId = $request->query('product_id', $products->first()?->id);
        $selectedProduct = $products->firstWhere('id', (int) $selectedProductId) ?? $products->first();

        $hppBreakdown = $selectedProduct ? $this->hppService->getHppBreakdown($selectedProduct) : null;
        $ingredients = Ingredient::with(['unit', 'category', 'supplier'])->orderBy('name')->get();
        $units = IngredientUnit::orderBy('name')->get();

        return view('owner.recipes.index', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'hppBreakdown' => $hppBreakdown,
            'ingredients' => $ingredients,
            'units' => $units,
        ]);
    }

    public function updateRecipe(Request $request, Product $product)
    {
        $validated = $request->validate([
            'additional_cost' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array'],
            'items.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0'],
            'items.*.ingredient_unit_id' => ['nullable', 'exists:ingredient_units,id'],
            'items.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $this->hppService->syncRecipe(
                $product,
                $validated['items'],
                (float) ($validated['additional_cost'] ?? $product->additional_cost)
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['recipe' => $e->getMessage()]);
        }

        return back()->with('success', "Resep dan perhitungan HPP {$product->name} berhasil disimpan.");
    }
}
