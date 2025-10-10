@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Edit Category</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.categories.index') }}">Back</a>
    </div>    <form method="post" action="{{ route('admin.categories.update', $category) }}" id="edit-category-form" class="card p-3" enctype="multipart/form-data" onsubmit="return confirmSubmit(this, 'Save Changes', 'Are you sure you want to update this category?');">

        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>
        <div class="form-group">
            <label>Slug (optional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $category->slug) }}">
            <small class="text-muted">Leave empty to auto-generate</small>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Current Image</label>
            @if($category->image_path)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" style="max-width: 100%; max-height: 200px; object-fit: cover; border-radius:6px;">
                </div>
            @else
                <div class="text-muted mb-2">No image uploaded</div>
            @endif
            <label>Replace Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-dark">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
            <button type="button" class="btn btn-outline-danger" 
                    onclick="confirmDelete('delete-category-form', 'Delete Category', 'Are you sure you want to delete this category? This will also delete all products in this category. This action cannot be undone.')">
                <i class="fas fa-trash mr-1"></i> Delete Category
            </button>
        </div>
    </form>
    
    <form id="delete-category-form" action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endsection


