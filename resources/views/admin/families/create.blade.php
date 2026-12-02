
@extends('admin.layouts.app')

@section('content')

    <div class="page-header">
        <div>
            <h2>Register Family</h2>
            <p>Add a new family to its corresponding clan.</p>
        </div>

        <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="content-card">

        <form action="{{ route('admin.families.store') }}" method="POST">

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
            <div class="form-grid">

                <div class="form-group">
                    <label>Family Name <span>*</span></label>

                    <input
                        type="text"
                        name="family_name"
                        value="{{ old('family_name') }}"
                        placeholder="Enter family name"
                        required
                    >

                    @error('family_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Select Clan <span>*</span></label>

                    <select name="clan_id" required>
                        <option value="">Choose a clan</option>

                        @foreach($clans as $clan)
                            <option
                                value="{{ $clan->id }}"
                                {{ old('clan_id') == $clan->id ? 'selected' : '' }}
                            >
                                {{ $clan->clan_name }} — {{ $clan->villageGroup->group_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('clan_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Compound Name</label>

                    <input
                        type="text"
                        name="compound_name"
                        value="{{ old('compound_name') }}"
                        placeholder="Enter compound name"
                    >

                    @error('compound_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Village Area</label>

                    <input
                        type="text"
                        name="village_area"
                        value="{{ old('village_area') }}"
                        placeholder="Enter village area"
                    >

                    @error('village_area')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group full-width">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Additional information about this family"
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Register Family
                </button>

                <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
