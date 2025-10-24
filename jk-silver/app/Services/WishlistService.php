<?php

namespace App\Services;

use App\Models\Wishlist;
use App\Repositories\WishlistRepository;
use App\Repositories\ProductRepository;

class WishlistService
{
    protected WishlistRepository $wishlistRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        WishlistRepository $wishlistRepository,
        ProductRepository $productRepository
    ) {
        $this->wishlistRepository = $wishlistRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Get user's wishlist
     */
    public function getUserWishlist(int $userId)
    {
        return $this->wishlistRepository->getUserWishlist($userId);
    }

    /**
     * Toggle wishlist item
     */
    public function toggleWishlist(int $userId, string $productSlug): array
    {
        $product = $this->productRepository->findBySlug($productSlug);

        if (!$product) {
            return [
                'success' => false,
                'message' => 'Product not found.'
            ];
        }

        $result = $this->wishlistRepository->toggle($userId, $product->id);
        $wishlistCount = $this->wishlistRepository->getWishlistCount($userId);

        $message = $result['action'] === 'added' ? 'Added to wishlist' : 'Removed from wishlist';

        return [
            'success' => true,
            'is_liked' => $result['is_liked'],
            'message' => $message,
            'wishlist_count' => $wishlistCount
        ];
    }

    /**
     * Remove item from wishlist
     */
    public function removeFromWishlist(Wishlist $wishlist): array
    {
        $userId = $wishlist->user_id;
        $this->wishlistRepository->delete($wishlist);
        
        $wishlistCount = $this->wishlistRepository->getWishlistCount($userId);

        return [
            'success' => true,
            'message' => 'Removed from wishlist',
            'wishlist_count' => $wishlistCount
        ];
    }

    /**
     * Check if product is in wishlist
     */
    public function isInWishlist(int $userId, int $productId): bool
    {
        return $this->wishlistRepository->isInWishlist($userId, $productId);
    }

    /**
     * Get wishlist count
     */
    public function getWishlistCount(int $userId): int
    {
        return $this->wishlistRepository->getWishlistCount($userId);
    }
}
