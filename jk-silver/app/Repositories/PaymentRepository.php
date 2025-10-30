<?php

namespace App\Repositories;

use App\Models\Order;

class PaymentRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    /**
     * Update payment verification details
     */
    public function updatePaymentVerification(Order $order, array $paymentData): bool
    {
        return $this->update($order, $paymentData);
    }

    /**
     * Mark payment as failed
     */
    public function markPaymentFailed(Order $order, string $errorDescription): bool
    {
        return $this->update($order, [
            'payment_status' => 'failed',
            'notes' => 'Payment failed: ' . $errorDescription
        ]);
    }
}
