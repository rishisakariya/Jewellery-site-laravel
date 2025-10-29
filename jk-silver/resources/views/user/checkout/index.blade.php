@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0">Shipping Information</h4>
                </div>
                <div class="card-body">
                    <form id="checkout-form">
                        @csrf
                        <div class="mb-3">
                            <label for="customer_name" class="form-label">Full Name *</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name" 
                                   value="{{ auth()->user()->name }}" 
                                   pattern="[a-zA-Z\s]+" 
                                   minlength="2" 
                                   maxlength="255"
                                   placeholder="Enter your full name"
                                   required>
                            <small class="form-text text-muted">Only letters and spaces allowed</small>
                            <div class="invalid-feedback">Please enter a valid name (letters only).</div>
                        </div>
                        <div class="mb-3">
                            <label for="customer_email" class="form-label">Email *</label>
                            <input type="email" class="form-control" id="customer_email" name="customer_email" 
                                   value="{{ auth()->user()->email }}" 
                                   maxlength="255"
                                   placeholder="your@email.com"
                                   required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>
                        <div class="mb-3">
                            <label for="customer_phone" class="form-label">Mobile Number *</label>
                            <input type="tel" class="form-control" id="customer_phone" name="customer_phone" 
                                   pattern="[6-9][0-9]{9}" 
                                   maxlength="10"
                                   placeholder="9876543210"
                                   required>
                            <small class="form-text text-muted">Enter 10-digit Indian mobile number (e.g., 9876543210)</small>
                            <div class="invalid-feedback">Please enter a valid 10-digit mobile number starting with 6-9.</div>
                        </div>
                        <div class="mb-3">
                            <label for="shipping_address" class="form-label">Shipping Address *</label>
                            <textarea class="form-control" id="shipping_address" name="shipping_address" 
                                      rows="3" 
                                      minlength="10" 
                                      maxlength="500"
                                      placeholder="House/Flat No., Street, Landmark"
                                      required></textarea>
                            <small class="form-text text-muted">Enter complete address with house number, street, and landmark</small>
                            <div class="invalid-feedback">Address must be at least 10 characters long.</div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="city" class="form-label">City *</label>
                                <input type="text" class="form-control" id="city" name="city" 
                                       pattern="[a-zA-Z\s]+" 
                                       minlength="2" 
                                       maxlength="100"
                                       placeholder="Mumbai"
                                       required>
                                <div class="invalid-feedback">Please enter a valid city name.</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="state" class="form-label">State *</label>
                                <input type="text" class="form-control" id="state" name="state" 
                                       pattern="[a-zA-Z\s]+" 
                                       minlength="2" 
                                       maxlength="100"
                                       placeholder="Maharashtra"
                                       required>
                                <div class="invalid-feedback">Please enter a valid state name.</div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="pincode" class="form-label">Pincode *</label>
                            <input type="text" class="form-control" id="pincode" name="pincode" 
                                   pattern="[1-9][0-9]{5}" 
                                   maxlength="6"
                                   placeholder="400001"
                                   required>
                            <small class="form-text text-muted">Enter 6-digit Indian pincode (e.g., 400001)</small>
                            <div class="invalid-feedback">Please enter a valid 6-digit pincode.</div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mb-2">
                <div class="card-header">
                    <h4 class="mb-0">Payment Method</h4>
                </div>
                <div class="card-body">
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="radio" name="payment_method" 
                               id="razorpay" value="razorpay" checked form="checkout-form">
                        <label class="form-check-label" for="razorpay">
                            <i class="fas fa-credit-card me-2"></i>Pay Online (Razorpay)
                            <small class="d-block text-muted">Debit/Credit Card, UPI, Net Banking, Wallets</small>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Order Summary</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                        <span>₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Tax (GST 3%)</span>
                        <span>₹{{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Shipping</span>
                        <span>{{ $shippingCharges > 0 ? '₹' . number_format($shippingCharges, 2) : 'Free' }}</span>
                    </div>
                    @if($subtotal < 1000)
                        <small class="text-muted d-block mb-3">
                            <i class="fas fa-info-circle"></i> Add ₹{{ number_format(1000 - $subtotal, 2) }} more for free shipping!
                        </small>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong class="text-primary">₹{{ number_format($total, 2) }}</strong>
                    </div>

                    <button type="button" id="place-order-btn" class="btn btn-primary w-100 py-3">
                        <i class="fas fa-lock me-2"></i>Place Order
                    </button>

                    <div class="text-center mt-3">
                        <a href="{{ route('cart.index') }}" class="text-decoration-none">
                            <i class="fas fa-arrow-left me-2"></i> Back to Cart
                        </a>
                    </div>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-shield-alt me-1"></i> Secure checkout
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkoutForm = document.getElementById('checkout-form');
        const placeOrderBtn = document.getElementById('place-order-btn');
        
        placeOrderBtn.addEventListener('click', function() {
            if (!checkoutForm.checkValidity()) {
                checkoutForm.reportValidity();
                return;
            }

            placeOrderBtn.disabled = true;
            placeOrderBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

            const formData = new FormData(checkoutForm);
            
            fetch('{{ route('checkout.create-order') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    return response.json().then(err => {
                        throw err;
                    });
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    if (data.razorpay_order_id) {
                        // Razorpay payment
                        var options = {
                            key: data.razorpay_key,
                            amount: data.amount,
                            currency: data.currency,
                            name: data.name,
                            description: 'Order Payment',
                            order_id: data.razorpay_order_id,
                            handler: function(response) {
                                verifyPayment(response, data.order_id);
                            },
                            prefill: {
                                name: data.customer_name,
                                email: data.customer_email,
                                contact: data.customer_phone
                            },
                            theme: {
                                color: '#0d6efd'
                            },
                            modal: {
                                ondismiss: function() {
                                    placeOrderBtn.disabled = false;
                                    placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
                                }
                            }
                        };
                        
                        var rzp = new Razorpay(options);
                        rzp.on('payment.failed', function(response) {
                            handlePaymentFailure(data.order_id, response.error);
                        });
                        rzp.open();
                    }
                } else {
                    alert(data.message || 'Failed to create order');
                    placeOrderBtn.disabled = false;
                    placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                
                // Handle validation errors
                if (error.errors) {
                    let errorMessages = [];
                    for (let field in error.errors) {
                        errorMessages.push(error.errors[field][0]);
                        
                        // Highlight the field with error
                        const input = document.querySelector(`[name="${field}"]`);
                        if (input) {
                            input.classList.add('is-invalid');
                            input.addEventListener('input', function() {
                                this.classList.remove('is-invalid');
                            }, { once: true });
                        }
                    }
                    alert('Please correct the following errors:\n\n' + errorMessages.join('\n'));
                } else {
                    alert(error.message || 'An error occurred. Please try again.');
                }
                
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
            });
        });

        function verifyPayment(razorpayResponse, orderId) {
            fetch('{{ route('payment.verify') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    razorpay_payment_id: razorpayResponse.razorpay_payment_id,
                    razorpay_order_id: razorpayResponse.razorpay_order_id,
                    razorpay_signature: razorpayResponse.razorpay_signature,
                    order_id: orderId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    alert(data.message || 'Payment verification failed');
                    placeOrderBtn.disabled = false;
                    placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred during verification.');
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
            });
        }

        function handlePaymentFailure(orderId, error) {
            fetch('{{ route('payment.failed') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    order_id: orderId,
                    error_code: error.code,
                    error_description: error.description
                })
            })
            .then(response => response.json())
            .then(data => {
                alert('Payment failed: ' + (error.description || 'Unknown error'));
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="fas fa-lock me-2"></i>Place Order';
            });
        }
    });
</script>
@endpush

@endsection
