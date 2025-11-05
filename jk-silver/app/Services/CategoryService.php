<?php

namespace App\Services;

use App\Models\Category;
use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Storage;

class CategoryService
{
    protected CategoryRepository $categoryRepository;

    public function __construct(CategoryRepository $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    /**
     * Get all categories ordered
     */
    public function getAllCategories(int $perPage = 15)
    {
        return $this->categoryRepository->paginate($perPage);
    }

    /**
     * Get filtered categories
     */
    public function getFilteredCategories(array $filters, int $perPage = 15)
    {
        return $this->categoryRepository->getFilteredCategories($filters, $perPage);
    }

    /**
     * Get category by slug
     */
    public function getCategoryBySlug(string $slug): ?Category
    {
        return $this->categoryRepository->findBySlug($slug);
    }

    /**
     * Create a new category
     */
    public function createCategory(array $data, $image = null): Category
    {
        if ($image) {
            // Generate timestamp-based filename
            $filename = time() . '_' . $image->getClientOriginalName();
            $data['image_path'] = $image->storeAs('categories', $filename, 'public');
        }

        return $this->categoryRepository->create($data);
    }

    /**
     * Update a category
     */
    public function updateCategory(Category $category, array $data, $image = null): bool
    {
        if ($image) {
            // Delete old image if exists
            if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
                Storage::disk('public')->delete($category->image_path);
            }
            // Generate timestamp-based filename
            $filename = time() . '_' . $image->getClientOriginalName();
            $data['image_path'] = $image->storeAs('categories', $filename, 'public');
        }

        return $this->categoryRepository->update($category, $data);
    }

    /**
     * Delete a category (soft delete - keep images for restoration)
     */
    public function deleteCategory(Category $category): bool
    {
        // Don't delete images on soft delete - keep them for restoration
        return $this->categoryRepository->delete($category);
    }

    /**
     * Permanently delete a category and its image
     */
    public function forceDeleteCategory(Category $category): bool
    {
        // Delete associated image if exists
        if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
            Storage::disk('public')->delete($category->image_path);
        }

        return $category->forceDelete();
    }

    /**
     * Get active categories
     */
    public function getActiveCategories()
    {
        return $this->categoryRepository->getActiveCategories();
    }

    /**
     * Get category with paginated products
     */
    public function getCategoryWithProducts(string $slug, int $perPage = 12)
    {
        $category = $this->getCategoryBySlug($slug);
        
        if (!$category) {
            return null;
        }

        $products = $category->products()
            ->where('is_trashed', false)
            ->orderBy('name')
            ->paginate($perPage);

        return [
            'category' => $category,
            'products' => $products
        ];
    }

    /**
     * Get trashed categories
     */
    public function getTrashedCategories(int $perPage = 15)
    {
        return Category::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Restore a soft-deleted category
     */
    public function restoreCategory(string $id): bool
    {
        $category = Category::withTrashed()->find($id);
        
        if (!$category) {
            return false;
        }

        return $category->restore();
    }
}
