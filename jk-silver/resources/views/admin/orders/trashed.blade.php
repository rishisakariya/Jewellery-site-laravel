@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Trashed Orders</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-dark"><i class="fa fa-arrow-left mr-1"></i>Back to Orders</a>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($orders as $order)
                <div class="card mb-2">
                    <div class="p-2">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <div class="font-weight-bold text-muted">{{ $order->order_number }}</div>
                            <span class="badge badge-secondary">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="text-muted small mb-1">
                            <strong>{{ $order->customer_name }}</strong><br>
                            {{ $order->customer_email }}<br>
                            {{ $order->customer_phone }}
                        </div>
                        <div class="d-flex justify-content-between text-muted small">
                            <div>
                                <span class="badge badge-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                                <span class="badge badge-info">{{ ucfirst($order->status) }}</span>
                            </div>
                            <div>{{ $order->created_at->format('d M Y') }}</div>
                        </div>
                        <div class="small text-muted mt-1">Deleted: {{ $order->deleted_at->diffForHumans() }}</div>
                    </div>
                    <div class="px-2 pb-2">
                        <form method="post" action="{{ route('admin.orders.restore', $order->id) }}" id="restore-order-mobile-{{ $order->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success w-100"
                                    onclick="confirmRestore('restore-order-mobile-{{ $order->id }}', 'Restore Order', 'Are you sure you want to restore order {{ addslashes($order->order_number) }}? This will make it active again.')">
                                <i class="fa fa-undo mr-1"></i>Restore Order
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No trashed orders.</div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="d-none d-md-block">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Order No</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Deleted At</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-muted"><strong>{{ $order->order_number }}</strong></td>
                    <td class="text-muted">{{ $order->created_at->format('d M Y') }}</td>
                    <td class="text-muted">
                        <strong>{{ $order->customer_name }}</strong><br>
                        <small>{{ $order->customer_email }}</small>
                    </td>
                    <td class="text-muted">₹{{ number_format($order->total_amount, 2) }}</td>
                    <td>
                        <span class="badge badge-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-info">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td class="text-muted small">{{ $order->deleted_at->diffForHumans() }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.orders.restore', $order->id) }}" id="restore-order-{{ $order->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success" 
                                    title="Restore"
                                    onclick="confirmRestore('restore-order-{{ $order->id }}', 'Restore Order', 'Are you sure you want to restore order {{ addslashes($order->order_number) }}? This will make it active again.')">
                                <i class="fa fa-undo"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted">No trashed orders.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $orders])
    </div>
@endsection
