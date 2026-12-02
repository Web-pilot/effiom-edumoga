
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Death Record Details</h2>
        <p>View death registration information.</p>
    </div>

    <div>
        <a href="{{ route('admin.death-records.edit', $deathRecord->id) }}"
           class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Record
        </a>

        <a href="{{ route('admin.death-records.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>
</div>

<div class="content-card">

    <h3>Personal Information</h3>

    <div class="profile-grid">

        <div class="profile-item">
            <strong>Person ID:</strong>
            {{ $deathRecord->person->person_id }}
        </div>

        <div class="profile-item">
            <strong>Full Name:</strong>
            {{ $deathRecord->person->full_name }}
        </div>

        <div class="profile-item">
            <strong>Gender:</strong>
            {{ $deathRecord->person->gender }}
        </div>

        <div class="profile-item">
            <strong>Family Name:</strong>
            {{ $deathRecord->person->family?->family_name ?? 'Not assigned' }}
        </div>

        <div class="profile-item">
            <strong>Clan:</strong>
            {{ $deathRecord->person->family?->clan?->clan_name ?? 'Not assigned' }}
        </div>

        <div class="profile-item">
            <strong>Village Group:</strong>
            {{ $deathRecord->person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}
        </div>

    </div>

    <hr>

    <h3>Death Information</h3>

    <div class="profile-grid">

        <div class="profile-item">
            <strong>Date of Death:</strong>
            {{ $deathRecord->date_of_death->format('d F Y') }}
        </div>

        <div class="profile-item">
            <strong>Place of Death:</strong>
            {{ $deathRecord->place_of_death ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Cause of Death:</strong>
            {{ $deathRecord->cause_of_death ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Date of Burial:</strong>
            {{ $deathRecord->burial_date?->format('d F Y') ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Burial Location:</strong>
            {{ $deathRecord->burial_location ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Death Certificate Number:</strong>
            {{ $deathRecord->death_certificate_number ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Registered By:</strong>
            {{ $deathRecord->registeredBy->name ?? 'Unknown' }}
        </div>

        <div class="profile-item">
            <strong>Registration Date:</strong>
            {{ $deathRecord->created_at->format('d F Y') }}
        </div>

    </div>

    <hr>

    <h3>Additional Notes</h3>

    <p>
        {{ $deathRecord->notes ?? 'No additional notes.' }}
    </p>

</div>

@endsection
