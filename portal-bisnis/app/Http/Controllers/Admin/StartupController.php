<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Startup;
use App\Support\ImageUploader;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StartupController extends Controller
{
    public function index(Request $request): View
    {
        $query = Startup::query()->withCount('products')->orderByDesc('is_featured')->orderByDesc('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('founder_team', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($status = trim((string) $request->query('status'))) {
            $query->where('status', $status);
        }

        $startups = $query->paginate(10)->withQueryString();
        $statuses = ['Inkubasi Awal', 'Tahap MVP', 'Komersial'];

        return view('admin.startups.index', compact('startups', 'statuses'));
    }

    public function create(): View
    {
        return view('admin.startups.form', [
            'startup' => new Startup(),
            'statuses' => ['Inkubasi Awal', 'Tahap MVP', 'Komersial'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Startup::class, $data['slug'] ?: $data['name']);
        $data['code'] = strtoupper($data['code'] ?: Str::substr(preg_replace('/[^A-Za-z]/', '', $data['name']) ?: 'ST', 0, 2));
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'startups');
        }

        if ($request->hasFile('logo')) {
            $data['logo'] = ImageUploader::store($request->file('logo'), 'startups/logos');
        }

        Startup::create($data);

        return redirect()->route('admin.startups.index')->with('status', 'Startup mahasiswa berhasil ditambahkan.');
    }

    public function edit(Startup $startup): View
    {
        return view('admin.startups.form', [
            'startup' => $startup,
            'statuses' => ['Inkubasi Awal', 'Tahap MVP', 'Komersial'],
        ]);
    }

    public function update(Request $request, Startup $startup): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Startup::class, $data['slug'] ?: $data['name'], $startup->id);
        $data['code'] = strtoupper($data['code'] ?: $startup->code);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            ImageUploader::delete($startup->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'startups');
        }

        if ($request->hasFile('logo')) {
            ImageUploader::delete($startup->logo);
            $data['logo'] = ImageUploader::store($request->file('logo'), 'startups/logos');
        }

        $startup->update($data);

        return redirect()->route('admin.startups.index')->with('status', 'Data startup berhasil diperbarui.');
    }

    public function destroy(Startup $startup): RedirectResponse
    {
        foreach ($startup->products as $product) {
            ImageUploader::delete($product->image);
        }

        ImageUploader::delete($startup->image);
        ImageUploader::delete($startup->logo);
        $startup->delete();

        return redirect()->route('admin.startups.index')->with('status', 'Startup beserta produk terkait berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180'],
            'code' => ['nullable', 'string', 'max:4'],
            'founder_team' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'batch' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:Inkubasi Awal,Tahap MVP,Komersial'],
            'description' => ['required', 'string', 'max:600'],
            'story' => ['nullable', 'string'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'email' => ['nullable', 'email', 'max:150'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
        ], [
            'name.required' => 'Nama startup wajib diisi.',
            'founder_team.required' => 'Nama pendiri atau tim mahasiswa wajib diisi.',
            'category.required' => 'Kategori bisnis wajib diisi.',
            'batch.required' => 'Angkatan/batch inkubasi wajib diisi.',
            'status.in' => 'Status pengembangan tidak valid.',
            'description.required' => 'Deskripsi startup wajib diisi.',
            'website_url.url' => 'Format tautan website harus berupa URL yang valid.',
            'email.email' => 'Format email startup tidak valid.',
            'image.image' => 'Foto sampul harus berupa file gambar.',
            'image.mimes' => 'Format foto sampul harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto sampul maksimal 2 MB.',
            'logo.image' => 'Logo harus berupa file gambar.',
            'logo.mimes' => 'Format logo harus jpg, jpeg, png, atau webp.',
            'logo.max' => 'Ukuran logo maksimal 1 MB.',
        ]);
    }
}
