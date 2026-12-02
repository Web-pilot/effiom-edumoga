
@extends('layouts.public')

@section('content')

{{-- HERO SECTION --}}
<section class="home-hero">

    <div class="hero-overlay">
        <div class="hero-content">

            <span class="hero-subtitle">
                WELCOME TO EFFIOM EDUMOGA
            </span>

            <h1>
                Our Heritage, Our People,
                <span>Our Identity.</span>
            </h1>

            <p>
                Discover the history, culture, traditions and people
                of Effiom Edumoga. A community united by heritage,
                strengthened by tradition and connected by family.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('public.histories.index') }}"
                   class="public-button">
                    Explore Our History
                </a>

                <a href="{{ route('public.news.index') }}"
                   class="hero-secondary-button">
                    Latest News
                </a>
            </div>

        </div>
    </div>

</section>


{{-- INTRODUCTION SECTION --}}
<section class="home-intro section-padding">

    <div class="home-intro-content">

        <span class="section-subtitle">WHO WE ARE</span>

        <h2>Welcome to Effiom Edumoga</h2>

        <p>
            Effiom Edumoga is a community rich in history, culture,
            traditions and family heritage. Our identity is shaped
            by the people, clans and families that make up our
            community.
        </p>

        <p>
            This platform serves as a central place to preserve
            our history, share important information, celebrate
            our traditions and connect our people across generations.
        </p>

        <a href="{{ route('public.histories.index') }}"
           class="public-button">
            Learn More About Us
        </a>

    </div>

    <div class="home-intro-image">
        <div class="intro-image-placeholder">
            <i class="fas fa-landmark"></i>
            <p>Effiom Edumoga</p>
            <span>Our Heritage and Identity</span>
        </div>
    </div>

</section>


{{-- VILLAGE GROUPS --}}
<section class="groups-section section-padding">

    <div class="section-heading">
        <span class="section-subtitle">OUR COMMUNITY</span>
        <h2>The Five Village Groups</h2>

        <p>
            Effiom Edumoga is made up of five groups,
            each contributing to the identity and unity
            of our community.
        </p>
    </div>

    <div class="groups-grid">

        @php
            $groups = [
                'Ai-Ochonu',
                'Ai-Okwori',
                'Ai-Unata',
                'Ai-Oko',
                'Ai-Ugbaja',
            ];
        @endphp

        @foreach ($groups as $group)

            <div class="group-card">

                <div class="group-icon">
                    <i class="fas fa-users"></i>
                </div>

                <h3>{{ $group }}</h3>

                <p>
                    One of the five groups that form
                    the Effiom Edumoga community.
                </p>

            </div>

        @endforeach

    </div>

</section>


{{-- HISTORY SECTION --}}
<section class="home-history section-padding">

    <div class="history-content">

        <span class="section-subtitle">OUR ROOTS</span>

        <h2>Preserving Our History</h2>

        <p>
            Our history tells the story of our origin,
            ancestors, leadership, traditions and the
            events that have shaped our community.
            Preserving these stories ensures that future
            generations understand where they come from.
        </p>

        <a href="{{ route('public.histories.index') }}"
           class="public-button">
            Discover Our History
        </a>

    </div>

</section>


{{-- LATEST NEWS --}}
<section class="home-news section-padding">

    <div class="section-heading">

        <span class="section-subtitle">STAY INFORMED</span>

        <h2>Latest News and Updates</h2>

        <p>
            Stay informed about announcements, events
            and developments in Effiom Edumoga.
        </p>

    </div>

    <div class="news-grid">

        @forelse ($latestNews as $article)

            <article class="news-card">

                @if ($article->featured_image)
                    <img
                        src="{{ asset('storage/' . $article->featured_image) }}"
                        alt="{{ $article->title }}"
                        class="news-card-image"
                    >
                @else
                    <div class="news-card-placeholder">
                        <i class="fas fa-newspaper"></i>
                    </div>
                @endif

                <div class="news-card-content">

                    <span class="news-date">
                        {{ $article->published_at->format('d M Y') }}
                    </span>

                    <h3>{{ $article->title }}</h3>

                    <p>
                        {{ $article->excerpt ?: Str::limit(strip_tags($article->content), 120) }}
                    </p>

                    <a href="{{ route('public.news.show', $article->slug) }}"
                       class="news-read-more">
                        Read More →
                    </a>

                </div>

            </article>

        @empty

            <p>No news articles have been published yet.</p>

        @endforelse

    </div>

    <div class="section-bottom-link">

        <a href="{{ route('public.news.index') }}"
           class="public-button">
            View All News
        </a>

    </div>

</section>


{{-- HISTORY ARTICLES --}}
<section class="home-latest-history section-padding">

    <div class="section-heading">

        <span class="section-subtitle">OUR STORIES</span>

        <h2>Explore Our Heritage</h2>

        <p>
            Read stories and records about our origin,
            culture, traditions and historical events.
        </p>

    </div>

    <div class="news-grid">

        @forelse ($latestHistories as $history)

            <article class="news-card">

                @if ($history->featured_image)
                    <img
                        src="{{ asset('storage/' . $history->featured_image) }}"
                        alt="{{ $history->title }}"
                        class="news-card-image"
                    >
                @else
                    <div class="news-card-placeholder">
                        <i class="fas fa-book-open"></i>
                    </div>
                @endif

                <div class="news-card-content">

                    <span class="news-date">
                        {{ $history->category }}
                    </span>

                    <h3>{{ $history->title }}</h3>

                    <p>
                        {{ $history->excerpt ?: Str::limit(strip_tags($history->content), 120) }}
                    </p>

                    <a href="{{ route('public.histories.show', $history->slug) }}"
                       class="news-read-more" >
                        Read Story →
                    </a>

                </div>

            </article>

        @empty

            <p>No history articles have been published yet.</p>

        @endforelse

    </div>

    <div class="section-bottom-link">

        <a href="{{ route('public.histories.index') }}"
           class="public-button">
            Explore All History
        </a>

    </div>

</section>

@endsection
