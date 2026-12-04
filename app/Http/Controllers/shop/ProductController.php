<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['variants', 'images'])->active();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc'  => $query->orderBy('price', 'asc'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest'     => $query->latest(),
                default      => $query->latest(),
            };
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('shop.index', compact('products'));
    }

    public function show(string $slug)
    {
        $product = Product::with(['variants', 'images'])
            ->where('slug', $slug)
            ->where('status', '!=', 'inactive')
            ->firstOrFail();

        $colors    = $product->availableColors();
        $sizes     = $product->availableSizes();
        $related   = Product::active()
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        $wishlisted = false;
        if (auth()->check()) {
            $wishlisted = Wishlist::where('user_id', auth()->id())
                ->where('product_id', $product->id)
                ->exists();
        }

        return view('shop.show', compact('product', 'colors', 'sizes', 'related', 'wishlisted'));
    }

    public function toggleWishlist(Product $product)
    {
        if (!auth()->check()) {
            return response()->json(['redirect' => route('login')]);
        }

        $wishlist = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product->id)
            ->first();

        if ($wishlist) {
            $wishlist->delete();
            return response()->json(['wishlisted' => false, 'message' => 'Dihapus dari wishlist']);
        }

        Wishlist::create(['user_id' => auth()->id(), 'product_id' => $product->id]);
        return response()->json(['wishlisted' => true, 'message' => 'Ditambahkan ke wishlist']);
    }

    public function getVariantStock(Request $request, Product $product)
    {
        $variant = $product->variants()
            ->where('size', $request->size)
            ->where('color', $request->color)
            ->first();

        return response()->json([
            'variant_id' => $variant?->id,
            'stock'      => $variant?->stock ?? 0,
            'available'  => ($variant?->stock ?? 0) > 0,
        ]);
    }
}
