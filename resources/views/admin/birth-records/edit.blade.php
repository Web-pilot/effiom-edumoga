
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Birth Record</h2>
        <p>Update the birth registration information.</p>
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

    <form action="{{ route('admin.birth-records.update', $birthRecord->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label for="person_id">Select Person *</label>

                <select name="person_id" id="person_id" required>

                    @foreach($people as $person)
                        <option value="{{ $person->id }}"
                            {{ old('person_id', $birthRecord->person_id) == $person->id ? 'selected' : '' }}>

                            {{ $person->full_name }}
                            ({{ $person->person_id }})

                        </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="date_of_birth">Date of Birth *</label>

                <input type="date"
                       name="date_of_birth"
                       id="date_of_birth"
                       value="{{ old('date_of_birth', $birthRecord->date_of_birth->format('Y-m-d')) }}"
                       required>
            </div>

            <div class="form-group">
                <label for="place_of_birth">Place of Birth</label>

                <input type="text"
                       name="place_of_birth"
                       id="place_of_birth"
                       value="{{ old('place_of_birth', $birthRecord->place_of_birth) }}">
            </div>

            <div class="form-group">
                <label for="father_name">Father's Full Name</label>

                <input type="text"
                       name="father_name"
                       id="father_name"
                       value="{{ old('father_name', $birthRecord->father_name) }}">
            </div>

            <div class="form-group">
                <label for="mother_name">Mother's Full Name</label>

                <input type="text"
                       name="mother_name"
                       id="mother_name"
                       value="{{ old('mother_name', $birthRecord->mother_name) }}">
            </div>

            <div class="form-group">
                <label for="birth_certificate_number">Birth Certificate Number</label>

                <input type="text"
                       name="birth_certificate_number"
                       id="birth_certificate_number"
                       value="{{ old('birth_certificate_number', $birthRecord->birth_certificate_number) }}">
            </div>

            <div class="form-group full-width">
                <label for="notes">Additional Notes</label>

                <textarea name="notes"
                          id="notes"
                          rows="4">{{ old('notes', $birthRecord->notes) }}</textarea>
            </div>

        </div>

        <div class="form-actions">

            <button type="submit" class="btn btn-primary">
                Update Birth Record
            </button>

            <a href="{{ route('admin.birth-records.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

@endsection
