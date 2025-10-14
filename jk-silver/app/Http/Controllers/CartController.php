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
        
        $adjustedItems = [];
        
        // Check and adjust cart quantities based on available stock
        foreach ($cartItems as $item) {
            if ($item->product) {
                // If cart quantity exceeds available stock, adjust it
                if ($item->quantity > $item->product->stock) {
                    if ($item->product->stock > 0) {
                        // Adjust quantity to match available stock
                        $item->quantity = $item->product->stock;
                        $item->total = $item->price * $item->quantity;
                        $item->save();
                        
                        $adjustedItems[] = $item->product->name;
                    } else {
                        // Stock is zero, keep the item but mark as out of stock
                        // Don't delete it, just let the user know
                    }
                }
            }
        }
        
        // Show message if any items were adjusted
        if (count($adjustedItems) > 0) {
            session()->flash('warning', 'Some items in your cart have been adjusted due to stock availability: ' . implode(', ', $adjustedItems));
        }
            
        // Calculate total only for items with available stock
        $total = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('total');
        
        return view('user.cart.index', compact('cartItems', 'total'));
    }

    public function addToCart(Request $request, Product $product)
    {
        // Check if product is in stock
        if ($product->stock <= 0) {
            return back()->with('error', 'This product is currently out of stock.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $product->stock,
        ], [
            'quantity.max' => 'Only ' . $product->stock . ' items available in stock.',
        ]);

        $quantity = $request->input('quantity', 1);
        
        // Check if product already in cart
        $existingCartItem = Cart::where('user_id', Auth::id())
            ->where('product_id', $product->id)
            ->first();

        if ($existingCartItem) {
            // Product is already in cart, no changes made
            return back()->with('info', 'Product is already in your cart.');
        } else {
            $price = $product->sale_price ?? $product->price;
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $price,
                'total' => $price * $quantity,
            ]);

            return back()->with('success', 'Product added to cart successfully!');
        }
    }

    public function update(Request $request, Cart $cart)
    {
        // Check if user owns this cart item
        if ($cart->user_id !== Auth::id()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
            }
            abort(403, 'Unauthorized action.');
        }

        // Check if product is still in stock
        if ($cart->product->stock <= 0) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'This product is currently out of stock.'], 400);
            }
            return back()->with('error', 'This product is currently out of stock.');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cart->product->stock,
        ], [
            'quantity.max' => 'Only ' . $cart->product->stock . ' items available in stock.',
        ]);

        $quantity = $request->input('quantity');
        $total = $cart->price * $quantity;

        $cart->update([
            'quantity' => $quantity,
            'total' => $total,
        ]);

        // Calculate new cart total
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        $cartTotal = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('total');
        
        $itemCount = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('quantity');

        // Check if quantity reached maximum
        $message = '';
        if ($quantity == $cart->product->stock) {
            $message = 'Maximum quantity reached for this product.';
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'cart_total' => $cartTotal,
                'item_total' => $total,
                'item_count' => $itemCount,
                'quantity' => $quantity
            ]);
        }

        if ($message) {
            return redirect()->route('cart.index')->with('info', $message);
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
        
        $cart->delete();

        // Calculate new cart total and count
        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();
        
        $cartTotal = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('total');
        
        $itemCount = $cartItems->filter(function($item) {
            return $item->product && $item->product->stock > 0;
        })->sum('quantity');

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item removed from cart.',
                'cart_total' => $cartTotal,
                'item_count' => $itemCount,
                'cart_empty' => $cartItems->isEmpty()
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }
}
