@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Categories</h1>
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
@endsection


