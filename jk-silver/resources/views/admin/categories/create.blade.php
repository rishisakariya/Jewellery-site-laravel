@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">New Category</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.categories.index') }}">Back</a>
    </div>
    <form method="post" action="{{ route('admin.categories.store') }}" class="card p-3" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label>Slug (optional)</label>
            <input type="text" name="slug" class="form-control" value="{{ old('slug') }}">
            <small class="text-muted">Leave empty to auto-generate</small>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
            <label>Category Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            <small class="text-muted">Optional. Recommended size ~ 800x600px</small>
        </div>
        <button class="btn btn-dark" type="submit">Create</button>
    </form>
@endsection


