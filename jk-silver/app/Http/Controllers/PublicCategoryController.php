<?php

namespace App\Http\Controllers;

use App\Services\CategoryService;
use Illuminate\View\View;

class PublicCategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function index(): View
    {
        $categories = $this->categoryService->getAllCategories(12);
        return view('user.categories.index', compact('categories'));
    }

    public function show(string $slug): View
    {
        $data = $this->categoryService->getCategoryWithProducts($slug, 12);
        
        if (!$data) {
            abort(404);
        }
        
        // Set the base URL for pagination
        $data['products']->withPath(route('categories.show', $slug));
            
        return view('user.categories.show', [
            'category' => $data['category'],
            'products' => $data['products']
        ]);
    }
}


