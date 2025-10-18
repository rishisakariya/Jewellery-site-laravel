<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');
        
        $products = Product::where('is_active', true)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('name')
            ->paginate(12)
            ->appends(['search' => $search]);
        
        // Get wishlist product IDs for authenticated user
        $wishlistProductIds = [];
        if (Auth::check()) {
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())
                ->pluck('product_id')
                ->toArray();
        }
        
        return view('user.products.index', compact('products', 'wishlistProductIds', 'search'));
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


