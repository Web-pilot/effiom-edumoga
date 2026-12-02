
@extends('layouts.public')

@section('content')

<div class="public-container">

    <a href="{{ route('public.news.index') }}" class="article-back-link">
        <i class="fas fa-arrow-left"></i> Back to News
    </a>

    <article class="news-article">

        <div class="news-article-header">

            <h1 class="news-article-title">
                {{ $article->title }}
            </h1>

            <p class="news-article-meta">
                <i class="fas fa-calendar-alt"></i>
                {{ $article->published_at->format('d F Y') }}

                @if($article->registeredBy)
                    <span> | </span>
                    <i class="fas fa-user"></i>
                    {{ $article->registeredBy->name }}
                @endif
            </p>

        </div>

        @if($article->featured_image)
            <img
                src="{{ asset('storage/' . $article->featured_image) }}"
                alt="{{ $article->title }}"
                class="news-article-image"
            >
        @endif

        @if($article->excerpt)
            <div class="news-article-excerpt">
                {{ $article->excerpt }}
            </div>
        @endif

        <div class="news-content">
            {!! nl2br(e($article->content)) !!}
        </div>

        <div class="article-footer">

            <a href="{{ route('public.news.index') }}"
               class="public-button public-button-primary">
                <i class="fas fa-arrow-left"></i> Back to All News
            </a>

        </div>

    </article>

</div>

@endsection
