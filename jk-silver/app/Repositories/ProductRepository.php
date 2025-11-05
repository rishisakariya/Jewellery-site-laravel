<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository extends BaseRepository
{
    public function __construct(Product $model)
    {
        parent::__construct($model);
    }

    /**
     * Filter products with only active categories
     */
    protected function withActiveCategory()
    {
        return $this->model
            ->where('is_trashed', false)
            ->whereHas('category', function ($q) {
                $q->whereNull('deleted_at')->where('is_trashed', false);
            });
    }

    /**
     * Get products with category
     */
    public function getAllWithCategory(int $perPage = 15)
    {
        return $this->withActiveCategory()
            ->with('category')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find product by slug
     */
    public function findBySlug(string $slug)    
    {
        return $this->model->where('slug', $slug)->where('is_trashed', false)->first();
    }

    /**
     * Get all products for public display
     */
    public function getPublicProducts()
    {
        return $this->withActiveCategory()->get();
    }

    /**
     * Get products by category
     */
    public function getByCategory(int $categoryId, int $perPage = 15)
    {
        return $this->withActiveCategory()
            ->where('category_id', $categoryId)
            ->paginate($perPage);
    }

    /**
     * Get products in stock
     */
    public function getInStock()
    {
        return $this->withActiveCategory()
            ->where('stock', '>', 0)
            ->get();
    }

    /**
     * Update stock
     */
    public function updateStock(Product $product, int $quantity)
    {
        return $product->update(['stock' => $quantity]);
    }

    /**
     * Decrease stock
     */
    public function decreaseStock(Product $product, int $quantity)
    {
        if ($product->stock < $quantity) {
            return false;
        }
        
        return $product->decrement('stock', $quantity);
    }

    /**
     * Increase stock
     */
    public function increaseStock(Product $product, int $quantity)
    {
        return $product->increment('stock', $quantity);
    }

    /**
     * Search products by name or description
     */
    public function searchProducts(string $query)
    {
        return $this->withActiveCategory()
            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            })
            ->with('category')
            ->get();
    }

    /**
     * Get filtered products
     */
    public function getFilteredProducts(array $filters, int $perPage = 15)
    {
        $query = $this->withActiveCategory()->with('category');

        // Search filter
        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        // Category filter
        if (!empty($filters['category']) && is_numeric($filters['category'])) {
            $query->where('category_id', $filters['category']);
        }

        // Stock filter
        if (!empty($filters['stock'])) {
            if ($filters['stock'] === 'in_stock') {
                $query->where('stock', '>', 0);
            } elseif ($filters['stock'] === 'out_of_stock') {
                $query->where('stock', '<=', 0);
            }
        }

        return $query->orderBy('name')
                    ->paginate($perPage);
    }
}
