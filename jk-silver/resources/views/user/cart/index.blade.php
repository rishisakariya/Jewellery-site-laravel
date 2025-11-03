@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/alert.css') }}">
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
        background-color: transparent !important;
        background: transparent !important;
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
    
    /* Order Summary */
    .order-summary .card-body {
        padding: 1.5rem;
    }
    
    /* Disabled Item Styles */
    .disabled-item {
        opacity: 0.5;
        position: relative;
    }
    
    .disabled-item::after {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 1, 1, 0.3);
        pointer-events: none;
    }
    
    .disabled-item .quantity-btn,
    .disabled-item .quantity-input {
        cursor: not-allowed;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <h1 class="mb-4" data-aos="fade-down" data-aos-duration="600">Shopping Cart</h1>
    
    @if($cartItems->isEmpty())
        <div class="text-center py-5" data-aos="fade-up">
            <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                <i class="fas fa-shopping-cart" style="font-size: 3rem; color: #01ffd5;"></i>
            </div>
            <h3 class="mb-3" style="font-weight: 600;">Your Cart is Empty</h3>
            <p class="text-muted mb-4">Add items to get started</p>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                <i class="fas fa-shopping-bag me-2"></i> Continue Shopping
            </a>
        </div>
        
        @php
            // Clear any success message when cart is empty to prevent duplicate alerts
            session()->forget('success');
        @endphp
    @else
        <!-- Desktop View -->
        <div class="d-none d-md-block" data-aos="fade-up" data-aos-duration="800">
            <div class="container-fluid px-0">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body p-3">
                                @foreach($cartItems as $item)
                                    @php
                                        $isOutOfStock = $item->product->stock <= 0;
                                        $isInsufficientStock = $item->product->stock < $item->quantity;
                                        $isMaxQuantity = $item->quantity >= $item->product->stock && $item->product->stock > 0;
                                    @endphp
                                    <div class="row align-items-center cart-item py-2 {{ $isOutOfStock ? 'disabled-item' : '' }}">
                                        <div class="col-2">
                                            <div class="product-image">
                                                @if($item->product->image_url)
                                                    <img src="{{ $item->product->image_url }}" 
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
                                            <h5 class="mb-1" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.3;">{{ $item->product->name }}</h5>
                                            <p class="text-muted small mb-0">{{ $item->product->category->name }}</p>
                                            <div class="stock-badge mt-1" data-cart-id="{{ $item->id }}" data-stock="{{ $item->product->stock }}" style="max-width: 100%; overflow-wrap: break-word; word-wrap: break-word;">
                                                @if($isOutOfStock)
                                                    <span class="badge bg-danger" style="font-size: 0.75rem; white-space: normal;">Out of Stock</span>
                                                @elseif($isInsufficientStock)
                                                    <span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Only {{ $item->product->stock }} left</span>
                                                @elseif($isMaxQuantity)
                                                    <span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Max quantity reached</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="d-flex align-items-center justify-content-center">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-dark quantity-btn quantity-decrement" 
                                                        data-cart-id="{{ $item->id }}"
                                                        data-view="desktop"
                                                        {{ $isOutOfStock ? 'disabled' : '' }}>
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <input type="text" 
                                                       id="quantity-desktop-{{ $item->id }}"
                                                       class="form-control text-center mx-2 quantity-input" 
                                                       value="{{ $item->quantity }}" 
                                                       data-min="1" 
                                                       data-max="{{ $item->product->stock }}" 
                                                       data-cart-id="{{ $item->id }}"
                                                       style="width: 60px;"
                                                       {{ $isOutOfStock ? 'disabled' : '' }}
                                                       oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                                <button type="button" 
                                                        class="btn btn-sm btn-outline-dark quantity-btn quantity-increment" 
                                                        data-cart-id="{{ $item->id }}"
                                                        data-view="desktop"
                                                        {{ ($isOutOfStock || $isMaxQuantity) ? 'disabled' : '' }}>
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="col-2 text-end">
                                            <h6 class="mb-0">₹{{ number_format($item->total, 2) }}</h6>
                                            <small class="text-muted">₹{{ number_format($item->price, 2) }} each</small>
                                        </div>
                                        <div class="col-1 text-end">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger btn-remove-item" 
                                                    title="Remove from cart"
                                                    data-cart-id="{{ $item->id }}"
                                                    data-product-name="{{ addslashes($item->product->name) }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <div class="my-3" style="height: 1px; background-color: #1f2430;"></div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile View -->
        <div class="d-md-none" data-aos="fade-up" data-aos-duration="800">
            @foreach($cartItems as $item)
                @php
                    $isOutOfStock = $item->product->stock <= 0;
                    $isInsufficientStock = $item->product->stock < $item->quantity;
                    $isMaxQuantity = $item->quantity >= $item->product->stock && $item->product->stock > 0;
                @endphp
                <div class="card shadow-sm mb-3 {{ $isOutOfStock ? 'disabled-item' : '' }}">
                    <div class="card-body p-3">
                        <div class="row g-2">
                            <!-- Product Image -->
                            <div class="col-4">
                                <div class="product-image" style="height: 100px; overflow: hidden; border-radius: 8px;">
                                    @if($item->product->image_url)
                                        <img src="{{ $item->product->image_url }}" 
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
                                    <div style="flex: 1; min-width: 0; margin-right: 0.5rem;">
                                        <h6 class="mb-1" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.2;">{{ $item->product->name }}</h6>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="fw-bold me-2">₹{{ number_format($item->price, 2) }} <small>each</small></span>
                                        </div>
                                        <h6 class="mb-2">Total: ₹{{ number_format($item->total, 2) }}</h6>
                                    </div>
                                    <form method="POST" action="{{ route('cart.remove', $item->id) }}" class="ms-2 d-inline mobile-delete-form" id="mobile-delete-cart-item-{{ $item->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-danger" 
                                                title="Remove"
                                                onclick="confirmDelete('mobile-delete-cart-item-{{ $item->id }}', 'Remove Item', 'Are you sure you want to remove {{ addslashes($item->product->name) }} from your cart?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                
                                <!-- Quantity Controls -->
                                <div class="d-flex align-items-center mt-2">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-dark quantity-btn quantity-decrement" 
                                            data-cart-id="{{ $item->id }}"
                                            data-view="mobile"
                                            {{ $isOutOfStock ? 'disabled' : '' }}>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" 
                                           id="quantity-mobile-{{ $item->id }}"
                                           class="form-control text-center mx-2 quantity-input" 
                                           value="{{ $item->quantity }}" 
                                           data-min="1" 
                                           data-max="{{ $item->product->stock }}" 
                                           data-cart-id="{{ $item->id }}"
                                           style="width: 50px;"
                                           {{ $isOutOfStock ? 'disabled' : '' }}
                                           oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-dark quantity-btn quantity-increment" 
                                            data-cart-id="{{ $item->id }}"
                                            data-view="mobile"
                                            {{ ($isOutOfStock || $isMaxQuantity) ? 'disabled' : '' }}>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <!-- Stock Badge -->
                                <div class="mt-2">
                                    <div class="stock-badge" data-cart-id="{{ $item->id }}" data-stock="{{ $item->product->stock }}" style="max-width: 100%; overflow-wrap: break-word; word-wrap: break-word;">
                                        @if($isOutOfStock)
                                            <span class="badge bg-danger" style="font-size: 0.75rem; white-space: normal;">Out of Stock</span>
                                        @elseif($isInsufficientStock)
                                            <span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Only {{ $item->product->stock }} left</span>
                                        @elseif($isMaxQuantity)
                                            <span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Max quantity reached</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
            
            <div class="col-lg-4" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Subtotal (<span class="item-count">{{ $cartItems->filter(fn($item) => $item->product->stock > 0)->sum('quantity') }}</span> items)</span>
                            <span class="order-summary-subtotal">₹{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if($cartItems->filter(fn($item) => $item->product->stock <= 0)->count() > 0)
                            <div class="mb-3" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Some items are out of stock and excluded from total.
                            </div>
                        @endif
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping</span>
                            <span class="order-summary-shipping">
                                @if($shippingCharges > 0)
                                    ₹{{ number_format($shippingCharges, 2) }}
                                @else
                                    <span class="text-success">FREE</span>
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Tax (GST 3%)</span>
                            <span class="order-summary-tax">₹{{ number_format($tax, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="order-summary-total">₹{{ number_format($total, 2) }}</strong>
                        </div>
                        @if($cartItems->filter(fn($item) => $item->product->stock > 0)->count() > 0)
                            <a href="{{ route('checkout') }}" class="btn btn-primary w-100 py-2">Proceed to Checkout</a>
                        @else
                            <button class="btn btn-secondary w-100 py-2" disabled>Checkout Unavailable</button>
                        @endif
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

@push('scripts')
<script src="{{ asset('js/alert.js') }}?v={{ time() }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Show loading state
        function showLoading(button) {
            button.disabled = true;
            button.style.opacity = '0.6';
        }

        // Hide loading state
        function hideLoading(button) {
            button.disabled = false;
            button.style.opacity = '1';
        }

        // Update cart UI after successful update
        function updateCartUI(data, cartId) {
            const quantity = data.quantity;
            
            // Update item total for both desktop and mobile
            document.querySelectorAll(`input[data-cart-id="${cartId}"]`).forEach(input => {
                const cartItem = input.closest('.cart-item') || input.closest('.card');
                if (cartItem) {
                    const totalElements = cartItem.querySelectorAll('h6');
                    totalElements.forEach(el => {
                        if (el.textContent.includes('₹') || el.textContent.includes('Total')) {
                            if (el.textContent.includes('Total')) {
                                el.textContent = 'Total: ₹' + parseFloat(data.item_total).toFixed(2);
                            } else if (!el.classList.contains('mb-1')) {
                                el.textContent = '₹' + parseFloat(data.item_total).toFixed(2);
                            }
                        }
                    });
                }
            });

            // Update stock badges based on new quantity
            document.querySelectorAll(`.stock-badge[data-cart-id="${cartId}"]`).forEach(badge => {
                const stock = parseInt(badge.dataset.stock);
                let badgeHtml = '';
                
                if (stock <= 0) {
                    badgeHtml = '<span class="badge bg-danger" style="font-size: 0.75rem; white-space: normal;">Out of Stock</span>';
                } else if (stock < quantity) {
                    badgeHtml = `<span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Only ${stock} left</span>`;
                } else if (quantity >= stock) {
                    badgeHtml = '<span class="badge bg-warning text-dark" style="font-size: 0.75rem; white-space: normal;">Max quantity reached</span>';
                }
                
                badge.innerHTML = badgeHtml;
            });

            // Update increment button states
            document.querySelectorAll(`.quantity-increment[data-cart-id="${cartId}"]`).forEach(btn => {
                const input = document.querySelector(`input[data-cart-id="${cartId}"]`);
                if (input) {
                    const max = parseInt(input.dataset.max);
                    btn.disabled = (quantity >= max);
                }
            });

            // Update order summary
            const subtotalEl = document.querySelector('.order-summary-subtotal');
            const shippingEl = document.querySelector('.order-summary-shipping');
            const taxEl = document.querySelector('.order-summary-tax');
            const totalEl = document.querySelector('.order-summary-total');
            const countEl = document.querySelector('.item-count');
            
            if (subtotalEl) subtotalEl.textContent = '₹' + parseFloat(data.subtotal).toFixed(2);
            if (shippingEl) {
                if (parseFloat(data.shipping_charges) > 0) {
                    shippingEl.innerHTML = '₹' + parseFloat(data.shipping_charges).toFixed(2);
                } else {
                    shippingEl.innerHTML = '<span class="text-success">FREE</span>';
                }
            }
            if (taxEl) taxEl.textContent = '₹' + parseFloat(data.tax).toFixed(2);
            if (totalEl) totalEl.textContent = '₹' + parseFloat(data.cart_total).toFixed(2);
            if (countEl) countEl.textContent = data.item_count;
            
            // Update free shipping alert
            const freeShippingAlert = document.querySelector('.alert-info');
            const subtotal = parseFloat(data.subtotal);
            if (subtotal > 0 && subtotal < 1000) {
                const remaining = (1000 - subtotal).toFixed(2);
                if (freeShippingAlert) {
                    freeShippingAlert.querySelector('strong').textContent = '₹' + remaining;
                    freeShippingAlert.style.display = 'block';
                }
            } else if (freeShippingAlert) {
                freeShippingAlert.style.display = 'none';
            }

            // Show message if any
            if (data.message) {
                showAlert(data.message, 'info');
            }
        }

        // Update cart item quantity via AJAX
        function updateCartItem(cartId, quantity, button) {
            if (!csrfToken) {
                showAlert('Security token missing. Please refresh the page.', 'error');
                return;
            }

            showLoading(button);

            fetch(`/cart/update/${cartId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateCartUI(data, cartId);
                } else {
                    showAlert(data.message || 'Failed to update cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                hideLoading(button);
            });
        }

        // Handle quantity buttons (increment/decrement)
        function handleQuantityButton(button, isIncrement) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.disabled) return;

                const cartId = this.dataset.cartId;
                const view = this.dataset.view || 'desktop';
                const input = document.getElementById(`quantity-${view}-${cartId}`);
                if (!input) return;

                const currentValue = parseInt(input.value) || 1;
                const max = parseInt(input.dataset.max) || 999;
                
                const newValue = isIncrement 
                    ? Math.min(max, currentValue + 1)
                    : Math.max(1, currentValue - 1);
                
                if (newValue !== currentValue) {
                    // Update both desktop and mobile inputs
                    document.querySelectorAll(`input[data-cart-id="${cartId}"]`).forEach(inp => {
                        inp.value = newValue;
                    });
                    updateCartItem(cartId, newValue, this);
                }
            });
        }

        // Attach increment handlers
        document.querySelectorAll('.quantity-increment').forEach(button => {
            handleQuantityButton(button, true);
        });

        // Attach decrement handlers
        document.querySelectorAll('.quantity-decrement').forEach(button => {
            handleQuantityButton(button, false);
        });

        // Handle direct input changes
        document.querySelectorAll('.quantity-input').forEach(input => {
            let timeoutId;
            input.addEventListener('input', function() {
                clearTimeout(timeoutId);
                timeoutId = setTimeout(() => {
                    const cartId = this.dataset.cartId;
                    const max = parseInt(this.dataset.max) || 999;
                    let newValue = parseInt(this.value) || 1;
                    
                    // Ensure value is within bounds
                    newValue = Math.max(1, Math.min(max, newValue));
                    
                    // Update both desktop and mobile inputs
                    document.querySelectorAll(`input[data-cart-id="${cartId}"]`).forEach(inp => {
                        inp.value = newValue;
                    });
                    
                    const button = this.closest('.d-flex')?.querySelector('.quantity-btn');
                    updateCartItem(cartId, newValue, button || this);
                }, 800);
            });
        });

        // Handle remove item with confirmation
        document.querySelectorAll('.btn-remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const cartId = this.dataset.cartId;
                const productName = this.dataset.productName;

                // Use global confirmAction function
                confirmAction(
                    () => removeCartItem(cartId),
                    'Remove Item',
                    `Are you sure you want to remove ${productName} from your cart?`,
                    'Yes, remove it!'
                );
            });
        });

        // Remove cart item via AJAX
        function removeCartItem(cartId) {
            if (!csrfToken) {
                showAlert('Security token missing. Please refresh the page.', 'error');
                return;
            }

            fetch(`/cart/remove/${cartId}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showAlert(data.message, 'success');
                    
                    if (data.cart_empty) {
                        // Reload page if cart is empty
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        // Remove the item from DOM (both desktop and mobile)
                        document.querySelectorAll(`button[data-cart-id="${cartId}"]`).forEach(btn => {
                            const cartItem = btn.closest('.cart-item') || btn.closest('.card');
                            if (cartItem) {
                                cartItem.style.transition = 'opacity 0.3s';
                                cartItem.style.opacity = '0';
                                setTimeout(() => {
                                    cartItem.remove();
                                    // Remove associated hr if it exists
                                    const nextHr = cartItem.nextElementSibling;
                                    if (nextHr && nextHr.tagName === 'HR') {
                                        nextHr.remove();
                                    }
                                }, 300);
                            }
                        });

                        // Update order summary
                        const subtotalEl = document.querySelector('.order-summary-subtotal');
                        const shippingEl = document.querySelector('.order-summary-shipping');
                        const taxEl = document.querySelector('.order-summary-tax');
                        const totalEl = document.querySelector('.order-summary-total');
                        const countEl = document.querySelector('.item-count');
                        
                        if (subtotalEl) subtotalEl.textContent = '₹' + parseFloat(data.subtotal).toFixed(2);
                        if (shippingEl) {
                            if (parseFloat(data.shipping_charges) > 0) {
                                shippingEl.innerHTML = '₹' + parseFloat(data.shipping_charges).toFixed(2);
                            } else {
                                shippingEl.innerHTML = '<span class="text-success">FREE</span>';
                            }
                        }
                        if (taxEl) taxEl.textContent = '₹' + parseFloat(data.tax).toFixed(2);
                        if (totalEl) totalEl.textContent = '₹' + parseFloat(data.cart_total).toFixed(2);
                        if (countEl) countEl.textContent = data.item_count;
                        
                        // Update free shipping alert
                        const freeShippingAlert = document.querySelector('.alert-info');
                        const subtotal = parseFloat(data.subtotal);
                        if (subtotal > 0 && subtotal < 1000) {
                            const remaining = (1000 - subtotal).toFixed(2);
                            if (freeShippingAlert) {
                                freeShippingAlert.querySelector('strong').textContent = '₹' + remaining;
                                freeShippingAlert.style.display = 'block';
                            }
                        } else if (freeShippingAlert) {
                            freeShippingAlert.style.display = 'none';
                        }
                    }
                } else {
                    showAlert(data.message || 'Failed to remove item', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred. Please try again.', 'error');
            });
        }
    });
</script>
@endpush
@endsection
