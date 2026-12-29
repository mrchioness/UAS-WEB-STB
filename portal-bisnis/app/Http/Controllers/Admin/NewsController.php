<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Support\ImageUploader;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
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
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('author_name', 'like', "%{$search}%");
            });
        }

        $newsList = $query->paginate(10)->withQueryString();

        return view('admin.news.index', compact('newsList'));
    }

    public function create(): View
    {
        return view('admin.news.form', ['news' => new News()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(News::class, $data['slug'] ?: $data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'news');
        }

        $data['published_at'] = $data['published_at'] ?: now();

        News::create($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(News $news): View
    {
        return view('admin.news.form', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(News::class, $data['slug'] ?: $data['title'], $news->id);

        if ($request->hasFile('image')) {
            ImageUploader::delete($news->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'news');
        }

        $data['published_at'] = $data['published_at'] ?: ($news->published_at ?? now());

        $news->update($data);

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        ImageUploader::delete($news->image);
        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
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
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'author_name' => ['required', 'string', 'max:100'],
            'published_at' => ['nullable', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'title.required' => 'Judul berita wajib diisi.',
            'category.required' => 'Kategori berita wajib diisi.',
            'excerpt.required' => 'Ringkasan berita wajib diisi.',
            'content.required' => 'Isi berita wajib diisi.',
            'author_name.required' => 'Nama penulis wajib diisi.',
            'image.image' => 'File gambar harus berupa gambar yang valid.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
