<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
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

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $announcements = $query->paginate(10)->withQueryString();

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create(): View
    {
        return view('admin.announcements.form', ['announcement' => new Announcement()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Announcement::class, $data['slug'] ?: $data['title']);
        $data['is_important'] = $request->boolean('is_important');
        $data['published_at'] = $data['published_at'] ?: now();

        Announcement::create($data);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.form', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Announcement::class, $data['slug'] ?: $data['title'], $announcement->id);
        $data['is_important'] = $request->boolean('is_important');
        $data['published_at'] = $data['published_at'] ?: ($announcement->published_at ?? now());

        $announcement->update($data);

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('admin.announcements.index')->with('status', 'Pengumuman berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:220'],
            'category' => ['required', 'string', 'max:80'],
            'summary' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'category.required' => 'Kategori pengumuman wajib diisi.',
            'summary.required' => 'Ringkasan pengumuman wajib diisi.',
            'content.required' => 'Isi pengumuman wajib diisi.',
        ]);
    }
}
