
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Edit User Role</h1>
        <p>Change the access level for {{ $user->name }}.</p>
    </div>

    <a href="{{ route('admin.users.index') }}" class="btn btn-warning">
        Back to Users
    </a>
</div>

<div class="content-card">

    <form action="{{ route('admin.users.update', $user->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Full Name</label>
            <input type="text" value="{{ $user->name }}" disabled>
        </div>

        <div class="form-group">
            <label>Email Address</label>
            <input type="email" value="{{ $user->email }}" disabled>
        </div>

        <div class="form-group">
            <label for="role">User Role</label>

            <select name="role" id="role" required>

                <option value="viewer"
                    {{ old('role', $user->role) == 'viewer' ? 'selected' : '' }}>
                    Viewer
                </option>

                <option value="admin"
                    {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

                <option value="super_admin"
                    {{ old('role', $user->role) == 'super_admin' ? 'selected' : '' }}>
                    Super Admin
                </option>

            </select>

            @error('role')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-info">
                Update Role
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="btn btn-warning">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection
