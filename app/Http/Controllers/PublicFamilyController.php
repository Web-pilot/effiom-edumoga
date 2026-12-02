<?php

namespace App\Http\Controllers;

use App\Models\Family;
use Illuminate\Http\Request;

class PublicFamilyController extends Controller
{
    public function index(Request $request)
    {
        $families = Family::with('clan.villageGroup')
            ->when($request->search, function ($query, $search) {
                $query->where('family_name', 'like', "%{$search}%")
                    ->orWhereHas('clan', function ($clanQuery) use ($search) {
                        $clanQuery->where('clan_name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('family_name')
            ->paginate(12)
            ->withQueryString();

        return view('public.families.index', compact('families'));
    }
}