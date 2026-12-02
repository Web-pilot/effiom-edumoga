<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Clan;
use App\Models\VillageGroup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ClanController extends Controller
{
    // Display all clans
    public function index(Request $request)
    {
        $clans = Clan::with('villageGroup')
            ->when($request->search, function ($query, $search) {
                $query->where('clan_name', 'like', "%{$search}%")
                    ->orWhereHas('villageGroup', function ($q) use ($search) {
                        $q->where('group_name', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.clans.index', compact('clans'));
    }

    // Display clan registration form
    public function create()
    {
        $groups = VillageGroup::orderBy('group_name')->get();

        return view('admin.clans.create', compact('groups'));
    }

    // Save a new clan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'clan_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clans', 'clan_name')
                    ->where('village_group_id', $request->village_group_id),
            ],
            'village_group_id' => 'required|exists:village_groups,id',
            'description' => 'nullable|string',
        ]);

        $validated['registered_by'] = Auth::id();

        Clan::create($validated);

        return redirect()
            ->route('admin.clans.index')
            ->with('success', 'Clan registered successfully.');
    }

    // Display one clan
    public function show(Clan $clan)
    {
        $clan->load(['villageGroup', 'registeredBy']);

        return view('admin.clans.show', compact('clan'));
    }

    // Display edit form
    public function edit(Clan $clan)
    {
        $groups = VillageGroup::orderBy('group_name')->get();

        return view('admin.clans.edit', compact('clan', 'groups'));
    }

    // Update clan information
    public function update(Request $request, Clan $clan)
    {
        $validated = $request->validate([
            'clan_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('clans', 'clan_name')
                    ->where('village_group_id', $request->village_group_id)
                    ->ignore($clan->id),
            ],
            'village_group_id' => 'required|exists:village_groups,id',
            'description' => 'nullable|string',
        ]);

        $clan->update($validated);

        return redirect()
            ->route('admin.clans.index')
            ->with('success', 'Clan updated successfully.');
    }

    // Delete a clan
    public function destroy(Clan $clan)
    {
        $clan->delete();

        return redirect()
            ->route('admin.clans.index')
            ->with('success', 'Clan deleted successfully.');
    }
}
