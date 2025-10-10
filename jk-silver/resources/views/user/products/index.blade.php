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

        /* Pagination Styles */
        .pagination {
            margin: 1.5rem 0;
        }

        .page-link {
            color: #4a5568;
            border: 1px solid #e2e8f0;
            padding: 0.4rem 0.8rem;
            margin: 0 2px;
            min-width: 36px;
            text-align: center;
            transition: all 0.2s;
        }

        .page-link:hover {
            background-color: #f8f9fa;
            border-color: #dee2e6;
            color: #2d3748;
        }

        .page-item.active .page-link {
            background-color: #0b0d12;
            border-color: #0b0d12;
            color: white;
        }

        .page-item.disabled .page-link {
            color: #a0aec0;
            pointer-events: none;
            background-color: #f7fafc;
            border-color: #e2e8f0;
        }

        @media (max-width: 576px) {
            .page-link {
                padding: 0.3rem 0.6rem;
                min-width: 32px;
                font-size: 0.9rem;
            }

            /* Show only first, last, current, and adjacent pages on mobile */
            .page-item:not(:first-child):not(:last-child):not(.active):not(.active + li):not(.active + li + li):not(li + .active) {
                display: none;
            }
        }
    </style>
@endpush

@section('content')
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
        <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance
            and craftsmanship</p>
        <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
        </div>
    </div>
    <div class="row">
        @forelse($products as $product)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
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
            <div class="col-12">
                <div class="alert alert-secondary">No products yet.</div>
            </div>
        @endforelse
    </div>
    @if ($products->hasPages())
        <nav class="mt-4">
            <ul class="pagination justify-content-center">
                {{-- Previous Page Link --}}
                @if ($products->onFirstPage())
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&laquo;</span>
                    </li>
                @else
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;</a>
                    </li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if ($page == $products->currentPage())
                        <li class="page-item active" aria-current="page">
                            <span class="page-link">{{ $page }}</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        </li>
                    @endif
                @endforeach

                {{-- Next Page Link --}}
                @if ($products->hasMorePages())
                    <li class="page-item">
                        <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">&raquo;</a>
                    </li>
                @else
                    <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link">&raquo;</span>
                    </li>
                @endif
            </ul>
        </nav>
    @endif
@endsection
