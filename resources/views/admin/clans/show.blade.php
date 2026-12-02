
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Clan Details</h2>
        <p>View information about this clan.</p>
    </div>

    <div class="action-buttons">

        <a href="{{ route('admin.clans.edit', $clan) }}"
           class="btn btn-warning">
            Edit Clan
        </a>

        <a href="{{ route('admin.clans.index') }}"
           class="btn btn-secondary">
            Back
        </a>

    </div>
</div>

<div class="content-card">

    <div class="profile-header">

        <i class="fa-solid fa-people-group profile-placeholder"></i>

        <div>
            <h2>{{ $clan->clan_name }}</h2>

            <p>
                {{ $clan->villageGroup->group_name }}
            </p>
        </div>

    </div>

    <hr>

    <h3>Clan Information</h3>

    <div class="profile-grid">

        <div>
            <strong>Clan Name</strong>
            <p>{{ $clan->clan_name }}</p>
        </div>

        <div>
            <strong>Village Group</strong>
            <p>{{ $clan->villageGroup->group_name }}</p>
        </div>

        <div>
            <strong>Date Registered</strong>
            <p>{{ $clan->created_at->format('d M Y') }}</p>
        </div>

        <div>
            <strong>Last Updated</strong>
            <p>{{ $clan->updated_at->format('d M Y') }}</p>
        </div>

        <div>
            <strong>Registered By</strong>
            <p>{{ $clan->registeredBy->name ?? 'Unknown' }}</p>
        </div>

    </div>

    <hr>

    <h3>Description</h3>

    <p>
        {{ $clan->description ?? 'No description available.' }}
    </p>

</div>

@endsection
