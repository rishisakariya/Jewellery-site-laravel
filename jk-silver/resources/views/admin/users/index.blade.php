@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Users</h1>
        <div class="d-flex" style="gap: 8px;">
            <a href="{{ route('admin.users.trashed') }}" class="btn btn-outline-secondary"><i class="fa fa-trash mr-1"></i>Trashed</a>
            <a href="{{ route('admin.users.create') }}" class="btn btn-outline-secondary"><i class="fa fa-plus mr-1"></i>New User</a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="row g-3">
                    <!-- Search Field - Full width on mobile, half on tablet, one-third on desktop -->
                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="search" class="form-label mb-1">Search</label>
                        <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" 
                               placeholder="Search by name or email">
                    </div>
                    
                    <!-- Role Dropdown - Full width on mobile, half on tablet, one-third on desktop -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="role" class="form-label mb-1">Role</label>
                        <select class="form-select" id="role" name="role">
                            <option value="">All Roles</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="user" {{ request('role') === 'user' ? 'selected' : '' }}>User</option>
                        </select>
                    </div>
                    
                    <!-- Status Dropdown - Full width on mobile, half on tablet, one-third on desktop -->
                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="status" class="form-label mb-1">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>
                    
                    <!-- Action Buttons - Consistent width across devices -->
                    <div class="col-12 col-md-6 col-lg-4 d-flex align-items-end">
                        <div class="d-flex w-100 mt-2" style="gap: 8px;">
                            <button type="submit" class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                                    style="min-width: 0;">
                                <i class="fas fa-filter me-2 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Filter</span>
                            </button>
                            <a href="{{ route('admin.users.index') }}" 
                               class="btn btn-outline-secondary flex-fill d-flex align-items-center justify-content-center" 
                               style="min-width: 0;" 
                               title="Clear filters">
                                <i class="fas fa-times me-1 d-none d-sm-inline"></i>
                                <span class="text-nowrap">Clear</span>
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-0">
        <!-- Mobile cards -->
        <div class="d-block d-md-none p-2">
            @forelse($users as $user)
                <div class="card mb-2">
                    <div class="p-2">
                        <div class="d-flex align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="font-weight-bold">{{ $user->name }}</div>
                                    @if($user->is_active)
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </div>
                                <div class="text-muted small">{{ $user->email }}</div>
                                <div class="small mt-1">
                                    @if($user->role === 'admin')
                                        <span class="badge badge-secondary">Admin</span>
                                    @else
                                        <span class="badge badge-dark">User</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 pb-2 d-flex align-items-center" style="gap:.25rem;">
                        <a class="btn btn-sm btn-outline-dark" href="{{ route('admin.users.edit', $user) }}"><i class="fa fa-pen mr-1"></i>Edit</a>
                        @if($user->is_active)
                            <form method="post" action="{{ route('admin.users.deactivate', $user) }}" class="m-0" onsubmit="return confirmSubmit(this, 'Deactivate User', 'Are you sure you want to deactivate this user?');">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa fa-ban mr-1"></i>Deactivate</button>
                            </form>
                        @else
                            <form method="post" action="{{ route('admin.users.activate', $user) }}" class="m-0" onsubmit="return confirmSubmit(this, 'Activate User', 'Are you sure you want to activate this user?');">
                                @csrf
                                <button class="btn btn-sm btn-outline-success" type="submit"><i class="fa fa-check mr-1"></i>Activate</button>
                            </form>
                        @endif
                        <form method="post" action="{{ route('admin.users.destroy', $user) }}" class="m-0" onsubmit="return confirmSubmit(this, 'Delete User', 'Are you sure you want to delete this user? This action will move the user to trash.');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa fa-trash mr-1"></i>Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No users found.</div>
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
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="width:160px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td class="text-muted">{{ $user->email }}</td>
                    <td>
                        @if($user->role === 'admin')
                            <span class="badge badge-secondary">Admin</span>
                        @else
                            <span class="badge badge-dark">User</span>
                        @endif
                    </td>
                    <td>
                        @if($user->is_active)
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </td>
                    <td class="text-nowrap">
                        <div class="d-flex align-items-center">
                            <a class="btn btn-sm btn-outline-dark mr-1 mb-1" href="{{ route('admin.users.edit', $user) }}" title="Edit"><i class="fa fa-pen"></i></a>
                            @if($user->is_active)
                                <form method="post" action="{{ route('admin.users.deactivate', $user) }}" class="d-inline m-0 mr-1 mb-1" onsubmit="return confirmSubmit(this, 'Deactivate User', 'Are you sure you want to deactivate this user?');">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-dark" type="submit" title="Deactivate"><i class="fa fa-ban"></i></button>
                                </form>
                            @else
                                <form method="post" action="{{ route('admin.users.activate', $user) }}" class="d-inline m-0 mr-1 mb-1" onsubmit="return confirmSubmit(this, 'Activate User', 'Are you sure you want to activate this user?');">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-dark" type="submit" title="Activate"><i class="fa fa-check"></i></button>
                                </form>
                            @endif
                            <form method="post" action="{{ route('admin.users.destroy', $user) }}" class="d-inline m-0 mr-1 mb-1" onsubmit="return confirmSubmit(this, 'Delete User', 'Are you sure you want to delete this user? This action will move the user to trash.');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-dark" type="submit" title="Delete"><i class="fa fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        </div>
    </div>
    <div class="mt-4">
        @include('partials.pagination', ['paginator' => $users])
    </div>
@push('scripts')
<script>
    // confirmSubmit is now available globally from admin layout
    // No need to redefine it here
</script>
@endpush

@endsection


