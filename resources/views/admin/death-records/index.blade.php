
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Death Records</h2>
        <p>Manage death registrations in Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.death-records.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Register Death
    </a>
</div>

@if(session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="content-card">

    <form action="{{ route('admin.death-records.index') }}"
          method="GET"
          class="search-form">

        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by name or person ID..."
        >

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('admin.death-records.index') }}"
           class="btn btn-secondary">
            Reset
        </a>

    </form>

    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>#</th>
                    <th>Person ID</th>
                    <th>Full Name</th>
                    <th>Date of Death</th>
                    <th>Place of Death</th>
                    <th>Family</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($deathRecords as $record)

                    <tr>

                        <td>
                            {{ $loop->iteration + ($deathRecords->currentPage() - 1) * $deathRecords->perPage() }}
                        </td>

                        <td>
                            {{ $record->person->person_id }}
                        </td>

                        <td>
                            {{ $record->person->full_name }}
                        </td>

                        <td>
                            {{ $record->date_of_death->format('d M Y') }}
                        </td>

                        <td>
                            {{ $record->place_of_death ?? 'Not provided' }}
                        </td>

                        <td>
                            {{ $record->person->family?->family_name ?? 'Not assigned' }}
                        </td>

                        <td>
                            {{ $record->created_at->format('d M Y') }}
                        </td>

                        <td>

                            <div class="action-buttons">

                                <a href="{{ route('admin.death-records.show', $record->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>

                                <a href="{{ route('admin.death-records.edit', $record->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('admin.death-records.destroy', $record->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this death record?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Del
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            No death records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="pagination">
        {{ $deathRecords->links() }}
    </div>

</div>

@endsection
