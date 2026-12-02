
@extends('admin.layouts.app')

@section('content')

    <div class="page-header">
        <div>
            <h2>Edit Family</h2>
            <p>Update the information for {{ $family->family_name }}.</p>
        </div>

        <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="content-card">

        <form action="{{ route('admin.families.update', $family->id) }}" method="POST">

            @csrf
            @method('PUT')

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
                        value="{{ old('family_name', $family->family_name) }}"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Select Clan <span>*</span></label>

                    <select name="clan_id" required>
                        <option value="">Choose a clan</option>

                        @foreach($clans as $clan)
                            <option
                                value="{{ $clan->id }}"
                                {{ old('clan_id', $family->clan_id) == $clan->id ? 'selected' : '' }}
                            >
                                {{ $clan->clan_name }} — {{ $clan->villageGroup->group_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Compound Name</label>

                    <input
                        type="text"
                        name="compound_name"
                        value="{{ old('compound_name', $family->compound_name) }}"
                        placeholder="Enter compound name"
                    >
                </div>

                <div class="form-group">
                    <label>Village Area</label>

                    <input
                        type="text"
                        name="village_area"
                        value="{{ old('village_area', $family->village_area) }}"
                        placeholder="Enter village area"
                    >
                </div>

                <div class="form-group full-width">
                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="4"
                        placeholder="Additional information about this family"
                    >{{ old('description', $family->description) }}</textarea>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-save"></i> Update Family
                </button>

                <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
