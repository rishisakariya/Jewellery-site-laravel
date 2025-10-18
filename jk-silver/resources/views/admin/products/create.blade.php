@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">New Product</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.products.index') }}">Back</a>
    </div>
    
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="post" action="{{ route('admin.products.store') }}" class="card p-3" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Category <span class="text-danger">*</span></label>
            <select name="category_id" class="form-control" required>
                <option value="">Select Category</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id')==$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Slug (optional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
            <small class="text-muted">Leave empty to auto-generate from name</small>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price', '0.00') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stock <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control" min="0" value="{{ old('stock', 0) }}" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Cover Image <span class="text-danger">*</span></label>
            <input type="file" name="cover_image" class="form-control" accept="image/*" required>
            <small class="text-muted">Main product image. Allowed formats: JPG, PNG, GIF (Max: 2MB)</small>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Gallery Images (Max 5)</label>
            <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
            <small class="text-muted">Additional product images. You can upload up to 5 images. Allowed formats: JPG, PNG, GIF (Max: 2MB each)</small>
        </div>
        
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" @checked(old('is_active', true))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
        
        <button type="submit" class="btn btn-dark">Create Product</button>
    </form>
@endsection
