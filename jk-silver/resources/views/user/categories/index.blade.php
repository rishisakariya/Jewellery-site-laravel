@extends('layouts.app')

@push('styles')
    <style>
        /* .category-card {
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
        } */

        /* @media (max-width: 767.98px) {
            .category-card {
                margin-bottom: 1.5rem;
            }

            .category-description {
                min-height: auto;
                -webkit-line-clamp: 2;
            }
        } */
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
    <div class="container my-5">
        <!-- Categories Grid -->
        <div class="row">
            @forelse($categories as $category)
                <!-- Mobile View -->
                 <div class="col-6 d-md-none mb-4 px-1" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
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
                                <p class="card-title mb-2 text-truncate" style="font-size: 1rem;">{{ $category->name }}
                                </p>
                                <a href="{{ route('categories.show', $category->slug) }}"
                                    class="btn btn-outline-dark w-100 mb-1">Collections <i
                                        class="fas fa-arrow-right ms-3"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                <!-- Desktop View -->
                <div class="col-md-6 d-none d-md-block mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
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
             <div class="col-12 text-center" data-aos="fade-up">
                            <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                                <i class="fas fa-box-open" style="font-size: 3rem; color: #01ffd5;"></i>
                            </div>
                            <h3 class="mb-3" style=" font-weight: 600;">No categories Available</h3>
                            <p class="text-muted">Check back soon for new arrivals</p>
                        </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-4" data-aos="fade-up">
            @include('partials.pagination', ['paginator' => $categories])
        </div>
    </div>
@endsection
