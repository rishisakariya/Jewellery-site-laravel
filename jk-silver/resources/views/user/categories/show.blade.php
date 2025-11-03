@extends('layouts.app')

@section('content')
    <nav aria-label="breadcrumb" data-aos="fade-down" data-aos-duration="600">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">All Categories</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
        </ol>
    </nav>
    <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
        <h2 class="display-5 fw-bold mb-3">{{ $category->name }}</h2>
        @if ($category->description)
            <p class="lead text-muted">{{ $category->description }}</p>
        @endif
        <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
        </div>
    </div>
    <div class="row mt-3 px-2">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-2 mb-4" style="padding-right: 6px !important; padding-left: 6px !important;" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                    <div class="card h-100">
                        @if ($product->image_url)
                            <img class="card-img-top"
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fa fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column p-2">
                            <h5 class="card-title mb-2 text-truncate" style="font-size: 1.2rem;">
                                {{ $product->name }}
                            </h5>
                            <p class="card-text text-muted mb-2" style="font-size: 1rem;">
                                ₹{{ number_format($product->price, 2) }}
                            </p>
                            <a href="{{ route('products.show', $product->slug) }}"
                                class="btn btn-outline-dark w-100 mt-auto">
                                <i class="fas fa-eye me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5" data-aos="fade-up">
                    <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                        <i class="fas fa-box-open" style="font-size: 3rem; color: #01ffd5;"></i>
                    </div>
                    <h3 class="mb-3" style="font-weight: 600;">No Products in This Category Yet</h3>
                    <p class="text-muted">Check back soon for new arrivals</p>
                </div>
            @endforelse
        </div>
    <div class="mt-4" data-aos="fade-up">
        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection
