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
            $data['image_path'] = $image->store('categories', 'public');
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
            $data['image_path'] = $image->store('categories', 'public');
        }

        return $this->categoryRepository->update($category, $data);
    }

    /**
     * Delete a category
     */
    public function deleteCategory(Category $category): bool
    {
        // Delete associated image if exists
        if ($category->image_path && Storage::disk('public')->exists($category->image_path)) {
            Storage::disk('public')->delete($category->image_path);
        }

        return $this->categoryRepository->delete($category);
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
            ->where('is_active', true)
            ->orderBy('name')
            ->paginate($perPage);

        return [
            'category' => $category,
            'products' => $products
        ];
    }
}
