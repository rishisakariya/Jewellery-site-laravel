<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
            
        $total = $cartItems->sum('total');
        
        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $request->input('quantity', 1);
        $price = $product->sale_price ?? $product->price;
        $total = $price * $quantity;

        // Check if product already in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingCartItem) {
            $existingCartItem->update([
                'quantity' => $existingCartItem->quantity + $quantity,
                'total' => $existingCartItem->total + $total,
            ]);
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $total,
            ]);
        }

        // Use 'success' flash message which will be handled by the global alert component
        return redirect()
            ->route('cart.index')
            ->with('success', 'Product added to cart successfully!');
    }

    public function update(Request $request, Cart $cart)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = $request->input('quantity');
        $total = $cart->price * $quantity;

        $cart->update([
            'quantity' => $quantity,
            'total' => $total,
        ]);

        return redirect()->route('cart.index');
    }

    public function remove($id)
    {
        $cart = Cart::findOrFail($id);
        
        // Check if the cart item belongs to the authenticated user
        if ($cart->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }
        
        $cart->delete();

        return back()->with('success', 'Item removed from cart.');
    }
}
