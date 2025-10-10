@extends('layouts.app')

@push('styles')
    <style>
        .category-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        .category-description {
            min-height: 60px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Pagination Styles */
        .pagination {
            margin: 2.5rem 0;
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

        @media (max-width: 767.98px) {
            .category-card {
                margin-bottom: 1.5rem;
            }

            .category-description {
                min-height: auto;
                -webkit-line-clamp: 2;
            }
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
    <div class="container my-5">

        <!-- Categories Grid -->
        <div class="row">
            @forelse($categories as $category)
                <!-- Mobile View -->
                <div class="col-6 d-md-none mb-4">
                    <div class="card h-100 border-0 shadow-sm" style="height: 340px;">
                        @if ($category->image_path)
                            <img src="{{ asset('storage/' . $category->image_path) }}" class="card-img-top"
                                alt="{{ $category->name }}" style="height: 200px; width: 100%; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center"
                                style="height: 200px; width: 100%;">
                                <i class="fa fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column p-2">
                            <p class="card-title mb-2 text-truncate" style="font-size: 1.3rem;">{{ $category->name }}
                            </p>
                            <a href="{{ route('categories.show', $category->slug) }}"
                                class="btn btn-outline-dark w-100 mb-1">View Collections <i
                                    class="fas fa-arrow-right ms-3"></i>
                                {{-- For Dark Button class="btn btn-dark w-100" --}}
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Desktop View -->
                <div class="col-md-6 d-none d-md-block mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="row g-0">
                            <div class="col-md-5">
                                @if ($category->image_path)
                                    <img src="{{ asset('storage/' . $category->image_path) }}" class="img-fluid"
                                        alt="{{ $category->name }}" style="width: 100%; height: 220px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="width: 100%; height: 220px;">
                                        <i class="fa fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-7">
                                <div class="card-body">
                                    <h5 class="card-title fw-bold mb-2">{{ $category->name }}</h5>
                                    <p class="card-text text-muted small mb-3" style="min-height: 60px;">
                                        {{ $category->description ?: 'Explore our ' . $category->name . ' collection' }}
                                    </p>
                                    <a href="{{ route('categories.show', $category->slug) }}"
                                        class="btn btn-outline-dark w-100">
                                        View Collection <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary text-center">No categories available at the moment. Please check back
                        later.</div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if (isset($categories) && $categories->hasPages())
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($categories->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">&laquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $categories->previousPageUrl() }}" rel="prev">&laquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                        @if ($page == $categories->currentPage())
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
                    @if ($categories->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $categories->nextPageUrl() }}" rel="next">&raquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link">&raquo;</span>
                        </li>
                    @endif
                </ul>
            </nav>
        @endif
    </div>
@endsection
