
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>History Details</h2>
        <p>View historical information.</p>
    </div>

    <div>
        <a href="{{ route('admin.histories.edit', $history) }}"
           class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit
        </a>

        <a href="{{ route('admin.histories.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>
</div>

<div class="content-card">

    <div class="profile-header">

        <div>
            <h2>{{ $history->title }}</h2>
            <p>{{ $history->category }}</p>
        </div>

        <span class="status-badge {{ $history->status }}">
            {{ ucfirst($history->status) }}
        </span>

    </div>

    @if($history->featured_image)
        <div style="margin: 25px 0;">
            <img src="{{ asset('storage/' . $history->featured_image) }}"
                 alt="{{ $history->title }}"
                 style="width: 100%; max-height: 400px; object-fit: cover; border-radius: 10px;">
        </div>
    @endif

    <div class="profile-grid">

        <div>
            <strong>Category</strong>
            <p>{{ $history->category }}</p>
        </div>

        <div>
            <strong>Publication Status</strong>
            <p>{{ ucfirst($history->status) }}</p>
        </div>

        <div>
            <strong>Published Date</strong>
            <p>{{ $history->published_at?->format('d M Y, h:i A') ?? 'Not published' }}</p>
        </div>

        <div>
            <strong>Registered By</strong>
            <p>{{ $history->registeredBy?->name ?? 'Unknown' }}</p>
        </div>

        <div>
            <strong>Date Created</strong>
            <p>{{ $history->created_at->format('d M Y') }}</p>
        </div>

    </div>

    @if($history->excerpt)
        <div style="margin-top: 30px;">
            <h3>Short Description</h3>
            <p>{{ $history->excerpt }}</p>
        </div>
    @endif

    <div style="margin-top: 30px;">
        <h3>Historical Information</h3>

        <div style="line-height: 1.9; margin-top: 15px;">
            {!! nl2br(e($history->content)) !!}
        </div>
    </div>

</div>

@endsection
