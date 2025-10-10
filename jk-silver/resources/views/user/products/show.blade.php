@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-6 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">All Categories</a></li>
                    <li class="breadcrumb-item"><a
                            href="{{ route('categories.show', $product->category->slug) }}">{{ $product->category->name }}</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>
            @if ($product->image_url)
                <img class="img-fluid rounded shadow-sm"
                    src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}"
                    alt="{{ $product->name }}" style="max-height: 500px; width: 100%; object-fit: contain;">
            @else
                <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                    style="height: 300px;">
                    <div class="text-center">
                        <i class="fa fa-image fa-4x text-muted mb-2"></i>
                        <p class="text-muted mb-0">No image available</p>
                    </div>
                </div>
            @endif
        </div>
        <div class="col-md-6">
            <h1 class="h3 mb-3">{{ $product->name }}</h1>
            <div class="h4 text-primary mb-4">₹ {{ number_format($product->price, 2) }}</div>
            @if ($product->description)
                <div class="mb-4">
                    <h5 class="h6 text-uppercase text-muted mb-2">Description</h5>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif
            <div class="mb-4">
                <h5 class="h6 text-uppercase text-muted mb-2">Availability</h5>
                @if ($product->stock > 0)
                    <span class="badge bg-success">In Stock ({{ $product->stock }} available)</span>
                @else
                    <span class="badge bg-secondary">Out of Stock</span>
                @endif
            </div>
            <form method="post" action="#" class="mt-4">
                @csrf
                <button type="button" class="btn btn-dark btn-lg px-4" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                    <i class="fa fa-shopping-cart me-2"></i>
                    {{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}
                </button>
            </form>
        </div>
    </div>
@endsection
