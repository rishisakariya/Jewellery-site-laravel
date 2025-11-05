<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\CheckoutRepository;
use App\Repositories\CartRepository;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class CheckoutService
{
    protected CheckoutRepository $checkoutRepository;
    protected CartRepository $cartRepository;

    public function __construct(
        CheckoutRepository $checkoutRepository,
        CartRepository $cartRepository
    ) {
        $this->checkoutRepository = $checkoutRepository;
        $this->cartRepository = $cartRepository;
    }

    /**
     * Get cart data for checkout
     */
    public function getCartData(int $userId): array
    {
        $cartItems = $this->cartRepository->getUserCart($userId);

        if ($cartItems->isEmpty()) {
            return [
                'success' => false,
                'message' => 'Your cart is empty.',
                'data' => null
            ];
        }

        // Filter out items with 0 stock
        $availableItems = $cartItems->filter(function ($item) {
            return $item->product && $item->product->stock > 0;
        });

        if ($availableItems->isEmpty()) {
            return [
                'success' => false,
                'message' => 'All items in your cart are currently out of stock.',
                'data' => null
            ];
        }

        $subtotal = (float) $availableItems->sum('total');
        $shippingCharges = $this->calculateShipping($subtotal);
        $tax = $this->calculateTax($subtotal);
        $total = $subtotal + $shippingCharges + $tax;

        return [
            'success' => true,
            'data' => [
                'cartItems' => $availableItems,
                'subtotal' => $subtotal,
                'shippingCharges' => $shippingCharges,
                'tax' => $tax,
                'total' => $total
            ]
        ];
    }

    /**
     * Create order and Razorpay order
     */
    public function createOrder(int $userId, array $customerData): array
    {
        try {
            DB::beginTransaction();

            // Get cart items
            $cartItems = $this->cartRepository->getUserCart($userId);

            if ($cartItems->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'Your cart is empty.'
                ];
            }

            // Filter out items with 0 stock
            $availableItems = $cartItems->filter(function ($item) {
                return $item->product && $item->product->stock > 0;
            });

            if ($availableItems->isEmpty()) {
                return [
                    'success' => false,
                    'message' => 'All items in your cart are currently out of stock.'
                ];
            }

            // Validate stock availability for each item
            foreach ($availableItems as $item) {
                if ($item->quantity > $item->product->stock) {
                    return [
                        'success' => false,
                        'message' => "Insufficient stock for {$item->product->name}. Only {$item->product->stock} available."
                    ];
                }
            }

            // Calculate totals
            $subtotal = (float) $availableItems->sum('total');
            $shippingCharges = $this->calculateShipping($subtotal);
            $tax = $this->calculateTax($subtotal);
            $totalAmount = $subtotal + $shippingCharges + $tax;

            // Prepare order data
            $orderData = [
                'order_number' => Order::generateOrderNumber(),
                'user_id' => $userId,
                'customer_name' => $customerData['customer_name'],
                'customer_email' => $customerData['customer_email'],
                'customer_phone' => $customerData['customer_phone'],
                'shipping_address' => $customerData['shipping_address'],
                'city' => $customerData['city'],
                'state' => $customerData['state'],
                'pincode' => $customerData['pincode'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_charges' => $shippingCharges,
                'total_amount' => $totalAmount,
                'payment_method' => $customerData['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ];

            // Prepare items data
            $items = [];
            foreach ($availableItems as $cartItem) {
                $items[] = [
                    'product_id' => $cartItem->product_id,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->total,
                ];
            }

            // Create order
            $order = $this->checkoutRepository->createOrderWithItems($orderData, $items);

            // If payment method is Razorpay, create Razorpay order
            if ($customerData['payment_method'] === 'razorpay') {
                $razorpayData = $this->createRazorpayOrder($order, $totalAmount);
                
                if (!$razorpayData['success']) {
                    DB::rollBack();
                    return $razorpayData;
                }

                DB::commit();

                return [
                    'success' => true,
                    'order_id' => $order->id,
                    'razorpay_order_id' => $razorpayData['razorpay_order_id'],
                    'razorpay_key' => $razorpayData['razorpay_key'],
                    'amount' => $totalAmount * 100,
                    'currency' => $razorpayData['currency'],
                    'name' => config('app.name'),
                    'customer_name' => $customerData['customer_name'],
                    'customer_email' => $customerData['customer_email'],
                    'customer_phone' => $customerData['customer_phone'],
                ];
            }

            DB::commit();

            return [
                'success' => false,
                'message' => 'Invalid payment method.'
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            
            return [
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create Razorpay order
     */
    protected function createRazorpayOrder(Order $order, float $totalAmount): array
    {
        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            
            $razorpayOrder = $api->order->create([
                'receipt' => $order->order_number,
                'amount' => $totalAmount * 100, // Amount in paise
                'currency' => config('razorpay.currency'),
                'payment_capture' => 1
            ]);

            // Update order with Razorpay order ID
            $this->checkoutRepository->updateRazorpayOrderId($order, $razorpayOrder['id']);

            return [
                'success' => true,
                'razorpay_order_id' => $razorpayOrder['id'],
                'razorpay_key' => config('razorpay.key'),
                'currency' => config('razorpay.currency'),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to create Razorpay order: ' . $e->getMessage()
            ];
        }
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
