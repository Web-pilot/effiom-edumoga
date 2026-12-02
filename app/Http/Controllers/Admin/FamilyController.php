<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\Clan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FamilyController extends Controller
{
    public function index(Request $request)
    {
        $families = Family::with(['clan.villageGroup'])
            ->withCount('people')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('family_name', 'like', "%{$search}%")
                        ->orWhereHas('clan', function ($clanQuery) use ($search) {
                            $clanQuery->where('clan_name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.families.index', compact('families'));
    }

    public function create()
    {
        $clans = Clan::with('villageGroup')
            ->orderBy('clan_name')
            ->get();

        return view('admin.families.create', compact('clans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'clan_id' => 'required|exists:clans,id',
            'compound_name' => 'nullable|string|max:255',
            'village_area' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $request->validate([
            'family_name' => [
                Rule::unique('families', 'family_name')
                    ->where('clan_id', $request->clan_id),
            ],
        ]);

        $validated['registered_by'] = Auth::id();

        Family::create($validated);

        return redirect()
            ->route('admin.families.index')
            ->with('success', 'Family registered successfully.');
    }

    public function show(Family $family)
    {
        $family->load(['clan.villageGroup', 'registeredBy']);
        $family->loadCount('people');

        return view('admin.families.show', compact('family'));
    }

    public function edit(Family $family)
    {
        $clans = Clan::with('villageGroup')
            ->orderBy('clan_name')
            ->get();

        return view('admin.families.edit', compact('family', 'clans'));
    }

    public function update(Request $request, Family $family)
    {
        $validated = $request->validate([
            'family_name' => 'required|string|max:255',
            'clan_id' => 'required|exists:clans,id',
            'compound_name' => 'nullable|string|max:255',
            'village_area' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $request->validate([
            'family_name' => [
                Rule::unique('families', 'family_name')
                    ->where('clan_id', $request->clan_id)
                    ->ignore($family->id),
            ],
        ]);

        $family->update($validated);

        return redirect()
            ->route('admin.families.index')
            ->with('success', 'Family updated successfully.');
    }

    public function destroy(Family $family)
{
    if ($family->people()->exists()) {
        return redirect()
            ->route('admin.families.index')
            ->with('error', 'This family cannot be deleted because it has registered members.');
    }

    $family->delete();

    return redirect()
        ->route('admin.families.index')
        ->with('success', 'Family deleted successfully.');
}
}
