@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Trashed Users</h1>
        <div class="d-flex" style="gap: 8px;">
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary"><i class="fa fa-arrow-left mr-1"></i>Back to Users</a>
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
                                <div class="text-muted small mt-1">Deleted: {{ $user->deleted_at->format('M d, Y') }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="px-2 pb-2 d-flex align-items-center" style="gap:.25rem;">
                        <form method="post" action="{{ route('admin.users.restore', $user->id) }}" class="m-0" onsubmit="return confirmSubmit(this, 'Restore User', 'Are you sure you want to restore this user?');">
                            @csrf
                            <button class="btn btn-sm btn-outline-success" type="submit"><i class="fa fa-undo mr-1"></i>Restore</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-3 text-center text-muted">No trashed users found.</div>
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
                    <th>Deleted At</th>
                    <th style="width:120px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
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
                    <td class="text-muted small">{{ $user->deleted_at->format('M d, Y h:i A') }}</td>
                    <td class="text-nowrap">
                        <form method="post" action="{{ route('admin.users.restore', $user->id) }}" class="d-inline m-0" onsubmit="return confirmSubmit(this, 'Restore User', 'Are you sure you want to restore this user?');">
                            @csrf
                            <button class="btn btn-sm btn-outline-dark" type="submit" title="Restore"><i class="fa fa-undo"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No trashed users found.</td>
                </tr>
                @endforelse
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
</script>
@endpush

@endsection
