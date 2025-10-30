<?php

namespace App\Repositories;

use App\Models\Cart;
use Illuminate\Database\Eloquent\Collection;

class CartRepository extends BaseRepository
{
    public function __construct(Cart $model)
    {
        parent::__construct($model);
    }

    /**
     * Get user's cart items
     */
    public function getUserCart(int $userId)
    {
        return $this->model
            ->with('product')
            ->where('user_id', $userId)
            ->whereHas('product', function ($query) {
                $query->where('is_trashed', false)
                      ->whereHas('category', function ($q) {
                          $q->where('is_trashed', false);
                      });
            })
            ->get();
    }

    /**
     * Find cart item by user and product
     */
    public function findByUserAndProduct(int $userId, int $productId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    /**
     * Calculate cart total for user
     */
    public function calculateTotal(int $userId)
    {
        return $this->model
            ->with('product')
            ->where('user_id', $userId)
            ->whereHas('product', function ($query) {
                $query->where('stock', '>', 0)
                      ->where('is_trashed', false)
                      ->whereHas('category', function ($q) {
                          $q->where('is_trashed', false);
                      });
            })
            ->get()
            ->sum('total');
    }

    /**
     * Get cart count for user (number of unique items, not total quantity)
     */
    public function getCartCount(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereHas('product', function ($query) {
                $query->where('stock', '>', 0)
                      ->where('is_trashed', false)
                      ->whereHas('category', function ($q) {
                          $q->where('is_trashed', false);
                      });
            })
            ->count();
    }

    /**
     * Clear user's cart
     */
    public function clearCart(int $userId)
    {
        return $this->model->where('user_id', $userId)->delete();
    }

    /**
     * Clear only items with available stock from cart
     * Keep out-of-stock items for later purchase
     */
    public function clearAvailableItems(int $userId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->whereHas('product', function ($query) {
                $query->where('stock', '>', 0);
            })
            ->delete();
    }

    /**
     * Update cart item quantity
     */
    public function updateQuantity(Cart $cart, int $quantity)
    {
        return $cart->update([
            'quantity' => $quantity,
        ]);
    }
}
