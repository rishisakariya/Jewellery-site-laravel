@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/alert.css') }}">
@endpush

@section('content')
<div class="container py-5 px-0">
    <h1 class="mb-4" data-aos="fade-down" data-aos-duration="600">My Wishlist</h1>
    
    @if($wishlistItems->isEmpty())
        <div>
            Your wishlist is empty. <a href="{{ route('products.index') }}" class="alert-link text-info">Start shopping</a>
        </div>
    @else
        <!-- Desktop View -->
        <div class="d-none d-md-block" data-aos="fade-up" data-aos-duration="800">
            <div class="container-fluid px-0">
                <div class="row g-0">
                    <div class="col-12">
                        <div class="card shadow-sm mb-4">
                            <div class="card-body p-3">
                                @foreach($wishlistItems as $item)
                                    <div class="row align-items-center wishlist-item py-2" id="wishlist-item-{{ $item->id }}">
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
                                            <h5 class="mb-1" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.3;">{{ $item->product->name }}</h5>
                                            <p class="text-muted small mb-0">{{ $item->product->category->name ?? 'Uncategorized' }}</p>
                                            @if($item->product->stock <= 0)
                                                <span class="badge bg-danger mt-1">Out of Stock</span>
                                            @elseif($item->product->stock < 5)
                                                <span class="badge bg-warning text-dark mt-1">Only {{ $item->product->stock }} left</span>
                                            @endif
                                        </div>
                                        <div class="col-2 text-center">
                                            <h6 class="mb-0">₹{{ number_format($item->product->sale_price ?? $item->product->price, 2) }}</h6>
                                            @if($item->product->sale_price)
                                                <small class="text-muted text-decoration-line-through">₹{{ number_format($item->product->price, 2) }}</small>
                                            @endif
                                        </div>
                                        <div class="col-3">
                                            <div class="d-flex flex-column gap-2">
                                                <a href="{{ route('products.show', $item->product->slug) }}" class="btn btn-outline-dark w-100 mb-1" title="View Details">
                                                    <i class="fas fa-eye me-1"></i> View
                                                </a>
                                                @if($item->product->stock > 0)
                                                    <form action="{{ route('cart.add', $item->product) }}" method="POST" class="add-to-cart-form">
                                                        @csrf
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" class="btn btn-outline-dark w-100">
                                                            <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                                        </button>
                                                    </form>
                                                @else
                                                    <button class="btn btn-secondary w-100" disabled>
                                                        Out of Stock
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-1 text-end">
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger btn-remove-wishlist" 
                                                    title="Remove from wishlist"
                                                    data-wishlist-id="{{ $item->id }}"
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
            @foreach($wishlistItems as $item)
                <div class="card shadow-sm mb-3" id="wishlist-item-mobile-{{ $item->id }}">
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
                                    <div style="flex: 1; min-width: 0; margin-right: 0.5rem;">
                                        <h6 class="mb-1" style="overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; line-height: 1.2;">{{ $item->product->name }}</h6>
                                        <div class="d-flex align-items-center mb-2">
                                            <span class="fw-bold me-2">₹{{ number_format($item->product->sale_price ?? $item->product->price, 2) }}</span>
                                        </div>
                                        @if($item->product->stock <= 0)
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @elseif($item->product->stock < 5)
                                            <span class="badge bg-warning text-dark">Only {{ $item->product->stock }} left</span>
                                        @endif
                                    </div>
                                    <div class="ms-2">
                                        <button type="button" 
                                                class="btn btn-outline-danger btn-remove-wishlist" 
                                                title="Remove"
                                                data-wishlist-id="{{ $item->id }}"
                                                data-product-name="{{ addslashes($item->product->name) }}">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="mt-2 d-flex flex-column gap-2">
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="btn btn-outline-dark w-100 mb-1">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                    @if($item->product->stock > 0)
                                        <form action="{{ route('cart.add', $item->product) }}" method="POST" class="add-to-cart-form">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit" class="btn btn-outline-dark w-100">
                                                <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                            </button>
                                        </form>
                                    @else
                                        <button class="btn btn-secondary w-100" disabled>
                                            Out of Stock
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
<script src="{{ asset('js/alert.js') }}?v={{ time() }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        // Handle remove from wishlist
        document.querySelectorAll('.btn-remove-wishlist').forEach(button => {
            button.addEventListener('click', function() {
                const wishlistId = this.dataset.wishlistId;
                const productName = this.dataset.productName;

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Remove from Wishlist',
                        text: `Remove ${productName} from your wishlist?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, remove it!',
                        cancelButtonText: 'Cancel'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            removeFromWishlist(wishlistId);
                        }
                    });
                } else {
                    if (confirm(`Remove ${productName} from your wishlist?`)) {
                        removeFromWishlist(wishlistId);
                    }
                }
            });
        });

        function removeFromWishlist(wishlistId) {
            if (!csrfToken) {
                showAlert('Security token missing. Please refresh the page.', 'error');
                return;
            }

            fetch(`/wishlist/remove/${wishlistId}`, {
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
                    
                    // Remove item from DOM (both desktop and mobile)
                    const desktopItem = document.getElementById(`wishlist-item-${wishlistId}`);
                    const mobileItem = document.getElementById(`wishlist-item-mobile-${wishlistId}`);
                    
                    [desktopItem, mobileItem].forEach(item => {
                        if (item) {
                            item.style.transition = 'opacity 0.3s';
                            item.style.opacity = '0';
                            setTimeout(() => {
                                item.remove();
                                
                                // Remove associated hr if it exists (desktop view)
                                const nextHr = item.nextElementSibling;
                                if (nextHr && nextHr.tagName === 'HR') {
                                    nextHr.remove();
                                }
                                
                                // Check if wishlist is empty
                                const remainingItems = document.querySelectorAll('[id^="wishlist-item-"]');
                                if (remainingItems.length === 0) {
                                    location.reload();
                                }
                            }, 300);
                        }
                    });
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
