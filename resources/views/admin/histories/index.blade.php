
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Village History</h2>
        <p>Manage the history, culture and traditions of Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.histories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add History
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.histories.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search history..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Statuses</option>
            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>
                Draft
            </option>
            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>
                Published
            </option>
        </select>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('admin.histories.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Published Date</th>
                    <th>Registered By</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($histories as $history)

                    <tr>
                        <td>{{ $history->title }}</td>

                        <td>{{ $history->category }}</td>

                        <td>
                            <span class="status-badge {{ $history->status }}">
                                {{ ucfirst($history->status) }}
                            </span>
                        </td>

                        <td>
                            {{ $history->published_at?->format('d M Y') ?? 'Not published' }}
                        </td>

                        <td>
                            {{ $history->registeredBy?->name ?? 'Unknown' }}
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.histories.show', $history) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> View
                                </a>

                                <a href="{{ route('admin.histories.edit', $history) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('admin.histories.destroy', $history) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this history article?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Del
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No history articles found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $histories->links() }}
    </div>

</div>

@endsection
