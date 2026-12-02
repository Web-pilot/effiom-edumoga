
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Person</h2>
        <p>Update the information for {{ $person->full_name }}.</p>
    </div>

    <a href="{{ route('admin.people.index') }}" class="btn btn-secondary">
        Back to People
    </a>
</div>

<div class="content-card">

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.people.update', $person) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="form-grid">

            <div class="form-group">
                <label>First Name *</label>
                <input type="text" name="first_name"
                       value="{{ old('first_name', $person->first_name) }}" required>
            </div>

            <div class="form-group">
                <label>Middle Name</label>
                <input type="text" name="middle_name"
                       value="{{ old('middle_name', $person->middle_name) }}">
            </div>

            <div class="form-group">
                <label>Last Name *</label>
                <input type="text" name="last_name"
                       value="{{ old('last_name', $person->last_name) }}" required>
            </div>

            <div class="form-group">
                <label>Gender *</label>
                <select name="gender" required>
                    <option value="">Select Gender</option>
                    @foreach(['Male', 'Female'] as $gender)
                        <option value="{{ $gender }}"
                            @selected(old('gender', $person->gender) == $gender)>
                            {{ $gender }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth"
                       value="{{ old('date_of_birth', $person->date_of_birth) }}">
            </div>

          
            <div class="form-group">
                <label>Select Family <span>*</span></label>

                <select name="family_id" required>
                    <option value="">Choose a family</option>

                    @foreach($families as $family)
                        <option
                            value="{{ $family->id }}"
                            {{ old('family_id', $person->family_id) == $family->id ? 'selected' : '' }}
                        >
                            {{ $family->family_name }}
                            — {{ $family->clan->clan_name }}
                            — {{ $family->clan->villageGroup->group_name }}
                        </option>
                    @endforeach
                </select>

                @error('family_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>


           <div class="form-group">
    <label for="father_id">Father</label>

    <select name="father_id" id="father_id">
        <option value="">Select Father (Optional)</option>

        @foreach ($people as $parent)
            <option value="{{ $parent->id }}"
                {{ old('father_id', $person->father_id) == $parent->id ? 'selected' : '' }}>
                {{ $parent->full_name }} ({{ $parent->person_id }})
            </option>
        @endforeach
    </select>
</div>

    <div class="form-group">
    <label for="mother_id">Mother</label>

    <select name="mother_id" id="mother_id">
        <option value="">Select Mother (Optional)</option>

        @foreach ($people as $parent)
            <option value="{{ $parent->id }}"
                {{ old('mother_id', $person->mother_id) == $parent->id ? 'selected' : '' }}>
                {{ $parent->full_name }} ({{ $parent->person_id }})
            </option>
        @endforeach
    </select>
</div>

            <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone"
                       value="{{ old('phone', $person->phone) }}">
            </div>

            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address"
                       value="{{ old('address', $person->address) }}">
            </div>

            <div class="form-group">
                <label>Genotype</label>
                <select name="genotype">
                    <option value="">Select Genotype</option>
                    @foreach(['AA', 'AS', 'SS', 'AC', 'SC', 'CC'] as $genotype)
                        <option value="{{ $genotype }}"
                            @selected(old('genotype', $person->genotype) == $genotype)>
                            {{ $genotype }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Blood Group</label>
                <select name="blood_group">
                    <option value="">Select Blood Group</option>
                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                        <option value="{{ $group }}"
                            @selected(old('blood_group', $person->blood_group) == $group)>
                            {{ $group }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Profile Photo</label>

                @if($person->photo)
                    <div>
                        <img src="{{ asset('storage/' . $person->photo) }}"
                             alt="Current profile photo"
                             class="table-avatar">
                    </div>
                @endif

                <input type="file" name="photo" accept="image/*">
                <small>Leave empty to keep the current photo.</small>
            </div>

        </div>

        <div class="form-group">
            <label>Additional Notes</label>
            <textarea name="notes" rows="4">{{ old('notes', $person->notes) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Person
        </button>

    </form>

</div>

@endsection
