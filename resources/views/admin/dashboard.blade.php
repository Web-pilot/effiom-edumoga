
@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')

    <div class="page-heading">
        <div>
            <h1>Village Overview</h1>
            <p>Here's what's happening in Effiom Edumoga.</p>
        </div>
    </div>

    <div class="stats-grid">

        <div class="stat-card">
            <div class="stat-icon blue">👥</div>
            <div>
                <h3>{{ $totalPeople }}</h3>
                <p>Registered People</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon green">👶</div>
            <div>
                <h3>{{ $totalBirths }}</h3>
                <p>Birth Records</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon red">🕊️</div>
            <div>
                <h3>{{ $totalDeaths }}</h3>
                <p>Death Records</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">👨‍👩‍👧‍👦</div>
            <div>
                <h3>{{ $totalFamilies }}</h3>
                <p>Total Families</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon blue">
                <i class="fas fa-envelope"></i>
            </div>
            <div>
                <h3>{{ $unreadMessages }}</h3>
                <p>Unread Messages</p>
                <a href="{{ route('admin.contact-messages.index') }}">
                    View Messages
                </a>
            </div>
        </div>

    </div>

    <div class="dashboard-bottom">

        {{-- Recent Registrations --}}
        <div class="dashboard-panel">

            <div class="panel-heading">
                <div>
                    <h3>Recent Registrations</h3>
                    <p>Latest people added to the village database.</p>
                </div>

                <a href="{{ route('admin.people.index') }}">View All</a>
            </div>

            <div class="recent-list">

                @forelse ($recentPeople as $person)

                    <div class="recent-item">

                        <div class="recent-avatar">
                            <i class="fas fa-user"></i>
                        </div>

                        <div class="recent-info">
                            <h4>{{ $person->full_name }}</h4>

                            <p>
                                {{ $person->person_id }}
                                &bull;
                                {{ $person->family?->family_name ?? 'No family assigned' }}
                            </p>
                        </div>

                        <div class="recent-date">
                            {{ $person->created_at->format('d M Y') }}
                        </div>

                    </div>

                @empty

                    <div class="empty-dashboard">
                        <i class="fas fa-users"></i>
                        <p>No registrations yet.</p>
                    </div>

                @endforelse

            </div>

        </div>


        {{-- Recent Village News --}}
        <div class="dashboard-panel">

            <div class="panel-heading">
                <div>
                    <h3>Recent Village News</h3>
                    <p>Latest published announcements and updates.</p>
                </div>

                <a href="{{ route('admin.news.index') }}">View All</a>
            </div>

            <div class="recent-list">

                @forelse ($recentNews as $article)

                    <div class="recent-item">

                        <div class="recent-avatar news-avatar">
                            <i class="fas fa-newspaper"></i>
                        </div>

                        <div class="recent-info">
                            <h4>{{ $article->title }}</h4>

                            <p>
                                Published
                                {{ $article->published_at->format('d M Y') }}
                            </p>
                        </div>

                        <div class="recent-action">
                            <a href="{{ route('admin.news.show', $article) }}">
                                View
                            </a>
                        </div>

                    </div>

                @empty

                    <div class="empty-dashboard">
                        <i class="fas fa-newspaper"></i>
                        <p>No published news yet.</p>
                    </div>

                @endforelse

            </div>

        </div>

    </div>

@endsection
