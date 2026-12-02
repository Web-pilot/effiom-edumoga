
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>People Management</h2>
        <p>Manage registered members of Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.people.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> Add New Person
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.people.index') }}" method="GET" class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search by name, ID or family..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-search"></i> Search
        </button>

        <a href="{{ route('admin.people.index') }}" class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Person ID</th>
                    <th>Full Name</th>
                    <th>Gender</th>
                   <th>Family</th>
                    <th>Clan</th>
                    <th>Village Group</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($people as $person)
                    <tr>
                        <td>
                            @if($person->photo)
                                <img
                                    src="{{ asset('storage/' . $person->photo) }}"
                                    alt="Profile photo"
                                    class="table-avatar"
                                >
                            @else
                                <i class="fa-solid fa-user-circle fa-2x"></i>
                            @endif
                        </td>

                        <td>{{ $person->person_id }}</td>

                        <td>{{ $person->full_name }}</td>

                        <td>{{ $person->gender }}</td>

                        <td>
    {{ $person->family?->family_name ?? 'Not assigned' }}
</td>

<td>
    {{ $person->family?->clan?->clan_name ?? 'Not assigned' }}
</td>

<td>
    {{ $person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}
</td>

                        <td>{{ $person->phone ?? 'Not provided' }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.people.show', $person) }}"
                                   class="btn btn-info">
                                    View
                                </a>

                                <a href="{{ route('admin.people.edit', $person) }}"
                                   class="btn btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('admin.people.destroy', $person) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this record?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Delete
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No people records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $people->links() }}
    </div>

</div>

@endsection
