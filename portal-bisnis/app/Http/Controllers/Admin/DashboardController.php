<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\Product;
use App\Models\Startup;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $counts = [
            'news' => News::count(),
            'announcements' => Announcement::count(),
            'programs' => StudyProgram::count(),
            'facilities' => Facility::count(),
            'startups' => Startup::count(),
            'commercial_startups' => Startup::where('status', 'Komersial')->count(),
            'products' => Product::count(),
            'users' => $request->user()->isAdmin() ? User::count() : null,
        ];

        $recentStartups = Startup::query()
            ->withCount('products')
            ->latest()
            ->take(5)
            ->get();

        $recentNews = News::query()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact('counts', 'recentStartups', 'recentNews'));
    }
}
