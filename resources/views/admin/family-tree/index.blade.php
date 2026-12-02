
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Family Tree</h1>
        <p>Explore the family relationships of registered people in Effiom Edumoga.</p>
    </div>
</div>

<div class="content-card">

    <form action="{{ route('admin.family-tree.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            placeholder="Search by name or Person ID..."
            value="{{ request('search') }}"
        >

        <button type="submit" class="btn btn-info">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('admin.family-tree.index') }}"
           class="btn btn-warning">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>Person ID</th>
                    <th>Full Name</th>
                    <th>Family</th>
                    <th>Clan</th>
                    <th>Village Group</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($people as $person)

                    <tr>
                        <td>{{ $person->person_id }}</td>

                        <td>
                            {{ $person->full_name }}
                        </td>

                        <td>
                            {{ $person->family?->family_name ?? 'Not assigned' }}
                        </td>

                        <td>
                            {{ $person->family?->clan?->clan_name ?? 'Not assigned' }}
                        </td>

                        <td>
                            {{ $person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}
                        </td>

                        <td>
                            <a href="{{ route('admin.family-tree.show', $person->id) }}"
                               class="btn btn-info btn-sm">
                                <i class="fas fa-sitemap"></i> View Tree
                            </a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center">
                            No registered people found.
                        </td>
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
