<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Person;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class PersonController extends Controller
{
     public function index(Request $request){
    $people = Person::with([
    'family.clan.villageGroup'
    ])
    ->when($request->search, function ($query, $search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('person_id', 'like', "%{$search}%")
                  ->orWhere('family_name', 'like', "%{$search}%");
            });
        })
        ->when($request->gender, function ($query, $gender) {
            $query->where('gender', $gender);
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.people.index', compact('people'));
    } 
    public function create(){
     
    $people = Person::orderBy('first_name')->get();

    $families = Family::with('clan.villageGroup')
        ->orderBy('family_name')
        ->get();

     return view('admin.people.create', compact('families', 'people'));

    }  

    public function store(Request $request){
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'notes' => 'nullable|string',
            'genotype' => 'nullable|in:AA,AS,SS,AC,SC,CC',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'family_id' => 'required|exists:families,id',
            'father_id' => 'nullable|exists:people,id',
            'mother_id' => 'nullable|exists:people,id',
        ]);

        $family = Family::findOrFail($validated['family_id']);

        $validated['family_name'] = $family->family_name;
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('people', 'public');
        }

        $validated['person_id'] = 'EEF-' . Str::upper(Str::random(8));
        $validated['registered_by'] = Auth::id();

        Person::create($validated);

        return redirect()
            ->route('admin.people.index')
            ->with('success', 'Person registered successfully!');
    }

        public function show(Person $person)
{
    $person->load([
        'family.clan.villageGroup',
        'registeredBy'
    ]);

    return view('admin.people.show', compact('person'));
}

   public function edit(Person $person)
{
    $families = Family::with('clan.villageGroup')
        ->orderBy('family_name')
        ->get();

    $people = Person::where('id', '!=', $person->id)
        ->orderBy('first_name')
        ->get();

    return view('admin.people.edit', compact('person', 'families', 'people'));
}

    public function update(Request $request, Person $person)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'date_of_birth' => 'nullable|date|before_or_equal:today',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'notes' => 'nullable|string',
            'genotype' => 'required|in:AA,AS,SS,AC,SC,CC',
            'blood_group' => 'required|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'family_id' => 'required|exists:families,id',
            'father_id' => 'nullable|exists:people,id|not_in:' . $person->id,
            'mother_id' => 'nullable|exists:people,id|not_in:' . $person->id,

        ]);

       $family = Family::findOrFail($validated['family_id']);

        $validated['family_name'] = $family->family_name;
        if ($request->hasFile('photo')) {

            if ($person->photo) {
                Storage::disk('public')->delete($person->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('people', 'public');
        }

        $person->update($validated);

        return redirect()
            ->route('admin.people.index')
            ->with('success', 'Person updated successfully!');
    }

    public function destroy(Person $person)
{
    if ($person->photo) {
        Storage::disk('public')->delete($person->photo);
    }

    $person->delete();

    return redirect()
        ->route('admin.people.index')
        ->with('success', 'Person deleted successfully!');
}
}