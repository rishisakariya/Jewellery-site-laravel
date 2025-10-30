<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Repositories\OrderRepository;
use App\Repositories\CartRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    protected OrderRepository $orderRepository;
    protected CartRepository $cartRepository;

    public function __construct(
        OrderRepository $orderRepository,
        CartRepository $cartRepository
    ) {
        $this->orderRepository = $orderRepository;
        $this->cartRepository = $cartRepository;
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
     * Cancel order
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

        // Only allow cancellation for pending orders
        if ($order->status !== 'pending') {
            return [
                'success' => false,
                'message' => 'This order can no longer be cancelled.'
            ];
        }

        $this->orderRepository->updateStatus($order, 'cancelled');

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
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'customer_name' => $order->customer_name,
                'email' => $order->customer_email,
                'phone' => $order->customer_phone,
                'items' => $order->items->count(),
                'subtotal' => $order->subtotal,
                'tax' => $order->tax,
                'shipping' => $order->shipping_charges,
                'total' => $order->total_amount,
                'payment_method' => strtoupper($order->payment_method),
                'payment_status' => ucfirst($order->payment_status),
                'order_status' => ucfirst($order->status)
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
}
