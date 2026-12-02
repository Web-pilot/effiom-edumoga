@extends('admin.layouts.app')

@section('title', 'Register Person')

@section('content')

<div class="page-heading">
    <h1>Register New Person</h1>
    <p>Add a new member to Effiom Edumoga.</p>
</div>

<div class="dashboard-panel">

    <form action="{{ route('admin.people.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
            @if ($errors->any())
                <div class="alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <div class="form-group">
            <label>First Name</label>
            <input type="text" name="first_name"
                   value="{{ old('first_name') }}" required>
            @error('first_name')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Middle Name</label>
            <input type="text" name="middle_name"
                   value="{{ old('middle_name') }}">
        </div>

        <div class="form-group">
            <label>Last Name / Surname</label>
            <input type="text" name="last_name"
                   value="{{ old('last_name') }}" required>
        </div>

        <div class="form-group">
            <label>Gender</label>
            <select name="gender" required>
                <option value="">Select gender</option>
                <option value="Male" @selected(old('gender') == 'Male')>Male</option>
                <option value="Female" @selected(old('gender') == 'Female')>Female</option>
            </select>
        </div>

        <div class="form-group">
            <label>Date of Birth</label>
            <input type="date" name="date_of_birth"
                   value="{{ old('date_of_birth') }}">
        </div>

        <div class="form-group">
    <label>Genotype</label>

    <select name="genotype">
        <option value="">Select Genotype</option>

        @foreach(['AA', 'AS', 'SS', 'AC', 'SC', 'CC'] as $genotype)
            <option value="{{ $genotype }}"
                @selected(old('genotype') == $genotype)>
                {{ $genotype }}
            </option>
        @endforeach
    </select>

    @error('genotype')
        <small class="error">{{ $message }}</small>
    @enderror
</div>


        <div class="form-group">
            <label>Blood Group</label>

            <select name="blood_group">
                <option value="">Select Blood Group</option>

                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $group)
                    <option value="{{ $group }}"
                        @selected(old('blood_group') == $group)>
                        {{ $group }}
                    </option>
                @endforeach
            </select>

            @error('blood_group')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>
            
    <div class="form-group">
        <label>Select Family <span>*</span></label>

        <select name="family_id" required>
            <option value="">Choose a family</option>

            @foreach($families as $family)
                <option
                    value="{{ $family->id }}"
                    {{ old('family_id') == $family->id ? 'selected' : '' }}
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

                @foreach ($people as $person)
                    <option value="{{ $person->id }}">
                        {{ $person->first_name }}
                        {{ $person->middle_name }}
                        {{ $person->last_name }}
                        ({{ $person->person_id }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="mother_id">Mother</label>

            <select name="mother_id" id="mother_id">
                <option value="">Select Mother (Optional)</option>

                @foreach ($people as $person)
                    <option value="{{ $person->id }}">
                        {{ $person->first_name }}
                        {{ $person->middle_name }}
                        {{ $person->last_name }}
                        ({{ $person->person_id }})
                    </option>
                @endforeach
            </select>
        </div>


        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone"
                   value="{{ old('phone') }}">
        </div>

        <div class="form-group">
            <label>Residential Address</label>
            <input type="text" name="address"
                   value="{{ old('address') }}">
        </div>

        <div class="form-group">
            <label>Profile Photograph</label>
            <input type="file" name="photo" accept="image/*">
            @error('photo')
                <small class="error">{{ $message }}</small>
            @enderror
        </div>

        <div class="form-group">
            <label>Additional Notes</label>
            <textarea name="notes">{{ old('notes') }}</textarea>
        </div>

        <button type="submit" class="submit-btn">
            Register Person
        </button>

    </form>

</div>

@endsection