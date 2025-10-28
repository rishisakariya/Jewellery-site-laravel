<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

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
    public function index(): View
    {
        // Get all products
        $products = $this->productService->getPublicProducts();
        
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
        
        // Get wishlist product IDs for authenticated user
        $wishlistProductIds = [];
        if (auth()->check()) {
            $wishlist = $this->wishlistService->getUserWishlist(auth()->id());
            $wishlistProductIds = $wishlist->pluck('product_id')->toArray();
        }
        
        return view('user.products.index', [
            'products' => $paginatedProducts,
            'wishlistProductIds' => $wishlistProductIds
        ]);
    }

    public function show(string $slug): View
    {
        $product = $this->productService->getProductBySlug($slug);
        
        if (!$product) {
            abort(404);
        }
        
        // Check if product is in wishlist
        $isInWishlist = false;
        if (auth()->check()) {
            $isInWishlist = $this->wishlistService->isInWishlist(auth()->id(), $product->id);
        }
        
        return view('user.products.show', compact('product', 'isInWishlist'));
    }

    public function search(Request $request): View|RedirectResponse
    {
        $query = $request->input('q', '');
        
        // If no query, redirect to products index
        if (empty($query)) {
            return redirect()->route('products.index');
        }
        
        // Get search results
        $products = $this->productService->searchProducts($query);
        
        // Manual pagination
        $perPage = 12;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $currentItems = $products->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $paginatedProducts = new \Illuminate\Pagination\LengthAwarePaginator(
            $currentItems,
            $products->count(),
            $perPage,
            $currentPage,
            ['path' => \Illuminate\Pagination\Paginator::resolveCurrentPath(), 'query' => ['q' => $query]]
        );
        
        // Get wishlist product IDs for authenticated user
        $wishlistProductIds = [];
        if (auth()->check()) {
            $wishlist = $this->wishlistService->getUserWishlist(auth()->id());
            $wishlistProductIds = $wishlist->pluck('product_id')->toArray();
        }
        
        return view('user.products.index', [
            'products' => $paginatedProducts,
            'wishlistProductIds' => $wishlistProductIds,
            'searchQuery' => $query
        ]);
    }
}


