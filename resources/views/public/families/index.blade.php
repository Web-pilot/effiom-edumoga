@extends('layouts.public')

@section('content')

<section class="families-hero">
    <div>
        <span class="section-subtitle">OUR HERITAGE</span>
        <h1>Family Names of Effiom Edumoga</h1>
        <p>
            Explore the families, clans and village groups
            that make up our community.
        </p>
    </div>
</section>

<section class="families-section section-padding">

    <div class="section-heading">
        <span class="section-subtitle">OUR COMMUNITY</span>
        <h2>Explore Our Families</h2>
        <p>
            Browse registered family names and discover
            their place within our community structure.
        </p>
    </div>

    <form action="{{ route('public.families.index') }}"
          method="GET"
          class="families-search">

        <input
            type="text"
            name="search"
            placeholder="Search family or clan name..."
            value="{{ request('search') }}"
        >

        <button type="submit">
            <i class="fas fa-search"></i> Search
        </button>

    </form>

    <div class="families-grid">

        @forelse ($families as $family)

            <article class="family-card">

                <div class="family-card-icon">
                    <i class="fas fa-house-user"></i>
                </div>

                <div class="family-card-content">

                    <h3>{{ $family->family_name }}</h3>

                    <p>
                        <strong>Clan:</strong>
                        {{ $family->clan?->clan_name ?? 'Not assigned' }}
                    </p>

                    <p>
                        <strong>Village Group:</strong>
                        {{ $family->clan?->villageGroup?->group_name ?? 'Not assigned' }}
                    </p>

                </div>

            </article>

        @empty

            <div class="families-empty">
                <i class="fas fa-users"></i>

                <h3>No Families Found</h3>

                <p>
                    No family names match your search.
                    Please try another search term.
                </p>
            </div>

        @endforelse

    </div>

    <div class="families-pagination">
        {{ $families->links() }}
    </div>

</section>

@endsection