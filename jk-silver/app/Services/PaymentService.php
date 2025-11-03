<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\PaymentRepository;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentService
{
    protected PaymentRepository $paymentRepository;
    protected CartRepository $cartRepository;
    protected ProductRepository $productRepository;

    public function __construct(
        PaymentRepository $paymentRepository,
        CartRepository $cartRepository,
        ProductRepository $productRepository
    ) {
        $this->paymentRepository = $paymentRepository;
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
    }

    /**
     * Verify Razorpay payment
     */
    public function verifyPayment(array $paymentData, int $orderId, int $userId): array
    {
        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));

            // Verify signature
            $attributes = [
                'razorpay_order_id' => $paymentData['razorpay_order_id'],
                'razorpay_payment_id' => $paymentData['razorpay_payment_id'],
                'razorpay_signature' => $paymentData['razorpay_signature']
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Get order
            $order = Order::findOrFail($orderId);

            // Verify order belongs to current user
            if ($order->user_id !== $userId) {
                return [
                    'success' => false,
                    'message' => 'Unauthorized access',
                    'status_code' => 403
                ];
            }

            // Update order - keep status as 'pending' even after payment
            $this->paymentRepository->updatePaymentVerification($order, [
                'razorpay_payment_id' => $paymentData['razorpay_payment_id'],
                'razorpay_signature' => $paymentData['razorpay_signature'],
                'payment_status' => 'paid',
                'payment_date' => now(),
                'status' => 'pending',
            ]);

            // Decrease stock for all ordered items
            $this->decreaseStockForOrder($order);

            // Clear only items with stock from cart, keep out-of-stock items
            $this->cartRepository->clearAvailableItems($userId);

            return [
                'success' => true,
                'redirect' => route('orders.success', $order->id)
            ];

        } catch (SignatureVerificationError $e) {
            Log::error('Razorpay signature verification failed: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Payment verification failed. Please contact support.',
                'status_code' => 400
            ];

        } catch (\Exception $e) {
            Log::error('Payment verification error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'An error occurred. Please contact support.',
                'status_code' => 500
            ];
        }
    }

    /**
     * Handle payment failure
     */
    public function handlePaymentFailure(int $orderId, int $userId, ?string $errorDescription = null): array
    {
        try {
            $order = Order::findOrFail($orderId);

            // Verify order belongs to current user
            if ($order->user_id !== $userId) {
                return [
                    'success' => false,
                    'message' => 'Unauthorized access',
                    'redirect' => route('home')
                ];
            }

            // Update order status
            $this->paymentRepository->markPaymentFailed(
                $order, 
                $errorDescription ?? 'Unknown error'
            );

            return [
                'success' => true,
                'redirect' => route('orders.failed', $order->id)
            ];

        } catch (\Exception $e) {
            Log::error('Payment failed handler error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Something went wrong.',
                'redirect' => route('cart.index')
            ];
        }
    }

    /**
     * Decrease stock for all order items through relationships
     */
    protected function decreaseStockForOrder(Order $order): void
    {
        // Load order items with product relationship
        $order->load('items.product');

        foreach ($order->items as $orderItem) {
            if ($orderItem->product) {
                $this->productRepository->decreaseStock(
                    $orderItem->product,
                    $orderItem->quantity
                );
                
                Log::info('Stock decreased', [
                    'order_id' => $order->id,
                    'product_id' => $orderItem->product_id,
                    'quantity' => $orderItem->quantity,
                    'remaining_stock' => $orderItem->product->fresh()->stock
                ]);
            }
        }
    }
}
