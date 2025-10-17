<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::orderBy('name')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug'],
                'description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:4096'],
            ]);

            if ($request->hasFile('image')) {
                $data['image_path'] = $request->file('image')->store('categories', 'public');
            }

            Category::create($data);
            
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

    public function update(Request $request, Category $category): RedirectResponse
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['nullable', 'string', 'max:255', 'unique:categories,slug,' . $category->id],
                'description' => ['nullable', 'string'],
                'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:4096'],
            ]);

            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($category->image_path && \Storage::disk('public')->exists($category->image_path)) {
                    \Storage::disk('public')->delete($category->image_path);
                }
                $data['image_path'] = $request->file('image')->store('categories', 'public');
            }

            $category->update($data);
            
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
            // Delete associated image if exists
            if ($category->image_path && \Storage::disk('public')->exists($category->image_path)) {
                \Storage::disk('public')->delete($category->image_path);
            }
            
            $category->delete();
            
            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category deleted successfully!');
                
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }
}


