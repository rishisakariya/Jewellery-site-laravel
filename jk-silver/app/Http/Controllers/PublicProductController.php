<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class PublicProductController extends Controller
{
    public function index(): View
    {
        $products = Product::where('is_active', true)->orderBy('name')->paginate(18);
        
        // Get wishlist product IDs for authenticated user
        $wishlistProductIds = [];
        if (Auth::check()) {
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())
                ->pluck('product_id')
                ->toArray();
        }
        
        return view('user.products.index', compact('products', 'wishlistProductIds'));
    }

    public function show(string $slug): View
    {
        $product = Product::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        
        // Check if product is in wishlist
        $isInWishlist = false;
        if (Auth::check()) {
            $isInWishlist = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->exists();
        }
        
        return view('user.products.show', compact('product', 'isInWishlist'));
    }
}


