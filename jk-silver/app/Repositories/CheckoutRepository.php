<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\OrderItem;

class CheckoutRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    /**
     * Create order with items
     */
    public function createOrderWithItems(array $orderData, array $items): Order
    {
        $order = $this->create($orderData);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total'],
            ]);
        }

        return $order->load('items.product');
    }

    /**
     * Update order with Razorpay order ID
     */
    public function updateRazorpayOrderId(Order $order, string $razorpayOrderId): bool
    {
        return $this->update($order, ['razorpay_order_id' => $razorpayOrderId]);
    }
}
