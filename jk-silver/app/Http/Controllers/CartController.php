<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartRequest;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }
    public function index()
    {
        $cartData = $this->cartService->getUserCart(auth()->id());
        
        // Show message if any items were adjusted
        if (count($cartData['adjusted_items']) > 0) {
            session()->flash('warning', 'Some items in your cart have been adjusted due to stock availability: ' . implode(', ', $cartData['adjusted_items']));
        }
        
        return view('user.cart.index', [
            'cartItems' => $cartData['items'],
            'subtotal' => $cartData['subtotal'],
            'shippingCharges' => $cartData['shipping_charges'],
            'tax' => $cartData['tax'],
            'total' => $cartData['total']
        ]);
    }

    public function addToCart(AddToCartRequest $request, Product $product)
    {
        $result = $this->cartService->addToCart(
            auth()->id(),
            $product,
            $request->input('quantity', 1)
        );

        $type = $result['success'] ? 'success' : ($result['message'] === 'Product is already in your cart.' ? 'info' : 'error');
        return back()->with($type, $result['message']);
    }

    public function update(UpdateCartRequest $request, Cart $cart)
    {
        $result = $this->cartService->updateCart($cart, $request->input('quantity'));

        if (!$result['success']) {
            if ($request->ajax()) {
                return response()->json($result, 400);
            }
            return back()->with('error', $result['message']);
        }

        if ($request->ajax()) {
            return response()->json($result);
        }

        if ($result['message']) {
            return redirect()->route('cart.index')->with('info', $result['message']);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request, $id)
    {
        $cart = Cart::findOrFail($id);
        
        // Check if the cart item belongs to the authenticated user
        if ($cart->user_id !== auth()->id()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }
        
        $result = $this->cartService->removeFromCart($cart);

        if ($request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', $result['message']);
    }
}
