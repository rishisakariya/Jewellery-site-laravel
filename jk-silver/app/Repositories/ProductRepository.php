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
     * Get products with category
     */
    public function getAllWithCategory(int $perPage = 15)
    {
        return $this->model
            ->with('category')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find product by slug
     */
    public function findBySlug(string $slug)    
    {
        return $this->model->where('slug', $slug)->first();
    }

    /**
     * Get active products
     */
    public function getActiveProducts()
    {
        return $this->model->where('is_active', true)->get();
    }

    /**
     * Get products by category
     */
    public function getByCategory(int $categoryId, int $perPage = 15)
    {
        return $this->model
            ->where('category_id', $categoryId)
            ->where('is_active', true)
            ->paginate($perPage);
    }

    /**
     * Get products in stock
     */
    public function getInStock()
    {
        return $this->model
            ->where('stock', '>', 0)
            ->where('is_active', true)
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
}
