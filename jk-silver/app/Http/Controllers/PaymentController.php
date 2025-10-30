<?php

namespace App\Http\Controllers;

use App\Http\Requests\Payment\VerifyPaymentRequest;
use App\Http\Requests\Payment\PaymentFailedRequest;
use App\Services\PaymentService;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    protected PaymentService $paymentService;

    public function __construct(PaymentService $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    /**
     * Verify Razorpay payment
     */
    public function verifyPayment(VerifyPaymentRequest $request)
    {
        $paymentData = [
            'razorpay_payment_id' => $request->input('razorpay_payment_id'),
            'razorpay_order_id' => $request->input('razorpay_order_id'),
            'razorpay_signature' => $request->input('razorpay_signature')
        ];

        $result = $this->paymentService->verifyPayment(
            $paymentData,
            $request->input('order_id'),
            Auth::id()
        );

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], $result['status_code']);
        }

        return response()->json($result);
    }

    /**
     * Handle payment failure
     */
    public function paymentFailed(PaymentFailedRequest $request)
    {
        $result = $this->paymentService->handlePaymentFailure(
            $request->input('order_id'),
            Auth::id(),
            $request->input('error_description')
        );

        if (!$result['success'] && isset($result['message'])) {
            return redirect($result['redirect'])->with('error', $result['message']);
        }

        return redirect($result['redirect']);
    }
}
