
@extends('layouts.public')

@section('content')

<div class="public-container">

    <div class="news-heading">
        <h1>History of Effiom Edumoga</h1>
        <p>Discover our origin, culture, traditions and heritage.</p>
    </div>

    <form action="{{ route('public.histories.index') }}"
          method="GET"
          class="history-filter">

        <select name="category">
            <option value="">All Categories</option>

            @foreach($categories as $category)
                <option value="{{ $category }}"
                    {{ request('category') == $category ? 'selected' : '' }}>
                    {{ $category }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="public-button public-button-primary">
            Filter History
        </button>

        <a href="{{ route('public.histories.index') }}"
           class="public-button history-reset">
            Reset
        </a>

    </form>

    <div class="news-grid">

        @forelse($histories as $history)

            <article class="news-card">

                <a href="{{ route('public.histories.show', $history->slug) }}"
                   class="news-card-image">

                    @if($history->featured_image)
                        <img
                            src="{{ asset('storage/' . $history->featured_image) }}"
                            alt="{{ $history->title }}"
                            class="news-image"
                        >
                    @else
                        <div class="news-image-placeholder">
                            <i class="fas fa-landmark"></i>
                        </div>
                    @endif

                </a>

                <div class="news-card-body">

                    <p class="news-date">
                        {{ $history->category }} |
                        {{ $history->published_at->format('d M Y') }}
                    </p>

                    <h2 class="news-card-title">
                        <a href="{{ route('public.histories.show', $history->slug) }}">
                            {{ $history->title }}
                        </a>
                    </h2>

                    <p class="news-card-excerpt">
                        {{ $history->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($history->content), 120) }}
                    </p>

                    <a href="{{ route('public.histories.show', $history->slug) }}"
                       class="public-button public-button-primary">
                        Read More
                    </a>

                </div>

            </article>

        @empty

            <div class="news-empty">
                <h3>No Historical Information Available</h3>
                <p>There are currently no published historical articles in this category.</p>
            </div>

        @endforelse

    </div>

    <div class="news-pagination">
        {{ $histories->links() }}
    </div>

</div>

@endsection
