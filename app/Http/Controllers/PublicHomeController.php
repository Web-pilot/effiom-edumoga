<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\History;

class PublicHomeController extends Controller
{
    public function index()
    {
        $latestNews = News::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();

        $latestHistories = History::where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('public.home', compact(
            'latestNews',
            'latestHistories'
        ));
    }
}
