
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Register Birth</h2>
        <p>Register a birth record for a person in Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.birth-records.index') }}" class="btn btn-secondary">
        Back to Birth Records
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

    <form action="{{ route('admin.birth-records.store') }}" method="POST">
        @csrf

        <div class="form-grid">

            <div class="form-group">
                <label for="person_id">Select Person *</label>

                <select name="person_id" id="person_id" required>
                    <option value="">-- Select Person --</option>

                    @foreach ($people as $person)
                        <option value="{{ $person->id }}"
                            {{ old('person_id') == $person->id ? 'selected' : '' }}>
                            {{ $person->first_name }}
                            {{ $person->middle_name }}
                            {{ $person->last_name }}
                            ({{ $person->person_id }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth *</label>
                <input
                    type="date"
                    name="date_of_birth"
                    id="date_of_birth"
                    value="{{ old('date_of_birth') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="place_of_birth">Place of Birth</label>
                <input
                    type="text"
                    name="place_of_birth"
                    id="place_of_birth"
                    value="{{ old('place_of_birth') }}"
                    placeholder="Enter place of birth"
                >
            </div>

            <div class="form-group">
                <label for="father_name">Father's Full Name</label>
                <input
                    type="text"
                    name="father_name"
                    id="father_name"
                    value="{{ old('father_name') }}"
                    placeholder="Enter father's name"
                >
            </div>

            <div class="form-group">
                <label for="mother_name">Mother's Full Name</label>
                <input
                    type="text"
                    name="mother_name"
                    id="mother_name"
                    value="{{ old('mother_name') }}"
                    placeholder="Enter mother's name"
                >
            </div>

            <div class="form-group">
                <label for="birth_certificate_number">Birth Certificate Number</label>
                <input
                    type="text"
                    name="birth_certificate_number"
                    id="birth_certificate_number"
                    value="{{ old('birth_certificate_number') }}"
                    placeholder="Enter certificate number"
                >
            </div>

            <div class="form-group full-width">
                <label for="notes">Additional Notes</label>
                <textarea
                    name="notes"
                    id="notes"
                    rows="4"
                    placeholder="Enter additional information"
                >{{ old('notes') }}</textarea>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Register Birth
            </button>

            <a href="{{ route('admin.birth-records.index') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
