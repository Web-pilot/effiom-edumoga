
@extends('layouts.public')

@section('content')

<div class="public-container">

    <a href="{{ route('public.histories.index') }}"
       class="article-back-link">
        <i class="fas fa-arrow-left"></i> Back to History
    </a>

    <article class="news-article">

        <div class="news-article-header">

            <p class="news-date">
                {{ $history->category }}
            </p>

            <h1 class="news-article-title">
                {{ $history->title }}
            </h1>

            <p class="news-article-meta">
                <i class="fas fa-calendar-alt"></i>
                Published {{ $history->published_at->format('d F Y') }}
            </p>

        </div>

        @if($history->featured_image)

            <img
                src="{{ asset('storage/' . $history->featured_image) }}"
                alt="{{ $history->title }}"
                class="news-article-image"
            >

        @endif

        @if($history->excerpt)

            <div class="news-article-excerpt">
                {{ $history->excerpt }}
            </div>

        @endif

        <div class="news-content">
            {!! nl2br(e($history->content)) !!}
        </div>

        <div class="article-footer">

            <a href="{{ route('public.histories.index') }}"
               class="public-button public-button-primary">
                <i class="fas fa-arrow-left"></i> Back to All History
            </a>

        </div>

    </article>

</div>

@endsection
