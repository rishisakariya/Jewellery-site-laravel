<?php

namespace App\Http\Controllers;

use App\Http\Requests\Checkout\CreateOrderRequest;
use App\Services\CheckoutService;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    protected CheckoutService $checkoutService;

    public function __construct(CheckoutService $checkoutService)
    {
        $this->checkoutService = $checkoutService;
    }
    /**
     * Display the checkout page
     */
    public function index()
    {
        $result = $this->checkoutService->getCartData(Auth::id());

        if (!$result['success']) {
            return redirect()->route('cart.index')
                ->with('error', $result['message']);
        }

        $data = $result['data'];

        return view('user.checkout.index', [
            'cartItems' => $data['cartItems'],
            'subtotal' => $data['subtotal'],
            'shippingCharges' => $data['shippingCharges'],
            'tax' => $data['tax'],
            'total' => $data['total']
        ]);
    }

    /**
     * Create Razorpay order and store in database
     */
    public function createOrder(CreateOrderRequest $request)
    {
        $result = $this->checkoutService->createOrder(Auth::id(), $request->validated());

        if (!$result['success']) {
            $statusCode = isset($result['message']) && str_contains($result['message'], 'cart is empty') ? 400 : 500;
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], $statusCode);
        }

        return response()->json($result);
    }

}
