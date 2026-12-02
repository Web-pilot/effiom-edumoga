
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>User Management</h1>
        <p>Manage accounts and permissions in Effiom Edumoga.</p>
    </div>
</div>

<div class="content-card">

    @if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert-danger">
        {{ session('error') }}
    </div>
@endif
    {{-- SEARCH AND FILTER --}}

    <form action="{{ route('admin.users.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search name, username or email..."
            value="{{ request('search') }}"
        >

        <select name="role">
            <option value="">All Roles</option>

            <option value="super_admin"
                {{ request('role') == 'super_admin' ? 'selected' : '' }}>
                Super Admin
            </option>

            <option value="admin"
                {{ request('role') == 'admin' ? 'selected' : '' }}>
                Admin
            </option>

            <option value="viewer"
                {{ request('role') == 'viewer' ? 'selected' : '' }}>
                Viewer
            </option>
        </select>

        <button type="submit" class="btn btn-info">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('admin.users.index') }}"
           class="btn btn-warning">
            Reset
        </a>

    </form>

    {{-- USERS TABLE --}}

    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Registered</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($users as $user)

                    <tr>
                        <td>{{ $loop->iteration + $users->firstItem() - 1 }}</td>

                        <td>{{ $user->name }}</td>

                        <td>{{ $user->username }}</td>

                        <td>{{ $user->email }}</td>

                        <td>
                            <span class="status-badge
                                {{ $user->role == 'super_admin' ? 'status-published' : ($user->role == 'admin' ? 'status-draft' : 'status-archived') }}">
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>

                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $user->id) }}"
                            class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit Role
                            </a>        
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No users found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $users->links() }}
    </div>

</div>

@endsection
