@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/alert.css') }}">
@endpush

@section('content')
<div class="container py-5">
    <h1 class="mb-4">My Wishlist</h1>
    
    @if($wishlistItems->isEmpty())
        <div class="alert alert-info">
            Your wishlist is empty. <a href="{{ route('products.index') }}" class="alert-link">Start shopping</a>
        </div>
    @else
        <div class="row">
            @foreach($wishlistItems as $item)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-4" id="wishlist-item-{{ $item->id }}">
                    <div class="card h-100">
                        <div class="position-relative">
                            @if($item->product->image_url)
                                <img class="card-img-top"
                                    src="{{ str_starts_with($item->product->image_url, 'http') ? $item->product->image_url : asset('storage/' . $item->product->image_url) }}"
                                    alt="{{ $item->product->name }}"
                                    style="height: 180px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                                    <i class="fa fa-image fa-2x text-muted"></i>
                                </div>
                            @endif
                            <!-- Remove button -->
                            <button type="button"
                                    class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 btn-remove-wishlist"
                                    data-wishlist-id="{{ $item->id }}"
                                    data-product-name="{{ $item->product->name }}"
                                    title="Remove from wishlist">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="card-body d-flex flex-column p-2">
                            <h5 class="card-title mb-2 text-truncate" style="font-size: 1.2rem;">{{ $item->product->name }}</h5>
                            <p class="card-text text-muted mb-2" style="font-size: 1rem;">
                                ₹{{ number_format($item->product->price, 2) }}
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('products.show', $item->product->slug) }}" class="btn btn-outline-dark btn-sm w-100 mb-2">
                                    <i class="fas fa-eye me-1"></i> View
                                </a>
                                @if($item->product->stock > 0)
                                    <form action="{{ route('cart.add', $item->product) }}" method="POST" class="add-to-cart-form">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-dark btn-sm w-100">
                                            <i class="fas fa-shopping-cart me-1"></i> Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                        Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>

@push('scripts')
<script src="{{ asset('js/alert.js') }}"></script>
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
                    
                    // Remove item from DOM
                    const item = document.getElementById(`wishlist-item-${wishlistId}`);
                    if (item) {
                        item.style.transition = 'opacity 0.3s';
                        item.style.opacity = '0';
                        setTimeout(() => {
                            item.remove();
                            
                            // Check if wishlist is empty
                            const remainingItems = document.querySelectorAll('[id^="wishlist-item-"]');
                            if (remainingItems.length === 0) {
                                location.reload();
                            }
                        }, 300);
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
