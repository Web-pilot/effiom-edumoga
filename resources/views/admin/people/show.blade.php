
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Person Profile</h2>
        <p>Detailed information about this registered individual.</p>
    </div>

    <div>
        <a href="{{ route('admin.people.edit', $person) }}"
           class="btn btn-warning">
            Edit Profile
        </a>

        <a href="{{ route('admin.people.index') }}"
           class="btn btn-secondary">
            Back
        </a>
    </div>
</div>

<div class="content-card">

    <div class="profile-header">

        @if($person->photo)
            <img src="{{ asset('storage/' . $person->photo) }}"
                 alt="Profile photo"
                 class="profile-photo">
        @else
            <i class="fa-solid fa-user-circle profile-placeholder"></i>
        @endif

        <div>
            <h2>{{ $person->full_name }}</h2>
            <p>{{ $person->person_id }}</p>
            <span>{{ $person->family_name }} Family</span>
        </div>

    </div>

    <hr>

    <h3>Personal Information</h3>

    <div class="profile-grid">

        <div>
            <strong>First Name</strong>
            <p>{{ $person->first_name }}</p>
        </div>

        <div>
            <strong>Middle Name</strong>
            <p>{{ $person->middle_name ?? 'Not provided' }}</p>
        </div>

        <div>
            <strong>Last Name</strong>
            <p>{{ $person->last_name }}</p>
        </div>

        <div>
            <strong>Gender</strong>
            <p>{{ $person->gender }}</p>
        </div>

        <div>
            <strong>Date of Birth</strong>
            <p>{{ $person->date_of_birth ?? 'Not provided' }}</p>
        </div>

        <div>
           <div class="profile-item">
    <strong>Family Name:</strong>
    {{ $person->family?->family_name ?? 'Not assigned' }}
</div>

<div class="profile-item">
    <strong>Clan:</strong>
    {{ $person->family?->clan?->clan_name ?? 'Not assigned' }}
</div>

<div class="profile-item">
    <strong>Youth:</strong>
    {{ $person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}
</div>
        </div>

        <div>
            <strong>Phone Number</strong>
            <p>{{ $person->phone ?? 'Not provided' }}</p>
        </div>

        <div>
            <strong>Address</strong>
            <p>{{ $person->address ?? 'Not provided' }}</p>
        </div>

    </div>

    <hr>

    <h3>Medical Information</h3>

    <div class="profile-grid">

        <div>
            <strong>Genotype</strong>
            <p>{{ $person->genotype ?? 'Not provided' }}</p>
        </div>

        <div>
            <strong>Blood Group</strong>
            <p>{{ $person->blood_group ?? 'Not provided' }}</p>
        </div>

    </div>

    <hr>

    <h3>Additional Information</h3>

    <div class="profile-grid">

        <div>
            <strong>Registration Date</strong>
            <p>{{ $person->created_at->format('d M Y') }}</p>
        </div>

        <div>
            <strong>Registered By</strong>
            <p>{{ $person->registeredBy->name ?? 'Unknown' }}</p>
        </div>

    </div>

    <div class="form-group">
        <strong>Additional Notes</strong>
        <p>{{ $person->notes ?? 'No additional notes.' }}</p>
    </div>

</div>

@endsection
