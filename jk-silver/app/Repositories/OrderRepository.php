<?php

namespace App\Repositories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository extends BaseRepository
{
    public function __construct(Order $model)
    {
        parent::__construct($model);
    }

    /**
     * Get orders with relationships
     */
    public function getWithRelations(array $relations = ['user', 'items']): Collection
    {
        return $this->model->with($relations)->get();
    }

    /**
     * Get user's orders with pagination
     */
    public function getUserOrders(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->with('items.product')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get order by ID with relationships
     */
    public function findWithRelations(int $id, array $relations = ['user', 'items.product']): ?Order
    {
        return $this->model->with($relations)->find($id);
    }

    /**
     * Get filtered and paginated orders for admin
     */
    public function getFilteredOrders(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->with(['user', 'items']);

        // Filter by status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter by payment status
        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        // Search by order number or customer details
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Get order statistics
     */
    public function getStatistics(): array
    {
        $currentMonth = now()->startOfMonth();
        
        return [
            'total' => $this->model->count(),
            'pending' => $this->model->where('status', 'pending')->count(),
            'processing' => $this->model->where('status', 'processing')->count(),
            'shipped' => $this->model->where('status', 'shipped')->count(),
            'delivered' => $this->model->where('status', 'delivered')->count(),
            'cancelled' => $this->model->where('status', 'cancelled')->count(),
            'total_revenue' => $this->model->where('payment_status', 'paid')->sum('total_amount'),
            'current_month_revenue' => $this->model
                ->where('payment_status', 'paid')
                ->where('created_at', '>=', $currentMonth)
                ->sum('total_amount'),
            'pending_payment' => $this->model->where('payment_status', 'pending')->sum('total_amount'),
        ];
    }

    /**
     * Get trashed orders
     */
    public function getTrashed(int $perPage = 20): LengthAwarePaginator
    {
        return $this->model->onlyTrashed()
            ->with(['user', 'items'])
            ->orderBy('deleted_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Restore trashed order
     */
    public function restore(int $id): bool
    {
        $order = $this->model->onlyTrashed()->findOrFail($id);
        $restored = $order->restore();
        
        if ($restored) {
            // Clear the deleted_by column after successful restore
            $order->update(['deleted_by' => null]);
        }
        
        return $restored;
    }

    /**
     * Get orders for export with filters
     */
    public function getForExport(array $filters): Collection
    {
        $query = $this->model->with(['user', 'items']);

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['payment_status'])) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Update order status
     */
    public function updateStatus(Order $order, string $status): bool
    {
        return $this->update($order, ['status' => $status]);
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Order $order, string $paymentStatus, ?string $paymentDate = null): bool
    {
        $data = ['payment_status' => $paymentStatus];
        
        if ($paymentStatus === 'paid' && !$order->payment_date && $paymentDate) {
            $data['payment_date'] = $paymentDate;
        }

        return $this->update($order, $data);
    }

    /**
     * Add note to order
     */
    public function addNote(Order $order, string $note): bool
    {
        $existingNotes = $order->notes ? $order->notes . "\n\n" : '';
        $newNote = "[" . now()->format('d M Y, h:i A') . "] " . $note;

        return $this->update($order, ['notes' => $existingNotes . $newNote]);
    }

    /**
     * Find order by Razorpay order ID
     */
    public function findByRazorpayOrderId(string $razorpayOrderId): ?Order
    {
        return $this->model->where('razorpay_order_id', $razorpayOrderId)->first();
    }

    /**
     * Update payment details
     */
    public function updatePaymentDetails(Order $order, array $paymentData): bool
    {
        return $this->update($order, $paymentData);
    }
}
