
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Village News</h2>
        <p>Manage announcements and community updates.</p>
    </div>

    <a href="{{ route('admin.news.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add News
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.news.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search news..."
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

        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Published Date</th>
                    <th>Created By</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($news as $article)
                    <tr>
                        <td>
                            <strong>{{ $article->title }}</strong>
                            <br>
                            <small>{{ $article->slug }}</small>
                        </td>

                        <td>
                            @if($article->status === 'published')
                                <span class="status-published">Published</span>
                            @else
                                <span class="status-draft">Draft</span>
                            @endif
                        </td>

                        <td>
                            {{ $article->published_at?->format('d M Y') ?? 'Not published' }}
                        </td>

                        <td>
                            {{ $article->registeredBy?->name ?? 'Unknown' }}
                        </td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.news.show', $article) }}"
                                   class="btn btn-info">
                                    <i class="fas fa-eye"></i> View
                                </a>

                                <a href="{{ route('admin.news.edit', $article) }}"
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('admin.news.destroy', $article) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this article?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Del
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            No news articles found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $news->links() }}
    </div>

</div>

@endsection
