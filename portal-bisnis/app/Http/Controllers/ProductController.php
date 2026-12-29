<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Startup;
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
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($category = trim((string) $request->query('kategori'))) {
            $query->where('category', $category);
        }

        if ($startupSlug = trim((string) $request->query('startup'))) {
            $query->whereHas('startup', fn ($q) => $q->where('slug', $startupSlug));
        }

        $products = $query->paginate(8)->withQueryString();
        $categories = Product::query()->distinct()->orderBy('category')->pluck('category');
        $startupOptions = Startup::query()->orderBy('name')->get(['id', 'name', 'slug']);

        $totalStartups = Startup::count();
        $totalProducts = Product::count();

        return view('pages.products.index', compact(
            'products',
            'categories',
            'startupOptions',
            'totalStartups',
            'totalProducts',
        ));
    }

    public function show(Product $product): View
    {
        $product->load('startup');

        $relatedProducts = Product::query()
            ->with('startup')
            ->where('id', '!=', $product->id)
            ->where(function ($q) use ($product) {
                $q->where('startup_id', $product->startup_id)
                    ->orWhere('category', $product->category);
            })
            ->take(4)
            ->get();

        return view('pages.products.show', compact('product', 'relatedProducts'));
    }
}
