@extends('admin.layouts.app')

@push('styles')
<style>
    /* Page-specific responsive styles */
    @media (max-width: 991.98px) {
        .col-lg-4 {
            margin-top: 1rem;
        }
    }
    
    @media (max-width: 767.98px) {
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        h2 {
            font-size: 1.25rem;
        }
        
        .card-header h5 {
            font-size: 1rem;
        }
        
        .card-body {
            padding: 1rem;
        }
        
        /* Table responsive */
        .table {
            font-size: 0.85rem;
        }
        
        .table th,
        .table td {
            padding: 0.5rem;
        }
        
        /* Hide SKU column on mobile */
        .table .hide-mobile {
            display: none;
        }
        
        /* Stack info in two columns on mobile */
        .row.mb-3 .col-md-6 {
            margin-bottom: 1rem;
        }
        
        /* Form elements */
        .form-select,
        .form-control {
            font-size: 0.9rem;
        }
        
        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        /* Product images in table */
        .img-thumbnail {
            width: 40px !important;
            height: 40px !important;
        }
        
        .badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
        
        /* Desktop table / Mobile card view toggle */
        .desktop-table-view {
            display: none;
        }
        
        .mobile-card-view {
            display: block;
        }
    }
    
    @media (max-width: 575.98px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 0.75rem;
        }
        
        .btn-lg {
            width: 100%;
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
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <h2 class="mb-3 mb-md-0">Order Details - {{ $order->order_number }}</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i><span class="d-none d-sm-inline ms-1">Back to Orders</span>
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Order Information -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Order Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Order Number:</strong> {{ $order->order_number }}</p>
                            <p class="mb-2"><strong>Order Date:</strong> {{ $order->created_at->format('d M, Y h:i A') }}</p>
                            <p class="mb-2"><strong>Customer:</strong> {{ $order->customer_name }}</p>
                            <p class="mb-2"><strong>Email:</strong> {{ $order->customer_email }}</p>
                            <p class="mb-0"><strong>Phone:</strong> {{ $order->customer_phone }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
                            <p class="mb-2"><strong>Payment Status:</strong> 
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'refunded' ? 'info' : ($order->payment_status === 'failed' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                            @if($order->razorpay_payment_id)
                                <p class="mb-2"><strong>Payment ID:</strong> {{ $order->razorpay_payment_id }}</p>
                            @endif
                            @if($order->payment_date)
                                <p class="mb-0"><strong>Payment Date:</strong> {{ $order->payment_date->format('d M, Y h:i A') }}</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Order Items -->
                    <h6 class="mb-3">Order Items</h6>
                    
                    <!-- Desktop Table View -->
                    <div class="table-responsive desktop-table-view">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="hide-mobile">SKU</th>
                                    <th>Price</th>
                                    <th>Qty</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($item->product && $item->product->image_url)
                                                <img src="{{ $item->product->image_url }}" 
                                                     alt="{{ $item->product->name }}" 
                                                     class="img-thumbnail me-2" 
                                                     style="width: 50px; height: 50px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product->name }}</strong>
                                                <small class="d-md-none d-block text-muted">{{ $item->product->sku ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="hide-mobile">{{ $item->product_sku ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end d-md-none"><strong>Subtotal:</strong></td>
                                    <td colspan="4" class="text-end d-none d-md-table-cell"><strong>Subtotal:</strong></td>
                                    <td class="text-end">₹{{ number_format($order->subtotal, 2) }}</td>
                                </tr>
                                @if($order->tax > 0)
                                <tr>
                                    <td colspan="3" class="text-end d-md-none"><strong>Tax (GST):</strong></td>
                                    <td colspan="4" class="text-end d-none d-md-table-cell"><strong>Tax (GST):</strong></td>
                                    <td class="text-end">₹{{ number_format($order->tax, 2) }}</td>
                                </tr>
                                @endif
                                @if($order->shipping_charges > 0)
                                <tr>
                                    <td colspan="3" class="text-end d-md-none"><strong>Shipping:</strong></td>
                                    <td colspan="4" class="text-end d-none d-md-table-cell"><strong>Shipping:</strong></td>
                                    <td class="text-end">₹{{ number_format($order->shipping_charges, 2) }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td colspan="3" class="text-end d-md-none"><h5 class="mb-0">Total:</h5></td>
                                    <td colspan="4" class="text-end d-none d-md-table-cell"><h5 class="mb-0">Total:</h5></td>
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
                                             alt="{{ $item->product->name }}" 
                                             class="item-image me-3">
                                    @else
                                        <div class="item-image me-3 d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-box-open fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="item-details">
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        @if($item->product->sku)
                                            <small class="text-muted">SKU: {{ $item->product->sku }}</small>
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
                        <div class="mobile-order-item-card" style="background: black; border: 2px solid #374151;">
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Subtotal:</span>
                                <span class="fw-bold" style="color: white;">₹{{ number_format($order->subtotal, 2) }}</span>
                            </div>
                            @if($order->tax > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Tax (GST):</span>
                                <span class="fw-bold" style="color: white;">₹{{ number_format($order->tax, 2) }}</span>
                            </div>
                            @endif
                            @if($order->shipping_charges > 0)
                            <div class="d-flex justify-content-between mb-2">
                                <span style="color: #9ca3af;">Shipping:</span>
                                <span class="fw-bold" style="color: white;">₹{{ number_format($order->shipping_charges, 2) }}</span>
                            </div>
                            @endif
                            <hr style="border-color: #374151;">
                            <div class="d-flex justify-content-between">
                                <span class="fw-bold" style="font-size: 1.1rem; color: white;">Total:</span>
                                <span class="text-primary fw-bold" style="font-size: 1.1rem;">₹{{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Shipping Address</h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>{{ $order->customer_name }}</strong></p>
                    <p class="mb-1">{{ $order->shipping_address }}</p>
                    <p class="mb-1">{{ $order->city }}, {{ $order->state }}</p>
                    <p class="mb-0">PIN: {{ $order->pincode }}</p>
                </div>
            </div>

            <!-- Order Notes -->
            @if($order->notes)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Order Notes</h5>
                </div>
                <div class="card-body">
                    <p class="mb-0" style="white-space: pre-line;">{{ $order->notes }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Actions Sidebar -->
        <div class="col-lg-4">
            <!-- Update Order Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Update Order Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Order Status</label>
                            <select name="status" class="form-select" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-save"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>

            <!-- Update Payment Status -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Update Payment Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.update-payment-status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select" required>
                                <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                                <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-check"></i> Update Payment
                        </button>
                    </form>
                </div>
            </div>

            <!-- Add Note -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Add Note</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.add-note', $order->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="notes" class="form-control" rows="3" 
                                      placeholder="Add internal notes..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-info w-100">
                            <i class="fas fa-plus"></i> Add Note
                        </button>
                    </form>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <a href="tel:{{ $order->customer_phone }}" class="btn btn-outline-success w-100 mb-2">
                        <i class="fas fa-phone"></i> Call Customer
                    </a>
                    <form id="delete-order-{{ $order->id }}" 
                          action="{{ route('admin.orders.destroy', $order->id) }}" 
                          method="POST" class="d-inline w-100">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-outline-danger w-100" 
                                onclick="confirmDelete('delete-order-{{ $order->id }}', 'Delete Order', 'Are you sure you want to delete this order? This action cannot be undone.')">
                            <i class="fas fa-trash"></i> Delete Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
