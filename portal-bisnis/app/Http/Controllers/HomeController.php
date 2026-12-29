<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $latestNews = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(3)
            ->get();

        $latestAnnouncements = Announcement::query()
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $studyPrograms = StudyProgram::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(4)
            ->get();

        $facilities = Facility::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->take(3)
            ->get();

        $featuredStartups = Startup::query()
            ->withCount('products')
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $featuredProducts = Product::query()
            ->with('startup')
            ->orderByDesc('is_featured')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $stats = [
            'startups' => Startup::count(),
            'products' => Product::count(),
            'programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'commercial_startups' => Startup::where('status', 'Komersial')->count(),
            'news' => News::count(),
        ];

        return view('pages.home', compact(
            'latestNews',
            'latestAnnouncements',
            'studyPrograms',
            'facilities',
            'featuredStartups',
            'featuredProducts',
            'stats',
        ));
    }
}
