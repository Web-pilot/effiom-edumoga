
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h2>Birth Records</h2>
        <p>Manage birth registrations in Effiom Edumoga.</p>
    </div>

    <a href="{{ route('admin.birth-records.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Register Birth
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

    <form action="{{ route('admin.birth-records.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Search by name or person ID..."
        >

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-search"></i> Search
        </button>

        <a href="{{ route('admin.birth-records.index') }}" class="btn btn-secondary">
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
                    <th>Date of Birth</th>
                    <th>Place of Birth</th>
                    <th>Family</th>
                    <th>Registered On</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                @forelse($birthRecords as $record)

                    <tr>
                        <td>{{ $loop->iteration + ($birthRecords->currentPage() - 1) * $birthRecords->perPage() }}</td>

                        <td>{{ $record->person->person_id }}</td>

                        <td>{{ $record->person->full_name }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($record->date_of_birth)->format('d M Y') }}
                        </td>

                        <td>{{ $record->place_of_birth ?? 'Not provided' }}</td>

                        <td>
                            {{ $record->person->family?->family_name ?? 'Not assigned' }}
                        </td>

                        <td>{{ $record->created_at->format('d M Y') }}</td>

                        <td>
                            <div class="action-buttons">

                                <a href="{{ route('admin.birth-records.show', $record->id) }}"
                                   class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i>
                                    View
                                </a>

                                <a href="{{ route('admin.birth-records.edit', $record->id) }}"
                                   class="btn btn-warning btn-sm">
                                    <i class="fas fa-edit"></i>
                                    Edit
                                </a>

                                <form action="{{ route('admin.birth-records.destroy', $record->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this birth record?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
                                        Del
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            No birth records found.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>

    <div class="pagination">
        {{ $birthRecords->links() }}
    </div>

</div>

@endsection
