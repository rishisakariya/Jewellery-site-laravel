@extends('layouts.app')

@push('styles')
<style>
    .success-card {
        border: 1px solid #1f2430;
        border-radius: .75rem;
        background: #0b0d12;
        color: #e5e7eb;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    }
    
    .info-box {
        background: #0f1115;
        border: 1px solid #1f2430;
        border-radius: .5rem;
        padding: 1.5rem;
    }
    
    .info-box h6 {
        color: #9ca3af;
        font-size: 0.9rem;
        font-weight: 500;
    }
    
    .info-box h5, .info-box p {
        color: #f3f4f6;
    }
    
    .info-box hr {
        border-color: #1f2430;
    }
    
    .success-icon {
        font-size: 5rem;
        color: #10b981;
        text-shadow: 0 0 20px rgba(16, 185, 129, 0.5);
    }
    
    .btn-gradient-primary {
        background: linear-gradient(135deg, #01ffd5 0%, #00b3ff 100%);
        border: none;
        color: #000000;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(1, 255, 213, 0.4);
        color: #000000;
    }
    
    .btn-outline-custom {
        border: 2px solid #1f2430;
        background: transparent;
        color: #e5e7eb;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-custom:hover {
        background: #1f2430;
        border-color: #2a2f3a;
        color: #ffffff;
        transform: translateY(-2px);
    }
    
    .alert-info-custom {
        background: rgba(59, 130, 246, 0.1);
        border: 1px solid rgba(59, 130, 246, 0.3);
        color: #60a5fa;
        border-radius: .5rem;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm success-card">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle success-icon"></i>
                    </div>
                    
                    <h2 class="text-success mb-3">Order Placed Successfully!</h2>
                    <p class="lead mb-4" style="color: #9ca3af;">Thank you for your order. We've received your order and will process it shortly.</p>
                    
                    <div class="info-box mb-4">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6 class="text-muted mb-2">Order Number</h6>
                                <h5 class="mb-0">{{ $order->order_number }}</h5>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Total Amount</h6>
                                <h5 class="mb-0 text-primary">₹{{ number_format($order->total_amount, 2) }}</h5>
                            </div>
                        </div>
                        <hr class="my-3">
                        <div class="row">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <h6 class="text-muted mb-2">Payment Method</h6>
                                <p class="mb-0">{{ strtoupper($order->payment_method) }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-muted mb-2">Payment Status</h6>
                                <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }} fs-6">
                                    {{ ucfirst($order->payment_status) }}
                                </span>
                            </div>
                        </div>
                        @if($order->payment_status === 'paid' && $order->razorpay_payment_id)
                        <hr class="my-3">
                        <div class="text-start">
                            <h6 class="text-muted mb-2">Payment ID</h6>
                            <p class="mb-0 font-monospace">{{ $order->razorpay_payment_id }}</p>
                        </div>
                        @endif
                    </div>

                    

                    <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                        <a href="{{ route('orders.show', $order->id) }}" class="mb-2 btn btn-outline-dark btn-lg px-4">
                            <i class="fas fa-eye me-2"></i>View Order Details
                        </a>
                        <a href="{{ route('products.index') }}" class=" mb-2 btn btn-outline-dark btn-lg px-4">
                            <i class="fas fa-shopping-cart me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
