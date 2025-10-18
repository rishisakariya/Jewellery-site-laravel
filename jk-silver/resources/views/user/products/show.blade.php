@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/alert.css') }}">
@endpush

@section('content')
    <div class="row">
        <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-duration="800">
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
            
            @php
                $coverImage = $product->images()->where('is_cover', true)->first();
                $galleryImages = $product->galleryImages;
                $allImages = collect();
                if ($coverImage) {
                    $allImages->push($coverImage);
                }
                $allImages = $allImages->merge($galleryImages);
            @endphp
            
            @if ($allImages->count() > 0)
                <span class="text-muted mb-2 d-block font-weight-bold">Product Images</span>
                
                <!-- Main Image Display -->
                <div class="main-image-container mb-3 position-relative">
                    <img id="mainProductImage" 
                         class="img-fluid rounded shadow-sm w-100"
                         src="{{ str_starts_with($allImages->first()->image_url, 'http') ? $allImages->first()->image_url : asset('storage/' . $allImages->first()->image_url) }}"
                         alt="{{ $product->name }}" 
                         style="max-height: 500px; object-fit: contain;">
                </div>
                
                <!-- Image Thumbnails -->
                @if ($allImages->count() > 1)
                    <div class="image-thumbnails d-flex gap-2 overflow-auto pb-2">
                        @foreach($allImages as $index => $image)
                            <div class="thumbnail-wrapper {{ $index === 0 ? 'active' : '' }}" 
                                 onclick="changeMainImage('{{ str_starts_with($image->image_url, 'http') ? $image->image_url : asset('storage/' . $image->image_url) }}', this)">
                                <img src="{{ str_starts_with($image->image_url, 'http') ? $image->image_url : asset('storage/' . $image->image_url) }}"
                                     alt="Thumbnail {{ $index + 1 }}"
                                     class="img-thumbnail"
                                     style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;">
                            </div>
                        @endforeach
                    </div>
                @endif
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
        <div class="col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="100">
            <!-- Product Header -->
            <div class="product-header mb-md-4">
                <h4 class="text-muted mb-2 d-block font-weight-bold text-center text-uppercase mb-4 border-bottom border-dark p-2">Product Details</h4>
                <span class="h3 fw-bold"><span class="text-muted ">Name : </span>{{ $product->name }}</span>
                
                <div class="price mb-2 mb-md-4 mt-0">
                    <div class="d-flex flex-wrap align-items-center gap-2 gap-md-3">
                        <span class="h5 fw-bold mb-0 mt-2"><span class="text-muted">Price : </span> ₹{{ number_format($product->price, 2) }}</span>
                        @if($product->compare_price > $product->price)
                            <span class="text-decoration-line-through text-muted">₹{{ number_format($product->compare_price, 2) }}</span>
                            <span class="badge bg-danger px-2 py-1">
                                {{ round((($product->compare_price - $product->price) / $product->compare_price) * 100) }}% OFF
                            </span>
                        @endif
                    </div>
                    @if($product->stock > 0)
                        <div class="text-success mt-3">
                            <i class="fas fa-check-circle"></i> In Stock & Ready to Ship
                        </div>
                    @endif
                </div>
            </div>

            <!-- Action Buttons -->
    <div class="action-buttons mt-4">
        @if ($product->stock > 0)
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                <!-- Add to Cart Button -->
                @auth
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="d-inline-block">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-outline-dark btn-md fw-bold" style="min-width: 140px; padding: 0.5rem 1rem;">
                            <i class="fas fa-shopping-cart me-2" aria-hidden="true"></i>
                            <span>Add to Cart</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login', ['redirect' => '/product/' . $product->slug, 'cart_add' => $product->slug]) }}" 
                       class="btn btn-outline-dark btn-md fw-bold" 
                       style="min-width: 140px; padding: 0.5rem 1rem;">
                        <i class="fas fa-shopping-cart me-2" aria-hidden="true"></i>
                        <span>Add to Cart</span>
                    </a>
                @endauth

                <!-- Like Button -->
                <button type="button" 
                        class="btn btn-outline-dark btn-md btn-wishlist-toggle {{ $isInWishlist ? 'liked' : '' }}" 
                        data-product-slug="{{ $product->slug }}"
                        style="padding: 0.5rem 1.25rem;"
                        title="{{ $isInWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                    <i class="{{ $isInWishlist ? 'fas' : 'far' }} fa-heart me-2" aria-hidden="true"></i>
                    <span class="like-text">{{ $isInWishlist ? 'Liked' : 'Like' }}</span>
                </button>
            </div>
        @else
            <!-- Out of Stock Message -->
            <div class="mb-3 text-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                This product is currently out of stock.
            </div>
            
            <!-- Like Button (Still Available) -->
            <div>
                <button type="button" 
                        class="btn btn-outline-dark btn-md btn-wishlist-toggle {{ $isInWishlist ? 'liked' : '' }}" 
                        data-product-slug="{{ $product->slug }}"
                        style="padding: 0.5rem 1.25rem;"
                        title="{{ $isInWishlist ? 'Remove from wishlist' : 'Add to wishlist' }}">
                    <i class="{{ $isInWishlist ? 'fas' : 'far' }} fa-heart me-2" aria-hidden="true"></i>
                    <span class="like-text">{{ $isInWishlist ? 'Liked' : 'Like' }}</span>
                </button>
            </div>
        @endif
    </div>
            <!-- Product Description -->
            @if ($product->description)
                <div class="product-description mb-4 mb-lg-5">
                    <h5 class="h6 text-uppercase text-muted mb-3 mt-4">Product Description</h5>
                    <div class="border-top py-3 border-dark p-2">
                        <div class="product-text">
                            {!! nl2br(e($product->description)) !!}
                        </div>
                    </div>
                </div>
                @endif
            
            <!-- Additional Product Info -->
            <div class="mt-4 pt-3 border-top">
                <div class="row g-2">
                    <div class="col-6">
                        <div class="text-center p-2">
                            <div class="text-primary mb-1"><i class="fas fa-truck"></i></div>
                            <div class="small">Free Shipping</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-2">
                            <div class="text-primary mb-1"><i class="fas fa-shield-alt"></i></div>
                            <div class="small">Secure Payment</div>
                        </div>
                    </div>
                </div>
            </div>

            <style>
                /* Base Styles */
                .product-header {
                    /* padding-bottom: 0.75rem; */
                    padding-top: 6rem;
                }
                
                .price-section {
                    background: #f8f9fa;
                    border-radius: 0.5rem;
                }
                
                .product-text {
                    line-height: 1.6;
                    color: #ffffffd3;
                    font-size: 0.95rem;
                }
                
                .action-buttons {
                    margin: 1.5rem 0;
                }
                
                /* Button Styles */
                .btn-lg {
                    font-size: 0.95rem;
                    padding: 0.65rem 1rem;
                    border-radius: 0.5rem;
                    transition: all 0.2s ease;
                }
                
                .btn:hover {
                    transform: translateY(-1px);
                    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
                }
                
                /* Desktop Styles */
                @media (min-width: 768px) {
                    .h1-lg {
                        font-size: 2.25rem;
                    }
                    
                    .price-section {
                        padding: 1.25rem !important;
                        border-radius: 0.75rem;
                    }
                    
                    .product-text {
                        font-size: 1.05rem;
                        line-height: 1.7;
                    }
                    
                    .btn-lg {
                        padding: 0.75rem 1.25rem;
                        font-size: 1rem;
                    }
                }
                
                /* Mobile Optimizations */
                @media (max-width: 767.98px) {
                    .product-header {
                        /* margin-top: -0.5rem; */
                        padding-top: 0;
                    }
                    
                    .price-section {
                        margin: 0 -1rem;
                        border-radius: 0;
                        padding: 1rem !important;
                    }
                    
                    .btn-lg {
                        font-size: 0.9rem;
                        padding: 0.6rem 1rem;
                    }
                    
                    .action-buttons {
                        margin: 1.25rem 0;
                    }
                }
                
                /* Touch Feedback */
                .btn:active {
                    transform: translateY(0);
                    box-shadow: none;
                }
            </style>

            @push('scripts')
            <script src="{{ asset('js/alert.js') }}?v={{ time() }}"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                    // Handle wishlist toggle
                    const wishlistBtn = document.querySelector('.btn-wishlist-toggle');
                    if (wishlistBtn) {
                        wishlistBtn.addEventListener('click', function() {
                            const productSlug = this.dataset.productSlug;
                            const isLiked = this.classList.contains('liked');
                            const heartIcon = this.querySelector('i');
                            const likeText = this.querySelector('.like-text');

                            // Check if user is logged in
                            if (!csrfToken) {
                                // Store current page URL to redirect back after login
                                sessionStorage.setItem('redirectAfterLogin', window.location.href);
                                
                                // Show message and redirect to login with wishlist action
                                showAlert('Please login to add items to your wishlist', 'info');
                                setTimeout(function() {
                                    window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname) + '&wishlist_add=' + productSlug;
                                }, 1000);
                                return;
                            }

                            this.disabled = true;

                            fetch(`/wishlist/toggle/${productSlug}`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (response.status === 401) {
                                    // User is not authenticated
                                    sessionStorage.setItem('redirectAfterLogin', window.location.href);
                                    showAlert('Please login to add items to your wishlist', 'info');
                                    setTimeout(function() {
                                        window.location.href = '/login?redirect=' + encodeURIComponent(window.location.pathname) + '&wishlist_add=' + productSlug;
                                    }, 1000);
                                    return null;
                                }
                                return response.json();
                            })
                            .then(data => {
                                if (!data) return;
                                
                                if (data.success) {
                                    if (data.is_liked) {
                                        this.classList.add('liked');
                                        heartIcon.classList.remove('far');
                                        heartIcon.classList.add('fas');
                                        likeText.textContent = 'Liked';
                                        this.title = 'Remove from wishlist';
                                    } else {
                                        this.classList.remove('liked');
                                        heartIcon.classList.remove('fas');
                                        heartIcon.classList.add('far');
                                        likeText.textContent = 'Like';
                                        this.title = 'Add to wishlist';
                                    }
                                    showAlert(data.message, 'success');
                                } else {
                                    showAlert(data.message || 'Failed to update wishlist', 'error');
                                }
                            })
                            .catch(error => {
                                console.error('Error:', error);
                                showAlert('An error occurred. Please try again.', 'error');
                            })
                            .finally(() => {
                                this.disabled = false;
                            });
                        });
                    }
                });
            </script>

            <style>
            .btn-wishlist-toggle.liked i {
                color: #ff4757;
            }

            .btn-wishlist-toggle:hover i {
                transform: scale(1.1);
                transition: transform 0.2s ease;
            }
            
            /* Image Gallery Styles */
            .thumbnail-wrapper {
                border: 2px solid transparent;
                border-radius: 0.25rem;
                transition: all 0.2s ease;
            }
            
            .thumbnail-wrapper.active {
                border-color: #007bff;
            }
            
            .thumbnail-wrapper:hover {
                border-color: #0056b3;
            }
            
            .image-thumbnails::-webkit-scrollbar {
                height: 6px;
            }
            
            .image-thumbnails::-webkit-scrollbar-track {
                background: #f1f1f1;
                border-radius: 10px;
            }
            
            .image-thumbnails::-webkit-scrollbar-thumb {
                background: #888;
                border-radius: 10px;
            }
            
            .image-thumbnails::-webkit-scrollbar-thumb:hover {
                background: #555;
            }
            
            </style>
            
            <script>
            // Change main product image
            function changeMainImage(imageUrl, thumbnail) {
                document.getElementById('mainProductImage').src = imageUrl;
                
                // Update active thumbnail
                document.querySelectorAll('.thumbnail-wrapper').forEach(wrapper => {
                    wrapper.classList.remove('active');
                });
                thumbnail.classList.add('active');
            }
            </script>
            @endpush
        </div>
    </div>
@endsection
