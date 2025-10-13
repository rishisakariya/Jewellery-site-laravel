@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-6 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">All Categories</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
            @if ($product->image_url)
                <img class="img-fluid rounded shadow-sm"
                    src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
                    alt="{{ $product->name }}" style="max-height: 500px; width: 100%; object-fit: contain;">
            @else
                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                    style="height: 300px;">
                    <div class="text-center">
                        <i class="fa fa-image fa-4x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No image available</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <h1 class="h3 mb-3">{{ $product->name }}</h1>
            <div class="h4 text-primary mb-4">₹ {{ number_format($product->price, 2) }}</div>
            @if ($product->description)
                <div class="mb-4">
                    <h5 class="h6 text-uppercase text-muted mb-2">Description</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif
            <div class="mb-4">
                <h5 class="h6 text-uppercase text-muted mb-2">Availability</h5>
                @if ($product->stock > 0)
                    <span class="badge bg-success">In Stock ({{ $product->stock }} available)</span>
                @else
                    <span class="badge bg-secondary">Out of Stock</span>
                @endif
            </div>
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if($product->stock > 0)
                <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-4">
                    @csrf
                    <div class="row g-3 align-items-center mb-3">
                        <div class="col-auto">
                            <label for="quantity" class="col-form-label">Quantity:</label>
                        </div>
                        <div class="col-auto">
                            <div class="input-group" style="width: 120px;">
                                <button type="button" class="btn btn-outline-secondary quantity-btn" data-action="decrement">-</button>
                                <input type="number" name="quantity" id="quantity" class="form-control text-center" value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" class="btn btn-outline-secondary quantity-btn" data-action="increment">+</button>
                            </div>
                        </div>
                        <div class="col-auto">
                            <span class="form-text">{{ $product->stock }} available</span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-dark btn-lg px-4">
                        <i class="fa fa-shopping-cart me-2"></i>
                        Add to Cart
                    </button>
                </form>
            @else
                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    This product is currently out of stock. Please check back later.
                </div>
            @endif

            @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const quantityInput = document.getElementById('quantity');
                    const maxQuantity = parseInt(quantityInput.getAttribute('max'));
                    
                    document.querySelectorAll('.quantity-btn').forEach(button => {
                        button.addEventListener('click', function() {
                            const action = this.getAttribute('data-action');
                            let newValue = parseInt(quantityInput.value);
                            
                            if (action === 'increment' && newValue < maxQuantity) {
                                newValue++;
                            } else if (action === 'decrement' && newValue > 1) {
                                newValue--;
                            }
                            
                            quantityInput.value = newValue;
                        });
                    });

                    // Ensure quantity stays within bounds when manually entered
                    quantityInput.addEventListener('change', function() {
                        let value = parseInt(this.value);
                        if (isNaN(value) || value < 1) {
                            this.value = 1;
                        } else if (value > maxQuantity) {
                            this.value = maxQuantity;
                        }
                    });
                });
            </script>
            @endpush
        </div>
    </div>
@endsection
