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

        /* Custom divider */
        .divider {
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            height: 2px;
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
                            'src' => asset('storage/' . $b->image_path),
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
                height: 400px;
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
            data-wrap="true" data-touch="true" data-keyboard="true">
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
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
                <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance
                    and
                    craftsmanship</p>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;">
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">

                <h2 class="h4 mb-0">Categories</h2>
                <a href="{{ route('categories.index') }}" class="btn btn-outline-dark">
                    View All catgories <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Categories Grid -->
            <div class="row">
                @foreach ($categories as $category)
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
                                <p class="card-title mb-2 text-truncate" style="font-size: 1rem;">{{ $category->name }}
                                </p>
                                <a href="{{ route('categories.show', $category->slug) }}"
                                    class="btn btn-outline-dark w-100 mb-1">Collections <i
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
                @endforeach
            </div>

            {{-- Categories section without empty state message --}}
        </div>

        <!-- Section Header -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
            <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance and
                craftsmanship</p>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;"></div>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">

            <h2 class="h4 mb-0">Latest Products</h2>
            <a href="{{ route('products.index') }}" class="btn btn-outline-dark">
                View All Products <i class="fas fa-arrow-right ms-1"></i>
            </a>
        </div>

        @if ($latestProducts->isNotEmpty())
            <!-- First row of products -->
            <div class="row mb-3">
                @foreach ($latestProducts->take(6) as $product)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                        <div class="card h-100 product-card d-flex flex-column">
                            <div class="position-relative">
                                @if ($product->image_url)
                                    <img class="card-img-top"
                                        src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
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
                <div class="row">
                    @foreach ($latestProducts->skip(6)->take(6) as $product)
                        <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                            <div class="card h-100 product-card d-flex flex-column">
                                <div class="position-relative">
                                    @if ($product->image_url)
                                        <img class="card-img-top"
                                            src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
                                            alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center"
                                            style="height: 200px;">
                                            <i class="fa fa-image fa-3x text-muted"></i>
                                        </div>
                                    @endif
                                    {{-- @if ($product->category)
                                        <span class="badge bg-dark position-absolute" style="top: 10px; right: 10px;">
                                            {{ $product->category->name }}
                                        </span>
                                    @endif --}}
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
            <div class="d-block d-md-none text-center mt-3">
                <a href="{{ route('products.index') }}" class="btn btn-dark w-100">
                    View All Products <i class="fas fa-arrow-right ms-3"></i>
                </a>
            </div>
        @endif

        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Our Exquisite Collections</h2>
            <p class="lead text-muted">Discover our handcrafted jewelry pieces, each telling a unique story of elegance and
                craftsmanship</p>
            <div class="divider mx-auto" style="width: 80px; height: 3px; background: #01ffd5; margin: 20px auto;"></div>
        </div>
        <!-- Stack Section -->
        <div class="stack-section py-5 bg-dark mb-5">
            <div class="container">
                <div class="text-center mb-5">
                    <h2 class="display-5 fw-bold mb-3">Tech Stack</h2>
                    <p class="text-muted">Technologies we work with</p>
                </div>

                <!-- Marquee Container -->
                <div class="marquee-container">
                    <div class="marquee-track">
                        <!-- First Set -->
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/html5.svg') }}" alt="HTML5" title="HTML5">
                            <span>HTML5</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/css3.svg') }}" alt="CSS3" title="CSS3">
                            <span>CSS3</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/javascript.svg') }}" alt="JavaScript" title="JavaScript">
                            <span>JavaScript</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/php.svg') }}" alt="PHP" title="PHP">
                            <span>PHP</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('storage/stack/laravel.svg') }}" alt="Laravel" title="Laravel">
                            <span>Laravel</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/vuejs.svg') }}" alt="Vue.js" title="Vue.js">
                            <span>Vue.js</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/react.svg') }}" alt="React" title="React">
                            <span>React</span>
                        </div>

                        <!-- Duplicate for infinite loop effect -->
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/html5.svg') }}" alt="HTML5" title="HTML5">
                            <span>HTML5</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/css3.svg') }}" alt="CSS3" title="CSS3">
                            <span>CSS3</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/javascript.svg') }}" alt="JavaScript" title="JavaScript">
                            <span>JavaScript</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/php.svg') }}" alt="PHP" title="PHP">
                            <span>PHP</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('storage/stack/laravel.svg') }}" alt="Laravel" title="Laravel">
                            <span>Laravel</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/vuejs.svg') }}" alt="Vue.js" title="Vue.js">
                            <span>Vue.js</span>
                        </div>
                        <div class="marquee-item">
                            <img src="{{ asset('images/stack/react.svg') }}" alt="React" title="React">
                            <span>React</span>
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
                animation: scroll 40s linear infinite;
                padding: 1.5rem 0;
            }

            .marquee-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                min-width: 120px;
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
                    transform: translateX(calc(-120px * 7));
                    /* Width of one set of items */
                }
            }

            /* Pause on hover */
            .marquee-container:hover .marquee-track {
                animation-play-state: paused;
            }

            @media (max-width: 768px) {
                .marquee-item {
                    min-width: 100px;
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
                        transform: translateX(calc(-100px * 7));
                        /* Adjusted for mobile */
                    }
                }
            }
        </style>

    @endsection
