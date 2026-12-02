<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeathRecord;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DeathRecordController extends Controller
{
    // Display all death records
    public function index(Request $request)
    {
        $deathRecords = DeathRecord::with([
            'person.family.clan.villageGroup'
        ])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('person', function ($personQuery) use ($search) {
                    $personQuery->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('person_id', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.death-records.index', compact('deathRecords'));
    }

    // Show death registration form
    public function create()
    {
        $people = Person::orderBy('first_name')->get();

        return view('admin.death-records.create', compact('people'));
    }

    // Save a new death record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => [
                'required',
                'exists:people,id',
                Rule::unique('death_records', 'person_id'),
            ],
            'date_of_death' => 'required|date|before_or_equal:today',
            'place_of_death' => 'nullable|string|max:255',
            'cause_of_death' => 'nullable|string|max:255',
            'burial_date' => 'nullable|date|after_or_equal:date_of_death',
            'burial_location' => 'nullable|string|max:255',
            'death_certificate_number' => 'nullable|string|max:255|unique:death_records,death_certificate_number',
            'notes' => 'nullable|string',
        ]);

        $validated['registered_by'] = Auth::id();

        DeathRecord::create($validated);

        return redirect()
            ->route('admin.death-records.index')
            ->with('success', 'Death record registered successfully.');
    }

    // Display one death record
    public function show(DeathRecord $deathRecord)
    {
        $deathRecord->load([
            'person.family.clan.villageGroup',
            'registeredBy'
        ]);

        return view('admin.death-records.show', compact('deathRecord'));
    }

    // Show edit form
    public function edit(DeathRecord $deathRecord)
    {
        $people = Person::orderBy('first_name')->get();

        return view('admin.death-records.edit', compact('deathRecord', 'people'));
    }

    // Update a death record
    public function update(Request $request, DeathRecord $deathRecord)
    {
        $validated = $request->validate([
            'person_id' => [
                'required',
                'exists:people,id',
                Rule::unique('death_records', 'person_id')
                    ->ignore($deathRecord->id),
            ],
            'date_of_death' => 'required|date|before_or_equal:today',
            'place_of_death' => 'nullable|string|max:255',
            'cause_of_death' => 'nullable|string|max:255',
            'burial_date' => 'nullable|date|after_or_equal:date_of_death',
            'burial_location' => 'nullable|string|max:255',
            'death_certificate_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('death_records', 'death_certificate_number')
                    ->ignore($deathRecord->id),
            ],
            'notes' => 'nullable|string',
        ]);

        $deathRecord->update($validated);

        return redirect()
            ->route('admin.death-records.index')
            ->with('success', 'Death record updated successfully.');
    }

    // Delete a death record
    public function destroy(DeathRecord $deathRecord)
    {
        $deathRecord->delete();

        return redirect()
            ->route('admin.death-records.index')
            ->with('success', 'Death record deleted successfully.');
    }
}
