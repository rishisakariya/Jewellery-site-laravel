@extends('admin.layouts.app')

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
        <h1 class="h4 m-0 mb-2 mb-md-0">Edit User</h1>
        <a class="btn btn-outline-dark" href="{{ route('admin.users.index') }}">Back</a>
    </div>

    <form method="post" action="{{ route('admin.users.update', $user) }}" class="card p-3" onsubmit="return confirmSubmit(this, 'Update User', 'Are you sure you want to update this user?');">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control" required>
                <option value="user" @selected(old('role', $user->role)==='user')>User</option>
                <option value="admin" @selected(old('role', $user->role)==='admin')>Admin</option>
            </select>
        </div>

        <div class="form-group form-check">
            <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" @checked(old('is_active', $user->is_active))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>

        <button type="submit" class="btn btn-dark">Save</button>
    </form>
@endsection


