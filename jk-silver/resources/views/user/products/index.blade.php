@extends('layouts.app')

@push('styles')
    <style>
        @media (max-width: 767.98px) {
            .card {
                height: 100%;
                display: flex;
                flex-direction: column;
            }

            .card-body {
                flex: 1;
                padding: 0.75rem;
            }

            .card-img-top {
                height: 160px;
            }

            .card-title {
                font-size: 0.95rem !important;
                margin-bottom: 0.3rem !important;
            }

            .card-text {
                font-size: 0.9rem !important;
                margin-bottom: 0.5rem !important;
            }

            .btn {
                padding: 0.25rem 0.5rem;
                font-size: 0.85rem;
            }
        }

        @media (min-width: 1200px) {
            .col-lg-2 {
                flex: 0 0 16.666667%;
                max-width: 16.666667%;
            }

            .card {
                height: 100%;
            }

            .card-img-top {
                height: 200px;
                object-fit: cover;
            }
        }
    </style>
@endpush

@section('content')
        <!-- Search Query Display -->
        {{-- @if(isset($searchQuery) && !empty($searchQuery))
            <div class="mb-4" data-aos="fade-down" data-aos-duration="600">
                @if($products->total() > 0)
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 px-2">
                        <div class="text-muted" style="font-size: 0.95rem;">
                            <i class="fas fa-check-circle" style="color: #28a745;"></i> Found {{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'products' }}
                        </div>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-danger btn-sm" style="white-space: nowrap;">
                            <i class="fas fa-times me-1"></i> Clear Search
                        </a>
                    </div>
                @endif
            </div>
        @endif --}}

        <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
            <h2 class="display-5 fw-bold mb-3">{{ isset($searchQuery) && !empty($searchQuery) ? 'Search Results' : 'Our Exquisite Collections' }}</h2>
            <p class="lead text-muted">{{ isset($searchQuery) && !empty($searchQuery) ? 'Products matching your search criteria' : 'Discover our handcrafted jewelry pieces, each telling a unique story of elegance and craftsmanship' }}</p>
            <div class="mb-4">
                @if($products->total() > 0)
                    <!-- Search Query Display -->
                    @if(isset($searchQuery) && !empty($searchQuery))
                        <div class="text-muted" style="font-size: 0.95rem;">
                            <i class="fas fa-check-circle mb-2" style="color: #28a745;"></i> Found {{ $products->total() }} {{ $products->total() === 1 ? 'product' : 'products' }}
                        </div>
                        <a href="{{ route('products.index') }}" class="btn btn-outline-danger btn-sm" style="white-space: nowrap;">
                            <i class="fas fa-times me-1"></i> Clear Search
                        </a>
                    @endif
                @endif
            </div>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
            </div>
        </div>

    <div class="row px-2">
        @forelse($products as $product)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3 px-2" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="card h-100">
                    @if ($product->image_url)
                        <img class="card-img-top"
                            src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
                            alt="{{ $product->name }}" style="height: 180px; object-fit: cover;" class="product-image">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="fa fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column p-2">
                        <h5 class="card-title mb-2 text-truncate" style="font-size: 1.2rem;">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-2" style="font-size: 1.2rem;">₹
                            {{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-dark w-100">
                            <i class="fas fa-eye me-1 mb-1"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5" style="min-height: 400px; display: flex; align-items: center; justify-content: center;">
                    @if(isset($searchQuery) && !empty($searchQuery))
                        <div data-aos="fade-up">
                            <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                                <i class="fas fa-search" style="font-size: 3rem; color: #01ffd5;"></i>
                            </div>
                            <h3 class="mb-3" style=" font-weight: 600;">No Products Found</h3>
                            <p class="text-muted mb-4" style="font-size: 1.1rem; max-width: 500px; margin: 0 auto;">
                                We couldn't find any products matching <strong>"{{ $searchQuery }}"</strong>
                                <br><span style="font-size: 0.95rem;">Try searching with different keywords or browse all products</span>
                            </p>
                            <div class="d-flex flex-column align-items-center">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-dark px-4 mb-2" style="min-width: 200px;">
                                    <i class="fas fa-th me-2"></i> View All Products
                                </a>
                                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark px-4" style="min-width: 200px;">
                                    <i class="fas fa-tags me-2"></i> Browse Categories
                                </a>
                            </div>
                        </div>
                    @else
                        <div data-aos="fade-up">
                            <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                                <i class="fas fa-box-open" style="font-size: 3rem; color: #01ffd5;"></i>
                            </div>
                            <h3 class="mb-3" style="color: #0b0d12; font-weight: 600;">No Products Available</h3>
                            <p class="text-muted">Check back soon for new arrivals</p>
                        </div>
                    @endif
                </div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection
