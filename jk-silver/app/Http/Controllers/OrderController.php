<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display user's orders
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        // Verify order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $order->load('items.product');

        return view('user.orders.show', compact('order'));
    }

    /**
     * Order success page
     */
    public function success(Order $order)
    {
        // Verify order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        $order->load('items.product');

        return view('user.orders.success', compact('order'));
    }

    /**
     * Order failed page
     */
    public function failed(Order $order)
    {
        // Verify order belongs to current user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        return view('user.orders.failed', compact('order'));
    }

    /**
     * Cancel a pending order (user-initiated)
     */
    public function cancel(Order $order, Request $request)
    {
        // Ensure the order belongs to the authenticated user
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access');
        }

        // Only allow cancellation when current status is pending
        if ($order->status !== 'pending') {
            return redirect()
                ->back()
                ->with('error', 'This order can no longer be cancelled.');
        }

        $order->status = 'cancelled';
        $order->save();

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Your order has been cancelled.');
    }
}
