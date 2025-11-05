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

        // Calculate subtotal only for items with available stock
        $subtotal = (float) $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('total');

        // Calculate shipping and tax
        $shippingCharges = $this->calculateShipping($subtotal);
        $tax = $this->calculateTax($subtotal);
        $total = $subtotal + $shippingCharges + $tax;

        return [
            'items' => $cartItems,
            'subtotal' => $subtotal,
            'shipping_charges' => $shippingCharges,
            'tax' => $tax,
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

        $this->cartRepository->create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'quantity' => $quantity,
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

        // Reload the cart to get updated relationships
        $cart->load('product');

        // Get complete cart data with shipping and tax
        $cartData = $this->getUserCart($cart->user_id);
        $itemTotal = $cart->total;
        $itemCount = $this->cartRepository->getCartCount($cart->user_id);

        $message = '';
        if ($quantity >= $cart->product->stock) {
            $message = 'Maximum quantity reached for this product.';
        }

        return [
            'success' => true,
            'message' => $message,
            'subtotal' => $cartData['subtotal'],
            'shipping_charges' => $cartData['shipping_charges'],
            'tax' => $cartData['tax'],
            'cart_total' => $cartData['total'],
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

        $cartEmpty = $this->cartRepository->getUserCart($userId)->isEmpty();

        if ($cartEmpty) {
            return [
                'success' => true,
                'message' => 'Item removed from cart.',
                'subtotal' => 0.00,
                'shipping_charges' => 0.00,
                'tax' => 0.00,
                'cart_total' => 0.00,
                'item_count' => 0,
                'cart_empty' => true
            ];
        }

        // Get updated cart data with shipping and tax
        $cartData = $this->getUserCart($userId);
        $itemCount = $this->cartRepository->getCartCount($userId);

        return [
            'success' => true,
            'message' => 'Item removed from cart.',
            'subtotal' => $cartData['subtotal'],
            'shipping_charges' => $cartData['shipping_charges'],
            'tax' => $cartData['tax'],
            'cart_total' => $cartData['total'],
            'item_count' => $itemCount,
            'cart_empty' => false
        ];
    }

    /**
     * Clear user's cart
     */
    public function clearCart(int $userId): bool
    {
        return $this->cartRepository->clearCart($userId);
    }

    /**
     * Calculate shipping charges
     * Free shipping for orders above ₹1000
     */
    protected function calculateShipping(float $subtotal): float
    {
        // Ensure subtotal is a valid number
        $subtotal = (float) $subtotal;
        
        // No shipping charge if subtotal is 0 (empty cart or all items out of stock)
        if ($subtotal <= 0) {
            return 0.00;
        }
        
        // Free shipping above 1000
        if ($subtotal >= 1000.00) {
            return 0.00;
        }
        
        return 50.00;
    }

    /**
     * Calculate tax (GST)
     */
    protected function calculateTax(float $subtotal): float
    {
        // 3% GST
        return round($subtotal * 0.03, 2);
    }
}
