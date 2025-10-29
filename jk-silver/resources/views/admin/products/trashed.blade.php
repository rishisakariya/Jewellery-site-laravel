@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Trashed Products</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-dark"><i class="fa fa-arrow-left mr-1"></i>Back to Products</a>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($products as $product)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        <div class="mr-2" style="width:60px; height:60px; flex:0 0 60px;">
                            @if($product->image_url)
                                <img src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" style="width:60px; height:60px; object-fit: cover; border-radius: 6px; opacity: 0.6;">
                            @else
                                <div style="width:60px; height:60px; background:#0b0d12; display:flex; align-items:center; justify-content:center; border-radius:6px; opacity: 0.6;">
                                    <i class="fa fa-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="font-weight-bold text-muted">{{ $product->name }}</div>
                                <div class="text-muted small">₹ {{ number_format($product->price, 2) }}</div>
                            </div>
                            <div class="text-muted small">{{ $product->category?->name ?? '—' }}</div>
                            <div class="small text-muted">Deleted: {{ $product->deleted_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    <div class="px-2 pb-2">
                        <form method="post" action="{{ route('admin.products.restore', $product->id) }}" id="restore-product-mobile-{{ $product->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success w-100"
                                    onclick="confirmRestore('restore-product-mobile-{{ $product->id }}', 'Restore Product', 'Are you sure you want to restore {{ addslashes($product->name) }}? This will make it available again.')">
                                <i class="fa fa-undo mr-1"></i>Restore Product
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No trashed products.</div>
            @endforelse
        </div>

        <!-- Desktop table -->
        <div class="d-none d-md-block">
        <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th style="width:60px;">#</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Deleted At</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($product->image_url)
                            <img src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}" 
                                 alt="{{ $product->name }}" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; opacity: 0.6;">
                        @else
                            <div style="width: 50px; height: 50px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                <i class="fa fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td class="text-muted">{{ $product->name }}</td>
                    <td class="text-muted">{{ $product->category?->name ?? '—' }}</td>
                    <td class="text-muted">₹ {{ number_format($product->price, 2) }}</td>
                    <td class="text-muted">{{ $product->stock }}</td>
                    <td class="text-muted small">{{ $product->deleted_at->diffForHumans() }}</td>
                    <td>
                        <form method="post" action="{{ route('admin.products.restore', $product->id) }}" id="restore-product-{{ $product->id }}" class="d-inline">
                            @csrf
                            <button type="button" 
                                    class="btn btn-sm btn-success" 
                                    title="Restore"
                                    onclick="confirmRestore('restore-product-{{ $product->id }}', 'Restore Product', 'Are you sure you want to restore {{ addslashes($product->name) }}? This will make it available again.')">
                                <i class="fa fa-undo"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted">No trashed products.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $products])
    </div>
@endsection
