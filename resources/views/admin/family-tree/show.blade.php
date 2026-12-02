
@extends('admin.layouts.app')

@section('content')

<div class="page-header">
    <div>
        <h1>Family Tree</h1>
        <p>Multiple generations of {{ $person->full_name }}</p>
    </div>

    <a href="{{ route('admin.family-tree.index') }}"
       class="btn btn-warning">
        Back to Directory
    </a>
</div>

<div class="content-card">

    {{-- GRANDPARENTS --}}

    <h2 class="tree-section-title">Grandparents</h2>

    <div class="tree-grid">

        @foreach ([
            'Paternal Grandfather' => $person->father?->father,
            'Paternal Grandmother' => $person->father?->mother,
            'Maternal Grandfather' => $person->mother?->father,
            'Maternal Grandmother' => $person->mother?->mother,
        ] as $label => $grandparent)

            <div class="tree-person">
                <span class="tree-label">{{ $label }}</span>

                @if ($grandparent)
                    <h3>{{ $grandparent->full_name }}</h3>
                    <p>{{ $grandparent->person_id }}</p>
                @else
                    <p>Not recorded</p>
                @endif
            </div>

        @endforeach

    </div>

    {{-- PARENTS --}}

    <h2 class="tree-section-title">Parents</h2>

    <div class="tree-grid">

        <div class="tree-person">
            <span class="tree-label">Father</span>

            <h3>{{ $person->father?->full_name ?? 'Not recorded' }}</h3>
        </div>

        <div class="tree-person">
            <span class="tree-label">Mother</span>

            <h3>{{ $person->mother?->full_name ?? 'Not recorded' }}</h3>
        </div>

    </div>

    {{-- SELECTED PERSON --}}

    <h2 class="tree-section-title">Individual</h2>

    <div class="tree-person tree-person-main">

        <span class="tree-label">Selected Person</span>

        <h3>{{ $person->full_name }}</h3>

        <p>Person ID: {{ $person->person_id }}</p>
        <p>Family: {{ $person->family?->family_name ?? 'Not assigned' }}</p>
        <p>Clan: {{ $person->family?->clan?->clan_name ?? 'Not assigned' }}</p>
        <p>Village Group: {{ $person->family?->clan?->villageGroup?->group_name ?? 'Not assigned' }}</p>

    </div>

    {{-- CHILDREN AND GRANDCHILDREN --}}

    <h2 class="tree-section-title">Children and Grandchildren</h2>

    <div class="tree-grid">

        @forelse ($children as $child)

            <div class="tree-person">

                <span class="tree-label">Child</span>

                <h3>{{ $child->full_name }}</h3>
                <p>{{ $child->person_id }}</p>

                <a href="{{ route('admin.family-tree.show', $child->id) }}">
                    View Family Tree
                </a>

                <div class="tree-grandchildren">

                    <strong>Grandchildren</strong>

                    @forelse ($child->treeChildren as $grandchild)

                        <div class="tree-child">
                            {{ $grandchild->full_name }}
                            <p>{{ $grandchild->person_id }}</p>
                        </div>

                    @empty

                        <p>No grandchildren recorded.</p>

                    @endforelse

                </div>

            </div>

        @empty

            <p>No children recorded.</p>

        @endforelse

    </div>

</div>

@endsection
