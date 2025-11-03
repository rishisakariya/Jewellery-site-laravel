<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\OrderRepository;
use App\Repositories\CartRepository;
use App\Repositories\ProductRepository;
use App\Services\RefundService;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;

class OrderService
{
    protected OrderRepository $orderRepository;
    protected CartRepository $cartRepository;
    protected ProductRepository $productRepository;
    protected RefundService $refundService;

    public function __construct(
        OrderRepository $orderRepository,
        CartRepository $cartRepository,
        ProductRepository $productRepository,
        RefundService $refundService
    ) {
        $this->orderRepository = $orderRepository;
        $this->cartRepository = $cartRepository;
        $this->productRepository = $productRepository;
        $this->refundService = $refundService;
    }

    /**
     * Get user's orders
     */
    public function getUserOrders(int $userId, int $perPage = 10): LengthAwarePaginator
    {
        return $this->orderRepository->getUserOrders($userId, $perPage);
    }

    /**
     * Get order by ID with authorization check
     */
    public function getOrderForUser(int $orderId, int $userId): ?Order
    {
        $order = $this->orderRepository->findWithRelations($orderId);
        
        if ($order && $order->user_id !== $userId) {
            return null;
        }

        return $order;
    }

    /**
     * Cancel order with automatic refund for paid orders
     */
    public function cancelOrder(Order $order, int $userId): array
    {
        // Verify ownership
        if ($order->user_id !== $userId) {
            return [
                'success' => false,
                'message' => 'Unauthorized access'
            ];
        }

        // Check if order can be cancelled
        if (!$order->canBeCancelled()) {
            return [
                'success' => false,
                'message' => 'This order can no longer be cancelled.'
            ];
        }

        // Check if order is paid and needs refund
        if ($order->payment_status === 'paid' && !empty($order->razorpay_payment_id)) {
            // Process refund
            $refundResult = $this->refundService->processRefund(
                $order, 
                'Order cancelled by customer'
            );

            // Update order status to cancelled
            $this->orderRepository->updateStatus($order, 'cancelled');

            // Restore stock if order was paid
            if ($order->payment_status === 'paid') {
                $this->restoreStockForOrder($order);
            }

            if ($refundResult['success']) {
                // Update payment status to refunded
                $this->orderRepository->updatePaymentStatus($order, 'refunded');
                
                return [
                    'success' => true,
                    'message' => 'Your order has been cancelled and refund has been processed. The amount will be credited to your account within 5-7 business days.'
                ];
            } else {
                // Order cancelled but refund failed
                return [
                    'success' => true,
                    'message' => 'Your order has been cancelled. However, there was an issue processing the refund. Please contact support.',
                    'refund_failed' => true
                ];
            }
        }

        // No payment or unpaid order - just cancel
        $this->orderRepository->updateStatus($order, 'cancelled');

        // Restore stock if order was paid (edge case)
        if ($order->payment_status === 'paid') {
            $this->restoreStockForOrder($order);
        }

        return [
            'success' => true,
            'message' => 'Your order has been cancelled.'
        ];
    }

    /**
     * Get filtered orders for admin
     */
    public function getFilteredOrders(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        return $this->orderRepository->getFilteredOrders($filters, $perPage);
    }

    /**
     * Get order statistics
     */
    public function getStatistics(): array
    {
        return $this->orderRepository->getStatistics();
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, string $status): bool
    {
        return $this->orderRepository->updateStatus($order, $status);
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Order $order, string $paymentStatus): bool
    {
        $paymentDate = null;
        if ($paymentStatus === 'paid' && !$order->payment_date) {
            $paymentDate = now()->toDateTimeString();
        }

        return $this->orderRepository->updatePaymentStatus($order, $paymentStatus, $paymentDate);
    }

    /**
     * Add note to order
     */
    public function addNote(Order $order, string $note): bool
    {
        return $this->orderRepository->addNote($order, $note);
    }

    /**
     * Get trashed orders
     */
    public function getTrashedOrders(int $perPage = 20): LengthAwarePaginator
    {
        return $this->orderRepository->getTrashed($perPage);
    }

    /**
     * Restore trashed order
     */
    public function restoreOrder(int $id): bool
    {
        return $this->orderRepository->restore($id);
    }

    /**
     * Delete order
     */
    public function deleteOrder(Order $order): bool
    {
        return $this->orderRepository->delete($order);
    }

    /**
     * Get orders for export
     */
    public function getOrdersForExport(array $filters): Collection
    {
        return $this->orderRepository->getForExport($filters);
    }

    /**
     * Generate CSV export data
     */
    public function generateExportData(Collection $orders): array
    {
        $data = [];
        
        foreach ($orders as $order) {
            $data[] = [
                'order_number' => $order->order_number,
                'order_date' => $order->created_at->format('Y-m-d H:i:s'),
                'customer_name' => $order->customer_name,
                'customer_email' => $order->customer_email,
                'customer_phone' => $order->customer_phone,
                'shipping_address' => $order->shipping_address,
                'city' => $order->city,
                'state' => $order->state,
                'pincode' => $order->pincode,
                'items_count' => $order->items->count(),
                'subtotal' => $order->subtotal,
                'tax' => $order->tax,
                'shipping_charges' => $order->shipping_charges,
                'total_amount' => $order->total_amount,
                'payment_method' => strtoupper($order->payment_method),
                'payment_status' => ucfirst($order->payment_status),
                'payment_date' => $order->payment_date ? $order->payment_date->format('Y-m-d H:i:s') : '',
                'razorpay_payment_id' => $order->razorpay_payment_id ?? '',
                'razorpay_order_id' => $order->razorpay_order_id ?? '',
                'order_status' => ucfirst($order->status),
                'refund_status' => $order->refund_status ? ucfirst($order->refund_status) : '',
                'refund_amount' => $order->refund_amount ?? '',
                'refund_date' => $order->refund_date ? $order->refund_date->format('Y-m-d H:i:s') : '',
                'razorpay_refund_id' => $order->razorpay_refund_id ?? '',
                'notes' => $order->notes ?? ''
            ];
        }

        return $data;
    }

    /**
     * Clear user's cart after successful order
     */
    public function clearUserCart(int $userId): bool
    {
        return $this->cartRepository->clearCart($userId);
    }

    /**
     * Update payment details after verification
     */
    public function updatePaymentDetails(Order $order, array $paymentData): bool
    {
        return $this->orderRepository->updatePaymentDetails($order, $paymentData);
    }

    /**
     * Find order by Razorpay order ID
     */
    public function findByRazorpayOrderId(string $razorpayOrderId): ?Order
    {
        return $this->orderRepository->findByRazorpayOrderId($razorpayOrderId);
    }

    /**
     * Restore stock for all order items when order is cancelled
     */
    protected function restoreStockForOrder(Order $order): void
    {
        // Load order items with product relationship
        $order->load('items.product');

        foreach ($order->items as $orderItem) {
            if ($orderItem->product) {
                // Increase stock back
                $this->productRepository->increaseStock(
                    $orderItem->product,
                    $orderItem->quantity
                );
                
                Log::info('Stock restored', [
                    'order_id' => $order->id,
                    'product_id' => $orderItem->product_id,
                    'quantity' => $orderItem->quantity,
                    'restored_stock' => $orderItem->product->fresh()->stock
                ]);
            }
        }
    }
}
