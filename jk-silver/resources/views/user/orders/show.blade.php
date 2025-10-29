@extends('layouts.app')

@push('styles')
<style>
    /* Dark theme cards */
    .order-detail-card {
        border: 1px solid #1f2430;
        border-radius: .75rem;
        background: #0b0d12;
        color: #e5e7eb;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.25);
    }
    
    .order-detail-card .card-header {
        background: #0f1115;
        border-bottom: 2px solid #1f2430;
        padding: 1rem 1.25rem;
        border-top-left-radius: .75rem;
        border-top-right-radius: .75rem;
    }
    
    .order-detail-card .card-body {
        padding: 1.5rem;
    }
    
    .order-detail-card h5, .order-detail-card h6 {
        color: #f3f4f6;
    }
    
    .order-detail-card hr {
        border-color: #1f2430;
    }
    
    /* Dark theme table */
    .order-items-table {
        background: transparent;
        color: #e5e7eb;
    }
    
    .order-items-table thead {
        background: #0f1115;
        border-bottom: 2px solid #1f2430;
    }
    
    .order-items-table th {
        color: #d1d5db;
        font-weight: 600;
        padding: 0.75rem;
        border-bottom: 1px solid #1f2430;
    }
    
    .order-items-table td {
        padding: 0.75rem;
        border-bottom: 1px solid #1f2430;
        color: #e5e7eb;
    }
    
    .order-items-table tfoot {
        background: #0f1115;
        border-top: 2px solid #1f2430;
    }
    
    .order-items-table tfoot td {
        color: #e5e7eb;
        font-weight: 500;
    }
    
    .img-thumbnail {
        background: #0f1115;
        border: 1px solid #1f2430;
    }
    
    /* Gradient button */
    .btn-gradient {
        background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
        border: none;
        color: #000000;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-gradient:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(1, 255, 213, 0.3);
        color: #000000;
    }
    
    /* Status badge in header */
    .status-badge-header {
        font-size: 0.85rem;
        padding: 0.35rem 0.75rem;
    }
    
    /* Mobile card view for order items */
    .mobile-order-item-card {
        border: 1px solid #1f2430;
        border-radius: .5rem;
        background: #0f1115;
        padding: 1rem;
        margin-bottom: 1rem;
    }
    
    .mobile-order-item-card .item-image {
        width: 70px;
        height: 70px;
        object-fit: cover;
        border-radius: .5rem;
        border: 1px solid #1f2430;
        background: #0b0d12;
    }
    
    .mobile-order-item-card .item-details {
        flex: 1;
    }
    
    .mobile-order-item-card .item-label {
        color: #9ca3af;
        font-size: 0.85rem;
    }
    
    .mobile-order-item-card .item-value {
        color: #e5e7eb;
        font-weight: 600;
        font-size: 0.95rem;
    }
    
    /* Hide desktop table on mobile */
    @media (max-width: 767.98px) {
        .desktop-table-view {
            display: none;
        }
        
        .mobile-card-view {
            display: block;
        }
        
        .order-detail-card .card-header h5 {
            font-size: 0.95rem;
        }
        
        .status-badge-header {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        .order-detail-card .card-body {
            padding: 1rem;
        }
        
        .container {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
    }
    
    /* Show desktop table on larger screens */
    @media (min-width: 768px) {
        .desktop-table-view {
            display: block;
        }
        
        .mobile-card-view {
            display: none;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4 order-detail-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                        <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }} status-badge-header">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y h:i A') }}</p>
                            <p class="mb-1"><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                            <p class="mb-0"><strong>Payment Status:</strong> 
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'failed' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>
                        @if($order->payment_status === 'paid' && $order->razorpay_payment_id)
                        <div class="col-md-6">
                            <p class="mb-1"><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
                            <p class="mb-0"><strong>Payment Date:</strong> {{ $order->payment_date?->format('d M, Y h:i A') }}</p>
                        </div>
                        @endif
                    </div>

                    <hr>

                    <h6 class="mb-3">Order Items</h6>
                    
                    <!-- Desktop Table View -->
                    <div class="table-responsive desktop-table-view">
                        <table class="table order-items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product_name }}" 
                                                     class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product_name }}</strong>
                                                @if($item->product_sku)
                                                    <br><small class="text-muted">SKU: {{ $item->product_sku }}</small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>₹{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Subtotal:</strong></td>
                                    <td class="text-end">₹{{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                @if($order->tax > 0)
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Tax (GST):</strong></td>
                                    <td class="text-end">₹{{ number_format($order->tax, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->shipping_charges > 0)
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Shipping:</strong></td>
                                    <td class="text-end">₹{{ number_format($order->shipping_charges, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="text-end"><h5 class="mb-0">Total:</h5></td>
                                    <td class="text-end"><h5 class="mb-0 text-primary">₹{{ number_format($order->total_amount, 2) }}</h5></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    <!-- Mobile Card View -->
                    <div class="mobile-card-view">
                        @foreach($order->items as $item)
                            <div class="mobile-order-item-card">
                                <div class="d-flex mb-3">
                                    @if($item->product && $item->product->image_url)
                                        <img src="{{ $item->product->image_url }}" 
                                             alt="{{ $item->product_name }}" 
                                             class="item-image me-3">
                                    @else
                                        <div class="item-image me-3 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="item-details">
                                        <h6 class="mb-1" style="color: #f3f4f6;">{{ $item->product_name }}</h6>
                                        @if($item->product_sku)
                                            <small class="text-muted">SKU: {{ $item->product_sku }}</small>
                                        @endif
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6 mb-2">
                                        <div class="item-label">Price</div>
                                        <div class="item-value">₹{{ number_format($item->price, 2) }}</div>
                                    </div>
                                    <div class="col-6 mb-2">
                                        <div class="item-label">Quantity</div>
                                        <div class="item-value">{{ $item->quantity }}</div>
                                    </div>
                                    <div class="col-12">
                                        <div class="item-label">Total</div>
                                        <div class="item-value text-primary">₹{{ number_format($item->total, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        
                        <!-- Mobile Summary -->
                        <div class="mobile-order-item-card" style="background: #0b0d12; border: 2px solid #1f2430;">
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Subtotal:</span>
                                <span style="color: #e5e7eb; font-weight: 600;">₹{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            @if($order->tax > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Tax (GST):</span>
                                <span style="color: #e5e7eb; font-weight: 600;">₹{{ number_format($order->tax, 2) }}</span>
                            </div>
                            @endif
                            @if($order->shipping_charges > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Shipping:</span>
                                <span style="color: #e5e7eb; font-weight: 600;">₹{{ number_format($order->shipping_charges, 2) }}</span>
                            </div>
                            @endif
                            <hr style="border-color: #1f2430;">
                            <div class="d-flex justify-content-between">
                                <span style="color: #f3f4f6; font-size: 1.1rem; font-weight: 700;">Total:</span>
                                <span style="color: #60a5fa; font-size: 1.1rem; font-weight: 700;">₹{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4 order-detail-card">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Address</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                    <p class="mb-1">{{ $order->shipping_address }}</p>
                    <p class="mb-1">{{ $order->city }}, {{ $order->state }}</p>
                    <p class="mb-1">{{ $order->pincode }}</p>
                    <hr>
                    <p class="mb-1"><i class="fas fa-envelope me-2"></i>{{ $order->customer_email }}</p>
                    <p class="mb-0"><i class="fas fa-phone me-2"></i>{{ $order->customer_phone }}</p>
                </div>
            </div>

            @if($order->notes)
            <div class="card mb-4 order-detail-card">
                <div class="card-header">
                    <h5 class="mb-0">Order Notes</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ $order->notes }}</p>
                </div>
            </div>
            @endif

            @if($order->status === 'pending')
            <div class="mb-3">
                <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                    @csrf
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="fas fa-times me-2"></i>Cancel Order
                    </button>
                </form>
            </div>
            @endif

            <div class="mt-3">
                <a href="{{ route('orders.index') }}" class="btn btn-outline-dark w-100">
                    <i class="fas fa-arrow-left me-2"></i>Back to Orders
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
