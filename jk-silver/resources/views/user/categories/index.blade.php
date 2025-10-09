@extends('layouts.app')

@push('styles')
<style>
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
            font-size: 0.8rem !important;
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
            height: 200px;
            object-fit: cover;
        }
    }
</style>
@endpush

@section('content')
    <h1 class="h3 mb-3">Categories</h1>
    <div class="row">
        @forelse($categories as $category)
            <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
                <div class="card h-100 mb-2">
                    @if($category->image_path)
                        <img class="card-img-top" 
                             src="{{ asset('storage/' . $category->image_path) }}" 
                             alt="{{ $category->name }}"
                             style="height: 180px; object-fit: cover;">
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px;">
                            <i class="fa fa-image fa-2x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column p-2">
                        <h5 class="card-title mb-2 text-truncate" style="font-size: 1.1rem;">{{ $category->name }}</h5>
                        <p class="card-text text-muted mb-2" style="font-size: 0.9rem;">
                            {{ \Illuminate\Support\Str::limit($category->description, 60) }}
                        </p>
                        <a class="mt-auto btn btn-dark mb-1" 
                           href="{{ route('categories.show', $category->slug) }}">
                            View
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-secondary">No categories available.</div>
            </div>
        @endforelse
    </div>
@endsection


