<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use Illuminate\Http\Request;

class FamilyTreeController extends Controller
{
    public function index(Request $request)
    {
        $people = Person::with('family.clan.villageGroup')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('first_name', 'like', "%{$search}%")
                        ->orWhere('last_name', 'like', "%{$search}%")
                        ->orWhere('person_id', 'like', "%{$search}%");
                });
            })
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.family-tree.index', compact('people'));
    }

   
public function show(Person $person)
{
    $person->load([
        'father.father',
        'father.mother',
        'mother.father',
        'mother.mother',

        'childrenAsFather.childrenAsFather',
        'childrenAsFather.childrenAsMother',
        'childrenAsMother.childrenAsFather',
        'childrenAsMother.childrenAsMother',

        'family.clan.villageGroup',
    ]);

    // Combine children recorded under either parent relationship.
    $children = $person->childrenAsFather
        ->merge($person->childrenAsMother)
        ->unique('id')
        ->values();

    // Get grandchildren for each child.
    foreach ($children as $child) {
        $child->treeChildren = $child->childrenAsFather
            ->merge($child->childrenAsMother)
            ->unique('id')
            ->values();
    }

    return view('admin.family-tree.show', compact(
        'person',
        'children'
    ));
}

}
