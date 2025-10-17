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
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
        <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
        <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance
            and craftsmanship</p>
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
                        <p class="card-text text-muted mb-2" style="font-size: 1rem;">₹
                            {{ number_format($product->price, 2) }}</p>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-dark w-100">
                            <i class="fas fa-eye me-1 mb-1"></i> View Details
                        </a>
                    </div>
                </div>
            </div>
        @empty
        @endforelse
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection
