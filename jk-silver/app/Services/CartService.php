<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;

class CartService
{
    protected CartRepository $cartRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        CartRepository $cartRepository,
        ProductRepository $productRepository
    ) {
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Get user's cart with adjustments
     */
    public function getUserCart(int $userId): array
    {
        $cartItems = $this->cartRepository->getUserCart($userId);
        $adjustedItems = [];

        // Check and adjust cart quantities based on available stock
        foreach ($cartItems as $item) {
            if ($item->product) {
                if ($item->quantity > $item->product->stock) {
                    if ($item->product->stock > 0) {
                        // Adjust quantity to match available stock
                        $this->cartRepository->updateQuantity($item, $item->product->stock);
                        $adjustedItems[] = $item->product->name;
                    }
                }
            }
        }

        // Calculate total only for items with available stock
        $total = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('total');

        return [
            'items' => $cartItems,
            'total' => $total,
            'adjusted_items' => $adjustedItems,
        ];
    }

    /**
     * Add product to cart
     */
    public function addToCart(int $userId, Product $product, int $quantity = 1): array
    {
        // Check if product is in stock
        if ($product->stock <= 0) {
            return ['success' => false, 'message' => 'This product is currently out of stock.'];
        }

        // Check if product already in cart
        $existingCartItem = $this->cartRepository->findByUserAndProduct($userId, $product->id);

        if ($existingCartItem) {
            return ['success' => false, 'message' => 'Product is already in your cart.'];
        }

        $price = $product->sale_price ?? $product->price;
        $this->cartRepository->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'quantity' => $quantity,
            'price' => $price,
            'total' => $price * $quantity,
        ]);

        return ['success' => true, 'message' => 'Product added to cart successfully!'];
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Cart $cart, int $quantity): array
    {
        // Check if product is still in stock
        if ($cart->product->stock <= 0) {
            return [
                'success' => false,
                'message' => 'This product is currently out of stock.'
            ];
        }

        $this->cartRepository->updateQuantity($cart, $quantity);

        // Calculate cart totals
        $cartTotal = $this->cartRepository->calculateTotal($cart->user_id);
        $itemTotal = $cart->price * $quantity;
        $itemCount = $this->cartRepository->getCartCount($cart->user_id);

        $message = '';
        if ($quantity == $cart->product->stock) {
            $message = 'Maximum quantity reached for this product.';
        }

        return [
            'success' => true,
            'message' => $message,
            'cart_total' => $cartTotal,
            'item_total' => $itemTotal,
            'item_count' => $itemCount,
            'quantity' => $quantity
        ];
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Cart $cart): array
    {
        $userId = $cart->user_id;
        $this->cartRepository->delete($cart);

        $cartTotal = $this->cartRepository->calculateTotal($userId);
        $itemCount = $this->cartRepository->getCartCount($userId);
        $cartEmpty = $this->cartRepository->getUserCart($userId)->isEmpty();

        return [
            'success' => true,
            'message' => 'Item removed from cart.',
            'cart_total' => $cartTotal,
            'item_count' => $itemCount,
            'cart_empty' => $cartEmpty
        ];
    }

    /**
     * Clear user's cart
     */
    public function clearCart(int $userId): bool
    {
        return $this->cartRepository->clearCart($userId);
    }
}
