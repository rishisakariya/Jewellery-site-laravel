@extends('layouts.app')

@section('content')
    @php
        $slides = isset($banners) && $banners->count() > 0
            ? $banners->map(function($b){ return (object)['banner'=>true,'src'=>asset('storage/'.$b->image_path),'title'=>$b->title,'subtitle'=>$b->subtitle,'link'=>$b->link_url]; })->values()
            : $latestProducts->filter(function($p){ return !empty($p->image_url); })->take(3)->values();
    @endphp
    <div id="mainCarousel" class="carousel slide hero-carousel mb-4" data-ride="carousel" data-interval="4000" data-wrap="true" data-touch="true" data-keyboard="true">
        <ol class="carousel-indicators">
            <li data-target="#mainCarousel" data-slide-to="0" class="active"></li>
            <li data-target="#mainCarousel" data-slide-to="1"></li>
            <li data-target="#mainCarousel" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            @for($i=0; $i<3; $i++)
                @php $slide = $slides[$i] ?? null; @endphp
                <div class="carousel-item {{ $i===0 ? 'active' : '' }}">
                    @if($slide)
                        @if(isset($slide->banner) && $slide->banner)
                            <img src="{{ $slide->src }}" class="d-block w-100" alt="{{ $slide->title ?? 'Banner' }}">
                            <div class="carousel-caption text-left">
                                @if($slide->title)
                                    <h5 class="display-4">{{ $slide->title }}</h5>
                                @endif
                                @if($slide->subtitle)
                                    <p class="lead">{{ $slide->subtitle }}</p>
                                @endif
                                @if($slide->link)
                                    <a class="btn btn-dark btn-lg" href="{{ $slide->link }}">Learn more</a>
                                @endif
                            </div>
                        @else
                            <img src="{{ str_starts_with($slide->image_url, 'http') ? $slide->image_url : asset('storage/' . $slide->image_url) }}" class="d-block w-100" alt="{{ $slide->name }}">
                            <div class="carousel-caption text-left">
                                <h5 class="display-4">{{ $slide->name }}</h5>
                                <p class="lead">₹ {{ number_format($slide->price, 2) }}</p>
                                <a class="btn btn-dark btn-lg" href="{{ route('products.show', $slide->slug) }}">View details</a>
                            </div>
                        @endif
                        <div class="carousel-caption text-left">
                        </div>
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

    <h2 class="h4 mb-3">Categories</h2>
    <div class="row">
        @forelse($categories as $category)
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <div class="card h-100">
                    @if($category->image_path)
                        <img class="card-img-top" src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($category->description, 100) }}</p>
                        <a class="mt-auto btn btn-dark" href="{{ route('categories.show', $category->slug) }}">View</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-secondary">No categories yet.</div></div>
        @endforelse
    </div>

    <h2 class="h4 mt-4 mb-3">Latest Products</h2>
    <div class="row">
        @forelse($latestProducts as $product)
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <div class="card h-100">
                    @if($product->image_url)
                        <img class="card-img-top" src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fa fa-image fa-3x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted mb-2">₹ {{ number_format($product->price, 2) }}</p>
                        <a class="mt-auto btn btn-outline-dark" href="{{ route('products.show', $product->slug) }}">View details</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-secondary">No products yet.</div></div>
        @endforelse
    </div>
@endsection


