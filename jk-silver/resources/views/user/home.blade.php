@extends('layouts.app')

@push('styles')
    <style>
        /* Hover effect for cards */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
        }

        /* Product Card Styling */
        .product-card {
            border: 1px solid #1f2430 !important;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.25) !important;
            border-radius: .75rem !important;
            background: #0b0d12 !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .product-card .card-img-top {
            border-top-left-radius: .75rem !important;
            border-top-right-radius: .75rem !important;
        }

        .product-card .card-body {
            background: #0b0d12 !important;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3) !important;
        }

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
                height: 180px;
                object-fit: cover;
            }
        }
    </style>
@endpush

@section('content')
    @php
        $slides =
            isset($banners) && $banners->count() > 0
                ? $banners
                    ->map(function ($b) {
                        return (object) [
                            'banner' => true,
                            'src' => $b->image_url,
                            'title' => $b->title,
                            'subtitle' => $b->subtitle,
                            'link' => $b->link_url,
                        ];
                    })
                    ->values()
                : $latestProducts
                    ->filter(function ($p) {
                        return !empty($p->image_url);
                    })
                    ->take(3)
                    ->values();
    @endphp

    <!-- Full Width Carousel Container -->
    <div class="container-fluid p-0">
        <style>
            /* Carousel Styles */
            #mainCarousel {
                width: 100%;
                overflow: hidden;
            }

            #mainCarousel .carousel-inner,
            #mainCarousel .carousel-item,
            #mainCarousel .carousel-item.active {
                height: 600px;
                /* Default height for mobile */
            }

            #mainCarousel .carousel-item img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                object-position: center;
            }

            /* Desktop styles */
            @media (min-width: 768px) {

                #mainCarousel .carousel-inner,
                #mainCarousel .carousel-item,
                #mainCarousel .carousel-item.active {
                    height: 600px;
                    /* Taller height for desktop */
                }
            }
        </style>
        <div id="mainCarousel" class="carousel slide hero-carousel mb-4" data-ride="carousel" data-interval="4000"
            data-wrap="true" data-touch="true" data-keyboard="true" data-aos="fade-down" data-aos-duration="1000">
            <ol class="carousel-indicators">
                <li data-target="#mainCarousel" data-slide-to="0" class="active"></li>
                <li data-target="#mainCarousel" data-slide-to="1"></li>
                <li data-target="#mainCarousel" data-slide-to="2"></li>
            </ol>
            <div class="carousel-inner">
                @for ($i = 0; $i < 3; $i++)
                    @php $slide = $slides[$i] ?? null; @endphp
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                        @if ($slide)
                            @if (isset($slide->banner) && $slide->banner)
                                <img src="{{ $slide->src }}" class="d-block w-100" alt="{{ $slide->title ?? 'Banner' }}">
                                <div class="carousel-caption text-left">
                                    @if ($slide->title)
                                        <h5 class="display-4">{{ $slide->title }}</h5>
                                    @endif
                                    @if ($slide->subtitle)
                                        <p class="lead">{{ $slide->subtitle }}</p>
                                    @endif
                                    @if ($slide->link)
                                        <a class="btn btn-dark btn-lg mb-2" href="{{ $slide->link }}">Learn more</a>
                                    @endif
                                </div>
                            @endif
                        @else
                            <div class="d-block w-100 h-100 hero-fallback"></div>
                            <div class="carousel-caption d-none d-md-block text-left">
                                <h5 class="display-4">Premium Silver Jewellery</h5>
                                <p class="lead">Necklaces, rings, bracelets — crafted in pure silver.</p>
                                <a href="{{ route('categories.index') }}" class="btn btn-dark btn-lg">Shop categories</a>
                            </div>
                        @endif
                    </div>
                @endfor
            </div>
            <a class="carousel-control-prev" href="#mainCarousel" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#mainCarousel" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        </div>

        <!-- Categories Section -->
        <div class="container my-5">
            <!-- Section Header -->
            <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
                <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
                <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance
                    and
                    craftsmanship</p>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3" data-aos="fade-up" data-aos-delay="100">

                <h2 class="h4 mb-0">Categories</h2>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark">
                    View All catgories <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Categories Grid -->
            <div class="row">
                @forelse ($categories as $category)
                    <!-- Mobile View -->
                    <div class="col-6 d-md-none mb-4 px-1" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card h-100 border-0 shadow-sm" style="height: 340px;">
                            @if ($category->image_path)
                                <img src="{{ $category->image_url }}" class="card-img-top"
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
                                        <img src="{{ $category->image_url }}" class="img-fluid"
                                            alt="{{ $category->name }}"
                                            style="width: 100%; height: 220px; object-fit: cover;">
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
                                            View Collections <i class="fas fa-arrow-right ms-2"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <!-- Empty State for Categories -->
                    <div class="col-12 text-center py-5" data-aos="fade-up">
                        <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                            <i class="fas fa-layer-group" style="font-size: 3rem; color: #01ffd5;"></i>
                        </div>
                        <h3 class="mb-3" style="font-weight: 600;">No Categories Available</h3>
                        <p class="text-muted">We're currently setting up our collections. Check back soon!</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Section Header -->
        <div class="text-center mb-5" data-aos="fade-up" data-aos-duration="800">
            <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
            <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance and
                craftsmanship</p>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;"></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3" data-aos="fade-up" data-aos-delay="100">

            <h2 class="h4 mb-0">Latest Products</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                View All Products <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        @if ($latestProducts->isNotEmpty())
            <!-- First row of products -->
            <div class="row px-2">
                @foreach ($latestProducts->take(6) as $product)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3"
                        style="padding-right: 6px !important; padding-left: 6px !important;"
                        data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                        <div class="card h-100 product-card d-flex flex-column">
                            <div class="position-relative">
                                @if ($product->image_url)
                                    <img class="card-img-top"
                                        src="{{ $product->image_url }}"
                                        alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                @else
                                    <div class="bg-light d-flex align-items-center justify-content-center"
                                        style="height: 200px;">
                                        <i class="fa fa-image fa-3x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column p-2">
                                <h5 class="card-title mb-2 text-truncate" style="font-size: 1.2rem;">{{ $product->name }}
                                </h5>
                                <p class="card-text text-muted mb-2" style="font-size: 1rem;">₹
                                    {{ number_format($product->price, 2) }}</p>
                                <a href="{{ route('products.show', $product->slug) }}"
                                    class="btn btn-outline-dark w-100 mb-1">
                                    <i class="fas fa-eye me-1"></i> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Second row of products (if available) -->
            @if ($latestProducts->count() > 6)
                <div class="row px-2">
                    @foreach ($latestProducts->skip(6)->take(6) as $product)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3"
                            style="padding-right: 6px !important; padding-left: 6px !important;"
                            data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="card h-100 product-card d-flex flex-column">
                                <div class="position-relative">
                                    @if ($product->image_url)
                                        <img class="card-img-top"
                                            src="{{ $product->image_url }}"
                                            alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                            style="height: 200px;">
                                            <i class="fa fa-image fa-3x text-muted"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column p-2">
                                    <h5 class="card-title mb-2 text-truncate" style="font-size: 1.2rem;">
                                        {{ $product->name }}
                                    </h5>
                                    <p class="card-text text-muted mb-2" style="font-size: 1rem;">₹
                                        {{ number_format($product->price, 2) }}</p>
                                    <a href="{{ route('products.show', $product->slug) }}"
                                        class="btn btn-outline-dark w-100 mb-1">
                                        <i class="fas fa-eye me-1"></i> View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- View All Button for Mobile -->
            <div class="d-block d-md-none text-center mt-3 mb-5">
                <a href="{{ route('products.index') }}" class="btn btn-dark w-100">
                    View All Products <i class="fas fa-arrow-right ms-3"></i>
                </a>
            </div>
        @else
            <!-- Empty State for Products -->
            <div class="container">
                <div class="row">
                    <div class="col-12 text-center py-5" data-aos="fade-up">
                        <div class="mb-4" style="width: 120px; height: 120px; margin: 0 auto; background: linear-gradient(135deg, rgba(1, 255, 213, 0.1) 0%, rgba(0, 201, 167, 0.1) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 3px solid rgba(1, 255, 213, 0.3);">
                            <i class="fas fa-box-open" style="font-size: 3rem; color: #01ffd5;"></i>
                        </div>
                        <h3 class="mb-3" style="font-weight: 600;">No Products Available</h3>
                        <p class="text-muted">Check back soon for new arrivals</p>
                    </div>
                </div>
            </div>
        @endif

        <div class="text-center" data-aos="fade-up" data-aos-duration="800">
            <h2 class="display-5 fw-bold mb-3">Customer Reviews</h2>
            <p class="lead text-muted">What our customers say about our products</p>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;"></div>
        </div>
        <!-- Stack Section -->
        <div class="stack-section py-5 mb-5" data-aos="fade-up" data-aos-delay="200">
            <div class="container">
                <!-- Marquee Container -->
                <div class="marquee-container">
                    <div class="marquee-track">
                        <!-- First Set of Reviews (7 unique) -->
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Excellent product! High quality and fast delivery."</p>
                                <small class="reviewer">- John Doe</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                </div>
                                <p class="review-text mb-1">"Great value for money. Very satisfied."</p>
                                <small class="reviewer">- Jane Smith</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Beautiful design and perfect fit. Highly recommend!"</p>
                                <small class="reviewer">- Mike Johnson</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Absolutely stunning! Exceeded my expectations."</p>
                                <small class="reviewer">- Sarah Wilson</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                </div>
                                <p class="review-text mb-1">"Good quality, but could be more affordable."</p>
                                <small class="reviewer">- David Brown</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Perfect for special occasions. Love the craftsmanship!"</p>
                                <small class="reviewer">- Emily Davis</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Fast shipping and excellent customer service."</p>
                                <small class="reviewer">- Robert Miller</small>
                            </div>
                        </div>

                        <!-- Duplicate for infinite loop effect -->
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Excellent product! High quality and fast delivery."</p>
                                <small class="reviewer">- John Doe</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                </div>
                                <p class="review-text mb-1">"Great value for money. Very satisfied."</p>
                                <small class="reviewer">- Jane Smith</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Beautiful design and perfect fit. Highly recommend!"</p>
                                <small class="reviewer">- Mike Johnson</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Absolutely stunning! Exceeded my expectations."</p>
                                <small class="reviewer">- Sarah Wilson</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="far fa-star text-muted"></i>
                                </div>
                                <p class="review-text mb-1">"Good quality, but could be more affordable."</p>
                                <small class="reviewer">- David Brown</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Perfect for special occasions. Love the craftsmanship!"</p>
                                <small class="reviewer">- Emily Davis</small>
                            </div>
                        </div>
                        <div class="marquee-item">
                            <div class="review-content">
                                <div class="star-rating mb-2">
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                    <i class="fas fa-star text-warning"></i>
                                </div>
                                <p class="review-text mb-1">"Fast shipping and excellent customer service."</p>
                                <small class="reviewer">- Robert Miller</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .stack-section {
                overflow: hidden;
                position: relative;
                padding: 4rem 0;
            }

            .marquee-container {
                width: 100%;
                overflow: hidden;
                position: relative;
            }

            .marquee-track {
                display: flex;
                width: max-content;
                animation: scroll 80s linear infinite;
                padding: 1.5rem 0;
            }

            .marquee-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-width: 300px;
                padding: 0 1.5rem;
                transition: all 0.3s ease;
            }

            .marquee-item img {
                width: 50px;
                height: 50px;
                object-fit: contain;
                margin-bottom: 0.75rem;
                transition: transform 0.3s ease;
            }

            .marquee-item span {
                font-size: 0.9rem;
                font-weight: 500;
                color: #4a5568;
                text-align: center;
                transition: color 0.3s ease;
            }

            .review-content {
                text-align: center;
            }

            .star-rating {
                font-size: 1rem;
                margin-bottom: 0.5rem;
            }

            .review-text {
                font-size: 0.9rem;
                color: #fff;
                margin-bottom: 0.25rem;
                line-height: 1.3;
            }

            .reviewer {
                font-size: 0.8rem;
                color: #ccc;
                font-weight: 500;
            }

            .marquee-item:hover {
                transform: translateY(-5px);
            }

            .marquee-item:hover img {
                transform: scale(1.1);
            }

            .marquee-item:hover span {
                color: #3182ce;
            }

            @keyframes scroll {
                0% {
                    transform: translateX(0);
                }

                100% {
                    transform: translateX(calc(-300px * 7));
                    /* Width of one set of review items (7 unique) */
                }
            }

            /* Pause on hover */
            .marquee-container:hover .marquee-track {
                animation-play-state: paused;
            }

            @media (max-width: 768px) {
                .marquee-item {
                    min-width: 250px;
                }

                .marquee-item img {
                    width: 40px;
                    height: 40px;
                }

                @keyframes scroll {
                    0% {
                        transform: translateX(0);
                    }

                    100% {
                        transform: translateX(calc(-250px * 7));
                        /* Adjusted for mobile (7 unique) */
                    }
                }
            }
        </style>

    @endsection
