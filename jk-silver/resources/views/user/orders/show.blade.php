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
    
    /* Refund card responsive styles */
    .refund-message {
        transition: all 0.3s ease;
    }
    
    .refund-detail-box {
        transition: all 0.3s ease;
        height: 100%;
    }
    
    .refund-detail-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(79, 172, 254, 0.15);
    }
    
    /* Mobile responsive for refund card */
    @media (max-width: 767.98px) {
        .refund-message {
            padding: 0.75rem !important;
            margin-bottom: 1rem !important;
        }
        
        .refund-message p {
            font-size: 0.9rem !important;
        }
        
        .refund-detail-box {
            padding: 0.75rem !important;
            margin-bottom: 0.75rem !important;
        }
        
        .refund-detail-box small {
            font-size: 0.75rem;
        }
        
        .refund-detail-box strong {
            font-size: 0.9rem !important;
        }
    }
    
    /* Tablet view for refund card */
    @media (min-width: 768px) and (max-width: 991.98px) {
        .refund-detail-box {
            margin-bottom: 1rem;
        }
    }
    
    /* Order Tracking Timeline */
    .order-tracking {
        background: #0f1115;
        border: 1px solid #1f2430;
        border-radius: .75rem;
        padding: 2rem 1.5rem;
        margin-bottom: 2rem;
    }
    
    .tracking-header {
        color: #f3f4f6;
        margin-bottom: 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .tracking-header h5 {
        margin: 0;
        font-weight: 600;
    }
    
    .tracking-id {
        color: #9ca3af;
        font-size: 0.9rem;
    }
    
    .tracking-steps {
        display: flex;
        justify-content: space-between;
        position: relative;
        margin-top: 2rem;
    }
    
    .tracking-step {
        flex: 1;
        text-align: center;
        position: relative;
    }
    
    .step-icon {
        width: 60px;
        height: 60px;
        margin: 0 auto 1rem;
        background: #0b0d12;
        border: 3px solid #1f2430;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }
    
    .step-icon i {
        font-size: 1.5rem;
        color: #6b7280;
    }
    
    .tracking-step.completed .step-icon {
        background: linear-gradient(135deg, #e91e63 0%, #c2185b 100%);
        border-color: #e91e63;
    }
    
    .tracking-step.completed .step-icon i {
        color: #fff;
    }
    
    .tracking-step.active .step-icon {
        background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
        border-color: #60a5fa;
        animation: pulse 2s infinite;
    }
    
    .tracking-step.active .step-icon i {
        color: #fff;
    }
    
    @keyframes pulse {
        0%, 100% {
            box-shadow: 0 0 0 0 rgba(96, 165, 250, 0.7);
        }
        50% {
            box-shadow: 0 0 0 10px rgba(96, 165, 250, 0);
        }
    }
    
    .step-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    
    .tracking-step.completed .step-title,
    .tracking-step.active .step-title {
        color: #f3f4f6;
    }
    
    .step-date {
        font-size: 0.75rem;
        color: #6b7280;
    }
    
    .tracking-step.completed .step-date,
    .tracking-step.active .step-date {
        color: #9ca3af;
    }
    
    /* Progress line */
    .tracking-steps::before {
        content: '';
        position: absolute;
        top: 30px;
        left: 10%;
        right: 10%;
        height: 3px;
        background: #1f2430;
        z-index: 1;
    }
    
    .progress-line {
        position: absolute;
        top: 30px;
        left: 10%;
        width: var(--progress-width, 0%);
        height: 3px;
        background: linear-gradient(90deg, #e91e63 0%, #60a5fa 100%);
        z-index: 1;
        transition: width 0.5s ease;
    }
    
    /* Mobile responsive */
    @media (max-width: 767.98px) {
        .order-tracking {
            padding: 1.5rem 1rem;
        }
        
        .tracking-header {
            flex-direction: column;
            align-items: flex-start;
            margin-bottom: 1.5rem;
        }
        
        .tracking-id {
            margin-top: 0.5rem;
        }
        
        .tracking-steps {
            flex-direction: column;
            gap: 0;
        }
        
        .tracking-step {
            flex: none;
            display: flex;
            align-items: center;
            text-align: left;
            padding: 0;
            margin-bottom: 2rem;
            position: relative;
        }
        
        .tracking-step:last-child {
            margin-bottom: 0;
        }
        
        .step-icon {
            width: 50px;
            height: 50px;
            margin: 0 1rem 0 0;
            flex-shrink: 0;
        }
        
        .step-icon i {
            font-size: 1.25rem;
        }
        
        .tracking-step .step-title {
            font-size: 0.875rem;
            margin-bottom: 0.25rem;
        }
        
        .tracking-step .step-date {
            font-size: 0.7rem;
        }
        
        /* Vertical line for mobile - connects icon centers */
        .tracking-steps::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 25px;
            width: 3px;
            height: calc(100% - 50px);
            background: #1f2430;
            z-index: 1;
        }
        
        .progress-line {
            position: absolute;
            top: 25px;
            left: 25px;
            width: 3px !important;
            height: var(--progress-height-mobile, 0px);
            background: linear-gradient(180deg, #e91e63 0%, #60a5fa 100%);
            z-index: 1;
            transition: height 0.5s ease;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <!-- Order Tracking Timeline -->
    @if($order->status !== 'cancelled')
    <div class="order-tracking">
        <div class="tracking-header">
            <h5><i class="fas fa-shipping-fast me-2"></i>Order Tracking</h5>
            <span class="tracking-id">Tracking ID #{{ $order->order_number }}</span>
        </div>
        
        @php
            $statuses = ['pending', 'processing', 'shipped', 'delivered'];
            $currentStatusIndex = array_search($order->status, $statuses);
            
            // Calculate progress percentage for horizontal (desktop)
            $progressWidth = 0;
            if ($currentStatusIndex !== false) {
                $progressWidth = ($currentStatusIndex / (count($statuses) - 1)) * 80;
            }
            
            // Calculate progress height for vertical (mobile)
            // Each step: 50px icon + 32px margin (2rem) = 82px
            $progressHeightPx = 0;
            if ($currentStatusIndex !== false && $currentStatusIndex > 0) {
                $progressHeightPx = $currentStatusIndex * 82; // 82px per step gap
            }
        @endphp
        
        <div class="tracking-steps">
            <div class="progress-line" style="--progress-width: {{ $progressWidth }}%; --progress-height-mobile: {{ $progressHeightPx }}px;"></div>
            
            <!-- Step 1: Order Placed -->
            <div class="tracking-step {{ $currentStatusIndex >= 0 ? 'completed' : '' }}">
                <div class="step-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="step-title">Order Placed</div>
                    <div class="step-date">{{ $order->created_at->format('M d, Y') }}</div>
                </div>
            </div>
            
            <!-- Step 2: Order Packed (Processing) -->
            <div class="tracking-step {{ $currentStatusIndex >= 1 ? ($currentStatusIndex == 1 ? 'active' : 'completed') : '' }}">
                <div class="step-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <div class="step-title">Order Packed</div>
                    <div class="step-date">{{ $currentStatusIndex >= 1 ? $order->updated_at->format('M d, Y') : '' }}</div>
                </div>
            </div>
            
            <!-- Step 3: Shipping (Shipped) -->
            <div class="tracking-step {{ $currentStatusIndex >= 2 ? ($currentStatusIndex == 2 ? 'active' : 'completed') : '' }}">
                <div class="step-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <div>
                    <div class="step-title">Shipping</div>
                    <div class="step-date">{{ $currentStatusIndex >= 2 ? $order->updated_at->format('M d, Y') : '' }}</div>
                </div>
            </div>
            
            <!-- Step 4: Delivered -->
            <div class="tracking-step {{ $currentStatusIndex >= 3 ? 'completed' : '' }}">
                <div class="step-icon">
                    <i class="fas fa-home"></i>
                </div>
                <div>
                    <div class="step-title">Delivered</div>
                    <div class="step-date">{{ $currentStatusIndex >= 3 ? $order->updated_at->format('M d, Y') : '' }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif
    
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
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'refunded' ? 'info' : ($order->payment_status === 'failed' ? 'danger' : 'warning')) }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </p>
                        </div>
                        @if(in_array($order->payment_status, ['paid', 'refunded']) && $order->razorpay_payment_id)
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
                                                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" 
                                                     class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $item->product->name }}</strong>
                                                @if($item->product->sku)
                                                    <br><small class="text-muted">SKU: {{ $item->product->sku }}</small>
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
                                             alt="{{ $item->product->name }}" 
                                             class="item-image me-3">
                                    @else
                                        <div class="item-image me-3 d-flex align-items-center justify-content-center">
                                            <i class="fas fa-box-open fa-2x text-muted"></i>
                                        </div>
                                    @endif
                                    <div class="item-details">
                                        <h6 class="mb-1" style="color: #f3f4f6;">{{ $item->product->name }}</h6>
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

            @if($order->status === 'cancelled' && $order->refund_status === 'processed')
            <!-- Refund Information Card -->
            <div class="card order-detail-card">
                <div class="card-header" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); border-bottom: none;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2" style="font-size: 1.25rem; color: #000;"></i>
                        <h5 class="mb-0" style="color: #000;">Refund Processed</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="refund-message mb-3 p-3" style="background: #111827; border-left: 4px solid #4facfe; border-radius: 0.5rem;">
                        <p class="mb-0" style="color: #e5e7eb; font-size: 1rem; line-height: 1.6;">
                            <i class="fas fa-info-circle me-2" style="color: #4facfe;"></i>
                            Your order has been cancelled and refund has been processed. The amount will be credited to your account within <strong style="color: #4facfe;">5-7 business days</strong>.
                        </p>
                    </div>
                    
                    <div class="row">
                        @if($order->refund_amount)
                        <div class="col-md-4 col-6 mb-3">
                            <div class="refund-detail-box p-3" style="background: #0f1115; border-radius: 0.5rem; border: 1px solid #1f2430;">
                                <small style="color: #9ca3af; display: block; margin-bottom: 0.25rem;">Refund Amount</small>
                                <strong style="color: #4facfe; font-size: 1.1rem;">₹{{ number_format($order->refund_amount, 2) }}</strong>
                            </div>
                        </div>
                        @endif
                        
                        {{-- @if($order->refund_date)
                        <div class="col-md-4 col-6 mb-3">
                            <div class="refund-detail-box p-3" style="background: #0f1115; border-radius: 0.5rem; border: 1px solid #1f2430;">
                                <small style="color: #9ca3af; display: block; margin-bottom: 0.25rem;">Refund Date</small>
                                <strong style="color: #e5e7eb; font-size: 0.95rem;">{{ $order->refund_date->format('d M, Y') }}</strong>
                            </div>
                        </div>
                        @endif --}}
                        
                        @if($order->razorpay_refund_id)
                        <div class="col-md-4 col-12 mb-3">
                            <div class="refund-detail-box p-3" style="background: #0f1115; border-radius: 0.5rem; border: 1px solid #1f2430;">
                                <small style="color: #9ca3af; display: block; margin-bottom: 0.25rem;">Refund ID</small>
                                <strong style="color: #e5e7eb; font-size: 0.85rem; word-break: break-all;">{{ $order->razorpay_refund_id }}</strong>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @endif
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
                <form id="cancel-order-{{ $order->id }}" action="{{ route('orders.cancel', $order->id) }}" method="POST">
                    @csrf
                    <button type="button" class="btn btn-danger w-100" 
                            onclick="confirmAction(
                                () => document.getElementById('cancel-order-{{ $order->id }}').submit(),
                                'Cancel Order',
                                'Are you sure you want to cancel this order? This action cannot be undone.',
                                'Yes, cancel it!'
                            )">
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
