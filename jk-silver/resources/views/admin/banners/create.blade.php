@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">New Banner</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.banners.index') }}">Back</a>
    </div>

    <form method="post" action="{{ route('admin.banners.store') }}" class="card p-3" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
        </div>

        <div class="form-group">
            <label>Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ old('subtitle') }}">
        </div>

        <div class="form-group">
            <label>Banner Image <span class="text-danger">*</span></label>
            <input type="file" name="image" class="form-control" accept="image/*" required>
            <small class="text-muted">Recommended size ~ 1600x600px</small>
        </div>

        <div class="form-group">
            <label>Link URL (optional)</label>
            <input type="url" name="link_url" class="form-control" value="{{ old('link_url') }}" placeholder="https://...">
        </div>

        <div class="form-group">
            <label>Position</label>
            <input type="number" name="position" class="form-control" value="{{ old('position', 0) }}" min="0">
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" @checked(old('is_active', true))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button type="submit" class="btn btn-dark">Create</button>
    </form>
@endsection


