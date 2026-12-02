
@extends('admin.layouts.app')

@section('content')

    <div class="page-header">
        <div>
            <h2>Family Management</h2>
            <p>Manage families in Effiom Edumoga.</p>
        </div>

        <a href="{{ route('admin.families.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Register Family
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

        <form action="{{ route('admin.families.index') }}" method="GET" class="search-form">
            <input
                type="text"
                name="search"
                placeholder="Search family or clan..."
                value="{{ request('search') }}"
            >

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-search"></i> Search
            </button>

            @if(request('search'))
                <a href="{{ route('admin.families.index') }}" class="btn btn-secondary">
                    Clear
                </a>
            @endif
        </form>

        <div class="table-responsive">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>S/N</th>
                        <th>Family Name</th>
                        <th>Clan</th>
                        <th>Village Group</th>
                        <th>Members</th>
                        <th>Compound</th>
                        <th>Date Registered</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($families as $family)

                        <tr>
                            <td>{{ $families->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $family->family_name }}</strong>
                            </td>

                            <td>{{ $family->clan->clan_name }}</td>

                            <td>
                                {{ $family->clan->villageGroup->group_name }}
                            </td>

                            <td>
                                {{ $family->people_count }}
                            </td>

                            <td>
                                {{ $family->compound_name ?? 'N/A' }}
                            </td>

                            <td>
                                {{ $family->created_at->format('d M, Y') }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('admin.families.show', $family->id) }}"
                                       class="btn btn-info"
                                       title="View">
                                        <i class="fa-solid fa-eye"></i> view
                                    </a>

                                    <a href="{{ route('admin.families.edit', $family->id) }}"
                                       class="btn btn-warning"
                                       title="Edit">
                                        <i class="fa-solid fa-pen"></i> Edit
                                    </a>

                                    <form action="{{ route('admin.families.destroy', $family->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this family?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="fa-solid fa-trash"></i> Delete
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="text-center">
                                No families registered yet.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="pagination">
            {{ $families->links() }}
        </div>

    </div>

@endsection
