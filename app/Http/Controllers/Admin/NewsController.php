<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::with('registeredBy')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('excerpt', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        // Ensure the slug is unique
        $originalSlug = $validated['slug'];
        $counter = 1;

        while (News::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter++;
        }

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('news', 'public');
        }

        $validated['registered_by'] = Auth::id();

        $validated['published_at'] = $validated['status'] === 'published'
            ? now()
            : null;

        News::create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article created successfully.');
    }

    public function show(News $news)
    {
        $news->load('registeredBy');

        return view('admin.news.show', compact('news'));
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['required', 'string'],
            'featured_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ]);

        $newSlug = Str::slug($validated['title']);

        $originalSlug = $newSlug;
        $counter = 1;

        while (
            News::where('slug', $newSlug)
                ->where('id', '!=', $news->id)
                ->exists()
        ) {
            $newSlug = $originalSlug . '-' . $counter++;
        }

        $validated['slug'] = $newSlug;

        if ($request->hasFile('featured_image')) {
            if ($news->featured_image) {
                \Storage::disk('public')->delete($news->featured_image);
            }

            $validated['featured_image'] = $request->file('featured_image')
                ->store('news', 'public');
        } else {
            unset($validated['featured_image']);
        }

        if ($validated['status'] === 'published') {
            $validated['published_at'] = $news->published_at ?? now();
        } else {
            $validated['published_at'] = null;
        }

        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article updated successfully.');
    }

    public function destroy(News $news)
    {
        if ($news->featured_image) {
            \Storage::disk('public')->delete($news->featured_image);
        }

        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'News article deleted successfully.');
    }
}