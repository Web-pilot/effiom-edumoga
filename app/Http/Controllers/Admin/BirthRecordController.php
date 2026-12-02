<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BirthRecord;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BirthRecordController extends Controller
{
    // Display all birth records
    public function index(Request $request)
    {
        $birthRecords = BirthRecord::with(['person.family.clan.villageGroup'])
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

        return view('admin.birth-records.index', compact('birthRecords'));
    }

    // Show birth registration form
    public function create()
    {
        $people = Person::orderBy('first_name')->get();

        return view('admin.birth-records.create', compact('people'));
    }

    // Save a new birth record
    public function store(Request $request)
    {
        $validated = $request->validate([
            'person_id' => [
                'required',
                'exists:people,id',
                Rule::unique('birth_records', 'person_id'),
            ],
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'birth_certificate_number' => 'nullable|string|max:255|unique:birth_records,birth_certificate_number',
            'notes' => 'nullable|string',
        ]);

        $validated['registered_by'] = Auth::id();

        BirthRecord::create($validated);

        return redirect()
            ->route('admin.birth-records.index')
            ->with('success', 'Birth record registered successfully.');
    }

    // Display one birth record
    public function show(BirthRecord $birthRecord)
    {
        $birthRecord->load([
            'person.family.clan.villageGroup',
            'registeredBy'
        ]);

        return view('admin.birth-records.show', compact('birthRecord'));
    }

    // Show edit form
    public function edit(BirthRecord $birthRecord)
    {
        $people = Person::orderBy('first_name')->get();

        return view('admin.birth-records.edit', compact('birthRecord', 'people'));
    }

    // Update a birth record
    public function update(Request $request, BirthRecord $birthRecord)
    {
        $validated = $request->validate([
            'person_id' => [
                'required',
                'exists:people,id',
                Rule::unique('birth_records', 'person_id')
                    ->ignore($birthRecord->id),
            ],
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'birth_certificate_number' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('birth_records', 'birth_certificate_number')
                    ->ignore($birthRecord->id),
            ],
            'notes' => 'nullable|string',
        ]);

        $birthRecord->update($validated);

        return redirect()
            ->route('admin.birth-records.index')
            ->with('success', 'Birth record updated successfully.');
    }

    // Delete a birth record
    public function destroy(BirthRecord $birthRecord)
    {
        $birthRecord->delete();

        return redirect()
            ->route('admin.birth-records.index')
            ->with('success', 'Birth record deleted successfully.');
    }
}
