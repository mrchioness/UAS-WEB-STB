<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $query = News::query()->orderByDesc('published_at')->orderByDesc('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('kategori'))) {
            $query->where('category', $category);
        }

        $newsList = $query->paginate(6)->withQueryString();
        $categories = News::query()->distinct()->orderBy('category')->pluck('category');

        return view('pages.news.index', compact('newsList', 'categories'));
    }

    public function show(News $news): View
    {
        $relatedNews = News::query()
            ->where('id', '!=', $news->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('pages.news.show', compact('news', 'relatedNews'));
    }
}
