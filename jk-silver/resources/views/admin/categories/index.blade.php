@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Categories</h1>
        <div class="d-flex"  style="gap: 8px;">
            <a href="{{ route('admin.categories.trashed') }}" class="btn btn-outline-secondary"><i class="fa fa-trash mr-1"></i>Trashed</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-secondary"><i class="fa fa-plus mr-1"></i>New Category</a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.categories.index') }}">
                <div class="row g-3">
                    <!-- Name Search Field -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="name" class="form-label mb-1">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ request('name') }}" 
                               placeholder="Search by name">
                    </div>
                    
                    <!-- Slug Search Field -->
                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="slug" class="form-label mb-1">Slug</label>
                        <input type="text" class="form-control" id="slug" name="slug" value="{{ request('slug') }}" 
                               placeholder="Search by slug">
                    </div>
                    
                    <!-- Action Buttons - Consistent width across devices -->
                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-end">
                        <div class="d-flex w-100 mt-2" style="gap: 8px;">
                            <button type="submit" class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                                    style="min-width: 0;">
                                <i class="fas fa-filter me-2 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Filter</span>
                            </button>
                            <a href="{{ route('admin.categories.index') }}" 
                               class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                               style="min-width: 0;" 
                               title="Clear filters">
                                <i class="fas fa-times me-1 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Clear</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($categories as $category)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        @if($category->image_path)
                            <div class="mr-2" style="width:60px; height:60px; flex:0 0 60px;">
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" style="width:60px; height:60px; object-fit: cover; border-radius: 6px;">
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="font-weight-bold">{{ $category->name }}</div>
                                <div class="text-muted small">/{{ $category->slug }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 pb-2 d-flex align-items-center" style="gap:.25rem;">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.categories.edit', $category) }}"><i class="fa fa-pen mr-1"></i>Edit</a>
                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}" id="delete-category-mobile-{{ $category->id }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete('delete-category-mobile-{{ $category->id }}', 'Delete Category', 'Are you sure you want to delete {{ addslashes($category->name) }}? This will also delete all products in this category. This action cannot be undone.')">
                                <i class="fa fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No categories yet.</div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="d-none d-md-block">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th>Slug</th>
                    <th style="width:160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        @if($category->image_path)
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $category->slug }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.categories.edit', $category) }}" title="Edit">
                            <i class="fa fa-pen"></i>
                        </a>
                        <form method="post" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" id="delete-category-{{ $category->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-dark" 
                                    title="Delete"
                                    onclick="confirmDelete('delete-category-{{ $category->id }}', 'Delete Category', 'Are you sure you want to delete {{ addslashes($category->name) }}? This will also delete all products in this category. This action cannot be undone.')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No categories yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $categories])
    </div>
@endsection


