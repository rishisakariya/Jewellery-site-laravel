@extends('layouts.app')

@push('styles')
<style>
    /* Match site's dark theme */
    .order-card {
        border: 1px solid #1f2430;
        border-radius: .75rem;
        padding: 1rem;
        margin-bottom: 1rem;
        background: #0b0d12;
        color: #e5e7eb;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
        transition: all 0.3s ease;
    }
    
    .order-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.35);
        transform: translateY(-4px);
    }
    
    .order-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #1f2430;
    }
    
    .order-number {
        font-weight: 700;
        color: #f3f4f6;
        font-size: 1rem;
    }
    
    .order-date {
        color: #9ca3af;
        font-size: 0.85rem;
    }
    
    .order-info-row {
        display: flex;
        justify-content: space-between;
        padding: 0.5rem 0;
        align-items: center;
    }
    
    .order-info-label {
        color: #9ca3af;
        font-size: 0.9rem;
    }
    
    .order-info-value {
        font-weight: 600;
        color: #e5e7eb;
        font-size: 0.95rem;
    }
    
    .order-card-footer {
        margin-top: 0.75rem;
        padding-top: 0.75rem;
        border-top: 1px solid #1f2430;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    /* Dark theme table styling */
    .table-dark-theme {
        background: #0b0d12;
        color: #e5e7eb;
        border: 1px solid #1f2430;
        border-radius: .75rem;
        overflow: hidden;
    }
    
    .table-dark-theme thead {
        background: #0f1115;
        border-bottom: 2px solid #1f2430;
    }
    
    .table-dark-theme th {
        color: #d1d5db;
        font-weight: 600;
        padding: 1rem;
        border-bottom: 1px solid #1f2430;
    }
    
    .table-dark-theme td {
        padding: 1rem;
        border-bottom: 1px solid #1f2430;
        color: #e5e7eb;
    }
    
    .table-dark-theme tbody tr {
        transition: background 0.2s ease;
    }
    
    .table-dark-theme tbody tr:hover {
        background: #111316;
    }
    
    .table-responsive {
        border-radius: .75rem;
        overflow: hidden;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">My Orders</h2>

            @if($orders->count() > 0)
                <!-- Desktop Table View -->
                <div class="d-none d-md-block">
                    <div class="table-responsive">
                        <table class="table table-hover table-dark-theme">
                            <thead>
                                <tr>
                                    <th>Order No</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Payment</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>{{ $order->order_number }}</strong>
                                        </td>
                                        <td>{{ $order->created_at->format('d M, Y') }}</td>
                                        <td>{{ $order->items->count() }} item(s)</td>
                                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                            <br>
                                            <small class="text-muted">{{ strtoupper($order->payment_method) }}</small>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }}">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Mobile Card View -->
                <div class="d-md-none">
                    @foreach($orders as $order)
                        <div class="order-card">
                            <div class="order-card-header">
                                <div>
                                    <div class="order-number">{{ $order->order_number }}</div>
                                    <div class="order-date">{{ $order->created_at->format('d M, Y') }}</div>
                                </div>
                                <div>
                                    <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="order-card-body">
                                <div class="order-info-row">
                                    <span class="order-info-label">Items</span>
                                    <span class="order-info-value">{{ $order->items->count() }} item(s)</span>
                                </div>
                                <div class="order-info-row">
                                    <span class="order-info-label">Total Amount</span>
                                    <span class="order-info-value text-primary">₹{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                                <div class="order-info-row">
                                    <span class="order-info-label">Payment Method</span>
                                    <span class="order-info-value">{{ strtoupper($order->payment_method) }}</span>
                                </div>
                                <div class="order-info-row">
                                    <span class="order-info-label">Payment Status</span>
                                    <span>
                                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="order-card-footer">
                                <a href="{{ route('orders.show', $order->id) }}" class="btn btn-outline-dark w-100">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-4">
                    @include('partials.pagination', ['paginator' => $orders])
                </div>
            @else
                <div class="text-center py-5" data-aos="fade-up">
                    <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                        <i class="fas fa-shopping-bag" style="font-size: 3rem; color: #01ffd5;"></i>
                    </div>
                    <h3 class="mb-3" style="font-weight: 600;">No Orders Yet</h3>
                    <p class="text-muted mb-4">Start shopping to create your first order!</p>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                        <i class="fas fa-shopping-cart me-2"></i> Continue Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
