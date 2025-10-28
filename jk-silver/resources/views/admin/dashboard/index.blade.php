@extends('admin.layouts.app')

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 m-0">Dashboard</h1>
    </div>
    <div class="row">
         <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h5>Banners</h5>
                <p class="text-muted mb-3">Create, edit, or remove banners.</p>
                <a class="btn btn-dark" href="{{ route('admin.banners.index') }}">Manage Banners</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h5>Users</h5>
                <p class="text-muted mb-3">Promote or demote admins.</p>
                <a class="btn btn-dark" href="{{ route('admin.users.index') }}">Manage users</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h5>Categories</h5>
                <p class="text-muted mb-3">Create, edit, or remove categories.</p>
                <a class="btn btn-dark" href="{{ route('admin.categories.index') }}">Manage categories</a>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h5>Products</h5>
                <p class="text-muted mb-3">Control product listings, stock, and pricing.</p>
                <a class="btn btn-dark" href="{{ route('admin.products.index') }}">Manage products</a>
            </div>
        </div>
         <div class="col-md-4 mb-3">
            <div class="card p-3 h-100">
                <h5>Contacts</h5>
                <p class="text-muted mb-3">See Contact Messages, Details.</p>
                <a class="btn btn-dark" href="{{ route('admin.contacts.index') }}">Manage contacts</a>
            </div>
        </div>
    </div>
@endsection
