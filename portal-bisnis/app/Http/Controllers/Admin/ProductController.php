<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Startup;
use App\Support\ImageUploader;
use App\Support\SlugHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with('startup')->orderByDesc('is_featured')->orderByDesc('id');

        if ($search = trim((string) $request->query('q'))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($startupId = $request->query('startup_id')) {
            $query->where('startup_id', $startupId);
        }

        $products = $query->paginate(10)->withQueryString();
        $startups = Startup::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.products.index', compact('products', 'startups'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(),
            'startups' => Startup::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Product::class, $data['slug'] ?: $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = ImageUploader::store($request->file('image'), 'products');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('status', 'Produk mahasiswa berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'startups' => Startup::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = SlugHelper::unique(Product::class, $data['slug'] ?: $data['name'], $product->id);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            ImageUploader::delete($product->image);
            $data['image'] = ImageUploader::store($request->file('image'), 'products');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('status', 'Produk mahasiswa berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        ImageUploader::delete($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Produk mahasiswa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        return $request->validate([
            'startup_id' => ['required', 'exists:startups,id'],
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'specifications' => ['nullable', 'string'],
            'price' => ['nullable', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:Tersedia,Pre-Order,Habis'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'startup_id.required' => 'Startup pemilik produk wajib dipilih.',
            'startup_id.exists' => 'Startup yang dipilih tidak ditemukan.',
            'name.required' => 'Nama produk wajib diisi.',
            'category.required' => 'Kategori produk wajib diisi.',
            'description.required' => 'Deskripsi produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat tanpa titik atau koma.',
            'price.min' => 'Harga tidak boleh negatif.',
            'stock_status.in' => 'Status ketersediaan tidak valid.',
            'image.image' => 'Foto produk harus berupa file gambar.',
            'image.mimes' => 'Format foto produk harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran foto produk maksimal 2 MB.',
        ]);
    }
}
