<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page
     */
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $subtotal = $cartItems->sum('total');
        $shippingCharges = $this->calculateShipping($subtotal);
        $tax = $this->calculateTax($subtotal);
        $total = $subtotal + $shippingCharges + $tax;

        return view('user.checkout.index', compact(
            'cartItems',
            'subtotal',
            'shippingCharges',
            'tax',
            'total'
        ));
    }

    /**
     * Create Razorpay order and store in database
     */
    public function createOrder(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|min:2|max:255|regex:/^[a-zA-Z\s]+$/',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|regex:/^[6-9]\d{9}$/|digits:10',
            'shipping_address' => 'required|string|min:10|max:500',
            'city' => 'required|string|min:2|max:100|regex:/^[a-zA-Z\s]+$/',
            'state' => 'required|string|min:2|max:100|regex:/^[a-zA-Z\s]+$/',
            'pincode' => 'required|string|digits:6|regex:/^[1-9][0-9]{5}$/',
            'payment_method' => 'required|in:razorpay',
        ], [
            'customer_name.required' => 'Full name is required.',
            'customer_name.regex' => 'Name should only contain letters and spaces.',
            'customer_name.min' => 'Name must be at least 2 characters.',
            'customer_email.required' => 'Email address is required.',
            'customer_email.email' => 'Please enter a valid email address.',
            'customer_phone.required' => 'Phone number is required.',
            'customer_phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'customer_phone.digits' => 'Phone number must be exactly 10 digits.',
            'shipping_address.required' => 'Shipping address is required.',
            'shipping_address.min' => 'Address must be at least 10 characters long.',
            'shipping_address.max' => 'Address cannot exceed 500 characters.',
            'city.required' => 'City is required.',
            'city.regex' => 'City name should only contain letters and spaces.',
            'city.min' => 'City name must be at least 2 characters.',
            'state.required' => 'State is required.',
            'state.regex' => 'State name should only contain letters and spaces.',
            'state.min' => 'State name must be at least 2 characters.',
            'pincode.required' => 'Pincode is required.',
            'pincode.digits' => 'Pincode must be exactly 6 digits.',
            'pincode.regex' => 'Please enter a valid Indian pincode.',
            'payment_method.required' => 'Please select a payment method.',
        ]);

        try {
            DB::beginTransaction();

            // Get cart items
            $cartItems = Cart::with('product')
                ->where('user_id', Auth::id())
                ->get();

            if ($cartItems->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Your cart is empty.'
                ], 400);
            }

            // Calculate totals
            $subtotal = $cartItems->sum('total');
            $shippingCharges = $this->calculateShipping($subtotal);
            $tax = $this->calculateTax($subtotal);
            $totalAmount = $subtotal + $shippingCharges + $tax;

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'],
                'city' => $validated['city'],
                'state' => $validated['state'],
                'pincode' => $validated['pincode'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_charges' => $shippingCharges,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            // Create order items
            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $cartItem->product_id,
                    'product_name' => $cartItem->product->name,
                    'product_sku' => $cartItem->product->sku ?? null,
                    'quantity' => $cartItem->quantity,
                    'price' => $cartItem->price,
                    'total' => $cartItem->total,
                ]);
            }

            // If payment method is Razorpay, create Razorpay order
            if ($validated['payment_method'] === 'razorpay') {
                $api = new Api(config('razorpay.key'), config('razorpay.secret'));
                
                $razorpayOrder = $api->order->create([
                    'receipt' => $order->order_number,
                    'amount' => $totalAmount * 100, // Amount in paise
                    'currency' => config('razorpay.currency'),
                    'payment_capture' => 1
                ]);

                // Update order with Razorpay order ID
                $order->update([
                    'razorpay_order_id' => $razorpayOrder['id']
                ]);

                DB::commit();

                return response()->json([
                    'success' => true,
                    'order_id' => $order->id,
                    'razorpay_order_id' => $razorpayOrder['id'],
                    'razorpay_key' => config('razorpay.key'),
                    'amount' => $totalAmount * 100,
                    'currency' => config('razorpay.currency'),
                    'name' => config('app.name'),
                    'customer_name' => $validated['customer_name'],
                    'customer_email' => $validated['customer_email'],
                    'customer_phone' => $validated['customer_phone'],
                ]);
            }

            // Should not reach here due to validation
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Invalid payment method.'
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calculate shipping charges
     */
    private function calculateShipping($subtotal)
    {
        // Free shipping above 1000
        if ($subtotal >= 1000) {
            return 0;
        }
        return 50;
    }

    /**
     * Calculate tax (GST)
     */
    private function calculateTax($subtotal)
    {
        // 3% GST
        return round($subtotal * 0.03, 2);
    }
}
