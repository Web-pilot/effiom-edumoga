@extends('layouts.public')

@section('content')

<section class="about-hero">
    <div class="about-hero-content">
        <span class="section-subtitle">ABOUT OUR COMMUNITY</span>

        <h1>Discover Effiom Edumoga</h1>

        <p>
            Our history, our people, our culture and our identity.
            Discover the community that connects us across generations.
        </p>
    </div>
</section>

<section class="about-content section-padding">

    <div class="about-section">
        <span class="section-subtitle">WHO WE ARE</span>

        <h2>About Effiom Edumoga</h2>

        <p>
            Effiom Edumoga is a community with a rich heritage,
            traditions and a strong sense of identity. Its people,
            families, clans and village groups form an important part
            of the community's history and social structure.
        </p>

        <p>
            This platform was created to preserve our heritage,
            document important community information, share news
            and keep our history accessible to present and future
            generations.
        </p>
    </div>

    <div class="about-section">
        <span class="section-subtitle">OUR STRUCTURE</span>

        <h2>How Our Community Is Organised</h2>

        <p>
            The community is organised through five village groups.
            These groups contain clans, which are made up of families
            and individuals.
        </p>

        <div class="community-hierarchy">
            <div>Village</div>
            <i class="fas fa-arrow-down"></i>
            <div>Village Groups</div>
            <i class="fas fa-arrow-down"></i>
            <div>Clans</div>
            <i class="fas fa-arrow-down"></i>
            <div>Families</div>
            <i class="fas fa-arrow-down"></i>
            <div>Individuals</div>
        </div>
    </div>

    <div class="about-section">
        <span class="section-subtitle">OUR FIVE GROUPS</span>

        <h2>The Village Groups</h2>

        <div class="groups-grid">
            @foreach ([
                'Ai-Ochonu',
                'Ai-Okwori',
                'Ai-Unata',
                'Ai-Oko',
                'Ai-Ugbaja'
            ] as $group)

                <div class="group-card">
                    <div class="group-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <h3>{{ $group }}</h3>

                    <p>
                        One of the five groups that make up
                        Effiom Edumoga.
                    </p>
                </div>

            @endforeach
        </div>
    </div>

    <div class="about-section">
        <span class="section-subtitle">OUR PURPOSE</span>

        <h2>Preserving Our Heritage</h2>

        <p>
            Our goal is to create a reliable digital record of our
            community's history, people, traditions and important
            events. By preserving this information, we help ensure
            that future generations can learn about their roots
            and understand their identity.
        </p>
    </div>

</section>

@endsection