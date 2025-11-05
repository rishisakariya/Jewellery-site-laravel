<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Services\CategoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }
    public function index(): View
    {
        $filters = [
            'name' => request('name'),
            'slug' => request('slug')
        ];

        $categories = $this->categoryService->getFilteredCategories($filters, 15);
        
        return view('admin.categories.index', compact('categories'));
    }

    public function trashed(): View
    {
        $categories = $this->categoryService->getTrashedCategories(15);
        return view('admin.categories.trashed', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        try {
            $this->categoryService->createCategory(
                $request->validated(),
                $request->file('image')
            );
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category created successfully!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error creating category: ' . $e->getMessage());
        }
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        try {
            $this->categoryService->updateCategory(
                $category,
                $request->validated(),
                $request->file('image')
            );
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category updated successfully!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            $this->categoryService->deleteCategory($category);
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category moved to trash');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    public function restore(string $id): RedirectResponse
    {
        try {
            $restored = $this->categoryService->restoreCategory($id);
            
            if ($restored) {
                return redirect()
                    ->route('admin.categories.trashed')
                    ->with('success', 'Category restored successfully!');
            }
            
            return redirect()
                ->back()
                ->with('error', 'Category not found.');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error restoring category: ' . $e->getMessage());
        }
    }
}