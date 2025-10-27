@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Products</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.products.trashed') }}" class="btn btn-outline-secondary"><i class="fa fa-trash mr-1"></i>Trashed</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-dark"><i class="fa fa-plus mr-1"></i>New Product</a>
        </div>
    </div>
    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($products as $product)
                <div class="card mb-2">
                    <div class="p-2 d-flex">
                        <div class="mr-2" style="width:60px; height:60px; flex:0 0 60px;">
                            @if($product->image_url)
                                <img src="{{ str_starts_with($product->image_url, 'http') ? $product->image_url : asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}" style="width:60px; height:60px; object-fit: cover; border-radius: 6px;">
                            @else
                                <div style="width:60px; height:60px; background:#0b0d12; display:flex; align-items:center; justify-content:center; border-radius:6px;">
                                    <i class="fa fa-image text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="font-weight-bold">{{ $product->name }}</div>
                                <div class="text-muted small">₹ {{ number_format($product->price, 2) }}</div>
                            </div>
                            <div class="text-muted small">{{ $product->category?->name ?? '—' }}</div>
                            <div class="small">Stock: {{ $product->stock }}</div>
                        </div>
                    </div>
                    <div class="px-2 pb-2 d-flex align-items-center" style="gap:.25rem;">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.products.edit', $product) }}"><i class="fa fa-pen mr-1"></i>Edit</a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" id="delete-form-mobile-{{ $product->id }}" class="m-0">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-danger" 
                                    onclick="confirmDelete('delete-form-mobile-{{ $product->id }}', 'Delete Product', 'Are you sure you want to delete {{ addslashes($product->name) }}? This action cannot be undone.')">
                                <i class="fa fa-trash mr-1"></i>Delete
                            </button>
                        </form>
                    </div>
                </div>
             @empty
                <div class="p-3 text-center text-muted">No Products yet</div>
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
                    <th style="width:160px;">Action</th>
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
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <div style="width: 50px; height: 50px; background: #f0f0f0; display: flex; align-items: center; justify-content: center; border-radius: 4px;">
                                <i class="fa fa-image text-muted"></i>
                            </div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td class="text-muted">{{ $product->category?->name ?? '—' }}</td>
                    <td>₹ {{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.products.edit', $product) }}" title="Edit">
                            <i class="fa fa-pen"></i>
                        </a>
                        <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="d-inline" id="delete-form-{{ $product->id }}">
                            @csrf
                            @method('DELETE')
                            <button type="button" 
                                    class="btn btn-sm btn-outline-dark" 
                                    title="Delete"
                                    onclick="confirmDelete('delete-form-{{ $product->id }}', 'Delete Product', 'Are you sure you want to delete {{ addslashes($product->name) }}? This action cannot be undone.')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                 <tr><td colspan="7" class="text-center text-muted">No Products yet.</td></tr>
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
