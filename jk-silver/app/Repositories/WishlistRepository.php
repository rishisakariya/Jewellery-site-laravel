<?php

namespace App\Repositories;

use App\Models\Wishlist;
use Illuminate\Database\Eloquent\Collection;

class WishlistRepository extends BaseRepository
{
    public function __construct(Wishlist $model)
    {
        parent::__construct($model);
    }

    /**
     * Get user's wishlist items
     */
    public function getUserWishlist(int $userId)        
    {
        return $this->model
            ->with('product.category')
            ->where('user_id', $userId)
            ->get();
    }

    /**
     * Find wishlist item by user and product
     */
    public function findByUserAndProduct(int $userId, int $productId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    /**
     * Check if product is in user's wishlist
     */
    public function isInWishlist(int $userId, int $productId)
    {
        return $this->model
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();
    }

    /**
     * Get wishlist count for user
     */
    public function getWishlistCount(int $userId)
    {
        return $this->model->where('user_id', $userId)->count();
    }

    /**
     * Toggle wishlist item
     */
    public function toggle(int $userId, int $productId)
    {
        $wishlistItem = $this->findByUserAndProduct($userId, $productId);

        if ($wishlistItem) {
            $wishlistItem->delete();
            return ['action' => 'removed', 'is_liked' => false];
        }

        $this->create([
            'user_id' => $userId,
            'product_id' => $productId,
        ]);

        return ['action' => 'added', 'is_liked' => true];
    }
}
