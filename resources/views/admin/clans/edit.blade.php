
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Edit Clan</h2>
        <p>Update {{ $clan->clan_name }} information.</p>
    </div>

    <a href="{{ route('admin.clans.index') }}" class="btn btn-secondary">
        Back to Clans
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

    <form action="{{ route('admin.clans.update', $clan) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Clan Name *</label>

            <input
                type="text"
                name="clan_name"
                value="{{ old('clan_name', $clan->clan_name) }}"
                required
            >
        </div>

        <div class="form-group">
            <label>Village Group *</label>

            <select name="village_group_id" required>

                <option value="">Select Village Group</option>

                @foreach($groups as $group)
                    <option value="{{ $group->id }}"
                        @selected(old('village_group_id', $clan->village_group_id) == $group->id)>
                        {{ $group->group_name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Description</label>

            <textarea name="description" rows="5">{{ old('description', $clan->description) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Update Clan
        </button>

    </form>

</div>

@endsection
