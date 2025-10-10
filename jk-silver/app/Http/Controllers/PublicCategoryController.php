<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class PublicCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->paginate(12); // Show 12 categories per page
        return view('user.categories.index', compact('categories'));
    }

    public function show(string $slug): View
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        
        // Get the current page from the request
        $currentPage = request()->input('page', 1);
        
        // Get products with pagination
        $products = $category->products()
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate(12);
            
        // Set the base URL for pagination
        $products->withPath(route('categories.show', $slug));
            
        return view('user.categories.show', compact('category', 'products'));
    }
}


