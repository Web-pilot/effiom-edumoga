
@extends('admin.layouts.app')

@section('content')

    <div class="page-header">
        <div>
            <h2>Family Details</h2>
            <p>View information about this family.</p>
        </div>

        <div class="action-buttons">
            <a href="{{ route('admin.families.edit', $family->id) }}" class="btn btn-warning">
                <i class="fa-solid fa-pen"></i> Edit Family
            </a>

            <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <div class="content-card">

        <div class="profile-header">
            <div>
                <h2>{{ $family->family_name }}</h2>
                <p>Family Record</p>
            </div>
        </div>

        <div class="profile-grid">

            <div>
                <strong>Family Name</strong>
                <p>{{ $family->family_name }}</p>
            </div>

            <div>
                <strong>Village Group</strong>
                <p>{{ $family->clan->villageGroup->group_name }}</p>
            </div>

            <div>
                <strong>Clan</strong>
                <p>{{ $family->clan->clan_name }}</p>
            </div>

            <div>
                <strong>Compound Name</strong>
                <p>{{ $family->compound_name ?? 'Not provided' }}</p>
            </div>

            <div>
                <strong>Village Area</strong>
                <p>{{ $family->village_area ?? 'Not provided' }}</p>
            </div>

            <div>
                <strong>Number of Members</strong>
                <p>{{ $family->people_count }}</p>
            </div>

            <div>
                <strong>Registered By</strong>
                <p>{{ $family->registeredBy->name ?? 'Unknown' }}</p>
            </div>

            <div>
                <strong>Date Registered</strong>
                <p>{{ $family->created_at->format('d M, Y') }}</p>
            </div>

            <div>
                <strong>Last Updated</strong>
                <p>{{ $family->updated_at->format('d M, Y') }}</p>
            </div>

        </div>

        <div class="description-section">
            <strong>Description</strong>

            <p>
                {{ $family->description ?? 'No description provided.' }}
            </p>
        </div>

    </div>

@endsection
