@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Trashed Banners</h1>
        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-dark"><i class="fa fa-arrow-left mr-1"></i>Back to Banners</a>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($banners as $banner)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        <div class="mr-2" style="width:96px; height:60px; flex:0 0 96px;">
                            <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="width:96px; height:60px; object-fit: cover; border-radius:4px; opacity: 0.6;">
                        </div>
                        <div class="flex-grow-1">
                            <div class="font-weight-bold text-muted">{{ $banner->title ?? 'Untitled' }}</div>
                            @if($banner->subtitle)
                                <div class="text-muted small">{{ $banner->subtitle }}</div>
                            @endif
                            @if($banner->link_url)
                                <div class="small text-truncate text-muted">{{ $banner->link_url }}</div>
                            @endif
                            <div class="small text-muted">Deleted: {{ $banner->deleted_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <form method="post" action="{{ route('admin.banners.restore', $banner->id) }}" id="restore-banner-mobile-{{ $banner->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success w-100"
                                    onclick="confirmRestore('restore-banner-mobile-{{ $banner->id }}', 'Restore Banner', 'Are you sure you want to restore {{ addslashes($banner->title ?? 'this banner') }}? This will make it active again.')">
                                <i class="fa fa-undo mr-1"></i>Restore Banner
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No trashed banners.</div>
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
                    <th>Deleted At</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <img src="{{ asset('storage/' . $banner->image_path) }}" alt="{{ $banner->title }}" style="width:80px; height:50px; object-fit: cover; border-radius:4px; opacity: 0.6;">
                    </td>
                    <td class="text-muted">{{ $banner->title ?? 'Untitled' }}</td>
                    <td class="text-muted">{{ $banner->link_url }}</td>
                    <td class="text-muted">{{ $banner->position }}</td>
                    <td class="text-muted small">{{ $banner->deleted_at->diffForHumans() }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.banners.restore', $banner->id) }}" id="restore-banner-{{ $banner->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success" 
                                    title="Restore"
                                    onclick="confirmRestore('restore-banner-{{ $banner->id }}', 'Restore Banner', 'Are you sure you want to restore {{ addslashes($banner->title ?? 'this banner') }}? This will make it active again.')">
                                <i class="fa fa-undo"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No trashed banners.</td></tr>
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
