<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;

class PublicHistoryController extends Controller
{
    // Display all published history articles
    public function index(Request $request)
    {
        $histories = History::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            ->latest('published_at')
            ->paginate(9)
            ->withQueryString();

        $categories = History::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('public.histories.index', compact(
            'histories',
            'categories'
        ));
    }

    // Display one published history article
    public function show(string $slug)
    {
        $history = History::where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('public.histories.show', compact('history'));
    }
}
