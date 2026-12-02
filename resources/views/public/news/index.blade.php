
@extends('layouts.public')

@section('content')

<div class="public-container">

    <div class="news-heading">
        <h1>Village News</h1>
        <p>Stay updated with the latest news and events in Effiom Edumoga.</p>
    </div>

    <div class="news-grid">

        @forelse($news as $article)

            <article class="news-card">

                <a href="{{ route('public.news.show', $article->slug) }}"
                   class="news-card-image">

                    @if($article->featured_image)
                        <img
                            src="{{ asset('storage/' . $article->featured_image) }}"
                            alt="{{ $article->title }}"
                            class="news-image"
                        >
                    @else
                        <div class="news-image-placeholder">
                            <i class="fas fa-newspaper"></i>
                        </div>
                    @endif

                </a>

                <div class="news-card-body">

                    <p class="news-date">
                        {{ $article->published_at->format('d M Y') }}
                    </p>

                    <h2 class="news-card-title">
                        <a href="{{ route('public.news.show', $article->slug) }}">
                            {{ $article->title }}
                        </a>
                    </h2>

                    <p class="news-card-excerpt">
                        {{ $article->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($article->content), 120) }}
                    </p>

                    <a href="{{ route('public.news.show', $article->slug) }}"
                       class="public-button public-button-primary">
                        Read More
                    </a>

                </div>

            </article>

        @empty

            <div class="news-empty">
                <h3>No News Available</h3>
                <p>There are currently no published news articles.</p>
            </div>

        @endforelse

    </div>

    <div class="news-pagination">
        {{ $news->links() }}
    </div>

</div>

@endsection
