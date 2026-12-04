<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart  = auth()->user()->getOrCreateCart();
        $cart->load(['items.product', 'items.variant']);
        return view('shop.cart', compact('cart'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id'         => 'required|exists:products,id',
            'product_variant_id' => 'required|exists:product_variants,id',
            'quantity'           => 'required|integer|min:1|max:10',
        ]);

        $product = Product::findOrFail($request->product_id);
        $variant = ProductVariant::findOrFail($request->product_variant_id);

        // Validate variant belongs to product
        if ($variant->product_id !== $product->id) {
            return back()->with('error', 'Variant tidak valid.');
        }

        // Check stock
        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Tersedia: ' . $variant->stock . ' pcs.');
        }

        $cart = auth()->user()->getOrCreateCart();

        // Check if same variant already in cart
        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant->id)
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + $request->quantity;
            if ($newQty > $variant->stock) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah tersebut.');
            }
            $existing->update(['quantity' => $newQty]);
        } else {
            CartItem::create([
                'cart_id'            => $cart->id,
                'product_id'         => $product->id,
                'product_variant_id' => $variant->id,
                'quantity'           => $request->quantity,
                'price'              => $product->price,
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message'    => 'Produk ditambahkan ke keranjang!',
                'cart_count' => $cart->fresh()->total_items,
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:10']);

        // Ownership check
        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        if ($item->variant->stock < $request->quantity) {
            return response()->json(['error' => 'Stok tidak mencukupi.'], 422);
        }

        $item->update(['quantity' => $request->quantity]);
        $cart = $item->cart->fresh(['items']);

        return response()->json([
            'item_subtotal' => 'Rp ' . number_format($item->fresh()->subtotal, 0, ',', '.'),
            'cart_total'    => 'Rp ' . number_format($cart->total, 0, ',', '.'),
            'cart_count'    => $cart->total_items,
        ]);
    }

    public function remove(CartItem $item)
    {
        if ($item->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $item->delete();
        $cart = auth()->user()->cart->fresh(['items']);

        if (request()->wantsJson()) {
            return response()->json([
                'message'    => 'Item dihapus.',
                'cart_total' => 'Rp ' . number_format($cart->total, 0, ',', '.'),
                'cart_count' => $cart->total_items,
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function clear()
    {
        auth()->user()->cart?->items()->delete();
        return back()->with('success', 'Keranjang dikosongkan.');
    }
}
