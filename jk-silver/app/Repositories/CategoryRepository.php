<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;

class CategoryRepository extends BaseRepository
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    /**
     * Get all categories ordered by name
     */
    public function getAllOrdered()
    {
        return $this->model->where('is_trashed', false)->orderBy('name')->get();
    }

    /**
     * Find category by slug
     */
    public function findBySlug(string $slug)
    {
        return $this->model->where('slug', $slug)->where('is_trashed', false)->first();
    }

    /**
     * Get active categories
     */
    public function getActiveCategories()
    {
        return $this->model->where('is_active', true)->where('is_trashed', false)->orderBy('name')->get();
    }

    /**
     * Get categories with product count
     */
    public function getCategoriesWithProductCount()
    {
        return $this->model
            ->where('is_trashed', false)
            ->withCount('products')
            ->orderBy('name')
            ->get();
    }
}
