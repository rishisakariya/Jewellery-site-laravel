@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Banners</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.banners.trashed') }}" class="btn btn-outline-secondary"><i class="fa fa-trash mr-1"></i>Trashed</a>
            <a href="{{ route('admin.banners.create') }}" class="btn btn-dark"><i class="fa fa-plus mr-1"></i>New Banner</a>
        </div>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($banners as $banner)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        <div class="mr-2" style="width:96px; height:60px; flex:0 0 96px;">
                            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="width:96px; height:60px; object-fit: cover; border-radius:4px;">
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold">{{ $banner->title ?? 'Untitled' }}</div>
                            @if($banner->subtitle)
                                <div class="text-muted small">{{ $banner->subtitle }}</div>
                            @endif
                            @if($banner->link_url)
                                <div class="small text-truncate"><a href="{{ $banner->link_url }}" target="_blank">{{ $banner->link_url }}</a></div>
                            @endif
                            <div class="small mt-1">Position: {{ $banner->position }}</div>
                        </div>
                    </div>
                    <div class="px-2 pb-2 d-flex align-items-center" style="gap:.25rem;">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.banners.edit', $banner) }}"><i class="fa fa-pen mr-1"></i>Edit</a>
                        <form method="post" action="{{ route('admin.banners.destroy', $banner) }}" id="delete-banner-mobile-{{ $banner->id }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete('delete-banner-mobile-{{ $banner->id }}', 'Delete Banner', 'Are you sure you want to delete {{ addslashes($banner->title ?? 'this banner') }}? This action will move it to trash.')">
                                <i class="fa fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No banners yet.</div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="d-none d-md-block">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Link</th>
                    <th>Position</th>
                    <th style="width:160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="width:80px; height:50px; object-fit: cover; border-radius:4px;">
                    </td>
                    <td>{{ $banner->title }}</td>
                    <td class="text-muted">{{ $banner->link_url }}</td>
                    <td>{{ $banner->position }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.banners.edit', $banner) }}"><i class="fa fa-pen"></i></a>
                        <form method="post" action="{{ route('admin.banners.destroy', $banner) }}" id="delete-banner-{{ $banner->id }}" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-dark" 
                                    onclick="confirmDelete('delete-banner-{{ $banner->id }}', 'Delete Banner', 'Are you sure you want to delete {{ addslashes($banner->title ?? 'this banner') }}? This action will move it to trash.')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No banners yet.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $banners])
    </div>
@endsection


