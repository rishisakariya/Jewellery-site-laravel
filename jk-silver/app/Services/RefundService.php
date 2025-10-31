<?php

namespace App\Services;

use App\Models\Order;
use App\Repositories\PaymentRepository;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;

class RefundService
{
    protected PaymentRepository $paymentRepository;

    public function __construct(PaymentRepository $paymentRepository)
    {
        $this->paymentRepository = $paymentRepository;
    }

    /**
     * Process refund for a paid order
     */
    public function processRefund(Order $order, ?string $reason = null): array
    {
        try {
            // Validate order is eligible for refund
            if (!$this->isEligibleForRefund($order)) {
                return [
                    'success' => false,
                    'message' => 'This order is not eligible for refund.'
                ];
            }

            // Initialize Razorpay API
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));

            // Calculate refund amount (full refund)
            $refundAmount = $order->total_amount * 100; // Convert to paise

            // Create refund via Razorpay
            $refund = $api->payment->fetch($order->razorpay_payment_id)->refund([
                'amount' => $refundAmount,
                'speed' => 'normal',
                'notes' => [
                    'order_number' => $order->order_number,
                    'reason' => $reason ?? 'Order cancelled by customer'
                ],
                'receipt' => 'refund_' . $order->order_number
            ]);

            // Update order with refund details
            $this->paymentRepository->updateRefundDetails($order, [
                'refund_status' => 'processed',
                'razorpay_refund_id' => $refund->id,
                'refund_amount' => $order->total_amount,
                'refund_date' => now(),
                'refund_notes' => $reason ?? 'Order cancelled - full refund processed'
            ]);

            Log::info('Refund processed successfully', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'refund_id' => $refund->id,
                'amount' => $order->total_amount
            ]);

            return [
                'success' => true,
                'message' => 'Refund has been processed successfully. Amount will be credited to your account within 5-7 business days.',
                'refund_id' => $refund->id
            ];

        } catch (\Razorpay\Api\Errors\BadRequestError $e) {
            Log::error('Razorpay refund failed', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            // Mark refund as failed
            $this->paymentRepository->updateRefundDetails($order, [
                'refund_status' => 'failed',
                'refund_notes' => 'Refund failed: ' . $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Refund processing failed. Please contact support.'
            ];

        } catch (\Exception $e) {
            Log::error('Refund processing error', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            // Mark refund as failed
            $this->paymentRepository->updateRefundDetails($order, [
                'refund_status' => 'failed',
                'refund_notes' => 'System error during refund: ' . $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'An error occurred while processing refund. Please contact support.'
            ];
        }
    }

    /**
     * Check if order is eligible for refund
     */
    protected function isEligibleForRefund(Order $order): bool
    {
        // Order must be paid
        if ($order->payment_status !== 'paid') {
            return false;
        }

        // Must have razorpay payment ID
        if (empty($order->razorpay_payment_id)) {
            return false;
        }

        // Should not already have a processed refund
        if ($order->refund_status === 'processed') {
            return false;
        }

        return true;
    }

    /**
     * Check refund status from Razorpay
     */
    public function checkRefundStatus(Order $order): array
    {
        try {
            if (empty($order->razorpay_refund_id)) {
                return [
                    'success' => false,
                    'message' => 'No refund found for this order.'
                ];
            }

            $api = new Api(config('razorpay.key'), config('razorpay.secret'));
            $refund = $api->refund->fetch($order->razorpay_refund_id);

            return [
                'success' => true,
                'status' => $refund->status,
                'amount' => $refund->amount / 100,
                'created_at' => date('Y-m-d H:i:s', $refund->created_at)
            ];

        } catch (\Exception $e) {
            Log::error('Refund status check error', [
                'order_id' => $order->id,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'Unable to fetch refund status.'
            ];
        }
    }
}
