
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Clan Management</h2>
        <p>Manage clans belonging to the five village groups.</p>
    </div>

    <a href="{{ route('admin.clans.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add New Clan
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.clans.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search clan or village group..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn btn-primary">
            Search
        </button>

        <a href="{{ route('admin.clans.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">
        <table class="admin-table">

            <thead>
                <tr>
                    <th>S/N</th>
                    <th>Clan Name</th>
                    <th>Village Group</th>
                    <th>Description</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($clans as $clan)
                    <tr>
                        <td>{{ $clans->firstItem() + $loop->index }}</td>

                        <td>{{ $clan->clan_name }}</td>

                        <td>
                            {{ $clan->villageGroup->group_name }}
                        </td>

                        <td>
                            {{ Str::limit($clan->description ?? 'No description', 40) }}
                        </td>

                        <td>
                            {{ $clan->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.clans.show', $clan) }}"
                                   class="btn btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.clans.edit', $clan) }}"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.clans.destroy', $clan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this clan?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No clans have been registered yet.</td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="pagination">
        {{ $clans->links() }}
    </div>

</div>

@endsection
