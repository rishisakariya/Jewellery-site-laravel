<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class PublicProductController extends Controller
{
    public function index(): View
    {
        $products = Product::where('is_active', true)->orderBy('name')->paginate(12);
        return view('user.products.index', compact('products'));
    }

    public function show(string $slug): View
    {
        $product = Product::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('user.products.show', compact('product'));
    }
}


