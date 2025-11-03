<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\Order\UpdateOrderStatusRequest;
use App\Http\Requests\Order\UpdatePaymentStatusRequest;
use App\Http\Requests\Order\AddOrderNoteRequest;
use App\Services\OrderService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
    /**
     * Display all orders
     */
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->status,
            'payment_status' => $request->payment_status,
            'search' => $request->search,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];

        $orders = $this->orderService->getFilteredOrders($filters, 20);
        $stats = $this->orderService->getStatistics();

        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Display a specific order
     */
    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update order status
     */
    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $this->orderService->updateStatus($order, $request->input('status'));

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(UpdatePaymentStatusRequest $request, Order $order)
    {
        $this->orderService->updatePaymentStatus($order, $request->input('payment_status'));

        return redirect()->back()->with('success', 'Payment status updated successfully!');
    }

    /**
     * Add notes to order
     */
    public function addNote(AddOrderNoteRequest $request, Order $order)
    {
        $this->orderService->addNote($order, $request->input('notes'));

        return redirect()->back()->with('success', 'Note added successfully!');
    }

    /**
     * Delete order (soft delete)
     */
    public function destroy(Order $order)
    {
        $this->orderService->deleteOrder($order);
        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }

    /**
     * View trashed orders
     */
    public function trashed()
    {
        $orders = $this->orderService->getTrashedOrders(20);

        return view('admin.orders.trashed', compact('orders'));
    }

    /**
     * Restore trashed order
     */
    public function restore($id)
    {
        $this->orderService->restoreOrder($id);

        return redirect()->route('admin.orders.trashed')
            ->with('success', 'Order restored successfully!');
    }

    /**
     * Export orders to CSV
     */
    public function export(Request $request)
    {
        $filters = [
            'status' => $request->status,
            'payment_status' => $request->payment_status,
            'date_from' => $request->date_from,
            'date_to' => $request->date_to,
        ];

        $orders = $this->orderService->getOrdersForExport($filters);
        $exportData = $this->orderService->generateExportData($orders);

        $filename = 'orders_' . now()->format('Y-m-d_His') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($exportData) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers (26 columns)
            fputcsv($file, [
                'Order Number',
                'Order Date',
                'Customer Name',
                'Customer Email',
                'Customer Phone',
                'Shipping Address',
                'City',
                'State',
                'Pincode',
                'Items Count',
                'Subtotal',
                'Tax',
                'Shipping Charges',
                'Total Amount',
                'Payment Method',
                'Payment Status',
                'Payment Date',
                'Razorpay Payment ID',
                'Razorpay Order ID',
                'Order Status',
                'Refund Status',
                'Refund Amount',
                'Refund Date',
                'Razorpay Refund ID',
                'Notes'
            ]);

            // Add data rows
            foreach ($exportData as $row) {
                fputcsv($file, array_values($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
