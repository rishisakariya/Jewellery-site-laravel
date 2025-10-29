@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Trashed Categories</h1>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-dark"><i class="fa fa-arrow-left mr-1"></i>Back to Categories</a>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($categories as $category)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        @if($category->image_path)
                            <div class="mr-2" style="width:60px; height:60px; flex:0 0 60px;">
                                <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" style="width:60px; height:60px; object-fit: cover; border-radius: 6px; opacity: 0.6;">
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="font-weight-bold text-muted">{{ $category->name }}</div>
                                <div class="text-muted small">/{{ $category->slug }}</div>
                            </div>
                            <div class="small text-muted">Deleted: {{ $category->deleted_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <form method="post" action="{{ route('admin.categories.restore', $category->id) }}" id="restore-category-mobile-{{ $category->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success w-100"
                                    onclick="confirmRestore('restore-category-mobile-{{ $category->id }}', 'Restore Category', 'Are you sure you want to restore {{ addslashes($category->name) }}? This will make it active again.')">
                                <i class="fa fa-undo mr-1"></i>Restore Category
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No trashed categories.</div>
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
                    <th>Deleted At</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td class="text-muted">{{ $category->name }}</td>
                    <td>
                        @if($category->image_path)
                            <img src="{{ asset('storage/' . $category->image_path) }}" alt="{{ $category->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; opacity: 0.6;">
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td class="text-muted">{{ $category->slug }}</td>
                    <td class="text-muted small">{{ $category->deleted_at->diffForHumans() }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.categories.restore', $category->id) }}" id="restore-category-{{ $category->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success" 
                                    title="Restore"
                                    onclick="confirmRestore('restore-category-{{ $category->id }}', 'Restore Category', 'Are you sure you want to restore {{ addslashes($category->name) }}? This will make it active again.')">
                                <i class="fa fa-undo"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No trashed categories.</td></tr>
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
