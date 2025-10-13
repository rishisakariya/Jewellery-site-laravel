@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Edit Banner</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.banners.index') }}">Back</a>
    </div>

    <form method="post" action="{{ route('admin.banners.update', $banner) }}" class="card p-3" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title) }}">
        </div>

        <div class="form-group">
            <label>Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle', $banner->subtitle) }}">
        </div>

        <div class="form-group">
            <label>Current Image</label>
            <div class="mb-2">
                <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}"
                    style="max-width: 100%; max-height: 200px; object-fit: cover; border-radius:6px;">
            </div>
            <label>Replace Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <div class="form-group">
            <label>Link URL (optional)</label>
            <input type="url" name="link_url" class="form-control" value="{{ old('link_url', $banner->link_url) }}"
                placeholder="https://...">
        </div>

        <div class="form-group">
            <label>Position</label>
            <input type="number" name="position" class="form-control" value="{{ old('position', $banner->position) }}"
                min="0">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1"
                @checked(old('is_active', $banner->is_active))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button type="submit" class="btn btn-dark">Save</button>
    </form>
@endsection
