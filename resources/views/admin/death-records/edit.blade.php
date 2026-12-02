
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Death Record</h2>
        <p>Update the death registration information.</p>
    </div>

    <a href="{{ route('admin.death-records.index') }}" class="btn btn-secondary">
        Back to Death Records
    </a>
</div>

<div class="content-card">

    @if ($errors->any())
        <div class="alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.death-records.update', $deathRecord->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label for="person_id">Select Person *</label>

                <select name="person_id" id="person_id" required>

                    @foreach($people as $person)
                        <option value="{{ $person->id }}"
                            {{ old('person_id', $deathRecord->person_id) == $person->id ? 'selected' : '' }}>

                            {{ $person->full_name }}
                            ({{ $person->person_id }})

                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="date_of_death">Date of Death *</label>

                <input
                    type="date"
                    name="date_of_death"
                    id="date_of_death"
                    value="{{ old('date_of_death', $deathRecord->date_of_death->format('Y-m-d')) }}"
                    max="{{ now()->toDateString() }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="place_of_death">Place of Death</label>

                <input
                    type="text"
                    name="place_of_death"
                    id="place_of_death"
                    value="{{ old('place_of_death', $deathRecord->place_of_death) }}"
                >
            </div>

            <div class="form-group">
                <label for="cause_of_death">Cause of Death</label>

                <input
                    type="text"
                    name="cause_of_death"
                    id="cause_of_death"
                    value="{{ old('cause_of_death', $deathRecord->cause_of_death) }}"
                >
            </div>

            <div class="form-group">
                <label for="burial_date">Date of Burial</label>

                <input
                    type="date"
                    name="burial_date"
                    id="burial_date"
                    value="{{ old('burial_date', $deathRecord->burial_date?->format('Y-m-d')) }}"
                >
            </div>

            <div class="form-group">
                <label for="burial_location">Burial Location</label>

                <input
                    type="text"
                    name="burial_location"
                    id="burial_location"
                    value="{{ old('burial_location', $deathRecord->burial_location) }}"
                >
            </div>

            <div class="form-group">
                <label for="death_certificate_number">Death Certificate Number</label>

                <input
                    type="text"
                    name="death_certificate_number"
                    id="death_certificate_number"
                    value="{{ old('death_certificate_number', $deathRecord->death_certificate_number) }}"
                >
            </div>

            <div class="form-group full-width">
                <label for="notes">Additional Notes</label>

                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                >{{ old('notes', $deathRecord->notes) }}</textarea>
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                Update Death Record
            </button>

            <a href="{{ route('admin.death-records.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
