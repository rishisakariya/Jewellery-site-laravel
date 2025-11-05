@extends('admin.layouts.app')

@push('styles')
<style>
    /* Page-specific responsive styles */
    @media (max-width: 767.98px) {
        .container-fluid {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        
        /* Statistics cards */
        .row.mb-4 .col-md-3 {
            margin-bottom: 1rem;
        }
        
        /* Filter form */
        .row.g-3 .col-md-3,
        .row.g-3 .col-md-2 {
            margin-bottom: 0.75rem;
        }
        
        /* Table responsive improvements */
        .table {
            font-size: 0.85rem;
        }
        
        .table th,
        .table td {
            padding: 0.5rem;
            white-space: nowrap;
        }
        
        /* Hide less important columns on mobile */
        .table .hide-mobile {
            display: none;
        }
        
        /* Action buttons in table */
        .table .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            /* color: black;!important */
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
        h2 {
            font-size: 1.25rem;
        }
        
        .card-body h6 {
            font-size: 0.85rem;
        }
        
        .card-body h3 {
            font-size: 1.5rem;
        }
    }
    
    /* Show table on desktop, hide cards */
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
                <h2 class="mb-3 mb-md-0">Order Management</h2>
                <div class="d-flex flex-wrap" style="gap: 8px;">
                    <a href="{{ route('admin.orders.export', request()->query()) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-file-export me-1"></i><span class="d-none d-sm-inline">Export CSV</span>
                    </a>
                    <a href="{{ route('admin.orders.trashed') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-trash me-1"></i><span class="d-none d-sm-inline">Trashed</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-6 col-md-3 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">Total Orders</h6>
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">Pending</h6>
                    <h3 class="mb-0">{{ $stats['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">Processing</h6>
                    <h3 class="mb-0">{{ $stats['processing'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3 mb-3">
            <div class="card bg-secondary text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">Delivered</h6>
                    <h3 class="mb-0">{{ $stats['delivered'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">
                        <i class="fas fa-calendar-alt mr-1"></i>This Month Revenue
                    </h6>
                    <h3 class="mb-0">₹{{ number_format($stats['current_month_revenue'], 2) }}</h3>
                    <small class="opacity-75">{{ now()->format('F Y') }}</small>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
            <div class="card bg-dark text-white">
                <div class="card-body">
                    <h6 class="card-title mb-2">
                        <i class="fas fa-chart-line mr-1"></i>Total Revenue
                    </h6>
                    <h3 class="mb-0">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
                    <small class="opacity-75">All time</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.orders.index') }}">
                <div class="row g-3">
                    <!-- Search Field -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="search" class="form-label mb-1">Search</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Order number, customer..." 
                               value="{{ request('search') }}">
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="status" class="form-label mb-1">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                    
                    <!-- Payment Status Filter -->
                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="payment_status" class="form-label mb-1">Payment</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="">All</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>Refunded</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    
                    <!-- Date From Filter -->
                    <div class="col-6 col-md-6 col-lg-2">
                        <label for="date_from" class="form-label mb-1">From Date</label>
                        <input type="date" name="date_from" id="date_from" class="form-control" 
                               value="{{ request('date_from') }}">
                    </div>
                    
                    <!-- Date To Filter -->
                    <div class="col-6 col-md-6 col-lg-2">
                        <label for="date_to" class="form-label mb-1">To Date</label>
                        <input type="date" name="date_to" id="date_to" class="form-control" 
                               value="{{ request('date_to') }}">
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="col-12 col-md-6 col-lg-2 d-flex align-items-end">
                        <div class="d-flex w-100 mt-2" style="gap: 8px;">
                            <button type="submit" class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                                    style="min-width: 0;">
                                <i class="fas fa-filter me-2 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Filter</span>
                            </button>
                            <a href="{{ route('admin.orders.index') }}" 
                               class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                               style="min-width: 0;" 
                               title="Clear filters">
                                <i class="fas fa-times me-1 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Clear</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card">
        <div class="card-body">
            @if($orders->count() > 0)
                <!-- Desktop Table View -->
                <div class="table-responsive desktop-table-view">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Order No</th>
                                <th class="hide-mobile">Date</th>
                                <th>Customer</th>
                                <th class="hide-mobile">Items</th>
                                <th>Total</th>
                                <th class="hide-mobile">Payment</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <strong>{{ $order->order_number }}</strong>
                                    </td>
                                    <td class="hide-mobile">
                                        {{ $order->created_at->format('d M Y') }}<br>
                                        <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $order->customer_name }}</strong><br>
                                        <small class="text-muted d-none d-md-inline">{{ $order->customer_email }}</small>
                                        <small class="text-muted d-none d-md-block">{{ $order->customer_phone }}</small>
                                    </td>
                                    <td class="hide-mobile">{{ $order->items->count() }}</td>
                                    <td>
                                        <strong>₹{{ number_format($order->total_amount, 2) }}</strong><br>
                                        <small class="text-muted d-none d-md-inline">{{ strtoupper($order->payment_method) }}</small>
                                    </td>
                                    <td class="hide-mobile">
                                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'refunded' ? 'info' : ($order->payment_status === 'failed' ? 'danger' : 'warning')) }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" 
                                           class="btn btn-sm btn-info" title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form id="delete-order-desktop-{{ $order->id }}" 
                                              action="{{ route('admin.orders.destroy', $order->id) }}" 
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" 
                                                    onclick="confirmDelete('delete-order-desktop-{{ $order->id }}', 'Delete Order', 'Are you sure you want to delete this order? This action cannot be undone.')" 
                                                    title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Mobile Card View -->
                <div class="mobile-card-view">
                    @foreach($orders as $order)
                        <div class="mobile-order-card">
                            <div class="order-header">
                                <span class="order-number">#{{ $order->order_number }}</span>
                                <span class="badge bg-{{ $order->status === 'delivered' ? 'success' : ($order->status === 'cancelled' ? 'danger' : 'primary') }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                            
                            <div class="order-info">
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-calendar me-1"></i>Date:</span>
                                    <span class="info-value">{{ $order->created_at->format('d M Y, h:i A') }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-user me-1"></i>Customer:</span>
                                    <span class="info-value">{{ $order->customer_name }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-envelope me-1"></i>Email:</span>
                                    <span class="info-value" style="font-size: 0.85rem;">{{ $order->customer_email }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-phone me-1"></i>Phone:</span>
                                    <span class="info-value">{{ $order->customer_phone }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-box me-1"></i>Items:</span>
                                    <span class="info-value">{{ $order->items->count() }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-rupee-sign me-1"></i>Total:</span>
                                    <span class="info-value text-success">₹{{ number_format($order->total_amount, 2) }}</span>
                                </div>
                                
                                <div class="info-row">
                                    <span class="info-label"><i class="fas fa-credit-card me-1"></i>Payment:</span>
                                    <span>
                                        <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'refunded' ? 'info' : ($order->payment_status === 'failed' ? 'danger' : 'warning')) }}">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                        <small class="text-muted ms-1">({{ strtoupper($order->payment_method) }})</small>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="order-actions">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info flex-fill">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                                <form id="delete-order-mobile-{{ $order->id }}" 
                                      action="{{ route('admin.orders.destroy', $order->id) }}" 
                                      method="POST" class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger w-100" 
                                            onclick="confirmDelete('delete-order-mobile-{{ $order->id }}', 'Delete Order', 'Are you sure you want to delete this order? This action cannot be undone.')">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-3">
                    @include('partials.pagination', ['paginator' => $orders])
                </div>
            @else
                <div class="text-center text-muted">
                    No Orders yet.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
