@extends('admin.layouts.app')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 m-0">Dashboard Overview</h1>
    <div class="text-muted">
        <i class="bi bi-calendar3"></i> {{ now()->format('l, F j, Y') }}
    </div>
</div>

<!-- Key Metrics Row -->
<div class="row g-3 mb-4">
    <!-- Total Revenue Card -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Revenue</p>
                        <h3 class="mb-0">₹{{ number_format($stats['total_revenue'], 2) }}</h3>
                        <small class="text-{{ $stats['revenue_growth'] >= 0 ? 'success' : 'danger' }}">
                            <i class="bi bi-{{ $stats['revenue_growth'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                            {{ abs($stats['revenue_growth']) }}% from last month
                        </small>
                    </div>
                    <div class="p-3 rounded">
                        <i class="bi bi-currency-rupee fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Orders Card -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Orders</p>
                        <h3 class="mb-0">{{ $stats['total_orders'] }}</h3>
                        <small class="text-{{ $stats['order_growth'] >= 0 ? 'success' : 'danger' }}">
                            <i class="bi bi-{{ $stats['order_growth'] >= 0 ? 'arrow-up' : 'arrow-down' }}"></i>
                            {{ abs($stats['order_growth']) }}% from last month
                        </small>
                    </div>
                    <div class="p-3 rounded">
                        <i class="bi bi-cart-check fs-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Products Card -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Products</p>
                        <h3 class="mb-0">{{ $stats['total_products'] }}</h3>
                        <small class="text-muted">
                            In catalog
                        </small>
                    </div>
                    <div class="p-3 rounded">
                        <i class="bi bi-box-seam fs-4 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Users Card -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-1 small">Total Users</p>
                        <h3 class="mb-0">{{ $stats['total_users'] }}</h3>
                        <small class="text-muted">
                            +{{ $stats['new_users_this_month'] }} this month
                        </small>
                    </div>
                    <div class="p-3 rounded">
                        <i class="bi bi-people fs-4 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Secondary Metrics Row -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 small">Pending Orders</p>
                        <h5 class="mb-0">{{ $stats['pending_orders'] }}</h5>
                    </div>
                    <i class="bi bi-hourglass-split text-warning fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 small">Low Stock Products</p>
                        <h5 class="mb-0 text-danger">{{ $stats['low_stock_count'] }}</h5>
                    </div>
                    <i class="bi bi-exclamation-triangle text-danger fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 small">Out of Stock</p>
                        <h5 class="mb-0 text-danger">{{ $stats['out_of_stock_count'] }}</h5>
                    </div>
                    <i class="bi bi-x-circle text-danger fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-0 small">New Contacts Today</p>
                        <h5 class="mb-0">{{ $stats['new_contacts_today'] }}</h5>
                    </div>
                    <i class="bi bi-envelope text-info fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <!-- Monthly Revenue Chart -->
    <div class="col-md-9">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Revenue Trends (Last 12 Months)</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="130"></canvas>
            </div>
        </div>
    </div>

    <!-- Order Status Distribution -->
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Order Status</h5>
            </div>
            <div class="card-body">
                <canvas id="orderStatusChart" height="120"></canvas>
                <div class="mt-2">
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-circle-fill text-warning"></i> Pending</span>
                        <strong>{{ $orderStatusData['pending'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-circle-fill text-info"></i> Processing</span>
                        <strong>{{ $orderStatusData['processing'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-circle-fill text-primary"></i> Shipped</span>
                        <strong>{{ $orderStatusData['shipped'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span><i class="bi bi-circle-fill text-success"></i> Delivered</span>
                        <strong>{{ $orderStatusData['delivered'] }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span><i class="bi bi-circle-fill text-danger"></i> Cancelled</span>
                        <strong>{{ $orderStatusData['cancelled'] }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity and Alerts Row -->
<div class="row g-3 mb-4">
    <!-- Recent Orders -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Orders</h5>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentOrders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders->take(5) as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($order->customer_name, 20) }}</td>
                                <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ 
                                        $order->status === 'delivered' ? 'success' : 
                                        ($order->status === 'cancelled' ? 'danger' : 
                                        ($order->status === 'shipped' ? 'primary' : 
                                        ($order->status === 'processing' ? 'info' : 'warning'))) 
                                    }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-1"></i>
                    <p class="mt-2">No orders yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Low Stock Alerts -->
    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Low Stock Alerts</h5>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                @if($lowStockProducts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($lowStockProducts->take(5) as $product)
                            <tr>
                                <td>{{ Str::limit($product->name, 25) }}</td>
                                <td>{{ $product->category->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-{{ $product->stock <= 5 ? 'danger' : 'warning' }}">
                                        {{ $product->stock }} units
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-check-circle fs-1 text-success"></i>
                    <p class="mt-2">All products are well stocked!</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Recent Contacts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Contact Messages</h5>
                <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-dark">View All</a>
            </div>
            <div class="card-body p-0">
                @if($recentContacts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentContacts as $contact)
                            <tr>
                                <td>{{ $contact->name }}</td>
                                <td>{{ $contact->email }}</td>
                                <td>{{ $contact->phone }}</td>
                                <td>{{ Str::limit($contact->message, 40) }}</td>
                                <td>{{ $contact->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $contact) }}" 
                                       class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-4 text-muted">
                    <i class="bi bi-envelope fs-1"></i>
                    <p class="mt-2">No contact messages yet</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions Row -->
<div class="row g-3">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header border-bottom">
                <h5 class="mb-0">Quick Actions</h5>
            </div>  
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-dark w-100">
                            <i class="bi bi-plus-circle me-2"></i>Add Product
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-dark w-100">
                            <i class="bi bi-plus-circle me-2"></i>Add Category
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.banners.create') }}" class="btn btn-dark w-100">
                            <i class="bi bi-plus-circle me-2"></i>Add Banner
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-dark w-100">
                            <i class="bi bi-list-ul me-2"></i>View All Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode(array_column($monthlyRevenue, 'month')) !!},
            datasets: [{
                label: 'Revenue (₹)',
                data: {!! json_encode(array_column($monthlyRevenue, 'revenue')) !!},
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '₹' + context.parsed.y.toLocaleString('en-IN');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '₹' + value.toLocaleString('en-IN');
                        }
                    }
                }
            }
        }
    });

    // Order Status Chart
    const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
    const orderStatusChart = new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'],
            datasets: [{
                data: [
                    {{ $orderStatusData['pending'] }},
                    {{ $orderStatusData['processing'] }},
                    {{ $orderStatusData['shipped'] }},
                    {{ $orderStatusData['delivered'] }},
                    {{ $orderStatusData['cancelled'] }}
                ],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(13, 202, 240, 0.8)',
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(25, 135, 84, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
@endsection
