<?php

namespace App\Http\Controllers;

use App\Models\News;

class PublicNewsController extends Controller
{
    public function index()
    {
        $news = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->paginate(9);

        return view('public.news.index', compact('news'));
    }

    public function show(string $slug)
    {
        $article = News::where('slug', $slug)
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->firstOrFail();

        return view('public.news.show', compact('article'));
    }
}