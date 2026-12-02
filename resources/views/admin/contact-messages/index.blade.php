@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Contact Messages</h1>
        <p>Messages submitted through the public website.</p>
    </div>
</div>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.contact-messages.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search name, email or subject..."
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Messages</option>
            <option value="unread" {{ request('status') == 'unread' ? 'selected' : '' }}>
                Unread
            </option>
            <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>
                Read
            </option>
        </select>

        <button type="submit" class="btn btn-info">Search</button>
    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>{{ $message->name }}</td>
                        <td>{{ $message->email }}</td>
                        <td>{{ $message->subject }}</td>

                        <td>
                            @if ($message->is_read)
                                <span class="status-badge status-success">Read</span>
                            @else
                                <span class="status-badge status-warning">Unread</span>
                            @endif
                        </td>

                        <td>{{ $message->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.contact-messages.show', $message) }}"
                                   class="btn btn-info btn-sm">
                                    View
                                </a>

                                <form action="{{ route('admin.contact-messages.destroy', $message) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this message?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No contact messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $messages->links() }}
    </div>

</div>

@endsection