<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;

class PaymentController extends Controller
{
    /**
     * Verify Razorpay payment
     */
    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
            'order_id' => 'required|exists:orders,id'
        ]);

        try {
            $api = new Api(config('razorpay.key'), config('razorpay.secret'));

            // Verify signature
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            // Get order
            $order = Order::findOrFail($request->order_id);

            // Verify order belongs to current user
            if ($order->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            // Update order - keep status as 'pending' even after payment
            $order->update([
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature,
                'payment_status' => 'paid',
                'payment_date' => now(),
                // Status remains 'pending' as per requirement
                'status' => 'pending',
            ]);

            // Clear cart
            Cart::where('user_id', Auth::id())->delete();

            return response()->json([
                'success' => true,
                'redirect' => route('orders.success', $order->id)
            ]);

        } catch (SignatureVerificationError $e) {
            Log::error('Razorpay signature verification failed: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed. Please contact support.'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Payment verification error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'An error occurred. Please contact support.'
            ], 500);
        }
    }

    /**
     * Handle payment failure
     */
    public function paymentFailed(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'error_code' => 'nullable|string',
            'error_description' => 'nullable|string',
        ]);

        try {
            $order = Order::findOrFail($request->order_id);

            // Verify order belongs to current user
            if ($order->user_id !== Auth::id()) {
                return redirect()->route('home')->with('error', 'Unauthorized access');
            }

            // Update order status
            $order->update([
                'payment_status' => 'failed',
                'notes' => 'Payment failed: ' . ($request->error_description ?? 'Unknown error')
            ]);

            return redirect()->route('orders.failed', $order->id);

        } catch (\Exception $e) {
            Log::error('Payment failed handler error: ' . $e->getMessage());
            return redirect()->route('cart.index')->with('error', 'Something went wrong.');
        }
    }
}
