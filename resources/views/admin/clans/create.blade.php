
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Register New Clan</h2>
        <p>Add a clan to its appropriate village group.</p>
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

    <form action="{{ route('admin.clans.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Clan Name *</label>

            <input
                type="text"
                name="clan_name"
                value="{{ old('clan_name') }}"
                placeholder="Enter clan name"
                required
            >
        </div>

        <div class="form-group">
            <label>Village Group *</label>

            <select name="village_group_id" required>

                <option value="">Select Village Group</option>

                @foreach($groups as $group)
                    <option value="{{ $group->id }}"
                        @selected(old('village_group_id') == $group->id)>
                        {{ $group->group_name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="form-group">
            <label>Description</label>

            <textarea
                name="description"
                rows="5"
                placeholder="Enter information about this clan..."
            >{{ old('description') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            Register Clan
        </button>

    </form>

</div>

@endsection
