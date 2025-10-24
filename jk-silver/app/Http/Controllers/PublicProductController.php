<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\WishlistService;
use Illuminate\View\View;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    protected ProductService $productService;
    protected WishlistService $wishlistService;

    public function __construct(
        ProductService $productService,
        WishlistService $wishlistService
    ) {
        $this->productService = $productService;
        $this->wishlistService = $wishlistService;
    }
    public function index(Request $request): View
    {
        $search = $request->input('search');
        
        // Get active products with search
        $products = $this->productService->getActiveProducts()
            ->when($search, function ($collection, $search) {
                return $collection->filter(function ($product) use ($search) {
                    return stripos($product->name, $search) !== false ||
                           stripos($product->description, $search) !== false;
                });
            });
        
        // Manual pagination
        $perPage = 12;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $currentItems = $products->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedProducts = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $products->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath()]
        );
        $paginatedProducts->appends(['search' => $search]);
        
        // Get wishlist product IDs for authenticated user
        $wishlistProductIds = [];
        if (auth()->check()) {
            $wishlist = $this->wishlistService->getUserWishlist(auth()->id());
            $wishlistProductIds = $wishlist->pluck('product_id')->toArray();
        }
        
        return view('user.products.index', [
            'products' => $paginatedProducts,
            'wishlistProductIds' => $wishlistProductIds,
            'search' => $search
        ]);
    }

    public function show(string $slug): View
    {
        $product = $this->productService->getProductBySlug($slug);
        
        if (!$product || !$product->is_active) {
            abort(404);
        }
        
        // Check if product is in wishlist
        $isInWishlist = false;
        if (auth()->check()) {
            $isInWishlist = $this->wishlistService->isInWishlist(auth()->id(), $product->id);
        }
        
        return view('user.products.show', compact('product', 'isInWishlist'));
    }
}


