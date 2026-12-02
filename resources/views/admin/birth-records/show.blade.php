
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Birth Record Details</h2>
        <p>View complete birth registration information.</p>
    </div>

    <div>
        <a href="{{ route('admin.birth-records.edit', $birthRecord->id) }}"
           class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Record
        </a>

        <a href="{{ route('admin.birth-records.index') }}"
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
            {{ $birthRecord->person->person_id }}
        </div>

        <div class="profile-item">
            <strong>Full Name:</strong>
            {{ $birthRecord->person->full_name }}
        </div>

        <div class="profile-item">
            <strong>Gender:</strong>
            {{ $birthRecord->person->gender }}
        </div>

        <div class="profile-item">
            <strong>Family Name:</strong>
            {{ $birthRecord->person->family?->family_name ?? 'Not assigned' }}
        </div>

        <div class="profile-item">
            <strong>Clan:</strong>
            {{ $birthRecord->person->family?->clan?->clan_name ?? 'Not assigned' }}
        </div>

        <div class="profile-item">
            <strong>Village Group:</strong>
            {{ $birthRecord->person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}
        </div>

    </div>

    <hr>

    <h3>Birth Information</h3>

    <div class="profile-grid">

        <div class="profile-item">
            <strong>Date of Birth:</strong>
            {{ \Carbon\Carbon::parse($birthRecord->date_of_birth)->format('d F Y') }}
        </div>

        <div class="profile-item">
            <strong>Place of Birth:</strong>
            {{ $birthRecord->place_of_birth ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Father's Name:</strong>
            {{ $birthRecord->father_name ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Mother's Name:</strong>
            {{ $birthRecord->mother_name ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Birth Certificate Number:</strong>
            {{ $birthRecord->birth_certificate_number ?? 'Not provided' }}
        </div>

        <div class="profile-item">
            <strong>Registered By:</strong>
            {{ $birthRecord->registeredBy->name ?? 'Unknown' }}
        </div>

        <div class="profile-item">
            <strong>Registration Date:</strong>
            {{ $birthRecord->created_at->format('d F Y') }}
        </div>

    </div>

    <hr>

    <h3>Additional Notes</h3>

    <p>
        {{ $birthRecord->notes ?? 'No additional notes.' }}
    </p>

</div>

@endsection
