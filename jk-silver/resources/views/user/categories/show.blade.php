@extends('layouts.app')

@push('styles')
    <style>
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
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">All Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
        </ol>
    </nav>
    <div class="text-center mb-5">
        <h2 class="display-5 fw-bold mb-3">{{ $category->name }}</h2>
        @if ($category->description)
            <p class="lead text-muted">{{ $category->description }}</p>
        @endif
        <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
        </div>
    </div>
    {{-- <div class="container" style="max-width: 100%; margin: 0 auto;"> --}}
        <div class="row mt-3 px-2">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-2 mb-4" style="padding-right: 6px !important; padding-left: 6px !important;">
                    <div class="card h-100">
                        @if ($product->image_url)
                            <img class="card-img-top"
                                src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
                                alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fa fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column p-2">
                            <h5 class="card-title mb-2 text-truncate" style="font-size: 1rem;">
                                {{ $product->name }}
                            </h5>
                            <p class="card-text text-muted mb-2" style="font-size: 0.9rem;">
                                ₹{{ number_format($product->price, 2) }}
                            </p>
                            <a href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-sm btn-outline-dark w-100 mt-auto">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="p-3 text-light fs-5">No products in this category yet.</div>
                </div>
            @endforelse
        </div>
    {{-- </div> --}}
    {{-- <div class="container" style="max-width: 80%; margin: 0 auto;"> --}}
        @if ($products->hasPages())
            <nav aria-label="Page navigation" class="mt-4">
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($products->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $products->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                    @endif

                    {{-- Page Numbers --}}
                    @php
                        $currentPage = $products->currentPage();
                        $lastPage = $products->lastPage();
                        $startPage = max(1, $currentPage - 2);
                        $endPage = min($lastPage, $currentPage + 2);
                    @endphp

                    @if ($startPage > 1)
                        <li class="page-item">
                            <a class="page-link" href="{{ $products->url(1) }}">1</a>
                        </li>
                        @if ($startPage > 2)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        @endif
                    @endif

                    @for ($i = $startPage; $i <= $endPage; $i++)
                        @if ($i == $currentPage)
                            <li class="page-item active">
                                <span class="page-link">{{ $i }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $products->url($i) }}">{{ $i }}</a>
                            </li>
                        @endif
                    @endfor

                    @if ($endPage < $lastPage)
                        @if ($endPage < $lastPage - 1)
                            <li class="page-item disabled">
                                <span class="page-link">...</span>
                            </li>
                        @endif
                        <li class="page-item">
                            <a class="page-link" href="{{ $products->url($lastPage) }}">{{ $lastPage }}</a>
                        </li>
                    @endif

                    {{-- Next Page Link --}}
                    @if ($products->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">&raquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled">
                            <span class="page-link">&raquo;</span>
                        </li>
                    @endif
                </ul>
            </nav>
        @endif
    {{-- </div> --}}
@endsection
