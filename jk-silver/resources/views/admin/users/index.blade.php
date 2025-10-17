@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Users</h1>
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
    function confirmSubmit(form, title, message) {
        event.preventDefault();
        
        Swal.fire({
            title: title,
            text: message,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, continue',
            cancelButtonText: 'Cancel',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        
        return false;
    }
</script>
@endpush

@endsection


