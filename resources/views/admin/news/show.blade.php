
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>News Details</h2>
        <p>View the complete news article.</p>
    </div>

    <div>
        <a href="{{ route('admin.news.edit', $news) }}"
           class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit News
        </a>

        <a href="{{ route('admin.news.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="content-card">

    <div class="profile-header">
        <div>
            <h2>{{ $news->title }}</h2>

            @if($news->status === 'published')
                <span class="status-published">Published</span>
            @else
                <span class="status-draft">Draft</span>
            @endif
        </div>
    </div>

    <hr>

    @if($news->featured_image)
        <div style="margin-bottom: 25px;">
            <img src="{{ asset('storage/' . $news->featured_image) }}"
                 alt="{{ $news->title }}"
                 style="width: 100%; max-width: 700px; max-height: 400px; object-fit: cover; border-radius: 10px;">
        </div>
    @endif

    <div class="profile-grid">

        <div>
            <strong>News Title</strong>
            <p>{{ $news->title }}</p>
        </div>

        <div>
            <strong>URL Slug</strong>
            <p>{{ $news->slug }}</p>
        </div>

        <div>
            <strong>Created By</strong>
            <p>{{ $news->registeredBy?->name ?? 'Unknown' }}</p>
        </div>

        <div>
            <strong>Publication Date</strong>
            <p>{{ $news->published_at?->format('d M Y, h:i A') ?? 'Not published' }}</p>
        </div>

        <div>
            <strong>Date Created</strong>
            <p>{{ $news->created_at->format('d M Y, h:i A') }}</p>
        </div>

        <div>
            <strong>Last Updated</strong>
            <p>{{ $news->updated_at->format('d M Y, h:i A') }}</p>
        </div>

    </div>

    <hr>

    <div style="margin-top: 25px;">
        <h3>Short Description</h3>

        <p>{{ $news->excerpt ?: 'No short description provided.' }}</p>
    </div>

    <div style="margin-top: 30px;">
        <h3>News Content</h3>

        <div style="line-height: 1.8; white-space: pre-line;">
            {{ $news->content }}
        </div>
    </div>

</div>

@endsection
