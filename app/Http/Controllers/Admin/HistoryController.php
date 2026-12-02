<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\History;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class HistoryController extends Controller
{
    // Display all history articles
    public function index(Request $request)
    {
        $histories = History::with('registeredBy')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('category', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.histories.index', compact('histories'));
    }

    // Display the registration form
    public function create()
    {
        return view('admin.histories.create');
    }

    // Save a new history article
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        // Generate a unique slug
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;

        while (History::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;

        // Upload featured image
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('histories', 'public');
        }

        $validated['registered_by'] = Auth::id();

        $validated['published_at'] =
            $validated['status'] === 'published' ? now() : null;

        History::create($validated);

        return redirect()
            ->route('admin.histories.index')
            ->with('success', 'History article created successfully.');
    }

    // Display one history article
    public function show(History $history)
    {
        $history->load('registeredBy');

        return view('admin.histories.show', compact('history'));
    }

    // Display the editing form
    public function edit(History $history)
    {
        return view('admin.histories.edit', compact('history'));
    }

    // Update a history article
    public function update(Request $request, History $history)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'excerpt' => 'nullable|string',
            'content' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        // Generate a unique slug, excluding the current article
        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;

        while (
            History::where('slug', $slug)
                ->where('id', '!=', $history->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $validated['slug'] = $slug;

        // Replace the featured image if a new one is uploaded
        if ($request->hasFile('featured_image')) {

            if ($history->featured_image) {
                Storage::disk('public')->delete($history->featured_image);
            }

            $validated['featured_image'] = $request->file('featured_image')
                ->store('histories', 'public');
        }

        // Maintain publication date
        if ($validated['status'] === 'published') {
            $validated['published_at'] = $history->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        $history->update($validated);

        return redirect()
            ->route('admin.histories.index')
            ->with('success', 'History article updated successfully.');
    }

    // Delete a history article
    public function destroy(History $history)
    {
        if ($history->featured_image) {
            Storage::disk('public')->delete($history->featured_image);
        }

        $history->delete();

        return redirect()
            ->route('admin.histories.index')
            ->with('success', 'History article deleted successfully.');
    }
}
