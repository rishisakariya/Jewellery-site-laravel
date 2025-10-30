<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use App\Repositories\CartRepository;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected OrderService $orderService;
    protected CartRepository $cartRepository;

    public function __construct(OrderService $orderService, CartRepository $cartRepository)
    {
        $this->orderService = $orderService;
        $this->cartRepository = $cartRepository;
    }
    /**
     * Display user's orders
     */
    public function index()
    {
        $orders = $this->orderService->getUserOrders(Auth::id(), 15);

        return view('user.orders.index', compact('orders'));
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        $orderData = $this->orderService->getOrderForUser($order->id, Auth::id());

        if (!$orderData) {
            abort(403, 'Unauthorized access');
        }

        return view('user.orders.show', ['order' => $orderData]);
    }

    /**
     * Order success page
     */
    public function success(Order $order)
    {
        $orderData = $this->orderService->getOrderForUser($order->id, Auth::id());

        if (!$orderData) {
            abort(403, 'Unauthorized access');
        }

        // Check if there are remaining items in cart (out-of-stock items)
        $remainingCartItems = $this->cartRepository->getUserCart(Auth::id());
        $hasOutOfStockItems = $remainingCartItems->filter(fn($item) => $item->product && $item->product->stock <= 0)->count() > 0;

        return view('user.orders.success', [
            'order' => $orderData,
            'hasOutOfStockItems' => $hasOutOfStockItems
        ]);
    }

    /**
     * Order failed page
     */
    public function failed(Order $order)
    {
        $orderData = $this->orderService->getOrderForUser($order->id, Auth::id());

        if (!$orderData) {
            abort(403, 'Unauthorized access');
        }

        return view('user.orders.failed', ['order' => $orderData]);
    }

    /**
     * Cancel a pending order (user-initiated)
     */
    public function cancel(Order $order)
    {
        $result = $this->orderService->cancelOrder($order, Auth::id());

        if (!$result['success']) {
            return redirect()
                ->back()
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', $result['message']);
    }
}
