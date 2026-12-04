<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['variants'])->active()->featured()->latest()->limit(6)->get();
        $latestProduct    = Product::active()->whereNotNull('preorder_deadline')
                                ->where('preorder_deadline', '>', now())
                                ->latest('preorder_deadline')->first();

        return view('landing.index', compact('featuredProducts', 'latestProduct'));
    }
}
