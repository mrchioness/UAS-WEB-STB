<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $query = Announcement::query()
            ->orderByDesc('is_important')
            ->orderByDesc('published_at')
            ->orderByDesc('id');

        if ($category = trim((string) $request->query('kategori'))) {
            $query->where('category', $category);
        }

        $announcements = $query->paginate(8)->withQueryString();
        $categories = Announcement::query()->distinct()->orderBy('category')->pluck('category');

        return view('pages.announcements.index', compact('announcements', 'categories'));
    }

    public function show(Announcement $announcement): View
    {
        $otherAnnouncements = Announcement::query()
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('pages.announcements.show', compact('announcement', 'otherAnnouncements'));
    }
}
