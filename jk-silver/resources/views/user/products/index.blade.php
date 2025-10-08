@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">All Products</h1>
    <div class="row">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3 mb-3">
                <div class="card h-100">
                    @if($product->image_url)
                        <img class="card-img-top" 
                             src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}" 
                             alt="{{ $product->name }}"
                             style="height: 200px; object-fit: cover;">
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
    <div class="mt-3">{{ $products->links() }}</div>
@endsection
