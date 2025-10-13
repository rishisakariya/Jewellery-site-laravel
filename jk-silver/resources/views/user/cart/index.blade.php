@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Shopping Cart</h1>
    
    @if($cartItems->isEmpty())
        <div>
            Your cart is empty. <a href="{{ route('products.index') }}" class="alert-link">Continue shopping</a>
        </div>
        
        @php
            // Clear any success message when cart is empty to prevent duplicate alerts
            session()->forget('success');
        @endphp
    @else
        <form id="cart-form" method="POST" action="{{ route('cart.update', ['cart' => 0]) }}" style="display: none;">
            @csrf
            @method('PUT')
            <input type="hidden" name="quantity" value="1">
        </form>
        <!-- Desktop View -->
        <div class="d-none d-md-block">
            <div class="container-fluid px-0">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body p-3">
                                @foreach($cartItems as $item)
                                    <div class="row align-items-center cart-item py-2">
                                        <div class="col-2">
                                            <div class="product-image">
                                                @if($item->product->image_url)
                                                    <img src="{{ str_starts_with($item->product->image_url, 'http') ? $item->product->image_url : asset('storage/' . $item->product->image_url) }}" 
                                                         alt="{{ $item->product->name }}" 
                                                         class="img-fluid rounded">
                                                @else
                                                    <div class="no-image">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-4">
                                            <h5 class="mb-1 text-truncate">{{ $item->product->name }}</h5>
                                            <p class="text-muted small mb-0">{{ $item->product->category->name }}</p>
                                        </div>
                                        <div class="col-3">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary quantity-btn quantity-decrement" 
                                                        data-cart-id="{{ $item->id }}">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="text" 
                                                       id="quantity-{{ $item->id }}"
                                                       class="form-control text-center mx-2 quantity-input" 
                                                       value="{{ $item->quantity }}" 
                                                       data-min="1" 
                                                       data-max="{{ $item->product->stock_quantity }}" 
                                                       data-cart-id="{{ $item->id }}"
                                                       style="width: 60px;"
                                                       oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-secondary quantity-btn quantity-increment" 
                                                        data-cart-id="{{ $item->id }}">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-2 text-end">
                                            <h6 class="mb-0">₹{{ number_format($item->total, 2) }}</h6>
                                            <small class="text-muted">₹{{ number_format($item->price, 2) }} each</small>
                                        </div>
                                        <div class="col-1 text-end">
                                            <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="d-inline" id="delete-cart-item-{{ $item->id }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-danger" 
                                                        title="Remove from cart"
                                                        onclick="confirmDelete('delete-cart-item-{{ $item->id }}', 'Remove Item', 'Are you sure you want to remove {{ addslashes($item->product->name) }} from your cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="my-2">
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile View -->
        <div class="d-md-none">
            @foreach($cartItems as $item)
                <div class="card shadow-sm mb-3">
                    <div class="card-body p-3">
                        <div class="row g-2">
                            <!-- Product Image -->
                            <div class="col-4">
                                <div class="product-image" style="height: 100px; overflow: hidden; border-radius: 8px;">
                                    @if($item->product->image_url)
                                        <img src="{{ str_starts_with($item->product->image_url, 'http') ? $item->product->image_url : asset('storage/' . $item->product->image_url) }}" 
                                             alt="{{ $item->product->name }}" 
                                             class="img-fluid h-100 w-100" style="object-fit: cover;">
                                    @else
                                        <div class="h-100 d-flex align-items-center justify-content-center bg-light">
                                            <i class="fas fa-image text-muted fa-2x"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Product Info -->
                            <div class="col-8">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-1">{{ $item->product->name }}</h6>
                                        <p class="text-muted small mb-1">{{ $item->product->category->name }}</p>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="fw-bold me-2">₹{{ number_format($item->price, 2) }} <small>each</small></span>
                                            {{-- <small class="text-muted"> each</small> --}}
                                        </div>
                                        <h6 class="mb-2">Total: ₹{{ number_format($item->total, 2) }}</h6>
                                    </div>
                                    <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="ms-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="d-flex align-items-center mt-2">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-secondary quantity-btn quantity-decrement" 
                                            data-cart-id="{{ $item->id }}">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" 
                                           id="quantity-{{ $item->id }}"
                                           class="form-control text-center mx-2 quantity-input" 
                                           value="{{ $item->quantity }}" 
                                           data-min="1" 
                                           data-max="{{ $item->product->stock_quantity }}" 
                                           data-cart-id="{{ $item->id }}"
                                           style="width: 50px;"
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-secondary quantity-btn quantity-increment" 
                                            data-cart-id="{{ $item->id }}">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
            
            <div class="col-lg-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal (<span class="item-count">{{ $cartItems->sum('quantity') }}</span> items)</span>
                            <span class="order-summary-subtotal">₹{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="order-summary-total">₹{{ number_format($total, 2) }}</strong>
                        </div>
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 py-3">Proceed to Checkout</a>
                        <div class="text-center mt-3">
                            <a href="{{ route('products.index') }}" class="text-decoration-none">
                                <i class="fas fa-arrow-left me-2"></i> Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('styles')
<style>
    /* Product Image */
    .product-image {
        width: 80px;
        height: 80px;
    }
    
    .product-image img {
        max-height: 100%;
        width: auto;
        object-fit: contain;
    }
    
    .no-image {
        width: 100%;
        height: 100%;
        background-color: #f8f9fa;
        border-radius: 0.25rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Quantity Control */
    .quantity-btn {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        border-radius: 4px !important;
        transition: all 0.2s ease;
    }
    
    .quantity-btn:hover {
        background-color: #f8f9fa;
    }
    
    .quantity-btn i {
        font-size: 0.8rem;
    }
    
    .quantity-input {
        height: 38px;
        text-align: center;
        font-weight: 600;
        border: 1px solid #dee2e6;
        border-radius: 4px !important;
        -moz-appearance: textfield !important;
        -webkit-appearance: textfield !important;
        appearance: textfield !important;
    }
    
    /* Hide spinners on all number inputs */
    .quantity-input::-webkit-outer-spin-button,
    .quantity-input::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button,
    input[type="number"]::-webkit-inner-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }
    
    /* Firefox and other browsers */
    input[type="number"],
    .quantity-input {
        -moz-appearance: textfield !important;
    }
    
    /* Edge */
    input[type=number]::-webkit-inner-spin-button,
    input[type=number]::-webkit-outer-spin-button {
        -webkit-appearance: none !important;
        margin: 0 !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 767.98px) {
        .cart-item {
            padding: 1rem 0;
            border-bottom: 1px solid #eee;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .quantity-btn {
            width: 34px;
            height: 34px;
        }
        
        .quantity-input {
            height: 34px;
            max-width: 50px !important;
        }
    }
    
    /* Cart Item */
    .cart-item {
        padding: 1rem 0;
    }
    
    .cart-item:not(:last-child) {
        border-bottom: 1px solid #dee2e6;
    }
    
    /* Order Summary */
    .order-summary .card-body {
        padding: 1.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Function to update cart item
        function updateCartItem(cartId, quantity) {
            const form = document.getElementById('cart-form');
            form.action = `/cart/update/${cartId}`;
            form.querySelector('input[name="quantity"]').value = quantity;
            form.submit();
        }

        // Handle increment button
        document.querySelectorAll('.quantity-increment').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const cartId = this.dataset.cartId;
                const input = document.getElementById(`quantity-${cartId}`);
                const max = parseInt(input.max) || 999;
                const newValue = Math.min(max, parseInt(input.value) + 1);
                
                if (newValue !== parseInt(input.value)) {
                    input.value = newValue;
                    updateCartItem(cartId, newValue);
                }
            });
        });

        // Handle decrement button
        document.querySelectorAll('.quantity-decrement').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const cartId = this.dataset.cartId;
                const input = document.getElementById(`quantity-${cartId}`);
                const newValue = Math.max(1, parseInt(input.value) - 1);
                
                if (newValue !== parseInt(input.value)) {
                    input.value = newValue;
                    updateCartItem(cartId, newValue);
                }
            });
        });

        // Handle direct input changes
        document.querySelectorAll('.quantity-input').forEach(input => {
            input.addEventListener('change', function() {
                const cartId = this.dataset.cartId;
                const max = parseInt(this.max) || 999;
                let newValue = parseInt(this.value) || 1;
                
                // Ensure value is within bounds
                newValue = Math.max(1, Math.min(max, newValue));
                
                if (newValue !== parseInt(this.value)) {
                    this.value = newValue;
                }
                
                updateCartItem(cartId, newValue);
            });
        });
    });
</script>
@endpush
@endsection
