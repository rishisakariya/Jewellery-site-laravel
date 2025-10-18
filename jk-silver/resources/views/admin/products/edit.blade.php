@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Edit Product</h1>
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
    
    <form method="post" action="{{ route('admin.products.update', $product) }}" id="edit-product-form" class="card p-3" enctype="multipart/form-data" onsubmit="return confirmSubmit(this, 'Save Changes', 'Are you sure you want to update this product?');">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label class="form-label">Category <span class="text-danger">*</span></label>
            <select name="category_id" class="form-control" required>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id)==$c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Slug (optional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug', $product->slug) }}">
            <small class="text-muted">Leave empty to auto-generate from name</small>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
                <input type="number" name="price" class="form-control" step="0.01" min="0" 
                       value="{{ old('price', number_format($product->price, 2, '.', '')) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Stock <span class="text-danger">*</span></label>
                <input type="number" name="stock" class="form-control" min="0" 
                       value="{{ old('stock', $product->stock) }}" required>
            </div>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Cover Image</label>
            
            @php
                $coverImage = $product->images()->where('is_cover', true)->first();
            @endphp
            
            @if($coverImage)
                <div class="mb-2">
                    <img src="{{ str_starts_with($coverImage->image_url, 'http') ? $coverImage->image_url : asset('storage/' . $coverImage->image_url) }}" 
                         alt="{{ $product->name }}" 
                         class="img-thumbnail" 
                         style="max-width: 200px; max-height: 200px; object-fit: contain;">
                    <div class="form-text">Current cover image</div>
                </div>
            @endif
            
            <input type="file" name="cover_image" class="form-control" accept="image/*">
            <small class="text-muted">Leave empty to keep current cover image. Allowed formats: JPG, PNG, GIF (Max: 2MB)</small>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Gallery Images (Max 5 total)</label>
            
            @php
                $galleryImages = $product->galleryImages;
                $remainingSlots = 5 - $galleryImages->count();
            @endphp
            
            @if($galleryImages->count() > 0)
                <div class="row mb-2">
                    @foreach($galleryImages as $galleryImage)
                        <div class="col-md-3 mb-2">
                            <div class="position-relative">
                                <img src="{{ str_starts_with($galleryImage->image_url, 'http') ? $galleryImage->image_url : asset('storage/' . $galleryImage->image_url) }}" 
                                     alt="Gallery Image" 
                                     class="img-thumbnail w-100" 
                                     style="height: 150px; object-fit: contain;">
                                <div class="form-check mt-1">
                                    <input type="checkbox" name="delete_images[]" value="{{ $galleryImage->id }}" 
                                           class="form-check-input" id="delete_{{ $galleryImage->id }}">
                                    <label class="form-check-label small" for="delete_{{ $galleryImage->id }}">
                                        Delete this image
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            @if($remainingSlots > 0)
                <input type="file" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                <small class="text-muted">You can add up to {{ $remainingSlots }} more image(s). Allowed formats: JPG, PNG, GIF (Max: 2MB each)</small>
            @else
                <div class="alert alert-info">You have reached the maximum of 5 gallery images. Delete some images to add new ones.</div>
            @endif
        </div>
        
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="is_active" 
                   value="1" @checked(old('is_active', $product->is_active))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
        
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-dark">
                <i class="fas fa-save mr-1"></i> Save Changes
            </button>
            <button type="button" class="btn btn-outline-danger" 
                    onclick="confirmDelete('delete-form', 'Delete Product', 'Are you sure you want to delete this product? This action cannot be undone.')">
                <i class="fas fa-trash mr-1"></i> Delete Product
            </button>
        </div>
    </form>
    
    <form id="delete-form" action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>
@endsection
